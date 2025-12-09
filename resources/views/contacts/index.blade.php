@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Contacts</h3>
  <div>
    <button class="btn btn-primary" data-toggle="modal" data-target="#createModal">New Contact</button>
    <a href="{{ route('merge.logs') }}" class="btn btn-secondary">Merge Logs</a>
  </div>
</div>

<!-- Filters -->
<div class="card mb-3 p-3">
  <div class="form-row">
    <div class="col">
      <input type="text" id="filter_name" class="form-control" placeholder="Name">
    </div>
    <div class="col">
      <input type="text" id="filter_email" class="form-control" placeholder="Email">
    </div>
    <div class="col">
      <select id="filter_gender" class="form-control">
        <option value="">Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
        <option value="other">Other</option>
      </select>
    </div>
    <div class="col">
      <button id="btnFilter" class="btn btn-info">Filter</button>
      <button id="btnReset" class="btn btn-light">Reset</button>
    </div>
  </div>
</div>

<div id="contactsContainer">
  @include('contacts.partials.list', ['contacts'=>$contacts])
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <form id="createContactForm" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create Contact</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Name *</label>
            <input name="name" required class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Gender</label>
            <select name="gender" class="form-control">
              <option value="">Select</option>
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="other">Other</option>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Primary Email</label>
            <input name="primary_email" type="email" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Primary Phone</label>
            <input name="primary_phone" class="form-control">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Additional Emails (comma separated)</label>
            <input name="emails_csv" class="form-control" placeholder="e.g. a@b.com,c@d.com">
          </div>
          <div class="form-group col-md-6">
            <label>Additional Phones (comma separated)</label>
            <input name="phones_csv" class="form-control" placeholder="e.g. 9999...,8888...">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Profile Image</label>
            <input name="profile_image" type="file" class="form-control-file">
          </div>
          <div class="form-group col-md-6">
            <label>Additional File</label>
            <input name="additional_file" type="file" class="form-control-file">
          </div>
        </div>

        <hr>
        <h6>Custom Fields (key:value per line)</h6>
        <textarea name="custom_fields_text" class="form-control" placeholder="company:ABC\ncity:Delhi"></textarea>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-dismiss="modal" type="button">Cancel</button>
        <button class="btn btn-primary" type="submit">Create</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <form id="editContactForm" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Contact</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="contact_id" id="edit_contact_id" />
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Name *</label>
            <input name="name" id="edit_name" required class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Gender</label>
            <select name="gender" id="edit_gender" class="form-control">
              <option value="">Select</option>
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="other">Other</option>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Primary Email</label>
            <input name="primary_email" id="edit_primary_email" type="email" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Primary Phone</label>
            <input name="primary_phone" id="edit_primary_phone" class="form-control">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Additional Emails (comma separated)</label>
            <input id="edit_emails_csv" class="form-control" placeholder="e.g. a@b.com,c@d.com">
          </div>
          <div class="form-group col-md-6">
            <label>Additional Phones (comma separated)</label>
            <input id="edit_phones_csv" class="form-control" placeholder="e.g. 9999...,8888...">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Profile Image</label>
            <input name="profile_image" type="file" id="edit_profile_image" class="form-control-file">
            <div id="current_profile_image" class="mt-2"></div>
          </div>
          <div class="form-group col-md-6">
            <label>Additional File</label>
            <input name="additional_file" type="file" id="edit_additional_file" class="form-control-file">
            <div id="current_additional_file" class="mt-2"></div>
          </div>
        </div>

        <hr>
        <h6>Custom Fields (key:value per line)</h6>
        <textarea name="custom_fields_text" id="edit_custom_fields_text" class="form-control" placeholder="company:ABC\ncity:Delhi"></textarea>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-dismiss="modal" type="button">Cancel</button>
        <button class="btn btn-primary" type="submit">Update</button>
      </div>
    </form>
  </div>
</div>

