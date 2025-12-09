<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\ContactEmail;
use App\Models\ContactPhone;
use App\Models\ContactCustomField;
use App\Models\MergeLog;
use DB;
use Auth;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::with(['emails','phones','customFields'])->where('is_active', true)->paginate(10);
        return view('contacts.index', compact('contacts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string',
            'primary_email'=>'nullable|email',
            'primary_phone'=>'nullable|string',
            'gender'=>'nullable|in:male,female,other',
            'profile_image'=>'nullable|image|max:2048',
            'additional_file'=>'nullable|file|max:4096',
            'emails'=>'nullable|array',
            'phones'=>'nullable|array',
            'custom_fields'=>'nullable|array'
        ]);

        DB::beginTransaction();
        try {
            if($request->hasFile('profile_image')){
                $data['profile_image'] = $request->file('profile_image')->store('profiles','public');
            }
            if($request->hasFile('additional_file')){
                $data['additional_file'] = $request->file('additional_file')->store('files','public');
            }

            $contact = Contact::create([
                'name'=>$data['name'],
                'primary_email'=>$data['primary_email'] ?? null,
                'primary_phone'=>$data['primary_phone'] ?? null,
                'gender'=>$data['gender'] ?? null,
                'profile_image'=>$data['profile_image'] ?? null,
                'additional_file'=>$data['additional_file'] ?? null,
            ]);

            if(!empty($data['emails'])){
                foreach($data['emails'] as $em){
                    if(filter_var($em, FILTER_VALIDATE_EMAIL)){
                        ContactEmail::create(['contact_id'=>$contact->id,'email'=>$em]);
                    }
                }
            }

            if(!empty($data['phones'])){
                foreach($data['phones'] as $ph){
                    ContactPhone::create(['contact_id'=>$contact->id,'phone'=>$ph]);
                }
            }

            if(!empty($data['custom_fields'])){
                foreach($data['custom_fields'] as $k=>$v){
                    ContactCustomField::create(['contact_id'=>$contact->id,'field_key'=>$k,'field_value'=>$v]);
                }
            }

            DB::commit();
            return response()->json(['success'=>true,'message'=>'Contact created','contact'=>$contact]);
        } catch(\Exception $e){
            DB::rollBack();
            return response()->json(['success'=>false,'message'=>$e->getMessage()],500);
        }
    }

    public function update(Request $request, Contact $contact)
    {
        $data = $request->validate([
            'name'=>'required|string',
            'primary_email'=>'nullable|email',
            'primary_phone'=>'nullable|string',
            'gender'=>'nullable|in:male,female,other',
            'profile_image'=>'nullable|image|max:2048',
            'additional_file'=>'nullable|file|max:4096',
            'custom_fields'=>'nullable|array'
        ]);

        DB::beginTransaction();
        try {
            if($request->hasFile('profile_image')){
                $data['profile_image'] = $request->file('profile_image')->store('profiles','public');
            }
            if($request->hasFile('additional_file')){
                $data['additional_file'] = $request->file('additional_file')->store('files','public');
            }

            $contact->update([
                'name'=>$data['name'],
                'primary_email'=>$data['primary_email'] ?? $contact->primary_email,
                'primary_phone'=>$data['primary_phone'] ?? $contact->primary_phone,
                'gender'=>$data['gender'] ?? $contact->gender,
                'profile_image'=>$data['profile_image'] ?? $contact->profile_image,
                'additional_file'=>$data['additional_file'] ?? $contact->additional_file,
            ]);

             // Update additional emails: simple approach - delete and recreate
            if(isset($data['emails'])){
                $contact->emails()->delete();
                foreach($data['emails'] as $em){
                    if(filter_var($em, FILTER_VALIDATE_EMAIL)){
                        ContactEmail::create(['contact_id'=>$contact->id,'email'=>$em]);
                    }
                }
            }

            // Update additional phones
            if(isset($data['phones'])){
                $contact->phones()->delete();
                foreach($data['phones'] as $ph){
                    ContactPhone::create(['contact_id'=>$contact->id,'phone'=>$ph]);
                }
            }

            if(isset($data['custom_fields'])){
                // simple: delete and re-add
                $contact->customFields()->delete();
                foreach($data['custom_fields'] as $k=>$v){
                    ContactCustomField::create(['contact_id'=>$contact->id,'field_key'=>$k,'field_value'=>$v]);
                }
            }

            DB::commit();
            return response()->json(['success'=>true,'message'=>'Contact updated','contact'=>$contact]);
        } catch(\Exception $e){
            DB::rollBack();
            return response()->json(['success'=>false,'message'=>$e->getMessage()],500);
        }
    }

    public function destroy(Contact $contact)
    {
        $contact->update(['is_active'=>false]);
        return response()->json(['success'=>true,'message'=>'Contact deactivated']);
    }

    public function filter(Request $request)
    {
        $q = Contact::with(['emails','phones','customFields'])->where('is_active', true);

        if($request->filled('name')){
            $q->where('name','like','%'.$request->name.'%');
        }
        if($request->filled('email')){
            $email = $request->email;
            $q->where(function($sub) use($email){
                $sub->where('primary_email','like','%'.$email.'%')
                    ->orWhereHas('emails', function($qq) use($email){
                        $qq->where('email','like','%'.$email.'%');
                    });
            });
        }
        if($request->filled('gender')){
            $q->where('gender', $request->gender);
        }
        if($request->filled('custom_key') && $request->filled('custom_value')){
            $q->whereHas('customFields', function($qq) use($request){
                $qq->where('field_key',$request->custom_key)
                   ->where('field_value','like','%'.$request->custom_value.'%');
            });
        }

        $contacts = $q->paginate(10);
        // return a blade partial that renders the table rows
        return view('contacts.partials.list', compact('contacts'))->render();
    }

    public function merge(Request $request)
    {
        $data = $request->validate([
            'master_id'=>'required|exists:contacts,id',
            'secondary_id'=>'required|exists:contacts,id|different:master_id',
        ]);

        DB::beginTransaction();
        try {
            $master = Contact::with(['emails','phones','customFields'])->findOrFail($data['master_id']);
            $secondary = Contact::with(['emails','phones','customFields'])->findOrFail($data['secondary_id']);

            $snapshot = [
                'secondary' => $secondary->toArray(),
                'emails' => $secondary->emails->toArray(),
                'phones' => $secondary->phones->toArray(),
                'custom_fields' => $secondary->customFields->toArray(),
            ];

            // Merge emails
            foreach($secondary->emails as $se){
                if(!$master->emails()->where('email',$se->email)->exists()){
                    ContactEmail::create(['contact_id'=>$master->id,'email'=>$se->email]);
                }
            }
            if($secondary->primary_email && $secondary->primary_email !== $master->primary_email){
                if(!$master->emails()->where('email',$secondary->primary_email)->exists()){
                    ContactEmail::create(['contact_id'=>$master->id,'email'=>$secondary->primary_email]);
                }
            }

            // Merge phones
            foreach($secondary->phones as $sp){
                if(!$master->phones()->where('phone',$sp->phone)->exists()){
                    ContactPhone::create(['contact_id'=>$master->id,'phone'=>$sp->phone]);
                }
            }
            if($secondary->primary_phone && $secondary->primary_phone !== $master->primary_phone){
                if(!$master->phones()->where('phone',$secondary->primary_phone)->exists()){
                    ContactPhone::create(['contact_id'=>$master->id,'phone'=>$secondary->primary_phone]);
                }
            }

            // Merge custom fields
            foreach($secondary->customFields as $cf){
                $existing = $master->customFields()->where('field_key',$cf->field_key)->first();
                if(!$existing){
                    ContactCustomField::create([
                        'contact_id'=>$master->id,
                        'field_key'=>$cf->field_key,
                        'field_value'=>$cf->field_value
                    ]);
                } else {
                    if($existing->field_value != $cf->field_value){
                        ContactCustomField::create([
                            'contact_id'=>$master->id,
                            'field_key'=>$cf->field_key . '_merged_' . $secondary->id,
                            'field_value'=>$cf->field_value
                        ]);
                    }
                }
            }

            // Mark secondary inactive and set merged_to
            $secondary->update(['is_active'=>false,'merged_to'=>$master->id]);

            MergeLog::create([
                'master_contact_id'=>$master->id,
                'secondary_contact_id'=>$secondary->id,
                'performed_by'=>auth()->id() ?? null,
                'snapshot'=>$snapshot
            ]);

            DB::commit();
            return response()->json(['success'=>true,'message'=>'Merge completed', 'master'=>$master]);
        } catch(\Exception $e){
            DB::rollBack();
            return response()->json(['success'=>false,'message'=>$e->getMessage()],500);
        }
    }

    // Return JSON for edit modal population
    public function edit(Contact $contact)
    {
        $contact->load(['emails','phones','customFields']);
        // prepare arrays for client
        return response()->json([
            'success'=>true,
            'contact' => $contact
        ]);
    }

    // Undo merge using MergeLog snapshot
    public function undoMerge(Request $request)
    {
        $data = $request->validate([
            'merge_log_id' => 'required|exists:merge_logs,id'
        ]);

        DB::beginTransaction();
        try {
            $log = MergeLog::findOrFail($data['merge_log_id']);
            $snapshot = $log->snapshot; // cast to array by model
            if(!$snapshot){
                throw new \Exception('Snapshot missing in this log.');
            }

            // Snapshot contains secondary => contact data + emails + phones + custom_fields
            $secondarySnapshot = $snapshot['secondary'] ?? null;
            $emailsSnapshot = $snapshot['emails'] ?? [];
            $phonesSnapshot = $snapshot['phones'] ?? [];
            $customSnapshot = $snapshot['custom_fields'] ?? [];

            // If secondary still exists (maybe just set inactive) -> restore its fields
            $existing = Contact::withTrashed()->where('id', $log->secondary_contact_id)->first(); // using withTrashed if soft deletes used. If not, plain find.
            if($existing){
                // restore primary fields
                $existing->update([
                    'name' => $secondarySnapshot['name'] ?? $existing->name,
                    'primary_email' => $secondarySnapshot['primary_email'] ?? $existing->primary_email,
                    'primary_phone' => $secondarySnapshot['primary_phone'] ?? $existing->primary_phone,
                    'gender' => $secondarySnapshot['gender'] ?? $existing->gender,
                    'profile_image' => $secondarySnapshot['profile_image'] ?? $existing->profile_image,
                    'additional_file' => $secondarySnapshot['additional_file'] ?? $existing->additional_file,
                    'is_active' => true,
                    'merged_to' => null,
                ]);

                // restore emails/phones/custom fields - easiest: delete current and re-create from snapshot
                $existing->emails()->delete();
                foreach($emailsSnapshot as $em){
                    ContactEmail::create(['contact_id'=>$existing->id, 'email'=>$em['email'] ?? $em]);
                }

                $existing->phones()->delete();
                foreach($phonesSnapshot as $ph){
                    ContactPhone::create(['contact_id'=>$existing->id, 'phone'=>$ph['phone'] ?? $ph]);
                }

                $existing->customFields()->delete();
                foreach($customSnapshot as $cf){
                    ContactCustomField::create([
                        'contact_id' => $existing->id,
                        'field_key' => $cf['field_key'] ?? ($cf['key'] ?? null),
                        'field_value' => $cf['field_value'] ?? ($cf['value'] ?? null)
                    ]);
                }
            } else {
                // Secondary was hard-deleted — recreate it from snapshot
                $sec = Contact::create([
                    'id' => $secondarySnapshot['id'] ?? null, // if DB allows insertion of id; usually better let autoincrement create new id
                    'name' => $secondarySnapshot['name'] ?? 'Restored',
                    'primary_email' => $secondarySnapshot['primary_email'] ?? null,
                    'primary_phone' => $secondarySnapshot['primary_phone'] ?? null,
                    'gender' => $secondarySnapshot['gender'] ?? null,
                    'profile_image' => $secondarySnapshot['profile_image'] ?? null,
                    'additional_file' => $secondarySnapshot['additional_file'] ?? null,
                    'is_active' => true,
                    'merged_to' => null,
                ]);

                foreach($emailsSnapshot as $em){
                    ContactEmail::create(['contact_id'=>$sec->id, 'email'=>$em['email'] ?? $em]);
                }
                foreach($phonesSnapshot as $ph){
                    ContactPhone::create(['contact_id'=>$sec->id, 'phone'=>$ph['phone'] ?? $ph]);
                }
                foreach($customSnapshot as $cf){
                    ContactCustomField::create([
                        'contact_id' => $sec->id,
                        'field_key' => $cf['field_key'] ?? ($cf['key'] ?? null),
                        'field_value' => $cf['field_value'] ?? ($cf['value'] ?? null)
                    ]);
                }
            }

            // Optionally mark log as undone (you could add undone_by / undone_at columns)
            $log->update(['performed_by' => $log->performed_by ?? Auth::id()]); // keep as is or you can add fields

            DB::commit();
            return response()->json(['success'=>true,'message'=>'Undo merge completed']);
        } catch(\Exception $e){
            DB::rollBack();
            return response()->json(['success'=>false,'message'=>$e->getMessage()],500);
        }
    }
    
    // optional: show merge logs
    public function mergeLogs()
    {
        $logs = MergeLog::latest()->paginate(15);
        return view('contacts.merge_logs', compact('logs'));
    }
}