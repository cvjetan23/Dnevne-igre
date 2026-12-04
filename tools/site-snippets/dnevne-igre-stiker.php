<?php
/** Site-wide Code Snippets entry. Not a standalone plugin. */
defined('ABSPATH') || exit;
if (!function_exists('di_site_shortcut_render')) {
    function di_site_shortcut_render() {
        if(is_admin()||is_feed()||is_embed()||wp_style_is('di-shortcut','enqueued')||wp_style_is('di-shortcut','done'))return;
        // The previous shared plugin owns this handle. Never render a second copy.
        $url=apply_filters('dnevne_igre_sticker_catalogue_url','https://dnevneigre.rs/#katalog');
        ?>
<style>.di-shortcut {
    position: fixed;
    z-index: 45;
    inset-inline-end: 0;
    top: 58%;
    transform: translateY(-50%);
    font: 730 14px/1.15 system-ui, sans-serif;
    pointer-events: none;
}
.di-shortcut .di-shortcut-link {
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    min-width: 44px;
    padding: 11px 8px;
    border: 1px solid #8069a176;
    border-inline-end: 0;
    border-radius: 15px 0 0 15px;
    background: #302244;
    color: #fff6ff !important;
    text-decoration: none !important;
    box-shadow: 0 5px 20px #17062639;
    pointer-events: auto;
}
.di-shortcut .di-shortcut-link:hover,
.di-shortcut[data-complete] .di-shortcut-link { background: #46306a; }
.di-shortcut .di-shortcut-link:focus-visible { outline: 3px solid #e3fc87 !important; outline-offset: -4px; }
.di-shortcut-caption { writing-mode: vertical-rl; white-space: nowrap; }
.di-shortcut-mark {
    display: grid;
    grid-template-columns: 1fr 1fr;
    grid-template-rows: 1fr 1fr;
    place-items: stretch;
    gap: 3px;
    width: 29px;
    height: 29px;
    box-sizing: border-box;
    padding: 5px;
    border-radius: 8px;
    background: #642ec8;
    transform: rotate(-9deg);
}
.di-shortcut-mark i { border-radius: 2px; background: #efe0ff; }
.di-shortcut-mark i:nth-child(2) { background: #ffc387; }
.di-shortcut-mark i:nth-child(3) { background: #e4fa85; }
.di-shortcut-mark i:nth-child(4) { background: #e5d4ff; }
.di-shortcut[data-complete] .di-shortcut-mark { box-shadow: 0 0 0 1px #e1c7ff60; }
.di-shortcut-sparks {
    position: absolute;
    inset-inline-start: 50%;
    top: 23px;
    width: 0;
    height: 0;
}
.di-shortcut-sparks i {
    position: absolute;
    width: 7px;
    height: 7px;
    border-radius: 2px;
    background: #e1f688;
    opacity: 0;
}
.di-shortcut-sparks i:nth-child(1) { --di-x: -51px; --di-y: -29px; }
.di-shortcut-sparks i:nth-child(2) { --di-x: -39px; --di-y: 33px; background: #ddaeff; }
.di-shortcut-sparks i:nth-child(3) { --di-x: 6px; --di-y: -41px; background: #ffc387; }
.di-shortcut-sparks i:nth-child(4) { --di-x: -57px; --di-y: 7px; background: #e7d6ff; }
.di-shortcut[data-celebrating] .di-shortcut-link { animation:di-shortcut-in .72s cubic-bezier(.22,.83,.37,1.18) both; }
.di-shortcut[data-celebrating] .di-shortcut-mark { animation:di-shortcut-roll .76s cubic-bezier(.2,.7,.25,1) both; }
.di-shortcut[data-celebrating] .di-shortcut-sparks i { animation:di-shortcut-spark .8s .16s ease-out both; }
.di-shortcut-status { position:absolute;width:1px;height:1px;padding:0;overflow:hidden;clip-path:inset(50%);white-space:nowrap; }
@keyframes di-shortcut-in {
    0% { transform:translateX(105%); }
    65% { transform:translateX(-6px); }
    100% { transform:translateX(0); }
}
@keyframes di-shortcut-roll {
    0% { transform:rotate(-105deg) scale(.56); }
    68% { transform:rotate(12deg) scale(1.08); }
    100% { transform:rotate(-9deg) scale(1); }
}
@keyframes di-shortcut-spark {
    0% { transform:translate(0,0) rotate(0) scale(.2); opacity:0; }
    20% { opacity:1; }
    100% { transform:translate(var(--di-x),var(--di-y)) rotate(110deg) scale(.3); opacity:0; }
}
@media(max-width:1100px) {
    .di-shortcut { top:auto;bottom:calc(max(12px,env(safe-area-inset-bottom)) + var(--di-shortcut-lift,0px));inset-inline-end:max(12px,env(safe-area-inset-right));transform:none; }
    .di-shortcut .di-shortcut-link { width:44px;height:44px;min-width:44px;min-height:44px;justify-content:center;padding:4px;border:1px solid #8069a176;border-radius:12px; }
    html:has(.di-shortcut) { scroll-padding-bottom: 64px; }
    .di-shortcut-caption,.di-shortcut-arrow { display:none; }
}
@media(prefers-reduced-motion:reduce) {
    .di-shortcut[data-celebrating] * { animation:none !important; }
}

.di-shortcut[data-obstructed]{visibility:hidden;pointer-events:none}.di-shortcut[data-obstructed] a{pointer-events:none}
</style>
<aside class="di-shortcut" data-di-shortcut aria-label="Dnevne igre"><a class="di-shortcut-link" href="<?php echo esc_url($url); ?>" aria-label="Dnevne igre"><span class="di-shortcut-mark" aria-hidden="true"><i></i><i></i><i></i><i></i></span><span class="di-shortcut-caption" aria-hidden="true">Dnevne igre</span><svg class="di-shortcut-arrow" aria-hidden="true" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 12 12 4m-6 0h6v6"/></svg></a><span class="di-shortcut-sparks" aria-hidden="true"><i></i><i></i><i></i><i></i></span><span class="di-shortcut-status" role="status"></span></aside>
<script>(() => {
    const copies=document.querySelectorAll('[data-di-shortcut]');if(copies.length>1){copies[copies.length-1].remove();return;}
    const shortcut = copies[0];
    if (!shortcut) return;
    const link = shortcut.querySelector('.di-shortcut-link');
    const caption = shortcut.querySelector('.di-shortcut-caption');
    const status = shortcut.querySelector('.di-shortcut-status');
    const messages = {
        sr: 'Zaigraj još igara', en: 'Play more games', de: 'Weitere Spiele spielen', ru: 'Сыграй в другие игры',
    };
    const labelForPage=()=>document.documentElement.lang==='sr-Cyrl'?'Заиграј још игара':(messages[document.documentElement.lang.split('-')[0].toLowerCase()]||messages.sr);

    let animation,frame;
    const fit=()=>{
        cancelAnimationFrame(frame);frame=requestAnimationFrame(()=>{
            shortcut.removeAttribute('data-obstructed');shortcut.style.setProperty('--di-shortcut-lift','0px');
            if(document.querySelector('dialog[open]')||document.activeElement?.closest('input,textarea,select')){shortcut.dataset.obstructed='';return;}
            if(!matchMedia('(max-width:1100px)').matches)return;
            for(let step=0;step<4;step++){
                shortcut.style.setProperty('--di-shortcut-lift',(step*52)+'px');const r=link.getBoundingClientRect();
                const hit=Array.from(document.querySelectorAll('button,input,textarea,select,a,summary')).some(el=>{if(shortcut.contains(el))return false;const q=el.getBoundingClientRect();return q.width>0&&q.height>0&&q.left<r.right+4&&q.right>r.left-4&&q.top<r.bottom+4&&q.bottom>r.top-4;});
                if(!hit)return;
            }shortcut.dataset.obstructed='';
        });
    };
    document.addEventListener('scroll',fit,{passive:true});window.addEventListener('resize',fit);document.addEventListener('focusin',fit);document.addEventListener('focusout',fit);new MutationObserver(fit).observe(document.body,{childList:true,subtree:true});fit();

    document.addEventListener('dnevneigre:completed', ({detail}) => {
        const label=labelForPage();
        shortcut.dataset.complete = '';
        caption.textContent = label;
        link.setAttribute('aria-label', label + ' – Dnevne igre');
        if (!detail?.animate) return;
        status.textContent = label;
        if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        clearTimeout(animation);
        delete shortcut.dataset.celebrating;
        void shortcut.offsetWidth;
        shortcut.dataset.celebrating = '';
        animation = setTimeout(() => delete shortcut.dataset.celebrating, 1050);
    });
})();
</script>
        <?php
    }
    add_action('wp_footer','di_site_shortcut_render',100);
}
