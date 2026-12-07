// Authenticated local authoring checks; never run this against production.
const fs = require('node:fs'), path = require('node:path'), assert = require('node:assert/strict');
const { chromium } = require(process.env.PLAYWRIGHT_MODULE || 'playwright-core');
const T = require(path.resolve('plugins/pod-kljucem/node_modules/three/build/three.cjs'));
const base = process.env.PK_BASE_URL || 'http://127.0.0.1:8788';
if (!/^http:\/\/(127\.0\.0\.1|localhost)(:\d+)?$/.test(base))
    throw Error('Local test origin required');
const auth = JSON.parse(fs.readFileSync(process.env.PK_ADMIN_JSON));
const vectors = JSON.parse(fs.readFileSync(process.env.PK_VECTORS));
const artifacts = process.env.PK_ARTIFACTS || '/tmp';
const idle = p => p.waitForFunction(() => document.querySelector('#pk-app').getAttribute('aria-busy') === 'false');
const click = (p, selector) => p.waitForFunction(selector => { const b = document.querySelector(selector); if (!b || b.disabled)
    return false; b.click(); return true; }, selector);
(async () => {
    const b = await chromium.launch({ executablePath: process.env.CHROMIUM_BIN || '/usr/bin/chromium', headless: true });
    try {
        const c = await b.newContext({ viewport: { width: 1200, height: 950 }, colorScheme: 'dark', reducedMotion: 'reduce' }), admin = await c.newPage();
        await admin.goto(base + '/wp-login.php');
        await admin.fill('#user_login', auth.login);
        await admin.fill('#user_pass', auth.password);
        await Promise.all([admin.waitForURL(/wp-admin/), admin.click('#wp-submit')]);
        await admin.goto(base + '/wp-admin/admin.php?page=pod-kljucem');
        const rows = await admin.locator('table.widefat tbody tr').evaluateAll(rs => rs.map(r => ({ title: r.cells[0].innerText, url: [...r.querySelectorAll('a')].find(a => a.textContent.includes('3D pregled')).href })));
        assert.equal(rows.length, new Set(vectors.map(v => v.puzzle.id)).size);
        const only = (process.env.PK_ONLY_MODELS || '').split(',').filter(Boolean);
        const titles = only.map(id => vectors.filter(v => v.puzzle.id === id).sort((a,b) => b.puzzle.version - a.puzzle.version)[0]?.puzzle.title.sr);
        const links = rows.filter(r => !only.length || titles.includes(r.title)).map(r => r.url);
        assert(links.length > 0);
        let checks = 1;
        for (const url of links) {
            const p = await c.newPage(), errors = [];
            p.setDefaultTimeout(60000);
            p.on('pageerror', e => errors.push(e.message));
            await p.addInitScript(() => { window.__pkDraws = 0; for (const ctor of [window.WebGLRenderingContext, window.WebGL2RenderingContext])
                if (ctor)
                    for (const name of ['drawArrays', 'drawElements']) {
                        const original = ctor.prototype[name];
                        ctor.prototype[name] = function (...args) { window.__pkDraws++; return original.apply(this, args); };
                    } });
            await p.goto(url);
            await p.waitForFunction(() => document.querySelector('canvas') && document.querySelector('#pk-render-loading').hidden);
            const [started] = await Promise.all([p.waitForResponse(r => r.url().includes('/start') && r.request().method() === 'POST'), click(p, '#pk-start')]);
            let state = await started.json();
            await idle(p);
            assert.equal(state.puzzleVersion, Math.max(...vectors.filter(v => v.puzzle.id === state.puzzle).map(v => v.puzzle.version)));
            assert.equal(state.moves, 0, 'Use a fresh local test account or clear only its test scopes');
            assert(state.construction);
            const inspectionDistance = ['astrolabe','reliquary','cylinder'].includes(state.construction.shape) ? 7.7 : 7.2;
            const id = state.puzzle, v = vectors.find(v => v.puzzle.id === id && v.puzzle.version === state.puzzleVersion);
            assert(v);
            checks += 4;
            await p.locator('canvas').screenshot({ path: path.join(artifacts, id + '-closed.png') });
            await p.evaluate(() => window.__pkDraws = 0);
            await click(p, '#pk-camera');
            const draws = await p.evaluate(() => window.__pkDraws);
            assert(draws > 0 && draws < 220, 'Render budget ' + id + ': ' + draws);
            checks++;
            await click(p, '#pk-accessible summary');
            let index = 0;
            if (id === 'tajna-casovnicara') {
                await p.locator('canvas').scrollIntoViewIfNeeded();
                await p.waitForTimeout(300);
                const rect = await p.locator('canvas').boundingBox(), camera = new T.PerspectiveCamera(38, rect.width / rect.height, .1, 50);
                camera.position.copy(new T.Vector3(0, .1, 0)).add(new T.Vector3().setFromSpherical(new T.Spherical(inspectionDistance, 1.03, .72)));
                camera.lookAt(0, .1, 0);
                camera.updateMatrixWorld();
                const point = new T.Vector3(-.55, .12, 1.67).project(camera);
                const [response] = await Promise.all([p.waitForResponse(r => r.url().includes('/action') && r.request().postDataJSON()?.command === 'move'), p.mouse.click(rect.x + (point.x + 1) / 2 * rect.width, rect.y + (1 - point.y) / 2 * rect.height)]);
                assert.equal(response.status(), 200);
                state = await response.json();
                assert.equal(state.parts.find(p => p.id === 'gear').value, 1);
                assert.equal(state.parts.find(p => p.id === 'rack').value, 1);
                await idle(p);
                index = 1;
                if (process.env.PK_CAPTURE_STEPS) { if (await p.locator('#pk-bubble').isVisible()) await click(p, '#pk-bubble-close'); await p.locator('canvas').screenshot({ path: path.join(artifacts, id + '-step-01.png') }); }
                checks += 3;
            }
            if (id === 'vezba-tajna-casovnicara' || id === 'vezba-prvi-kljuc') {
                await p.locator('canvas').scrollIntoViewIfNeeded(); await p.waitForTimeout(300);
                const direct = async (xyz, tool) => {
                    await click(p, 'button[data-tool="' + tool + '"]');
                    const rect = await p.locator('canvas').boundingBox(), camera = new T.PerspectiveCamera(38, rect.width / rect.height, .1, 50);
                    camera.position.copy(new T.Vector3(0, .1, 0)).add(new T.Vector3().setFromSpherical(new T.Spherical(inspectionDistance, 1.03, .72))); camera.lookAt(0, .1, 0); camera.updateMatrixWorld();
                    const point = new T.Vector3(...xyz).project(camera);
                    const [response] = await Promise.all([p.waitForResponse(r => r.url().includes('/action') && r.request().postDataJSON()?.command === 'move'), p.mouse.click(rect.x + (point.x + 1) / 2 * rect.width, rect.y + (1 - point.y) / 2 * rect.height)]);
                    assert.equal(response.status(), 200); const state = await response.json(); await idle(p); checks++;
                    if (process.env.PK_CAPTURE_STEPS) { if (await p.locator('#pk-bubble').isVisible()) await click(p, '#pk-bubble-close'); await p.locator('canvas').screenshot({ path: path.join(artifacts, id + '-step-' + String(++index).padStart(2, '0') + '.png') }); } else index++;
                    return state;
                };
                if (id === 'vezba-tajna-casovnicara') { const state = await direct([0, .58, 1.61], 'hammer'); assert.equal(state.parts.find(p => p.id === 'peg').value, 1); checks++; }
                else { let state = await direct([1.696, .47, 0], 'hand'); assert.equal(state.parts.find(p => p.id === 'slide').value, 1); state = await direct([1.68, .54, 0], 'hand'); assert.equal(state.parts.find(p => p.id === 'pin').value, 1); checks += 2; }
            }
            for (const e of v.events.slice(index)) {
                const m = v.puzzle.parts.find(m => m.id === e.action.part), a = m.actions.find(a => a.id === e.action.action);
                await click(p, 'button[data-tool="' + e.action.tool + '"]');
                await p.selectOption('#pk-part', m.id);
                const [response] = await Promise.all([p.waitForResponse(r => r.url().includes('/action') && r.request().postDataJSON()?.command === 'move'), click(p, '#pk-targets button[data-target="' + a.to + '"]')]);
                assert.equal(response.status(), 200, JSON.stringify(await response.json()));
                await idle(p);
                checks++;
                if (process.env.PK_CAPTURE_STEPS) { if (await p.locator('#pk-bubble').isVisible()) await click(p, '#pk-bubble-close'); await p.locator('canvas').screenshot({ path: path.join(artifacts, id + '-step-' + String(++index).padStart(2, '0') + '.png') }); }
            }
            assert((await p.locator('#pk-result').innerText()).includes('100 / 100'));
            if (await p.locator('#pk-bubble').isVisible()) await click(p, '#pk-bubble-close');
            await p.locator('canvas').screenshot({ path: path.join(artifacts, id + '-open.png') });
            assert.deepEqual(errors, []);
            checks += 2;
            console.log('PASS model', id, 'draws', draws);
            await p.close();
        }
        await c.close();
        console.log('PASS', checks, 'model/authoring assertions across', links.length, 'constructions; direct gear/rack coupling checked when selected.');
    }
    finally {
        await b.close();
    }
})().catch(e => { console.error(e); process.exit(1); });
