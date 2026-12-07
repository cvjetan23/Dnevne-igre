import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import * as T from '../../plugins/pod-kljucem/node_modules/three/build/three.module.js';
import { PuzzleRenderer } from '../../plugins/pod-kljucem/src/renderer';
import {fitAssembly,inspectionRadius} from '../../plugins/pod-kljucem/src/framing';
import { CraftModel } from '../../plugins/pod-kljucem/src/craft';
import type { Part, RenderState } from '../../plugins/pod-kljucem/src/renderer';
import { motionSteps } from '../../plugins/pod-kljucem/src/motion';

// Geometry-only fixture: texture drawing is tested in Chromium, not imitated here.
(globalThis as any).document = { createElement: () => ({ width: 512, height: 512, getContext: () => new Proxy({}, { get: (_t, key) => key === 'measureText' ? () => ({ width: 100 }) : () => undefined }) }) };
const input = readFileSync(0, 'utf8');
const vectors = JSON.parse(input).filter((v: any) => v.puzzle.construction?.assembly === 'linked-v1' && v.puzzle.version >= 4);
assert.equal(vectors.length, 20);
let checks = 0;
function check(ok: boolean, text: string) { assert(ok, text); checks++; }
function close(a: number, b: number, text: string, epsilon = 1e-7) { check(Math.abs(a - b) < epsilon, text + ': ' + a + ' / ' + b); }
function scene(p: any, values: Record<string, number>): RenderState {
    return { id: p.id, material: p.material, construction: p.construction, status: Object.entries(p.win).every(([id, value]) => values[id] === value) ? 'completed' : 'in_progress', parts: p.parts.filter((m: any) => Object.entries(m.reveal ?? {}).every(([id, value]) => values[id] === value)).map((m: any) => ({ ...m, value: values[m.id], targets: m.actions.map((a: any) => a.to) })) };
}
function nearest(point: T.Vector2, path: number[][]) {
    let best = Infinity;
    for (let i = 1; i < path.length; i++) {
        const a = new T.Vector2(...path[i - 1]), b = new T.Vector2(...path[i]), d = b.clone().sub(a), t = Math.max(0, Math.min(1, point.clone().sub(a).dot(d) / d.lengthSq()));
        best = Math.min(best, point.distanceTo(a.addScaledVector(d, t)));
    }
    return best;
}
for (const v of vectors) {
    const p = v.puzzle, initial = Object.fromEntries(p.parts.map((m: any) => [m.id, m.initial]));
    let state = scene(p, initial); const model = new CraftModel(state);
    const assertFrame = (view: {radius:number;phi:number;look:T.Vector3}, aspect:number, label:string) => {
        const camera = new T.PerspectiveCamera(38, aspect, .1, 50);camera.position.copy(view.look).add(new T.Vector3().setFromSpherical(new T.Spherical(view.radius,view.phi,.72)));camera.lookAt(view.look);camera.updateMatrixWorld();model.root.updateMatrixWorld(true);
        model.root.traverse((o:any)=>{if(!o.isMesh)return;for(let parent:any=o;parent;parent=parent.parent)if(!parent.visible)return;o.geometry.computeBoundingBox();const b=o.geometry.boundingBox;for(const x of[b.min.x,b.max.x])for(const y of[b.min.y,b.max.y])for(const z of[b.min.z,b.max.z]){const projected=new T.Vector3(x,y,z).applyMatrix4(o.matrixWorld).project(camera);check(Math.abs(projected.x)<=1.001&&Math.abs(projected.y)<=1.001,p.id+': '+label+' fits '+aspect);}});
    };
    for(const aspect of [2,.85]) assertFrame({radius:inspectionRadius(p.construction.shape,aspect),phi:1.03,look:new T.Vector3(0,.1,0)},aspect,'Closed assembly');
    const artifact = model.root.getObjectByName('artifact-inlay')!; const artifactPosition = artifact.position.clone();
    const supports = new Map<T.Object3D, T.Matrix4>();
    model.root.updateMatrixWorld(true);
    model.root.traverse(o => { if (!o.userData.fixedGuide) return; for (let parent: T.Object3D | null = o; parent; parent = parent.parent) if (parent.userData.attachment) return; supports.set(o, o.matrixWorld.clone()); });
    const samples: { state: RenderState; from: Record<string, number>; to: Record<string, number>; t: number }[] = [];
    for (const e of v.events) for (const t of [0, .125, .25, .5, .75, .875, 1]) samples.push({ state: scene(p, e.result), from: e.state, to: e.result, t });
    for (const sample of samples) {
        state = sample.state; model.reconcile(state); model.setState(state);
        for (const part of state.parts) model.apply(part, sample.from[part.id] + (sample.to[part.id] - sample.from[part.id]) * sample.t);
        model.linkPose(); model.setCompletion(sample.t); model.root.updateMatrixWorld(true);
        for (const [support, matrix] of supports) check(support.matrixWorld.elements.every((n, i) => Math.abs(n - matrix.elements[i]) < 1e-8), p.id + ': fixed guide stays on case');
        close(artifact.position.distanceTo(artifactPosition), 0, p.id + ': artifact stays in its inlay');
        const before = new Map<string, number[]>(); model.root.traverse(o => before.set(o.uuid, [...o.matrixWorld.elements]));
        model.linkPose(); model.root.updateMatrixWorld(true);
        model.root.traverse(o => check(o.matrixWorld.elements.every((n, i) => Math.abs(n - before.get(o.uuid)![i]) < 1e-8), p.id + ': repeated pose does not drift'));
        for (let i = 0; i < 2; i++) {
            const fixed = model.root.getObjectByName('hinge-fixed:' + i), moving = model.root.getObjectByName('hinge-moving:' + i);
            if (fixed && moving) close(new T.Vector3().fromArray(moving.userData.jointPoint).applyMatrix4(moving.matrixWorld).distanceTo(fixed.getWorldPosition(new T.Vector3())), 0, p.id + ': hinge pin remains seated');
        }
        for (const part of state.parts.filter(m => m.appearance === 'drawer')) {
            const g = model.parts.get(part.id)!, normal = part.visual?.face === 'right' ? new T.Vector3(1, 0, 0) : new T.Vector3(0, 0, 1);
            const retained = new T.Vector3().fromArray(part.position).dot(normal) - g.localToWorld(new T.Vector3(0, 0, -1.35)).dot(normal);
            check(retained > .30, p.id + ': drawer retaining block stays inside fixed runner');
        }
        if (p.construction.shape === 'joinery') {
            const slide = model.parts.get('slide')!, amount = slide.position.x - (-.32);
            if (Math.abs(amount - .275) < 1e-8) {
                const left = new T.Box3().setFromObject(model.root.getObjectByName('comb-left')!), right = new T.Box3().setFromObject(model.root.getObjectByName('comb-right')!), dog = new T.Box3().setFromObject(model.root.getObjectByName('side-dog-head')!);
                check(dog.min.x > left.max.x && dog.max.x < right.min.x, 'Side dog fits through the real notch only at the middle detent');
            }
        }
        if (p.construction.shape === 'cylinder') {
            const cam = model.root.getObjectByName('punch-cam')!, catchGroup = model.root.getObjectByName('punch-catch')!;
            const hit = new T.Raycaster(new T.Vector3(0, 1, 1.30), new T.Vector3(0, -1, 0)).intersectObject(cam, false)[0];
            check(!!hit, 'Punch wedge remains under the latch follower');
            close(hit.point.y, new T.Box3().setFromObject(catchGroup).min.y, 'Inclined punch surface physically supports the moving latch');
        }
        if (p.construction.shape === 'pagoda') {
            for (const id of ['front', 'side']) {
                const follower = model.root.getObjectByName('cam-follower:' + id)!, center = new T.Vector3().fromArray(follower.userData.contactPoint).applyMatrix4(follower.matrixWorld);
                const cam = model.root.getObjectByName('drawer-cam:' + id)!;
                const ray = new T.Raycaster(center.clone().add(new T.Vector3(0, .05, 0)), new T.Vector3(0, -1, 0));
                const hit = ray.intersectObject(cam, false)[0]; check(!!hit, 'Drawer follower remains over its actual cam'); close(hit.point.y, center.y - .03, 'Roller remains in contact with the inclined cam');
            }
            const beam = model.root.getObjectByName('crossed-rocker')!, upper = model.root.getObjectByName('cam-follower:side')!;
            const pin = new T.Vector3().fromArray(upper.userData.contactPoint).applyMatrix4(upper.matrixWorld), local = beam.worldToLocal(pin);
            close(local.y, 0, 'Upper follower stays in the rigid beam slot'); check(local.x > .03 && local.x < .57, 'Follower stays between slot end stops');
        }
        const screw = state.parts.find(m => m.appearance === 'screw');
        if (screw) {
            const part = model.parts.get(screw.id)!, shaft = part.getObjectByName('screw-thread-shaft')!;
            const amount = (part.position.z - screw.position[2]) / -.12;
            if (Math.abs(amount * screw.max - Math.round(amount * screw.max)) < 1e-7) {
                const keeper = p.construction.shape === 'cabinet' ? -1.03 : -1.07, tip = new T.Box3().setFromObject(shaft).max.z;
                check(amount >= .9999 ? tip < keeper - .015 : tip >= keeper - .015, 'Screw thread remains engaged until the final turn and then clears its keeper');
            }
        }
        if (p.construction.shape === 'cabinet') {
            const tail = model.root.getObjectByName('cabinet-cable-tail') as T.Mesh, spool = model.root.getObjectByName('cable-spool-drum') as T.Mesh;
            const release = model.parts.get('release')!, angle = Math.abs(new T.Euler().setFromQuaternion(release.quaternion).z), radius = (spool.geometry as any).parameters.radiusTop;
            close(tail.scale.y - (1.30 - (.90 + radius)), radius * angle, 'Cable payout equals actual spool rotation');
        }
        if (p.construction.shape === 'book') close(model.parts.get('pin')!.localToWorld(new T.Vector3(0, -.31, 0)).distanceTo(new T.Vector3(1.62, .23, 0)), 0, 'Book clasp stays on its own hinge');
        if (p.construction.shape === 'labyrinth') {
            const ray = new T.Raycaster(new T.Vector3(-.3825, -.35, 2), new T.Vector3(0, 0, -1));
            const body = model.root.children.filter(o => (o as T.Mesh).isMesh);
            check(ray.intersectObjects(body, false)[0].point.z < 1.11, 'Maze channel is a real recess in the plate');
            ray.set(new T.Vector3(.63, -.35, 2), new T.Vector3(0, 0, -1));
            check(ray.intersectObjects(body, false)[0].point.z >= 1.169, 'Forbidden maze cell is solid plate');
        }
        if (state.parts.find(m => m.id === 'lid')?.type === 'hinge' && !['vault', 'cabinet'].includes(p.construction.shape)) {
            const lidConfig = p.parts.find((m: any) => m.id === 'lid'), artifactBox = new T.Box3().setFromObject(artifact);
            check(artifactBox.max.y <= lidConfig.position[1] - lidConfig.size[1] / 2 + .005, p.id + ': artifact fits under the closed lid');
        }
        const safeRod = model.root.getObjectByName('safe-link'); if (safeRod) close(safeRod.scale.y, .7, 'Safe connecting rod keeps its physical length');
        if (p.construction.shape === 'astrolabe') {
            const lid = model.parts.get('lid')!, drive = lid.children.find(o => o.userData.irisDrive)!;
            model.root.traverse(o => {
                if (o.userData.bladePin === undefined) return;
                const index = o.userData.bladePin, pin = o.getWorldPosition(new T.Vector3()), local = drive.worldToLocal(pin.clone());
                check(nearest(new T.Vector2(local.x, local.z), drive.userData.camSlots[index]) < .007, 'Iris pin follows actual cam slot');
                const leaf = lid.children.find(o => o.userData.leaf === index)!, pivot = leaf.getWorldPosition(new T.Vector3());
                close(Math.hypot(pin.x - pivot.x, pin.z - pivot.z), Math.hypot(.2, .14), 'Iris blade arm stays rigid');
            });
            const gate = new T.Box3().setFromObject(model.root.getObjectByName('rack-gate-pin')!), rackValue = (model.parts.get('rack')!.position.x + .15) / .18;
            if (Math.abs(rackValue - Math.round(rackValue)) < 1e-7) check(rackValue >= 3 ? gate.max.y < .12 : gate.max.y >= .12, 'Safety cover is physically blocked until the third rack detent');
            const gear = model.parts.get('gear')!, rack = model.parts.get('rack')!;
            const theta = new T.Euler().setFromQuaternion(gear.quaternion).z;
            close(rack.position.x - (-.15), .3 * theta, 'Rack stroke equals pitch radius times gear angle');
            check(rack.position.x - 1.05 < -.55 && rack.position.x + 1.05 > -.55, 'Rack teeth remain under the pinion for full stroke');
        }
        if (p.construction.shape === 'reliquary') {
            for (let i = 0; i < 3; i++) for (let stage = 1; stage < 4; stage++) {
                const previous = model.root.getObjectByName('telescope:' + i + ':' + (stage - 1))!, current = model.root.getObjectByName('telescope:' + i + ':' + stage)!;
                check(.55 - (current.position.y - previous.position.y) >= .0999, 'Telescopic stages retain at least 0.1 overlap');
            }
        }
    }
    const endView=(PuzzleRenderer.prototype as any).endView(state);
    for(const aspect of[2,.85]){const fit=fitAssembly(model.root,endView.phi,.72,aspect,endView.radius);assertFrame({...fit,phi:endView.phi},aspect,'Opened assembly');}
    if (v.closing) {
        const open = {...state, revision: 10};
        const closed = {...scene(p, initial), revision: 11, motionPath: v.closing};
        assert.deepEqual(motionSteps(open, closed), v.closing, p.id + ': closing animates each detent and its coupled parts');
    }
    if (p.construction.shape === 'astrolabe') {
        const old = Object.fromEntries(p.parts.map((m: any) => [m.id, m.initial])); old.gear = 1; old.rack = 1;
        const confirmed = scene(p, old); model.reconcile(confirmed); model.setState(confirmed);
        for (const part of confirmed.parts) model.apply(part, ['gear', 'rack'].includes(part.id) ? .5 : part.value); model.linkPose();
        const rack = model.parts.get('rack')!.position.clone(), gear = model.parts.get('gear')!.quaternion.clone();
        let picked: T.Object3D; model.parts.get('gear')!.traverse(o => { if (o.userData.inscription) picked = o; });
        const selector = Object.assign(Object.create(PuzzleRenderer.prototype), { host: { getBoundingClientRect: () => ({ left: 0, top: 0, width: 100, height: 100 }) }, camera: new T.PerspectiveCamera(), object: model.root, ray: { setFromCamera: () => undefined, intersectObject: () => [{ object: picked }] } });
        let hit = selector.hit({ clientX: 50, clientY: 50 }); check(hit.id === 'gear' && hit.inscription === undefined, 'Mark on an interactive part does not swallow its action');
        picked = model.root.children.find(o => o.userData.inscription)!; hit = selector.hit({ clientX: 50, clientY: 50 }); check(hit.id === null && !!hit.inscription, 'Fixed clue plate remains available for inspection');
        const saved = { performance: globalThis.performance, requestAnimationFrame: globalThis.requestAnimationFrame, cancelAnimationFrame: globalThis.cancelAnimationFrame, matchMedia: globalThis.matchMedia };
        let clock = 0, next = 1; const queue = new Map<number, FrameRequestCallback>(), cancelled: number[] = [];
        Object.defineProperty(globalThis, 'performance', { configurable: true, value: { now: () => clock } });
        globalThis.requestAnimationFrame = fn => { queue.set(next, fn); return next++; }; globalThis.cancelAnimationFrame = id => { cancelled.push(id); queue.delete(id); };
        globalThis.matchMedia = (() => ({ matches: false })) as any;
        const harness = Object.assign(Object.create(PuzzleRenderer.prototype), { last: confirmed, parts: model.parts, craft: model, object: model.root, disposed: false, animation: 999, resistanceAnimation: 0, resistanceTarget: null, draw: () => undefined });
        harness.feedback('rack');
        for (clock = 40; clock <= 280; clock += 40) { const pending = [...queue.values()]; queue.clear(); for (const fn of pending) fn(clock); }
        check(!cancelled.includes(999), 'Blocked feedback does not cancel the active valid animation');
        close(model.parts.get('rack')!.position.distanceTo(rack), 0, 'Blocked feedback leaves the meshed rack at its current stroke');
        close(model.parts.get('gear')!.quaternion.angleTo(gear), 0, 'Blocked feedback leaves the gear coupled to its rack');
        close(model.root.rotation.z, 0, 'Resistance returns the entire assembly to rest');
        Object.assign(harness, { rendered: new Map(), craft: null, object: new T.Group(), materials: [], textures: [], parts: new Map() }); harness.clear();
        check(cancelled.includes(999), 'Changing scenes cancels the previous scene animation');
        Object.defineProperty(globalThis, 'performance', { configurable: true, value: saved.performance });
        globalThis.requestAnimationFrame = saved.requestAnimationFrame; globalThis.cancelAnimationFrame = saved.cancelAnimationFrame; globalThis.matchMedia = saved.matchMedia;
    }
    if(p.construction.shape==='book'){
        const saved={raf:globalThis.requestAnimationFrame,cancel:globalThis.cancelAnimationFrame,media:globalThis.matchMedia};
        globalThis.requestAnimationFrame=()=>0;globalThis.cancelAnimationFrame=()=>undefined;globalThis.matchMedia=(()=>({matches:true})) as any;
        const completed=scene(p,v.events.at(-1).result), reset=scene(p,initial);
        const view=Object.assign(Object.create(PuzzleRenderer.prototype),{last:completed,craft:model,parts:model.parts,object:model.root,disposed:false,animation:0,rendered:new Map(completed.parts.map((m:any)=>[m.id,m.value])),cameraInput:0,camera:{aspect:.85},orbit:new T.Spherical(12,.5,.72),look:new T.Vector3(-1,1,.5),pose:()=>undefined,draw:()=>undefined});
        view.update(reset);close(view.orbit.radius,inspectionRadius('book',.85),'Reset returns to the closed inspection distance');close(view.look.distanceTo(new T.Vector3(0,.1,0)),0,'Reset restores the inspection target');
        globalThis.requestAnimationFrame=saved.raf;globalThis.cancelAnimationFrame=saved.cancel;globalThis.matchMedia=saved.media;
    }
    // Renderer-owned hierarchy: all geometry must remain finite before WebGL sees it.
    model.root.traverse(o => check(o.matrixWorld.elements.every(Number.isFinite), p.id + ': finite world geometry'));
    model.dispose(); model.root.traverse(o => { if (o instanceof T.Mesh) o.geometry.dispose(); });
    console.log('PASS linked assembly', `${p.id}@${p.version}`);
}
console.log('PASS', checks, `geometry/attachment invariants across ${vectors.length} assembly revisions and intermediate animation poses.`);
