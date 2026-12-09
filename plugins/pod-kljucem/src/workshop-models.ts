import * as T from 'three';
import type { Part } from './renderer';
import type { Surfaces, XYZ } from './workbench';

export type WorkshopShape = 'rail-block' | 'covered-rail-block' | 'gauge-clamp' | 'film-magazine';
type Face = 'top' | 'front' | 'right' | 'left';
type Interval = [number,number];
export type PanelSlot = {x: Interval; z: Interval};
type Pose = ReadonlyMap<string,number>;

type Workshop = {
    concealed: boolean;
    fixed: T.Group;
    seat: T.Group;
    part(id: string): T.Group;
    config(id: string): Part;
    block(name: string, size: XYZ, center: XYZ, material: Surfaces, owner?: T.Group, bevel?: number): T.Mesh;
    fixture(size: XYZ, center: XYZ, material: Surfaces, owner?: T.Group): void;
    drum(radius: number, height: number, center: XYZ, material: Surfaces, owner: T.Group, axis?: 'x'|'y'|'z', segments?: number): T.Mesh;
    mark(text: string, center: XYZ, width: number, height: number, face: Face, owner?: T.Group): void;
    rivets(points: XYZ[], face: 'y'|'z', owner?: T.Group): void;
    bar(name: string, owner: T.Group, from: number, to: number, gaps: Interval[], height: number, depth: number, y: number, cross: number, material: Surfaces, along?: 'x'|'z'): void;
    hinge(moving: T.Group, fixed: T.Group, center: XYZ, offset: XYZ): void;
    auxiliary(name: string): T.Group;
    mesh(geometry: T.BufferGeometry, material: Surfaces, owner: T.Group, position?: XYZ): T.Mesh;
    envelope(name: string, owner: T.Group, center: XYZ, size: XYZ): void;
};

/** Cut straight-sided apertures out of a real plate, including intersecting slots. */
export function panelSections(bounds: PanelSlot, slots: PanelSlot[]): PanelSlot[] {
    const within=(edge: number, span: Interval)=>edge>span[0]&&edge<span[1];
    const edges=[...new Set([...bounds.x,...slots.flatMap(slot=>slot.x).filter(edge=>within(edge,bounds.x))])].sort((a,b)=>a-b);
    const pieces: PanelSlot[]=[];
    for (let i=1;i<edges.length;i++) {
        const x: Interval=[edges[i-1],edges[i]], center=(x[0]+x[1])/2;
        const cuts=slots.filter(slot=>within(center,slot.x)).map(slot=>slot.z).sort((a,b)=>a[0]-b[0]);
        let cursor=bounds.z[0];
        for (const [from,to] of cuts) {
            const stop=Math.min(from,bounds.z[1]);
            if(stop>cursor)pieces.push({x,z:[cursor,stop]});
            cursor=Math.max(cursor,to);
        }
        if(cursor<bounds.z[1])pieces.push({x,z:[cursor,bounds.z[1]]});
    }
    return pieces;
}

function housingPlate(m: Workshop, name: string, outline: PanelSlot, slots: PanelSlot[], y: number, depth: number) {
    for (const {x,z} of panelSections(outline,slots)) {
        m.block(name,[x[1]-x[0],depth,z[1]-z[0]],[(x[0]+x[1])/2,y,(z[0]+z[1])/2],'wood',m.fixed,.014);
    }
}

/** Mill a rectangular passage in a plate using the four remaining sections. */
function slottedDeck(m: Workshop, x: Interval, z: Interval, apertureX: Interval, apertureZ: Interval, y: number, height: number, finish: Surfaces) {
    const plate = ([left,right]: Interval, [back,front]: Interval) => {
        if (right>left && front>back) m.block('deck around bolt slot',[right-left,height,front-back],[(left+right)/2,y,(back+front)/2],finish);
    };
    plate([x[0],apertureX[0]],z);
    plate([apertureX[1],x[1]],z);
    plate(apertureX,[z[0],apertureZ[0]]);
    plate(apertureX,[apertureZ[1],z[1]]);
}

