/** Synthesized mechanical feedback, generated locally with no audio downloads. */
export class MechanicalAudio {
    private context = new AudioContext();
    private noise: AudioBuffer;
    constructor() { const c = this.context; this.noise = c.createBuffer(1, Math.ceil(c.sampleRate * .6), c.sampleRate); const data = this.noise.getChannelData(0); let seed = 31; for (let i = 0; i < data.length; i++) {
        seed = (seed * 16807) % 2147483647;
        data[i] = seed / 1073741823.5 - 1;
    } }
    private tone(hz: number, delay: number, duration: number, volume: number) { const c = this.context, t = c.currentTime + delay, o = c.createOscillator(), gain = c.createGain(); o.type = 'sine'; o.frequency.setValueAtTime(hz, t); o.frequency.exponentialRampToValueAtTime(hz * .9, t + duration); gain.gain.setValueAtTime(.001, t); gain.gain.exponentialRampToValueAtTime(volume, t + .008); gain.gain.exponentialRampToValueAtTime(.001, t + duration); o.connect(gain).connect(c.destination); o.start(t); o.stop(t + duration + .01); }
    private scrape(hz: number, duration: number, volume: number, delay = 0) { const c = this.context, t = c.currentTime + delay, source = c.createBufferSource(), filter = c.createBiquadFilter(), gain = c.createGain(); source.buffer = this.noise; filter.type = 'bandpass'; filter.frequency.value = hz; filter.Q.value = 1.4; gain.gain.setValueAtTime(.001, t); gain.gain.linearRampToValueAtTime(volume, t + .012); gain.gain.exponentialRampToValueAtTime(.001, t + duration); source.connect(filter).connect(gain).connect(c.destination); source.start(t); source.stop(t + duration); }
    play(kind: string, completed = false) { void this.context.resume(); if (kind === 'blocked') {
        this.tone(130, 0, .12, .045);
        return;
    } if (kind === 'gear' || kind === 'rack' || kind === 'ring') {
        for (let i = 0; i < 3; i++) {
            this.scrape(1700, .035, .026, i * .04);
            this.tone(420, i * .04, .06, .012);
        }
    }
    else if (kind === 'screw') {
        this.scrape(2300, .18, .04);
        this.tone(980, .1, .08, .016);
    }
    else if (kind === 'cord')
        this.scrape(3200, .08, .06);
    else if (kind === 'peg') {
        this.tone(160, 0, .14, .07);
        this.scrape(500, .065, .045);
    }
    else if (kind === 'drawer' || kind === 'slider' || kind === 'panel') {
        this.scrape(550, .28, .04);
        this.tone(210, .2, .07, .028);
    }
    else {
        this.scrape(900, .07, .035);
        this.tone(320, 0, .09, .025);
    } if (completed) {
        this.scrape(350, .5, .035, .12);
        for (const [i, n] of [392, 588, 784].entries())
            this.tone(n, .45 + i * .12, .45, .028);
    } }
    close() { return this.context.close(); }
}
