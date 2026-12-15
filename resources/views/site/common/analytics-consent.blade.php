<style>
#mentum-privacy{position:fixed;bottom:18px;left:18px;right:18px;max-width:480px;background:#fff;color:#143b72;border:1px solid #dbe2eb;border-radius:14px;padding:22px;box-shadow:0 8px 40px #0003;z-index:2147483000;text-align:left}
#mentum-privacy[hidden]{display:none} #mentum-privacy button{margin:5px 4px;padding:10px 14px;border:1px solid #143b72;border-radius:7px;background:white;color:#143b72;cursor:pointer} #mentum-privacy button[value=yes]{background:#143b72;color:white}
#mentum-privacy{box-sizing:border-box;max-height:85vh;overflow:auto;font-family:inherit;line-height:1.5}
#mentum-privacy h4{margin:0 32px 12px 0;font-size:22px;font-weight:700}
#mentum-privacy p{margin:0 0 12px;color:#475569;font-size:14px}
#mentum-privacy .mentum-close{position:absolute;right:8px;top:8px;border:0;font-size:24px;padding:0 8px}
#mentum-privacy .mentum-region-box{border-top:1px solid #dbe2eb;margin-top:12px;padding-top:12px}
#mentum-region-status{display:block;font-size:13px}
.mentum-cookie-link{background:none;border:0;padding:0;color:#666;font:inherit;cursor:pointer;text-decoration:none}
.mentum-cookie-link:hover,.mentum-cookie-link:focus-visible{text-decoration:underline;color:#143b72}
@media(max-width:540px){#mentum-privacy{left:10px;right:10px;bottom:10px;padding:16px}}
</style>

<section id="mentum-privacy" aria-label="Cookie preferences" @if(in_array(request()->cookie('mentum_analytics_consent'),['yes','no'],true)) hidden @endif>
<h4>Your privacy matters</h4>
<p>Essential cookies keep this website working. Optional analytics help us understand visits and admission interest. You can change your choice at any time.</p>
<form method="post" action="{{ url('/analytics/consent') }}">
@csrf
<button name="consent" value="yes" type="submit">Accept analytics</button>
<button name="consent" value="no" type="submit">Essential only</button>
</form>
@if(request()->cookie('mentum_analytics_consent') === 'yes')
<div class="mentum-region-box"><p>Optional: share your approximate area for regional analytics. GPS coordinates are not sent or stored.</p>
<button type="button" id="mentum-region">Allow location</button>
<span id="mentum-region-status" role="status"></span>
</div>
@endif
<button type="button" class="mentum-close" aria-label="Close privacy preferences" onclick="document.getElementById('mentum-privacy').hidden=true">×</button>
</section>
@if(request()->cookie('mentum_analytics_consent') === 'yes')
@php
    $tracking = \App\Support\PageCms::record('_tracking');
    $trackingMode = $tracking['mode'] ?? 'off';
@endphp
@if($trackingMode === 'ga4' && preg_match('/^G-[A-Z0-9]{4,20}$/D', $tracking['ga4'] ?? ''))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $tracking['ga4'] }}"></script>
<script>
window.dataLayer=window.dataLayer||[];
function gtag(){dataLayer.push(arguments);}
gtag('js',new Date());
gtag('config',@json($tracking['ga4']),{send_page_view:false});
gtag('event','page_view',{page_location:location.origin+location.pathname,page_referrer:''});
</script>
@elseif($trackingMode === 'gtm' && preg_match('/^GTM-[A-Z0-9]{4,20}$/D', $tracking['gtm'] ?? ''))
<script>
window.dataLayer=window.dataLayer||[];
window.dataLayer.push({'gtm.start':Date.now(),event:'gtm.js'});
(function(){const s=document.createElement('script');s.async=true;s.src='https://www.googletagmanager.com/gtm.js?id='+@json($tracking['gtm']);document.head.appendChild(s);})();
</script>
@endif
<script>
document.addEventListener('click', function(e){
    const el=e.target.closest('a,button,[data-book]');
    if(!el) return;
    const href=el.getAttribute('href')||'';
    let kind=null;
    if(/^tel:/i.test(href)) kind='phone';
    else if(/^(https?:\/\/(wa\.me|api\.whatsapp\.com|web\.whatsapp\.com)(\/|$)|whatsapp:)/i.test(href)) kind='whatsapp';
    else if(el.hasAttribute('data-book') || /enquir(e|y)|contact now/i.test(el.textContent.trim())) kind='enquiry_click';
    if(!kind) return;
    const eventName='mentum_'+kind;
    if(typeof window.gtag==='function') window.gtag('event',eventName,{page_location:location.origin+location.pathname});
    else if(Array.isArray(window.dataLayer)) window.dataLayer.push({event:eventName,page_path:location.pathname});
    const body=new URLSearchParams({_token:@json(csrf_token()),kind:kind,path:location.pathname});
    if(navigator.sendBeacon && navigator.sendBeacon(@json(url('/analytics/event')),body)) return;
    fetch(@json(url('/analytics/event')),{method:'POST',body:body,credentials:'same-origin',keepalive:true}).catch(()=>{});
},true);
</script>
@endif

@if(request()->cookie('mentum_analytics_consent') === 'yes')
<script>
(function(){
const button=document.getElementById('mentum-region'), status=document.getElementById('mentum-region-status');
button.addEventListener('click',function(){
if(!navigator.geolocation){status.textContent='Location unavailable.';return;}
status.textContent='Requesting permission to estimate your area…';
navigator.geolocation.getCurrentPosition(function(pos){
const places=[['Howrah',22.5958,88.2636],['Kolkata',22.5726,88.3639],['Uttarpara',22.67,88.35],['Serampore',22.75,88.34],['Chandannagar',22.87,88.38],['Chinsurah',22.90,88.39],['Durgapur',23.55,87.32],['Bardhaman',23.23,87.86]];
const lat=pos.coords.latitude,lon=pos.coords.longitude;
const ranked=places.map(p=>[p[0],Math.hypot((lat-p[1])*111,(lon-p[2])*103)]).sort((a,b)=>a[1]-b[1]);
const city=ranked[0][1]<=20 && pos.coords.accuracy<=10000?ranked[0][0]:'';
if(!city){status.textContent='Area could not be estimated.';return;}
fetch(@json(url('/analytics/region')),{method:'POST',credentials:'same-origin',body:new URLSearchParams({_token:@json(csrf_token()),city:city})}).then(r=>{status.textContent=r.ok?'Approximate area shared.':'Unable to save area.';}).catch(()=>{status.textContent='Unable to save area.';});
},()=>{status.textContent='Location not shared.';},{enableHighAccuracy:false,timeout:10000,maximumAge:300000});
});
})();
</script>
@endif
