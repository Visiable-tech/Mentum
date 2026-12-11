@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Blog Management</h2>
    <a class="btn btn-primary" href="{{ route('blog.admin.create') }}">+ Create New Blog</a>
</div>
<form class="row g-2 mb-3">
    <div class="col-md-5"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Search title"></div>
    <div class="col-md-3"><select class="form-select" name="category"><option value="">All categories</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
        @endforeach
    </select></div>
    <div class="col-md-2"><select class="form-select" name="status"><option value="">All statuses</option>
        @foreach(['draft','published','scheduled'] as $status)
            <option @selected(request('status') === $status)>{{ $status }}</option>
        @endforeach
    </select></div>
    <div class="col-md-2"><button class="btn btn-outline-primary">Filter</button></div>
</form>
<div class="card p-3 table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Sr. No.</th><th>Image</th><th>Title</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td>{{ $rows->firstItem() + $loop->index }}</td>
                    <td>@if($row->cover)<img width="70" src="{{ asset('storage/'.$row->cover) }}" alt="">@endif</td>
                    <td>{{ $row->title }}</td>
                    <td>{{ $categories->firstWhere('id',$row->category_id)->name ?? '—' }}</td>
                    <td>{{ !$row->published_at ? 'Draft' : (strtotime($row->published_at)>time() ? 'Scheduled' : 'Published') }}</td>
                    <td>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('blog.admin.preview',$row->id) }}" target="_blank">View</a>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('blog.admin.edit',$row->id) }}">Edit</a>
                        <form class="d-inline" method="post" action="{{ route('publication.delete',['blog',$row->id]) }}" onsubmit="return confirm('Delete this blog?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No blogs found.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $rows->links() }}
</div>
@endsection
