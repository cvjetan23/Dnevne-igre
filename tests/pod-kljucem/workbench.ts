import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import * as T from '../../plugins/pod-kljucem/node_modules/three/build/three.module.js';
import { OBB } from '../../plugins/pod-kljucem/node_modules/three/examples/jsm/math/OBB.js';
import { CraftModel } from '../../plugins/pod-kljucem/src/craft';
import { won } from '../../plugins/pod-kljucem/src/engine';
import type { Puzzle, State } from '../../plugins/pod-kljucem/src/engine';
import type { Construction } from '../../plugins/pod-kljucem/src/craft';
import type { Part, RenderState } from '../../plugins/pod-kljucem/src/renderer';
import { motionSteps } from '../../plugins/pod-kljucem/src/motion';
import { fitAssembly, inspectionRadius, inspectionTilt, workbenchOpeningView } from '../../plugins/pod-kljucem/src/framing';
import type { WorkbenchShape } from '../../plugins/pod-kljucem/src/workbench';
import { retrace, routesFrom, stateGraph } from './workbench-graph';

// Only texture painting is mocked. All mounts, transforms and clearance envelopes are real.
(globalThis as any).document = { createElement: () => ({ width: 512, height: 512,
    getContext: () => new Proxy({}, { get: () => () => undefined }) }) };
type Recipe = Puzzle & { id: string; version: number; optimal: number; material: string; construction: Construction;
    parts: (Puzzle['parts'][number] & Pick<Part,'visual'>)[] };
type Vector = { puzzle: Recipe; events: { result: State }[] };
const references: Record<string,{moves:number; required:number; optional:string[]; allStops?:boolean}> = {
    'slovoslagaceva-kaseta@1': { moves:9, required:5, optional:['counter'] },
    'signalna-skrinja@1': { moves:11, required:5, optional:[] },
    'geometrov-instrument@1': { moves:10, required:6, optional:[] },
    'kolosecni-blok@1': { moves:10, required:5, optional:[], allStops:true },
    'kolosecni-blok@2': { moves:10, required:5, optional:[], allStops:true },
    'merna-stega@1': { moves:11, required:5, optional:[], allStops:true },
    'filmski-magazin@1': { moves:10, required:5, optional:[], allStops:true },
    'slovoslagaceva-kaseta@2': { moves:9, required:5, optional:['counter'], allStops:true },
    'signalna-skrinja@2': { moves:11, required:5, optional:[], allStops:true },
    'geometrov-instrument@2': { moves:10, required:6, optional:[], allStops:true },
    'merna-stega@2': { moves:11, required:5, optional:[], allStops:true },
    'filmski-magazin@2': { moves:10, required:5, optional:[], allStops:true },
};
const recipeName = (puzzle: Recipe) => `${puzzle.id}@${puzzle.version}`;
const all = (JSON.parse(readFileSync(0,'utf8')) as Vector[]).filter(v => v.puzzle.construction?.assembly === 'workbench-v1');
const [requested,...extra] = process.argv.slice(2);
assert(!extra.length,'Use one optional puzzle ID or ID@revision');
const puzzles = requested ? all.filter(({puzzle}) => requested===puzzle.id || requested===recipeName(puzzle)) : all;
assert(puzzles.length,`No matching workbench recipe. Available: ${all.map(v => recipeName(v.puzzle)).join(', ')}`);
for (const name of Object.keys(references)) assert(all.some(({puzzle}) => recipeName(puzzle)===name),`Missing reference recipe ${name}`);
const samples = 24;
let total = 0;

