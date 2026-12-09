// Local WordPress user flow. Never run this with production credentials or origin.
const { chromium } = require(process.env.PLAYWRIGHT_MODULE || 'playwright-core');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const origin = process.env.PK_BASE_URL || 'http://127.0.0.1:8788';
if (!/^http:\/\/(127\.0\.0\.1|localhost)(:\d+)?$/.test(origin)) throw Error('Local test origin required');
const T = require(path.resolve('plugins/pod-kljucem/node_modules/three/build/three.cjs'));
const auth = JSON.parse(fs.readFileSync(process.env.PK_ADMIN_JSON));
const recipes = new Map();
for (const vector of JSON.parse(fs.readFileSync(process.env.PK_VECTORS))) {
    const {id,version,construction} = vector.puzzle;
    if (construction?.assembly === 'workbench-v1' && version > (recipes.get(id)?.puzzle.version ?? 0)) recipes.set(id,vector);
}
const out = process.env.PK_ARTIFACTS || '/tmp';
const idle = p => p.waitForFunction(() => document.querySelector('#pk-app')?.getAttribute('aria-busy') === 'false');
const snapshot = state => Object.fromEntries(state.parts.map(part => [part.id, part.value]));

async function observe(page) {
    await page.evaluate(async () => {
        const entry = [...document.scripts].find(script => /\/assets\/dist\/game\.js/.test(script.src));
        const source = await (await fetch(entry.src)).text();
        const chunk = source.match(/\.\/renderer-[\w-]+\.js/)[0];
        const { PuzzleRenderer } = await import(new URL(chunk, entry.src));
        const draw = PuzzleRenderer.prototype.draw;
        const hit = PuzzleRenderer.prototype.hit;
        PuzzleRenderer.prototype.hit = function (event) {
            const result = hit.call(this,event);
            window.__pkLastHit = result.id;
            return result;
        };
        PuzzleRenderer.prototype.draw = function () {
            if (this.craft?.workbench) {
                window.__pkRenderer = this;
                window.__pkPose = Object.fromEntries(this.rendered);
                window.__pkView = { projection: this.camera.projectionMatrix.toArray(), inverse: this.camera.matrixWorldInverse.toArray(), distance: this.orbit.radius };
                window.__pkTrace.push(window.__pkPose);
            }
            return draw.call(this);
        };
        window.__pkTrace = [];
        window.__pkEvents = [];
        for (const type of ['pointerdown','pointerup']) document.querySelector('#pk-stage').addEventListener(type,event=>{
            const renderer = window.__pkRenderer;
            window.__pkEvents.push({type,tag:event.target.tagName,locked:renderer.locked,animation:!!renderer.animation,queued:renderer.strokes.length});
        },true);
    });
    await page.locator('#pk-camera').click();
}

async function motion(page, target) {
    await page.waitForFunction(expected => Object.entries(expected).every(([part, value]) => window.__pkPose?.[part] === value), target);
}

async function reply(page, command, trigger) {
    const response = page.waitForResponse(r => r.url().includes('/pod-kljucem/v1/'+(command==='start'?'start':'action')) &&
        r.request().method() === 'POST' && (command === 'start' || r.request().postDataJSON()?.command === command));
    const [sent] = await Promise.all([response,trigger()]);
    const data = await sent.json();
    await idle(page);
    return {status:sent.status(), data};
}

