// The showroom modes that use WebGL: panoramas, 360° video and the 3D model. Loaded only when one of them is opened.
import * as THREE from "three";
import { View } from "africar/flat";

const limit = (n, low, high) => Math.min(high, Math.max(low, n));
const rad = THREE.MathUtils.degToRad;

// One renderer for the whole visit. It fails on devices without WebGL, and the showroom then says so.
let renderer;
function getRenderer() {
  if (!renderer) {
    renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: "high-performance" });
    renderer.domElement.addEventListener("webglcontextlost", () => { renderer = null; });
  }
  return renderer;
}

// Downloads a file and tells how far it has come
export async function download(url, onPart) {
  const answer = await fetch(url);
  if (!answer.ok) throw new Error(`${answer.status} ${url}`);
  const size = Number(answer.headers.get("content-length"));
  const reader = answer.body.getReader();
  const parts = [];
  let done = 0;
  for (let part = await reader.read(); !part.done; part = await reader.read()) {
    parts.push(part.value);
    done += part.value.length;
    if (size) onPart(Math.min(1, done / size));
  }
  return new Blob(parts, { type: answer.headers.get("content-type") });
}

class Deep extends View {
  constructor(room, media) {
    super(room, media);
    this.renderer = getRenderer();
    this.renderer.toneMapping = THREE.NoToneMapping;
    this.scene = new THREE.Scene();
    this.camera = new THREE.PerspectiveCamera(70, 1, 0.02, 200);
    // yaw: degrees to the right, pitch: degrees up
    this.now = { yaw: 0, pitch: 0, fov: 70 };
    this.to = { ...this.now };
    this.room.stage.append(this.renderer.domElement);
    this.resize();
  }
  resize() {
    const { clientWidth: w, clientHeight: h } = this.room.stage;
    this.renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
    this.renderer.setSize(w, h);
    this.camera.aspect = w / h;
    this.move();
  }
  // Moves towards the wanted view, and answers whether it is still on its way
  follow(speed) {
    let moving = false;
    for (const key in this.to) {
      const gap = this.to[key] - this.now[key];
      this.now[key] += this.calm ? gap : gap * speed;
      if (Math.abs(gap) > 0.004) moving = true;
    }
    return moving;
  }
  draw() {
    this.camera.updateProjectionMatrix();
    this.renderer.render(this.scene, this.camera);
  }
  close() {
    super.close();
    this.scene.traverse((part) => {
      part.geometry?.dispose();
      [part.material].flat().forEach((m) => { m?.map?.dispose(); m?.dispose(); });
    });
    this.scene.environment?.dispose();
    this.renderer.domElement.remove();
  }
}

