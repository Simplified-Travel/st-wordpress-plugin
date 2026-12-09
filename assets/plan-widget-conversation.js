(function(){var e={GenerationEvent:`document.generation.event`,GenerationThought:`document.generation.thought`,GenerationProgress:`document.generation.progress`,ActivityGenerated:`activity.generated`,ListGenerated:`list.generated`,MessageGenerated:`message.generated`,GenerationError:`document.generation.error`,GenerationOverloaded:`document.generation.overloaded`,PlannerLoaded:`planner.loaded`,PlanLoaded:`plan.loaded`,PlanCreated:`plan.created`,MessageSent:`message.sent`,PlanRegenerating:`plan.regenerating`,AnswersSaved:`answers.saved`,PlanShared:`plan.shared`,PlanCancelled:`plan.cancelled`,Restarted:`restarted`,Rendered:`rendered`,Error:`error`},t=[{value:`1`,label:`budget 1`},{value:`2`,label:`budget 2`},{value:`3`,label:`budget 3`},{value:`4`,label:`budget 4`},{value:`5`,label:`budget 5`}],n=[{value:`standard`,label:`tone standard`},{value:`humorous`,label:`tone humorous`},{value:`professional`,label:`tone professional`}];function r(){return{destination:``,country:``,arrive:``,depart:``,adults:1,children:0,infants:0,pets:0,budget:`3`,tone:`standard`,transport:[],likes:[],dislikes:[],detail:``}}var i=e=>{let t=Math.floor(Number(e));return Number.isFinite(t)&&t>0?t:0},a=e=>(Array.isArray(e)?e:[e]).filter(e=>typeof e==`string`).map(e=>e.trim()).filter((e,t,n)=>e!==``&&n.indexOf(e)===t);function o(e){let t=r(),n=(t,n)=>typeof e[t]==`string`?e[t].trim():n;return{destination:n(`destination`,t.destination),country:n(`country`,t.country),arrive:n(`arrive`,t.arrive),depart:n(`depart`,t.depart),adults:`adults`in e?i(e.adults):t.adults,children:i(e.children),infants:i(e.infants),pets:i(e.pets),budget:n(`budget`,t.budget),tone:n(`tone`,t.tone),transport:a(e.transport),likes:a(e.likes),dislikes:a(e.dislikes).filter(t=>!a(e.likes).includes(t)),detail:n(`detail`,t.detail)}}var s=864e5,c=e=>/^\d{4}-\d{2}-\d{2}$/.test(e)&&!Number.isNaN(Date.parse(e));function l(e,t){return Math.round((Date.parse(t)-Date.parse(e))/s)+1}function u(){let e=new Date,t=e=>String(e).padStart(2,`0`);return`${e.getFullYear()}-${t(e.getMonth()+1)}-${t(e.getDate())}`}function d(e,t={}){let n={};return e.destination||(n.destination=`destination required`),e.country||(n.country=`country required`),e.budget||(n.budget=`budget required`),e.adults<1&&(n.adults=`adults required`),!c(e.arrive)||!c(e.depart)?n.dates=`dates required`:e.depart<e.arrive?n.dates=`dates order`:e.arrive<(t.today??u())?n.dates=`dates past`:t.maxDays!==void 0&&l(e.arrive,e.depart)>t.maxDays&&(n.dates=`dates too long`),n}function f(e,t={}){let n={adults:e.adults};for(let t of[`children`,`infants`,`pets`])e[t]>0&&(n[t]=e[t]);let r={...e.likes.length>0?{likes:e.likes}:{},...e.dislikes.length>0?{dislikes:e.dislikes}:{},...e.detail?{detail:e.detail}:{}};return{quality:`balanced`,attributes:{...t.showTone!==!1&&e.tone?{tone:e.tone}:{},travelers:n,budget:{level:e.budget},destination:{country:e.country,description:e.destination},travel_dates:{arrive:e.arrive,depart:e.depart},...e.transport.length>0?{transportation:{preferred_modes:e.transport}}:{},...Object.keys(r).length>0?{preferences:r}:{}}}}function p(e,t){let n=f(t,{showTone:!1}).attributes;return{...e,attributes:{...e?.attributes,destination:n.destination,travel_dates:n.travel_dates,budget:n.budget}}}var m={destination:[`destination`,`country`],daterange:[`arrive`,`depart`],travelers:[`adults`,`children`,`infants`,`pets`],budget:[`budget`],preferences:[`likes`,`dislikes`,`detail`]},h=(e,t)=>Object.keys(m).flatMap(n=>{let r=e[n];return r&&t(r)?[...m[n]]:[]});function g(e={}){return h(e,e=>e.readOnly&&!e.hidden)}function _(e={}){return h(e,e=>e.hidden)}function v(e={},t){let n=[t,e.daterange?.maxDays].filter(e=>typeof e==`number`&&e>0);return n.length>0?Math.min(...n):void 0}function y(e,t={},n={}){let r={...e},a=e=>typeof e==`string`||typeof e==`number`?String(e).trim():void 0,o=(e,o,s,c)=>{let l=t[e];if(!l||n.lock&&!l.readOnly&&!l.hidden)return;let u=a(l.values[s]);u!==void 0&&u!==``&&(c===`text`?r[o]=u:r[o]=i(u))};return o(`destination`,`destination`,`description`,`text`),o(`destination`,`country`,`country`,`text`),o(`daterange`,`arrive`,`arrive`,`text`),o(`daterange`,`depart`,`depart`,`text`),o(`travelers`,`adults`,`adults`,`count`),o(`travelers`,`children`,`children`,`count`),o(`travelers`,`infants`,`infants`,`count`),o(`travelers`,`pets`,`pets`,`count`),o(`budget`,`budget`,`level`,`text`),r}function b(e,t){return t.id&&e.some(e=>e.id===t.id)?[...e]:[...e,t]}var x=e=>e.filter(e=>e.role===`assistant`).length,S=globalThis.SimplifiedTravel;S.SafeHtml;var C=S.html,w=S.raw;S.safeUrl;var T=e=>e!==void 0&&e<=10,E=(e,t,n)=>{if(t.hidden?.includes(n.name))return``;let r=n.error?t.errors[n.error]:void 0;return t.locked?.includes(n.name)?C`
            <div class="st-field st-field-fixed" data-st-field="${n.name}">
                <span class="st-label">${e.t(n.label)}</span>
                <span class="st-value" data-st-value="${n.name}">${n.display??``}</span>
            </div>
        `:C`
        <label class="st-field" data-st-field="${n.name}">
            <span class="st-label">${e.t(n.label)}</span>
            ${n.control}
            ${r?C`<span class="st-field-error" role="alert">${e.t(r)}</span>`:``}
        </label>
    `},D=(e,t)=>{let n=e.interests??[];if(n.length===0||e.hidden?.includes(`likes`))return``;let{likes:r,dislikes:i,detail:a}=e.values,o=t.t(`interests label`);if(e.locked?.includes(`likes`))return C`
            <div class="st-field st-field-fixed" data-st-field="interests">
                <span class="st-label">${o}</span>
                <span class="st-value" data-st-value="interests">${r.join(`, `)}</span>
            </div>
        `;let s=[...r,...i].filter(e=>!n.includes(e));return C`
        <fieldset class="st-field st-interests" data-st-field="interests">
            <legend class="st-label">${o}</legend>
            <div class="st-chips">
                ${[...n,...s].map(e=>C`<span class="st-chip">
                        <label class="st-chip-yes"><input type="checkbox" name="likes" value="${e}" ${r.includes(e)?`checked`:``} /><span>${e}</span></label>
                        <label class="st-chip-no"><input type="checkbox" name="dislikes" value="${e}" ${i.includes(e)?`checked`:``} aria-label="${t.t(`interests dislike`)} ${e}" /><span title="${t.t(`interests dislike`)} ${e}">✕</span></label>
                    </span>`)}
            </div>
            <label class="st-field" data-st-field="detail">
                <span class="st-label">${t.t(`interests detail label`)}</span>
                <textarea class="st-input" name="detail" rows="2">${a}</textarea>
            </label>
        </fieldset>
    `},O=(e,r)=>{let{values:i,errors:a}=e,o=e=>a[e]?`true`:`false`,s=(e,t,n,r,i=``)=>C`<input class="st-input" name="${e}" type="${t}" value="${n}" ${r?C`aria-invalid="${o(r)}"`:``} ${w(i)} />`,c=(e,t,n,i)=>C`<select class="st-select" name="${e}" ${i?C`aria-invalid="${o(i)}"`:``}>
            ${n.map(e=>C`<option value="${e.value}" ${e.value===t?`selected`:``}>${r.t(e.label)}</option>`)}
        </select>`;return C`
        <div class="st-fields">
            ${E(r,e,{name:`destination`,label:`destination label`,error:`destination`,display:i.destination,control:s(`destination`,`text`,i.destination,`destination`,`autocomplete="off"`)})}
            ${E(r,e,{name:`country`,label:`country label`,error:`country`,display:i.country,control:s(`country`,`text`,i.country,`country`,`autocomplete="country-name"`)})}
            ${E(r,e,{name:`arrive`,label:`arrive label`,error:`dates`,display:i.arrive,control:s(`arrive`,`date`,i.arrive,`dates`)})}
            ${E(r,e,{name:`depart`,label:`depart label`,display:i.depart,control:s(`depart`,`date`,i.depart,`dates`)})}
            ${E(r,e,{name:`adults`,label:`adults label`,error:`adults`,display:String(i.adults),control:s(`adults`,`number`,i.adults,`adults`,`min="1" inputmode="numeric"`)})}
            ${E(r,e,{name:`children`,label:`children label`,display:String(i.children),control:s(`children`,`number`,i.children,void 0,`min="0" inputmode="numeric"`)})}
            ${E(r,e,{name:`infants`,label:`infants label`,display:String(i.infants),control:s(`infants`,`number`,i.infants,void 0,`min="0" inputmode="numeric"`)})}
            ${E(r,e,{name:`pets`,label:`pets label`,display:String(i.pets),control:s(`pets`,`number`,i.pets,void 0,`min="0" inputmode="numeric"`)})}
            ${E(r,e,{name:`budget`,label:`budget label`,error:`budget`,display:r.t(t.find(e=>e.value===i.budget)?.label??``),control:c(`budget`,i.budget,t,`budget`)})}
            ${e.showTone?E(r,e,{name:`tone`,label:`tone label`,control:c(`tone`,i.tone,n)}):``}
            ${D(e,r)}
        </div>
    `},k=`.st-root .st-conversation{gap:var(--st-gap);padding:var(--st-gap);border:0;flex-direction:column;margin:0;display:flex}.st-root .st-opening{margin:0;padding:0}.st-root .st-messages{flex-direction:column;gap:10px;margin:0;padding:0;list-style:none;display:flex}.st-root .st-message{border-radius:var(--st-radius);max-width:85%;margin:0;padding:10px 14px;list-style:none}.st-root .st-message-assistant{color:var(--st-text);background:var(--st-bg-alt);align-self:flex-start}.st-root .st-message-user{color:var(--st-text);background:var(--st-bg);border:2px solid var(--st-primary);align-self:flex-end}.st-root .st-message-text{white-space:pre-wrap;overflow-wrap:anywhere}.st-root .st-message-who{clip:rect(0 0 0 0);white-space:nowrap;border:0;width:1px;height:1px;margin:-1px;padding:0;position:absolute;overflow:hidden}.st-root .st-composer{border:0;flex-direction:column;gap:8px;margin:0;padding:0;display:flex}.st-root .st-composer-input{resize:vertical;min-height:80px}.st-root .st-opening-actions{flex-wrap:wrap;gap:8px;margin:0;padding:0;display:flex}`,A=[`adults`,`children`,`infants`,`pets`,`tone`,`likes`],j=[`destination`,`country`,`arrive`,`depart`,`budget`],M={templates:{conversation:(e,t)=>{let n={values:e.values,errors:e.errors,submitting:!1,showTone:!1,locked:e.started&&!e.editing?j:e.locked,hidden:[...e.hidden??[],...A]},r=j.some(t=>!e.locked?.includes(t)&&!e.hidden?.includes(t)),i=(e,n)=>C`<button class="st-button st-answers-button" data-st-answers="${e}" type="button">
            ${t.t(n)}
        </button>`;return C`
        <form class="st-conversation" data-st="conversation" novalidate>
            <div class="st-opening">
                ${O(n,t)}
                ${e.editing?C`<p class="st-notice" role="note">${t.t(`edit warning`)}</p>`:``}
                ${e.answersFailed?C`<p class="st-error" role="alert">${t.t(`answers failed`)}</p>`:``}
                ${e.answersSaved?C`<p class="st-notice" role="status">${t.t(`answers saved`)}</p>`:``}
                ${e.editing?C`<p class="st-opening-actions">
                          ${i(`save`,`save answers`)} ${i(`discard`,`discard changes`)}
                      </p>`:e.started&&r&&!e.busy?C`<p class="st-opening-actions">${i(`edit`,`change answers`)}</p>`:``}
            </div>
            <ol class="st-messages" aria-live="polite">
                ${e.messages.map((e,n)=>C`
                        <li
                            class="st-message st-message-${e.role===`user`?`user`:`assistant`}"
                            data-st-key="message-${e.id??n}"
                            data-st-role="${e.role}"
                        >
                            <span class="st-message-who">${t.t(e.role===`user`?`you`:`assistant`)}</span>
                            <span class="st-message-text">${e.content}</span>
                        </li>
                    `)}
            </ol>
            ${e.busy?t.render(`progress`,{...e.progress,label:`working`}):``}
            ${e.failed?C`<div class="st-error" role="alert">${t.t(e.regenerationFailed?`regeneration failed`:`message failed`)}</div>`:``}
            ${e.stopped?C`<p class="st-notice" role="status">${t.t(`stopped`)}</p>`:``}
            <div class="st-composer">
                <label class="st-field st-composer-field" data-st-field="message">
                    <span class="st-label st-visually-hidden">${t.t(`message label`)}</span>
                    <textarea
                        class="st-input st-composer-input"
                        name="message"
                        rows="3"
                        placeholder="${t.t(`message placeholder`)}"
                        ${e.busy||e.editing?`disabled`:``}
                    >${e.draft}</textarea>
                </label>
                <button class="st-button st-send" type="submit" ${e.busy||e.editing?`disabled`:``}>
                    ${t.t(`send`)}
                </button>
            </div>
        </form>
    `}},messages:{"message label":`Your message`,"message placeholder":`Tell us what you would like, or ask a question…`,send:`Send`,you:`You`,assistant:`Assistant`,working:`Working on it…`,"change answers":`Change answers`,"edit warning":`Changing these answers may not fit what you have already talked about.`,"save answers":`Save answers`,"discard changes":`Discard changes`,"answers saved":`Your answers were saved. They apply from your next message.`,"answers failed":`Your answers could not be saved. Please try again.`,"message failed":`Something went wrong with that message. Please try sending it again.`},styles:k};function N(e,t){let n=e.planner?.questions,r=y(o(Object.fromEntries(new FormData(t).entries())),n,{lock:!0}),i=d(r,{maxDays:v(n,e.options.maxDays)});return e.kiosk={...e.kiosk,values:r,errors:i},Object.keys(i).length===0||(e.render(),e.root.querySelector(`[aria-invalid="true"]`)?.focus(),!1)}function P(e){e.kiosk.state===`chat`&&e.kiosk.started&&(e.kiosk.editing={...e.kiosk.values},e.kiosk.answersSaved=!1,e.kiosk.answersFailed=!1,e.render(),e.root.querySelector(`.st-opening input, .st-opening select`)?.focus())}function F(e){e.kiosk.editing&&(e.kiosk={...e.kiosk,values:e.kiosk.editing,errors:{},editing:void 0},e.render())}async function I(t,n){let r=t.options.planId;if(t.client&&r&&t.kiosk.editing&&N(t,n)){try{let n=p((await t.source.getPlan(r)).request,t.kiosk.values);if(await t.client.updateRequest(r,n),t.options.planId!==r)return;t.plan={...t.plan,request:n},t.kiosk.editing=void 0,t.kiosk.answersSaved=!0,t.kiosk.answersFailed=!1,t.emit(e.AnswersSaved,{id:r})}catch(n){if(t.options.planId!==r)return;t.kiosk.answersFailed=!0,t.emit(e.Error,n)}t.render()}}async function L(t,n){let{kiosk:r}=t;if(r.state!==`chat`)return;if(r.editing)return I(t,n);let i=n.querySelector(`textarea[name="message"]`),a=(i?.value??r.draft).trim(),o=!r.started;if(o&&!N(t,n))return;if(!a){t.render(),i?.focus();return}let s=t.kiosk,c=f(s.values,{showTone:!1}),l={role:`user`,content:a};s.messages=[...s.messages,l],s.assistantAtSend=x(s.messages),s.draft=``,s.failed=!1,s.regenFailed=!1,s.answersSaved=!1,s.state=`generating`,s.percent=void 0,s.thoughts=[],s.gap=!1,t.replaceOnContent=!!t.plan?.document,i&&(i.value=``),t.render();try{let n=t.options.planId;if(o||!n){try{n=await t.client.createPlan({request:c,locale:t.options.locale,mode:`conversational`})}catch(e){throw t.kiosk.messages=t.kiosk.messages.filter(e=>e!==l),t.kiosk.draft=a,e}t.options.planId=n,t.plan={id:n,status:`processing`,request:c},t.kiosk.started=!0,t.emit(e.PlanCreated,{id:n}),t.render()}t.emit(e.MessageSent,{content:a}),await t.follow(n,()=>t.client.sendMessage(n,a))}catch(e){t.fail(e)}}function R(e,t){let{state:n,values:r,errors:i,percent:a,thoughts:o,gap:s,messages:c,draft:l,started:u,failed:d}=e.kiosk,{editing:f,answersSaved:p,answersFailed:m,regenFailed:h}=e.kiosk,v=e.planner,y=n===`generating`,b=s?t.context(v).t(`progress gap`):void 0,x=n===`chat`&&!d&&e.plan?.status===`cancelled`;return[t.renderTemplate(`conversation`,{values:r,errors:i,locked:g(v?.questions),hidden:_(v?.questions),messages:c,draft:l,started:u,busy:y,failed:d,regenerationFailed:h,stopped:x,editing:!!f,answersSaved:p,answersFailed:m,progress:{values:r,percent:a,indeterminate:T(a),thought:o[0],thoughts:o,note:b,cancelable:!!e.options.planId}},v),e.plan?.document?t.renderPlan(e.plan,v,{...e.regeneration(),...e.pictures(),actions:e.actionsView()}):``,u&&!y?t.renderTemplate(`restart`,{failed:!!d},v):``].join(``)}var z=e=>!!e?.matches?.(`textarea[name="message"]`),B={version:`0.0.0`,...M,markup:R,submit:(e,t)=>void L(e,t),click(e,t){let n=t.closest(`[data-st-answers]`);if(!n)return!1;let r=n.closest(`form`),i=n.getAttribute(`data-st-answers`);return i===`edit`?P(e):i===`discard`?F(e):i===`save`&&r&&I(e,r),!0},input(e,t){z(t)&&(e.kiosk.draft=t.value)},keydown(e,t){let n=t.target;return t.key!==`Enter`||t.shiftKey||t.isComposing||!z(n)?!1:(t.preventDefault(),n.form?.dispatchEvent(new Event(`submit`,{bubbles:!0,cancelable:!0})),!0)},event(t,n,r){return n!==e.MessageGenerated||!r?.message?.content?!1:(t.kiosk.messages=b(t.kiosk.messages,{id:r.message.id==null?void 0:String(r.message.id),role:r.message.role===`user`?`user`:`assistant`,content:String(r.message.content)}),t.render(),!0)}},V=globalThis.SimplifiedTravel;if(!V?.registerFlow)throw Error(`Load plan-widget.js before plan-widget-conversation.js`);V.registerFlow(`conversation`,B)})();
//# sourceMappingURL=plan-widget-conversation.js.map