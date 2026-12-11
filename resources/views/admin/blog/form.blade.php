@extends('admin.layout')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-lite.min.css">
<style>
    .blog-form .note-editable { min-height: 280px; }
    .blog-form .section-row .note-editable { min-height: 180px; }
</style>
<div class="card p-4 blog-form">
    <div class="d-flex justify-content-between mb-3">
        <h2>{{ $blog ? 'Edit Blog' : 'Create New Blog' }}</h2>
        <a href="{{ route('blog.admin.index') }}" class="btn btn-outline-secondary">All Blogs</a>
    </div>
    <form method="post" enctype="multipart/form-data" action="{{ route('blog.admin.save',['id'=>$blog->id ?? null]) }}">
        @csrf
        @foreach(['title'=>'Title','slug'=>'Page Slug'] as $field=>$label)
            <label class="form-label mt-3" for="{{ $field }}">{{ $label }} *</label>
            <input id="{{ $field }}" name="{{ $field }}" class="form-control" value="{{ old($field,$blog->$field ?? '') }}" required>
        @endforeach
        <label class="form-label mt-3">Category</label>
        <select name="category_id" class="form-select">
            <option value="">None</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id',$blog->category_id ?? null)==$category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <label class="form-label mt-3">Page Content *</label>
        <textarea name="body" class="form-control rich-editor" rows="12">{{ old('body', $blog ? ($blog->rich_body ? $blog->body : nl2br(e($blog->body))) : '') }}</textarea>
        <label class="form-label mt-3">Excerpt</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description',$blog->description ?? '') }}</textarea>
        <div class="row mt-3">
            <div class="col-md-6">
                <label class="form-label">Main Image</label>
                <input type="file" name="cover" class="form-control" accept="image/jpeg,image/png,image/webp">
                @if($blog?->cover)
                    <img class="mt-2 img-thumbnail" width="180" src="{{ asset('storage/'.$blog->cover) }}" alt="">
                @endif
            </div>
            <div class="col-md-6">
                <label class="form-label">Image ALT</label>
                <input name="alt" class="form-control" value="{{ old('alt',$blog->alt ?? '') }}">
            </div>
        </div>
        <hr>
        <h5>Additional Sections</h5>
        <div id="blog-sections">
            @foreach(old('sections',$sections->map(fn($s)=>(array)$s)->all()) as $key=>$section)
                <div class="section-row border rounded p-3 mb-3">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Section Title</label>
                            <input class="form-control" name="sections[{{ $key }}][title]" value="{{ $section['title'] }}" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label">Section Description</label>
                            <textarea class="form-control rich-editor" name="sections[{{ $key }}][body]" rows="8">{{ $section['body'] ?? '' }}</textarea>
                        </div>
                        <div class="col-md-1"><button type="button" class="btn btn-danger remove-section">−</button></div>
                    </div>
                </div>
            @endforeach
        </div>
        <button type="button" id="add-section" class="btn btn-success">+ Add Section</button>
        <hr>
        <h5>SEO Settings</h5>
        @foreach(['meta_title'=>'SEO Title','canonical_url'=>'Canonical URL','tags'=>'Tags (comma separated)'] as $field=>$label)
            <label class="form-label mt-3">{{ $label }}</label>
            <input name="{{ $field }}" class="form-control" value="{{ old($field,$blog->$field ?? '') }}">
        @endforeach
        <label class="form-label mt-3">SEO Description</label>
        <textarea name="meta_description" class="form-control" rows="4">{{ old('meta_description',$blog->meta_description ?? '') }}</textarea>
        <label class="form-label mt-3">Robots</label>
        <select name="noindex" class="form-select">
            <option value="0">Index, Follow</option>
            <option value="1" @selected(old('noindex',$blog->noindex ?? 0))>Noindex, Follow</option>
        </select>
        <label class="form-label mt-3">Scheduled publish date</label>
        <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at',$blog?->published_at ? date('Y-m-d\TH:i',strtotime($blog->published_at)) : '') }}">
        <div class="d-flex flex-wrap gap-2 mt-4">
            <button name="action" value="draft" class="btn btn-secondary">Save as Draft</button>
            <button name="action" value="publish" class="btn btn-primary">Publish Blog</button>
            <button name="action" value="schedule" class="btn btn-outline-primary">Schedule</button>
            @if($blog)
                <a class="btn btn-outline-secondary" target="_blank" href="{{ route('blog.admin.preview',$blog->id) }}">Preview Saved Blog</a>
            @endif
        </div>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-lite.min.js"></script>
<script>
    const editors = new Set();

    function initialize(element) {
        if (!window.jQuery || !jQuery.fn.summernote || editors.has(element)) return;
        const $element = jQuery(element);
        $element.summernote({
            height: element.closest('.section-row') ? 180 : 280,
            styleTags: ['p', 'blockquote', 'h2', 'h3', 'h4', 'h5', 'pre'],
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                ['para', ['ul', 'ol']],
                ['insert', ['link', 'imageUrl', 'table', 'hr']],
                ['history', ['undo', 'redo']],
                ['view', ['fullscreen', 'codeview']]
            ],
            buttons: {
                imageUrl: function (context) {
                    return jQuery.summernote.ui.button({
                        contents: '<span aria-hidden="true">Image URL</span>',
                        tooltip: 'Insert image URL',
                        click: function () {
                            const url = window.prompt('Enter an HTTPS image URL');
                            if (url && /^https?:\/\//i.test(url)) {
                                context.invoke('editor.insertImage', url);
                            }
                        }
                    }).render();
                }
            },
            callbacks: {
                onImageUpload: function () {
                    window.alert('Use Image URL to insert an inline image.');
                }
            }
        });
        editors.add(element);
    }


    const container = document.getElementById('blog-sections');
    let next = Date.now();
    document.getElementById('add-section').addEventListener('click', () => {
        const key = next++;
        const row = document.createElement('div');
        row.className = 'section-row border rounded p-3 mb-3';
        row.innerHTML = `<div class="row g-3">
            <div class="col-md-4"><label class="form-label">Section Title</label><input required class="form-control" name="sections[${key}][title]"></div>
            <div class="col-md-7"><label class="form-label">Section Description</label><textarea class="form-control rich-editor" name="sections[${key}][body]" rows="8"></textarea></div>
            <div class="col-md-1"><button type="button" class="btn btn-danger remove-section">−</button></div>
        </div>`;
        container.append(row);
        try { initialize(row.querySelector('textarea')); } catch (error) { console.error('Section editor:', error); }
    });
    container.addEventListener('click', async (event) => {
        const button = event.target.closest('.remove-section');
        if (!button) return;
        const row = button.closest('.section-row');
        const textarea = row.querySelector('textarea');
        if (editors.has(textarea)) {
            jQuery(textarea).summernote('destroy');
            editors.delete(textarea);
        }
        row.remove();
    });
    const title = document.getElementById('title');
    const slug = document.getElementById('slug');
    let manualSlug = Boolean(slug.value);
    slug.addEventListener('input', () => manualSlug = true);
    title.addEventListener('input', () => {
        if (!manualSlug) slug.value = title.value.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');
    });
    document.querySelectorAll('.rich-editor').forEach(element => {
        try { initialize(element); } catch (error) { console.error('Blog editor:', error); }
    });
    if (!window.jQuery || !jQuery.fn.summernote) {
        console.error('Summernote or jQuery failed to load. Check CDN requests.');
    }
    document.querySelector('.blog-form form').addEventListener('submit', () => {
        editors.forEach(element => { element.value = jQuery(element).summernote('code'); });
    });
</script>
@endsection
