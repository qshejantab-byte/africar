// The 360° showroom. This file runs the room: modes, viewpoints, hotspots, buttons, dragging and zooming.
// What a mode looks like is in showroom/flat.js (pictures) and showroom/deep.js (WebGL).
import { Spin, Photos } from "africar/flat";

const $ = (selector) => document.querySelector(selector);
const $$ = (selector) => [...document.querySelectorAll(selector)];
const { media, base } = JSON.parse($("#showroom-media").textContent);
const stage = $(".stage");
const spotLayer = $(".spots");
const controls = $(".controls");
const viewList = $(".views");
const note = $(".spot-note");
const strip = $(".heading");
const load = $(".load");
const status = $(".status");
const filmBar = $(".film-bar");
const motionButton = $("[data-do=motion]");

const modes = {
  exterior: async () => Spin,
  interior: async () => (await import("africar/deep")).Interior,
  video: async () => (await import("africar/deep")).Film,
  model: async () => (await import("africar/deep")).Model,
  photos: async () => Photos,
};

let mode;
let view;      // the open mode
let visit = 0; // counts openings, so a slow one cannot replace a newer one
let spotButtons = [];

// What a mode may ask from the room
const room = {
  stage,
  calm: matchMedia("(prefers-reduced-motion: reduce)").matches,
  url: (path) => `${base}/${path}`,

  progress(part) {
    load.style.setProperty("--part", part);
    load.classList.toggle("on", part < 1);
  },
  notice(text) { $(".notice").textContent = text || ""; },
  say(text) {
    status.textContent = text;
    status.classList.add("on");
    clearTimeout(room.saying);
    room.saying = setTimeout(() => status.classList.remove("on"), 5000);
  },
  fail() {
    room.progress(1);
    $(".failed").hidden = false;
    controls.hidden = strip.hidden = true;
  },

  // The strip under the car says which side you see. Degrees, and the names at 0, 90, 180 and 270.
  heading(degrees, names) {
    [...strip.children].forEach((word, i) => {
      const away = ((i * 90 - degrees) % 360 + 540) % 360 - 180;
      if (word.textContent !== names[i]) word.textContent = names[i];
      word.style.setProperty("--x", away / 90);
      word.style.opacity = Math.max(0, 1 - Math.abs(away) / 110);
    });
    strip.style.setProperty("--turn", degrees / 90);
  },

  spots(list) {
    note.hidden = true;
    spotButtons = list.map((spot) => {
      const button = document.createElement("button");
      button.type = "button";
      button.className = spot.text ? "spot" : "spot spot-go";
      button.hidden = true;
      button.innerHTML = '<i aria-hidden="true"></i><span></span>';
      button.lastChild.textContent = spot.name;
      button.addEventListener("click", () => {
        if (spot.mode) open(spot.mode, spot.view);
        else if (spot.view) show(Object.keys(media[mode]).indexOf(spot.view));
        else tell(spot, button);
      });
      return button;
    });
    spotLayer.replaceChildren(...spotButtons);
  },
  place(i, point) {
    const button = spotButtons[i];
    if (!button) return;
    // A spot behind the title or the controls is hard to press, so it waits until it is in the clear
    button.hidden = !point || point[1] < 100 || point[1] > $(".room-end").offsetTop - 20;
    if (!button.hidden) button.style.transform = `translate(${point[0].toFixed(1)}px, ${point[1].toFixed(1)}px)`;
  },

  film(video) {
    filmBar.hidden = !video;
    if (!video) return;
    const [play, time] = filmBar.children;
    play.disabled = time.disabled = true;
    const sync = () => {
      play.classList.toggle("playing", !video.paused);
      play.setAttribute("aria-label", video.paused ? "Play" : "Pause");
    };
    play.onclick = () => video.paused ? video.play() : video.pause();
    time.oninput = () => { video.currentTime = time.value / 1000 * video.duration; };
    video.addEventListener("loadeddata", () => { play.disabled = time.disabled = false; sync(); });
    video.addEventListener("play", sync);
    video.addEventListener("pause", sync);
    video.addEventListener("timeupdate", () => {
      time.value = video.currentTime / video.duration * 1000;
      time.setAttribute("aria-valuetext", `${Math.round(video.currentTime)} of ${Math.round(video.duration)} seconds`);
    });
    sync();
  },
  show: (i) => show(i),
};

function tell(spot, button) {
  note.hidden = false;
  note.querySelector("h2").textContent = spot.name;
  note.querySelector("p").textContent = spot.text;
  const close = note.querySelector("button");
  close.onclick = () => { note.hidden = true; button.focus(); };
  close.focus();
}

// Viewpoints of the open mode
async function show(i) {
  note.hidden = true;
  const now = visit;
  [...viewList.children].forEach((button, n) => button.setAttribute("aria-pressed", n === i));
  viewList.children[i].scrollIntoView({ block: "nearest", inline: "center", behavior: room.calm ? "auto" : "smooth" });
  try {
    await view.go(i);
  } catch {
    if (now === visit) room.say("This view did not load. Check your connection and try again.");
  }
}

