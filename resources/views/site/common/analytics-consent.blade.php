<form method="post" action="{{ url('/analytics/consent') }}" style="padding:12px;background:#f3f4f6;color:#172554;text-align:center;position:relative;z-index:2">
@csrf
@if(request()->cookie('mentum_analytics_consent') === 'yes')
<span>Optional analytics enabled.</span> <button name="consent" value="no" type="submit">Disable analytics</button>
@elseif(request()->cookie('mentum_analytics_consent') === 'no')
<button name="consent" value="yes" type="submit">Enable optional analytics</button>
@else
<span>Allow optional website analytics?</span>
<button name="consent" value="yes" type="submit">Allow</button>
<button name="consent" value="no" type="submit">Decline</button>
@endif
</form>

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
