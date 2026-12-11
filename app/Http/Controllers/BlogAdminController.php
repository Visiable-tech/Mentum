<?php

namespace App\Http\Controllers;

use App\Support\BlogHtml;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BlogAdminController extends Controller
{
    private function blogs()
    {
        return DB::table('publications')->where('kind', 'blog');
    }

    private function categories()
    {
        return DB::table('publication_categories')->where('kind', 'blog');
    }

    public function index(Request $request)
    {
        $query = $this->blogs();
        if ($request->filled('q')) {
            $query->where('title', 'like', '%'.substr((string) $request->input('q'), 0, 100).'%');
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }
        match ($request->input('status')) {
            'draft' => $query->whereNull('published_at'),
            'published' => $query->where('published_at', '<=', now()),
            'scheduled' => $query->where('published_at', '>', now()),
            default => null,
        };
        return view('admin.blog.index', ['rows' => $query->latest()->paginate(20)->withQueryString(), 'categories' => $this->categories()->get()]);
    }

    public function form(?int $id = null)
    {
        $blog = $id ? $this->blogs()->where('id', $id)->first() : null;
        abort_if($id && !$blog, 404);
        $sections = $blog ? DB::table('blog_sections')->where('publication_id', $id)->orderBy('position')->get() : collect();
        return view('admin.blog.form', ['blog' => $blog, 'sections' => $sections, 'categories' => $this->categories()->get()]);
    }

    public function save(Request $request, ?int $id = null)
    {
        $old = $id ? $this->blogs()->where('id', $id)->first() : null;
        abort_if($id && !$old, 404);
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'slug' => ['required','alpha_dash:ascii','max:180',Rule::unique('publications')->where('kind','blog')->ignore($id)],
            'category_id' => ['nullable',Rule::exists('publication_categories','id')->where('kind','blog')],
            'body' => 'required|string|max:200000',
            'description' => 'nullable|string|max:3000',
            'alt' => 'nullable|string|max:255',
            'tags' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:1000',
            'canonical_url' => 'nullable|url:http,https|max:2048',
            'noindex' => 'nullable|boolean',
            'published_at' => 'nullable|date',
            'cover' => 'nullable|image|mimes:jpeg,png,webp|max:5120',
            'sections' => 'nullable|array|max:100',
            'sections.*.title' => 'required|string|max:255',
            'sections.*.body' => 'nullable|string|max:200000',
            'action' => 'required|in:draft,publish,schedule',
        ]);
        if ($data['action'] === 'schedule' && empty($data['published_at'])) {
            return back()->withInput()->withErrors(['published_at' => 'Select a publish date.']);
        }
        $values = collect($data)->except(['sections','cover','action'])->all();
        $values['body'] = BlogHtml::clean($data['body']);
        $values['rich_body'] = true;
        $values['noindex'] = $request->boolean('noindex');
        $values['published_at'] = match ($data['action']) {
            'draft' => null,
            'publish' => $old && $old->published_at && strtotime($old->published_at) <= time() ? $old->published_at : now(),
            'schedule' => $data['published_at'],
        };
        $values['updated_at'] = now();
        $path = $request->file('cover')?->store('publications', 'public');
        if ($path) {
            $values['cover'] = $path;
        }
        try {
            $id = DB::transaction(function () use ($id, $values, $request, $data) {
                if ($id) {
                    $this->blogs()->where('id', $id)->update($values);
                } else {
                    $id = DB::table('publications')->insertGetId($values + ['kind'=>'blog','author_id'=>$request->user()->id,'created_at'=>now()]);
                }
                DB::table('blog_sections')->where('publication_id', $id)->delete();
                foreach (array_values($data['sections'] ?? []) as $position => $section) {
                    DB::table('blog_sections')->insert(['publication_id'=>$id,'title'=>$section['title'],'body'=>BlogHtml::clean($section['body'] ?? ''),'position'=>$position]);
                }
                return $id;
            });
        } catch (\Throwable $exception) {
            if ($path) Storage::disk('public')->delete($path);
            throw $exception;
        }
        if ($path && $old?->cover) Storage::disk('public')->delete($old->cover);
        return redirect()->route('blog.admin.edit', $id)->with('success', 'Blog saved.');
    }

    public function preview(int $id)
    {
        $row = $this->blogs()->where('id', $id)->first();
        abort_unless($row, 404);
        return response()->view('site.publications.detail', ['kind'=>'blog','row'=>$row,'items'=>collect(),'related'=>collect(),'sections'=>DB::table('blog_sections')->where('publication_id',$id)->orderBy('position')->get()])->header('X-Robots-Tag','noindex')->header('Cache-Control','private, no-store');
    }

    public function categoryIndex()
    {
        return view('admin.blog.categories', ['categories'=>$this->categories()->get()]);
    }

    public function categorySave(Request $request, ?int $id = null)
    {
        abort_if($id && !$this->categories()->where('id',$id)->exists(), 404);
        $data = $request->validate(['name'=>'required|string|max:200','slug'=>['required','alpha_dash:ascii','max:180',Rule::unique('publication_categories')->where('kind','blog')->ignore($id)]]);
        if ($id) $this->categories()->where('id',$id)->update($data+['updated_at'=>now()]);
        else DB::table('publication_categories')->insert($data+['kind'=>'blog','created_at'=>now(),'updated_at'=>now()]);
        return back()->with('success','Category saved.');
    }

    public function categoryDelete(int $id)
    {
        $this->categories()->where('id',$id)->delete();
        return back()->with('success','Category deleted.');
    }
}
