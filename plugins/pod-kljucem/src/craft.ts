import * as T from 'three';
import { mergeGeometries } from 'three/examples/jsm/utils/BufferGeometryUtils.js';
import { RoundedBoxGeometry } from 'three/examples/jsm/geometries/RoundedBoxGeometry.js';
import type { Part, RenderState } from './renderer';
import { MechanicalAssembly } from './assembly';
import { irisJoint, tiedCord } from './kinematics';
import { Workbench } from './workbench';
import type { WorkbenchShape } from './workbench';
export type Construction = {
    shape: 'joinery' | 'cabinet' | 'astrolabe' | 'labyrinth' | 'vault' | 'reliquary' | 'pagoda' | 'book' | 'toolchest' | 'cylinder' | WorkbenchShape;
    finish: 'walnut' | 'oak' | 'ebony' | 'copper' | 'steel' | 'ivory';
    treasure: 'key' | 'compass' | 'star' | 'scroll' | 'film';
    marks: string[];
    assembly?: 'linked-v1' | 'workbench-v1';
    enclosure?: 'concealed';
};
export type Visual = {
    face?: 'front' | 'back' | 'left' | 'right' | 'top' | 'bottom';
    mark?: string;
    cross?: string;
    motion?: {
        mode: 'translate' | 'rotate';
        axis: 'x' | 'y' | 'z';
        travel: number;
        pivot?: number[];
    };
};
const normal: Record<string, T.Vector3> = { front: new T.Vector3(0, 0, 1), back: new T.Vector3(0, 0, -1), left: new T.Vector3(-1, 0, 0), right: new T.Vector3(1, 0, 0), top: new T.Vector3(0, 1, 0), bottom: new T.Vector3(0, -1, 0) };
const axis: Record<string, T.Vector3> = { x: new T.Vector3(1, 0, 0), y: new T.Vector3(0, 1, 0), z: new T.Vector3(0, 0, 1) };
/** Original procedural geometry; no imported plans, meshes, or licensed model assets. */
export class CraftModel {
    readonly root = new T.Group();
    readonly parts = new Map<string, T.Group>();
    private materials: T.Material[] = [];
    private textures: T.Texture[] = [];
    private wood: T.MeshPhysicalMaterial;
    private lightWood: T.MeshPhysicalMaterial;
    private brass: T.MeshPhysicalMaterial;
    private steel: T.MeshPhysicalMaterial;
    private dark: T.MeshPhysicalMaterial;
    private lining: T.MeshPhysicalMaterial;
    private treasure = new T.Group();
    private shape: Construction['shape'];
    private state: RenderState;
    private complete = false;
    private values = new Map<string, number>();
    private guides: T.Mesh[] = [];
    private treasureBase = -.43;
    private linked = false;
    private concealed: boolean;
    private rig: MechanicalAssembly | null = null;
    readonly workbench?: Workbench;
    constructor(state: RenderState) {
        this.state = state;
        const c = state.construction!;
        this.shape = c.shape; this.linked = c.assembly === 'linked-v1';
        this.concealed = c.enclosure === 'concealed';
        const colors = { walnut: 0x72503a, oak: 0xa87d49, ebony: 0x34312e, copper: 0x8f442a, steel: 0x3d5059, ivory: 0xb8ae8d };
        const coveredRailway = c.shape === 'covered-rail-block';
        const finishColor = coveredRailway && c.finish === 'walnut' ? 0x56392b : colors[c.finish];
        const metal = c.finish === 'steel' || c.finish === 'copper';
        this.wood = this.material(finishColor, c.finish === 'steel' ? .8 : c.finish === 'copper' ? .7 : .03, coveredRailway ? .63 : this.concealed ? .62 : .44, metal ? 'metal' : 'wood');
        this.lightWood = this.material(coveredRailway ? 0x9b734d : this.concealed ? 0x9b784f : 0xb19664, .02, .55, 'wood');
        this.brass = this.material(this.concealed ? 0x957247 : 0xa77936, .88, this.concealed ? .43 : .29, 'metal');
        this.steel = this.material(this.concealed ? 0x6c797d : 0x89999e, .92, this.concealed ? .39 : .24, 'metal');
        this.dark = this.material(0x181b19, .45, .48);
        this.lining = this.material(0x16382e, .01, .97, 'felt');
        if (c.assembly === 'workbench-v1') {
            this.workbench = new Workbench({
                root: this.root, wood: this.wood, lightWood: this.lightWood, brass: this.brass,
                steel: this.steel, dark: this.dark, lining: this.lining,
                box: (...args) => this.box(...args), cylinder: (...args) => this.cylinder(...args),
                mesh: (...args) => this.mesh(...args), engraving: (...args) => this.engraving(...args),
                batch: group => this.batch(group),
            }, state);
            for (const [id, group] of this.workbench.parts) this.parts.set(id, group);
            for (const part of state.parts) this.values.set(part.id, part.value);
            this.treasure.name = 'artifact-inlay';
            this.workbench.seat.add(this.treasure);
            if (c.shape === 'survey-case') this.treasure.scale.setScalar(.83);
            this.artifact(c.treasure, c.shape === 'survey-case' ? .39 : .58);
            this.batch(this.treasure);
            return;
        }
        this.body();
        if (this.concealed) this.fittedHousing();
        this.interior(c.treasure);
        this.batch(this.root);
        for (const p of state.parts)
            this.part(p);
        if (this.linked) this.rig = new MechanicalAssembly({ root: this.root, parts: this.parts, wood: this.wood, brass: this.brass, steel: this.steel, dark: this.dark, box: (...a) => this.box(...a), cylinder: (...a) => this.cylinder(...a), torus: (...a) => this.torus(...a), mesh: (...a) => this.mesh(...a), batch: g => this.batch(g) }, state);
        const rear = ['astrolabe', 'reliquary', 'cylinder'].includes(this.shape) ? -1.51 : -1.16;
        this.box([1.6, .34, .035], [0, .32, rear + .025], this.brass);
        this.engraving(c.marks.join(' · ') || 'Ⅰ · Ⅱ · Ⅲ', [0, .32, rear], 1.5, .28, 'back');
        this.linkPose();
        this.complete = state.status === 'completed';
        this.treasure.visible = this.linked || this.complete;
        this.setCompletion(this.complete ? 1 : 0);
    }
    private batch(parent: T.Group) {
        const buckets = new Map<string, T.Mesh[]>();
        for (const child of parent.children) {
            if (!(child instanceof T.Mesh) || child.userData.dynamic || child.userData.cordSide || Array.isArray(child.material))
                continue;
            const key = child.material.uuid + String(child.castShadow);
            const list = buckets.get(key) ?? [];
            list.push(child);
            buckets.set(key, list);
        }
        for (const meshes of buckets.values()) {
            if (meshes.length < 2)
                continue;
            const geometries = meshes.map(m => { m.updateMatrix(); return (m.geometry.index ? m.geometry.toNonIndexed() : m.geometry.clone()).applyMatrix4(m.matrix); });
            const merged = mergeGeometries(geometries);
            geometries.forEach(g => g.dispose());
            if (!merged)
                continue;
            const combined = new T.Mesh(merged, meshes[0].material);
            combined.castShadow = meshes[0].castShadow;
            combined.receiveShadow = true;
            for (const m of meshes) {
                parent.remove(m);
                m.geometry.dispose();
            }
            parent.add(combined);
        }
    }
    reconcile(state: RenderState) { this.state = state; if (this.workbench) return; const ids = new Set(state.parts.map(p => p.id)); for (const [id, g] of this.parts)
        g.visible = ids.has(id); for (const p of state.parts) {
        if (!this.parts.has(p.id))
            this.part(p);
        this.parts.get(p.id)!.visible = true;
    } }
    private texture(kind: 'wood' | 'metal' | 'felt') {
        const c = document.createElement('canvas');
        c.width = c.height = 512;
        const x = c.getContext('2d')!;
        x.fillStyle = '#c6c0b5';
        x.fillRect(0, 0, 512, 512);
        let seed = 173;
        const rand = () => { seed = (seed * 16807) % 2147483647; return seed / 2147483647; };
        if (kind === 'wood') {
            for (let y = 0; y < 512; y++) {
                x.strokeStyle = `rgba(38,24,13,${.035 + rand() * .12})`;
                x.lineWidth = .3 + rand() * 1.2;
                x.beginPath();
                for (let k = 0; k <= 512; k += 8)
                    x.lineTo(k, y + Math.sin(k * .016 + y * .013) * 4 + Math.sin(k * .04 + y * .017) * 1.3);
                x.stroke();
            }
            for (let i = 0; i < 9; i++) {
                x.strokeStyle = '#544a3b24';
                x.lineWidth = .8;
                x.beginPath();
                x.ellipse(45 + i * 57, 110 + (i % 3) * 95, 30, 2 + i * .3, .05, 0, Math.PI * 2);
                x.stroke();
            }
        }
        else if (kind === 'metal') {
            for (let i = 0; i < 1700; i++) {
                x.strokeStyle = `rgba(25,29,27,${rand() * .07})`;
                x.beginPath();
                const y = rand() * 512;
                x.moveTo(rand() * 512, y);
                x.lineTo(rand() * 512, y);
                x.stroke();
            }
            for (let i = 0; i < 250; i++) {
                x.fillStyle = '#303a3020';
                x.fillRect(rand() * 512, rand() * 512, rand() * 12 + 1, rand() * 3 + 1);
            }
        }
        else
            for (let i = 0; i < 19000; i++) {
                x.fillStyle = rand() > .5 ? '#fff2' : '#0002';
                x.fillRect(rand() * 512, rand() * 512, 1, 1);
            }
        const tex = new T.CanvasTexture(c);
        tex.colorSpace = T.SRGBColorSpace;
        tex.anisotropy = 4;
        this.textures.push(tex);
        return tex;
    }
    private material(color: T.ColorRepresentation, metalness: number, roughness: number, kind?: 'wood' | 'metal' | 'felt') {
        const map = kind ? this.texture(kind) : null;
        const m = new T.MeshPhysicalMaterial({ color, metalness, roughness, map, bumpMap: map, bumpScale: kind === 'wood' ? .018 : kind === 'metal' ? .004 : .008, clearcoat: kind === 'wood' ? .2 : 0, clearcoatRoughness: .45 });
        this.materials.push(m);
        return m;
    }
    private mesh(geometry: T.BufferGeometry, material: T.Material, parent: T.Object3D = this.root, pos: number[] = [0, 0, 0]) { const mesh = new T.Mesh(geometry, material); mesh.position.fromArray(pos); geometry.computeBoundingBox(); const extent = geometry.boundingBox!.getSize(new T.Vector3()); mesh.castShadow = extent.x * extent.y * extent.z > .015; mesh.receiveShadow = true; parent.add(mesh); return mesh; }
    private box(size: number[], pos: number[], mat: T.Material = this.wood, parent: T.Object3D = this.root, bevel = .025) { return this.mesh(new RoundedBoxGeometry(...size as [
        number,
        number,
        number
    ], 2, Math.min(bevel, ...size.map(v => v * .22))), mat, parent, pos); }
    private cylinder(radius: number, height: number, pos: number[], mat: T.Material = this.brass, parent: T.Object3D = this.root, segments = 48) { return this.mesh(new T.CylinderGeometry(radius, radius, height, segments), mat, parent, pos); }
    private torus(radius: number, tube: number, pos: number[], mat: T.Material = this.brass, parent: T.Object3D = this.root) { return this.mesh(new T.TorusGeometry(radius, tube, 8, 64), mat, parent, pos); }
    private bolt(pos: number[], face = 'front', parent: T.Object3D = this.root, r = .035) { const g = new T.Group(); g.position.fromArray(pos); g.quaternion.setFromUnitVectors(normal.front, normal[face]); parent.add(g); const b = this.cylinder(r, .025, [0, 0, 0], this.steel, g, 10); b.rotation.x = Math.PI / 2; this.box([r * 1.3, .009, .009], [0, 0, .018], this.dark, g, .002); }
    private engraving(text: string, pos: number[], width: number, height: number, face = 'front', parent: T.Object3D = this.root) {
        const c = document.createElement('canvas');
        c.width = 512;
        c.height = 128;
        const x = c.getContext('2d')!;
        const enamel = ['rail-block','gauge-clamp','film-magazine'].includes(this.shape);
        x.fillStyle = enamel ? '#283431' : '#d8c38d';
        x.fillRect(0, 0, 512, 128);
        x.strokeStyle = enamel ? '#919579' : '#88682e';
        x.lineWidth = 3;
        x.strokeRect(9, 10, 494, 108);
        x.fillStyle = enamel ? '#fff0c6' : '#35281a';
        x.font = enamel ? '700 64px Arial,sans-serif' : '500 52px Georgia,serif';
        x.textBaseline = 'middle';
        x.textAlign = 'center';
        x.fillText(text, 256, 66, 465);
        const map = new T.CanvasTexture(c);
        map.colorSpace = T.SRGBColorSpace;
        this.textures.push(map);
        const m = new T.MeshStandardMaterial({ map, metalness: enamel ? .05 : .65, roughness: enamel ? .77 : .43 });
        this.materials.push(m);
        const plaque = this.mesh(new T.PlaneGeometry(width, height), m, parent, pos);
        plaque.quaternion.setFromUnitVectors(normal.front, normal[face]);
        plaque.userData.inscription = text;
        return plaque;
    }
    private dovetail(pos: number[], reverse = false) { const s = new T.Shape(), sign = reverse ? -1 : 1; s.moveTo(-.11, -.065 * sign); s.lineTo(.11, -.065 * sign); s.lineTo(.073, .065 * sign); s.lineTo(-.073, .065 * sign); s.closePath(); return this.mesh(new T.ExtrudeGeometry(s, { depth: .035, bevelEnabled: true, bevelThickness: .003, bevelSize: .004, bevelSegments: 1, steps: 1 }), this.lightWood, this.root, pos); }
    private joinery() {
        // Individual boards, through-fingers, inset bottom and ledges are structural.
        this.box([3.02, .18, 2.22], [0, -.79, 0]);
        for (const z of [-1.02, 1.02])
            for (let i = 0; i < 5; i++) {
                if (this.linked && this.shape === 'joinery' && z > 0 && i >= 3) {
                    this.box([.27, .294, .15], [-1.355, -.57 + i * .298, z], this.wood);
                    this.box([.32, .294, .15], [1.33, -.57 + i * .298, z], this.wood);
                }
                else if (!this.linked && this.shape === 'joinery' && z > 0 && i === 1) {
                    this.box([.96, .294, .15], [-1.01, -.272, z], this.wood);
                    this.box([1.73, .294, .15], [.625, -.272, z], this.wood);
                }
                else
                    this.box([2.98, .294, .15], [0, -.57 + i * .298, z], i % 2 ? this.wood : this.lightWood);
            }
        for (const x of [-1.42, 1.42])
            for (let i = 0; i < 5; i++)
                this.box([.16, .294, 1.91], [x, -.57 + i * .298, 0], i % 2 ? this.lightWood : this.wood);
        for (const z of [-1.08, 1.08])
            for (const x of [-1.32, 1.32])
                for (let i = 0; i < 5; i++) {
                    const tail = this.dovetail([x, -.54 + i * .298, z], i % 2 === 0);
                    if (z < 0)
                        tail.rotation.y = Math.PI;
                }
        if (this.linked && this.shape === 'joinery') {
            const carrier = new T.Shape(); carrier.moveTo(-1.21, .177); carrier.lineTo(1.17, .177); carrier.lineTo(1.17, .77); carrier.lineTo(-1.21, .77); carrier.closePath();
            const bore = new T.Path(); bore.absarc(-.75, .47, .105, 0, Math.PI * 2, true); carrier.holes.push(bore);
            this.mesh(new T.ExtrudeGeometry(carrier, { depth: .05, bevelEnabled: false }), this.wood, this.root, [0, 0, 1.015]);
        }
        for (const z of [-.93, .93])
            this.box([2.7, .08, .1], [0, .69, z], this.dark);
    }
    private body() {
        const shape = this.shape;
        if (['astrolabe', 'reliquary', 'cylinder'].includes(shape)) {
            const hex = shape === 'reliquary', radius = 1.48, segments = hex ? 6 : 40;
            this.cylinder(radius, .18, [0, -.8, 0], this.wood, this.root, segments);
            // Staves leave a real well, rather than a solid cylinder with a painted lid.
            const count = hex ? 6 : 24;
            for (let i = 0; i < count; i++) {
                const a = i * Math.PI * 2 / count;
                const w = hex ? 1.48 : Math.PI * 2 * radius / count * .96;
                const wall = this.box([w, shape === 'cylinder' ? 1.73 : 1.43, .14], [Math.sin(a) * (hex ? 1.24 : 1.4), -.03, Math.cos(a) * (hex ? 1.24 : 1.4)], this.wood);
                wall.rotation.y = a;
            }
            for (const y of [-.66, shape === 'cylinder' ? .76 : .61]) {
                const ring = this.torus(1.48, .045, [0, y, 0], shape === 'cylinder' ? this.dark : this.brass);
                ring.rotation.x = Math.PI / 2;
            }
            if (shape === 'astrolabe') {
                const rim = new T.Shape();
                rim.absarc(0, 0, 1.48, 0, Math.PI * 2, false);
                const hole = new T.Path();
                hole.absarc(0, 0, 1.09, 0, Math.PI * 2, true);
                rim.holes.push(hole);
                const seat = this.mesh(new T.ExtrudeGeometry(rim, { depth: .14, bevelEnabled: true, bevelSize: .012, bevelThickness: .008, bevelSegments: 1, steps: 1, curveSegments: 48 }), this.brass);
                seat.rotation.x = -Math.PI / 2;
                seat.position.y = .66;
                this.box([2.1, 1.17, .16], [0, .05, 1.45], this.dark);
                for (let i = 0; i < 12; i++) {
                    const a = i * Math.PI / 6;
                    this.bolt([Math.sin(a) * 1.47, .58, Math.cos(a) * 1.47], i % 2 ? 'front' : 'back');
                }
                this.cylinder(1.58, .09, [0, -.9, 0], this.brass);
            }
            if (hex && !this.linked) {
                for (let i = 0; i < 3; i++) {
                    const a = i * Math.PI * 2 / 3;
                    this.cylinder(.075, .28, [Math.sin(a) * 1.05, .55, Math.cos(a) * 1.05], this.brass);
                    const guide = this.cylinder(.025, 1, [Math.sin(a) * 1.05, .7, Math.cos(a) * 1.05], this.steel);
                    guide.userData.dynamic = true;
                    this.guides.push(guide);
                }
                for (let i = 0; i < 6; i++) {
                    const a = i * Math.PI / 3;
                    this.cylinder(.06, 1.5, [Math.sin(a) * 1.47, 0, Math.cos(a) * 1.47], this.brass, this.root, 12);
                }
            }
        }
        else if (shape === 'book') {
            this.box([3.15, .14, 2.35], [0, -.82, 0], this.wood);
            this.box([.2, 1.5, 2.25], [-1.48, -.02, 0], this.wood);
            for (let i = 0; i < 20; i++) {
                const y = -.7 + i * .072, material = i % 3 ? this.lightWood : this.wood;
                if (i < 6) this.box([2.8, .065, 2.12], [.05, y, 0], material, this.root, .008);
                else {
                    // A genuine hollow cut through the pages, with a solid lower stack.
                    for (const x of [-1.21, 1.31]) this.box([.28, .065, 2.12], [x, y, 0], material, this.root, .008);
                    for (const z of [-.95, .95]) this.box([2.24, .065, .22], [.05, y, z], material, this.root, .008);
                }
            }
            for (const z of [-.72, 0, .72])
                this.box([.12, 1.52, .12], [-1.59, -.02, z], this.brass);
        }
        else if (['cabinet', 'vault', 'pagoda'].includes(shape)) {
            this.box([3.12, .2, 2.3], [0, -.83, 0]);
            if (shape !== 'pagoda')
                this.box([3.12, .18, 2.3], [0, .77, 0]);
            if (this.linked && shape === 'cabinet') {
                // Mortise for the drawer's rear keeper; the captive screw enters through it.
                for (const x of [-.825, .825]) this.box([1.35, 1.5, .16], [x, -.02, -1.03]);
                this.box([.30, 1.15, .16], [0, -.195, -1.03]);
                this.box([.30, .15, .16], [0, .655, -1.03]);
            } else this.box([3, 1.5, .16], [0, -.02, -1.03]);
            for (const x of [-1.43, 1.43]) {
                if (shape === 'pagoda' && x > 0) {
                    this.box([.16, .72, 2.2], [x, -.4, 0]);
                    this.box([.16, .24, 2.2], [x, .65, 0]);
                }
                else
                    this.box([.16, 1.5, 2.2], [x, -.02, 0]);
            }
            for (const x of [-1.33, 1.33])
                this.box([.14, 1.52, .2], [x, -.03, 1.07], shape === 'vault' ? this.steel : this.lightWood);
            if (shape === 'cabinet')
                this.box([2.7, .11, 2.05], [0, .04, 0]);
            if (shape === 'pagoda') {
                for (const y of [-.73, -.08, .61]) {
                    if (y < 0) {
                        this.box([3.28, .1, 2.4], [0, y, 0], this.brass);
                        this.box([2.75, .08, 1.98], [0, y + .08, 0], this.wood);
                    }
                    else {
                        for (const x of [-1.48, 1.48])
                            this.box([.18, .1, 2.4], [x, y, 0], this.brass);
                        for (const z of [-1.1, 1.1])
                            this.box([3.1, .1, .18], [0, y, z], this.brass);
                    }
                }
                for (const x of [-1.28, 1.28])
                    for (const z of [-.88, .88])
                        this.box([.2, .28, .2], [x, -1, z], this.wood);
            }
            else if (shape === 'vault') {
                for (const y of [-.7, .65])
                    for (const z of [-1.16, 1.16])
                        this.box([3.25, .12, .1], [0, y, z], this.steel);
                for (const x of [-1.4, 1.4])
                    for (const y of [-.6, .56])
                        this.bolt([x, y, 1.2]);
                for (const x of [-1.16, 1.16])
                    for (const z of [-.82, .82])
                        this.box([.35, .28, .38], [x, -.99, z], this.dark);
                this.box([2.72, 1.46, .1], [0, -.06, -1.15], this.steel);
            }
        }
        else {
            this.joinery();
            if (shape === 'toolchest') {
                for (const x of [-1.18, 1.18]) {
                    this.box([.12, 1.55, 2.28], [x, -.02, 0], this.dark);
                    for (const y of [-.57, .56])
                        for (const z of [-1.16, 1.16])
                            this.bolt([x, y, z], z < 0 ? 'back' : 'front');
                }
                this.box([1.0, .1, .15], [0, -.55, 1.16], this.dark);
            }
        }
        // Lid hinges, mortised rails, corner furniture and real screw heads.
        if (!this.linked && !['vault', 'cabinet', 'reliquary', 'astrolabe', 'book', 'cylinder'].includes(shape))
            for (const x of [-.8, .8]) {
                this.box([.32, .24, .04], [x, .72, -1.1], this.brass);
                const barrel = this.cylinder(.065, .42, [x, .9, -1.02], this.brass);
                barrel.rotation.z = Math.PI / 2;
                for (const y of [.55, .66])
                    this.bolt([x, y, -1.17], 'back');
            }
        if (!this.linked && shape === 'book')
            for (const z of [-.7, .7]) {
                this.box([.08, .3, .28], [-1.48, .73, z], this.brass);
                const barrel = this.cylinder(.055, .4, [-1.4, .9, z], this.brass);
                barrel.rotation.x = Math.PI / 2;
            }
        if (!this.linked && shape === 'cylinder')
            for (const x of [-.55, .55]) {
                this.box([.2, .25, .1], [x, .74, -1.37], this.brass);
                const barrel = this.cylinder(.055, .3, [x, .9, -1.4], this.brass);
                barrel.rotation.z = Math.PI / 2;
            }
        if (!this.linked && (shape === 'vault' || shape === 'cabinet'))
            for (const y of [-.55, .38]) {
                const hinge = this.cylinder(.075, .32, [-1.4, y, 1.16], this.steel);
                this.box([.35, .13, .08], [-1.27, y, 1.15], this.steel);
            }
        if (shape === 'labyrinth')
            this.mazeTrack();
    }

