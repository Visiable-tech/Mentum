@extends('admin.layout')
@section('content')
<h2>Blog Categories</h2>
<div class="card p-3 mb-3">
    <form method="post" action="{{ route('blog.admin.category.save') }}" class="row g-2">
        @csrf
        <div class="col"><input name="name" class="form-control" placeholder="Category name" required></div>
        <div class="col"><input name="slug" class="form-control" placeholder="category-slug" required></div>
        <div class="col-auto"><button class="btn btn-primary">Add Category</button></div>
    </form>
</div>
@foreach($categories as $category)
    <div class="card p-3 mb-2">
        <form method="post" action="{{ route('blog.admin.category.save',$category->id) }}" class="row g-2">
            @csrf
            <div class="col"><input name="name" class="form-control" value="{{ $category->name }}" required></div>
            <div class="col"><input name="slug" class="form-control" value="{{ $category->slug }}" required></div>
            <div class="col-auto"><button class="btn btn-outline-primary">Update</button></div>
        </form>
        <form method="post" action="{{ route('blog.admin.category.delete',$category->id) }}" onsubmit="return confirm('Delete category? Blogs will be retained.')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger mt-2">Delete</button>
        </form>
    </div>
@endforeach
@endsection
