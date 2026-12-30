const test=require('node:test');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const vm=require('node:vm');
const root=path.resolve(__dirname,'../..');
const read=file=>fs.readFileSync(path.join(root,file),'utf8');

test('fee totals and visibility stay correct after edit and removal',()=>{
    const row=(values,visibility)=> {
        const amounts=values.map(value=>({value})), status={value:visibility}, total={};
        return {amounts,status,total,querySelectorAll:()=>amounts,querySelector:s=>s==='[data-mc-fee-visible]'?status:total,remove(){rows.splice(rows.indexOf(this),1);}};
    };
    const a=row(['15000','110000','0'],'1'),b=row(['30000','210000','0'],'0');
    const rows=[a,b], handles={},formHandles={}, published={},drafts={},empty={};
    const editor={
        querySelectorAll:()=>rows,
        querySelector:s=>({'[data-mc-fee-published]':published,'[data-mc-fee-drafts]':drafts,'[data-mc-fee-empty]':empty})[s],
        addEventListener:(name,fn)=>handles[name]=fn,
    };
    const form={querySelector:()=>editor,addEventListener:(name,fn)=>formHandles[name]=fn};
    vm.runInNewContext(read('public/js/mentum-classroom-admin.js'),{document:{readyState:'complete',getElementById:()=>form},window:{},Intl});
    assert.equal(a.total.textContent,'₹1,25,000');
    assert.equal(b.total.textContent,'₹2,40,000');
    assert.equal(published.textContent,'1');
    assert.equal(drafts.textContent,'1');
    b.status.value='1';a.amounts[2].value='0.05';handles.change();
    assert.equal(a.total.textContent,'₹1,25,000.05');
    assert.equal(published.textContent,'2');
    assert.equal(drafts.textContent,'0');
    a.amounts[2].value='-2';handles.input();
    assert.equal(a.total.textContent,'—');
    for(const r of [a,b]){
        formHandles.click({target:{closest:s=>s==='[data-mc-remove]'?{closest:()=>r}:null}});
    }
    assert.equal(published.textContent,'0');
    assert.equal(drafts.textContent,'0');
    assert.equal(empty.hidden,false);
});

test('public fee table and admin editor share the existing approval and amount fields',()=>{
    const admin=read('resources/views/admin/classroom-programs/form.blade.php');
    const editor=read('resources/views/admin/classroom-programs/fee-row.blade.php');
    const detail=read('resources/views/site/classroom-programs/detail.blade.php');
    const fees=read('resources/views/site/classroom-programs/fees.blade.php');
    const controller=read('app/Http/Controllers/ClassroomProgramAdminController.php');
    const site=read('app/Http/Controllers/ClassroomProgramController.php');
    const support=read('app/Support/ClassroomPrograms.php');
    assert.match(admin,/fee-editor/);
    assert.ok(admin.indexOf('fee_rows_complete')>admin.indexOf('name="active"'));
    assert.match(editor,/\[approved\]/);
    assert.match(editor,/Published — show on website/);
    assert.match(fees,/<table class="mv-fee-table"/);
    assert.match(fees,/ClassroomPrograms::total\(\$f\)/);
    assert.match(detail,/site.classroom-programs.fees/);
    assert.match(site,/Programs::fees\(\$program\['id'\]\)/);
    assert.match(support,/where\('approved',true\)/);
    assert.match(controller,/syncRows\('classroom_fee_options'/);
    assert.match(controller,/fee_rows_complete/);
    assert.match(admin,/Upcoming batch dates/i);
    assert.match(controller,/classroom_batch_dates/);
    assert.match(site,/Programs::dates/);
});
