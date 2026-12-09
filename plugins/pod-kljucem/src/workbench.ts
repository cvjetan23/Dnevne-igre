import * as T from 'three';
import type { Part, RenderState } from './renderer';
import { panelSections, workshopModels } from './workshop-models';
import type { PanelSlot, WorkshopShape } from './workshop-models';

export type WorkbenchShape = 'typecase' | 'signalbox' | 'survey-case' | WorkshopShape;
export type XYZ = [number, number, number];
export type Surfaces = 'wood' | 'lightWood' | 'brass' | 'steel' | 'dark' | 'lining';
type Mounts = Record<Surfaces, T.Material> & {
    root: T.Group;
    box(size: number[], position: number[], material: T.Material, parent: T.Object3D, bevel?: number): T.Mesh;
    cylinder(radius: number, height: number, position: number[], material: T.Material, parent: T.Object3D, segments?: number): T.Mesh;
    mesh(geometry: T.BufferGeometry, material: T.Material, parent: T.Object3D, position?: number[]): T.Mesh;
    engraving(text: string, position: number[], width: number, height: number, face: string, parent: T.Object3D): void;
    batch(parent: T.Group): void;
};

/** The same dimensions create the mesh and its clearance envelope. */
export type Solid = { name: string; owner: T.Group; center: XYZ; size: XYZ };
const axes = { x: new T.Vector3(1, 0, 0), y: new T.Vector3(0, 1, 0), z: new T.Vector3(0, 0, 1) };

export class Workbench {
    readonly parts = new Map<string, T.Group>();
    readonly solids: Solid[] = [];
    readonly seat: T.Group;
    private readonly configs: Map<string, Part>;
    private readonly shape: WorkbenchShape;
    private readonly concealed: boolean;
    private readonly rods = new Map<string, T.Group>();
    private readonly fixed: T.Group;
    private workshopPose?: (values: ReadonlyMap<string, number>) => void;
    private surveyKey?: T.Group;

    constructor(private readonly m: Mounts, state: RenderState) {
        this.shape = state.construction!.shape as WorkbenchShape;
        this.concealed = state.construction!.enclosure === 'concealed';
        this.configs = new Map(state.parts.map(part => [part.id, part]));
        this.fixed = this.group('housing');
        for (const part of state.parts) {
            const mount = this.group('part:' + part.id);
            mount.userData.part = part.id;
            this.parts.set(part.id, mount);
        }
        this.seat = new T.Group();
        this.seat.name = 'workbench-seat';
        if (this.shape === 'typecase') this.typecase();
        else if (this.shape === 'signalbox') this.signalBox();
        else if (this.shape === 'survey-case') this.surveyCase();
        else {
            this.workshopPose = workshopModels[this.shape].build({
                concealed: this.concealed, fixed: this.fixed, seat: this.seat, part: id => this.part(id), config: id => this.config(id),
                block: (...args) => this.block(...args), fixture: (...args) => this.fixture(...args),
                drum: (...args) => this.drum(...args), mark: (...args) => this.mark(...args),
                rivets: (...args) => this.rivets(...args), bar: (...args) => this.bar(...args),
                hinge: (...args) => this.hinge(...args), auxiliary: name => {
                    const group = this.group(name);
                    this.rods.set(name,group);
                    return group;
                },
                mesh: (geometry,material,owner,position) => this.m.mesh(geometry,this.m[material],owner,position),
                envelope: (name,owner,center,size) => this.solids.push({name,owner,center,size}),
            });
        }
        const [rear, plateY] = this.shape === 'typecase' ? [-1.769,.19] : this.shape === 'signalbox' ? [-1.492,.19] :
            this.shape === 'survey-case' ? [-1.485,.19] : [workshopModels[this.shape].rear,-.33];
        const marks = state.construction!.marks.join('  ·  ');
        if (marks) {
            this.fixture([1.44,.248,.028], [0,plateY,rear+.005], 'brass');
            this.mark(marks, [0,plateY,rear-.011], 1.36,.205,'back');
        }
        this.m.batch(this.fixed);
        for (const part of this.parts.values()) this.m.batch(part);
        for (const rod of this.rods.values()) this.m.batch(rod);
        this.update(new Map(state.parts.map(part => [part.id, part.value])));
    }

