/** Dimensions are in model units. These are constrained joints, not free-body physics. */
export function irisJoint(progress: number, index: number) {
    const base = index * Math.PI / 3, bladeAngle = base - 1.35 * progress, driveRotation = -.8 * progress;
    const pivot = [Math.sin(base) * 1.05, Math.cos(base) * 1.05];
    // A fixed-length blade arm carries a pin through a profiled slot in the drive ring.
    const pin = [pivot[0] + .2 * Math.cos(bladeAngle) - .14 * Math.sin(bladeAngle), pivot[1] - .2 * Math.sin(bladeAngle) - .14 * Math.cos(bladeAngle)];
    const slotPoint = [pin[0] * Math.cos(driveRotation) - pin[1] * Math.sin(driveRotation), pin[0] * Math.sin(driveRotation) + pin[1] * Math.cos(driveRotation)];
    return { bladeAngle, driveRotation, pivot, pin, slotPoint };
}

/** Constant 0.7 connecting rod and 0.2 crank give exactly 0.4 of bolt stroke. */
export function safeCrank(progress: number) {
    const angle = progress * Math.PI, x = .25 + .2 * Math.cos(angle), y = -.34 + .2 * Math.sin(angle);
    return { angle, crank: [x, y], boltX: x + Math.sqrt(.7 ** 2 - (.2 * Math.sin(angle)) ** 2) };
}

/** Cut ends rotate about their tied endpoints; the rope never shrinks or detaches. */
export function tiedCord(side: number, width: number, progress: number) {
    const anchor = [side * width / 2, -.26, 0];
    const dx = -anchor[0], dy = .26, angle = side * progress * 1.45;
    return { anchor, end: [anchor[0] + dx * Math.cos(angle) - dy * Math.sin(angle), anchor[1] + dx * Math.sin(angle) + dy * Math.cos(angle), 0] };
}