for (const vector of puzzles) {
    const p = vector.puzzle, name = recipeName(p);
    const graph = stateGraph(p), start = graph.home.values;
    const scene = (s: State): RenderState => ({ id: p.id, material: p.material, construction: p.construction,
        status: won(p,s) ? 'completed' : 'in_progress', parts: p.parts.map(m => ({...m,value:s[m.id],targets:[]})) });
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
    const checked = new Set<string>();
    for (const from of graph.nodes) for (const {part,to} of from.outgoing) {
        const edge = [from.key,to.key].sort().join('/');
        if (checked.has(edge)) continue;
        assert.deepEqual(motionSteps(scene(from.values),scene(to.values)),[to.values],`${name}: ${part} must animate one detent at a time`);
        assert.deepEqual(sweep(from.values,to.values),null,`${name}: ${part} ${from.key} → ${to.key}`);
        checked.add(edge);
    }

    const inPlay = (node: typeof graph.home) => node.won ? [] : node.outgoing;
    const playable = routesFrom([graph.home],node => inPlay(node).map(edge => edge.to));
    const endings = [...playable.keys()].filter(node => node.won);
    assert(endings.length,`${name}: no winning state`);
    const minimum = retrace(playable,endings[0]).length;
    assert.equal(minimum,p.optimal,`${name}: browser rules match the server's minimum`);
    const canWin = routesFrom(endings,node => node.incoming);
    const canClose = routesFrom([graph.home],node => node.incoming);
    const movable = new Set<string>();
    const review = new Map<string,{ count: number; example: State }>();
    let contacts = 0, rejected = 0;
    for (const node of playable.keys()) {
        assert(canWin.has(node),`${name}: no solution from ${JSON.stringify(node.values)}`);
        assert(canClose.has(node),`${name}: no return to the initial pose from ${JSON.stringify(node.values)}`);
        for (const edge of inPlay(node)) movable.add(edge.part);
        if (node.won) continue;
        for (const attempt of node.rejected) {
            rejected++;
            if (sweep(node.values,attempt.values)) {
                contacts++;
                continue;
            }
            const move = `${attempt.part} ${node.values[attempt.part]}→${attempt.values[attempt.part]}`;
            const entry = review.get(move)??{count:0,example:node.values};
            entry.count++;
            review.set(move,entry);
        }
    }
    const required = [...movable].filter(part => {
        const without = routesFrom([graph.home],node => inPlay(node).filter(edge => edge.part!==part).map(edge => edge.to));
        return !endings.some(ending => without.has(ending));
    });
    const optional = [...movable].filter(part => !required.includes(part)).sort();
    const immovable = p.parts.filter(part => !movable.has(part.id)).map(part => part.id);
    const baseline = references[name];
    if (baseline) {
        assert.equal(minimum,baseline.moves,`${name}: intended length`);
        assert.equal(required.length,baseline.required,`${name}: intended number of necessary controls`);
        assert.deepEqual(optional,baseline.optional,`${name}: intended optional controls`);
        assert.deepEqual(immovable,[],`${name}: every control has a usable motion`);
        if (baseline.allStops) assert.deepEqual([...review],[],`${name}: every rejected stroke needs a physical stop`);
    }

    const finish = vector.events.at(-1)!.result;
    const finishNode = graph.find(finish);
    assert(finishNode?.won&&playable.has(finishNode),`${name}: server's solution reaches a playable ending`);
    const closing = retrace(canClose,finishNode);
    if (closing.length>1) assert.equal(motionSteps(scene(finish),scene(start)),null,'Never interpolate several detents in one motion');
    assert.deepEqual(motionSteps(scene(finish),{...scene(start),motionPath:closing}),closing);
    assert.equal(motionSteps({...scene(start),revision:2},{...scene(vector.events[0].result),revision:4}),null,'A skipped revision has no proven safe intermediate path');
    for(const aspect of [.84,1.95]){
        const artifact=model.root.getObjectByName('artifact-inlay')!;
        const anchor=artifact.position.clone();
        for(const values of [start,finish]) {
            assert.equal(overlap(values),undefined);
            const open = values === finish;
            const opening = workbenchOpeningView(p.construction.shape as WorkbenchShape);
            const phi = open ? opening.phi : inspectionTilt(p.construction.shape);
            const radius = inspectionRadius(p.construction.shape,aspect);
            const frame = open ? fitAssembly(model.root,phi,.72,aspect,opening.radius) : {look:new T.Vector3(0,.1,0),radius};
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
        for (const [from,to,label] of list) {
            const node = graph.find(from);
            assert(node&&!node.won&&playable.has(node),`${name}: ${label} starts in a playable state`);
            assert(node.rejected.some(attempt => p.parts.every(part => attempt.values[part.id]===to[part.id])),`${name}: rules reject ${label}`);
            assert(sweep(from,to),`${name}: ${label} has a physical stop`);
        }
    };
    if(name==='slovoslagaceva-kaseta@1') verifyStops([
        [start,{...start,reader:1},'wrong near notch'],
        [{...start,'near-type':1,reader:1},{...start,'near-type':1,reader:2},'wrong far notch'],
        [start,{...start,latch:1},'probe tail blocks cross bolt'],
        [start,{...start,tray:1},'engaged cross bolt blocks tray'],
    ]);
    if(name==='signalna-skrinja@1') verifyStops([
        [start,{...start,selector:1},'engaged stop blocks selector'],
        [start,{...start,'west-signal':1},'selector blocks wrong route'],
        [start,{...start,lid:1},'dual catches hold lid'],
        [{...start,stop:1,selector:1,'west-signal':3},{...start,stop:1,selector:1,'west-signal':3,lid:1},'one catch still holds lid'],
    ]);
    if(name==='geometrov-instrument@1') verifyStops([
        [start,{...start,'upper-pin':1},'fork blocks pin'],
        [start,{...start,collar:1},'pin blocks collar'],
        [start,{...start,carrier:1},'bayonet lugs meet keepers'],
        [{...finish,carrier:2,cover:0},{...finish,carrier:2,cover:1},'sleeve blocks inner cover'],
    ]);
    total+=checked.size;
    console.log(`PASS ${name}: ${playable.size} playable poses, ${checked.size} legal strokes, ${samples+1} clearance samples per stroke. Every playable pose has a solution and a return route.`);
    console.log(`  Minimum ${minimum} moves; necessary controls: ${required.join(', ')}; optional: ${optional.join(', ')||'none'}; no legal motion: ${immovable.join(', ')||'none'}.`);
    console.log(`  Physical contact detected in ${contacts}/${rejected} rejected strokes.`);
    for (const [move,{count,example}] of review) console.log(`  Review ${move}: ${count} refused attempts without a sampled contact, for example ${JSON.stringify(example)}.`);
    model.dispose();model.root.traverse(o=>{if(o instanceof T.Mesh)o.geometry.dispose()});
}
console.log(`PASS ${total} separate strokes across ${puzzles.length} mounted constructions.`);
