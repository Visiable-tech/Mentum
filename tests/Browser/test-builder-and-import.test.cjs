// Samples the actual Blade JavaScript functions; no browser dependency.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const view = name => fs.readFileSync(path.resolve(__dirname,'../../resources/views/exam/'+name+'.blade.php'),'utf8');
function script(name){
    const s=view(name).match(/<script>([\s\S]*?)<\/script>/)[1]
      .replace(/\{\{[\s\S]*?\}\}/g,'null').replace(/@json\([^\n]*?\)/g,'null');
    new vm.Script(s);
    return s;
}
const builder=script('paper-form');
const preview=script('import-preview');
script('import-index');
const bankMatch=builder.match(/function bankMatch\(q,s\)\{[^\n]*\}/)[0];
const activeDef=builder.match(/const isActive=q=>[^\n]+/)[0];
const matchContext={cls:{value:'3'},s:{querySelector:()=>({value:'8'})}};
vm.createContext(matchContext);
vm.runInContext(bankMatch+'\n'+activeDef+'\nthis.match=bankMatch;this.active=isActive;',matchContext);
assert.equal(matchContext.match({class_id:3,subject_id:8,active:0},matchContext.s),true);
assert.equal(matchContext.match({class_id:4,subject_id:8,active:1},matchContext.s),false);
assert.equal(matchContext.match({class_id:3,subject_id:9,active:1},matchContext.s),false);
assert.equal(matchContext.active({active:0}),false);
assert.equal(matchContext.active({active:1}),true);
assert.equal(matchContext.active({active:'1'}),true);
const extract=(s,a,b)=>s.slice(s.indexOf(a),s.indexOf(b,s.indexOf(a)));
const elements={'paper-class':{},'paper-sections':{}};
const context={
    rows:[{class_subject_id:1},{class_subject_id:2},{class_subject_id:3}],
    mappings:[
        {id:1,class_id:3,class_name:'X',subject_name:'Physics'},
        {id:2,class_id:3,class_name:'X',subject_name:'Chemistry'},
        {id:3,class_id:4,class_name:'XI',subject_name:'Biology'}
    ],
    cards:[true,true,false].map(checked=>({querySelector:()=>({checked})})),
    createTest:{checked:true},testFields:{},busy:false,save:{},document:{getElementById:id=>elements[id]}
};
vm.createContext(context);
vm.runInContext(extract(preview,'    function selectedMappings(){','    function updateCount(){')+'\nthis.sync=syncTestSettings;',context);
assert.equal(context.sync(),true);
assert.equal(elements['paper-class'].textContent,'X');
assert.equal(elements['paper-sections'].textContent,'Physics (1) · Chemistry (1)');
assert.equal(context.save.textContent,'Import & create draft test');
context.cards[2]={querySelector:()=>({checked:true})};
assert.equal(context.sync(),false);
assert.equal(elements['paper-class'].textContent,'Multiple classes selected');
context.rows[2].class_subject_id=999;
assert.equal(context.sync(),false);
assert.equal(elements['paper-class'].textContent,'Unmapped questions');
context.createTest.checked=false;
context.sync();
assert.equal(context.testFields.hidden,true);
assert.equal(context.save.textContent,'Import selected questions');
console.log('PASS: Blade scripts parse; draft/active class-subject selection, import destinations, grouped subjects and mixed/unmapped class checks.');