function railwayCover(m: Workshop) {
    const top = 1.204;
    const underside = 1.133;
    const panel = (name: string, [left, right]: Interval, [rear, front]: Interval) => {
        if (right > left && front > rear) m.block(name, [right-left,top-underside,front-rear],
            [(left+right)/2,(top+underside)/2,(rear+front)/2],'wood',m.fixed,.016);
    };

    // This shallow case sits over the entire drive. The shutter can enter the pocket under the rear panel.
    m.block('upper walnut back',[4.252,.839,.091],[0,.741,-1.294],'wood',m.fixed,.021);
    // The front has a mortise for a flush wood tab. The bolt pulls out through this wall.
    for (const [left,right] of [[-2.126,1.073],[1.406,2.126]]) {
        m.block('upper walnut front',[right-left,.839,.091],[(left+right)/2,.741,1.294],'wood',m.fixed,.021);
    }
    m.block('front mortise lower edge',[.333,.402,.091],[1.2395,.5225,1.294],'wood');
    m.block('front mortise upper edge',[.333,.214,.091],[1.2395,1.0535,1.294],'wood');
    for (const z of [-1.337,1.337]) {
        m.fixture([4.20,.035,.024],[0,.346,z],'dark');
        for (const x of [-1.937,1.937]) m.fixture([.112,.156,.023],[x,.54,z],'lightWood');
    }
    m.block('upper closed end',[.148,.801,2.52],[-2.048,.751,0],'wood',m.fixed,.021);
    // A blind pocket in the end grain receives the tip of the slotted strip at full travel.
    m.block('pocket end back',[.046,.801,2.52],[2.099,.751,0],'wood',m.fixed,.01);
    for (const [rear,end] of [[-1.26,.687],[.843,1.26]]) {
        m.block('pocket end cheek',[.102,.801,end-rear],[2.025,.751,(rear+end)/2],'wood');
    }
    for (const [bottom,edge] of [[.3505,.455],[.555,1.1515]]) {
        m.block('pocket end shoulder',[.102,edge-bottom,.156],[2.025,(bottom+edge)/2,.765],'wood');
    }
    panel('rear pocket lid',[-2.182,2.182],[-1.355,-.151]);
    panel('left shoulder',[-2.182,-1.083],[-.151,.661]);
    panel('right shoulder',[1.083,2.182],[-.151,.661]);

    const front: Interval = [.661,1.355];
    const slots: {x: Interval; z: Interval}[] = [
        {x:[-.553,-.352],z:[front[0],.955]},
        {x:[.201,.831],z:[.808,.923]},
    ];
    let edge = -2.182;
    for (const {x,z} of slots) {
        panel('front surround',[edge,x[0]],front);
        panel('front slot back',x,[front[0],z[0]]);
        panel('front slot end',x,[z[1],front[1]]);
        edge = x[1];
    }
    panel('front surround',[edge,2.182],front);

    // The same double border is inlaid across the fixed lid, away from the slider paths.
    for (const z of [-1.239,-1.185,1.277,1.235]) {
        m.fixture([4.105,.006,.013],[0,top+.002,z],'lightWood');
    }
    for (const x of [-2.062,-2.015,2.015,2.062]) {
        m.fixture([.013,.006,2.484],[x,top+.002,.013],'lightWood');
    }
    for (const x of [-1.608,1.608]) for (const z of [-.745,.251]) {
        m.mesh(new T.PlaneGeometry(.166,.166),'lightWood',m.fixed,[x,top+.007,z])
            .rotateX(-Math.PI/2).rotateZ(Math.PI/4);
    }

    const bridge = m.part('bridge');
    m.block('captured walnut shutter',[2.147,.066,.801],[0,.404,-.4535],'wood',bridge,.018);
    m.block('shutter bracket',[.134,.28,.075],[0,.234,-.400],'steel',bridge);
    m.block('tab crosspiece',[.565,.046,.075],[-.229,.277,.165],'steel',bridge);
    m.block('tab stem',[.072,.141,.062],[-.453,.351,.165],'steel',bridge);
    m.block('recessed bridge tab',[.166,.063,.141],[-.453,.435,.165],'wood',bridge,.014);
    for (const z of [-.747,-.668,-.584]) {
        m.fixture([1.90,.006,.014],[0,.438,z],'lightWood',bridge);
    }
    m.block('shutter left runner',[.077,.047,1.28],[-1.045,1.033,-.035],'dark');
    m.block('shutter right runner',[.077,.047,1.28],[1.045,1.033,-.035],'dark');

    const pin = m.part('bridge-pin');
    m.block('pin shallow link',[.055,.027,.655],[0,.068,.312],'steel',pin);
    m.block('plaque stem',[.071,.205,.079],[0,.176,.635],'steel',pin);
    m.block('sliding inlay',[1.253,.047,.235],[-.185,.291,.635],'wood',pin,.018);
    for (const z of [.57,.70]) m.fixture([1.114,.007,.018],[-.185,.316,z],'lightWood',pin);
    m.mesh(new T.PlaneGeometry(.088,.088),'lightWood',pin,[.342,.318,.635])
        .rotateX(-Math.PI/2).rotateZ(Math.PI/4);

    const latch = m.part('interlock');
    m.block('concealed latch link',[.645,.055,.079],[.297,.269,.022],'steel',latch);
    m.block('captured side tongue',[.27,.139,.837],[.601,.305,.426],'wood',latch,.018);
    m.block('flush front insert',[.310,.193,.065],[.601,.322,.833],'wood',latch,.013);
    m.fixture([.177,.014,.006],[.601,.284,.868],'lightWood',latch);
    for (const x of [1.064,1.417]) {
        m.block('side tongue guide',[.061,.057,.582],[x,.851,.953],'dark');
    }
}

