/* Mentum CBT: server-authoritative timer, revisioned response queue and navigation. */
(function(root){
    'use strict';
    const answerPresent=value=>Array.isArray(value)?value.length>0:value!==null&&value!==undefined&&String(value).trim()!=='';
    const stateName=(record,visited)=>record?.review?(answerPresent(record.answer)?'reviewed':'review'):answerPresent(record?.answer)?'answered':visited?'visited':'unvisited';
    const summary=(questions,state,visited)=>questions.reduce((out,q)=>{
        const r=state[String(q.id)];
        if(answerPresent(r?.answer))out.answered++;
        if(r?.review)out.review++;
        if(!visited.has(String(q.id)))out.unvisited++;
        return out;
    },{answered:0,review:0,unvisited:0});
    const timerText=seconds=>[Math.floor(seconds/3600),Math.floor(seconds/60)%60,seconds%60].map(x=>String(x).padStart(2,'0')).join(':');
    const numericValid=value=>value.trim()===''||(/^[+-]?(?:\d+(?:\.\d*)?|\.\d+)(?:[eE][+-]?\d+)?$/.test(value.trim())&&Number.isFinite(Number(value)));
    const normalizeOptionIds=value=>Array.isArray(value)?[...new Set(value.map(Number))].sort((a,b)=>a-b):null;
    if(typeof module==='object'&&module.exports){module.exports={answerPresent,stateName,summary,timerText,numericValid,normalizeOptionIds};return;}

    const cfg=root.MentumCBT;if(!cfg||!cfg.questions?.length)return;
    const qs=cfg.questions, token=cfg.csrf, key=cfg.storageKey;
    const el=id=>document.getElementById(id);
    const byId=new Map(qs.map(q=>[String(q.id),q]));
    const sections=new Map();
    qs.forEach((q,index)=>{
        const id=String(q.section_id);
        if(!sections.has(id))sections.set(id,{name:q.section,indices:[]});
        sections.get(id).indices.push(index);
    });
    let state=Object.create(null),pending=Object.create(null),visited=new Set(),index=0;
    let currentInput=null,invalid=false,finished=false,submitting=false,blocked=false,expired=false,unsavedAtExpiry=false;
    let activeFlush=null,flushTimer=null,autoRetryAt=0;
    // The server still rejects writes after expires_at. The monotonic countdown
    // does not depend on changes to the device's wall clock.
    const deadline=performance.now()+Math.max(0,Number(cfg.remaining)*1000);
    const statuses={answered:'Answered',visited:'Not answered',unvisited:'Not visited',review:'Marked for review',reviewed:'Answered and marked for review'};

    function readAnswer(value){try{return typeof value==='string'?JSON.parse(value):value??null;}catch(e){return null;}}
    for(const [id,row] of Object.entries(cfg.saved||{})){
        if(!byId.has(String(id)))continue;
        state[id]={answer:readAnswer(row.answer),review:row.review===true||row.review===1||row.review==='1',revision:Number(row.revision)||0};
        visited.add(String(id));
    }
    try{
        const cached=JSON.parse(sessionStorage.getItem(key)||'{}');
        for(const id of cached.visited||[])if(byId.has(String(id)))visited.add(String(id));
        for(const [id,r] of Object.entries(cached.pending||{})){
            if(byId.has(id)&&Number.isSafeInteger(r.revision)&&r.revision>(state[id]?.revision||0)){
                state[id]=r;pending[id]=r;
            }
        }
        if(Number.isInteger(cached.index)&&qs[cached.index])index=cached.index;
    }catch(e){}
    let backupAvailable=true;
    function persist(){
        try{sessionStorage.setItem(key,JSON.stringify({pending,visited:[...visited],index}));}
        catch(e){backupAvailable=false;}
    }
    function message(text,error=false){el('sync').textContent=text;el('sync').classList.toggle('error',error);}
    function queueStatus(){
        const n=Object.keys(pending).length;
        if(n)message(n+' response change(s) awaiting save'+(backupAvailable?'':' · local backup unavailable'),!navigator.onLine);
        else message('All responses saved to server');
    }
    function scheduleFlush(delay=200){
        clearTimeout(flushTimer);flushTimer=setTimeout(()=>flush(),delay);
    }
    function change(answer,review,delay=150){
        if(finished||submitting||blocked||expired||performance.now()>=deadline)return false;
        const id=String(qs[index].id),old=state[id];
        if(JSON.stringify(old?.answer??null)===JSON.stringify(answer)&&!!old?.review===!!review)return true;
        const r={answer,review:!!review,revision:(old?.revision||0)+1};
        state[id]=r;pending[id]=r;persist();renderNavigator();queueStatus();scheduleFlush(delay);
        return true;
    }
    async function post(path,data){
        const controller=new AbortController(),timeout=setTimeout(()=>controller.abort(),8000);
        try{
            const res=await fetch(cfg.endpoint+path,{method:'POST',credentials:'same-origin',cache:'no-store',headers:{
                'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':token
            },body:JSON.stringify(data),signal:controller.signal});
            const body=await res.json().catch(()=>({}));
            return {ok:res.ok&&!res.redirected,status:res.redirected?401:res.status,body};
        }finally{clearTimeout(timeout);}
    }
    async function flush(){
        if(activeFlush)return activeFlush;
        if(finished||blocked||expired)return false;
        if(!navigator.onLine){queueStatus();return Object.keys(pending).length===0;}
        if(!Object.keys(pending).length){queueStatus();return true;}
        activeFlush=(async()=>{
            try{
                while(Object.keys(pending).length&&!finished&&!blocked&&!expired){
                    const [id,r]=Object.entries(pending)[0];
                    const res=await post('/save',{question:Number(id),...r});
                    if(res.body.expired){
                        expired=true;unsavedAtExpiry=true;message('Time expired. Recent unsaved responses cannot be confirmed.',true);return false;
                    }
                    if(res.body.conflict){
                        delete pending[id];persist();blocked=true;lockInputs(true);
                        message('This response changed in another window. Reload this page to restore the latest saved responses.',true);return false;
                    }
                    if([401,403,419].includes(res.status)){
                        blocked=true;lockInputs(true);message('Your session needs attention. Sign in again, then reopen the test in this tab.',true);return false;
                    }
                    if(res.status===422){
                        delete pending[id];persist();blocked=true;lockInputs(true);message('The server rejected a response. Reload and check the answer format before continuing.',true);return false;
                    }
                    if(!res.ok||!res.body.ok)throw new Error('Save failed');
                    // Do not clear a newer change made while this request was in flight.
                    if(pending[id]?.revision===r.revision)delete pending[id];
                    if(state[id]?.revision===r.revision)state[id].revision=Math.max(r.revision,Number(res.body.revision)||0);
                    persist();
                }
                queueStatus();return Object.keys(pending).length===0;
            }catch(e){message('Connection interrupted. '+Object.keys(pending).length+' change(s) waiting to retry.',true);return false;}
        })();
        try{return await activeFlush;}finally{activeFlush=null;}
    }
    function currentSection(){return sections.get(String(qs[index].section_id));}
    function renderNavigator(){
        const q=qs[index],section=currentSection(),id=String(q.id);
        const counts=summary(qs,state,visited);
        el('answered-count').textContent=counts.answered+' / '+qs.length+' answered';
        const percent=Math.round(counts.answered/qs.length*100);el('progress-percent').textContent=percent+'%';
        el('progress-bar').style.width=percent+'%';el('progress').setAttribute('aria-valuenow',percent);
        el('palette-section').textContent=section.name;
        el('sections').replaceChildren(...[...sections.entries()].map(([sid,s])=>{
            const b=document.createElement('button');b.type='button';b.className='cbt-tab';b.setAttribute('aria-selected',sid===String(q.section_id));
            const text=document.createElement('span');text.textContent=s.name;
            const badge=document.createElement('span');badge.className='tab-count';
            badge.textContent=s.indices.filter(j=>answerPresent(state[String(qs[j].id)]?.answer)).length+'/'+s.indices.length;
            b.append(text,badge);b.onclick=()=>navigate(s.indices[0]);return b;
        }));
        el('palette').replaceChildren(...section.indices.map(j=>{
            const cell=document.createElement('button'),qid=String(qs[j].id),name=stateName(state[qid],visited.has(qid));
            cell.type='button';cell.className='palette-cell '+name+(id===qid?' current':'');
            cell.textContent=String(j+1)+(name==='reviewed'?'✓':'');
            cell.title='Question '+(j+1)+' · '+statuses[name];cell.setAttribute('aria-label',cell.title);
            if(id===qid)cell.setAttribute('aria-current','true');
            cell.onclick=()=>navigate(j);return cell;
        }));
        el('summary-answered').textContent=counts.answered;
        el('summary-unanswered').textContent=qs.length-counts.answered;
        el('summary-review').textContent=counts.review;
        el('summary-unvisited').textContent=counts.unvisited;
    }
    function validateInput(){
        if(!currentInput)return true;
        const q=qs[index],raw=currentInput.value,trim=raw.trim();
        const valid=q.type==='numeric'?numericValid(raw)&&trim.length<=255:new TextEncoder().encode(raw).length<=20000;
        currentInput.classList.toggle('error',!valid);currentInput.setAttribute('aria-invalid',!valid);
        invalid=!valid;el('answer-message').textContent=valid?'':q.type==='numeric'?'Enter a valid number, or clear this response.':'Answer exceeds the allowed length.';
        if(valid)change((q.type==='numeric'?trim:raw.trim()===''?'':raw)||null,!!state[String(q.id)]?.review,350);
        return valid;
    }
    function render(){
        const q=qs[index],id=String(q.id),r=state[id]||{};
        visited.add(id);persist();
        el('number').textContent='Question '+(index+1)+' of '+qs.length;
        const typeLabels={single:'Single correct answer',multiple:'Multiple correct answers',numeric:'Numerical answer',descriptive:'Descriptive answer',assertion:'Assertion and reason',match:'Matching question',boolean:'True or false'};
        el('question-type').textContent=q.section+' · '+(typeLabels[q.type]||q.type)+' · '+(q.language||'English');
        el('positive').textContent='+'+q.positive+' marks';el('negative').textContent='−'+q.negative+' marks';
        el('question').innerHTML=q.description;
        const options=el('options');options.replaceChildren();currentInput=null;invalid=false;el('answer-message').textContent='';
        if(['numeric','descriptive'].includes(q.type)){
            el('options-label').textContent='Enter your answer';
            const input=document.createElement(q.type==='numeric'?'input':'textarea');
            input.className='field cbt-answer';input.value=r.answer??'';input.setAttribute('aria-label','Your answer');
            if(q.type==='numeric'){input.type='text';input.inputMode='decimal';input.maxLength=255;input.placeholder='Enter a numerical value';}
            else{input.rows=7;input.maxLength=20000;input.placeholder='Type your answer here';}
            input.addEventListener('input',validateInput);options.append(input);currentInput=input;
        }else{
            el('options-label').textContent=q.type==='multiple'?'Select all correct options':'Select one option';
            for(const [k,o] of q.options.entries()){
                const label=document.createElement('label');label.className='option-row';
                const input=document.createElement('input');input.type=q.type==='multiple'?'checkbox':'radio';input.name='answer-'+id;input.value=String(o.id);
                input.checked=(Array.isArray(r.answer)?r.answer.map(Number):[]).includes(Number(o.id));
                const letter=document.createElement('span');letter.className='option-letter';letter.textContent=String.fromCharCode(65+k);
                const content=document.createElement('div');content.className='option-text';content.innerHTML=o.content;
                input.setAttribute('aria-label','Option '+letter.textContent);
                input.onchange=()=>{
                    const chosen=[...options.querySelectorAll('input:checked')].map(x=>Number(x.value));
                    change(normalizeOptionIds(chosen.length?chosen:null),!!state[id]?.review);
                };
                label.append(input,letter,content);options.append(label);
            }
        }
        el('previous').disabled=index===0;
        el('next').textContent=index===qs.length-1?'Save response':'Save & next →';
        renderNavigator();
        root.MathJax?.typesetPromise?.([el('question'),options]).catch(()=>{});
    }
    function navigate(j){
        if(finished||submitting||blocked||expired||!validateInput())return;
        index=Math.max(0,Math.min(qs.length-1,j));render();
    }
    function mark(review){
        if(finished||submitting||blocked||expired||!validateInput())return;
        change(state[String(qs[index].id)]?.answer??null,review);
        navigate(Math.min(index+1,qs.length-1));
    }
    el('previous').onclick=()=>navigate(index-1);
    el('next').onclick=()=>mark(false);
    el('review').onclick=()=>mark(true);
    el('clear').onclick=()=>{
        if(finished||submitting||blocked||expired)return;
        change(null,false);render();
    };
    el('fullscreen').onclick=async()=>{
        try{
            if(document.fullscreenElement)await document.exitFullscreen();
            else if(document.documentElement.requestFullscreen)await document.documentElement.requestFullscreen();
        }catch(e){message('Full screen is not available in this browser.');}
    };
    document.addEventListener('fullscreenchange',()=>{el('fullscreen').textContent=document.fullscreenElement?'Exit full screen':'Full screen';});
    if(!document.documentElement.requestFullscreen)el('fullscreen').hidden=true;
    function showDialog(id){const modal=el(id);if(!modal.open)modal.showModal();}
    document.querySelectorAll('[data-close]').forEach(b=>b.onclick=()=>el(b.dataset.close).close());
    el('instructions-btn').onclick=()=>showDialog('instructions-dialog');
    function reviewDialog(forSubmit){
        if(blocked||expired||!validateInput())return;
        renderNavigator();el('dialog-title').textContent=forSubmit?'Submit examination?':'Test status';
        el('dialog-note').textContent=forSubmit?'Submission is final. Only answers confirmed by the server will be evaluated.':'You can close this window and continue the examination.';
        el('confirm-submit').hidden=!forSubmit;
        showDialog('submit-dialog');
    }
    el('status-btn').onclick=()=>reviewDialog(false);
    el('submit').onclick=()=>reviewDialog(true);
    function lockInputs(on){
        for(const x of document.querySelectorAll('#question input,#options input,#options textarea,#previous,#next,#review,#clear,#submit,#confirm-submit'))x.disabled=on||(x.id==='previous'&&index===0);
    }
    async function submit(auto=false){
        if(finished||submitting)return;
        if(!auto&&(blocked||!validateInput()))return;
        submitting=true;lockInputs(true);
        try{
            if(!auto){
                const saved=await flush();
                if(!saved||Object.keys(pending).length){message('Submission paused until all pending responses are saved. Reconnect and retry.',true);return;}
            }else{
                if(Object.keys(pending).length||invalid)unsavedAtExpiry=true;
                // Server expiry is authoritative; no optimistic response is submitted after the deadline.
                if(activeFlush)await activeFlush;
            }
            message('Submitting examination…');
            const res=await post('/submit',{});
            if(!res.ok||!res.body.ok)throw new Error('Not confirmed');
            finished=true;try{sessionStorage.removeItem(key);}catch(e){}
            location.replace(cfg.endpoint+(unsavedAtExpiry?'?unsaved=1':''));
        }catch(e){
            message('Submission not confirmed. Reconnect to finish. Your server deadline still applies.',true);
        }finally{
            submitting=false;if(!finished&&!expired&&!blocked)lockInputs(false);
        }
    }
    el('confirm-submit').onclick=()=>{el('submit-dialog').close();submit(false);};
    function tick(){
        const seconds=expired?0:Math.max(0,Math.ceil((deadline-performance.now())/1000));
        el('timer').textContent=timerText(seconds);el('clock').classList.toggle('urgent',seconds<=300);
        el('connection').textContent=navigator.onLine?'Online':'Offline';el('connection').classList.toggle('offline',!navigator.onLine);
        if(seconds===0||expired){
            if(!expired){expired=true;if(Object.keys(pending).length||invalid)unsavedAtExpiry=true;}
            lockInputs(true);
            if(!submitting&&!finished&&navigator.onLine&&Date.now()>=autoRetryAt){
                autoRetryAt=Date.now()+5000;submit(true);
            }
        }
    }
    root.addEventListener('online',()=>{if(expired)tick();else flush();});
    root.addEventListener('offline',tick);
    root.addEventListener('beforeunload',event=>{if(!finished&&Object.keys(pending).length){event.preventDefault();event.returnValue='';}});
    render();queueStatus();tick();flush();
    setInterval(tick,500);setInterval(()=>{if(!expired)flush();},3000);
})(typeof window==='object'?window:globalThis);