    private group(name: string) {
        const group = new T.Group();
        group.name = name;
        this.m.root.add(group);
        return group;
    }

    private part(id: string) { return this.parts.get(id)!; }
    private config(id: string) { return this.configs.get(id)!; }

    private block(name: string, size: XYZ, center: XYZ, material: Surfaces, owner = this.fixed, bevel = .012) {
        this.solids.push({ name, owner, center, size });
        return this.m.box(size, center, this.m[material], owner, bevel);
    }

    private fixture(size: XYZ, center: XYZ, material: Surfaces, owner = this.fixed) {
        this.m.box(size, center, this.m[material], owner, .012);
    }

    private hood(name: string, outline: PanelSlot, slots: PanelSlot[], y: number, depth: number) {
        for (const {x,z} of panelSections(outline,slots)) {
            this.block(name,[x[1]-x[0],depth,z[1]-z[0]],[(x[0]+x[1])/2,y,(z[0]+z[1])/2],'wood');
        }
    }

    private drum(radius: number, height: number, center: XYZ, material: Surfaces, owner: T.Group, axis: 'y' | 'z' | 'x' = 'y', segments = 48) {
        const mesh = this.m.cylinder(radius, height, center, this.m[material], owner, segments);
        if (axis === 'z') mesh.rotation.x = Math.PI / 2;
        if (axis === 'x') mesh.rotation.z = Math.PI / 2;
        return mesh;
    }

    private mark(text: string, center: XYZ, w: number, h: number, face: string, owner = this.fixed) {
        this.m.engraving(text, center, w, h, face, owner);
    }

    private rivets(points: XYZ[], face: 'y' | 'z', owner = this.fixed) {
        for (const point of points) this.drum(.027, .018, point, 'steel', owner, face, 10);
    }

    /** A real aperture made with two rail sections. Gaps are in local coordinates. */
    private bar(name: string, owner: T.Group, from: number, to: number, gaps: [number, number][], height: number, depth: number, y = 0, cross = 0, material: Surfaces = 'brass', along: 'x'|'z' = 'x') {
        let start = from;
        for (const [left, right] of [...gaps, [to, to] as [number, number]]) {
            if (left > start) {
                const length = left-start, center = (left+start)/2;
                if (along==='x') this.block(name,[length,height,depth],[center,y,cross],material,owner);
                else this.block(name,[depth,height,length],[cross,y,center],material,owner);
            }
            start = right;
        }
    }

    private hinge(moving: T.Group, fixed: T.Group, center: XYZ, movingOffset: XYZ) {
        this.drum(.032, .33, center, 'steel', fixed, 'x', 16);
        for (const side of [-1, 1]) this.drum(.060, .077, [center[0] + side * .115, center[1], center[2]], 'brass', fixed, 'x', 24);
        this.drum(.061, .138, movingOffset, 'brass', moving, 'x', 24);
    }

