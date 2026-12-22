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
        });
        form.addEventListener('submit',()=>{
            if(window.jQuery?.fn?.summernote)form.querySelectorAll('textarea.mc-admin-rich').forEach(el=>{const $el=window.jQuery(el);if($el.next('.note-editor').length)el.value=$el.summernote('code');});
        });
    }
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',setup);else setup();
})();