async function open(name, at) {
  if (!modes[name]) name = Object.keys(modes).find((one) => media[one]) || "photos";
  const now = ++visit;
  const inwards = name === "interior" || name === "video";
  mode = name;
  history.replaceState(null, "", `#${name}`);
  stage.dataset.way = inwards ? "in" : "out";
  stage.classList.add("changing");
  $$("[data-mode]").forEach((button) => button.setAttribute("aria-pressed", button.dataset.mode === name));
  $$(".room-message").forEach((panel) => { panel.hidden = true; });
  if (view && !room.calm) await new Promise((ready) => setTimeout(ready, 320));
  if (now !== visit) return;

  // Empty the room
  view?.close();
  view = null;
  stage.replaceChildren();
  viewList.replaceChildren();
  room.spots([]);
  room.film(null);
  room.notice(media[name]?.notice);
  document.body.dataset.open = name;
  const missing = !media[name];
  viewList.hidden = true;
  controls.hidden = missing;
  strip.hidden = missing || name === "photos";
  motionButton.hidden = !inwards || !("DeviceOrientationEvent" in window) || !matchMedia("(pointer: coarse)").matches;
  motionButton.setAttribute("aria-pressed", "false");
  if (missing) {
    room.progress(1);
    $(`.missing[data-for="${name}"]`).hidden = false;
    return;
  }

  room.progress(0.02);
  try {
    const Mode = await modes[name]();
    if (now !== visit) return;
    view = new Mode(room, media[name]);
    await view.open(at);
    if (now !== visit) return;
  } catch (error) {
    if (now !== visit) return;
    console.warn(error.message || `The ${name} files did not load`);
    view?.close();
    view = null;
    room.film(null);
    room.fail();
    return;
  }
  if (name === "photos" || name === "model") room.progress(1);
  const first = name === "interior" ? Math.max(0, Object.keys(media.interior).indexOf(at)) : 0;
  viewList.replaceChildren(...view.views.map((label, i) => {
    const button = document.createElement("button");
    button.type = "button";
    button.textContent = label;
    button.setAttribute("aria-pressed", i === first);
    button.addEventListener("click", () => show(i));
    return button;
  }));
  viewList.hidden = view.views.length < 2;
  stage.classList.remove("changing");
}

$$("[data-mode]").forEach((button) => button.addEventListener("click", () => open(button.dataset.mode)));
$("[data-retry]").addEventListener("click", () => open(mode));
addEventListener("hashchange", () => open(location.hash.slice(1)));

// Buttons and keys do the same things
const actions = {
  closer: () => view?.zoom(1.3),
  further: () => view?.zoom(1 / 1.3),
  reset: () => view?.reset(),
  full: () => document.fullscreenElement ? document.exitFullscreen() : document.documentElement.requestFullscreen(),
  async motion() {
    const problem = await view.followDevice().catch(() => "Motion could not be switched on. You can still drag to look around.");
    if (problem) room.say(problem);
    motionButton.setAttribute("aria-pressed", !!view.sensor);
  },
};
$$("[data-do]").forEach((button) => button.addEventListener("click", () => actions[button.dataset.do]()));
const fullButton = $("[data-do=full]");
fullButton.hidden = !document.fullscreenEnabled;
document.addEventListener("fullscreenchange", () => {
  const full = !!document.fullscreenElement;
  fullButton.setAttribute("aria-label", full ? "Leave full screen" : "Full screen");
  fullButton.title = fullButton.ariaLabel;
});

const keys = { ArrowLeft: [60, 0], ArrowRight: [-60, 0], ArrowUp: [0, 40], ArrowDown: [0, -40], "+": "closer", "=": "closer", "-": "further", 0: "reset", f: "full" };
document.addEventListener("keydown", (event) => {
  if (event.key === "Escape" && !note.hidden) note.querySelector("button").click();
  const key = keys[event.key];
  if (!key || !view || event.ctrlKey || event.metaKey || event.altKey || event.target.closest("input, select, dialog")) return;
  event.preventDefault();
  if (typeof key === "string") return actions[key]();
  moved();
  view.drag(...key);
  view.release(true);
});

// Dragging with a mouse or finger, and pinching with two fingers
const fingers = new Map();
const moved = () => document.body.classList.add("moved");
const spread = () => {
  const [a, b] = [...fingers.values()];
  return Math.hypot(a.x - b.x, a.y - b.y);
};
function hold(event) {
  if (event.button) return;
  const { clientX: x, clientY: y } = event;
  fingers.set(event.pointerId, { x, y, from: [x, y] });
  if (event.currentTarget === stage) stage.setPointerCapture(event.pointerId);
  stage.classList.add("held");
}
function drag(event) {
  const finger = fingers.get(event.pointerId);
  if (!finger || !view) return;
  // A drag can start on a hotspot. Until the finger has really moved it may still be a tap on it.
  if (!stage.hasPointerCapture(event.pointerId)) {
    if (Math.hypot(event.clientX - finger.from[0], event.clientY - finger.from[1]) < 8) return;
    stage.setPointerCapture(event.pointerId);
  }
  moved();
  const before = fingers.size === 2 && spread();
  const [x, y] = [event.clientX - finger.x, event.clientY - finger.y];
  Object.assign(finger, { x: event.clientX, y: event.clientY });
  if (before) view.zoom(spread() / before);
  else view.drag(x, y);
}
function letGo(event) {
  if (!fingers.delete(event.pointerId) || fingers.size) return;
  stage.classList.remove("held");
  view?.release();
}
[stage, spotLayer].forEach((layer) => {
  layer.addEventListener("pointerdown", hold);
  layer.addEventListener("pointermove", drag);
  layer.addEventListener("pointerup", letGo);
  layer.addEventListener("pointercancel", letGo);
});
stage.addEventListener("wheel", (event) => {
  event.preventDefault();
  const turn = Math.max(-100, Math.min(100, event.deltaY));
  view?.zoom(Math.exp(-turn / 500), event.clientX / innerWidth, event.clientY / innerHeight);
}, { passive: false });
new ResizeObserver(() => view?.resize()).observe(stage);

// The booking panel slides in over the showroom
const booking = $("dialog");
$("[data-booking]").addEventListener("click", (event) => {
  event.preventDefault();
  booking.showModal();
});
booking.addEventListener("click", (event) => {
  if (event.target === booking || event.target.closest("[data-close]")) booking.close();
});

open(location.hash.slice(1));