    private typecase() {
        this.block('plinth', [3.70,.18,3.26], [0,-.87,-.215], 'wood');
        for (const side of [-1, 1]) {
            this.block('side wall', [.25,1.24,3.12], [side*1.68,-.13,-.22], 'wood');
            this.fixture([.065,1.14,3.02], [side*1.82,-.13,-.217], 'lightWood');
            const railX = side*1.23;
            this.block('drawer bed', [.19,.10,2.99], [railX,-.72,-.22], 'dark');
            this.block('retaining lip', [.07,.055,2.88], [side*1.48,-.46,-.23], 'brass');
        }
        this.block('back wall', [3.16,1.22,.17], [0,-.14,-1.675], 'wood');
        this.block('front rim', [3.13,.12,.13], [0,.382,1.23], 'brass');
        for (const [lo,hi] of [[-1.57,-1.19],[-.34,1.57]]) this.block('solid deck', [hi-lo,.10,3.05], [(lo+hi)/2,.50,-.235], 'wood');
        for (const [lo,hi] of [[-1.76,-.342],[-.196,1.29]]) this.block('slotted deck', [.85,.10,hi-lo], [-.765,.50,(lo+hi)/2], 'wood');

        const tray = this.part('tray');
        const trayPart = this.config('tray');
        this.block('tray face', trayPart.size as XYZ, [0,0,0], 'wood', tray);
        this.block('drawer bottom', [2.73,.094,2.88], [0,-.468,-1.507], 'lightWood', tray);
        this.block('drawer back', [2.6,.23,.09], [0,-.31,-2.878], 'lightWood', tray);
        for (const side of [-1,1]) {
            this.block('drawer flank', [.083,.23,2.84], [side*1.32,-.31,-1.52], 'wood', tray);
            this.fixture([.055,.075,2.70], [side*1.36,-.26,-1.53], 'steel', tray);
        }
        // The stem occupies this actual pocket when the tray is home.
        for (const [lo,hi] of [[-1.55,-.336],[-.204,1.20]]) {
            this.block('tray keeper rail', [.126,.41,hi-lo], [-1.06,-.251,(hi+lo)/2-1.36], 'brass', tray);
        }
        this.block('drawer handle', [.77,.095,this.concealed ? .052 : .15], [0,-.12,this.concealed ? .076 : .125], this.concealed ? 'dark' : 'brass', tray);
        this.mark('CASSETTE  ·  I', [0,.15,.068], 1.01,.16,'front',tray);
        this.rivets([[-1.17,.15,.074],[1.17,.15,.074]],'z',tray);
        this.fixture([1.66,.06,1.09], [0,-.39,-.54], 'lining', tray);
        this.seat.position.set(0,-.349,-.53);
        tray.add(this.seat);

        for (const [id, gap, mark] of [['near-type',-.34,'I'],['far-type',.68,'II']] as const) {
            const part = this.config(id), mount = this.part(id);
            this.bar('notched type bar: '+id, mount, -.96,.96, [[gap-.115,gap+.115]], part.size[1],part.size[2],0,0,'brass');
            this.block('type bar thumb', [.25,.11,.125], [id === 'near-type' ? .60 : -.48,.134,0], 'dark', mount);
            this.mark(mark, [id === 'near-type' ? .60 : -.48,.192,0], .16,.085,'top',mount);
            for (const side of [-1, 1]) {
                this.bar('interrupted cross guide', this.fixed, -1.72,1.72,[[-.122,.122]],.086,.046,.606,part.position[2]+side*.104,'steel');
            }
            for (const x of [-1.72,1.72]) this.fixture([.09,.105,.267],[x,.607,part.position[2]],'dark');
        }
        for (const side of [-1,1]) this.block('probe runner', [.055,.075,2.69], [side*.114,.588,-.36], 'steel');
        const reader = this.part('reader');
        this.block('probe shoe', this.config('reader').size as XYZ, [0,0,0], 'steel', reader);
        this.block('probe crosshead', [.372,.067,.11], [.125,.12,0], 'steel', reader);
        this.block('probe locking tail', [.083,.079,1.272], [.287,.245,-.551], 'dark', reader);
        this.block('probe bridge support',[.071,.104,.086],[.287,.188,0],'steel',reader);
        this.block('probe grip', [.139,.106,.10], [.218,.203,0], 'brass', reader);
        this.mark('↓', [.218,.259,0], .105,.075,'top',reader);
        const latch = this.part('latch');
        this.block('cross bolt', this.config('latch').size as XYZ, [0,0,0], 'brass', latch);
        this.block('bolt stem', [.092,1.208,.097], [-.41,-.586,0], 'steel', latch);
        this.block('cross bolt grip', [.22,.095,.14], [-.322,.091,0], 'dark', latch);
        for (const z of [-.392,-.15]) this.block('cross bolt guides', [1.37,.356,.052], [-.767,.728,z], 'dark');
        const counter = this.part('counter');
        this.drum(.25,.075,[1.07,.597,-.95],'dark',this.fixed);
        this.drum(.065,.195,[1.07,.67,-.95],'steel',this.fixed);
        this.drum(.24,.125,[0,-.013,0],'brass',counter, 'y', 28);
        this.drum(.169,.029,[0,.061,0],'lightWood',counter);
        this.mark('I  ·  II', [0,.078,0], .25,.10,'top',counter);
        this.mark('REGISTAR', [1.11,.553,-.56], .66,.14,'top');
        if (this.concealed) {
            this.hood('fitted typecase cover',{x:[-1.849,1.849],z:[-1.789,1.407]},[
                {x:[.442,1.433],z:[.554,.697]},
                {x:[-1.313,-.322],z:[.126,.268]},
                {x:[.133,.303],z:[-.534,.926]},
                {x:[-1.111,-.211],z:[-.371,-.169]},
                {x:[.809,1.331],z:[-1.211,-.689]},
            ],1.163,.066);
            for (const x of [-1.79,1.79]) this.block('inlaid gallery cheek',[.104,.679,3.15],[x,.784,-.195],'wood');
            for (const z of [-1.736,1.35]) this.block('gallery border',[3.47,.624,.084],[0,.818,z],'wood');
            for (const [id,x] of [['near-type',.60],['far-type',-.48]] as const) {
                const group=this.part(id);
                this.block('through stem of type control',[.073,.287,.063],[x,.355,0],'steel',group);
                this.block('inset type grip',[.287,.051,.121],[x,.49,0],'wood',group);
                this.fixture([.212,.006,.013],[x,.518,0],'lightWood',group);
            }
            this.block('probe riser',[.07,.257,.062],[.218,.362,0],'steel',reader);
            this.block('probe veneer grip',[.146,.052,.144],[.218,.49,0],'wood',reader);
            this.block('bolt riser',[.086,.113,.081],[-.322,.170,0],'steel',latch);
            this.block('bolt veneer grip',[.243,.047,.162],[-.322,.241,0],'wood',latch);
            this.drum(.114,.398,[0,.227,0],'dark',counter);
            this.drum(.214,.068,[0,.436,0],'lightWood',counter);
            this.mark('I · II',[0,.472,0],.245,.087,'top',counter);
            for(const x of [-1.66,1.66]) this.fixture([.018,.007,2.87],[x,1.198,-.171],'lightWood');
        }
    }

