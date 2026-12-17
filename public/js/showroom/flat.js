// The showroom modes that need no 3D: the turning exterior and the photos.
import { Frames } from "africar/frames";

const limit = (n, low, high) => Math.min(high, Math.max(low, n));

// Shared by every mode: draw again only while something moves.
export class View {
  constructor(room, media) {
    this.room = room;
    this.media = media;
    this.calm = room.calm;
  }
  move() {
    if (this.timer || this.closed) return;
    this.timer = requestAnimationFrame(() => {
      this.timer = 0;
      if (this.step()) this.move();
    });
  }
  release() {}
  close() {
    this.closed = true;
    cancelAnimationFrame(this.timer);
  }
}

// Exterior 360°: a full circle of photos. Dragging walks around the car.
export class Spin extends View {
  async open() {
    const { rings, start, spots, count } = this.media;
    this.views = rings.map((ring) => ring.name);
    this.canvas = this.room.stage.appendChild(document.createElement("canvas"));
    this.pen = this.canvas.getContext("2d");
    this.at = this.calm ? start : start - count * 0.2;
    this.to = start;
    this.scale = this.toScale = 1;
    this.focus = [0.5, 0.5];  // where we want to look
    this.middle = [0.5, 0.5]; // where we look now
    this.spin = 0;
    this.room.spots(spots || []);
    this.resize();
    await this.go(0);
  }

  async go(i) {
    const { rings, count, widths } = this.media;
    const frames = new Frames(this.room.url(rings[i].path), widths, count, {
      need: this.canvas.width,
      first: Math.round((this.at % count + count) % count),
      onLoad: (part) => {
        if (this.frames !== frames) return;
        this.room.progress(part);
        this.move();
      },
    });
    await frames.load();
    if (this.closed) return frames.stop();
    this.frames?.stop();
    this.frames = frames;
    this.ring = i;
    this.room.progress(frames.loaded / count);
    this.move();
  }

  drag(x, y) {
    const step = -x / this.room.stage.clientWidth * this.media.count * 0.75;
    this.to += step;
    this.spin = step;
    // Up and down only matters when zoomed in
    if (this.toScale > 1) this.focus[1] = limit(this.focus[1] - y / this.canvas.clientHeight / this.scale, 0.1, 0.9);
    this.move();
  }
  release(key) {
    if (!this.calm && !key) this.to += limit(this.spin * 7, -9, 9);
    this.spin = 0;
    this.move();
  }
  zoom(by, x = 0.5, y = 0.5) {
    const before = this.toScale;
    this.toScale = limit(before * by, 1, 3.2);
    // Zoom towards the pointer, and come back to the middle on the way out
    const pull = this.toScale > before ? 1 - before / this.toScale : 0;
    this.focus = this.toScale === 1 ? [0.5, 0.5] : [this.focus[0] + (x - 0.5) * pull / before, this.focus[1] + (y - 0.5) * pull / before].map((n) => limit(n, 0.1, 0.9));
    this.move();
  }
  reset() {
    const { count, start } = this.media;
    this.to = Math.round((this.at - start) / count) * count + start;
    this.toScale = 1;
    this.focus = [0.5, 0.5];
    this.move();
  }

  resize() {
    const ratio = Math.min(devicePixelRatio, 2);
    this.canvas.width = this.canvas.clientWidth * ratio;
    this.canvas.height = this.canvas.clientHeight * ratio;
    this.move();
  }

