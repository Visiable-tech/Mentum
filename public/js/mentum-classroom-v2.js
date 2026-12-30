(function(){
    'use strict';
    function init(){
        const main=document.querySelector('.mc-v2');
        if(!main)return;
        const stickyHeader=document.querySelector('body > header');
        stickyHeader?.classList.add('mv-sticky-header');
        const heroSection=main.querySelector('.mv-hero'),picture=heroSection?.querySelector('.mv-hero-picture'),image=picture?.querySelector('img'),card=heroSection?.querySelector('.mv-hero-form');
        if(image&&card){
            const fit=()=>{
                if(!image.naturalWidth || !heroSection.classList.contains('mv-full-art'))return;
                const needs=card.getBoundingClientRect().height+40;
                const available=heroSection.getBoundingClientRect().width*image.naturalHeight/image.naturalWidth;
                heroSection.classList.toggle('mv-art-stacked',window.innerWidth>767&&available<needs);
            };
            const fallback=()=>{
                picture.hidden=true;heroSection.classList.remove('mv-artwork','mv-full-art','mv-art-stacked');
                const copy=heroSection.querySelector('.mv-hero-copy');if(copy)copy.hidden=false;
            };
            image.addEventListener('load',fit);image.addEventListener('error',fallback);
            if(image.complete){if(image.naturalWidth)fit();else fallback();}
            window.addEventListener('resize',fit);
        }
        const tabs=main.querySelector('.mv-tabs');
        const links=Array.from(tabs?.querySelectorAll('a[href^="#"]')||[]);
        const pairs=links.map(a=>[a,document.getElementById(a.hash.slice(1))]).filter(x=>x[1]);
        const reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let offset=0,ticking=false,lastActive=null;
        function update(){
            // Only account for visible sticky/fixed header elements outside this page.
            const headers=Array.from(document.querySelectorAll('header, .header, .header-area, .main-header, .navbar, .sticky-header, #header')).filter(el=>!main.contains(el));
            offset=0;
            for(const el of headers){
                const r=el.getBoundingClientRect(), pos=getComputedStyle(el).position;
                if((pos==='sticky'||pos==='fixed')&&r.top<=5&&r.bottom>0)offset=Math.max(offset,r.bottom);
            }
            main.style.setProperty('--mv-top',Math.round(offset)+'px');
            const threshold=Math.max(offset+(tabs?.offsetHeight||0),tabs?.getBoundingClientRect().bottom||0)+25;
            let active=pairs[0];
            for(const p of pairs)if(p[1].getBoundingClientRect().top<=threshold)active=p;
            for(const [link] of pairs){if(active?.[0]===link)link.setAttribute('aria-current','location');else link.removeAttribute('aria-current');}
            if(active && active!==lastActive && tabs){
                const bounds=tabs.getBoundingClientRect(), item=active[0].getBoundingClientRect();
                if(item.left<bounds.left)tabs.scrollLeft+=item.left-bounds.left-5;
                else if(item.right>bounds.right)tabs.scrollLeft+=item.right-bounds.right+5;
                lastActive=active;
            }
            ticking=false;
        }
        function schedule(){if(!ticking){ticking=true;requestAnimationFrame(update);}}
        window.addEventListener('scroll',schedule,{passive:true});
        window.addEventListener('resize',schedule);
        for(const [link,section] of pairs)link.addEventListener('click',e=>{
            e.preventDefault();
            const y=section.getBoundingClientRect().top+window.scrollY-offset-(tabs?.offsetHeight||0)-18;
            window.scrollTo({top:Math.max(0,y),behavior:reduce?'auto':'smooth'});
            history.replaceState(null,'',link.hash);
        });
        window.addEventListener('load',schedule);
        if(window.ResizeObserver){const observer=new ResizeObserver(schedule);if(tabs)observer.observe(tabs);const header=document.querySelector('body > header');if(header)observer.observe(header);}
        update();
        const form=main.querySelector('[data-mv-enquiry]');
        const classes=form?.querySelector('[name=std_class]'), courses=form?.querySelector('[name=batch_id]');
        if(classes&&courses){
            const filter=()=>{
                for(const opt of courses.options){const matches=opt.dataset.class===classes.value;opt.disabled=!matches;opt.hidden=!matches;}
                if(courses.selectedOptions[0]?.disabled){const first=Array.from(courses.options).find(o=>!o.disabled);if(first)first.selected=true;}
            };
            classes.addEventListener('change',filter);filter();
        }
        const hero=main.querySelector('[data-mobile-alt]');
        if(hero){
            const mq=window.matchMedia('(max-width:767px)');
            const setAlt=()=>hero.alt=mq.matches?hero.dataset.mobileAlt:hero.dataset.desktopAlt;
            mq.addEventListener('change',setAlt);setAlt();
        }
        // Default to the generic silhouette if a supplied testimonial photo cannot load.
        for(const photo of main.querySelectorAll('[data-mv-review-photo]')){
            const fallback=()=>{photo.hidden=true;const avatar=photo.parentElement.querySelector('[data-mv-review-avatar]');if(avatar)avatar.hidden=false;};
            photo.addEventListener('error',fallback);
            if(photo.complete && !photo.naturalWidth)fallback();
        }
        initResults(main);
        const reviews=main.querySelector('[data-mv-reviews]');
        if(reviews){
            const slides=Array.from(reviews.querySelectorAll('[data-mv-review]'));
            let index=0;
            reviews.addEventListener('click',e=>{
                const button=e.target.closest('[data-mv-review-step]');
                if(!button||slides.length<2)return;
                index=(index+Number(button.dataset.mvReviewStep)+slides.length)%slides.length;
                slides.forEach((slide,i)=>slide.hidden=i!==index);
            });
        }
    }
    function initResults(main){
        const root=main.querySelector('[data-mv-results]');
        const track=root?.querySelector('[data-mv-result-track]');
        const slides=Array.from(track?.querySelectorAll('[data-mv-result-slide]')||[]);
        const controls=root?.querySelector('[data-mv-result-controls]');
        if(!track||slides.length<2||!controls)return;
        const count=controls.querySelector('[data-mv-result-count]'),pause=controls.querySelector('[data-mv-result-pause]');
        const motion=window.matchMedia('(prefers-reduced-motion: reduce)');
        let paused=motion.matches, hovering=false, focused=false, visible=!window.IntersectionObserver, nextIndex=0;
        let timer=null;
        const position=()=>Math.max(0,Math.min(slides.length-1,Math.round(track.scrollLeft/(track.clientWidth||1))));
        const updateCount=()=>{if(count)count.textContent=(position()+1)+' / '+slides.length;};
        const move=step=>{
            nextIndex=(position()+step+slides.length)%slides.length;
            track.scrollTo({left:nextIndex*track.clientWidth,behavior:motion.matches?'auto':'smooth'});
        };
        function syncTimer(){
            if(timer!==null){window.clearInterval(timer);timer=null;}
            if(!paused&&!hovering&&!focused&&visible&&!document.hidden&&!motion.matches)timer=window.setInterval(()=>move(1),5000);
        }
        function updatePause(){
            pause.textContent=paused?'Play':'Pause';
            pause.setAttribute('aria-label',paused?'Start automatic slide rotation':'Pause automatic slide rotation');
            pause.disabled=motion.matches;
        }
        track.addEventListener('scroll',updateCount,{passive:true});
        controls.addEventListener('click',e=>{
            const step=e.target.closest('[data-mv-result-step]');
            if(step){move(Number(step.dataset.mvResultStep));syncTimer();}
            if(e.target.closest('[data-mv-result-pause]')&&!motion.matches){paused=!paused;updatePause();syncTimer();}
        });
        // Pause while someone reads, swipes, tabs through controls, or leaves the page.
        root.addEventListener('pointerenter',()=>{hovering=true;syncTimer();});
        root.addEventListener('pointerleave',()=>{hovering=false;syncTimer();});
        root.addEventListener('focusin',()=>{focused=true;syncTimer();});
        root.addEventListener('focusout',e=>{if(!root.contains(e.relatedTarget)){focused=false;syncTimer();}});
        document.addEventListener('visibilitychange',syncTimer);
        motion.addEventListener('change',()=>{if(motion.matches)paused=true;updatePause();syncTimer();});
        if(window.IntersectionObserver)new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;syncTimer();},{threshold:0.2}).observe(root);
        controls.hidden=false;
        updatePause();updateCount();syncTimer();
    }
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