    private signalBox() {
        this.block('steel plinth', [3.73,.17,2.99], [0,-.88,0], 'dark');
        this.block('chest bottom', [3.49,.14,2.86], [0,-.725,0], 'wood');
        for (const x of [-1.758,1.758]) {
            this.block('side wall', [.164,1.14,2.8], [x,-.046,0], 'wood');
            this.fixture([.04,.14,2.76], [x*1.055,.29,0], 'brass');
        }
        for (const z of [-1.4,1.4]) this.block('outer wall', [3.34,1.14,.165], [0,-.046,z], 'wood');
        this.block('mechanism deck', [3.34,.09,1.355], [0,.455,.723], 'dark');
        this.block('compartment divider', [3.34,.99,.08], [0,-.06,.061], 'wood');
        this.fixture([3.12,.059,1.18],[0,-.626,-.676],'lining');
        this.seat.position.set(0,-.551,-.65);
        this.fixed.add(this.seat);

        const lid = this.part('lid'), lidPart = this.config('lid');
        this.block('hinged lid', lidPart.size as XYZ, [0,0,0], 'wood', lid);
        this.fixture([2.95,.023,1.09],[0,.084,0],'dark',lid);
        for (const x of [-1.38,1.38]) this.fixture([.048,.024,1.24],[x,.097,0],'brass',lid);
        this.block('lid grip', [.52,.116,.125],[0,.134,.46],'brass',lid);
        this.mark('SIGNAL', [0,.098,-.07], .91,.18,'top',lid);
        for (const x of [-.94,.94]) {
            this.block('lid catch ear', [.141,.042,this.concealed ? .404 : .18], [x,-.067,this.concealed ? .885 : .755], 'brass', lid);
            this.fixture([.141,.052,.091], [x,-.085,.65], 'brass', lid);
        }
        for (const x of [-1.01,1.01]) this.hinge(lid,this.fixed,[x,.62,-1.425],[x,0,-.695]);

        const selector = this.part('selector');
        this.bar('selector throat',selector,-1.56,1.48,[[-1.27,-1.03],[-.331,-.169],[.19,.43]],.145,.15);
        this.block('selector handle',[.215,this.concealed ? .067 : .14,.17],[-.64,this.concealed ? .31 : .128,0],'wood',selector);
        if (this.concealed) this.block('selector stem',[.084,.236,.073],[-.64,.158,0],'steel',selector);
        this.mark('I — III', [-.64,this.concealed ? .346 : .202,0], .16,.12,'top',selector);
        for (const x of [-1.51,1.50]) {
            for (const z of [.331,.549]) this.block('selector carrier', [.19,.245,.046], [x,.6225,z], 'steel');
        }
        const stop = this.part('stop');
        this.block('selector stop nose', this.config('stop').size as XYZ,[0,0,0],'steel',stop);
        this.block('stop thumb', [.15,.095,.119], [0,this.concealed ? .301 : .078,.059], this.concealed ? 'wood' : 'brass',stop);
        if(this.concealed)this.block('stop stem',[.066,.249,.064],[0,.168,.059],'steel',stop);
        for (const side of [-1,1]) this.block('stop runner',[.057,.291,.43],[-.25+side*.101,.646,.735],'dark');
        this.mark('L  ·  I',[-1.28,.507,.16],.51,.12,'top');
        this.mark('III  ·  R',[1.29,.507,.16],.51,.12,'top');
        this.fixture([.17,.24,.035],[0,-.14,1.5],'brass');
        this.rivets([[-1.47,-.22,1.491],[1.47,-.22,1.491]],'z');

        for (const [i,id] of ['west-signal','east-signal'].entries()) {
            const dial = this.part(id), x = this.config(id).position[0];
            const rod = this.group('signal rod: '+id); this.rods.set(id,rod);
            this.block('pull rod', [.102,.07,.852], [x,.622,.414], 'steel', rod);
            this.block('selector tooth', [.112,.181,.103], [x,.737,.23], 'steel', rod);
            this.block('yoke root', [.64,.038,.22], [x,.650,.77], 'steel', rod);
            for (const z of [.683,.857]) this.block('slotted yoke cheeks', [.64,.086,.043], [x,.711,z], 'brass', rod);
            for (const side of [-1,1]) this.block('slotted yoke ends', [.046,.086,.132], [x+side*.298,.711,.77], 'brass', rod);
            for (const z of [.106,.564]) for (const side of [-1,1]) {
                this.block('fixed rod guide', [.048,.17,.096], [x+side*.105,.567,z], 'dark');
            }
            // The disk sits above its yoke. Only its eccentric pin enters the horizontal slot.
            this.drum(.285,.116,[0,0,0],'brass',dial,'y',32);
            this.drum(.212,this.concealed ? .150 : .024,[0,this.concealed ? .118 : .064,0],i === 0 ? 'dark' : 'wood',dial);
            if (this.concealed) this.block('signal rim index',[.035,.027,.075],[0,.199,.167],'lightWood',dial);
            else this.block('signal lever handle', [.112,.106,.123], [0,.101,.194], 'lightWood', dial);
            this.drum(.030,.185,[0,-.145,-.21],'steel',dial,'y',18);
            this.solids.push({name:'eccentric pin',owner:dial,center:[0,-.145,-.21],size:[.06,.185,.06]});
            this.mark(i === 0 ? 'L' : 'R',[0,this.concealed ? .196 : .079,-.086],.14,.118,'top',dial);
            for (const side of [-1,1]) {
                this.block('dial bearing column',[.09,.623,.136],[x+side*.385,.811,.98],'wood');
            }
            if (!this.concealed) {
                this.block('dial bearing bridge',[.84,.072,.103],[x,1.136,.98],'steel');
                this.drum(.054,.147,[x,1.04,.98],'dark',this.fixed);
            }
        }
        if (this.concealed) {
            this.hood('signal console lid',{x:[-1.827,1.827],z:[.362,1.477]},[
                {x:[-1.258,-.622],z:[.66,1.301]}, {x:[.622,1.258],z:[.66,1.301]},
                {x:[-.764,.126],z:[.361,.538]}, {x:[-.342,-.157],z:[.604,1.025]},
            ],1.025,.074);
            this.block('console front apron',[3.53,.465,.121],[0,.765,1.426],'wood');
            for(const x of [-1.77,1.77]) this.block('console side cheek',[.114,.52,.887],[x,.743,1.016],'wood');
            for(const z of [1.378,1.415]) this.fixture([3.44,.007,.014],[0,1.065,z],'lightWood');
        }
    }

