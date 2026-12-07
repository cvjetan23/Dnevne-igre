import assert from 'node:assert/strict';
import { apply, initial, matches, requiredTool, won } from '../../plugins/pod-kljucem/src/engine';
import type { Puzzle, State } from '../../plugins/pod-kljucem/src/engine';

type Node = {
    key: string;
    values: State;
    won: boolean;
    outgoing: { part: string; to: Node }[];
    incoming: Node[];
    rejected: { part: string; values: State }[];
};

export function stateGraph(puzzle: Puzzle) {
    const key = (values: State) => puzzle.parts.map(part => values[part.id]).join(',');
    const node = (values: State): Node => ({ key:key(values), values, won:won(puzzle,values), outgoing:[], incoming:[], rejected:[] });
    const home = node(initial(puzzle));
    const queue = [home];
    const lookup = new Map([[home.key,home]]);
    // A reset can move out of a winning position. Keep those edges in the mechanical graph.
    for (const from of queue) {
        for (const part of puzzle.parts) {
            if (!matches(part.reveal??{},from.values)) continue;
            for (const action of part.actions) {
                if (action.from!==from.values[part.id]) continue;
                let values: State;
                try {
                    values = apply(puzzle,from.values,part.id,action.id,requiredTool(part,action));
                } catch(error) {
                    if (!(error instanceof Error) || error.message!=='blocked') throw error;
                    from.rejected.push({part:part.id,values:{...from.values,[part.id]:action.to,...action.effects}});
                    continue;
                }
                const nextKey = key(values);
                let to = lookup.get(nextKey);
                if (!to) {
                    assert(queue.length<50000,"State graph exceeds the solver's search budget");
                    to = node(values);
                    lookup.set(nextKey,to);
                    queue.push(to);
                }
                from.outgoing.push({part:part.id,to});
                to.incoming.push(from);
            }
        }
    }
    return { home, nodes:queue, find:(values:State) => lookup.get(key(values)) };
}

export function routesFrom(seeds: Node[], neighbors: (node: Node) => Node[]) {
    const previous = new Map<Node,Node|null>(seeds.map(node => [node,null]));
    const queue = [...seeds];
    for (const from of queue) {
        for (const to of neighbors(from)) {
            if (previous.has(to)) continue;
            previous.set(to,from);
            queue.push(to);
        }
    }
    return previous;
}

export function retrace(previous: Map<Node,Node|null>, from: Node) {
    const route: State[] = [];
    for (let next=previous.get(from); next; next=previous.get(next)) route.push(next.values);
    return route;
}
