import * as THREE from './three.module.min.js';

export class ThreeThreadRenderer {
    constructor(board, onLost) {
        const renderer = new THREE.WebGLRenderer({alpha: true, antialias: true, powerPreference: 'low-power'});
        this.renderer = renderer;
        renderer.setPixelRatio(Math.min(devicePixelRatio || 1, 1.65));
        renderer.domElement.className = 'vv-threads-3d';
        renderer.domElement.setAttribute('aria-hidden', 'true');
        renderer.domElement.hidden = true;
        this.onLost = onLost;
        renderer.domElement.addEventListener('webglcontextlost', onLost);
        board.prepend(renderer.domElement);
        this.scene = new THREE.Scene();
        this.camera = new THREE.OrthographicCamera(0, 1, 0, -1, 1, 100);
        this.camera.position.z = 42;
        this.scene.add(new THREE.AmbientLight(0xfff2dd, 1.3));
        const lamp = new THREE.DirectionalLight(0xfff6dd, 2.2);
        lamp.position.set(-1, 2, 4);
        this.scene.add(lamp);
        this.material = new THREE.MeshPhongMaterial({shininess: 24, specular: 0xcfbba5});
        this.mesh = new THREE.Mesh(new THREE.BufferGeometry(), this.material);
        this.scene.add(this.mesh);
    }

    resize(width, height) {
        if (this.width === width && this.height === height) return;
        this.width = width;
        this.height = height;
        this.renderer.setSize(width, height, false);
        this.camera.right = width;
        this.camera.bottom = -height;
        this.camera.updateProjectionMatrix();
    }

    draw(a, b, sag, fraction, color) {
        const points = Array.from({length: 9}, (_, index) => {
            const t = index / 8 * Math.max(.005, fraction);
            const wave = Math.sin(Math.PI * t);
            return new THREE.Vector3(a.x + (b.x - a.x) * t, -(a.y + (b.y - a.y) * t + sag * wave), 3 * wave);
        });
        const curve = new THREE.CatmullRomCurve3(points);
        this.mesh.geometry.dispose();
        this.mesh.geometry = new THREE.TubeGeometry(curve, 24, 1.38, 7, false);
        this.material.color.set(color);
        this.renderer.domElement.hidden = false;
        this.renderer.render(this.scene, this.camera);
    }

    clear() {
        this.renderer.domElement.hidden = true;
    }

    dispose() {
        this.mesh.geometry.dispose();
        this.material.dispose();
        this.renderer.domElement.removeEventListener('webglcontextlost', this.onLost);
        this.renderer.domElement.remove();
        this.renderer.dispose();
    }
}