<!-- Merge Modal (simple flow) -->
<div class="modal fade" id="mergeModal" tabindex="-1" role="dialog">
 <div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Merge Contacts</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
    <div class="modal-body">
      <input type="hidden" id="secondaryId" />
      <div class="form-group">
        <label>Select master contact</label>
        <select id="masterSelect" class="form-control">
          <option value="">-- select master --</option>
          @foreach(\App\Models\Contact::where('is_active',true)->get() as $c)
            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->primary_email ?? '-' }})</option>
          @endforeach
        </select>
      </div>
      <div class="alert alert-warning">Merge will copy emails/phones/custom fields from secondary to master if missing. Secondary will be marked inactive (not deleted).</div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" data-dismiss="modal" type="button">Cancel</button>
      <button id="confirmMergeBtn" class="btn btn-danger" type="button">Confirm Merge</button>
    </div>
  </div>
 </div>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function(){
  function parseCSVtoArray(csv) {
    if(!csv) return [];
    return csv.split(',').map(s => s.trim()).filter(Boolean);
  }

  // create contact form submit
  $('#createContactForm').on('submit', function(e){
    e.preventDefault();
    let form = new FormData(this);

    // parse CSV fields into array inputs for backend
    let emails = parseCSVtoArray($('input[name="emails_csv"]').val());
    emails.forEach((em,i) => form.append('emails['+i+']', em));
    let phones = parseCSVtoArray($('input[name="phones_csv"]').val());
    phones.forEach((ph,i) => form.append('phones['+i+']', ph));

    // custom fields: parse key:value per line into JSON-like
    let cfText = $('textarea[name="custom_fields_text"]').val().trim();
    if(cfText){
      let lines = cfText.split('\\n');
      lines.forEach(line => {
        let parts = line.split(':');
        if(parts.length >= 2){
          let key = parts.shift().trim();
          let val = parts.join(':').trim();
          form.append('custom_fields['+key+']', val);
        }
      });
    }

    axios.post('/contacts', form)
      .then(res => {
        if(res.data.success){
          alert(res.data.message);
          $('#createModal').modal('hide');
          loadContacts();
          $('#createContactForm')[0].reset();
        }
      })
      .catch(err => {
        console.error(err);
        alert('Error: ' + (err.response?.data?.message || 'Validation failed'));
      });
  });

  // load contacts via filter
  function loadContacts(){
    let params = {
      name: $('#filter_name').val(),
      email: $('#filter_email').val(),
      gender: $('#filter_gender').val()
    };
    axios.get('/contacts/filter', { params })
      .then(res => {
        $('#contactsContainer').html(res.data);
      })
      .catch(err => console.error(err));
  }

  // add this line after function so it's globally available
window.loadContacts = loadContacts;

 // initial load
  loadContacts();

  $('#btnFilter').on('click', loadContacts);
  $('#btnReset').on('click', function(){
    $('#filter_name').val(''); $('#filter_email').val(''); $('#filter_gender').val('');
    loadContacts();
  });

  // delete
  $(document).on('click', '.delete-btn', function(){
    if(!confirm('Are you sure?')) return;
    let id = $(this).data('id');
    axios.delete('/contacts/' + id)
      .then(res => { alert(res.data.message); loadContacts(); })
      .catch(err => alert('Delete failed'));
  });

  // open merge modal
  $(document).on('click', '.merge-btn', function(){
    let secondaryId = $(this).data('id');
    $('#secondaryId').val(secondaryId);
    $('#mergeModal').modal('show');
  });

  // confirm merge
  $('#confirmMergeBtn').on('click', function(){
    let master_id = $('#masterSelect').val();
    let secondary_id = $('#secondaryId').val();
    if(!master_id){ alert('Select master contact'); return; }
    axios.post('/contacts/merge', { master_id, secondary_id })
      .then(res => {
        if(res.data.success){
          alert(res.data.message);
          $('#mergeModal').modal('hide');
          loadContacts();
        }
      })
      .catch(err => alert('Merge failed: ' + (err.response?.data?.message || '')));
  });

  // initial load (if you want)
  // loadContacts();
});

