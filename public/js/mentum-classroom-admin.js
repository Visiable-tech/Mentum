(function(){
    'use strict';
    function setup() {
        const form=document.getElementById('mc-admin-form');
        if(!form)return;
        function rich(root){
            if(!window.jQuery?.fn?.summernote)return;
            root.querySelectorAll('textarea.mc-admin-rich').forEach(el=>{
                const $el=window.jQuery(el);
                if($el.next('.note-editor').length)return;
                $el.summernote({height:130,disableDragAndDrop:true,toolbar:[['style',['style']],['font',['bold','italic','underline','clear','superscript','subscript']],['para',['ul','ol','paragraph']],['insert',['link','table']],['view',['codeview','fullscreen']]]});
            });
        }
        const feeEditor=form.querySelector('.mc-fee-editor');
        function syncFeeRows(){
            if(!feeEditor)return;
            const rows=Array.from(feeEditor.querySelectorAll('[data-mc-fee-row]'));
            let published=0;
            for(const row of rows){
                if(row.querySelector('[data-mc-fee-visible]').value==='1')published++;
                let total=0, valid=true;
                for(const field of row.querySelectorAll('[data-mc-fee-amount]')){
                    const match=field.value.match(/^(\d+)(?:\.(\d{1,2}))?$/);
                    if(!match||Number(field.value)>10000000){valid=false;break;}
                    total+=Number(match[1])*100+Number((match[2]||'').padEnd(2,'0'));
                }
                row.querySelector('[data-mc-fee-total]').textContent=valid
                    ? new Intl.NumberFormat('en-IN',{style:'currency',currency:'INR',minimumFractionDigits:total%100?2:0,maximumFractionDigits:2}).format(total/100)
                    : '—';
            }
            feeEditor.querySelector('[data-mc-fee-published]').textContent=String(published);
            feeEditor.querySelector('[data-mc-fee-drafts]').textContent=String(rows.length-published);
            feeEditor.querySelector('[data-mc-fee-empty]').hidden=rows.length!==0;
        }
        if(feeEditor){
            feeEditor.addEventListener('input',syncFeeRows);
            feeEditor.addEventListener('change',syncFeeRows);
            syncFeeRows();
        }
        rich(form);
        form.addEventListener('click',e=>{
            const add=e.target.closest('[data-mc-add]'), remove=e.target.closest('[data-mc-remove]');
            if(add){
                const rep=add.closest('[data-mc-repeater]'), n=Number(rep.dataset.next);
                const fragment=rep.querySelector('template').content.cloneNode(true);
                fragment.querySelectorAll('[name]').forEach(el=>el.name=el.name.replace('NEW_INDEX',String(n)));
                const row=fragment.firstElementChild;
                rep.querySelector('[data-mc-rows]').append(fragment);rep.dataset.next=String(n+1);
                rich(row);row.querySelector('input:not([type=hidden]),textarea')?.focus();
            }
            if(remove){
                const row=remove.closest('[data-mc-row]');
                if(window.jQuery?.fn?.summernote)row.querySelectorAll('textarea.mc-admin-rich').forEach(el=>{const $el=window.jQuery(el);if($el.next('.note-editor').length)$el.summernote('destroy');});
                row.remove();
            }
            if(add||remove)syncFeeRows();
        });
        form.addEventListener('submit',()=>{
            const count=form.querySelector('[name=upload_count]');
            if(count)count.value=Array.from(form.querySelectorAll('input[type=file]')).reduce((n,input)=>n+(input.files?.length||0),0);
            if(window.jQuery?.fn?.summernote)form.querySelectorAll('textarea.mc-admin-rich').forEach(el=>{const $el=window.jQuery(el);if($el.next('.note-editor').length)el.value=$el.summernote('code');});
        });
    }
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',setup);else setup();
})();