function contactPoint(id, part, values, shape) {
    if (shape === 'covered-rail-block') {
        return {
            'bridge-pin':[.065+.53*values['bridge-pin'],1.267,.865],
            bridge:[-.453,1.157,.865-.27*values.bridge],
            token:[-.64+.32*values.token,.893,.16],
            interlock:[1.241,.827,1.346+.61*values.interlock],
            drawer:[2.151+.48*values.drawer,-.366,0],
        }[part];
    }
    if (id === 'slovoslagaceva-kaseta') {
        return {
            'near-type': [.6+.34*values['near-type'],.893,.625], 'far-type': [-.48-.34*values['far-type'],.893,.197],
            reader: [.218,.974,.84-.43*values.reader], latch: [-.972+.63*values.latch,1.103,-.27],
            tray: [0,-.27,1.559+.60*values.tray], counter: [1.07,.846,-.95],
        }[part];
    }
    if (id === 'signalna-skrinja') {
        if (part.endsWith('-signal')) {
            // The front rim remains reachable while the grip turns under its stationary bridge.
            return [(part==='west-signal'?-.94:.94)+.125,.966,1.203];
        }
        return { stop:[-.25,.893,.679+.28*values.stop], selector:[-.64+.21*values.selector,.965,.44], lid:[0,.811,-.27] }[part];
    }
    if (id === 'kolosecni-blok') {
        return {
            'bridge-pin':[.328+.53*values['bridge-pin'],1.082,.248],
            bridge:[0,.862,1.114-.27*values.bridge], token:[-.64+.32*values.token,.894,.16],
            interlock:[.64,.644,.48+.61*values.interlock], drawer:[2.28+.48*values.drawer,-.382,0],
        }[part];
    }
    if (id === 'merna-stega') {
        return {
            wheel:[.05,1.426,-.10], rule:[.36,.603,.59+.34*values.rule],
            catch:[.115+.6*values.catch,.46,-.30], carriage:[0,-.442,1.478+.5*values.carriage],
            cover:[.27,-.075,.70+.5*values.carriage],
        }[part];
    }
    if (id === 'filmski-magazin') {
        return {
            safety:[-.182+.53*values.safety,.69,.21], winder:[-.84,.69,.21],
            pressure:[-.045-.61*values.pressure,.996,1.09], cassette:[0,-.463,1.378+.41*values.cassette],
            shield:[.602,-.088,.48+.41*values.cassette],
        }[part];
    }
    return {
        fork: [1.29+.32*values.fork,.11,1.782], 'upper-pin':[0,1.176+.245*values['upper-pin'],1.754],
        'lower-pin': [0,-.956-.245*values['lower-pin'],1.754], collar:[.505,.11,1.576+.52*values.carrier],
        carrier: [0,.11,1.819+.52*values.carrier], cover:[.355,.695,.85+.52*values.carrier],
    }[part];
}

async function screenPoint(page, xyz) {
    if (await page.locator('#pk-bubble').isVisible()) await page.locator('#pk-bubble-close').click();
    await page.locator('canvas').evaluate(canvas => canvas.scrollIntoView({block:'center'}));
    await page.waitForTimeout(160);
    const rect = await page.locator('canvas').boundingBox();
    const camera = await page.evaluate(() => window.__pkView);
    const point = new T.Vector3(...xyz).applyMatrix4(new T.Matrix4().fromArray(camera.inverse)).applyMatrix4(new T.Matrix4().fromArray(camera.projection));
    return {x:rect.x+(point.x+1)*rect.width/2, y:rect.y+(1-point.y)*rect.height/2};
}

async function hitAt(page, xyz) {
    const {x,y} = await screenPoint(page,xyz);
    return page.evaluate(({x,y})=>window.__pkRenderer.hit({clientX:x,clientY:y}).id,{x,y});
}

async function tap(page, xyz, touch, part) {
    const {x,y} = await screenPoint(page,xyz);
    const where = await page.evaluate(({x,y,part}) => {
        const offsets = part ? [0,4,-4,8,-8,12,-12] : [0];
        for (const dx of offsets) for (const dy of offsets) {
            const at = {x:x+dx,y:y+dy};
            if (document.elementFromPoint(at.x,at.y)?.tagName!=='CANVAS') continue;
            const hit = window.__pkRenderer.hit({clientX:at.x,clientY:at.y});
            if (!part || hit.id===part) return at;
        }
        return null;
    },{x,y,part});
    assert(where,'Visible physical contact: '+(part||xyz.join(',')));
    if (touch) await page.touchscreen.tap(where.x,where.y);
    else await page.mouse.click(where.x,where.y);
}

