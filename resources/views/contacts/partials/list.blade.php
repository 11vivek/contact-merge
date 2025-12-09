<table class="table table-bordered">
  <thead>
    <tr><th>Name</th><th>Primary Email</th><th>Primary Phone</th><th>Gender</th><th>Actions</th></tr>
  </thead>
  <tbody>
    @foreach($contacts as $c)
      <tr>
        <td>{{ $c->name }}</td>
        <td>
          {{ $c->primary_email ?? '-' }}
          @if($c->emails->count())
            <br><small>Other: {{ $c->emails->pluck('email')->join(', ') }}</small>
          @endif
        </td>
        <td>
          {{ $c->primary_phone ?? '-' }}
          @if($c->phones->count())
            <br><small>Other: {{ $c->phones->pluck('phone')->join(', ') }}</small>
          @endif
        </td>
        <td>{{ ucfirst($c->gender ?? '-') }}</td>
        <td>
          <button class="btn btn-sm btn-info edit-btn" data-id="{{ $c->id }}">Edit</button>
          <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $c->id }}">Delete</button>
          <button class="btn btn-sm btn-warning merge-btn" data-id="{{ $c->id }}">Merge</button>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $contacts->links() }}