    /** Copper segments drawn as small convex extrusions. Two omitted arcs are pin notches. */
    private collarSegments(collar: T.Group) {
        const step = Math.PI / 32;
        for (let i=0;i<64;i++) {
            const angle = (i+.5)*step;
            if (Math.min(Math.abs(angle-Math.PI/2),Math.abs(angle-3*Math.PI/2)) < .147) continue;
            const shape = new T.Shape();
            const points = [[.87,angle-step/2],[.974,angle-step/2],[.974,angle+step/2],[.87,angle+step/2]];
            points.forEach(([r,a],j) => j ? shape.lineTo(r*Math.cos(a),r*Math.sin(a)) : shape.moveTo(r*Math.cos(a),r*Math.sin(a)));
            shape.closePath();
            this.m.mesh(new T.ExtrudeGeometry(shape,{depth:.112,bevelEnabled:false}),this.m.brass,collar,[0,0,.054]);
            // Conservative wedge envelope, oriented to the radial face.
            const proxy = new T.Group(); proxy.rotation.z = angle; collar.add(proxy);
            this.solids.push({name:'collar sector',owner:proxy,center:[.5*(.974+.87*Math.cos(step/2)),0,.110],size:[.974-.87*Math.cos(step/2),2*.974*Math.sin(step/2),.112]});
        }
    }

