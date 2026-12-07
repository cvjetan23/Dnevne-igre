import * as T from 'three';
import type { Part, RenderState } from './renderer';
import { safeCrank } from './kinematics';

type Builder = {
    root: T.Group; parts: Map<string, T.Group>;
    wood: T.Material; brass: T.Material; steel: T.Material; dark: T.Material;
    box: (size: number[], pos: number[], mat?: T.Material, parent?: T.Object3D, bevel?: number) => T.Mesh;
    cylinder: (radius: number, height: number, pos: number[], mat?: T.Material, parent?: T.Object3D, segments?: number) => T.Mesh;
    torus: (radius: number, tube: number, pos: number[], mat?: T.Material, parent?: T.Object3D) => T.Mesh;
    mesh: (geo: T.BufferGeometry, mat: T.Material, parent?: T.Object3D, pos?: number[]) => T.Mesh;
    batch: (g: T.Group) => void;
};
const Y = new T.Vector3(0, 1, 0), Z = new T.Vector3(0, 0, 1);
const axes: Record<string, T.Vector3> = { x: new T.Vector3(1, 0, 0), y: Y, z: Z };
const normals: Record<string, T.Vector3> = { front: Z, back: Z.clone().negate(), right: axes.x, left: axes.x.clone().negate(), top: Y, bottom: Y.clone().negate() };
const vec = (p: number[]) => new T.Vector3().fromArray(p);

