const test=require('node:test'),assert=require('node:assert/strict'),fs=require('node:fs'),path=require('node:path'),vm=require('node:vm');
const root=path.resolve(__dirname,'../..'),read=f=>fs.readFileSync(path.join(root,f),'utf8');
test('approved layout uses sticky tabs, separate learning app section and no results',()=>{
    const blade=read('resources/views/site/classroom-programs/detail.blade.php'),css=read('public/css/mentum-classroom-v2.css');
    assert.match(blade,/mv-filter/);
    assert.match(blade,/app_features/);
    assert.match(blade,/mv-msat/);
    assert.match(blade,/mv-reviews/);
    assert.doesNotMatch(blade,/mc-results|mc-faqs|\['results'\]/);
    assert.match(css,/\.mv-tabs\{position:sticky;top:var\(--mv-top\)/);
    assert.match(css,/\.mv-layout\{display:grid/);
    assert.match(css,/scroll-margin-top:calc\(var\(--mv-top\)/);
});
test('section scrolling, class/course filtering and review controls',()=>{
    function el(rect={}){return {rect:{left:0,right:0,top:0,bottom:0,...rect},attrs:{},handlers:{},dataset:{},getBoundingClientRect(){return this.rect;},setAttribute(k,v){this.attrs[k]=v;},removeAttribute(k){delete this.attrs[k];},addEventListener(k,fn){this.handlers[k]=fn;}};}
    const header=el({top:0,bottom:80});
    const tabs=el({top:80,bottom:140,left:0,right:400});tabs.offsetHeight=60;tabs.scrollLeft=0;
    const links=['overview','planner','fees'].map((id,i)=>Object.assign(el({left:i*100,right:(i+1)*100}),{hash:'#mv-'+id}));
    const sections=[el({top:160}),el({top:600}),el({top:1100})];
    tabs.querySelectorAll=()=>links;
    const options=[{dataset:{class:'11'},selected:true},{dataset:{class:'12'},selected:false}];
    const classes=Object.assign(el(),{value:'11'}),courses=Object.assign(el(),{options,get selectedOptions(){return options.filter(o=>o.selected);}});
    // Real HTML select enforces exclusive selection; simulate that constraint.
    options.forEach((opt,i)=>{let selected=i===0;Object.defineProperty(opt,'selected',{get:()=>selected,set:v=>{selected=v;if(v)options.filter(x=>x!==opt).forEach(x=>x.selected=false);}});});
    const form={querySelector:s=>s==='[name=std_class]'?classes:courses};
    const slides=[{hidden:false},{hidden:true}];
    const reviews=el();reviews.querySelectorAll=()=>slides;
    const main={contains:()=>false,style:{props:{},setProperty(k,v){this.props[k]=v;}},querySelector:s=>({' .mv-tabs':tabs,'.mv-tabs':tabs,'[data-mv-enquiry]':form,'[data-mv-reviews]':reviews})[s]||null};
    let scrolled,hash;const document={readyState:'complete',querySelector:s=>s==='.mc-v2'?main:null,querySelectorAll:()=>[header],getElementById:id=>sections[links.findIndex(l=>l.hash==='#'+id)]};
    const raf=[];const window={scrollY:0,matchMedia:()=>({matches:false}),addEventListener(){},scrollTo:x=>scrolled=x};
    vm.runInNewContext(read('public/js/mentum-classroom-v2.js'),{document,window,getComputedStyle:()=>({position:'fixed'}),requestAnimationFrame:fn=>raf.push(fn),history:{replaceState:(a,b,c)=>hash=c}});
    assert.equal(main.style.props['--mv-top'],'80px');
    assert.equal(links[0].attrs['aria-current'],'location');
    links[1].handlers.click({preventDefault(){}});
    assert.equal(scrolled.top,442);assert.equal(scrolled.behavior,'smooth');assert.equal(hash,'#mv-planner');
    assert.equal(options[1].disabled,true);classes.value='12';classes.handlers.change();assert.equal(options[0].disabled,true);assert.equal(options[1].selected,true);
    reviews.handlers.click({target:{closest:()=>({dataset:{mvReviewStep:'1'}})}});
    assert.equal(slides[0].hidden,true);assert.equal(slides[1].hidden,false);
});