    private boredPlate(owner: T.Group, radius: number, bore: number, depth: number, z: number, material: Surfaces) {
        const ring = new T.Shape();
        ring.absarc(0,0,radius,0,Math.PI*2,false);
        const hole = new T.Path();
        hole.absarc(0,0,bore,0,Math.PI*2,true);
        ring.holes.push(hole);
        this.m.mesh(new T.ExtrudeGeometry(ring,{depth,bevelEnabled:false,curveSegments:40}),this.m[material],owner,[0,0,z]);
    }

    private surveyCase() {
        this.block('plinth',[2.76,.14,2.94],[0,-1.355,-.089],'dark');
        this.block('sleeve floor',[2.46,.164,2.79],[0,-1.077,-.075],'wood');
        this.block('sleeve roof',[2.46,.153,2.79],[0,1.248,-.075],'wood');
        for (const side of [-1,1]) {
            this.block('sleeve side',[.175,2.10,2.77],[side*1.177,.095,-.08],'wood');
            for(const y of [-.79,.81]) this.fixture([.077,.115,2.68],[side*1.284,y,-.105],'brass');
            this.block('bayonet side keeper',[.26,2.12,.167],[side*.963,.11,1.31],'steel');
            for(const top of [-1,1]) this.block('notched bayonet keeper',[.691,.226,.167],[side*.49,.11+top*.947,1.31],'steel');
            this.block('cartridge shelf',[.18,.329,2.43],[side*.555,-.836,-.185],'brass');
            this.block('cartridge retention guide',[.052,.134,2.38],[side*.759,-.595,-.172],'steel');
            this.block('cartridge guide web',[.052,.368,2.38],[side*.759,-.829,-.172],'dark');
            for (const top of [-1,1]) this.fixture([.217,.201,.09],[side*1.08,.11+top*.90,1.419],'brass');
        }
        this.block('rear sleeve wall',[2.22,2.21,.132],[0,.109,-1.407],'wood');
        this.mark('0°   ·   90°', [0,1.329,.91], 1.08,.16,'top');
        this.mark('↑', [-.49,1.035,1.403], .34,.16,'front');
        this.mark('↓', [-.49,-.81,1.403], .34,.16,'front');
        const fork = this.part('fork');
        this.block('fork spine',[.116,2.52,.11],[0,0,0],this.concealed ? 'wood' : 'brass',fork);
        for (const side of [-1,1]) {
            this.block('fork end',[1.34,.093,.110],[-.632,side*1.255,0],this.concealed ? 'wood' : 'brass',fork);
            this.fixture([.14,.11,.13],[.025,side*1.24,.014],'steel',fork);
        }
        this.block('fork grip',[.18,.237,.165],[.056,0,.091],this.concealed ? 'lightWood' : 'dark',fork);
        // Shallow grooves at either end retain the fork without entering the pin travel.
        for (const y of [-.63,.85]) {
            this.block('fork guide bed',[.64,.126,.111],[1.325,y,1.482],'steel');
            this.block('fork guide bracket',[.19,.146,.294],[1.174,y,1.364],'wood');
            this.fixture([.093,.20,.052],[1.19,y,1.695],'brass');
        }
        for (const [i,id] of ['upper-pin','lower-pin'].entries()) {
            const direction=i===0?1:-1, mount=this.part(id), config=this.config(id);
            this.block('retained pin',config.size as XYZ,[0,0,0],'steel',mount);
            this.block('pin grip',[.147,.09,.124],[0,direction*.046,.096],this.concealed ? 'wood' : 'dark',mount);
            for (const side of [-1,1]) {
                this.block('pin guide', [.049,.17,.15], [side*.104,.11+direction*1.096,1.59],'wood');
                this.block('pin guide bracket', [.11,.09,.42], [side*.17,.11+direction*1.129,1.409],'wood');
            }
        }

        const collar = this.part('collar');
        this.boredPlate(collar,.744,.133,.113,-.0605,'wood');
        this.boredPlate(collar,.647,.133,.031,.0525,'dark');
        this.collarSegments(collar);
        for(const side of [-1,1]) {
            this.block('bayonet lug',[.174,.127,.126],[side*.958,0,-.347],'steel',collar);
            this.block('lug arm',[.325,.105,.112],[side*.787,0,-.347],'brass',collar);
            this.block('collar coupling',[.09,.12,.277],[side*.637,0,-.185],'brass',collar);
            // Spokes and bridge tie the rim to the center without closing the visible pin slots.
            this.fixture([.33,.085,.068],[side*.766,0,.105],'brass',collar);
            this.fixture([.194,.35,.060],[side*.84,0,.105],'brass',collar);
            this.mark(side===-1?'◀':'▶',[side*.485,0,.086],.181,.124,'front',collar);
        }
        this.mark('◈', [0,.435,.086], .245,.202,'front',collar);
        if (this.concealed) {
            this.boredPlate(collar,.841,.207,.047,.167,'wood');
            this.mark('◈',[0,.444,.215],.225,.185,'front',collar);
            for (const x of [-.483,.483]) this.fixture([.11,.032,.014],[x,0,.219],'lightWood',collar);
        }

        const carrier = this.part('carrier'), z = this.config('carrier').position[2];
        this.block('cartridge base',[1.39,.10,2.28],[0,-.725,-1.79],'steel',carrier);
        for (const side of [-1,1]) {
            this.block('cartridge retaining shoulder',[.061,.065,2.24],[side*.689,-.662,-1.79],'steel',carrier);
            this.block('inner well side',[.088,.307,.788],[side*.599,.237,.595-z],'wood',carrier);
            this.fixture([.091,.59,.101],[side*.604,-.21,.30-z],'brass',carrier);
        }
        for (const depth of [.21,.98]) this.block('inner well end',[1.104,.307,.073],[0,.237,depth-z],'wood',carrier);
        this.block('inner well floor',[1.189,.073,.82],[0,.101,.595-z],'steel',carrier);
        this.fixture([1.09,.051,.70], [0,.151,.595-z],'lining',carrier);
        this.block('cartridge coupling bracket',[.255,.728,.112],[0,-.333,1.004-z],'steel',carrier);
        this.drum(.119,.737,[0,0,-.321],'steel',carrier,'z',28);
        this.block('pull handle',this.config('carrier').size as XYZ,[0,0,.056],'brass',carrier);
        if (this.concealed) {
            this.fixture([.219,.031,.019],[0,-.018,.169],'dark',carrier);
            // Two long shoulders stay beneath the fully withdrawn pins for the entire drawer travel.
            this.block('upper cartridge shoulder',[.082,.010,1.482],[0,1.053,-.989],'steel',carrier);
            this.block('lower cartridge shoulder',[.082,.024,1.482],[0,-1.075,-.989],'steel',carrier);
            const key=new T.Group();
            key.name='return key';
            carrier.add(key);
            this.block('collar return key',[.060,.014,.113],[.105,0,-.517],'brass',key,.004);
            this.surveyKey=key;
            for (const side of [-1,1]) this.fixture([.049,1.92,.054],[side*.143,0,-.280],'wood',carrier);
        } else this.mark('PULL', [0,0,.164], .248,.099,'front',carrier);
        this.seat.position.set(0,.215,.63-z);
        carrier.add(this.seat);
        const cover = this.part('cover');
        const [width, depth, length] = this.config('cover').size;
        if (this.concealed) {
            // The slot lets the lid swing past the upper pin's continuous retaining shoulder.
            const relief: PanelSlot = {x:[-.064,.064],z:[.066,length/2]};
            for (const {x,z} of panelSections({x:[-width/2,width/2],z:[-length/2,length/2]},[relief])) {
                this.block('inner cover',[x[1]-x[0],depth,z[1]-z[0]],[(x[0]+x[1])/2,0,(z[0]+z[1])/2],'wood',cover);
            }
            for (const x of [-.273,.273]) this.fixture([.369,.021,.57],[x,.06,0],'brass',cover);
        } else {
            this.block('inner cover',[width,depth,length],[0,0,0],'wood',cover);
            this.fixture([.93,.021,.57],[0,.06,0],'brass',cover);
        }
        this.block('inner cover grip',[.233,.091,.15],[.355,.091,.25],'dark',cover);
        for(const x of [-.40,.40]) this.hinge(cover,carrier,[x,.45,.20-z],[x,0,-.4]);
    }

