// Run from project root: node tests/Browser/import-preview-options.test.cjs
// Regression fixture: Summernote creates a nested textarea.note-codable
// for each original answer textarea. Exercise the actual preview functions
// with a small DOM/editor mock, not a live Laravel instance.
const fs = require('node:fs');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const path = require('node:path');
const blade = fs.readFileSync(path.join(__dirname,'../../resources/views/exam/import-preview.blade.php'),'utf8');
const script = blade.match(/<script>([\s\S]*?)<\/script>/)[1].replace(/\{\{[\s\S]*?\}\}/g,'null');
new vm.Script(script);
function extract(start,end){
  const a=script.indexOf(start),b=script.indexOf(end,a);
  assert(a>=0&&b>a, 'Function source not found: '+start);
  return script.slice(a,b);
}
const lifecycle = extract('    function optionEditor(wrapper)','    function initCrop(');
const keyLogic = extract('    function remapCorrectAnswer(','    function summary(');
const removeLogic = extract('        function removeOption(wrapper)','        function appendOption(');
const appendLogic = extract('        function appendOption(value=','        (row.options||[])');
const renumberLogic = extract('        function renumber(){','        function removeOption(wrapper)');

function runFixture(useSummernote){
 const rows=[{ options:['A','','<p>B<img src="/image.png"></p>','', 'C','D'], correct_answer:'F' }];
 const originalField=(k,value)=>({dataset:{field:k},value,classList:{contains:()=>false}});
 const answer=originalField('correct_answer',rows[0].correct_answer);
 const description=originalField('description','<p>Question</p>');
 const solution=originalField('solution','<p>Solution</p>');
 let optionNotice='',destroyed=0,serializeCount=0;
 const counts={add:false};
 // Minimal DOM simulation: wrappers contain the original textarea as a
 // direct child and the plugin's generated codeview textarea in a nested div.
 function element(tag){
    return {tag,children:[],dataset:{},className:'',textContent:'',value:'',
      classList:{contains(c){return this.owner.className.split(' ').includes(c)}},
      matches(selector){return selector==='textarea[data-option-editor]'&&this.tag==='textarea'&&Object.hasOwn(this.dataset,'optionEditor')},
      append(...children){for(const c of children){c.parent=this;this.children.push(c);}},
      remove(){this.parent.children.splice(this.parent.children.indexOf(this),1);},
      setAttribute(k,v){this[k]=v;},
      querySelector(selector){
        const all=this.children.flatMap(c=>[c,...descendants(c)]);
        if(selector==='label')return all.find(e=>e.tag==='label');
        if(selector==='.remove-option')return all.find(e=>e.className.includes('remove-option'));
        if(selector==='textarea')return all.find(e=>e.tag==='textarea');
        return null;
      }};
 }
 function makeElement(tag){const e=element(tag);e.classList.owner=e;return e;}
 function descendants(e){return e.children.flatMap(c=>[c,...descendants(c)]);}
 const options=makeElement('div');
 const body={hidden:false,querySelector(sel){return sel==='.option-list'?options:null;},
   querySelectorAll(sel){
     if(sel==='[data-field]')return [answer,description,solution];
     if(sel==='textarea.rich[data-field]')return useSummernote?[description,solution]:[];
     if(sel==='.option-rich textarea')return descendants(options).filter(e=>e.tag==='textarea');
     throw Error('Unexpected selector '+sel);
   },replaceChildren(){options.children=[];}};
 const header={setAttribute(){},textContent:''};
 const card={querySelector(sel){return sel==='.review-body'?body:header;}};
 const context={
   rows,cards:[card],opened:0,busy:false,pendingUploads:0,canEdit:useSummernote,
   confirmKey:{checked:true},i:0,row:rows[0],options,body,
   document:{createElement:makeElement},
   field:()=>answer,confirm:()=>true,alert:()=>{},
   htmlValue:el=>el.value,
   summary(){serializeCount++;},
   updateCount(){},
   refreshOptionNotice(){optionNotice=context.row.option_edit_notice||'';},
   editor(area){
     if(useSummernote){
       const ui=makeElement('div');ui.className='note-editor';
       const codable=makeElement('textarea');codable.className='note-codable';codable.value='';
       ui.append(codable);area.parent.append(ui);
     }
   },
   window:{jQuery:el=>({data:()=>useSummernote,summernote(op){
     if(op==='destroy'){
       destroyed++;
       // Simulate teardown firing a change callback after editor content changed.
       el.value='TEARDOWN';
       context.serialize(0);
     }
   }})}
 };
 vm.createContext(context);
 vm.runInContext(keyLogic+lifecycle+renumberLogic+removeLogic+appendLogic+
   ';this.append=appendOption;this.remove=removeOption;this.serialize=serialize;this.close=close;',context);
 function reopen(){
    body.hidden=false;context.opened=0;
    answer.value=rows[0].correct_answer;
    description.value=rows[0].description||'<p>Question</p>';
    solution.value=rows[0].solution||'<p>Solution</p>';
    for(const value of rows[0].options)context.append(value);
 }
 const plain=x=>JSON.parse(JSON.stringify(x));
 reopen();
 if(useSummernote)assert.equal(body.querySelectorAll('.option-rich textarea').length,12, 'Old broad selector incorrectly picks twelve textareas for six options');
 // Remove two interleaved blank entries; retain the rich HTML of B.
 context.remove(options.children[1]);
 context.remove(options.children[2]);
 const expected=['A','<p>B<img src="/image.png"></p>','C','D'];
 assert.deepEqual(plain(rows[0].options),expected);
 assert.equal(rows[0].correct_answer,'D');
 assert.equal(context.confirmKey.checked,false);
 assert.match(optionNotice,/renumbered/);
 // Close and reopen repeatedly. Neither helper textarea nor teardown
 // changes may get written back into the saved answer array.
 for(let cycle=0;cycle<5;cycle++){
   assert.equal(context.close(),true);
   assert.equal(context.opened,-1);
   assert.deepEqual(plain(rows[0].options),expected);
   assert.equal(rows[0].correct_answer,'D');
   assert.equal(rows[0].description,'<p>Question</p>');
   reopen();
   assert.equal(options.children.length,4);
   assert.deepEqual(options.children.map(w=>w.children.find(el=>el.matches('textarea[data-option-editor]')).value),expected);
 }
 // Edit a surviving option and save again.
 options.children[1].children.find(el=>el.matches('textarea[data-option-editor]')).value='<p>B edited</p>';
 context.close();
 assert.deepEqual(plain(rows[0].options),['A','<p>B edited</p>','C','D']);
 reopen();
 // Removing the correct option clears key, does not substitute one.
 context.remove(options.children[3]);
 context.close();
 assert.equal(rows[0].correct_answer,'');
 assert.deepEqual(plain(rows[0].options),['A','<p>B edited</p>','C']);
 assert(serializeCount>0);
 if(useSummernote)assert(destroyed>0);
 console.log('PASS:',useSummernote?'Summernote codeview helper + teardown mock':'Plain textarea', 'remove, close/reopen x5, edit, image HTML, correct-key remapping and clearing.');
}
runFixture(true);
runFixture(false);
