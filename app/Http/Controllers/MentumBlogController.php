<?php

namespace App\Http\Controllers;

use App\Support\MentumBlog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MentumBlogController extends Controller
{
    public function index(Request $request)
    {
        // Query parameters are public: tolerate malformed input without a 500.
        $q = is_string($request->query('q')) ? trim(mb_substr($request->query('q'), 0, 100)) : '';
        $category = $request->query('category');
        $category = is_scalar($category) && ctype_digit((string) $category) && strlen((string) $category) <= 10 ? (int) $category : 0;

        $query = MentumBlog::published();
        if ($category > 0) $query->where('p.category_id', $category);
        if ($q !== '') $query->where(fn ($filter) => $filter->where('p.title', 'like', '%'.$q.'%')
            ->orWhere('p.description', 'like', '%'.$q.'%'));
        $rows = $query->orderByDesc('p.published_at')->orderByDesc('p.id')
            ->paginate(9)->appends(array_filter(['q' => $q, 'category' => $category]));
        $categories = DB::table('publication_categories')->where('kind', 'blog')->orderBy('name')->get();
        return view('site.blog.index', compact('rows', 'categories', 'q', 'category'));
    }

    public function article(string $slug)
    {
        $row = MentumBlog::published()->where('p.slug', $slug)->first();
        abort_unless($row, 404);
        $sections = DB::table('blog_sections')->where('publication_id', $row->id)->orderBy('position')->orderBy('id')->get();
        return view('site.blog.detail', [
            'row' => $row,
            'sections' => $sections,
            'related' => MentumBlog::related($row),
        ]);
    }
}