/** Visible mounts and transmissions. Nothing here can authorize a move or change a score. */
export class MechanicalAssembly {
    readonly root = new T.Group();
    private fixed = new T.Group();
    private moving = new Map<string, T.Group>();
    private rods = new Map<string, T.Mesh>();
    private attached = new Map<T.Group, string>();
    private configs = new Map<string, Part>();
    private shape: string;
    constructor(private b: Builder, state: RenderState) {
        this.shape = state.construction!.shape;
        this.root.name = 'mechanical-assembly';
        b.root.add(this.root); this.root.add(this.fixed);
        for (const p of state.parts) this.configs.set(p.id, p);
        this.mounts(state);
        this.hinges(state);
        if (this.shape === 'joinery') this.coffer();
        if (this.shape === 'cabinet') this.cabinet();
        if (this.shape === 'vault') this.safe();
        if (this.shape === 'astrolabe') this.astrolabe();
        if (this.shape === 'labyrinth') this.maze();
        if (this.shape === 'reliquary') this.reliquary();
        if (this.shape === 'pagoda') this.crossedDrawers();
        if (this.shape === 'book') this.book();
        if (this.shape === 'cylinder') this.punch();
        if (this.shape === 'toolchest') this.chest();
        for (const child of this.fixed.children) if (child instanceof T.Group) b.batch(child);
        b.batch(this.fixed);
    }
    private group(key: string, fixed = false, follows?: string) {
        const g = new T.Group(); g.name = key;
        (fixed ? this.fixed : this.root).add(g);
        if (!fixed) this.moving.set(key, g);
        if (follows) { this.attached.set(g, follows); g.userData.attachment = follows; }
        return g;
    }
    private line(key: string, a: number[], c: number[], radius = .025, parent: T.Group = this.fixed, mat = this.b.steel) {
        const mesh = this.b.cylinder(radius, 1, [0, 0, 0], mat, parent, 12);
        mesh.name = key; mesh.userData.dynamic = true; this.rods.set(key, mesh); this.poseLine(key, a, c);
        return mesh;
    }
    private spring(key: string, a: number[], c: number[], radius = .055, parent: T.Group = this.fixed) {
        const points = Array.from({ length: 81 }, (_, i) => { const t = i / 80, angle = t * Math.PI * 16; return new T.Vector3(Math.cos(angle) * radius, t - .5, Math.sin(angle) * radius); });
        const mesh = this.b.mesh(new T.TubeGeometry(new T.CatmullRomCurve3(points), 80, .009, 6, false), this.b.steel, parent);
        mesh.name = key; mesh.userData.dynamic = true; this.rods.set(key, mesh); this.poseLine(key, a, c);
        return mesh;
    }
    private poseLine(key: string, a: number[], c: number[]) {
        const mesh = this.rods.get(key)!; const start = vec(a), end = vec(c), delta = end.clone().sub(start);
        mesh.position.copy(start.add(end).multiplyScalar(.5));
        mesh.quaternion.setFromUnitVectors(Y, delta.clone().normalize()); mesh.scale.set(1, delta.length(), 1);
    }
    private sleeve(key: string, at: number[], direction: T.Vector3, r = .10, length = .23, parent: T.Group = this.fixed) {
        const g = this.group(key, parent === this.fixed);
        if (parent !== this.fixed) { this.root.remove(g); parent.add(g); }
        g.position.fromArray(at); g.quaternion.setFromUnitVectors(Y, direction);
        g.userData.fixedGuide = true;
        const outer = this.b.mesh(new T.CylinderGeometry(r, r, length, 20, 1, true), this.b.brass, g);
        for (const y of [-length / 2, length / 2]) {
            const lip = this.b.torus(r, .018, [0, y, 0], this.b.brass, g); lip.rotation.x = Math.PI / 2;
        }
        return outer;
    }
    private guide(p: Part) {
        const motion = p.visual?.motion;
        if (!motion || motion.mode !== 'translate') return;
        const n = normals[p.visual?.face ?? 'front'], along = axes[motion.axis], across = n.clone().cross(along).normalize();
        const q = new T.Quaternion().setFromUnitVectors(Z, n);
        const width = new T.Vector3(p.size[0], 0, 0).applyQuaternion(q), height = new T.Vector3(0, p.size[1], 0).applyQuaternion(q);
        const span = Math.abs(width.dot(along)) + Math.abs(height.dot(along));
        const gap = (Math.abs(width.dot(across)) + Math.abs(height.dot(across))) / 2 + .025;
        const center = vec(p.position).addScaledVector(along, motion.travel / 2).addScaledVector(n, -.065);
        const length = span + Math.abs(motion.travel) + .13;
        const g = this.group('fixed-guide:' + p.id, true); g.userData.fixedGuide = true;
        for (const side of [-1, 1]) {
            const mid = center.clone().addScaledVector(across, side * gap);
            this.line('guide:' + p.id + ':' + side, mid.clone().addScaledVector(along, -length / 2).toArray(), mid.clone().addScaledVector(along, length / 2).toArray(), .032, g, this.b.brass);
            for (const end of [-1, 1]) this.b.box([.085, .085, .085], mid.clone().addScaledVector(along, end * length / 2).toArray(), this.b.dark, g);
        }
    }
    private mounts(state: RenderState) {
        for (const p of state.parts) {
            if (p.type === 'slider' && p.appearance !== 'drawer' && p.id !== 'lid' && !['maze-x', 'maze-y', 'bolt', 'rack'].includes(p.id)) this.guide(p);
            if (p.appearance === 'screw' || p.appearance === 'peg') {
                const n = normals[p.visual?.face ?? 'front'];
                const g = this.group('mount:' + p.id, true); g.userData.fixedGuide = true;
                this.b.box([.48, .48, .05], p.position.map((x, i) => x - n.getComponent(i) * .035), this.b.dark, g);
                this.sleeve('sleeve:' + p.id, p.position, n, p.size[0] * .34, .22, g);
            }
        }
        const pin: Record<string, number[]> = { joinery: [-.75, .47, 1.04], labyrinth: [.63, .72, 1.20], pagoda: [0, .65, 1.14] };
        if (pin[this.shape]) {
            this.sleeve('captive-pin-guide', pin[this.shape], Z, .12, .25);
            const lid = this.configs.get('lid')!;
            const strap = this.group('lid-catch-strap', false, 'lid');
            const p = pin[this.shape];
            this.b.box([.18, lid.position[1] - p[1] + .08, .045], [p[0], (lid.position[1] + p[1]) / 2, p[2] - .32], this.b.brass, strap);
            this.b.torus(.07, .023, [p[0], p[1], p[2] - .32], this.b.steel, strap);
            this.b.batch(strap);
        }
        for (const p of state.parts.filter(p => p.appearance === 'drawer')) {
            const q = new T.Quaternion().setFromUnitVectors(Z, normals[p.visual?.face ?? 'front']);
            const g = this.group('runner:' + p.id, true); g.userData.fixedGuide = true;
            for (const x of [-p.size[0] * .38, p.size[0] * .38]) {
                const a = new T.Vector3(x, -p.size[1] * .5, -1.52).applyQuaternion(q).add(vec(p.position));
                const c = new T.Vector3(x, -p.size[1] * .5, -.03).applyQuaternion(q).add(vec(p.position));
                this.line('runner:' + p.id + ':' + x, a.toArray(), c.toArray(), .045, g, this.b.brass);
                this.b.box([.12, .1, .1], c.toArray(), this.b.dark, g);
            }
        }
    }
    private hinges(state: RenderState) {
        const lid = state.parts.find(p => p.id === 'lid'), m = lid?.visual?.motion;
        if (!lid || !m?.pivot || m.mode !== 'rotate') return;
        const axis = axes[m.axis], pivot = vec(lid.position).add(vec(m.pivot));
        const locations = this.shape === 'book' ? [-.65, .65] : this.shape === 'cabinet' || this.shape === 'vault' ? [-.23, .23] : [-.65, .65];
        for (const [i, location] of locations.entries()) {
            const at = pivot.clone().addScaledVector(axis, location);
            const base = this.group('hinge-fixed:' + i, true); base.position.copy(at);
            base.userData.hingePivot = at.toArray(); base.userData.hingeAxis = axis.toArray();
            for (const side of [-1, 1]) {
                const knuckle = this.b.cylinder(.065, .13, axis.clone().multiplyScalar(side * .14).toArray(), this.b.brass, base, 16);
                knuckle.quaternion.setFromUnitVectors(Y, axis);
            }
            const pin = this.b.cylinder(.028, .42, [0, 0, 0], this.b.steel, base, 12); pin.quaternion.setFromUnitVectors(Y, axis);
            const moving = this.group('hinge-moving:' + i, false, 'lid');
            const knuckle = this.b.cylinder(.069, .13, at.toArray(), this.b.brass, moving, 16); knuckle.quaternion.setFromUnitVectors(Y, axis);
            moving.userData.jointPoint = at.toArray();
            const attachment = this.b.box(this.shape === 'book' ? [.14, .055, .24] : this.shape === 'vault' || this.shape === 'cabinet' ? [.25, .12, .05] : [.25, .05, .17], at.clone().add(this.shape === 'book' ? new T.Vector3(.07, 0, 0) : this.shape === 'cabinet' || this.shape === 'vault' ? new T.Vector3(.12, 0, -.015) : new T.Vector3(0, -.015, .08)).toArray(), this.b.brass, moving);
            this.b.batch(base); this.b.batch(moving);
        }
    }
    private coffer() {
        const dog = this.group('side-panel-dog', false, 'side');
        this.b.box([.10, .16, .24], [1.56, .25, .45], this.b.brass, dog);
        this.b.box([.075, .06, .78], [1.61, .17, .83], this.b.brass, dog);
        this.b.box([1.275, .06, .05], [.9725, .17, 1.22], this.b.brass, dog);
        const head = this.b.box([.14, .15, .05], [.335, .22, 1.22], this.b.steel, dog); head.name = 'side-dog-head';
        this.b.batch(dog);
    }
    private cabinet() {
        const keeper = this.group('drawer-rear-keeper', false, 'drawer');
        this.line('drawer-keeper-arm', [0, .33, -.34], [0, .48, -1.03], .035, keeper, this.b.brass);
        this.b.torus(.075, .015, [0, .48, -1.03], this.b.brass, keeper);
        const g = this.group('cabinet-shaft', true);
        this.b.box([.45, .25, .06], [.90, .14, 1.02], this.b.dark, g);
        this.line('release-spindle', [.90, .14, 1.01], [.90, .14, 1.22], .035, g);
        this.sleeve('release-bearing', [.90, .14, 1.07], Z, .075, .14, g);
        // Bowden cable: the quarter-turn spool pays out exactly the bolt's 0.24 stroke.
        const r = .24 / (Math.PI / 2), tangentX = .90 + r;
        this.line('cabinet-cable-vertical', [tangentX, .14, 1.10], [tangentX, -.09, 1.10], .015, g, this.b.dark);
        const pulley = this.b.torus(.065, .015, [tangentX + .065, -.025, 1.10], this.b.brass, g);
        const transmission = this.group('cabinet-transmission');
        this.line('cabinet-cable-tail', [tangentX, -.09, 1.10], [1.30, -.09, 1.10], .015, transmission, this.b.dark);
        this.sleeve('cabinet-bolt-bearing', [1.50, -.09, 1.19], axes.x, .09, .22, g);
        this.b.box([.20, .25, .13], [1.50, -.12, 1.12], this.b.brass, g);
        const spool = this.group('cabinet-spool', false, 'release');
        const drum = this.b.cylinder(r, .08, [.90, .14, 1.08], this.b.brass, spool, 32); drum.rotation.x = Math.PI / 2; drum.name = 'cable-spool-drum';
        this.spring('cabinet-return-spring', [1.30, -.09, 1.16], [1.77, -.09, 1.16], .045, transmission);
        this.b.box([.32, .08, .10], [1.63, -.15, 1.12], this.b.steel, g);
        this.b.torus(.04, .015, [1.77, -.09, 1.16], this.b.brass, g);
        const strike = this.group('cabinet-door-strike', false, 'lid');
        this.b.box([.18, .15, .06], [1.19, -.09, 1.10], this.b.steel, strike);
    }
    private safe() {
        const back = this.group('door-transmission', false, 'lid');
        this.b.box([2.3, 1.18, .035], [0, -.05, 1.035], this.b.dark, back);
        for (const x of [-.8, 0, .8]) {
            this.line('dial-spindle:' + x, [x, .18, 1.02], [x, .18, 1.32], .033, back);
            this.sleeve('dial-bearing:' + x, [x, .18, 1.05], Z, .07, .09, back);
        }
        for (const y of [-.65, -.03]) this.sleeve('door-bolt-bearing:' + y, [1.04, y, 1.02], axes.x, .065, .18, back);
        this.line('handle-spindle', [.25, -.34, .96], [.25, -.34, 1.34], .035, back);
        for (const y of [-.79, .11]) this.b.box([.88, .06, .07], [.98, y, 1.02], this.b.brass, back);
        for (const x of [.63, 1.30]) this.b.box([.06, .94, .10], [x, -.34, 1.02], this.b.dark, back);
        for (const y of [-.65, -.03]) this.sleeve('safe-frame-receiver:' + y, [1.48, y, 1.03], axes.x, .075, .16);
        this.line('safe-link', [.45, -.34, .98], [1.15, -.34, .98], .03, back);
        this.line('safe-crank', [.25, -.34, .98], [.45, -.34, .98], .045, back, this.b.brass);
        const cam = this.b.cylinder(.09, .06, [.25, -.34, .98], this.b.brass, back, 24); cam.rotation.x = Math.PI / 2;
        const gate = this.group('safe-fence', false, 'lid');
        this.b.box([1.95, .07, .07], [0, .51, .99], this.b.steel, gate);
        for (const x of [-.8, 0, .8]) this.b.box([.060, .08, .06], [x, .46, .99], this.b.steel, gate);
        for (const [i, target] of [2, 3, 1].entries()) {
            const x = [-.8, 0, .8][i], rotor = this.group('safe-gate:' + i, false, 'dial-' + ['a', 'b', 'c'][i]);
            const shape = new T.Shape(), phase = target * Math.PI / 3;
            for (let k = 0; k <= 96; k++) {
                const a = k * Math.PI * 2 / 96, wrapped = Math.atan2(Math.sin(a - phase), Math.cos(a - phase));
                const radius = Math.abs(wrapped) < .24 ? .16 : .235;
                const px = x + Math.sin(a) * radius, py = .18 + Math.cos(a) * radius;
                k ? shape.lineTo(px, py) : shape.moveTo(px, py);
            }
            shape.closePath(); this.b.mesh(new T.ExtrudeGeometry(shape, { depth: .045, bevelEnabled: false }), this.b.brass, rotor, [0, 0, .97]);
        }
    }
    private astrolabe() {
        const g = this.group('astrolabe-bearings', true);
        this.line('gear-axle', [-.55, .12, 1.42], [-.55, .12, 1.60], .045, g);
        this.sleeve('gear-bearing', [-.55, .12, 1.51], Z, .10, .16, g);
        for (const x of [-.28, .72]) {
            this.b.box([.12, .34, .055], [x, -.30, 1.49], this.b.brass, g);
            for (const y of [-.43, -.17]) this.b.box([.2, .07, .12], [x, y, 1.57], this.b.dark, g);
        }
        this.sleeve('safety-button-guide', [.6, .33, 1.42], Z, .10, .15, g);
        const follower = this.group('rack-cam-follower');
        const gatePin = this.b.cylinder(.045, .28, [.6, .10, 1.54], this.b.steel, follower, 12); gatePin.name = 'rack-gate-pin';
        const roller = this.b.cylinder(.055, .08, [.6, -.02, 1.54], this.b.brass, follower, 16); roller.rotation.x = Math.PI / 2;
        this.sleeve('follower-guide', [.6, -.01, 1.50], Y, .075, .13, g);
        this.line('iris-safety-rod', [.6, .33, 1.42], [1.06, .68, 1.00], .025, g);
        const pawl = this.group('iris-safety-pawl');
        this.b.box([.12, .12, .26], [.95, .91, .95], this.b.steel, pawl);
        this.b.box([.16, .12, .24], [1.02, .83, 1.02], this.b.dark, g);
    }
    private maze() {
        const g = this.group('maze-guide', true); g.userData.fixedGuide = true;
        this.line('maze-vertical-guide', [1.2, -.49, 1.26], [1.2, .73, 1.26], .035, g, this.b.brass);
        for (const y of [-.49, .73]) this.b.box([.17, .09, .14], [1.2, y, 1.23], this.b.steel, g);
        const cross = this.group('maze-crosshead');
        for (const offset of [-.14, .14]) this.line('crosshead:' + offset, [-.84, -.35 + offset, 1.30], [1.2, -.35 + offset, 1.30], .018, cross);
        this.b.mesh(new T.CylinderGeometry(.065, .065, .36, 16, 1, true), this.b.brass, cross, [1.2, -.35, 1.26]);
        this.b.box([.38, .18, .055], [.77, .72, 1.12], this.b.dark, g);
        this.spring('maze-gate-spring', [.72, .655, 1.075], [1.12, .655, 1.075], .035, g);
        const gate = this.group('maze-gate');
        this.b.box([.18, .065, .07], [.63, .655, 1.075], this.b.steel, gate);
    }
    private reliquary() {
        const g = this.group('reliquary-fixed-chassis', true);
        // A real cylindrical neck supports the two collars on the hexagonal body.
        this.b.mesh(new T.CylinderGeometry(1.40, 1.40, .59, 48, 1, true, .10, Math.PI * 2 - .20), this.b.dark, g, [0, .28, 0]);
        for (const y of [.03, .30, .57]) { const ring = this.b.torus(1.45, .035, [0, y, 0], this.b.brass, g); ring.rotation.x = Math.PI / 2; }
        const bridge = this.group('collar-locking-fork', false, 'plate');
        for (const y of [.15, .44]) this.b.box([.12, .065, .27], [0, y, 1.255], this.b.steel, bridge);
        this.b.box([.10, .70, .08], [0, .51, 1.25], this.b.brass, bridge);
        for (const x of [-.34, .34]) this.line('bridge-brace:' + x, [x, .53, 1.37], [x, .85, 1.66], .038, g);
        this.sleeve('reliquary-safety-guide', [0, .62, 1.35], Y, .085, .16, g);
        for (let i = 0; i < 3; i++) {
            const a = i * Math.PI * 2 / 3, x = Math.sin(a) * 1.05, z = Math.cos(a) * 1.05;
            for (let stage = 0; stage < 4; stage++) {
                const tube = this.group('telescope:' + i + ':' + stage);
                tube.userData.telescopeStage = stage;
                this.b.mesh(new T.CylinderGeometry(.078 - stage * .014, .078 - stage * .014, .55, 16, 1, true), stage % 2 ? this.b.steel : this.b.brass, tube, [x, .425, z]);
            }
            const shoe = this.group('lid-guide-shoe:' + i, false, 'lid');
            this.b.box([.22, .09, .22], [x, .70, z], this.b.brass, shoe);
        }
        const safety = this.group('reliquary-catch');
        this.b.box([.12, .18, .16], [0, .66, 1.35], this.b.steel, safety);
    }
    private crossedDrawers() {
        const g = this.group('crossed-drawer-lock', true);
        for (const pos of [[.90, -.22, .55], [1.10, .14, .55]]) {
            this.b.box([.14, .10, .20], pos, this.b.dark, g);
            this.sleeve('cam-follower-guide:' + pos[0], pos, Y, .052, .14, g);
        }
        for (const id of ['front', 'side']) {
            const follower = this.group('cam-follower:' + id);
            const at = id === 'front' ? [.90, -.21, .55] : [1.10, .15, .55];
            const roller = this.b.cylinder(.03, .12, at, this.b.steel, follower, 16); roller.rotation.z = id === 'front' ? Math.PI / 2 : 0; if (id === 'side') roller.rotation.x = Math.PI / 2;
            const stem = this.b.cylinder(.025, .20, [at[0], at[1] + .08, at[2]], this.b.brass, follower, 12); stem.name = 'follower-stem:' + id;
            follower.userData.contactPoint = at;
        }
        const rocker = this.group('crossed-rocker');
        // A rigid slotted beam accommodates the two guided followers without stretching.
        for (const y of [-.035, .035]) this.b.box([.60, .025, .045], [.30, y, 0], this.b.brass, rocker);
        for (const x of [.015, .585]) this.b.box([.03, .095, .045], [x, 0, 0], this.b.brass, rocker);
        for (const [i, id] of ['front', 'side'].entries()) {
            const z = .925 + i * .09, release = this.group('upper-pin-retainer:' + id);
            this.b.box([.16, .10, .025], [0, .575, z], this.b.steel, release);
            this.sleeve('upper-retainer-guide:' + id, [0, .54, z], Y, .055, .16, g);
            this.line('upper-conduit-rise:' + id, [1.25, id === 'front' ? -.14 : .23, .55], [1.25, .65, z], .017, g);
            this.line('upper-conduit-rim:' + id, [1.25, .65, z], [0, .65, z], .017, g);
        }
    }
    private book() {
        const g = this.group('book-clasp-base', true);
        this.b.box([.12, .2, .38], [1.55, .23, 0], this.b.brass, g);
        for (const y of [.325, .615]) this.b.box([.20, .06, 1.35], [1.49, y, .17], this.b.brass, g);
        this.line('book-clasp-hinge', [1.62, .23, -.2], [1.62, .23, .2], .045, g, this.b.brass);
        const strike = this.group('book-lid-strike', false, 'lid');
        this.b.box([.12, .14, .18], [1.58, .84, 0], this.b.steel, strike);
        this.b.box([.12, .08, .24], [1.57, .80, 0], this.b.brass, strike);
    }
    private punch() {
        const g = this.group('punch-housing', true);
        this.b.box([.35, .24, .12], [0, .61, 1.37], this.b.dark, g);
        const catchGroup = this.group('punch-catch');
        this.b.box([.14, .18, .10], [0, .77, 1.30], this.b.steel, catchGroup);
        this.spring('punch-spring', [0, .35, 1.30], [0, .68, 1.30], .045, g);
        this.b.box([.20, .05, .16], [0, .35, 1.30], this.b.steel, g);
        const strike = this.group('punch-lid-strike', false, 'lid');
        this.b.box([.22, .15, .08], [0, .83, 1.30], this.b.brass, strike);
    }
    private chest() {
        const lid = this.group('chest-lid-fittings', false, 'lid');
        this.b.torus(.09, .027, [0, .90, 1.20], this.b.brass, lid);
        this.b.box([.20, .24, .05], [0, .80, -1.07], this.b.brass, lid);
        const frame = this.group('rear-captive-screw-housing', true);
        this.b.box([.4, .35, .08], [0, .62, -1.09], this.b.steel, frame);
    }
    private delta(id: string) {
        const p = this.configs.get(id), g = this.b.parts.get(id);
        if (!p || !g) return new T.Matrix4();
        const face = p.id === 'lid' || p.appearance === 'iris' || p.appearance === 'ring' && p.visual?.face === 'top' ? Z : normals[p.visual?.face ?? 'front'];
        const base = new T.Matrix4().compose(vec(p.position), new T.Quaternion().setFromUnitVectors(Z, face), new T.Vector3(1, 1, 1));
        g.updateMatrix(); return g.matrix.clone().multiply(base.invert());
    }
    update(state: RenderState, values: Map<string, number>) {
        for (const p of state.parts) this.configs.set(p.id, p);
        const value = (id: string) => values.get(id) ?? state.parts.find(p => p.id === id)?.value ?? 0;
        // Parent transforms are composed from reset local poses, never accumulated between frames.
        if (this.shape === 'vault') {
            const stroke = safeCrank(value('wheel')), bolt = this.b.parts.get('bolt');
            if (bolt) bolt.position.x = stroke.boltX;
            const d = this.delta('lid');
            for (const id of ['dial-a', 'dial-b', 'dial-c', 'wheel', 'bolt']) {
                const part = this.b.parts.get(id); if (!part) continue; part.updateMatrix(); part.matrix.premultiply(d); part.matrix.decompose(part.position, part.quaternion, part.scale);
            }
            this.poseLine('safe-link', [...stroke.crank, .98], [stroke.boltX, -.34, .98]);
            this.poseLine('safe-crank', [.25, -.34, .98], [...stroke.crank, .98]);
            this.moving.get('safe-fence')!.position.y = -.075 * value('bolt');
        }
        if (this.shape === 'cabinet') {
            const r = .24 / (Math.PI / 2), boltX = 1.30 + .24 * value('bolt');
            this.poseLine('cabinet-cable-tail', [.90 + r, -.09, 1.10], [boltX, -.09, 1.10]);
            this.poseLine('cabinet-return-spring', [boltX, -.09, 1.16], [1.77, -.09, 1.16]);
        }
        if (this.shape === 'astrolabe') {
            this.moving.get('rack-cam-follower')!.position.y = -.15 * value('rack') / 3;
            this.moving.get('iris-safety-pawl')!.position.y = -.14 * value('safety');
        }
        if (this.shape === 'labyrinth') {
            this.moving.get('maze-crosshead')!.position.y = value('maze-y') * .45;
            const exit = Math.max(0, value('maze-x') - 1) * Math.max(0, value('maze-y') - 1);
            this.moving.get('maze-gate')!.position.x = .25 * exit;
            this.poseLine('maze-gate-spring', [.72 + .25 * exit, .655, 1.075], [1.12, .655, 1.075]);
            const cursor = this.b.parts.get('maze-x'); if (cursor) cursor.position.y = -.35 + value('maze-y') * .45;
        }
        if (this.shape === 'reliquary') {
            for (const [name, g] of this.moving) if (name.startsWith('telescope:')) g.position.y = g.userData.telescopeStage * .45 * value('lid');
            this.moving.get('reliquary-catch')!.position.y = -.16 * value('safety');
        }
        if (this.shape === 'pagoda') {
            const front = value('front'), side = value('side');
            this.moving.get('cam-follower:front')!.position.y = .035 * front;
            this.moving.get('cam-follower:side')!.position.y = .035 * side;
            const beam = this.moving.get('crossed-rocker')!; beam.position.set(.90, -.21 + .035 * front, .55); beam.rotation.z = Math.atan2(.36 + .035 * (side - front), .20);
            this.moving.get('upper-pin-retainer:front')!.position.y = -.12 * front / 2;
            this.moving.get('upper-pin-retainer:side')!.position.y = -.12 * side / 2;
        }
        if (this.shape === 'cylinder') { this.moving.get('punch-catch')!.position.y = -.14 * value('peg'); this.poseLine('punch-spring', [0, .35, 1.30], [0, .68 - .14 * value('peg'), 1.30]); }
        for (const [g, id] of this.attached) {
            // Local stroke belongs below the parent transform (e.g. the safe's moving fence).
            const own = new T.Matrix4().makeTranslation(0, g.name === 'safe-fence' ? -.075 * value('bolt') : 0, 0);
            g.matrixAutoUpdate = false; g.matrix.copy(this.delta(id).multiply(own));
        }
    }
}
