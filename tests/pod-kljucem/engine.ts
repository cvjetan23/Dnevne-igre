import assert from 'node:assert/strict';import {readFileSync} from 'node:fs';import {apply,initial,won,score} from '../../plugins/pod-kljucem/src/engine';
const vectors=JSON.parse(readFileSync(0,'utf8'));let checks=0;
for(const v of vectors){let s=initial(v.puzzle);for(const e of v.events){assert.deepEqual(s,e.state);s=apply(v.puzzle,s,e.action.part,e.action.action);assert.deepEqual(s,e.result);checks+=2;}assert(won(v.puzzle,s));checks++;}
assert.equal(score(6,3,0,0),98);assert.equal(score(100,3,3,5),10);console.log(`PASS ${checks+2} PHP/TypeScript transition parity checks`);
