@extends('layouts.app')

@section('content')
<h3>Merge Logs</h3>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Master</th><th>Secondary</th><th>Performed By</th><th>When</th><th>Snapshot</th></tr></thead>
  <tbody>
    @foreach($logs as $l)
      <tr>
        <td>{{ $l->id }}</td>
        <td>{{ App\Models\Contact::find($l->master_contact_id)->name ?? $l->master_contact_id }}</td>
        <td>{{ App\Models\Contact::find($l->secondary_contact_id)->name ?? $l->secondary_contact_id }}</td>
        <td>{{ $l->performed_by ?? '-' }}</td>
        <td>{{ $l->created_at }}</td>
        <td>
            <button class="btn btn-sm btn-info" data-toggle="modal" data-target="#snap{{ $l->id }}">View</button>
            <button class="btn btn-sm btn-danger undo-merge-btn" data-id="{{ $l->id }}">Undo</button>
        </td>
      </tr>

      <!-- modal -->
      <div class="modal fade" id="snap{{ $l->id }}">
        <div class="modal-dialog modal-lg"><div class="modal-content">
          <div class="modal-header"><h5 class="modal-title">Snapshot #{{ $l->id }}</h5><button class="close" data-dismiss="modal">&times;</button></div>
          <div class="modal-body"><pre>{{ json_encode($l->snapshot, JSON_PRETTY_PRINT) }}</pre></div>
          <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal">Close</button></div>
        </div></div>
      </div>

    @endforeach
  </tbody>
</table>

{{ $logs->links() }}
<script>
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