// Looking around from one point: the picture is on the inside of a ball, the camera is in its middle
class Sphere extends Deep {
  constructor(room, media) {
    super(room, media);
    this.ball = new THREE.SphereGeometry(50, 72, 48).scale(-1, 1, 1).rotateY(-Math.PI / 2);
    this.swipe = [0, 0];
  }
  paint(texture) {
    texture.colorSpace = THREE.SRGBColorSpace;
    texture.generateMipmaps = false;
    texture.minFilter = THREE.LinearFilter;
    const mesh = new THREE.Mesh(this.ball, new THREE.MeshBasicMaterial({ map: texture, transparent: true, opacity: this.sky && !this.calm ? 0 : 1, depthWrite: false }));
    mesh.renderOrder = this.order = (this.order || 0) + 1;
    this.old = this.sky;
    this.sky = mesh;
    this.scene.add(mesh);
    this.move();
  }
  look([yaw, pitch], jump = false) {
    // Take the short way round
    this.to.yaw = this.now.yaw + ((yaw - this.now.yaw) % 360 + 540) % 360 - 180;
    this.to.pitch = pitch;
    if (jump) Object.assign(this.now, this.to);
    this.move();
  }
  get home() { return innerWidth < innerHeight ? 94 : 72; }
  drag(x, y) {
    const scale = this.now.fov / this.room.stage.clientHeight;
    this.swipe = [-x * scale, y * scale];
    this.to.yaw += this.swipe[0];
    this.to.pitch = limit(this.to.pitch + this.swipe[1], -86, 86);
    this.move();
  }
  release(key) {
    if (!this.calm && !key) {
      this.to.yaw += limit(this.swipe[0] * 8, -40, 40);
      this.to.pitch = limit(this.to.pitch + limit(this.swipe[1] * 5, -20, 20), -86, 86);
    }
    this.swipe = [0, 0];
    this.move();
  }
  zoom(by) {
    this.to.fov = limit(this.to.fov / by, 24, 100);
    this.move();
  }
  reset() {
    this.to.fov = this.home;
    this.look(this.start);
  }
  step() {
    const moving = this.follow(this.sensor ? 0.3 : 0.12);
    this.camera.fov = this.now.fov;
    this.camera.rotation.set(rad(this.now.pitch), rad(-this.now.yaw), 0, "YXZ");
    // The new picture fades in over the old one
    const { material } = this.sky || {};
    if (material?.opacity < 1) material.opacity = Math.min(1, material.opacity + 0.045);
    else if (this.old) {
      this.scene.remove(this.old);
      this.old.material.map.dispose();
      this.old.material.dispose();
      this.old = null;
    }
    this.draw();
    this.room.heading(this.now.yaw, ["Ahead", "Right", "Behind", "Left"]);
    const { clientWidth: w, clientHeight: h } = this.room.stage;
    (this.spots || []).forEach((spot, i) => {
      const p = direction(spot.yaw, spot.pitch).project(this.camera);
      this.room.place(i, p.z < 1 && Math.abs(p.x) < 1.1 && [(p.x + 1) * w / 2, (1 - p.y) * h / 2]);
    });
    return moving || this.old || material?.opacity < 1;
  }

  // Phones and tablets: turn the device to look around. Returns why it did not work, or nothing.
  async followDevice() {
    if (this.sensor) {
      removeEventListener("deviceorientation", this.sensor);
      this.sensor = null;
      return;
    }
    if (DeviceOrientationEvent.requestPermission && await DeviceOrientationEvent.requestPermission() !== "granted") {
      return "Motion is switched off for this site. You can still drag to look around.";
    }
    const turn = new THREE.Quaternion();
    const euler = new THREE.Euler();
    const ahead = new THREE.Vector3();
    const upright = new THREE.Quaternion(-Math.SQRT1_2, 0, 0, Math.SQRT1_2);
    const screenTurn = new THREE.Quaternion();
    let last;
    let seen = false;
    this.sensor = (event) => {
      if (event.alpha === null) return;
      seen = true;
      turn.setFromEuler(euler.set(rad(event.beta), rad(event.alpha), rad(-event.gamma), "YXZ")).multiply(upright)
        .multiply(screenTurn.setFromAxisAngle(ahead.set(0, 0, 1), -rad(screen.orientation?.angle || 0)));
      ahead.set(0, 0, -1).applyQuaternion(turn);
      const yaw = THREE.MathUtils.radToDeg(Math.atan2(ahead.x, -ahead.z));
      // Only the change counts, so dragging and turning work together
      if (last !== undefined) this.to.yaw += (yaw - last + 540) % 360 - 180;
      last = yaw;
      this.to.pitch = limit(THREE.MathUtils.radToDeg(Math.asin(ahead.y)), -86, 86);
      this.move();
    };
    addEventListener("deviceorientation", this.sensor);
    await new Promise((ready) => setTimeout(ready, 900));
    if (!seen) {
      removeEventListener("deviceorientation", this.sensor);
      this.sensor = null;
      return "This device has no motion sensor. You can still drag to look around.";
    }
  }
  close() {
    if (this.sensor) removeEventListener("deviceorientation", this.sensor);
    super.close();
  }
}

function direction(yaw, pitch) {
  const flat = Math.cos(rad(pitch));
  return new THREE.Vector3(Math.sin(rad(yaw)) * flat, Math.sin(rad(pitch)), -Math.cos(rad(yaw)) * flat);
}

async function loadTexture(url) {
  return new THREE.TextureLoader().loadAsync(url);
}

