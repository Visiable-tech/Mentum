(function () {
    "use strict";
    // Keep the original image aspect ratio. If the artwork is too short
    // for the overlaid counselling card at a desktop width, stack the card
    // rather than crop the art or obscure content outside the banner.
    function initArtwork(hero) {
        const artwork = hero.querySelector('.mc-hero-artwork');
        const image = artwork?.querySelector('img');
        const card = hero.querySelector('.mc-hero-form');
        if (!image || !card) return;
        const fit = () => {
            if (!image.naturalWidth || !hero.classList.contains('mc-has-artwork')) return;
            const margins = getComputedStyle(card);
            const needed = card.getBoundingClientRect().height + (parseFloat(margins.marginTop) || 0) + (parseFloat(margins.marginBottom) || 0);
            const available = image.getBoundingClientRect().height;
            hero.classList.toggle('mc-art-stacked', window.innerWidth > 1100 && available + 1 < needed);
        };
        const failed = () => {
            artwork.hidden = true;
            hero.classList.remove('mc-has-artwork', 'mc-art-stacked');
        };
        image.addEventListener('load', fit);
        image.addEventListener('error', failed);
        if (image.complete) {
            if (image.naturalWidth) fit();
            else failed();
        }
        window.addEventListener('resize', fit, {passive: true});
        if ('ResizeObserver' in window) {
            const observer = new ResizeObserver(fit);
            observer.observe(image);
            observer.observe(card);
        }
    }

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

    // The original Mentum footer toggles header.fixedheader on scroll.
    // A detail-page-only sticky header keeps its space in the normal flow.
    // Measure both bars, not a hardcoded desktop height, for anchor offsets.
    function initProgrammeSections(main) {
        const tabs = main.querySelector('.mc-section-nav');
        const strip = main.querySelector('.mc-section-links');
        if (!tabs || !strip) return;
        const entries = Array.from(strip.querySelectorAll('a[href^="#"]')).map(link => ({
            link,
            section: document.getElementById(link.hash.slice(1))
        })).filter(item => item.section);
        if (!entries.length) return;

        const header = document.querySelector('body > header');
        if (header) header.classList.add('mc-program-sticky-header');
        let headerHeight = -1;
        let tabsHeight = -1;
        let current = null;
        let frame = null;

        function measure() {
            let offset = 0;
            if (header) {
                const style = getComputedStyle(header);
                const rect = header.getBoundingClientRect();
                if (style.display !== 'none' && ['sticky', 'fixed'].includes(style.position)) {
                    offset = Math.ceil(rect.height + Math.max(0, parseFloat(style.top) || 0));
                }
            }
            const barHeight = Math.ceil(tabs.getBoundingClientRect().height);
            if (headerHeight !== offset) {
                headerHeight = offset;
                main.style.setProperty('--mc-header-offset', offset + 'px');
            }
            if (tabsHeight !== barHeight) {
                tabsHeight = barHeight;
                main.style.setProperty('--mc-tabs-height', barHeight + 'px');
            }
        }

        function select(entry) {
            if (entry === current) return;
            current = entry;
            entries.forEach(({link}) => {
                const active = link === entry.link;
                link.classList.toggle('active', active);
                if (active) link.setAttribute('aria-current', 'location');
                else link.removeAttribute('aria-current');
            });
            // Reveal the active tab on narrow screens without scrolling the
            // document or taking keyboard focus away from the user.
            const bounds = strip.getBoundingClientRect();
            const item = entry.link.getBoundingClientRect();
            if (item.left < bounds.left + 8) strip.scrollLeft += item.left - bounds.left - 8;
            else if (item.right > bounds.right - 8) strip.scrollLeft += item.right - bounds.right + 8;
        }

        function update() {
            frame = null;
            measure();
            // Native anchors use the same measured scroll-margin plus a
            // small reading gap. Track the section nearest that line.
            const line = Math.max(headerHeight + tabsHeight, tabs.getBoundingClientRect().bottom) + 20;
            let active = entries[0];
            for (const entry of entries) {
                if (entry.section.getBoundingClientRect().top <= line) active = entry;
                else break;
            }
            select(active);
        }

        function schedule() {
            if (frame !== null) return;
            frame = window.requestAnimationFrame(update);
        }

        window.addEventListener('scroll', schedule, {passive: true});
        window.addEventListener('resize', schedule, {passive: true});
        window.addEventListener('load', schedule);
        window.addEventListener('hashchange', schedule);
        if ('ResizeObserver' in window) {
            const observer = new ResizeObserver(schedule);
            if (header) observer.observe(header);
            observer.observe(tabs);
        }
        if (header && 'MutationObserver' in window) {
            const observer = new MutationObserver(schedule);
            observer.observe(header, {attributes: true, attributeFilter: ['class', 'style']});
        }
        update();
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
        document.querySelectorAll('.mc-full-hero.mc-has-artwork').forEach(initArtwork);
        const main = document.querySelector('.mc-program');
        if (main) initProgrammeSections(main);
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