// Open edit modal and populate
$(document).on('click', '.edit-btn', function(){
  let id = $(this).data('id');
  axios.get('/contacts/' + id + '/edit')
    .then(res => {
      if(res.data.success){
        let c = res.data.contact;
        $('#edit_contact_id').val(c.id);
        $('#edit_name').val(c.name);
        $('#edit_primary_email').val(c.primary_email || '');
        $('#edit_primary_phone').val(c.primary_phone || '');
        $('#edit_gender').val(c.gender || '');

        // emails/phones CSV
        let emails = (c.emails || []).map(e => e.email).join(',');
        let phones = (c.phones || []).map(p => p.phone).join(',');
        $('#edit_emails_csv').val(emails);
        $('#edit_phones_csv').val(phones);

        // custom fields to key:value per line
        let cfText = '';
        if(c.custom_fields){
          c.custom_fields.forEach(cf => {
            cfText += (cf.field_key + ':' + cf.field_value + '\n');
          });
        }
        $('#edit_custom_fields_text').val(cfText);

        // show current images/files if any
        if(c.profile_image){
          $('#current_profile_image').html('<img src="/storage/' + c.profile_image + '" alt="profile" style="max-width:120px">');
        } else { $('#current_profile_image').html(''); }
        if(c.additional_file){
          $('#current_additional_file').html('<a href="/storage/' + c.additional_file + '" target="_blank">Existing file</a>');
        } else { $('#current_additional_file').html(''); }

        $('#editModal').modal('show');
      }
    })
    .catch(err => {
      alert('Failed to fetch contact');
    });
});

// submit update (PUT)
$('#editContactForm').on('submit', function(e){
  e.preventDefault();
  let id = $('#edit_contact_id').val();
  let form = new FormData();

  form.append('name', $('#edit_name').val());
  form.append('primary_email', $('#edit_primary_email').val());
  form.append('primary_phone', $('#edit_primary_phone').val());
  form.append('gender', $('#edit_gender').val());

  // files
  let pf = $('#edit_profile_image')[0].files[0];
  if(pf) form.append('profile_image', pf);
  let af = $('#edit_additional_file')[0].files[0];
  if(af) form.append('additional_file', af);

  // emails/phones CSV -> arrays
  let emails = $('#edit_emails_csv').val().split(',').map(s=>s.trim()).filter(Boolean);
  emails.forEach((em,i)=> form.append('emails['+i+']', em));
  let phones = $('#edit_phones_csv').val().split(',').map(s=>s.trim()).filter(Boolean);
  phones.forEach((ph,i)=> form.append('phones['+i+']', ph));

  // custom fields -> key:value per line
  let cfText = $('#edit_custom_fields_text').val().trim();
  if(cfText){
    let lines = cfText.split('\n');
    lines.forEach(line=>{
      let parts = line.split(':');
      if(parts.length >= 2){
        let key = parts.shift().trim();
        let val = parts.join(':').trim();
        form.append('custom_fields['+key+']', val);
      }
    });
  }

  // send PUT (axios cannot send PUT with multipart easily, so use POST with _method override)
  form.append('_method', 'PUT');

  axios.post('/contacts/' + id, form, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })
    .then(res=>{
      if(res.data.success){
        alert('Updated');
        $('#editModal').modal('hide');
        loadContacts();
      } else {
        alert('Update failed');
      }
    })
    .catch(err=>{
      alert('Update error: '+ (err.response?.data?.message || err.message));
    });
});

$(document).on('click', '.undo-merge-btn', function(){
  if(!confirm('Are you sure you want to undo this merge?')) return;
  let id = $(this).data('id');
  axios.post('/contacts/undo-merge', { merge_log_id: id })
    .then(res=>{
      if(res.data.success){
        alert(res.data.message);
        location.reload();
      } else alert('Undo failed');
    })
    .catch(err=>{
      alert('Undo error: ' + (err.response?.data?.message || err.message));
    });
});
</script>
@endsection
