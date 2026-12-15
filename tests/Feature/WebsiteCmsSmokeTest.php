<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Support\PageCms;
class WebsiteCmsSmokeTest extends TestCase {
 public function test_public_pages_render():void {
  foreach(PageCms::PATHS as $path) {
   $this->get($path)->assertOk()->assertSee('rel="canonical"',false);
  }
 }
 public function test_seo_endpoints():void {
  $this->get('/sitemap.xml')->assertOk()->assertSee('<urlset',false);
  $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
 }
 public function test_admin_pages_require_login():void {
  foreach(['/admin/page-management','/admin/page-management/index','/admin/website-seo','/admin/website-global','/admin/student-results'] as $path) {
   $this->get($path)->assertRedirect('/admin/login');
  }
 }
 public function test_cms_fields_are_configured():void {
  foreach(PageCms::PAGES as $key=>$name) $this->assertNotEmpty(PageCms::fields($key),$name);
 }
}
