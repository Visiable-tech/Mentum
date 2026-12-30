const test=require('node:test'),assert=require('node:assert/strict'),fs=require('node:fs'),path=require('node:path');
const root=path.resolve(__dirname,'../..'),read=f=>fs.readFileSync(path.join(root,f),'utf8');
const fees=read('resources/views/site/classroom-programs/fees.blade.php'), css=read('public/css/mentum-classroom-v2.css');
test('table keeps explicit layout and a mobile scroll container',()=>{
    assert.match(css,/\.mc-v2 \.mv-fee-table\{display:table;width:100%;min-width:500px/);
    assert.match(css,/\.mc-v2 \.mv-fee-table th,\.mc-v2 \.mv-fee-table td\{display:table-cell;text-align:center;vertical-align:middle;padding:15px 12px/);
    assert.match(css,/\.mc-v2 \.mv-fee-table thead th\{background:var\(--mv-navy\);color:white/);
    assert.match(css,/\.mv-fee-table-wrap\{width:100%;overflow-x:auto/);
    assert.match(css,/\.mv-fee-table small\{display:block/);
    assert.match(css,/data-fee-registration="1"/);
});
test('dynamic fee structure and registration amounts',()=>{
    for(const k of ['fees_col_duration','fees_col_admission','fees_col_tuition','fees_col_registration','fees_col_total','fee_notes','fees_button_label','fees_button_url']) assert.ok(fees.includes(k),k);
    assert.match(fees,/\$fees->isEmpty\(\)/);
    assert.match(fees,/ClassroomPrograms::total\(\$f\)/);
    assert.match(fees,/@if\(\$showRegistration\)<td>/);
    assert.match(fees,/route\('classroom.registration'/);
});
