// On every page: the menu, the header and the booking form. The site also works without this file.
const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
const header = $(".site-header"); // the showroom has none

if (header) {
  // Mobile menu
  const menuButton = $(".menu-button");
  const isOpen = () => menuButton.getAttribute("aria-expanded") === "true";
  function setMenu(open) {
    document.documentElement.classList.toggle("menu-open", open);
    menuButton.setAttribute("aria-expanded", open);
    $("span", menuButton).textContent = open ? "Close" : "Menu";
    [$("main"), $(".site-footer")].forEach((part) => { part.inert = open; });
  }
  menuButton.addEventListener("click", () => setMenu(!isOpen()));
  $("#site-nav").addEventListener("click", () => setMenu(false));
  matchMedia("(min-width: 900px)").addEventListener("change", () => setMenu(false));
  document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape" || !isOpen()) return;
    setMenu(false);
    menuButton.focus();
  });

  // The header steps aside on the way down and comes back on the way up
  let lastY = scrollY;
  function onScroll() {
    header.classList.toggle("moved", scrollY > innerHeight * 0.6);
    // How far down the page, shown as a light along the hills
    header.style.setProperty("--way", scrollY / (document.documentElement.scrollHeight - innerHeight) * 100 + "%");
    if (Math.abs(scrollY - lastY) < 5) return;
    header.classList.toggle("away", scrollY > lastY && scrollY > 120);
    lastY = scrollY;
  }
  addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  // On the homepage the menu marks the part you are in
  const watcher = new IntersectionObserver((entries) => entries.forEach(({ target, isIntersecting }) => {
    const link = $(`.site-nav [href$="#${target.id}"], .site-nav [data-part="${target.id}"]`);
    if (isIntersecting) link.setAttribute("aria-current", "true"); else link.removeAttribute("aria-current");
  }), { rootMargin: "-50% 0px -50% 0px" });
  $$("#roads, main > #showroom, main > #fleet, main > #renting").forEach((part) => watcher.observe(part));
}

// Booking form: readable dates, a return that follows the pickup, plus and minus for people
const dateText = new Intl.DateTimeFormat("en-GB", { weekday: "short", day: "numeric", month: "short" });
$$("[data-trip-form]").forEach((form) => {
  const { pickup_date: pickup, return_date: back, people } = form.elements;
  let length = back.valueAsNumber - pickup.valueAsNumber;
  function sync() {
    back.min = pickup.value;
    // Moving the pickup past the return moves the return too, so the trip keeps its length
    if (back.valueAsNumber <= pickup.valueAsNumber && length > 0) back.valueAsNumber = pickup.valueAsNumber + length;
    [pickup, back].forEach((input) => {
      input.parentElement.classList.toggle("pretty", input.value !== "");
      input.nextElementSibling.textContent = input.value ? dateText.format(new Date(input.value + "T00:00")) : "";
    });
  }
  back.addEventListener("change", () => { length = back.valueAsNumber - pickup.valueAsNumber; });
  [pickup, back].forEach((input) => {
    input.addEventListener("change", sync);
    input.addEventListener("click", () => { try { input.showPicker(); } catch { /* the browser opens its own */ } });
  });
  $$("[data-step]", form).forEach((button) => button.addEventListener("click", () => {
    if (button.dataset.step > 0) people.stepUp(); else people.stepDown();
  }));
  addEventListener("pageshow", sync);
  sync();
});

// Links that fill in the Driving choice on their way to the form
$$("[data-driver]").forEach((link) => link.addEventListener("click", () => {
  $("#search").elements.driver.value = link.dataset.driver;
}));

// The mobile booking bar on a vehicle page hides while the date form is on screen
const bookBar = $(".book-bar");
if (bookBar) new IntersectionObserver(([entry]) => bookBar.classList.toggle("away", entry.isIntersecting)).observe($("#dates"));
