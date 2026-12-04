import * as T from 'three';
import {OrbitControls} from 'three/examples/jsm/controls/OrbitControls.js';
import {RoundedBoxGeometry} from 'three/examples/jsm/geometries/RoundedBoxGeometry.js';
export type Part={id:string;type:string;max:number;position:number[];size:number[];value:number;label:Record<string,string>;targets:number[]};
export type RenderState={parts:Part[];material:string;status:string};
export class PuzzleRenderer {
 private renderer:T.WebGLRenderer;private scene=new T.Scene();private camera=new T.PerspectiveCamera(38,1,.1,50);private controls:OrbitControls;private object=new T.Group();private ray=new T.Raycaster();private parts=new Map<string,T.Group>();private animation=0;private resize:ResizeObserver;private selected='';private disposed=false;private target=new Map<string,number>();private textures:T.Texture[]=[];private materials:T.Material[]=[];private last:RenderState|null=null;private dark=false;private pointer=[0,0];private onLost:(e:Event)=>void;
 constructor(private host:HTMLElement,private choose:(id:string)=>void,private message:(key:string)=>void){
  this.renderer=new T.WebGLRenderer({antialias:devicePixelRatio<2,alpha:true,powerPreference:'low-power'});this.renderer.setPixelRatio(Math.min(devicePixelRatio,1.6));this.renderer.setClearColor(0,0);this.renderer.outputColorSpace=T.SRGBColorSpace;this.renderer.toneMapping=T.ACESFilmicToneMapping;this.renderer.toneMappingExposure=1.25;host.append(this.renderer.domElement);
  this.camera.position.set(5,3.8,5.7);this.controls=new OrbitControls(this.camera,this.renderer.domElement);this.controls.target.set(0,.15,0);this.controls.enableDamping=false;this.controls.enablePan=false;this.controls.minDistance=4.5;this.controls.maxDistance=12;this.controls.minPolarAngle=.15;this.controls.maxPolarAngle=Math.PI-.15;this.controls.addEventListener('change',()=>this.draw());
  this.scene.add(new T.HemisphereLight(0xfff4df,0x526577,3));const key=new T.DirectionalLight(0xffe2b2,4);key.position.set(3,6,4);this.scene.add(key);const fill=new T.DirectionalLight(0xb5d9ee,2);fill.position.set(-4,2,-3);this.scene.add(fill);this.scene.add(this.object);
  this.renderer.domElement.addEventListener('pointerdown',this.down);this.renderer.domElement.addEventListener('pointerup',this.up);host.addEventListener('keydown',this.key);
  this.onLost=e=>{e.preventDefault();cancelAnimationFrame(this.animation);this.message('contextLost');};this.renderer.domElement.addEventListener('webglcontextlost',this.onLost);this.renderer.domElement.addEventListener('webglcontextrestored',this.restore);
  this.resize=new ResizeObserver(()=>{const r=host.getBoundingClientRect();this.camera.aspect=r.width/Math.max(1,r.height);this.camera.updateProjectionMatrix();this.renderer.setSize(r.width,r.height,false);this.draw();});this.resize.observe(host);document.addEventListener('visibilitychange',this.visibility);
 }
 private mat(color:T.ColorRepresentation,metalness=.1,roughness=.65){const m=new T.MeshStandardMaterial({color,metalness,roughness});this.materials.push(m);return m;}
 private box(w:number,h:number,d:number,m:T.Material){return new T.Mesh(new RoundedBoxGeometry(w,h,d,2,.035),m);}
 private clear(){this.object.traverse(o=>{if(o instanceof T.Mesh)o.geometry.dispose();});this.object.clear();this.materials.forEach(m=>m.dispose());this.materials=[];this.textures.forEach(t=>t.dispose());this.textures=[];this.parts.clear();this.target.clear();}
 private build(state:RenderState){this.clear();
  const wood=this.mat(state.material==='wood'?0x664c35:state.material==='stone'?0x666d6c:0x8d754b,state.material==='brass'?.6:.15);const brass=this.mat(0xc9a66b,.75,.3);const dark=this.mat(0x242526,.2,.8);
  const base=this.box(3,.2,2.2,wood);base.position.y=-.8;this.object.add(base);
  for(const [x,z,w,d] of [[0,-1.02,3,.16],[0,1.02,3,.16],[-1.42,0,.16,2.2],[1.42,0,.16,2.2]]){const wall=this.box(w,1.55,d,wood);wall.position.set(x,0,z);this.object.add(wall);}
  const interior=this.box(2.7,.05,1.9,dark);interior.position.y=-.65;this.object.add(interior);
  // Brass frame rails and visible bolts make every face explorable.
  for(const z of [-1.12,1.12])for(const x of [-1.2,1.2]){const rail=this.box(.08,1.5,.055,brass);rail.position.set(x,0,z);this.object.add(rail);}
  for(const p of state.parts){const group=new T.Group();group.userData.part=p.id;group.position.fromArray(p.position);const [w,h,d]=p.size;let mesh:T.Mesh;
   if(p.type==='hinge'){group.position.set(0,.9,-1.02);mesh=this.box(w,h,d,wood);mesh.position.z=1.02;const inset=this.box(w*.65,.03,d*.6,brass);inset.position.set(0,.11,1.02);group.add(inset);}
   else if(p.type==='rotator'){mesh=new T.Mesh(new T.TorusGeometry(w/2,w*.12,10,40),brass);const notch=this.box(.08,w*.35,.05,dark);notch.position.set(0,w*.3,.1);group.add(notch);}
   else if(p.type==='button'||p.type==='lock'){mesh=new T.Mesh(new T.CylinderGeometry(w/2,w/2,d,24),brass);mesh.rotation.x=Math.PI/2;const notch=this.box(.055,h*.45,.06,dark);notch.position.z=d;group.add(notch);}
   else{mesh=this.box(w,h,d,brass);}
   group.add(mesh);if(p.position[2]<-1&&p.type!=='hinge')group.rotation.y=Math.PI;this.object.add(group);this.parts.set(p.id,group);this.apply(group,p,p.value);this.target.set(p.id,p.value);
  }
  if(state.status==='completed'){const gem=new T.Mesh(new T.IcosahedronGeometry(.36,0),this.mat(0xdfbd83,.75,.25));gem.position.y=.1;this.object.add(gem);}
 }
 private apply(g:T.Group,p:Part,v:number){g.position.fromArray(p.position);g.rotation.set(0,p.position[2]<-1&&p.type!=='hinge'?Math.PI:0,0);if(['rotator','button','lock'].includes(p.type)&&Math.abs(p.position[0])>1.4)g.rotation.y=Math.sign(p.position[0])*Math.PI/2;
  if(p.type==='slider'){if(Math.abs(p.position[0])>1.4)g.position.z+=v*.65;else g.position.x+=v*.65;}
  else if(p.type==='hinge'){g.position.set(0,.9,-1.02);g.rotation.x=-v*1.65;}
  else if(p.type==='removable'){const n=new T.Vector3(p.position[0],0,p.position[2]).normalize();g.position.addScaledVector(n,v*1.1);}
  else if(p.type==='rotator')g.rotateZ(v*(Math.PI*2/(p.max+1)));
  else if(p.type==='lever')g.rotateZ(v*.9);
  else if(p.type==='lock')g.rotateZ(v*Math.PI/2);
  else if(p.type==='button')g.position.z+=(p.position[2]<0?1:-1)*v*.13;
 }
 update(state:RenderState){if(this.disposed)return;const rebuild=!this.last||this.last.material!==state.material||this.last.status!==state.status||this.last.parts.map(p=>p.id).join()!==state.parts.map(p=>p.id).join();
  if(rebuild){const previous=this.last;this.build(state);if(!previous){this.last=state;this.draw();return;}if(this.selected)this.select(this.selected);}else if(this.last&&state.parts.every(p=>this.last!.parts.find(o=>o.id===p.id)?.value===p.value)){this.last=state;return;}
  const old=new Map(this.last!.parts.map(p=>[p.id,p.value]));this.last=state;cancelAnimationFrame(this.animation);const begin=performance.now();const duration=matchMedia('(prefers-reduced-motion:reduce)').matches?0:230;
  const tick=()=>{if(this.disposed||document.hidden)return;const t=duration?Math.min(1,(performance.now()-begin)/duration):1;const e=1-Math.pow(1-t,3);for(const p of state.parts)this.apply(this.parts.get(p.id)!,p,(old.get(p.id)??p.value)+(p.value-(old.get(p.id)??p.value))*e);this.draw();if(t<1)this.animation=requestAnimationFrame(tick);};tick();
 }
 select(id:string){this.selected=id;for(const [key,g] of this.parts)g.traverse(o=>{if(o instanceof T.Mesh){if(!o.userData.ownMaterial){o.material=o.material.clone();o.userData.ownMaterial=true;this.materials.push(o.material);}if(o.material instanceof T.MeshStandardMaterial){o.material.emissive.set(key===id?0x79551f:0x000000);o.material.emissiveIntensity=key===id?.3:0;}}});this.draw();}
 theme(dark:boolean){this.dark=dark;this.renderer.toneMappingExposure=dark?1.35:1.15;this.draw();}
 reset(){this.camera.position.set(5,3.8,5.7);this.controls.target.set(0,.15,0);this.controls.update();this.draw();}
 private draw(){if(!this.disposed&&!document.hidden)this.renderer.render(this.scene,this.camera);}
 private down=(e:PointerEvent)=>{this.pointer=[e.clientX,e.clientY];};
 private up=(e:PointerEvent)=>{if(Math.hypot(e.clientX-this.pointer[0],e.clientY-this.pointer[1])>7)return;const r=this.host.getBoundingClientRect();this.ray.setFromCamera(new T.Vector2((e.clientX-r.left)/r.width*2-1,-(e.clientY-r.top)/r.height*2+1),this.camera);const hits=this.ray.intersectObject(this.object,true);if(!hits.length)return;let o:T.Object3D|null=hits[0].object;while(o&&!o.userData.part)o=o.parent;if(o?.userData.part)this.choose(o.userData.part);};
 private key=(e:KeyboardEvent)=>{if(e.target!==this.host)return;const delta=new T.Vector3().subVectors(this.camera.position,this.controls.target);const s=new T.Spherical().setFromVector3(delta);if(e.key==='ArrowLeft')s.theta-=.15;else if(e.key==='ArrowRight')s.theta+=.15;else if(e.key==='ArrowUp')s.phi=Math.max(.15,s.phi-.15);else if(e.key==='ArrowDown')s.phi=Math.min(Math.PI-.15,s.phi+.15);else if(e.key==='+'||e.key==='=')s.radius=Math.max(4.5,s.radius-.5);else if(e.key==='-')s.radius=Math.min(12,s.radius+.5);else return;e.preventDefault();this.camera.position.copy(this.controls.target).add(new T.Vector3().setFromSpherical(s));this.controls.update();this.draw();};
 private visibility=()=>{if(!document.hidden&&this.last){for(const p of this.last.parts)this.apply(this.parts.get(p.id)!,p,p.value);this.draw();}else cancelAnimationFrame(this.animation);};
 private restore=()=>this.draw();
 dispose(){this.disposed=true;cancelAnimationFrame(this.animation);this.resize.disconnect();this.controls.dispose();this.clear();this.renderer.domElement.removeEventListener('pointerdown',this.down);this.renderer.domElement.removeEventListener('pointerup',this.up);this.host.removeEventListener('keydown',this.key);document.removeEventListener('visibilitychange',this.visibility);this.renderer.domElement.removeEventListener('webglcontextlost',this.onLost);this.renderer.domElement.removeEventListener('webglcontextrestored',this.restore);this.renderer.dispose();this.renderer.domElement.remove();}
}
