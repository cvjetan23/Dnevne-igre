import type { RenderState } from './renderer';

export type Positions = Record<string, number>;

export function positions(state: RenderState): Positions {
    return Object.fromEntries(state.parts.map(part => [part.id, part.value]));
}

/** Adjacent detents only. A remote snapshot can skip the intervening poses. */
export function motionSteps(previous: RenderState, next: RenderState): Positions[] | null {
    const target = positions(next);
    let from = positions(previous);
    const ids = Object.keys(target);
    const equal = (a: Positions, b: Positions) => ids.every(id => a[id] === b[id]);
    if (Object.keys(from).length !== ids.length || ids.some(id => !(id in from))) return null;
    if (equal(from, target)) return [];
    if (previous.revision !== undefined && next.revision !== undefined && next.revision !== previous.revision + 1) return null;
    const steps = next.motionPath ?? [target];
    for (const to of steps) {
        const changed = ids.filter(id => from[id] !== to[id]);
        if (!changed.length || (next.construction?.assembly !== 'linked-v1' && changed.length !== 1)) return null;
        if (changed.some(id => Math.abs(from[id] - to[id]) !== 1)) return null;
        from = to;
    }
    return equal(from, target) ? steps : null;
}
