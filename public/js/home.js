// Homepage: the fleet row. The hero, the roads and the showroom section are plain pictures and need no script.
// Visitors who prefer less motion or save data get no sliding (see "motion" in layout.blade.php).

const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
const motion = document.documentElement.classList.contains("motion");
const clamp = (n) => Math.min(1, Math.max(0, n));

// The fleet: a sideways row. The name and the car travel at different speeds.
const track = $("[data-fleet]");
const cars = [...track.children];
const links = $$("[data-car]");
const middle = (car) => car.offsetLeft + car.offsetWidth / 2 - track.clientWidth / 2;
let current = 0;
function go(i) {
  const car = cars[(i + cars.length) % cars.length];
  track.scrollTo({ left: middle(car), behavior: motion ? "smooth" : "auto" });
}
function update() {
  const offsets = cars.map((car) => (middle(car) - track.scrollLeft) / car.offsetWidth);
  current = offsets.reduce((best, offset, i) => Math.abs(offset) < Math.abs(offsets[best]) ? i : best, 0);
  links.forEach((link, i) => i === current ? link.setAttribute("aria-current", "true") : link.removeAttribute("aria-current"));
  if (!motion) return;
  cars.forEach((car, i) => {
    car.style.setProperty("--off", Math.min(1, Math.max(-1, offsets[i])));
    car.style.setProperty("--near", clamp(1 - Math.abs(offsets[i]) * 1.8));
  });
}
links.forEach((link, i) => link.addEventListener("click", (event) => {
  event.preventDefault();
  go(i);
  track.scrollIntoView({ block: "center", behavior: motion ? "smooth" : "auto" });
}));
$$("[data-move]").forEach((button) => button.addEventListener("click", () => go(current + Number(button.dataset.move))));
track.addEventListener("scroll", () => requestAnimationFrame(update), { passive: true });
update();