function railBlock(m: Workshop, covered = false) {
    m.block('cast base',[4.45,.19,2.69],[0,-.86,0],'dark');
    for (const z of [-1.237,1.237]) m.block('side of the block',[4.23,1.02,.127],[0,-.265,z],'wood');
    m.block('closed end',[.151,.92,2.32],[-2.046,-.313,0],'wood');
    m.block('end drawer lintel',[.148,.292,2.30],[2.045,.068,0],'wood');
    if (covered) {
        for (const z of [-1.092,1.092]) m.block('drawer surround stile',[.151,.94,.20],[2.048,-.276,z],'wood');
        m.block('drawer surround sill',[.151,.046,2.25],[2.048,-.741,0],'wood');
    }
    slottedDeck(m,[-2.12,2.12],[-1.17,1.17],[.546,.734],[.378,1.169],.268,.106,'wood');
    for (const x of [-1.48,1.52]) {
        m.fixture([.26,.10,2.27],[x,-.73,0],'steel');
        if (!covered) m.rivets([[x,-.52,1.305],[x,.039,1.305]],'z');
    }
    if (!covered) m.mark('KOLOSEK  ·  06',[-1.42,.327,.725],1.08,.18,'top');

    const drawer = m.part('drawer'), drawerBase = m.config('drawer').position;
    if (covered) {
        m.block('drawer pull socket back',[.108,.59,1.78],[-.016,0,0],'wood',drawer,.02);
        for (const z of [-.603,.603]) m.block('drawer front side',[.032,.59,.574],[.054,0,z],'wood',drawer,.01);
        m.block('drawer front upper rail',[.032,.177,.632],[.054,.2065,0],'wood',drawer,.01);
        m.block('drawer front lower rail',[.032,.253,.632],[.054,-.1685,0],'wood',drawer,.01);
        m.fixture([.006,.141,.608],[.043,.038,0],'dark',drawer);
    } else {
        m.block('end drawer face',m.config('drawer').size as XYZ,[0,0,0],'wood',drawer);
        m.block('recessed end handle',[.137,.118,.69],[.137,.018,0],'brass',drawer);
        m.mark('——  IZLAZ',[.079,.165,0],.75,.118,'right',drawer);
    }
    m.block('end drawer floor',[3.15,.092,1.79],[-1.56,-.258,0],'dark',drawer);
    m.block('end drawer back',[.095,.244,1.67],[-3.08,-.12,0],'lightWood',drawer);
    for (const z of [-.858,.858]) {
        m.block('end drawer flange',[3.14,.222,.074],[-1.56,-.136,z],'wood',drawer);
        m.fixture([2.98,.06,.055],[-1.56,-.215,z*1.062],'steel',drawer);
        m.block('fixed lateral drawer guide',[4.02,.105,.061],[-.045,-.652,z*1.135],'brass');
    }
    m.bar('drawer strike rail',drawer,-1.05-drawerBase[0],1.34-drawerBase[0],[[.553-drawerBase[0],.727-drawerBase[0]]],.172,.148,0,.51,'brass');
    m.fixture([2.36,.135,.09],[-2.00,-.146,.51],'steel',drawer);
    m.fixture([.73,.041,1.27],[-.40,-.185,-.08],'lining',drawer);
    m.seat.position.set(-.39,-.155,-.08);
    m.seat.rotation.y = Math.PI/2;
    m.seat.scale.setScalar(.82);
    drawer.add(m.seat);

    // Both fixed rail pairs stop at the sides of the transverse bridge.
    for (const x of [-.72,.72]) for (const z of [.005,.315]) {
        m.block('fixed track guide',[1.064,.088,.068],[x,.636,z],'steel');
        m.fixture([1.064,.038,.103],[x,.591,z],'dark');
    }
    for (const x of [-.94,.94]) m.block('track end stop',[.079,.137,.36],[x,.651,.16],'brass');
    m.mark('I',[-.69,.331,-.23],.19,.17,'top');
    m.mark('II',[.68,.331,-.23],.19,.17,'top');

    const bridge = m.part('bridge');
    m.bar('bridge guide throat',bridge,-.538,.538,[[-.125,.125]],.162,.278,0,0,'steel','z');
    m.bar('bridge rail bed',bridge,-.545,.545,[[-.119,.119]],.052,.329,-.122,0,'brass','z');
    if (!covered) {
        m.block('bridge operating handle',[.213,.114,.145],[0,.123,.414],'dark',bridge);
        m.mark('⇆',[0,.184,.414],.172,.108,'top',bridge);
    }
    for (const x of [-.184,.184]) m.fixture([.048,.085,1.074],[x,.522,.735],'steel');
    m.block('bridge pin catch',[.078,.091,.781],[.251,.260,.055],'dark',bridge);
    m.block('bridge catch mounting lug',[.174,.171,.102],[.165,.195,.336],'brass',bridge);
    const pin = m.part('bridge-pin');
    m.block('bridge stop pin',m.config('bridge-pin').size as XYZ,[0,0,0],'steel',pin);
    if (!covered) m.block('bridge pin thumb',[.217,.101,.139],[.078,.091,.018],'brass',pin);
    for (const z of [.157,.303]) m.fixture([.646,.08,.043],[.524,.914,z],'steel');

    const token = m.part('token');
    m.block('captured token shoe',m.config('token').size as XYZ,[0,0,0],'steel',token);
    m.drum(.077,.089,[0,.088,0],'steel',token,'y',24);
    m.drum(.144,.093,[0,.149,0],'brass',token,'y',32);
    m.drum(.110,.039,[0,.193,0],'steel',token,'y',32);
    m.mark('✦',[0,.216,0],.148,.118,'top',token);
    m.block('token underside mount',[.034,.170,.099],[-.105,-.152,0],'steel',token);
    m.block('token strip carrier',[.045,.047,.667],[-.143,-.198,.305],'steel',token);
    m.fixture([.114,.053,.093],[-.118,-.198,0],'steel',token);
    m.bar('token carried slotted strip',token,-.26,1.42,[[-.113,.113]],.067,.127,-.175,.605,'brass');
    m.mark('▮',[.56,-.139,.605],.206,.09,'top',token);
    for (const x of [-.79,.96,1.70]) m.fixture([.37,.103,.075],[x,.399,.807],'dark');

    const interlock = m.part('interlock');
    m.block('slotted strip interlock tongue',[.138,.11,.356],[0,0,-.122],'steel',interlock);
    m.block('drawer retaining stud',[.09,.91,.091],[0,-.417,.025],'steel',interlock);
    if (!covered) m.block('interlock handle',[.201,.105,.132],[0,.091,0],'dark',interlock);
    for (const x of [.48,.81]) m.fixture([.056,.134,.66],[x,.452,.815],'brass');
    if (covered) railwayCover(m);
    else m.mark('ZASUN',[1.32,.327,1.027],.56,.12,'top');
    return undefined;
}