    private fittedHousing() {
        switch (this.shape) {
            case 'astrolabe':
                // The rack and the return follower sit in the lower apron. A slot shows only their engagement.
                for (const x of [-.91,.79]) this.box([.71,.309,.069],[x,-.274,1.689]);
                for (const y of [-.396,-.175]) this.box([.995,.059,.069],[-.06,y,1.689]);
                this.box([2.32,.018,.017],[-.04,-.412,1.728],this.lightWood);
                break;
            case 'labyrinth':
                // Side cheeks recess the upright guide and leave its slider in a narrow vertical way.
                for (const x of [1.075,1.335]) this.box([.105,1.37,.118],[x,.095,1.29]);
                for (const y of [-.548,.745]) this.box([.325,.083,.118],[1.205,y,1.29]);
                break;
            case 'reliquary':
                for (const x of [-.361,.361]) {
                    this.box([.177,.576,.15],[x,.53,1.47]);
                    this.box([.139,.038,.019],[x,.674,1.551],this.lightWood);
                }
                break;
            case 'toolchest':
                // The cord lies behind two wooden bridges. Its middle is reachable through the notch.
                for (const x of [-.52,.52]) this.box([.552,.164,.094],[x,.87,1.314]);
                this.box([1.566,.063,.122],[0,.767,1.286],this.dark);
                this.recessedScrew(.70,-1.316,.241);
                break;
            case 'cabinet':
                this.recessedScrew(.48,-1.282,.223);
                break;
            case 'cylinder': {
                const collar=this.torus(.153,.024,[0,.58,1.575],this.dark);
                collar.rotation.z=Math.PI/8;
                for (const x of [-.179,.179]) this.box([.101,.329,.126],[x,.58,1.455]);
                break;
            }
        }
    }

