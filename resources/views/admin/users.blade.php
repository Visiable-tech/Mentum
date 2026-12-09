@extends('admin.layout') @section('content')<h1>Users & roles</h1>
<div class="panel">
<h2 class="h5">Create team member</h2>
<form method="post" class="row g-3">@csrf<div class="col-md-3">
<label>Name</label>
<input class="form-control" name="name" required>
</div>
<div class="col-md-3">
<label>Email</label>
<input class="form-control" type="email" name="email" required>
</div>
<div class="col-md-3">
<label>Password</label>
<input class="form-control" type="password" name="password" minlength="12" required>
</div>
<div class="col-md-3">
<label>Role</label>
<select class="form-select" name="role">@foreach($roles as $role)<option>{{ $role->name }}</option>@endforeach</select>
</div>
<div>
<button class="btn btn-primary">Create user</button>
</div>
</form>
</div>
<div class="panel table-responsive">
<table class="table">
<thead>
<tr><th>Name</th><th>Email</th><th>Role</th>
</tr>
</thead>
<tbody>@foreach($users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->roles->pluck('name')->join(', ') }}</td>
</tr>@endforeach</tbody>
</table>{{ $users->links() }}</div>@endsection