const jawHome = .42;
const screwLead = .50;
function gaugeClamp(m: Workshop) {
    m.block('instrument plinth',[2.95,.19,3.50],[0,-.86,-.33],'dark');
    for (const x of [-1.404,1.404]) {
        m.block('machined pedestal cheek',[.196,.91,3.41],[x,-.412,-.377],'wood');
        m.fixture([.037,.224,2.55],[x*1.079,-.24,-.25],'brass');
        m.block('portal frame upright',[.191,1.17,.39],[x*.898,.675,-.10],'wood');
        m.block('portal shoe',[.278,.173,.59],[x*.898,.148,-.10],'brass');
        m.rivets([[x*.898,.15,.156],[x*.898,1.12,.109]],'z');
    }
    m.block('gauge housing back',[2.64,.916,.127],[0,-.38,-2.001],'wood');
    slottedDeck(m,[-1.307,1.307],[-1.934,1.219],[-.005,.749],[-.385,-.216],.053,.14,'wood');
    for (const x of [-.63,.63]) m.block('spindle frame beam',[1.241,.139,.348],[x,1.169,-.10],'wood');
    m.drum(.151,.168,[0,1.169,-.10],'brass',m.fixed,'y',32);
    m.mark('M  ·  04',[.62,1.242,-.088],.84,.15,'top');

    const wheel = m.part('wheel');
    m.drum(.358,.096,[0,.047,0],'brass',wheel,'y',52);
    m.drum(.198,.055,[0,.121,0],'dark',wheel,'y',40);
    for (let i=0;i<24;i++) {
        const a = Math.PI*2*i/24;
        m.drum(.029,.075,[.349*Math.cos(a),.047,.349*Math.sin(a)],'steel',wheel,'y',8);
    }
    m.mark('⟲  ¼',[0,.151,0],.283,.172,'top',wheel);
    m.drum(.063,.876,[0,-.451,0],'steel',wheel,'y',24);
    const thread: T.Vector3[] = [];
    for (let i=0;i<=72;i++) {
        const y = -.851+i*.0109;
        const a = -2*Math.PI*y/screwLead;
        thread.push(new T.Vector3(.073*Math.cos(a),y,.073*Math.sin(a)));
    }
    m.mesh(new T.TubeGeometry(new T.CatmullRomCurve3(thread),72,.019,6,false),'brass',wheel);

    const jaw = m.auxiliary('Threaded jaw');
    jaw.position.z = -.10;
    m.drum(.144,.141,[0,0,0],'steel',jaw,'y',32);
    m.block('jaw crosshead',[.45,.081,.159],[.172,-.043,.086],'wood',jaw);
    m.block('clamp tooth',[.133,.249,.176],[.36,-.158,.10],'brass',jaw);
    m.fixture([.132,.013,.175],[.36,-.286,.10],'steel',jaw);
    for (const x of [-.233,.224]) {
        m.drum(.035,.94,[x,.66,-.142],'steel',m.fixed,'y',16);
        m.fixture([.12,.083,.154],[x,.18,-.14],'dark');
        m.fixture([.11,.092,.14],[x,1.102,-.14],'brass');
    }
    const rule = m.part('rule');
    m.bar('scale bar with two apertures',rule,-1.22,.76,[[-1.09,-.87],[-.125,.125]],.4,.24,0,0,'brass','z');
    m.block('scale bar grip',[.162,.10,.20],[0,.227,.59],'dark',rule);
    m.mark('0 | 1 | 2',[0,.202,.416],.18,.40,'top',rule);
    for (const x of [.167,.551]) for (const [lo,hi] of [[-1.17,-.408],[-.193,1.079]]) {
        m.block('scale bar guide',[.074,.141,hi-lo],[x,.173,(lo+hi)/2],'steel');
    }
    const catchBolt = m.part('catch');
    m.block('scale release spine',[.393,.103,.122],[-.12,0,0],'steel',catchBolt);
    m.block('release stud into tray',[.09,.824,.088],[0,-.355,0],'steel',catchBolt);
    m.block('release stud tab',[.159,.091,.157],[.04,.083,0],'dark',catchBolt);
    if (!m.concealed) m.mark('OSIG.',[.868,.127,-.301],.377,.14,'top');

    const carriage = m.part('carriage'), z = m.config('carriage').position[2];
    m.block('calibration drawer face',m.config('carriage').size as XYZ,[0,.032,0],'wood',carriage);
    m.block('gauge tray deck',[2.15,.088,3.16],[0,-.261,-1.594],'dark',carriage);
    m.block('gauge tray back',[1.96,.136,.102],[0,-.182,-3.12],'steel',carriage);
    for (const x of [-.989,.989]) {
        m.block('gauge tray retention rail',[.12,.152,3.078],[x,-.193,-1.592],'wood',carriage);
        m.block('fixed gauge tray support',[.123,.084,2.97],[x,-.776,-.322],'brass');
    }
    m.bar('gauge tray lock pocket',carriage,-1.907-z,.091-z,[[-.395-z,-.202-z]],.223,.159,-.09,.075,'brass','z');
    if (m.concealed) m.block('carriage inset pull',[.663,.105,.054],[0,-.022,.091],'dark',carriage);
    else m.block('carriage grip',[.663,.135,.139],[0,-.022,.134],'brass',carriage);
    m.mark('MERILO',[0,.214,.075],.877,.145,'front',carriage);
    m.fixture([1.43,.052,.79],[0,-.184,.48-z],'lining',carriage);
    m.seat.position.set(0,-.141,.48-z);
    m.seat.scale.setScalar(.86);
    carriage.add(m.seat);

    const cover = m.part('cover');
    m.block('gauge cover',m.config('cover').size as XYZ,[0,0,0],'wood',cover);
    m.fixture([1.24,.018,.655],[0,.046,0],'brass',cover);
    m.block('gauge cover tab',[.25,.069,.132],[.27,.073,.24],'steel',cover);
    m.mark('KOMPAS',[0,.057,-.04],.744,.13,'top',cover);
    for (const x of [-.52,.52]) m.hinge(cover,carriage,[x,-.182+.42,.04-z],[x,0,-.42]);
    if (m.concealed) {
        // The spindle is inside a capped portal. The front slit shows the jaw next to the rule.
        m.block('spindle back shell',[1.08,.415,.109],[.012,.923,-.288],'wood',m.fixed,.027);
        for (const x of [-.488,.55]) m.block('spindle cheek',[.097,.434,.461],[x,.920,-.047],'wood',m.fixed,.026);
        for (const x of [-.308,.397]) m.block('spindle front wing',[.27,.497,.079],[x,.881,.159],'wood',m.fixed,.018);
        m.block('spindle window head',[.453,.182,.079],[.046,1.043,.159],'wood',m.fixed,.018);
        m.fixture([.398,.008,.018],[.046,1.126,.207],'lightWood');
        housingPlate(m,'gauge base inset',{x:[-.51,.89],z:[-.442,-.193]},[{x:[.004,.824],z:[-.379,-.221]}],.619,.057);
        m.block('catch riser',[.064,.235,.067],[.04,.180,0],'steel',catchBolt);
        m.block('catch inset tab',[.147,.049,.126],[.04,.329,0],'wood',catchBolt);
        m.fixture([.092,.007,.013],[.04,.357,0],'lightWood',catchBolt);
    }
    return (values: Pose) => {
        jaw.position.y = jawHome+screwLead*(values.get('wheel')??0)/m.config('wheel').max;
        cover.position.z += carriage.position.z-z;
    };
}