    update(values: ReadonlyMap<string, number>) {
        for (const [id, group] of this.parts) {
            const part = this.config(id);
            const motion = part.visual!.motion!;
            const value = (values.get(id) ?? part.value) / part.max;
            group.position.fromArray(part.position);
            group.quaternion.identity();
            if (motion.mode === 'translate') group.position.addScaledVector(axes[motion.axis],value*motion.travel);
            else {
                group.quaternion.setFromAxisAngle(axes[motion.axis],value*motion.travel);
                if (motion.pivot) {
                    const pivot = new T.Vector3().fromArray(motion.pivot);
                    group.position.add(pivot.clone().sub(pivot.applyQuaternion(group.quaternion)));
                }
            }
        }
        if (this.shape === 'signalbox') {
            for (const [id,rod] of this.rods) {
                const dial = this.config(id);
                const angle = Math.PI*(values.get(id) ?? dial.value)/dial.max;
                rod.position.z = .21*(1-Math.cos(angle));
            }
        } else if (this.shape === 'survey-case') {
            const offset = this.part('carrier').position.z - this.config('carrier').position[2];
            this.part('collar').position.z += offset;
            this.part('cover').position.z += offset;
            // The shell holds the retaining spring up when fully home. The key lowers next to the lug on extraction.
            if(this.surveyKey)this.surveyKey.position.y=1.053-.128*T.MathUtils.clamp(offset/.34,0,1);
        }
        this.workshopPose?.(values);
    }
}
