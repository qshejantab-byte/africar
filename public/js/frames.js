// A film made of numbered pictures: folder/width/00.webp, folder/width/01.webp and so on.
// It first loads a few pictures spread over the whole film, then fills the gaps. Until then the nearest one is shown.
// While the film moves it uses pictures of at most 1600 pixels, which stay smooth. When it stops it gets that one picture in full size.
export class Frames {
  constructor(folder, widths, count, { need, first = 0, digits = 2, onLoad = () => {} }) {
    Object.assign(this, { folder, widths, count, digits, onLoad });
    this.width = widths.find((width) => width >= need * 0.8 || width === 1600) || widths.at(-1);
    this.pictures = [];
    this.loaded = 0;
    const order = [first];
    for (let step = 16; step >= 1; step /= 2) {
      for (let i = 0; i < count; i += step) if (!order.includes(i)) order.push(i);
    }
    this.order = order;
  }

  // Ready with the first picture. When one is missing it tries the next, and gives up after three.
  async load() {
    await this.#next().catch(() => this.#next()).catch(() => this.#next());
    for (let i = 0; i < 6; i++) this.#chain();
  }

  stop() {
    this.order = [];
    clearTimeout(this.waiting);
  }

  // The film stands still at picture i, and "need" pixels would fill the screen
  still(i, need) {
    clearTimeout(this.waiting);
    const width = this.widths.find((one) => one >= need * 0.9) || this.widths.at(-1);
    if (width <= this.width || (this.sharp?.i === i && this.sharp.width >= width)) return;
    this.waiting = setTimeout(async () => {
      const picture = await this.#get(width, i).catch(() => null);
      if (!picture) return;
      this.sharp = { i, width, picture };
      this.onLoad(this.loaded / this.count);
    }, 120);
  }

  nearest(i) {
    i = Math.round(i);
    if (this.sharp?.i === i) return this.sharp.picture;
    for (let d = 0; d < this.count; d++) {
      const picture = this.pictures[i - d] || this.pictures[i + d];
      if (picture) return picture;
    }
  }

  async #chain() {
    while (this.order.length) await this.#next().catch(() => {});
  }

  async #next() {
    const i = this.order.shift();
    try {
      this.pictures[i] = await this.#get(this.width, i);
    } finally {
      this.loaded++; // a missing picture also counts, or the progress line would never finish
      this.onLoad(this.loaded / this.count);
    }
  }

  async #get(width, i) {
    const picture = new Image();
    picture.src = `${this.folder}/${width}/${String(i).padStart(this.digits, "0")}.webp`;
    await picture.decode();
    return picture;
  }
}