const dwell = Math.PI/4;
const camFloor = .069, camBase = .112, camTravel = .36;
function filmCamHeight(localAngle: number) {
    if (localAngle < -Math.PI/2) return camBase+camTravel*(localAngle+Math.PI)/(Math.PI/2);
    return camBase+camTravel*T.MathUtils.clamp((Math.PI/2-dwell-localAngle)/(Math.PI-dwell),0,1);
}

/** Curved strips use the same profile for the visible steel and its follower. */
function curvedStrip(lo: number, hi: number, inner: number, outer: number, bottom: number, top: (angle: number) => number, steps: number) {
    const positions: number[] = [];
    const quad = (a: XYZ,b: XYZ,c: XYZ,d: XYZ) => positions.push(...a,...b,...c,...a,...c,...d);
    const p = (r: number,a: number,y: number): XYZ => [r*Math.cos(a),y,r*Math.sin(a)];
    for (let i=0;i<steps;i++) {
        const a = lo+(hi-lo)*i/steps, b = lo+(hi-lo)*(i+1)/steps;
        const ia = p(inner,a,top(a)), ib = p(inner,b,top(b)), oa = p(outer,a,top(a)), ob = p(outer,b,top(b));
        const la = p(inner,a,bottom), lb = p(inner,b,bottom), ra = p(outer,a,bottom), rb = p(outer,b,bottom);
        quad(ia,ib,ob,oa);
        quad(la,ra,rb,lb);
        quad(ra,oa,ob,rb);
        quad(la,lb,ib,ia);
        if (i===0) quad(la,ia,oa,ra);
        if (i===steps-1) quad(lb,rb,ob,ib);
    }
    const geometry = new T.BufferGeometry();
    geometry.setAttribute('position',new T.Float32BufferAttribute(positions,3));
    // The reference materials expect UVs, including when parts are batched by material.
    const uvs = [];
    for (let i=0;i<positions.length;i+=3) uvs.push(positions[i]+.5,positions[i+2]+.5);
    geometry.setAttribute('uv',new T.Float32BufferAttribute(uvs,2));
    geometry.computeVertexNormals();
    return geometry;
}

