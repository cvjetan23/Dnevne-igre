export type Tool='hand'|'screwdriver'|'scissors'|'hammer';
export type State=Record<string,number>;
export type Action={id:string;from:number;to:number;requires?:State;effects?:State;tool?:Tool};
export type Mechanism={id:string;type:string;max:number;initial:number;label:Record<string,string>;position:number[];size:number[];actions:Action[];reveal?:State;tool?:Tool;appearance?:string};
export type Puzzle={parts:Mechanism[];win:State;interlocks?:{when:State;requires:State}[];channels?:{parts:string[];cells:number[][]}[]};
export const validState=(p:Puzzle,s:State)=>(p.interlocks??[]).every(r=>!matches(r.when,s)||matches(r.requires,s))&&(p.channels??[]).every(c=>c.cells.some(cell=>cell.every((v,i)=>s[c.parts[i]]===v)));
export const initial=(p:Puzzle):State=>Object.fromEntries(p.parts.map(m=>[m.id,m.initial]));
export const matches=(c:State,s:State)=>Object.entries(c).every(([k,v])=>s[k]===v);
const toolByAppearance:Record<string,Tool>={screw:'screwdriver',cord:'scissors',peg:'hammer'};
export const requiredTool=(m:Mechanism,a:Action):Tool=>a.tool??m.tool??toolByAppearance[m.appearance??'']??'hand';
export function apply(p:Puzzle,s:State,part:string,action:string,tool:Tool='hand'):State{
 const m=p.parts.find(m=>m.id===part);const a=m?.actions.find(a=>a.id===action&&a.from===s[part]);
 if(!m||!a||!matches(m.reveal??{},s))throw Error('blocked');
 if(requiredTool(m,a)!==tool)throw Error('tool');
 if(!matches(a.requires??{},s))throw Error('blocked');
 const next={...s,[part]:a.to,...a.effects};if(!validState(p,next))throw Error('blocked');return next;
}
export const won=(p:Puzzle,s:State)=>matches(p.win,s);
export const score=(moves:number,optimal:number,hints:number,resets:number)=>Math.max(10,100-2*Math.max(0,moves-optimal-2)-[0,5,15,30][Math.min(3,Math.max(0,hints))]-5*resets);
