(() => {
    'use strict';
    const config = window.diPlayers;
    const dialog = document.getElementById('di-auth');
    if (!config || !dialog) return;
    const form = dialog.querySelector('[data-di-auth-form]');
    const status = form.querySelector('[data-di-auth-status]');
    const toast = document.querySelector('[data-di-toast]');
    const favoritesKey = 'dnevne-igrice-omiljene';
    let session;
    let loading;
    let mode = new URL(location.href).searchParams.get('mode') === 'reset' ? 'reset' : 'login';
    let lastFocus;
    let favoriteQueue = Promise.resolve();
    const stored = key => { try { return localStorage.getItem(key); } catch { return null; } };
    const save = (key, value) => { try { if (value === null) localStorage.removeItem(key); else localStorage.setItem(key, value); } catch {} };
    const parseFavorites = text => { try { const list = JSON.parse(text); return Array.isArray(list) ? list.filter(id => typeof id === 'string' || typeof id === 'number').map(String).slice(0, 10) : []; } catch { return []; } };
    function announce(message, action) {
        toast.replaceChildren(document.createTextNode(message));
        if (action) { const button = document.createElement('button'); button.type = 'button'; button.textContent = action.label; button.addEventListener('click', action.run, {once:true}); toast.append(' ', button); }
        toast.hidden = false;
    }
    async function call(operation, values = {}) {
        if (!session) await getSession();
        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(), 20000);
        try {
            const response = await fetch(config.ajax, {method:'POST', credentials:'same-origin', cache:'no-store',
                body:new URLSearchParams({action:'di_player', operation, nonce:session.nonce, ...values}), signal:controller.signal});
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Zahtev nije sačuvan. Pokušaj ponovo.');
            return result;
        } finally { clearTimeout(timer); }
    }
    function setLocalFavorites(list) {
        save(favoritesKey, JSON.stringify(list));
        document.dispatchEvent(new CustomEvent('dnevneigre:favorites-loaded', {detail:{favorites:list}}));
    }
    function applySession(data) {
        session = data;
        form.querySelector('[data-di-mode="register"]').hidden=!data.registration;
        document.querySelectorAll('[data-di-account]').forEach(link => {
            link.href = data.authenticated ? config.account : config.login;
            link.querySelector('span').textContent = data.authenticated ? data.user.nickname : 'Prijavi se';
        });
        if (data.authenticated) {
            const owner = stored('di-favorite-owner');
            const guest = owner === null ? parseFavorites(stored(favoritesKey)) : [];
            if (owner === null) save('di-guest-favorites', JSON.stringify(guest));
            save('di-favorite-owner', String(data.user.id));
            setLocalFavorites(data.favorites);
            if (guest.some(id => !data.favorites.includes(id))) announce('Omiljene iz ovog pregledača možeš dodati nalogu.', {label:'Dodaj omiljene', run:async () => {
                try { const result = await call('favorites', {favorites:JSON.stringify([...new Set([...session.favorites,...guest])].slice(0,10))}); session.favorites=result.favorites;setLocalFavorites(result.favorites);announce('Omiljene su sačuvane na nalogu.'); } catch (error) {announce(error.message);}
            }});
        } else if (stored('di-favorite-owner') !== null) {
            save('di-favorite-owner', null);
            setLocalFavorites(parseFavorites(stored('di-guest-favorites')));
        }
    }
    async function getSession(force = false) {
        if (loading && !force) return loading;
        loading = (async () => {
            const controller = new AbortController();const timer=setTimeout(()=>controller.abort(),15000);
            try {
                const url=new URL(config.ajax);url.searchParams.set('action','di_player_session');
                const response=await fetch(url,{credentials:'same-origin',cache:'no-store',signal:controller.signal});
                if(!response.ok)throw new Error('Nalog trenutno nije dostupan.');
                const data=await response.json();applySession(data);return data;
            } finally {clearTimeout(timer);}
        })().finally(()=>{loading=null;});
        return loading;
    }
    function selectMode(next) {
        mode=next;
        const registration=next==='register';const lost=next==='lost';const reset=next==='reset';
        form.querySelectorAll('[data-di-mode]').forEach(button=>button.setAttribute('aria-pressed',String(button.dataset.diMode===next)));
        form.querySelector('[data-di-register]').hidden=!registration;
        form.elements.email.disabled=!registration;form.elements.email.required=registration;
        form.querySelector('[data-di-password]').hidden=registration||lost;
        form.elements.password.disabled=registration||lost;form.elements.password.required=!registration&&!lost;
        form.elements.password.autocomplete=reset?'new-password':'current-password';
        form.elements.login.hidden=reset;form.elements.login.required=!reset;form.querySelector('label[for="di-login"]').hidden=reset;
        form.querySelector('[data-di-submit]').textContent=registration?'Pošalji link za nalog':lost?'Pošalji link za novu lozinku':reset?'Sačuvaj novu lozinku':'Prijavi se';
        form.querySelector('[data-di-auth-copy]').textContent=registration?'Na imejl stiže link za postavljanje lozinke.':lost?'Unesi imejl ili korisničko ime svog naloga.':reset?'Izaberi novu lozinku od najmanje 12 znakova.':'Jedan nalog za sve naše dnevne igre.';
        status.textContent='';
    }
    async function open() {
        try { await getSession(); } catch { status.textContent='Prijava trenutno nije dostupna. Pokušaj ponovo.'; }
        if (typeof dialog.showModal !== 'function') { location.assign(config.login); return; }
        lastFocus=document.activeElement;selectMode(mode);dialog.showModal();
        (mode==='reset'?form.elements.password:form.elements.login).focus();
        document.dispatchEvent(new CustomEvent('dnevneigre:open-auth'));
    }
    dialog.querySelector('[data-di-close]').addEventListener('click',()=>dialog.close());
    dialog.addEventListener('click',event=>{if(event.target===dialog)dialog.close();});
    dialog.addEventListener('close',()=>{form.elements.password.value='';lastFocus?.focus();});
    document.addEventListener('click',async event=>{
        const trigger=event.target.closest('[data-di-open], [data-di-account], a[href]');
        if(!trigger)return;
        const href=trigger instanceof HTMLAnchorElement?new URL(trigger.href):null;
        const oldLogin=href?.origin===location.origin && /\/srbija-na-dlanu\/prijava\/?$/.test(href.pathname);
        const sharedURL=new URL(config.login);
        const sharedLogin=href?.origin===sharedURL.origin && href.pathname.replace(/\/$/,'')===sharedURL.pathname.replace(/\/$/,'') && href.searchParams.get('page_id')===sharedURL.searchParams.get('page_id') && !href.searchParams.has('key');
        if(!trigger.matches('[data-di-open], [data-di-account]')&&!oldLogin&&!sharedLogin)return;
        if(trigger.matches('[data-di-account]')&&session?.authenticated)return;
        event.preventDefault();open();
    });
    form.querySelectorAll('[data-di-mode]').forEach(button=>button.addEventListener('click',()=>selectMode(button.dataset.diMode)));
    async function claimGeography() {
        if(!config.sndAjax || !session?.authenticated)return {saved:false,failed:false};
        const pattern=new RegExp('^snd:v1:session:v(?:2|4):guest:(?:daily|practice):(?:district|municipality|city|river|mountain):(?:'+config.day+'|practice)$');
        let items=[];try{items=Object.keys(localStorage).filter(key=>pattern.test(key)).map(key=>({key,token:JSON.parse(localStorage.getItem(key))?.token})).filter(item=>typeof item.token==='string'&&/^[a-f0-9]{48}$/.test(item.token));}catch{}
        let saved=false,failed=false;
        for(const item of items){
            const controller=new AbortController();const timer=setTimeout(()=>controller.abort(),15000);
            try {
                const response=await fetch(config.sndAjax,{method:'POST',credentials:'same-origin',cache:'no-store',body:new URLSearchParams({action:'snd_game',route:'claim',_wpnonce:session.restNonce,payload:JSON.stringify({token:item.token})}),signal:controller.signal});
                const result=await response.json();
                if(response.ok&&result.state&&result.progress){saved=true;save(item.key,null);}
                else if(['snd_expired','snd_token','snd_new_day','snd_owner'].includes(result.code))save(item.key,null);
                else failed=true;
            }catch{failed=true;}finally{clearTimeout(timer);}
        }
        return {saved,failed};
    }
    async function reconcile() {
        const result=await claimGeography();await call('sync');
        if(result.failed)announce('Deo gostujućih rezultata još nije prenet.',{label:'Pokušaj ponovo',run:()=>reconcile().then(r=>{if(!r.failed)location.reload();}).catch(error=>announce(error.message))});
        return result;
    }
    async function finishLogin() {
        await getSession(true);
        await reconcile();
        location.assign(config.view==='login'?config.account:location.pathname+location.search);
    }
    form.addEventListener('submit',async event=>{
        event.preventDefault();const button=form.querySelector('[data-di-submit]');if(button.disabled)return;button.disabled=true;status.textContent='Sačekaj trenutak…';
        try {
            const result=await call(mode,Object.fromEntries(new FormData(form)));
            form.elements.password.value='';
            if(mode==='login')await finishLogin();
            else {selectMode('login');status.textContent=result.message;}
        }catch(error){status.textContent=error.name==='AbortError'?'Veza je prekinuta. Pokušaj ponovo.':error.message;}
        finally{button.disabled=false;}
    });
    document.addEventListener('dnevneigre:authenticated',()=>finishLogin().catch(error=>{status.textContent=error.message;announce('Prijava je uspela. Osveži stranicu da nastaviš.');}));
    document.querySelector('[data-di-logout]')?.addEventListener('click',async event=>{
        event.target.disabled=true;try{await call('logout');save('di-favorite-owner',null);setLocalFavorites(parseFavorites(stored('di-guest-favorites')));location.assign(config.account);}catch(error){announce(error.message);event.target.disabled=false;}
    });
    document.querySelector('[data-di-profile]')?.addEventListener('submit',async event=>{
        event.preventDefault();const output=event.target.querySelector('[data-di-profile-status]');output.textContent='Čuvanje…';
        try{await call('profile',Object.fromEntries(new FormData(event.target)));output.textContent='Podešavanja su sačuvana.';}catch(error){output.textContent=error.message;}
    });
    document.addEventListener('dnevneigre:favorites-changed',event=>{
        if(!session?.authenticated)return;
        const desired=event.detail.favorites;
        favoriteQueue=favoriteQueue.catch(()=>{}).then(async()=>{
            try{const result=await call('favorites',{favorites:JSON.stringify(desired)});session.favorites=result.favorites;}
            catch(error){setLocalFavorites(session.favorites);announce(error.message);}
        });
    });
    document.addEventListener('dnevneigre:completed',event=>{
        if(event.detail?.mode==='practice' || document.querySelector('[data-tk-game][data-preview="true"]'))return;
        const host=document.querySelector('.tk-result-summary, .oko-quiz, .vv-results:not([hidden]), .snd-game .snd-results');
        if(!host || host.querySelector('[data-di-result-actions]'))return;
        const group=document.createElement('div');group.className='di-result-account';group.dataset.diResultActions='1';
        if(!session?.authenticated){const button=document.createElement('button');button.type='button';button.dataset.diOpen='1';button.textContent='Sačuvaj rezultat na nalogu';group.append(button);}
        const ranking=document.querySelector('.di-game-ranking-link');if(ranking){const link=document.createElement('a');link.href=ranking.href;link.textContent='Pogledaj rang-listu →';group.append(link);}
        host.append(group);
    });
    getSession().then(async data=>{
        if(data.authenticated){const result=await reconcile();if(result.saved&&config.view==='day')location.reload();}
        else if(config.view==='login')open();
    }).catch(()=>{if(config.view==='login')open();});
})();