function filmMagazine(m: Workshop) {
    m.block('magazine plinth',[3.36,.19,2.97],[0,-.86,-.105],'dark',m.fixed,.055);
    for (const x of [-1.514,1.514]) {
        m.block('magazine folded cheek',[.16,.90,2.72],[x,-.323,-.155],'wood',m.fixed,.064);
        m.fixture([.056,.182,2.28],[x*1.057,-.258,-.081],'steel');
        m.block('magazine tray guide',[.151,.093,2.42],[x*.637,-.777,-.15],'lightWood');
    }
    m.block('magazine rear plate',[2.91,.86,.137],[0,-.329,-1.455],'wood',m.fixed,.051);
    slottedDeck(m,[-1.45,1.45],[-1.384,1.177],[-1.191,-.415],[.997,1.155],.131,.118,'wood');
    m.fixture([1.29,.032,.829],[.69,.207,-.49],'dark');
    m.mark('16 MM',[.68,.225,-.49],1.045,.36,'top');
    if (!m.concealed) m.mark('SPREMNO',[.71,.192,.711],.867,.21,'top');
    m.rivets([[-1.32,.192,-1.07],[1.32,.192,-1.07],[-1.32,.192,.91],[1.32,.192,.91]],'y');

    const winder = m.part('winder'), axis = m.config('winder').position;
    m.drum(.164,.336,[axis[0],.329,axis[2]],'dark',m.fixed,'y',36);
    m.drum(.46,.115,[0,0,0],'steel',winder,'y',48);
    m.envelope('winder hub clearance',winder,[0,0,0],[.876,.115,.876]);
    const notch = .20944;
    for (const [lo,hi] of [[notch,Math.PI],[-Math.PI,-notch]]) {
        const count = 28, step = (hi-lo)/count;
        m.mesh(curvedStrip(lo,hi,.434,.563,-.048,()=>.058,count),'brass',winder);
        for (let i=0;i<count;i++) {
            const a = lo+(i+.5)*step;
            const proxy = new T.Group();
            proxy.rotation.y = -a;
            winder.add(proxy);
            m.envelope('notched transport rim',proxy,[.497,.005,0],[.134,.106,2*.563*Math.sin(step/2)]);
        }
    }
    m.mesh(curvedStrip(-Math.PI,Math.PI,.306,.448,camFloor,filmCamHeight,96),'brass',winder);
    m.drum(.239,.104,[0,.087,0],'dark',winder,'y',36);
    for (const x of [-.133,.133]) m.drum(.033,.028,[x,.15,0],'steel',winder,'y',16);
    m.mark('⟲',[0,.143,0],.205,.152,'top',winder);

    const safety = m.part('safety');
    m.block('transport pin',m.config('safety').size as XYZ,[0,0,0],'steel',safety);
    m.block('transport pin grip',[.142,.101,.181],[.050,.094,0],'dark',safety);
    for (const z of [.136,.284]) m.fixture([.589,.149,.042],[.105,.497,z],'steel');
    if (!m.concealed) m.mark('KLIN',[.304,.191,-.028],.46,.15,'top');

    const roller = m.auxiliary('Cam follower');
    roller.position.set(axis[0],0,axis[2]+.373);
    m.drum(.047,.133,[0,.048,0],'steel',roller,'x',20);
    m.fixture([.111,.104,.059],[0,.120,0],'steel',roller);
    m.fixture([.101,.075,.558],[0,.090,.253],'steel',roller);
    m.block('cam follower stop',[.151,.168,.117],[0,.020,.507],'brass',roller);
    for (const x of [axis[0]-.131,axis[0]+.131]) {
        m.block('follower guide',[.052,.638,.097],[x,.635,.885],'dark');
        m.fixture([.108,.139,.159],[x,.244,.885],'steel');
    }
    const pressure = m.part('pressure');
    m.block('cassette release bar',m.config('pressure').size as XYZ,[.209,0,0],'steel',pressure);
    m.block('cassette bolt stem',[.094,1.227,.091],[0,-.591,-.038],'steel',pressure);
    m.block('cassette release handle',[.175,.106,.141],[.455,.146,0],'dark',pressure);
    if (!m.concealed) m.mark('ZAPOR',[.707,.191,1.034],.62,.143,'top');
    for (const z of [1.005,1.181]) m.fixture([.716,.112,.045],[-.649,.744,z],'brass');

    const cassette = m.part('cassette'), z = m.config('cassette').position[2];
    m.block('cassette front',m.config('cassette').size as XYZ,[0,.044,0],'dark',cassette,.046);
    m.block('cassette bottom',[2.0,.101,2.54],[0,-.25,-1.27],'wood',cassette,.04);
    m.block('cassette return stop',[1.85,.229,.099],[0,-.121,-2.47],'steel',cassette);
    for (const x of [-.937,.937]) {
        m.block('cassette flange',[.126,.214,2.39],[x,-.154,-1.243],'steel',cassette);
        m.fixture([.047,.052,2.31],[x*1.065,-.185,-1.252],'brass',cassette);
    }
    m.bar('cassette pocket rail',cassette,-1.341-z,1.214-z,[[.99-z,1.175-z]],.217,.145,-.076,-.50,'brass','z');
    if (m.concealed) m.block('cassette inset pull',[.68,.106,.057],[0,-.043,.091],'wood',cassette);
    else m.block('cassette pull',[.68,.128,.145],[0,-.043,.133],'steel',cassette);
    m.mark('KASETA',[0,.194,.077],.951,.129,'front',cassette);
    m.fixture([1.42,.043,.821],[0,-.154,.475-z],'lining',cassette);
    m.seat.position.set(0,-.117,.48-z);
    cassette.add(m.seat);

    const shield = m.part('shield');
    m.block('film shield',m.config('shield').size as XYZ,[0,0,0],'dark',shield,.034);
    m.fixture([1.301,.017,.634],[0,.048,0],'steel',shield);
    m.block('film shield lifting tab',[.153,.079,.286],[.602,.075,0],'brass',shield);
    m.mark('16',[0,.059,0],.58,.319,'top',shield);
    for (const end of [-.289,.289]) {
        m.drum(.026,.29,[-.78,-.20,.48+end-z],'steel',cassette,'z',20);
        m.drum(.046,.111,[-.78,0,end],'brass',shield,'z',24);
    }
    if (m.concealed) {
        // The face holds an inset actuator and two slots, with the eccentric inside the shell.
        housingPlate(m,'film drive cover',{x:[-1.588,.579],z:[-.526,1.242]},[
            {x:[-1.111,-.569],z:[-.061,.481]},
            {x:[-.272,.438],z:[.126,.294]},
            {x:[-.771,.071],z:[1.001,1.179]},
            {x:[-.958,-.728],z:[.531,.735]},
        ],1.214,.066);
        for (const x of [-1.52,.515]) m.block('drive shell end',[.114,.974,1.651],[x,.711,.405],'wood',m.fixed,.029);
        m.block('drive shell rear',[1.958,.974,.099],[-.489,.711,-.474],'wood',m.fixed,.029);
        m.block('drive shell front',[1.952,.781,.068],[-.490,.803,1.222],'wood',m.fixed,.029);
        m.drum(.105,.615,[0,.429,0],'dark',winder,'y',32);
        const rim=new T.Shape(); rim.moveTo(-.271,-.271); rim.lineTo(.271,-.271); rim.lineTo(.271,.271); rim.lineTo(-.271,.271); rim.closePath();
        const opening=new T.Path(); opening.absarc(0,0,.247,0,Math.PI*2,true); rim.holes.push(opening);
        m.mesh(new T.ExtrudeGeometry(rim,{depth:.042,bevelEnabled:false,curveSegments:40}),'wood',m.fixed,[-.84,1.223,.21]).rotateX(-Math.PI/2);
        m.drum(.225,.075,[0,.710,0],'wood',winder,'y',40);
        m.mark('⟲',[0,.751,0],.225,.151,'top',winder);
        m.block('transport catch riser',[.071,.55,.067],[.05,.445,0],'steel',safety);
        m.block('transport catch face',[.156,.057,.124],[.05,.724,0],'wood',safety);
        m.block('release riser',[.065,.254,.068],[.455,.333,0],'steel',pressure);
        m.block('inset release tab',[.171,.052,.136],[.455,.480,0],'wood',pressure);
        m.fixture([.123,.006,.012],[.455,.509,0],'lightWood',pressure);
        for (const z of [-.348,1.205]) m.fixture([1.92,.008,.014],[-.478,1.253,z],'lightWood');
    }
    return (values: Pose) => {
        const angle = Math.PI/2-Math.PI*(values.get('winder')??0)/m.config('winder').max;
        roller.position.y = axis[1]+filmCamHeight(angle);
        shield.position.z += cassette.position.z-z;
    };
}

export const workshopModels = {
    'rail-block': { rear:-1.302, build:railBlock },
    'covered-rail-block': { rear:-1.302, build:(m: Workshop) => railBlock(m,true) },
    'gauge-clamp': { rear:-2.066, build:gaugeClamp },
    'film-magazine': { rear:-1.525, build:filmMagazine },
};