  step() {
    const { count } = this.media;
    const speed = this.calm ? 1 : 0.14;
    this.at += (this.to - this.at) * speed;
    this.scale += (this.toScale - this.scale) * speed;
    this.middle = this.middle.map((n, i) => n + (this.focus[i] - n) * speed);
    const frame = (Math.round(this.at) % count + count) % count;
    const picture = this.frames?.nearest(frame);
    if (!picture) return false;

    // The whole car always fits. On tall screens the picture is a little wider than the screen.
    const { width, height } = this.canvas;
    const fit = Math.min(width * 1.08 / picture.width, height * 0.86 / picture.height) * this.scale;
    const w = picture.width * fit;
    const h = picture.height * fit;
    const left = width / 2 - this.middle[0] * w;
    const top = height * 0.49 - this.middle[1] * h;
    this.pen.clearRect(0, 0, width, height);
    this.pen.drawImage(picture, left, top, w, h);
    // The edges of the picture melt into the dark room
    this.pen.globalCompositeOperation = "destination-in";
    this.fade(left, 0, left + w, 0, 0.16);
    this.fade(0, top, 0, top + h, 0.12);
    this.pen.globalCompositeOperation = "source-over";

    this.room.heading(this.at / count * 360, ["Front", "Left side", "Rear", "Right side"]);
    const ratio = width / this.canvas.clientWidth;
    (this.media.spots || []).forEach((spot, i) => {
      const place = spot.ring === this.ring && between(spot.at, frame, count);
      this.room.place(i, place && [(left + place[0] * w) / ratio, (top + place[1] * h) / ratio]);
    });
    const moving = Math.abs(this.to - this.at) > 0.02 || Math.abs(this.toScale - this.scale) > 0.002 || Math.abs(this.focus[1] - this.middle[1]) > 0.001;
    if (!moving) this.frames.still(frame, w);
    return moving;
  }

  fade(x1, y1, x2, y2, edge) {
    const shade = this.pen.createLinearGradient(x1, y1, x2, y2);
    [[0, "#0000"], [edge, "#000"], [1 - edge, "#000"], [1, "#0000"]].forEach((stop) => shade.addColorStop(...stop));
    this.pen.fillStyle = shade;
    this.pen.fillRect(0, 0, this.canvas.width, this.canvas.height);
  }

  close() {
    super.close();
    this.frames?.stop();
  }
}

// Where a spot is in this photo, worked out from the photos in which its place is known
function between(at, frame, count) {
  const known = Object.keys(at).map(Number).sort((a, b) => a - b);
  for (const f of [frame, frame - count, frame + count]) {
    const next = known.findIndex((k) => k >= f);
    if (next === -1 || f < known[0]) continue;
    const [a, b] = [known[Math.max(0, next - 1)], known[next]];
    const part = a === b ? 0 : (f - a) / (b - a);
    return at[a].map((n, i) => n + (at[b][i] - n) * part);
  }
}

// Photos: one at a time. Drag to the next one, zoom in to look closer.
export class Photos extends View {
  async open() {
    this.views = this.media.length > 1 ? this.media.map((photo, i) => `Photo ${i + 1}`) : [];
    this.room.spots([]);
    this.frame = this.room.stage.appendChild(document.createElement("div"));
    this.frame.className = "stage-photos";
    await this.go(0);
  }

  async go(i) {
    const photo = this.media[i];
    const image = new Image();
    image.alt = photo.name;
    image.draggable = false;
    image.sizes = "100vw";
    image.srcset = photo.widths.map((w) => `${this.room.url(photo.file)}-${w}.webp ${w}w`).join(", ");
    await image.decode();
    if (this.closed) return;
    const old = this.frame.lastElementChild;
    old?.classList.add("leaving");
    if (old) setTimeout(() => old.remove(), this.calm ? 0 : 600);
    this.frame.append(image);
    this.image = image;
    this.now = i;
    this.room.notice(photo.notice);
    this.reset();
  }

  drag(x, y) {
    this.x += x;
    if (this.scale > 1) this.y += y;
    this.move();
  }
  release() {
    if (this.scale > 1) return;
    const step = Math.abs(this.x) > 60 ? -Math.sign(this.x) : 0;
    if (step && this.media.length > 1) this.room.show((this.now + step + this.media.length) % this.media.length);
    else this.reset();
  }
  zoom(by) {
    this.scale = limit(this.scale * by, 1, 3);
    if (this.scale === 1) this.x = this.y = 0;
    this.move();
  }
  reset() {
    this.x = this.y = 0;
    this.scale = 1;
    this.move();
  }
  resize() {}
  step() {
    const w = this.image.clientWidth * (this.scale - 1) / 2;
    const h = this.image.clientHeight * (this.scale - 1) / 2;
    if (this.scale > 1) [this.x, this.y] = [limit(this.x, -w, w), limit(this.y, -h, h)];
    this.image.style.transform = `translate(${this.x}px, ${this.y}px) scale(${this.scale})`;
    return false;
  }
}
