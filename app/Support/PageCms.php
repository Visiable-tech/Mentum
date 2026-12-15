<?php
namespace App\Support;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class PageCms {
    const PAGES=['index'=>'Home','about'=>'About Us','msat'=>'MSAT','know-scholarship'=>'MSAT Scholarship','contact'=>'Contact Us','results'=>'Results'];
    const PATHS=['index'=>'/','about'=>'/about','msat'=>'/msat','know-scholarship'=>'/know-scholarship','contact'=>'/contact','results'=>'/results'];
    public static function fields($page) {return json_decode(file_get_contents(resource_path('page-cms/fields.json')),true)[$page]??[];}
    public static function record($page) {
        if (!Schema::hasTable('website_page_settings')) return [];
        $row=DB::table('website_page_settings')->where('page',$page)->first();
        return $row ? json_decode($row->settings,true)??[] : [];
    }
    public static function values($page) {return self::record($page)['content']??[];}
    public static function seo() {
        $page=array_search('/'.request()->path(),self::PATHS,true);
        if(request()->path()==='/') $page='index';
        return $page===false?[]:(self::record($page)['seo']??[]);
    }
}
