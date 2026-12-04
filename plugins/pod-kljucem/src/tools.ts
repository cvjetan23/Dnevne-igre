import type {Tool} from './engine';
export const tools:Tool[]=['hand','screwdriver','scissors','hammer'];
const paths:Record<Tool,string>={
 hand:'M8 13V6a2 2 0 0 1 4 0v6-8a2 2 0 0 1 4 0v8-5a2 2 0 0 1 4 0v8c0 5-3 8-7 8h-1c-3 0-4-2-6-5l-3-5a2 2 0 0 1 3-2l2 2',
 screwdriver:'m14 4 6 6-8 8-6-6 8-8Zm-5 11-6 6m11-17 3-3 6 6-3 3',
 scissors:'M7 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm0 10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm-1-8 15 11M6 16 21 2M10 13h.01',
 hammer:'m13 3 8 5-3 5-4-3-8 12-4-3 9-12-4-3 3-4 3 3Z'
};
export function icon(tool:Tool){return `<svg viewBox="0 0 24 26" width="26" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${paths[tool].split(/(?=M)/).map(d=>`<path d="${d}"/>`).join('')}</svg>`;}
export function nextTarget(value:number,targets:number[],direction:number):number|undefined {
 const sorted=targets.filter(n=>direction<0?n<value:n>value).sort((a,b)=>Math.abs(a-value)-Math.abs(b-value));
 return sorted[0];
}
