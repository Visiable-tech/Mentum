@extends('admin.layout')
@section('content')
<h1>Website Pages</h1><p>Manage page content and SEO.</p>
<div class="card p-3"><table class="table align-middle"><thead><tr><th>Page</th><th>URL</th><th>Content</th><th>Action</th></tr></thead><tbody>
@foreach(\App\Support\PageCms::PAGES as $key=>$name)
<tr><td>{{ $name }}</td><td>{{ \App\Support\PageCms::PATHS[$key] }}</td><td>{{ in_array($key,['index','about'])?'Editable':($key==='results'?'Not routed yet':'SEO only / content pending') }}</td><td><a class="btn btn-primary" href="{{ route('pagecms.edit',$key) }}">Edit</a></td></tr>
@endforeach
</tbody></table></div>
@endsection