<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Support\BlogHtml;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $rows = DB::table('batches')->orderBy('slug')->get()->map(function ($row) {
            $row->data = json_decode($row->content, true) ?: [];
            return $row;
        });
        $total = $rows->count();
        $published = $rows->where('active', 1)->count();
        $rows = $rows->filter(fn ($row) => (!$request->filled('q') || str_contains(strtolower($row->data['title'] ?? $row->slug), strtolower($request->q))) && (!$request->filled('exam') || ($row->data['exam'] ?? '') === $request->exam));
        return view('admin.courses.index', compact('rows', 'total', 'published'));
    }

    public function form($id = null)
    {
        $entry = $id ? DB::table('batches')->where('id', $id)->first() : null;
        abort_if($id && !$entry, 404);
        $c = $entry ? json_decode($entry->content, true) : [];
        return view('admin.courses.form', compact('entry', 'c'));
    }

    public function save(Request $request, $id = null)
    {
        $entry = $id ? DB::table('batches')->where('id', $id)->first() : null;
        abort_if($id && !$entry, 404);
        $d = $request->validate([
            'slug' => ['required','alpha_dash','max:120',Rule::unique('batches')->ignore($id)],
            'title'=>'required|string|max:255','exam'=>'required|in:IIT-JEE,NEET,Board,Foundation','class'=>'required|in:7,8,9,10,11,12,Dropper',
            'duration'=>'required|string|max:100','hours'=>'required|string|max:50','subjects'=>'required|string|max:255',
            'fee'=>'nullable|string|max:100','card_title'=>'nullable|string|max:255','button_text'=>'nullable|string|max:80',
            'card_features'=>'nullable|string|max:2000','sections'=>'nullable|array:0,1,2','sections.*'=>'array|max:50','sections.*.*'=>'array:0,1','sections.*.*.0'=>'required|string|max:255','sections.*.*.1'=>'nullable|string|max:30000',
            'faqs'=>'nullable|array|max:50','faqs.*'=>'array:0,1','faqs.*.0'=>'required|string|max:255','faqs.*.1'=>'required|string|max:30000',
            'fees'=>'nullable|array|max:50','fees.*'=>'array:0,1','fees.*.0'=>'required|string|max:150','fees.*.1'=>'required|numeric|min:0|max:10000000',
            'installments'=>'nullable|array|max:50','installments.*'=>'array:0,1,2','installments.*.0'=>'required|string|max:150','installments.*.1'=>'required|numeric|min:0|max:10000000','installments.*.2'=>'nullable|date_format:Y-m-d',
            'description'=>'nullable|string|max:30000','seo_title'=>'nullable|string|max:255','seo_description'=>'nullable|string|max:500','active'=>'nullable|boolean',
        ]);
        $c = $entry ? json_decode($entry->content,true) : [];
        foreach (['title','exam','class','duration','hours','subjects','fee','card_title','button_text','seo_title','seo_description'] as $key) {
            $c[$key] = $d[$key] ?? '';
        }
        $c['description'] = BlogHtml::clean($d['description'] ?? '');
        $c['sections'] = [];
        for ($i=0; $i<3; $i++) {
            $c['sections'][] = array_values(array_map(fn($row)=>[$row[0],BlogHtml::clean($row[1]??'')], $d['sections'][$i]??[]));
        }
        $c['faqs'] = array_values(array_map(fn ($row) => [$row[0], BlogHtml::clean($row[1])], $d['faqs'] ?? []));
        foreach (['fees','installments'] as $key) $c[$key] = array_values($d[$key] ?? []);
        $c['card_features'] = array_values(array_filter(array_map('trim', explode("\n", $d['card_features']??''))));
        $values = ['slug'=>$d['slug'],'content'=>json_encode($c,JSON_THROW_ON_ERROR),'active'=>$request->boolean('active'),'updated_at'=>now()];
        if ($entry) DB::table('batches')->where('id',$id)->update($values);
        else DB::table('batches')->insert($values+['created_at'=>now()]);
        return redirect()->route('courses.index')->with('success','Course saved successfully.');
    }

    public function delete($id)
    {
        abort_unless(DB::table('batches')->where('id',$id)->delete(),404);
        return redirect()->route('courses.index')->with('success','Course deleted.');
    }
}
