import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import * as T from '../../plugins/pod-kljucem/node_modules/three/build/three.module.js';
import { OBB } from '../../plugins/pod-kljucem/node_modules/three/examples/jsm/math/OBB.js';
import { CraftModel } from '../../plugins/pod-kljucem/src/craft';
import { apply, initial, requiredTool, won } from '../../plugins/pod-kljucem/src/engine';
import type { State } from '../../plugins/pod-kljucem/src/engine';
import type { RenderState } from '../../plugins/pod-kljucem/src/renderer';
import { motionSteps } from '../../plugins/pod-kljucem/src/motion';
import { fitAssembly, inspectionRadius } from '../../plugins/pod-kljucem/src/framing';

// Only texture painting is mocked. All mounts, transforms and clearance envelopes are real.
(globalThis as any).document = { createElement: () => ({ width: 512, height: 512,
    getContext: () => new Proxy({}, { get: () => () => undefined }) }) };
const puzzles = JSON.parse(readFileSync(0,'utf8')).filter((v: any) => v.puzzle.construction?.assembly === 'workbench-v1');
assert.equal(puzzles.length,3);
const solveLengths: Record<string,number> = { 'slovoslagaceva-kaseta':9, 'signalna-skrinja':11, 'geometrov-instrument':10 };
const samples = 24;
let total = 0;