// Interior 360°
export class Interior extends Sphere {
  async open(key) {
    this.keys = Object.keys(this.media);
    this.views = this.keys.map((k) => this.media[k].name);
    this.now.fov = this.to.fov = this.home;
    await this.go(Math.max(0, this.keys.indexOf(key)));
  }
  async go(i) {
    const view = this.media[this.keys[i]];
    this.wanted = view;
    const small = await loadTexture(this.room.url(`${view.file}-${view.widths[0]}.webp`));
    if (this.closed || this.wanted !== view) return;
    this.spots = view.spots;
    this.start = view.start;
    this.room.spots(view.spots);
    this.room.notice(view.notice);
    this.paint(small);
    this.to.fov = this.home;
    this.look(view.start, true);
    // Then the sharp version, as large as this screen and graphics card can use
    const most = Math.min(this.renderer.capabilities.maxTextureSize, innerWidth * devicePixelRatio > 1100 ? 8192 : 4096);
    const width = view.widths.filter((w) => w <= most).at(-1);
    download(this.room.url(`${view.file}-${width}.webp`), (part) => this.wanted === view && !this.closed && this.room.progress(part))
      .then(async (file) => {
        const url = URL.createObjectURL(file);
        const texture = await loadTexture(url);
        URL.revokeObjectURL(url);
        if (!this.closed && this.wanted === view) this.paint(texture);
      })
      .catch(() => !this.closed && this.room.say("The sharp version did not load. Check your connection."));
  }
}

// 360° video. The first picture can be looked around in while the film is still loading.
export class Film extends Sphere {
  async open() {
    const { files, poster, start, notice } = this.media;
    this.views = [];
    this.start = start;
    this.now.fov = this.to.fov = this.home;
    this.room.spots([]);
    this.room.notice(notice);
    this.paint(await loadTexture(this.room.url(poster)));
    this.look(start, true);

    const widths = Object.keys(files).map(Number);
    const width = innerWidth * devicePixelRatio > 1100 && !navigator.connection?.saveData ? Math.max(...widths) : Math.min(...widths);
    this.video = Object.assign(document.createElement("video"), { muted: true, loop: true, playsInline: true });
    this.room.film(this.video);
    const url = this.room.url(files[width]);
    const open = (address) => new Promise((good, bad) => {
      Object.assign(this.video, { onloadeddata: good, onerror: bad, src: address });
    });
    this.ready = download(url, (part) => !this.closed && this.room.progress(part)).then(async (file) => {
      if (this.closed) return;
      this.address = URL.createObjectURL(file);
      // From memory you can jump to any moment, even when the server cannot. Some browsers only play from the address.
      await open(this.address).catch(() => open(url));
      if (this.closed) return;
      const texture = new THREE.VideoTexture(this.video);
      this.paint(texture);
      const next = () => {
        if (this.closed) return;
        this.move();
        if (!this.video.paused) requestAnimationFrame(next);
      };
      this.video.onplay = next;
      this.video.onseeked = () => this.move();
      if (!this.calm) await this.video.play().catch(() => {});
    });
    this.ready.catch(() => !this.closed && this.room.fail());
  }
  close() {
    this.video?.pause();
    if (this.address) URL.revokeObjectURL(this.address);
    this.room.film(null);
    super.close();
  }
}

