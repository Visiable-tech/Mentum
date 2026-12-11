<!doctype html><html><head>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('css/mentum-admin.css') }}" rel="stylesheet"><link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=9"><title>Mentum login</title></head><body>
<div class="panel login">
<img src="{{ asset('images/mentum-admin-logo.png') }}" alt="Mentum" style="width:100%;max-width:240px;margin-bottom:16px">
<p>Administration portal</p>@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif<form method="post">@csrf<label class="form-label">Email</label>
<input class="form-control mb-3" type="email" name="email" required>
<label class="form-label">Password</label>
<input class="form-control mb-3" type="password" name="password" required>
<button class="btn btn-primary w-100">Sign in</button>
</form>
</div></body></html>