// Small event/DOM fixture to exercise the real Phase 14A script without Laravel or Chromium.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');
const code = fs.readFileSync(path.join(__dirname,'../../public/js/mentum-classroom.js'),'utf8');
class Fake {
    constructor(classes = [], rect = {}) {
        this.classes = new Set(classes);
        this.classList = {
            contains: c => this.classes.has(c),
            remove: (...cs) => cs.forEach(c => this.classes.delete(c)),
            toggle: (c,on) => { if(on) this.classes.add(c); else this.classes.delete(c); }
        };
        this.dataset = {}; this.handlers = {}; this.children = [];
        this.rect = {right:0,height:0,...rect}; this.open = false; this.hidden = false;
    }
    add(...children){this.children.push(...children);return this;}
    addEventListener(name,fn){(this.handlers[name] ||= []).push(fn);}
    emit(name,event={}){for(const fn of this.handlers[name]||[]) fn({target:this,pointerType:'mouse',detail:1,preventDefault(){},stopPropagation(){},...event});}
    contains(element){return this===element||this.children.some(child=>child.contains(element));}
    querySelectorAll(selector) {
        const cls=selector.replace(/^\./,'');
        const out=[];
        for(const child of this.children) {
            if(child.classes.has(cls)) out.push(child);
            out.push(...child.querySelectorAll(selector));
        }
        return out;
    }
    querySelector(selector){return this.querySelectorAll(selector)[0] || null;}
    getBoundingClientRect(){return this.rect;}
    focus(){doc.activeElement=this;}
}
const outside=new Fake();
const root=new Fake(['mc-nav']);
const rootSummary=new Fake(['summary']);
const rootPanel=new Fake(['mc-nav-menu'],{right:1500});
const addGroup=()=>{
    const item=new Fake(['mc-nav-group']);
    const summary=new Fake(['summary']);
    const submenu=new Fake(['mc-nav-submenu'],{right:1530});
    const a=new Fake(['a']);
    submenu.add(a);item.add(summary,submenu);rootPanel.add(item);return {item,summary,submenu,a};
};
const jee=addGroup(),neet=addGroup();
root.add(rootSummary,rootPanel);
const doc=new Fake();doc.activeElement=outside;doc.documentElement={clientWidth:1440};doc.readyState='complete';
doc.getElementById=()=>null;doc.querySelector=()=>null;
doc.querySelectorAll=selector=>selector==='.mc-nav'?[root]:[];
const media={matches:true};
const win=new Fake();win.innerWidth=1440;win.matchMedia=()=>media;
const scheduled=[];
vm.runInNewContext(code,{document:doc,window:win,getComputedStyle:()=>({marginTop:'24px',marginBottom:'24px'}),setTimeout:fn=>{scheduled.push(fn);return scheduled.length;},clearTimeout:n=>{scheduled[n-1]=null;},WeakMap,WeakSet});
root.emit('pointerenter');assert(root.open);
assert.equal(root.dataset.align,'end','Root panel flips if it crosses the viewport');
jee.item.emit('pointerenter');assert(jee.item.open);assert.equal(jee.item.dataset.side,'left');
neet.item.emit('pointerenter');assert(neet.item.open);assert(!jee.item.open,'Only one stream open at a time');
doc.activeElement=neet.a;
root.emit('keydown',{key:'Escape',target:neet.a});assert(!neet.item.open);assert(root.open);assert.equal(doc.activeElement,neet.summary);
root.emit('keydown',{key:'Escape',target:neet.summary});assert(!root.open);assert.equal(doc.activeElement,rootSummary);
root.emit('pointerenter');assert(root.open);
doc.emit('click',{target:outside});assert(!root.open);
media.matches=false;
root.emit('pointerenter');assert(!root.open,'Touch/mobile should not open from hover');
root.open=true;root.emit('toggle');jee.item.open=true;jee.item.emit('toggle');neet.item.open=true;neet.item.emit('toggle');assert(neet.item.open&&!jee.item.open,'Native mobile disclosures close siblings');
doc.emit('focusin',{target:outside});assert(!root.open,'Moving focus outside closes root');
console.log('Phase 14A logic checks passed: nested hover/tap, overflow direction, Escape and focus.');