// 3D view: walk around the model, or sit in it
export class Model extends Deep {
  async open() {
    const { file, light, shadow, views, notice } = this.media;
    this.views = views.map((view) => view.name);
    this.room.spots([]);
    this.room.notice(notice);
    this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
    this.renderer.toneMappingExposure = 0.9;

    const loader = new THREE.GLTFLoader().setMeshoptDecoder(THREE.MeshoptDecoder);
    const [car, studio] = await Promise.all([
      download(this.room.url(file), (part) => !this.closed && this.room.progress(part)).then((blob) => blob.arrayBuffer()).then((data) => loader.parseAsync(data, "")),
      light && new THREE.HDRLoader().loadAsync(this.room.url(light)),
    ]);
    if (this.closed) return;
    if (studio) {
      studio.mapping = THREE.EquirectangularReflectionMapping;
      const maker = new THREE.PMREMGenerator(this.renderer);
      this.scene.environment = maker.fromEquirectangular(studio).texture;
      this.scene.environmentIntensity = 0.85;
      maker.dispose();
      studio.dispose();
    }
    this.scene.add(car.scene);

    // The floor is dark glass: under it stands the same car, upside down
    const mirror = car.scene.clone();
    mirror.scale.y = -1;
    this.scene.add(mirror);
    const floor = (color, opacity, map, size, height) => {
      const mesh = new THREE.Mesh(new THREE.PlaneGeometry(size, size), new THREE.MeshBasicMaterial({ color, opacity, alphaMap: map, transparent: true, depthWrite: false }));
      mesh.rotation.x = -Math.PI / 2;
      mesh.position.y = height;
      this.scene.add(mesh);
      return mesh;
    };
    this.ground = [mirror, floor("#070d0a", 0.9, null, 120, 0.001)];
    if (shadow) this.ground.push(floor("#000", 0.9, await loadTexture(this.room.url(shadow)), 8, 0.004));

    this.now = this.pose(views[0]);
    if (!this.calm) { this.now.yaw -= 70; this.now.distance *= 1.25; }
    await this.go(0);
  }

  // On narrow screens the camera steps back so the whole car fits
  pose({ yaw, pitch, distance, target: [x, y, z], inside }) {
    const step = Math.max(1.07, 1.2 / this.camera.aspect);
    return { yaw, pitch, x, y, z, distance: inside ? 0.01 : distance * step, fov: inside ? (this.camera.aspect < 1 ? 92 : 70) : 30 };
  }
  async go(i) {
    const before = this.to;
    this.view = this.media.views[i];
    this.inside = !!this.view.inside;
    this.to = this.pose(this.view);
    // Outside, yaw is where the camera stands. Inside, it is where the camera looks.
    if (this.inside) this.to.yaw = 180 - this.to.yaw + 360 * Math.round((this.now.yaw - 180) / 360);
    if (this.inside) this.to.pitch = -this.to.pitch;
    this.to.yaw = this.now.yaw + ((this.to.yaw - this.now.yaw) % 360 + 540) % 360 - 180;
    if (before && this.calm) this.now = { ...this.to };
    this.move();
  }
  drag(x, y) {
    const scale = this.inside ? this.now.fov / this.room.stage.clientHeight : 0.32;
    const way = this.inside ? 1 : -1;
    this.to.yaw += x * scale * way;
    this.to.pitch = limit(this.to.pitch - y * scale * way, this.inside ? -80 : 1, 80);
    this.swipe = x * scale * way;
    this.move();
  }
  release(key) {
    if (!this.calm && !key) this.to.yaw += limit((this.swipe || 0) * 7, -50, 50);
    this.swipe = 0;
    this.move();
  }
  zoom(by) {
    if (this.inside) this.to.fov = limit(this.to.fov / by, 26, 100);
    else this.to.distance = limit(this.to.distance / by, 3.4, 24);
    this.move();
  }
  reset() { this.go(this.media.views.indexOf(this.view)); }
  step() {
    if (!this.view) return false;
    const moving = this.follow(0.07);
    const { yaw, pitch, distance, x, y, z, fov } = this.now;
    const flat = Math.cos(rad(pitch)) * distance;
    this.camera.position.set(x + Math.sin(rad(yaw)) * flat, y + Math.sin(rad(pitch)) * distance, z + Math.cos(rad(yaw)) * flat);
    this.camera.fov = fov;
    this.camera.lookAt(x, y, z);
    // Outside, the car stands a little above the middle, clear of the buttons
    const { clientWidth: w, clientHeight: h } = this.room.stage;
    const away = Math.min(1, distance / 5);
    this.camera.setViewOffset(w, h, 0, h * 0.045 * away, w, h);
    this.draw();
    if (this.inside) this.room.heading(180 - yaw, ["Ahead", "Right", "Behind", "Left"]);
    else this.room.heading(yaw, ["Front", "Left side", "Rear", "Right side"]);
    return moving;
  }
}
