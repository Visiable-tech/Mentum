<?php
namespace App\Support;
class WebsiteGlobal {
 public static function defaults(): array {
 return [
 'logo'=>'/images/mentum-logo.png','favicon'=>'/images/favicon.png','logo_alt'=>'Mentum',
 'cta'=>'Contact Now','cta_url'=>'/contact','footer_about'=>'Mentum Education provides structured academic coaching for NEET, IIT JEE and Foundation students.',
 'address'=>'241, 31, Grand Trunk Rd, Liluah, Howrah, West Bengal 711204','phone'=>'9163315008','phone2'=>'9163213008','email'=>'mentumneetjee@gmail.com',
 'facebook'=>'','instagram'=>'','linkedin'=>'','whatsapp'=>'919163315008','copyright'=>'All rights reserved by Mentum Howrah',
 'popup_enabled'=>true,'popup_delay'=>5,'popup_title'=>'Enquire Now','popup_submit'=>'Submit','popup_exclude'=>'msat,careers,thank-you',
 'header_links'=>[
 ['label'=>'Home','url'=>'/','group'=>''],['label'=>'About','url'=>'/about','group'=>''],['label'=>'Classroom','url'=>'/classroom','group'=>''],
 ['label'=>'Mentum Scholarship cum Admission Test (MSAT)','url'=>'/msat','group'=>'Scholarship'],['label'=>'Know Your Scholarship','url'=>'/know-scholarship','group'=>'Scholarship'],
 ['label'=>'Results','url'=>'/results','group'=>''],['label'=>'Contact Us','url'=>'/contact','group'=>'']],
 'footer_links'=>[['label'=>'Classroom','url'=>'/classroom'],['label'=>'MSAT','url'=>'/msat'],['label'=>'About Us','url'=>'/about'],['label'=>'Results','url'=>'/results'],['label'=>'Contact Us','url'=>'/contact']],
 'testimonials'=>[]
 ];
 }
 public static function settings(): array { return array_replace(self::defaults(), PageCms::record('_global')); }
 public static function safeLink($value): bool {
 return is_string($value) && !preg_match('/[\\\\\\x00-\\x20]/',$value) && (preg_match('~^/(?!/)~',$value) || (filter_var($value,FILTER_VALIDATE_URL) && in_array(parse_url($value,PHP_URL_SCHEME),['http','https'],true)));
 }
}