async function tapDuringHeartbeat(page, xyz) {
    const path = '**/pod-kljucem/v1/action';
    const heartbeat = request => request.url().endsWith('/pod-kljucem/v1/action') && request.postDataJSON()?.command === 'heartbeat';
    let release;
    const pause = new Promise(resolve => { release = resolve; });
    const hold = async route => {
        if (heartbeat(route.request())) await pause;
        await route.continue();
    };
    await page.route(path,hold);
    try {
        await page.waitForRequest(heartbeat,{timeout:25000});
        assert.equal(await page.locator('#pk-app').getAttribute('aria-busy'),'true','Heartbeat still in flight');
        await tap(page,xyz,false);
    } finally {
        release();
    }
}

(async () => {
    const browser = await chromium.launch({executablePath:process.env.CHROMIUM_BIN||'/usr/bin/chromium',headless:true});
    try {
        const admin = await browser.newContext({ viewport:{width:1280,height:950} });
        const page = await admin.newPage();
        await page.goto(origin+'/wp-login.php');
        await page.locator('#user_login').fill(auth.login);
        await page.locator('#user_pass').fill(auth.password);
        await Promise.all([page.waitForURL(/wp-admin/),page.locator('#wp-submit').click()]);
        await page.goto(origin+'/wp-admin/admin.php?page=pod-kljucem');
        const rows = await page.locator('table.widefat tbody tr').evaluateAll(rs => rs.map(r => ({title:r.cells[0].textContent, url:[...r.querySelectorAll('a')].find(a=>a.textContent.includes('3D pregled')).href})));
        const storageState = await admin.storageState();
        for (const v of recipes.values()) {
            const {id,version,construction:{shape}} = v.puzzle;
            if (process.env.PK_ONLY_MODELS && !process.env.PK_ONLY_MODELS.split(',').includes(id)) continue;
            const touch = process.env.PK_TOUCH === '1' || id === 'geometrov-instrument' || id === 'filmski-magazin';
            const context = await browser.newContext({storageState,viewport:touch?{width:390,height:844}:{width:1200,height:960},isMobile:touch,hasTouch:touch,colorScheme:'dark',reducedMotion:'no-preference'});
            const game = await context.newPage();
            const exceptions=[];
            game.on('pageerror',e=>exceptions.push(e.message));
            game.setDefaultTimeout(55000);
            let stage = 'load';
            try {
                const link = rows.find(r=>r.title===v.puzzle.title.sr);
                assert(link,'Latest version in the admin catalog');
                await game.goto(link.url);
                await game.waitForFunction(()=>document.querySelector('canvas')&&document.querySelector('#pk-render-loading').hidden);
                await idle(game);
                await observe(game);
                const before = await game.locator('canvas').screenshot({path:path.join(out,id+'-closed.png')});
                await game.locator('#pk-stage').focus();
                await game.keyboard.press('ArrowRight');
                const viewBeforeStart=await game.evaluate(()=>window.__pkView.inverse);
                const started = await reply(game,'start',()=>game.locator('#pk-start').click());
                const viewAfterStart=await game.evaluate(()=>window.__pkView.inverse);
                assert(viewBeforeStart.every((value,i)=>Math.abs(value-viewAfterStart[i])<1e-7),'Starting keeps the inspection viewpoint');
                await game.locator('#pk-camera').click();
                let state = started.data;
                assert.equal(started.status,200);
                assert.equal(state.moves,0);
                assert.equal(state.puzzleVersion,version);
                assert.equal(state.construction.assembly,'workbench-v1');
                if (shape === 'covered-rail-block') {
                    stage = 'concealed starting position';
                    assert.notEqual(await hitAt(game,contactPoint(id,'bridge',snapshot(state),shape)),'bridge','Inlay covers the tab');
                    assert.notEqual(await hitAt(game,contactPoint(id,'token',snapshot(state),shape)),'token','Shutter covers the token');
                }
                if (id==='slovoslagaceva-kaseta') {
                    stage='counter has no connection to the latch';
                    const record = await reply(game,'move',()=>tap(game,contactPoint(id,'counter',snapshot(state)),false));
                    assert.equal(record.status,200);
                    const expected = {...snapshot(state),counter:1};
                    assert.deepEqual(snapshot(record.data),expected);
                    await motion(game,expected);
                    // One extra intentional move verifies the free counter without altering the solution.
                    state = record.data;
                }
                for (const event of v.events) {
                    const part=event.action.part, to=event.result[part];
                    stage=part+' to '+to;
                    if(id==='geometrov-instrument'&&part==='cover') {
                        await game.locator('#pk-stage').focus();
                        for(let i=0;i<4;i++) await game.keyboard.press('ArrowUp');
                        for(let i=0;i<3;i++) await game.keyboard.press('ArrowRight');
                    }
                    const current=snapshot(state);
                    const frameStart=await game.evaluate(()=>window.__pkTrace.length);
                    const point=contactPoint(id,part,current,shape);
                    const duringHeartbeat=id==='signalna-skrinja'&&part==='west-signal'&&to===2;
                    const intended = ['kolosecni-blok','merna-stega','filmski-magazin'].includes(id) ? part : undefined;
                    const result=await reply(game,'move',()=>duringHeartbeat?tapDuringHeartbeat(game,point):tap(game,point,touch,intended));
                    assert.equal(result.status,200,result.data.code);
                    state=result.data;
                    assert.equal(snapshot(state)[part],to,'Actual 3D target produces the intended element motion');
                    await motion(game,snapshot(state));
                    const distance=await game.evaluate(()=>window.__pkView.distance);
                    assert(distance<=15,'Camera keeps a usable inspection distance');
                    const poses=await game.evaluate(from=>window.__pkTrace.slice(from),frameStart);
                    assert(poses.some(p=>p[part]>Math.min(current[part],to)&&p[part]<Math.max(current[part],to)), 'Intermediate pose rendered for '+stage);
                    if (shape === 'covered-rail-block' && part === 'bridge' && to === 2) {
                        if (await game.locator('#pk-bubble').isVisible()) await game.locator('#pk-bubble-close').click();
                        await game.locator('canvas').screenshot({path:path.join(out,id+'-revealed.png')});
                    }
                }
                assert.equal(state.status,'completed');
                assert.equal(state.score,100);
                assert(await game.locator('#pk-result').isVisible());
                if(await game.locator('#pk-bubble').isVisible()) await game.locator('#pk-bubble-close').click();
                const after=await game.locator('canvas').screenshot({path:path.join(out,id+'-open.png')});
                assert(!before.equals(after),'Opening changes the visible model');
                assert(!await game.evaluate(()=>document.documentElement.scrollWidth>innerWidth));
                stage='ordered closing';
                const open=snapshot(state), frameStart=await game.evaluate(()=>window.__pkTrace.length);
                const reset=await reply(game,'reset',()=>game.locator('#pk-result button').filter({hasText:'Ponovo istraži'}).click());
                assert.equal(reset.status,200);
                assert.equal(reset.data.resets,1);
                const closePath=reset.data.motionPath;
                await motion(game,snapshot(reset.data));
                const poses=await game.evaluate(from=>window.__pkTrace.slice(from),frameStart);
                let from=open,index=0;
                for(const pose of poses) {
                    if(index===closePath.length) break;
                    const to=closePath[index];
                    for(const k of Object.keys(from)) assert(pose[k]>=Math.min(from[k],to[k])-1e-8&&pose[k]<=Math.max(from[k],to[k])+1e-8,'One detent at a time on reset');
                    if(Object.keys(to).every(k=>to[k]===pose[k])) { from=to; index++; }
                }
                assert.equal(index,closePath.length,'Every ordered closing detent rendered');
                assert.deepEqual(exceptions,[]);
                console.log('PASS',id,v.events.length,'direct 3D moves, 100/100, intermediate frames and',closePath.length,'closing strokes',touch?'(390px touch)':'(desktop)');
            } catch(error) {
                console.error('FAIL',id,stage,await game.locator('#pk-bubble-text').innerText().catch(()=>''),
                    await game.evaluate(()=>({hit:window.__pkLastHit,distance:window.__pkView?.distance,pose:window.__pkPose,events:window.__pkEvents?.slice(-6)})).catch(()=>null));
                await game.screenshot({path:path.join(out,id+'-failure.png'),fullPage:true}).catch(()=>{});
                throw error;
            } finally { await context.close(); }
        }
        await admin.close();
    } finally { await browser.close(); }
})().catch(error=>{console.error(error);process.exitCode=1});
