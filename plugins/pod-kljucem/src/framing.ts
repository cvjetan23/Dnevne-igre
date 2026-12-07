import * as T from 'three';

export function inspectionRadius(shape: string, aspect: number) {
    const workbench: Record<string, number> = { typecase: 8.45, signalbox: 8.30, 'survey-case': 8.75 };
    if (workbench[shape]) return workbench[shape] * Math.max(1,1.055 / Math.max(.3,aspect));
    const round = ['astrolabe', 'reliquary', 'cylinder'].includes(shape);
    return (round ? 7.7 : 7.2) * Math.max(1, (round ? .97 : .93) / Math.max(.3, aspect));
}

/** Fit actual visible geometry in a chosen viewing direction; keep room for all open doors. */
export function fitAssembly(root: T.Object3D, phi: number, theta: number, aspect: number, minimumRadius: number) {
    root.updateWorldMatrix(true, true);
    const direction = new T.Vector3().setFromSpherical(new T.Spherical(1, phi, theta));
    const right = new T.Vector3(Math.cos(theta), 0, -Math.sin(theta));
    const up = new T.Vector3().crossVectors(direction, right).normalize();
    const points: T.Vector3[] = [];
    root.traverse(o => {
        if (!(o instanceof T.Mesh)) return;
        for (let p: T.Object3D | null = o; p; p = p.parent) if (!p.visible) return;
        o.geometry.computeBoundingBox(); const b = o.geometry.boundingBox!;
        for (const x of [b.min.x, b.max.x]) for (const y of [b.min.y, b.max.y]) for (const z of [b.min.z, b.max.z]) {
            const world = new T.Vector3(x, y, z).applyMatrix4(o.matrixWorld);
            points.push(new T.Vector3(world.dot(right), world.dot(up), world.dot(direction)));
        }
    });
    if (!points.length) return { radius: minimumRadius, look: new T.Vector3(0, .1, 0) };
    const bounds = new T.Box3().setFromPoints(points), center = bounds.getCenter(new T.Vector3());
    const vertical = Math.tan(T.MathUtils.degToRad(19)), horizontal = vertical * aspect, margin = .91;
    let radius = minimumRadius;
    for (const p of points) {
        const relative = p.clone().sub(center);
        radius = Math.max(radius, relative.z + Math.max(Math.abs(relative.x) / (horizontal * margin), Math.abs(relative.y) / (vertical * margin)));
    }
    const look = right.multiplyScalar(center.x).add(up.multiplyScalar(center.y)).add(direction.multiplyScalar(center.z));
    return { radius, look };
}