    private recessedScrew(y: number, z: number, radius: number) {
        const frame=new T.Shape(); frame.absarc(0,0,radius+.073,0,Math.PI*2,false);
        const opening=new T.Path(); opening.absarc(0,0,radius,0,Math.PI*2,true); frame.holes.push(opening);
        this.mesh(new T.ExtrudeGeometry(frame,{depth:.046,bevelEnabled:false,curveSegments:32}),this.wood,this.root,[0,y,z]);
    }

    private drawerInset(group: T.Group, width: number, height: number, depth: number) {
        const opening=width*.33, slot=height*.28, thick=depth*.34, face=(depth-thick)/2;
        this.box([width,height,depth-thick],[0,0,-thick*.5],this.wood,group);
        for (const side of [-1,1]) {
            this.box([(width-opening)*.5,height,thick],[side*(width+opening)*.25,0,face],this.wood,group);
            this.box([opening,(height-slot)*.5,thick],[0,side*(height+slot)*.25,face],this.wood,group);
        }
        this.box([opening*.91,slot*.78,.009],[0,0,depth*.5-thick+.005],this.dark,group,.009);
    }
    private mazeTrack() {
        if (this.linked) {
            // Slice the complement of the channel union: these are real recesses, not black lines over a solid face.
            const cells = [[0, 0], [1, 0], [1, 1], [2, 1], [2, 2], [0, 1]], rects: number[][] = [];
            const at = (c: number[]) => [-.72 + c[0] * .675, -.35 + c[1] * .45];
            for (const c of cells) for (const d of cells) if (Math.abs(c[0] - d[0]) + Math.abs(c[1] - d[1]) <= 1) { const a = at(c), b = at(d); rects.push([Math.min(a[0], b[0]) - .065, Math.max(a[0], b[0]) + .065, Math.min(a[1], b[1]) - .065, Math.max(a[1], b[1]) + .065]); }
            const xs = [...new Set([-1.2, 1.2, ...rects.flatMap(r => [r[0], r[1]])])].sort((a, b) => a - b);
            this.box([2.4, 1.22, .04], [0, 0, 1.07], this.dark);
            for (let i = 1; i < xs.length; i++) {
                const x0 = xs[i - 1], x1 = xs[i], x = (x0 + x1) / 2;
                const gaps = rects.filter(r => x > r[0] && x < r[1]).map(r => [r[2], r[3]]).sort((a, b) => a[0] - b[0]);
                let y = -.61;
                for (const gap of [...gaps, [.61, .61]]) { if (gap[0] > y + .0001) this.box([x1 - x0, gap[0] - y, .10], [x, (y + gap[0]) / 2, 1.12], this.brass, this.root, .002); y = Math.max(y, gap[1]); }
            }
            this.engraving('✧', [.63, .55, 1.102], .12, .12);
            for (const x of [-1.13, 1.13]) for (const y of [-.53, .54]) this.bolt([x, y, 1.20]);
            return;
        }
        this.box([2.4, 1.22, .1], [0, 0, 1.12], this.dark);
        const cells = [[0, 0], [1, 0], [1, 1], [2, 1], [2, 2], [0, 1]];
        const point = (c: number[]) => [-.72 + c[0] * .675, -.35 + c[1] * .45, 1.182];
        for (const c of cells)
            for (const d of cells)
                if (Math.abs(c[0] - d[0]) + Math.abs(c[1] - d[1]) === 1 && cells.indexOf(c) < cells.indexOf(d)) {
                    const a = point(c), b = point(d), dx = Math.abs(a[0] - b[0]), dy = Math.abs(a[1] - b[1]);
                    this.box([dx + .13, dy + .13, .022], [(a[0] + b[0]) / 2, (a[1] + b[1]) / 2, 1.181], this.brass);
                    this.box([dx + .065, dy + .065, .026], [(a[0] + b[0]) / 2, (a[1] + b[1]) / 2, 1.196], this.dark);
                }
        this.engraving('✧', [.63, .64, 1.207], .23, .2);
        for (const x of [-1.13, 1.13])
            for (const y of [-.53, .54])
                this.bolt([x, y, 1.2]);
    }
    private interior(treasure: Construction['treasure']) {
        const floor = this.shape === 'pagoda' ? (this.linked ? .57 : .03) : this.shape === 'book' ? -.3 : -.66;
        if (this.linked && this.shape === 'pagoda') this.box([2.75, .08, 1.98], [0, .52, 0], this.wood);
        this.treasureBase = floor + (this.linked ? (this.shape === 'pagoda' ? .05 : .11) : this.shape === 'astrolabe' ? .45 : .23);
        if (['astrolabe', 'reliquary', 'cylinder'].includes(this.shape))
            this.cylinder(1.29, .055, [0, floor, 0], this.lining, this.root, this.shape === 'reliquary' ? 6 : 48);
        else
            this.box([2.65, .055, 1.87], [0, floor, 0], this.lining);
        for (const x of [-.86, .86])
            this.box([.08, .13, 1.7], [x, floor + .06, 0], this.wood);
        this.box([1.5, this.linked && this.shape === 'pagoda' ? .04 : .09, 1.2], [0, floor + (this.linked && this.shape === 'pagoda' ? .025 : .07), 0], this.lining);
        this.treasure.name = 'artifact-inlay'; this.root.add(this.treasure);
        this.treasure.position.y = this.treasureBase;
        if (!this.linked) { this.cylinder(.13, .18, [0, floor + .07, 0], this.brass);
        this.cylinder(.08, this.shape === 'astrolabe' ? .6 : .35, [0, this.shape === 'astrolabe' ? -.36 : -.23, 0], this.steel, this.treasure); }
        this.artifact(treasure);
    }
    private artifact(treasure: Construction['treasure'], inlayRadius = .58) {
        this.cylinder(inlayRadius, .045, [0, -.04, 0], this.lining, this.treasure);
        if (treasure === 'compass') {
            const cup = this.cylinder(.39, .1, [0, 0, 0], this.brass, this.treasure);
            const face = this.cylinder(.33, .018, [0, .06, 0], this.lightWood, this.treasure);
            for (let i = 0; i < 8; i++) {
                const a = i * Math.PI / 4;
                const tick = this.box([.018, .018, .07], [Math.sin(a) * .26, .08, Math.cos(a) * .26], this.dark, this.treasure);
                tick.rotation.y = a;
            }
            const needle = this.mesh(new T.ConeGeometry(.07, .5, 3), this.steel, this.treasure, [0, .11, 0]);
            needle.rotation.z = Math.PI / 2;
            needle.rotation.y = .4;
        }
        else if (treasure === 'key') {
            const head = this.torus(.19, .045, [-.35, .07, 0], this.brass, this.treasure);
            head.rotation.x = Math.PI / 2;
            this.box([.65, .07, .07], [.06, .07, 0], this.brass, this.treasure);
            for (const x of [.2, .34])
                this.box([.08, .07, .18], [x, .07, .07], this.brass, this.treasure);
        }
        else if (treasure === 'scroll') {
            this.box([.78, .04, .68], [0, .03, 0], this.lightWood, this.treasure);
            for (const z of [-.34, .34]) {
                const roll = this.cylinder(.09, 1, [0, .09, z], this.lightWood, this.treasure);
                roll.rotation.z = Math.PI / 2;
            }
            for (let z = -.2; z <= .2; z += .08)
                this.box([.55, .006, .012], [0, .058, z], this.dark, this.treasure);
        }
        else if (treasure === 'film') {
            this.box([1.08,.036,.30],[0,.018,0],this.dark,this.treasure);
            for (const z of [-.215,.215]) {
                this.box([1.08,.036,.027],[0,.018,z],this.dark,this.treasure);
                for (let i=0;i<10;i++) this.box([.053,.036,.078],[-.50+i*.111,.018,z*.837],this.dark,this.treasure);
            }
            for (const x of [-.389,-.129,.129,.389]) {
                this.box([.218,.014,.248],[x,.043,0],this.steel,this.treasure);
                this.box([.175,.006,.085],[x,.052,.039],this.lightWood,this.treasure);
                this.box([.136,.006,.059],[x-.013,.052,-.046],this.wood,this.treasure);
            }
        }
        else {
            const s = new T.Shape();
            for (let i = 0; i < 10; i++) {
                const a = i * Math.PI / 5, r = i % 2 ? .18 : .39;
                const x = Math.sin(a) * r, y = Math.cos(a) * r;
                i ? s.lineTo(x, y) : s.moveTo(x, y);
            }
            s.closePath();
            const star = this.mesh(new T.ExtrudeGeometry(s, { depth: .07, bevelEnabled: true, bevelSize: .018, bevelThickness: .015, bevelSegments: 2, steps: 1 }), this.brass, this.treasure);
            star.rotation.x = -Math.PI / 2;
        }
    }
    private gear(radius: number, parent: T.Object3D) {
        const s = new T.Shape();
        const teeth = 16;
        for (let i = 0; i < teeth * 4; i++) {
            const a = i * Math.PI * 2 / (teeth * 4), r = (i % 4 === 1 || i % 4 === 2) ? radius : radius * .83;
            const x = Math.sin(a) * r, y = Math.cos(a) * r;
            i ? s.lineTo(x, y) : s.moveTo(x, y);
        }
        s.closePath();
        const mesh = this.mesh(new T.ExtrudeGeometry(s, { depth: .1, bevelEnabled: true, bevelSize: .008, bevelThickness: .008, bevelSegments: 1, steps: 1 }), this.brass, parent, [0, 0, -.05]);
        for (let i = 0; i < 5; i++) {
            const spoke = this.box([radius * 1.35, .04, .12], [0, 0, 0], this.steel, parent);
            spoke.rotation.z = i * Math.PI / 5;
        }
        this.bolt([0, 0, .09], 'front', parent, .055);
        return mesh;
    }
    private part(p: Part) {
        const g = new T.Group();
        g.userData.part = p.id;
        this.root.add(g);
        this.parts.set(p.id, g);
        const [w, h, d] = p.size;
        const appearance = p.appearance ?? 'mechanism';
        if (this.linked && p.id === 'maze-x') {
            this.box([.20, .20, .08], [0, 0, .07], this.brass, g);
            const follower = this.cylinder(.045, .14, [0, 0, -.035], this.steel, g, 16); follower.rotation.x = Math.PI / 2;
            for (const y of [-.14, .14]) { const bearing = this.mesh(new T.CylinderGeometry(.038, .038, .20, 16, 1, true), this.brass, g, [0, y, .10]); bearing.rotation.z = Math.PI / 2; }
            this.box([.12, .32, .05], [0, 0, .10], this.wood, g);
        }
        else if (this.linked && appearance === 'cord') {
            const rope = this.material(0x8e744e, .01, .95, 'felt');
            for (const side of [-1, 1]) {
                const strand = this.cylinder(.035, 1, [0, 0, 0], rope, g, 12);
                strand.userData.tiedCord = side; strand.userData.dynamic = true;
                const knot = this.torus(.042, .016, [0, 0, 0], rope, g); knot.userData.cordKnot = side; knot.userData.dynamic = true;
                // Each anchor stays attached to the case, even after cutting.
                this.torus(.06, .025, [side * w / 2, -.26, 0], this.brass, g);
            }
        }
        else if (this.linked && p.type === 'removable' && appearance === 'bolt' && this.shape !== 'book') {
            const grooves = this.shape === 'pagoda' ? [[-.39, -.23], [-.20, -.14], [-.11, .09]] : this.shape === 'labyrinth' ? [[-.39, -.14], [-.11, .09]] : [[-.39, .09]];
            const core = this.cylinder(.022, .48, [0, 0, -.15], this.steel, g, 16); core.rotation.x = Math.PI / 2;
            for (const [a, b] of grooves) { const shaft = this.cylinder(w * .28, b - a, [0, 0, (a + b) / 2], this.steel, g, 16); shaft.rotation.x = Math.PI / 2; }
            const head = this.cylinder(w * .46, .07, [0, 0, .10], this.brass, g, 20); head.rotation.x = Math.PI / 2;
            this.torus(.045, .012, [0, 0, .15], this.brass, g);
            this.torus(w * .50, .025, [0, 0, -.36], this.brass, g);
        }
        else if (this.linked && appearance === 'bolt' && this.shape === 'vault') {
            this.box([.12, .84, .10], [0, 0, -.14], this.steel, g);
            for (const y of [-.31, .31]) { const bolt = this.cylinder(.053, .42, [.16, y, -.14], this.steel, g, 16); bolt.rotation.z = Math.PI / 2; }
        }
        else if (this.linked && appearance === 'bolt' && this.shape === 'book') {
            this.box([w, h, d], [0, 0, 0], this.brass, g);
            this.box([w * .55, .10, .22], [0, h * .45, -.07], this.steel, g);
            this.torus(.07, .025, [0, .16, .09], this.brass, g);
        }
        else if (appearance === 'screw') {
            const head = this.cylinder(w * .5, d, [0, 0, 0], this.steel, g);
            head.rotation.x = Math.PI / 2;
            this.box([w * .68, .035, .018], [0, 0, d * .53], this.dark, g, .005);
            if (!this.linked) this.torus(w * .58, .022, [0, 0, -d * .4], this.brass, g);
            const thread = this.cylinder(w * .16, this.linked ? .20 : .5, [0, 0, this.linked ? -.10 : -.2], this.steel, g, 16);
            thread.rotation.x = Math.PI / 2; thread.name = 'screw-thread-shaft'; thread.userData.dynamic = this.linked;
            if (this.linked) {
                const points = Array.from({ length: 65 }, (_, i) => { const t = i / 64, angle = t * Math.PI * 2 * (.20 / .12); return new T.Vector3(Math.cos(angle) * w * .17, Math.sin(angle) * w * .17, -.20 + .20 * t); });
                this.mesh(new T.TubeGeometry(new T.CatmullRomCurve3(points), 64, .008, 5, false), this.brass, g);
            } else for (let i = 0; i < 7; i++) this.torus(w * .18, .009, [0, 0, -i * .046 - .1], this.brass, g);
        }
        else if (appearance === 'cord') {
            const rope = this.material(0x8e744e, .01, .95, 'felt');
            for (const side of [-1, 1]) {
                const half = new T.Group();
                half.userData.cordSide = side;
                half.position.x = side * w / 4;
                g.add(half);
                const strand = this.cylinder(h * .46, w / 2, [0, 0, 0], rope, half, 10);
                strand.rotation.z = Math.PI / 2;
                for (let x = -w / 4 + .08; x < w / 4; x += .12) {
                    const wrap = this.torus(h * .48, .006, [x, 0, 0], rope, half);
                    wrap.rotation.y = Math.PI / 2;
                }
            }
            this.box([.15, h * 1.5, d * 1.2], [0, 0, 0], rope, g);
        }
        else if (this.linked && appearance === 'peg') {
            const head = this.cylinder(w * .45, .12, [0, 0, .07], this.lightWood, g, 16); head.rotation.x = Math.PI / 2;
            this.box([.14, .08, .38], [0, -.10, -.16], this.wood, g);
            const profile = new T.Shape(); profile.moveTo(.18, -.10); profile.lineTo(.18, .10); profile.lineTo(.04, -.04); profile.lineTo(.04, -.10); profile.closePath();
            const wedge = this.mesh(new T.ExtrudeGeometry(profile, { depth: .14, bevelEnabled: false }), this.lightWood, g, [-.07, 0, 0]); wedge.rotation.y = Math.PI / 2; wedge.name = 'punch-cam'; wedge.userData.dynamic = true;
            this.box([w * .5, .02, .01], [0, 0, .132], this.dark, g);
        }
        else if (appearance === 'peg') {
            const peg = this.cylinder(w * .45, this.linked ? .42 : d * 2, [0, 0, this.linked ? -.09 : 0], this.lightWood, g, 16);
            peg.rotation.x = Math.PI / 2;
            this.box([w * .5, .02, .01], [0, 0, this.linked ? .126 : d * 1.05], this.dark, g);
        }
        else if (appearance === 'gear') {
            this.gear(w / 2, g);
            if (this.concealed) {
                const face=this.cylinder(w*.423,.039,[0,0,.111],this.wood,g,46);
                face.rotation.x=Math.PI/2;
                this.torus(w*.31,.010,[0,0,.134],this.lightWood,g);
                this.box([.031,.104,.019],[0,w*.29,.142],this.lightWood,g,.007);
            }
        }
        else if (appearance === 'rack') {
            this.box([w, h, d], [0, 0, 0], this.steel, g);
            const pitch = this.linked ? 2 * Math.PI * .30 / 16 : .13;
            for (let x = -w / 2 + .07; x < w / 2; x += pitch)
                this.box([this.linked ? pitch * .46 : .065, this.linked ? .08 : .095, d * .9], [x, this.linked ? .095 : h * .7, 0], this.brass, g, .005);
            if (!this.linked) for (const x of [-w * .32, w * .32])
                this.box([.16, h * 2, d * .5], [x, 0, -d * .8], this.dark, g);
            if (this.linked) {
                const ramp = new T.Shape(); ramp.moveTo(.21, h / 2); ramp.lineTo(.75, h / 2); ramp.lineTo(.75, h / 2 + .15); ramp.closePath();
                this.mesh(new T.ExtrudeGeometry(ramp, { depth: .08, bevelEnabled: false }), this.brass, g, [0, 0, -.03]);
            }
        }
        else if (appearance === 'iris') {
            const drive = new T.Group();
            drive.userData.irisDrive = true;
            g.add(drive);
            if (this.linked) {
                const outline = new T.Shape(); outline.absarc(0, 0, 1.32, 0, Math.PI * 2, false);
                const bore = new T.Path(); bore.absarc(0, 0, .88, 0, Math.PI * 2, true); outline.holes.push(bore);
                drive.userData.camSlots = [];
                for (let i = 0; i < 6; i++) {
                    const points = Array.from({ length: 49 }, (_, k) => { const p = irisJoint(k / 48, i).slotPoint; return new T.Vector2(p[0], -p[1]); });
                    drive.userData.camSlots.push(points.map(p => [p.x, -p.y]));
                    const left: T.Vector2[] = [], right: T.Vector2[] = [];
                    for (let k = 0; k < points.length; k++) { const tangent = points[Math.min(k + 1, points.length - 1)].clone().sub(points[Math.max(0, k - 1)]).normalize(), offset = new T.Vector2(-tangent.y, tangent.x).multiplyScalar(.035); left.push(points[k].clone().add(offset)); right.push(points[k].clone().sub(offset)); }
                    const slot = new T.Path(); const path = [...left, ...right.reverse()]; path.forEach((p, j) => j ? slot.lineTo(p.x, p.y) : slot.moveTo(p.x, p.y)); slot.closePath(); outline.holes.push(slot);
                }
                const ring = this.mesh(new T.ExtrudeGeometry(outline, { depth: .06, bevelEnabled: false, curveSegments: 64 }), this.brass, drive, [0, .12, 0]); ring.rotation.x = -Math.PI / 2;
                this.box([.08, .10, .10], [.95, .12, .95], this.steel, drive);
                if (this.concealed) {
                    const bezel = new T.Shape(); bezel.absarc(0,0,1.33,0,Math.PI*2,false);
                    const opening = new T.Path(); opening.absarc(0,0,.94,0,Math.PI*2,true); bezel.holes.push(opening);
                    this.mesh(new T.ExtrudeGeometry(bezel,{depth:.044,bevelEnabled:false,curveSegments:64}),this.wood,drive,[0,.263,0]).rotateX(-Math.PI/2);
                    this.torus(1.232,.011,[0,.309,0],this.lightWood,drive).rotateX(Math.PI/2);
                }
            } else { const ring = this.torus(w * .46, .075, [0, 0, 0], this.brass, drive); ring.rotation.x = Math.PI / 2; }
            for (let i = 0; i < 6; i++) {
                const a = i * Math.PI / 3, leaf = new T.Group();
                leaf.userData.leaf = i;
                leaf.position.set(Math.sin(a) * 1.05, 0, Math.cos(a) * 1.05);
                leaf.rotation.y = a;
                g.add(leaf);
                const s = new T.Shape();
                s.moveTo(-.23, 0);
                s.lineTo(-.44, .65);
                s.lineTo(-.18, 1.09);
                s.lineTo(.34, .93);
                s.lineTo(.37, .2);
                s.closePath();
                const m = this.mesh(new T.ExtrudeGeometry(s, { depth: .008, bevelEnabled: false }), i % 2 ? this.steel : this.brass, leaf);
                m.rotation.x = -Math.PI / 2;
                m.position.y = i * .012;
                this.cylinder(.04, .07, [0, .05, 0], this.brass, leaf, 12);
            }
            for (let i = 0; i < 12; i++) {
                const a = i * Math.PI / 6;
                this.cylinder(.028, .025, [Math.sin(a) * 1.23, this.linked ? .1925 : .06, Math.cos(a) * 1.23], this.steel, drive, 8);
            }
            if (this.linked) for (let i = 0; i < 6; i++) {
                const leaf = g.children.find(o => o.userData.leaf === i)!;
                const arm = this.box([.245, .035, .07], [.10, .08, -.07], this.steel, leaf); arm.rotation.y = Math.atan2(.14, .20);
                const pin = this.cylinder(.025, .19, [.20, .14, -.14], this.steel, leaf, 12); pin.userData.bladePin = i;
            }
            this.batch(drive);
        }
        else if (appearance === 'ring') {
            if (this.linked && p.visual?.face === 'top') {
                const radius = w * .48, goal = p.id === 'moon' ? 1 : 2, gap = -Math.PI / 2 - goal * Math.PI / 2, s = new T.Shape();
                s.absarc(0, 0, radius + .06, gap + .11, gap + Math.PI * 2 - .11, false);
                s.absarc(0, 0, radius - .12, gap + Math.PI * 2 - .11, gap + .11, true); s.closePath();
                const collar = this.mesh(new T.ExtrudeGeometry(s, { depth: .12, bevelEnabled: true, bevelSize: .008, bevelThickness: .004, bevelSegments: 1, steps: 1 }), this.concealed ? this.wood : this.brass, g); collar.rotation.x = -Math.PI / 2;
                this.engraving(p.visual.mark ?? '', [0, .125, radius - .02], .22, .18, 'top', g);
            }
            else if (p.visual?.face === 'top') {
                const ring = this.torus(w * .48, .1, [0, 0, 0], this.brass, g);
                ring.rotation.x = Math.PI / 2;
                if (p.visual?.mark)
                    this.engraving(p.visual.mark, [0, .13, w * .48], .22, .18, 'top', g);
                for (let i = 0; i < 12; i++) {
                    const a = i * Math.PI / 6;
                    const tick = this.box([.04, .05, .1], [Math.sin(a) * w * .48, .1, Math.cos(a) * w * .48], i === 0 ? this.steel : this.dark, g);
                    tick.rotation.y = a;
                }
            }
            else {
                const dial = this.cylinder(w * .5, d, [0, 0, 0], this.concealed ? this.dark : this.brass, g);
                dial.rotation.x = Math.PI / 2;
                const canvas = document.createElement('canvas');
                canvas.width = canvas.height = 512;
                const x = canvas.getContext('2d')!;
                x.fillStyle = this.concealed ? '#323939' : '#b28c4f';
                x.beginPath();
                x.arc(256, 256, 250, 0, Math.PI * 2);
                x.fill();
                x.strokeStyle = this.concealed ? '#78807a' : '#66491f';
                x.lineWidth = 4;
                x.beginPath();
                x.arc(256, 256, 241, 0, Math.PI * 2);
                x.stroke();
                x.fillStyle = this.concealed ? '#f0e2c7' : '#231e16';
                x.font = 'bold 80px Georgia';
                x.textAlign = 'center';
                x.textBaseline = 'middle';
                for (let i = 0; i <= p.max; i++) {
                    const a = i * Math.PI * 2 / (p.max + 1);
                    x.fillText(String(i), 256 + Math.sin(a) * 174, 256 - Math.cos(a) * 174);
                }
                const tex = new T.CanvasTexture(canvas);
                tex.colorSpace = T.SRGBColorSpace;
                this.textures.push(tex);
                const mat = new T.MeshStandardMaterial({ map: tex, metalness: this.concealed ? .32 : .7, roughness: this.concealed ? .58 : .4 });
                this.materials.push(mat);
                this.mesh(new T.CircleGeometry(w * .49, 48), mat, g, [0, 0, d * .52]);
                const pointerShape = new T.Shape();
                pointerShape.moveTo(-.035, .035);
                pointerShape.lineTo(.035, .035);
                pointerShape.lineTo(0, -.035);
                pointerShape.closePath();
                const pointer = this.mesh(new T.ExtrudeGeometry(pointerShape, { depth: .012, bevelEnabled: false }), this.steel, g, [0, w * .6, d * .6]);
                pointer.userData.fixedDialMarker = true;
                pointer.userData.dynamic = true;
                this.bolt([0, 0, d * .6], 'front', g, .035);
            }
        }
        else if (appearance === 'wheel') {
            if (this.concealed) {
                this.cylinder(w*.421,.07,[0,0,0],this.wood,g,36).rotateX(Math.PI/2);
                this.box([w*.67,.042,.045],[0,0,.043],this.lightWood,g,.014);
            } else {
                this.torus(w * .42, .032, [0, 0, 0], this.brass, g);
                for (let i = 0; i < 3; i++) {
                    const spoke = this.box([w * .8, .04, .06], [0, 0, 0], this.steel, g);
                    spoke.rotation.z = i * Math.PI / 3;
                }
            }
            this.bolt([0, 0, .055], 'front', g);
        }
        else if (appearance === 'drawer') {
            if (this.concealed) this.drawerInset(g,w,h,d);
            else this.box([w, h, d], [0, 0, 0], this.wood, g);
            const depth = this.linked ? 1.5 : .8;
            this.box([w * .8, .06, depth], [0, -h * .42, -depth / 2], this.lightWood, g);
            for (const x of [-w * .44, w * .44])
                this.box([.065, h * .8, this.linked ? 1.5 : .86], [x, 0, this.linked ? -.75 : -.4], this.wood, g);
            this.box([w * .9, h * .8, .07], [0, 0, this.linked ? -1.48 : -.82], this.wood, g);
            if (!this.linked && this.shape === 'pagoda') {
                const post = this.cylinder(.045, .35, [p.id === 'front' ? .95 : 0, h * .9, -.65], this.brass, g);
                this.box([.38, .045, .1], [p.id === 'front' ? .95 : 0, h * 1.25, -.65], this.steel, g);
            }
            if (this.linked && this.shape === 'cabinet') {
                // A shallow apron conceals the body-mounted cable wheel without intersecting it.
                this.box([.58, .30, .05], [.90, -.335, .13], this.wood, g);
                for (const x of [.64, 1.16]) this.box([.045, .20, .16], [x, -.235, .07], this.wood, g);
                if (this.concealed) {
                    for (const x of [-.694,.694]) this.box([.985,.125,.054],[x,-.019,.202],this.wood,g);
                    this.box([1.98,.032,.080],[0,-.084,.184],this.lightWood,g);
                }
            }
            if (!this.concealed) {
                const handle = this.torus(.12, .025, [0, 0, d * .65], this.brass, g);
                handle.scale.y = .55;
            }
            if (this.linked) {
                for (const x of [-w * .38, w * .38]) this.box([.08, .06, 1.45], [x, -h * .52, -.74], this.steel, g);
                // Retaining blocks meet the fixed runners before the drawer can leave the case.
                for (const x of [-w * .38, w * .38]) this.box([.14, .10, .12], [x, -h * .48, -1.35], this.brass, g);
                if (this.shape === 'pagoda') {
                    const front = p.id === 'front', z0 = front ? -1.42 : -1.20, z1 = front ? -.40 : -.30, offset = front ? .58 : .41;
                    const top = (z: number) => (front ? .14 : -.13) - (.035 / .375) * (z + offset), bottom = front ? .08 : -.20;
                    const ramp = new T.Shape(); ramp.moveTo(z0, bottom); ramp.lineTo(z1, bottom); ramp.lineTo(z1, top(z1)); ramp.lineTo(z0, top(z0)); ramp.closePath();
                    const cam = this.mesh(new T.ExtrudeGeometry(ramp, { depth: .12, bevelEnabled: false }), this.brass, g, [front ? .96 : -.49, 0, 0]); cam.rotation.y = -Math.PI / 2; cam.name = 'drawer-cam:' + p.id; cam.userData.dynamic = true;
                }
            } else for (const x of [-w * .4, w * .4])
                this.box([.06, .065, 1.05], [x, -h * .52, -.42], this.brass, g);
        }
        else if (p.id === 'lid' || appearance === 'door' || appearance === 'cap') {
            if (['cylinder', 'reliquary'].includes(this.shape)) {
                if (this.linked && this.shape === 'reliquary') {
                    // A front mortise lets the fixed locking fork pass through the guided lid.
                    const cap = new T.Shape(); cap.moveTo(-.14, -1.349); cap.lineTo(-.14, -1.11); cap.lineTo(.14, -1.11); cap.lineTo(.14, -1.349);
                    for (let i = 1; i <= 5; i++) cap.lineTo(Math.sin(i * Math.PI / 3) * 1.43, -Math.cos(i * Math.PI / 3) * 1.43); cap.closePath();
                    const slab = this.mesh(new T.ExtrudeGeometry(cap, { depth: .15, bevelEnabled: true, bevelSize: .012, bevelThickness: .006, bevelSegments: 1, steps: 1 }), this.wood, g, [0, -.075, 0]); slab.rotation.x = -Math.PI / 2;
                    for (let i = 1; i <= 5; i++) this.cylinder(.035, .025, [Math.sin(i * Math.PI / 3) * 1.29, .085, Math.cos(i * Math.PI / 3) * 1.29], this.brass, g, 12);
                } else {
                    this.cylinder(1.43, .15, [0, 0, 0], this.wood, g, this.shape === 'reliquary' ? 6 : 48);
                    const ring = this.torus(1.31, .025, [0, .08, 0], this.brass, g); ring.rotation.x = Math.PI / 2;
                }
                this.engraving('✧', [0, .091, 0], .5, .35, 'top', g);
            }
            else {
                this.box([w, h, d], [0, 0, 0], this.wood, g);
                if (appearance === 'door') {
                    // Inner backplate and bolt train remain visible after the door opens.
                    if (!this.linked) this.box([w * .86, h * .78, .035], [0, 0, -d * .56], this.dark, g);
                    for (const x of [-w * .37, w * .37]) for (const y of [-h * .29, h * .29]) this.bolt([x, y, -d * .64], 'back', g);
                    if (!this.linked) for (const side of [-1, 1]) {
                        const bar = this.box([w * .45, .12, .09], [side * w * .29, 0, -d * .72], this.steel, g);
                        bar.userData.innerBoltSide = side; bar.userData.dynamic = true;
                    }
                    if (!this.linked) { const cam = new T.Group(); cam.position.z = -d * .78; cam.rotation.y = Math.PI;
                    cam.userData.innerCam = true; g.add(cam); this.gear(.18, cam); this.batch(cam); }
                    this.box([w * .86, h * .83, .035], [0, 0, d * .56], this.concealed ? this.wood : this.dark, g);
                    for (const x of [-w * .4, w * .4])
                        for (const y of [-h * .35, h * .35])
                            this.bolt([x, y, d * .6], 'front', g);
                    if (this.concealed) {
                        this.box([.383,.047,.029],[w*.304,-h*.225,d*.70],this.dark,g,.012);
                        if (this.shape==='vault') for (const x of [-.80,0,.80]) this.torus(.274,.025,[x,.23,d*.66],this.wood,g);
                    } else {
                        const pull = this.torus(.14, .024, [w * .32, 0, d * .7], this.brass, g);
                        pull.scale.y = 1.45;
                    }
                }
                else {
                    for (const x of [-w * .44, w * .44])
                        this.box([.045, .025, d * .89], [x, h * .55, 0], this.brass, g);
                    for (const z of [-d * .44, d * .44])
                        this.box([w * .89, .025, .045], [0, h * .55, z], this.brass, g);
                    const diamond = this.box([w * .36, .025, d * .36], [0, h * .56, 0], this.lightWood, g);
                    diamond.rotation.y = Math.PI / 4;
                    this.engraving('✧', [0, h * .66, 0], .4, .26, 'top', g);
                    if (this.shape === 'toolchest') {
                        for (const x of [-.4, .4])
                            this.box([.08, .26, .08], [x, .2, 0], this.dark, g);
                        this.box([.9, .08, .08], [0, .32, 0], this.dark, g);
                    }
                }
            }
        }
        else if (appearance === 'bolt') {
            this.box([w, h, d], [0, 0, 0], this.steel, g);
            this.box([w * .5, h * .5, d * .5], [0, 0, d * .65], this.brass, g);
            for (const x of [-w * .32, w * .32])
                this.bolt([x, 0, d * .55], 'front', g);
        }
        else {
            this.box([w, h, d], [0, 0, 0], p.type === 'button' ? this.brass : this.wood, g);
            if (p.type === 'button') {
                const knob = this.cylinder(Math.min(w, h) * .38, d * .6, [0, 0, d * .6], this.steel, g);
                knob.rotation.x = Math.PI / 2;
            }
            else {
                this.box([w * .65, .025, d * .2], [0, 0, d * .55], this.concealed ? this.lightWood : this.brass, g);
                // Undercut shoulders and fixed runners give panels an actual captive track.
                if (!this.linked) for (const y of [-h * .48, h * .48])
                    this.box([w * 1.12, .045, d * .45], [0, y, -d * .55], this.dark, g);
            }
        }
        if (this.linked && this.shape === 'joinery' && p.id === 'slide') {
            const left = this.box([1.075, .07, .035], [-.2425, -.20, .14], this.brass, g); left.name = 'comb-left'; left.userData.dynamic = true;
            const right = this.box([.385, .07, .035], [.6575, -.20, .14], this.brass, g); right.name = 'comb-right'; right.userData.dynamic = true;
            this.box([.07, .07, .26], [.49, -.20, .24], this.steel, g);
            this.box([.07, .16, .06], [.49, -.145, .10], this.brass, g);
            if (this.concealed) {
                this.box([w,.407,.051],[0,-.029,.176],this.wood,g);
                for (const y of [-.131,.071]) this.box([w*.86,.022,.012],[0,y,.207],this.lightWood,g,.005);
            }
        }
        if (this.concealed && this.shape==='book' && p.id==='slide') {
            this.box([w,h+.104,.044],[0,.043,.133],this.wood,g,.014);
            this.box([w*.83,.032,.017],[0,.063,.162],this.lightWood,g,.007);
        }
        if (p.visual?.mark && !['ring', 'iris'].includes(appearance))
            this.engraving(p.visual.mark, [0, h * .12, d * .57], Math.min(w * .5, .4), Math.min(h * .45, .18), 'front', g);
        this.batch(g);
        this.apply(p, p.value);
    }
    apply(p: Part, value: number) {
        const g = this.parts.get(p.id);
        if (!g)
            return;
        this.values.set(p.id, value);
        if (this.workbench) return;
        const v = value / p.max;
        g.position.fromArray(p.position);
        g.quaternion.identity();
        g.scale.setScalar(1);
        const visual = p.visual, appearance = p.appearance ?? 'mechanism';
        const native = p.id === 'lid' || appearance === 'iris' || (appearance === 'ring' && visual?.face === 'top');
        const face = visual?.face ?? (p.position[2] < -1 ? 'back' : Math.abs(p.position[0]) > 1.45 ? 'right' : 'front');
        if (!native)
            g.quaternion.setFromUnitVectors(normal.front, normal[face]);
        const motion = visual?.motion;
        if (appearance === 'cord') { }
        else if (motion) {
            if (motion.mode === 'translate')
                g.position.addScaledVector(axis[motion.axis], v * motion.travel);
            else {
                const q = new T.Quaternion().setFromAxisAngle(axis[motion.axis], v * motion.travel);
                g.quaternion.premultiply(q);
                if (motion.pivot) {
                    const pivot = new T.Vector3().fromArray(motion.pivot);
                    g.position.add(pivot.clone().sub(pivot.clone().applyQuaternion(q)));
                }
            }
        }
        else if (appearance === 'screw') {
            g.rotateZ(-value * 2.3);
            g.position.addScaledVector(normal[face], value * .1);
        }
        else if (appearance === 'peg')
            g.position.addScaledVector(normal[face], -v * .2);
        else if (p.type === 'hinge') {
            g.position.set(0, .9, -1.02);
            g.rotation.x = -v * 1.6;
            for (const child of g.children)
                if (!child.userData.hingeAdjusted) {
                    child.position.z += 1.02;
                    child.userData.hingeAdjusted = true;
                }
        }
        else if (p.type === 'slider')
            g.position.addScaledVector(Math.abs(p.position[0]) > 1.4 ? axis.z : axis.x, value * .65);
        else if (p.type === 'removable')
            g.position.addScaledVector(normal[face], v * .9);
        else if (p.type === 'rotator')
            g.rotateZ(value * Math.PI * 2 / (p.max + 1));
        else if (p.type === 'button')
            g.position.addScaledVector(normal[face], -v * .12);
        if (appearance === 'ring' && visual?.face !== 'top') {
            const angle = v * (motion?.travel ?? Math.PI * 2 * p.max / (p.max + 1));
            for (const child of g.children)
                if (child.userData.fixedDialMarker) {
                    child.position.set(0, p.size[0] * .6, p.size[2] * .6).applyAxisAngle(axis.z, -angle);
                    child.rotation.z = -angle;
                }
        }
        if (appearance === 'screw' && motion)
            g.position.addScaledVector(normal[face], v * (this.linked ? .12 : .22));
        if (this.linked && appearance === 'cord') {
            for (const child of g.children) {
                const side = child.userData.tiedCord ?? child.userData.cordKnot; if (!side) continue;
                const joint = tiedCord(side, p.size[0], v);
                if (child.userData.cordKnot) child.position.fromArray(joint.end);
                else { const start = new T.Vector3().fromArray(joint.anchor), end = new T.Vector3().fromArray(joint.end), delta = end.clone().sub(start); child.position.copy(start.add(end).multiplyScalar(.5)); child.quaternion.setFromUnitVectors(axis.y, delta.clone().normalize()); child.scale.y = delta.length(); }
            }
        }
        else if (appearance === 'cord') {
            for (const child of g.children) {
                const side = child.userData.cordSide;
                if (side) {
                    const a = side * v * .95;
                    child.position.x = side * p.size[0] / 2 - side * p.size[0] / 4 * Math.cos(a);
                    child.position.y = -side * p.size[0] / 4 * Math.sin(a);
                    child.rotation.z = a;
                }
                else
                    child.scale.setScalar(1 - v * .95);
            }
        }
        if (appearance === 'iris') {
            g.quaternion.identity();
            for (const drive of g.children)
                if (drive.userData.irisDrive)
                    drive.rotation.y = this.linked ? irisJoint(v, 0).driveRotation : v * .8;
            for (const leaf of g.children)
                if (leaf.userData.leaf !== undefined) {
                    const a = leaf.userData.leaf * Math.PI / 3;
                    leaf.rotation.y = this.linked ? irisJoint(v, leaf.userData.leaf).bladeAngle : a - v * 1.35;
                    leaf.position.set(Math.sin(a) * 1.05, 0, Math.cos(a) * 1.05);
                }
        }
        if (p.id === 'maze-x') {
            const y = this.state.parts.find(p => p.id === 'maze-y')?.value ?? 0;
            g.position.y += y * .45;
        }
    }
    linkPose() {
        if (this.workbench) {
            this.workbench.update(this.values);
            return;
        }
        if (this.rig) {
            for (const p of this.state.parts) this.apply(p, this.values.get(p.id) ?? p.value);
            this.rig.update(this.state, this.values);
            return;
        }
        if (this.shape === 'vault' || this.shape === 'cabinet') {
            const lid = this.state.parts.find(p => p.id === 'lid'), motion = lid?.visual?.motion;
            if (lid && motion?.pivot) {
                const v = (this.values.get('lid') ?? lid.value) / lid.max, q = new T.Quaternion().setFromAxisAngle(axis[motion.axis], v * motion.travel), pivot = new T.Vector3().fromArray(lid.position).add(new T.Vector3().fromArray(motion.pivot));
                for (const id of this.shape === 'vault' ? ['dial-a', 'dial-b', 'dial-c', 'wheel', 'bolt'] : ['bolt']) {
                    const g = this.parts.get(id);
                    if (g) {
                        g.position.sub(pivot).applyQuaternion(q).add(pivot);
                        g.quaternion.premultiply(q);
                    }
                }
            }
        }
        if (this.shape === 'vault' || this.shape === 'cabinet') {
            const door = this.parts.get('lid'), p = this.state.parts.find(p => p.id === 'lid'), travel = this.values.get('bolt') ?? 0;
            if (door && p) for (const child of door.children) {
                if (child.userData.innerBoltSide) child.position.x = child.userData.innerBoltSide * (p.size[0] * .29 - travel * .22);
                if (child.userData.innerCam) child.rotation.z = -travel * 1.35;
            }
        }
        if (this.shape === 'reliquary') {
            const value = this.values.get('lid') ?? 0, extension = .1 + value * 1.35;
            for (const guide of this.guides) {
                guide.scale.y = extension;
                guide.position.y = .65 + extension / 2;
            }
            for (const id of ['plate', 'safety']) {
                const g = this.parts.get(id);
                if (g)
                    g.position.y += value * 1.35;
            }
        }
        if (this.shape === 'labyrinth') {
            const g = this.parts.get('maze-x'), p = this.state.parts.find(p => p.id === 'maze-x');
            if (g && p)
                g.position.y = p.position[1] + (this.values.get('maze-y') ?? 0) * .45;
        }
    }
    setState(state: RenderState) { this.state = state; }
    setCompletion(progress: number) { if (this.workbench) return; if (this.linked) { this.treasure.visible = true; this.treasure.position.y = this.treasureBase; this.treasure.rotation.y = 0; return; } this.treasure.visible = progress > 0; this.treasure.position.y = this.treasureBase + progress * .24; this.treasure.rotation.y = (1 - progress) * .35; }
    dispose() { this.materials.forEach(m => m.dispose()); this.textures.forEach(t => t.dispose()); }
}
