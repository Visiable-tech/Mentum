(function () {
    "use strict";
    function initClassroomMenu(menu) {
        const groups = Array.from(menu.querySelectorAll('.mc-nav-group'));
        const rootPanel = menu.querySelector('.mc-nav-menu');
        const hover = window.matchMedia('(min-width: 1025px) and (hover: hover) and (pointer: fine)');
        const timers = new WeakMap();
        const openedOnHover = new WeakSet();
        const summaryOf = details => details.querySelector('summary');

        function cancelClose(details) {
            if (timers.has(details)) clearTimeout(timers.get(details));
            timers.delete(details);
        }
        function close(details, restoreFocus = false) {
            cancelClose(details);
            openedOnHover.delete(details);
            if (restoreFocus) summaryOf(details)?.focus({preventScroll:true});
            details.open = false;
        }
        function closePeers(current) {
            for (const group of groups) {
                if (group !== current && group.open) close(group, group.contains(document.activeElement));
            }
        }
        function position(details) {
            if (!details.open || !hover.matches) return;
            const root = details === menu;
            const panel = root ? rootPanel : details.querySelector('.mc-nav-submenu');
            const key = root ? 'align' : 'side';
            delete details.dataset[key];
            if (panel && panel.getBoundingClientRect().right > document.documentElement.clientWidth - 12) {
                details.dataset[key] = root ? 'end' : 'left';
            }
        }
        function openFromHover(details) {
            cancelClose(details);
            if (!details.open) {
                if (details !== menu) closePeers(details);
                details.open = true;
                openedOnHover.add(details);
            }
            position(details);
        }

        for (const details of [menu, ...groups]) {
            details.addEventListener('pointerenter', event => {
                if (hover.matches && event.pointerType === 'mouse') openFromHover(details);
            });
            details.addEventListener('pointerleave', event => {
                if (!hover.matches || event.pointerType !== 'mouse') return;
                cancelClose(details);
                timers.set(details, setTimeout(() => {
                    // Do not remove the panel under a keyboard user.
                    if (!details.contains(document.activeElement)) close(details);
                }, 180));
            });
            summaryOf(details)?.addEventListener('click', event => {
                // The first mouse click on a menu already opened by hovering
                // pins it open; a subsequent click toggles it normally.
                if (hover.matches && event.detail > 0 && details.open && openedOnHover.has(details)) {
                    event.preventDefault();
                    openedOnHover.delete(details);
                }
            });
            details.addEventListener('toggle', () => {
                if (details.open) {
                    if (details !== menu) closePeers(details);
                    position(details);
                } else {
                    openedOnHover.delete(details);
                    if (details === menu) groups.forEach(group => close(group));
                }
            });
        }
        document.addEventListener('click', event => {
            if (!menu.contains(event.target)) close(menu);
        });
        document.addEventListener('focusin', event => {
            if (menu.open && !menu.contains(event.target)) close(menu);
        });
        menu.addEventListener('keydown', event => {
            if (event.key !== 'Escape' || !menu.open) return;
            const group = groups.find(item => item.open && item.contains(event.target));
            event.preventDefault();
            event.stopPropagation();
            close(group || menu, true);
        });
        window.addEventListener('resize', () => {
            position(menu);
            groups.forEach(position);
        }, {passive:true});
    }

    function init() {
        document.querySelectorAll('.mc-home').forEach(home => {
            const filters = home.querySelectorAll('[data-mc-filter]');
            filters.forEach(button => button.addEventListener('click', () => {
                filters.forEach(b => { const selected = b === button; b.classList.toggle('active', selected); b.setAttribute('aria-pressed', String(selected)); });
                home.querySelectorAll('.mc-card').forEach(card => { card.hidden = !!button.dataset.mcFilter && card.dataset.exam !== button.dataset.mcFilter; });
            }));
        });
        document.querySelectorAll('.mc-nav').forEach(initClassroomMenu);
        const form = document.getElementById('mc-registration-form');
        if (!form) return;
        const stream = document.getElementById('mc-reg-stream'), year = document.getElementById('mc-reg-class'), program = document.getElementById('mc-reg-program'), fee = document.getElementById('mc-reg-fee');
        if (!stream || !year || !program) return;
        const allPrograms = Array.from(program.options).slice(1).map(option => option.cloneNode(true));
        const session = document.getElementById('mc-reg-session');

        function filterPrograms() {
            const prior = program.value;
            program.options.length = 1;
            for (const option of allPrograms.filter(o=>(!stream.value || o.dataset.stream===stream.value)&&(!year.value || o.dataset.class===year.value))) program.add(option.cloneNode(true));
            program.value = Array.from(program.options).some(o=>o.value===prior) ? prior : '';
        }
        if (program.value) {
            stream.value = program.selectedOptions[0].dataset.stream;
            year.value = program.selectedOptions[0].dataset.class;
        }
        // The current registration form has no fee or coupon inputs.
        // Keep programme filtering and session information independent.
        if (!fee) {
            const syncSession = () => {
                if (session) session.value = program.selectedOptions[0]?.dataset.session || '';
            };
            const syncPrograms = () => { filterPrograms(); syncSession(); };
            stream.addEventListener('change',syncPrograms);
            year.addEventListener('change',syncPrograms);
            program.addEventListener('change',syncSession);
            syncPrograms();
            return;
        }
        // Compatibility with previously rendered fee-selection forms.
        const allFees = Array.from(fee.options).slice(1).map(option => option.cloneNode(true));
        const coupon=document.getElementById('mc-reg-coupon'), apply=document.getElementById('mc-reg-apply'), status=document.getElementById('mc-reg-coupon-status'), discount=document.getElementById('mc-reg-discount');
        let quoteVersion=0;
        const currency = new Intl.NumberFormat('en-IN',{style:'currency',currency:'INR', maximumFractionDigits:2});
        const fmt = n => currency.format(Number(n)/100);
        const syncAmount = () => {
            const choice = fee.selectedOptions[0], p = program.selectedOptions[0];
            ++quoteVersion; apply.disabled=!choice?.value; discount.textContent='—'; status.textContent='';
            session.value = choice?.dataset.session || p?.dataset.session || '';
            const valid = !!choice?.value && choice.dataset.program === program.value;
            const values = ['admission','tuition','registration'];
            values.forEach(key => document.getElementById('mc-reg-' + key).textContent = valid ? fmt(choice.dataset[key]) : '—');
            document.getElementById('mc-reg-total').textContent = valid ? fmt(values.reduce((sum,key)=>sum+Number(choice.dataset[key]),0)) : 'To be confirmed';
        };
        const syncFees = () => {
            const current = fee.value;
            fee.options.length = 1;
            for (const option of allFees.filter(o=>o.dataset.program===program.value)) fee.add(option.cloneNode(true));
            fee.value = Array.from(fee.options).some(o=>o.value===current) ? current : '';
            fee.required = fee.options.length > 1;
            syncAmount();
        };
        const syncPrograms = () => { filterPrograms(); syncFees(); };
        coupon.addEventListener('input',syncAmount);
        apply.addEventListener('click',async()=>{
            const code=coupon.value.trim(), selectedFee=fee.value, selectedProgram=program.value;
            if(!code || !selectedFee){status.textContent='Enter a coupon and select an approved fee option.';return;}
            const version=++quoteVersion;
            apply.disabled=true; status.textContent='Checking coupon…';
            try{
                const body=new URLSearchParams({_token:form.querySelector('[name=_token]').value,batch_id:selectedProgram,fee_id:selectedFee,coupon:code});
                const response=await fetch(form.dataset.quoteUrl,{method:'POST',body,credentials:'same-origin',headers:{Accept:'application/json'}});
                const data=await response.json();
                if(version!==quoteVersion)return;
                if(!response.ok)throw new Error(data.errors?.coupon?.[0]||data.errors?.fee_id?.[0]||'Coupon could not be applied.');
                discount.textContent='−'+fmt(data.discount_paise);
                document.getElementById('mc-reg-total').textContent=fmt(data.total_paise);
                status.textContent='Coupon applied. Amount will be checked again when you submit.';
            }catch(error){if(version===quoteVersion)status.textContent=error.message;}
            finally{if(version===quoteVersion)apply.disabled=false;}
        });
        stream.addEventListener('change',syncPrograms); year.addEventListener('change',syncPrograms);
        program.addEventListener('change',syncFees); fee.addEventListener('change',syncAmount);
        syncPrograms();
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded',init); else init();
})();
