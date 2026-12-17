@extends('admin.layout')
@section('content')
<style>
.student-admin{max-width:1450px;margin:auto;color:#183450}.student-admin h1{font-size:32px;font-weight:750;letter-spacing:-.03em}.student-admin .panel{background:#fff;border:1px solid #dfe7ef;border-radius:15px;padding:18px}.student-admin .sub{font-size:13px;color:#66788b}.student-admin .table th{background:#f6f8fb;font-size:12px;white-space:nowrap;color:#627791;padding:12px}.student-admin .table td{padding:14px 12px}.student-admin .st-badge{border-radius:20px;font-size:12px;font-weight:650;padding:5px 10px;background:#eef1f5;color:#69798c}.student-admin .st-badge.active{background:#e4f5ea;color:#166534}.student-admin .pagination{margin:0}
</style>
<div class="student-admin">
    <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap mb-4">
        <div><span class="sub">Examination management</span><h1 class="mb-1 mt-1">Students</h1><p class="sub mb-0">Manage student examination accounts and temporary passwords.</p></div>
        <div class="d-flex gap-2 flex-wrap"><a class="btn btn-outline-secondary" href="{{ url('/student/login') }}" target="_blank" rel="noopener">Student login ↗</a><a class="btn btn-primary" href="{{ url('/admin/examinations/students/create') }}">+ Add student</a></div>
    </div>
    <div class="panel p-0 overflow-hidden">
        <div class="p-3 row g-3 align-items-center m-0"><div class="col-lg-4"><strong>{{ number_format($rows->total()) }} students</strong><div class="sub">Registration number or mobile can be used to sign in.</div></div><div class="col-lg-8"><form class="d-flex gap-2"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Name, registration or mobile"><button class="btn btn-primary">Search</button><a class="btn btn-outline-secondary" href="{{ url('/admin/examinations/students') }}">Reset</a></form></div></div>
        <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>#</th><th>Student</th><th>Registration</th><th>Mobile</th><th>Account status</th><th>Password</th><th>Action</th></tr></thead>
            <tbody>@forelse($rows as $s)<tr><td>{{ $rows->firstItem()+$loop->index }}</td><td><strong>{{ $s->name }}</strong><div class="sub">{{ $s->email }}</div></td><td>{{ $s->registration_no }}</td><td>{{ $s->mobile?:'—' }}</td><td><span class="st-badge {{ $s->active?'active':'' }}">{{ $s->active?'Active':'Inactive' }}</span></td><td><span class="sub">{{ $s->must_change_password?'Change required':'Set' }}</span></td><td><a class="btn btn-sm btn-outline-primary" href="{{ url('/admin/examinations/students/'.$s->id.'/edit') }}">Edit / reset password</a></td></tr>@empty<tr><td colspan="7" class="text-center py-4 text-muted">No students found. Add a student to begin.</td></tr>@endforelse</tbody>
        </table></div>
        @if($rows->hasPages())<div class="p-3">{{ $rows->links('pagination::bootstrap-5') }}</div>@endif
    </div>
    <div class="panel mt-3"><h5>Import students (CSV)</h5><p class="sub">Header: registration_no,name,mobile,email,class_id,academic_session_id,password. Use master IDs and a unique temporary password of at least 12 characters for each student. Maximum 1,000 rows. Delete the CSV securely after import.</p><form class="d-flex flex-wrap gap-2" method="post" enctype="multipart/form-data" action="{{ url('/admin/examinations/students/import') }}">@csrf<input type="file" name="csv" accept=".csv" required class="form-control" style="max-width:430px"><button class="btn btn-primary">Import students</button></form></div>
</div>
@endsection
