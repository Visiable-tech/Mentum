const assert=require('node:assert/strict');
const fs=require('node:fs');
const vm=require('node:vm');
const path=require('node:path');
const {answerPresent,stateName,summary,timerText,numericValid,normalizeOptionIds}=require('../../public/js/mentum-cbt.js');
assert.equal(answerPresent('0'),true);
assert.equal(answerPresent(0),true);
assert.equal(answerPresent(null),false);
assert.equal(answerPresent([]),false);
assert.equal(answerPresent('   '),false);
assert.equal(stateName({answer:[1],review:true},true),'reviewed');
assert.equal(stateName({answer:null,review:true},true),'review');
assert.equal(stateName({answer:[1],review:false},true),'answered');
assert.equal(stateName({answer:null,review:false},true),'visited');
assert.equal(stateName(null,false),'unvisited');
assert.deepEqual(summary([{id:1},{id:2},{id:3},{id:4}],{'1':{answer:[1],review:true},'2':{answer:'0',review:false},'3':{answer:null,review:true}},new Set(['1','2','3'])),{answered:2,review:2,unvisited:1});
assert.equal(timerText(0),'00:00:00');assert.equal(timerText(3661),'01:01:01');
for(const x of ['0','-0.25','1.5','2e3','.5','+3',''])assert.equal(numericValid(x),true);
for(const x of ['2x','Infinity','NaN','-','1e','1e500','0x10'])assert.equal(numericValid(x),false);
assert.deepEqual(normalizeOptionIds([12,2,12]),[2,12]);
assert.equal(normalizeOptionIds(null),null);
const source=fs.readFileSync(path.resolve(__dirname,'../../public/js/mentum-cbt.js'),'utf8');
new vm.Script(source);
for(const name of ['portal','schedules','cbt']){
    const blade=fs.readFileSync(path.resolve(__dirname,'../../resources/views/exam/'+name+'.blade.php'),'utf8');
    for(const match of blade.matchAll(/<script>([\s\S]*?)<\/script>/g)){
        const js=match[1].replace(/\{\{[\s\S]*?\}\}/g,'null')
            // The only @json in the CBT view is the completed-test storage key.
            .replace(/@json\([^;]*?(?=\);)/g,'null');
        new vm.Script(js);
    }
}
console.log('PASS: response states, zero answer, review, counts, timer, number validation, option IDs and scripts parse.');