for (const vector of puzzles) {
    const p = vector.puzzle, start = initial(p);
    const scene = (s: State): RenderState => ({ id: p.id, material: p.material, construction: p.construction,
        status: won(p,s) ? 'completed' : 'in_progress', parts: p.parts.map((m:any) => ({...m,value:s[m.id],targets:[]})) });
    assert.equal(p.optimal, solveLengths[p.id]);
    assert(new Set(vector.events.map((e:any) => e.action.part)).size >= 5, 'Five independent mechanisms in an optimal solution');
    const model = new CraftModel(scene(start));
    const machine = model.workbench!;
    const components = machine.solids.map(s => {
        let body = s.owner;
        while (body.parent && body.parent !== model.root) body = body.parent as T.Group;
        const half = new T.Vector3(...s.size).multiplyScalar(.5).addScalar(-.00035);
        return { ...s, body, local: new OBB(new T.Vector3(...s.center),half), shape:new OBB(), bounds:new T.Box3() };
    });
    const pairs: [number,number][] = [];
    for(let i=0;i<components.length;i++) for(let j=i+1;j<components.length;j++) if(components[i].body !== components[j].body) pairs.push([i,j]);
    const rotation = new T.Matrix3(), basis = new T.Vector3();
    function overlap(values: State): string | undefined {
        machine.update(new Map(Object.entries(values)));
        model.root.updateMatrixWorld(true);
        for (const c of components) {
            const {shape,local,bounds,owner} = c;
            shape.center.copy(local.center).applyMatrix4(owner.matrixWorld);
            shape.rotation.multiplyMatrices(rotation.setFromMatrix4(owner.matrixWorld), local.rotation);
            shape.halfSize.copy(local.halfSize);
            const e=shape.rotation.elements,h=shape.halfSize;
            basis.set(Math.abs(e[0])*h.x+Math.abs(e[3])*h.y+Math.abs(e[6])*h.z,
                      Math.abs(e[1])*h.x+Math.abs(e[4])*h.y+Math.abs(e[7])*h.z,
                      Math.abs(e[2])*h.x+Math.abs(e[5])*h.y+Math.abs(e[8])*h.z);
            bounds.min.copy(shape.center).sub(basis);bounds.max.copy(shape.center).add(basis);
        }
        for (const [i,j] of pairs) {
            const a=components[i],b=components[j];
            if (a.bounds.intersectsBox(b.bounds) && a.shape.intersectsOBB(b.shape)) return a.name+' × '+b.name;
        }
        return undefined;
    }
    function sweep(from: State, to: State) {
        for (let sample=0;sample<=samples;sample++) {
            const t=sample/samples;
            const values=Object.fromEntries(Object.keys(from).map(id=>[id,from[id]+(to[id]-from[id])*t]));
            const collision=overlap(values);
            if(collision) return { collision,t,values };
        }
        return null;
    }
    const key=(s:State)=>Object.values(s).join(',');
    const queue=[start], seen=new Set([key(start)]), checked=new Set<string>();
    const predecessors=new Map<string,string[]>(), end:string[]=[];
    while (queue.length) {
        const s=queue.shift()!, k=key(s);
        if(won(p,s)){end.push(k);continue;}
        for(const m of p.parts) for (const a of m.actions) {
            if(a.from!==s[m.id]) continue;
            let next:State;
            try { next=apply(p,s,m.id,a.id,requiredTool(m,a)); } catch { continue; }
            const nk=key(next);
            const edge=[k,nk].sort().join('/');
            if(!checked.has(edge)) {
                assert.deepEqual(sweep(s,next),null,`${p.id}: ${m.id} ${k} → ${nk}`);
                checked.add(edge);
            }
            const prev=predecessors.get(nk)??[];prev.push(k);predecessors.set(nk,prev);
            if(!seen.has(nk)){seen.add(nk);queue.push(next);}
        }
    }
    const canWin=new Set(end);
    for(let i=0;i<end.length;i++) for(const before of predecessors.get(end[i])??[]) if(!canWin.has(before)){canWin.add(before);end.push(before);}
    assert.equal(canWin.size,seen.size,'All reachable positions can still be solved');

    const finish=vector.events.at(-1).result;
    const reverse=vector.events.map((e:any)=>e.state).reverse();
    assert.equal(motionSteps(scene(finish),scene(start)),null,'Never interpolate several detents in one motion');
    assert.deepEqual(motionSteps(scene(finish),{...scene(start),motionPath:reverse}),reverse);
    assert.equal(motionSteps({...scene(start),revision:2},{...scene(vector.events[0].result),revision:4}),null,'A skipped revision has no proven safe intermediate path');
    for(const aspect of [.84,1.95]){
        const artifact=model.root.getObjectByName('artifact-inlay')!;
        const anchor=artifact.position.clone();
        for(const values of [start,finish]) {
            assert.equal(overlap(values),undefined);
            const open = values === finish;
            const phi = open ? .71 : 1.03;
            const radius = inspectionRadius(p.construction.shape,aspect);
            const frame = open ? fitAssembly(model.root,phi,.72,aspect,radius) : {look:new T.Vector3(0,.1,0),radius};
            const camera = new T.PerspectiveCamera(38,aspect,.1,50);
            camera.position.copy(frame.look).add(new T.Vector3().setFromSpherical(new T.Spherical(frame.radius,phi,.72)));
            camera.lookAt(frame.look);
            camera.updateMatrixWorld();
            model.root.traverse(object => {
                if (!(object instanceof T.Mesh)) return;
                object.geometry.computeBoundingBox();
                const bounds = object.geometry.boundingBox!;
                for(const x of [bounds.min.x,bounds.max.x]) for(const y of [bounds.min.y,bounds.max.y]) for(const z of [bounds.min.z,bounds.max.z]) {
                    const point=new T.Vector3(x,y,z).applyMatrix4(object.matrixWorld).project(camera);
                    assert(Math.abs(point.x)<=1.001&&Math.abs(point.y)<=1.001,`${p.id}: geometry fits aspect ${aspect}`);
                }
            });
            assert.equal(artifact.position.distanceTo(anchor),0,'Artifact stays in its seat');
        }
    }
    const verifyStops=(list:[State,State,string][])=>{
        for(const [from,to,label] of list) assert(sweep(from,to),`${p.id}: ${label} has a physical stop`);
    };
    if(p.id==='slovoslagaceva-kaseta') verifyStops([
        [start,{...start,reader:1},'wrong near notch'],
        [{...start,'near-type':1,reader:1},{...start,'near-type':1,reader:2},'wrong far notch'],
        [start,{...start,latch:1},'probe tail blocks cross bolt'],
        [start,{...start,tray:1},'engaged cross bolt blocks tray'],
    ]);
    if(p.id==='signalna-skrinja') verifyStops([
        [start,{...start,selector:1},'engaged stop blocks selector'],
        [start,{...start,'west-signal':1},'selector blocks wrong route'],
        [start,{...start,lid:1},'dual catches hold lid'],
        [{...start,stop:1,selector:1,'west-signal':3},{...start,stop:1,selector:1,'west-signal':3,lid:1},'one catch still holds lid'],
    ]);
    if(p.id==='geometrov-instrument') verifyStops([
        [start,{...start,'upper-pin':1},'fork blocks pin'],
        [start,{...start,collar:1},'pin blocks collar'],
        [start,{...start,carrier:1},'bayonet lugs meet keepers'],
        [{...finish,carrier:2,cover:0},{...finish,carrier:2,cover:1},'sleeve blocks inner cover'],
    ]);
    total+=checked.size;
    console.log(`PASS ${p.id}: ${seen.size} reachable poses, ${checked.size} strokes, ${samples+1} clearance samples per stroke, physical stops and return route.`);
    model.dispose();model.root.traverse(o=>{if(o instanceof T.Mesh)o.geometry.dispose()});
}
console.log(`PASS ${total} separate strokes across three mounted constructions.`);
