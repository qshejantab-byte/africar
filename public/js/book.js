// The booking form. The slip adds up the extras while you choose, and the server adds them up again when you send.
const form = document.querySelector("[data-book]");
const slip = document.querySelector(".price-lines");
const money = (amount) => "$" + amount.toLocaleString("en-US", { minimumFractionDigits: amount % 1 ? 2 : 0 });

if (form) {
  const days = Number(slip.dataset.days);
  const fixed = slip.dataset.fixed; // the car for all days, empty when AFRICAR makes the price
  const total = slip.querySelector(".price-total");
  const vat = slip.querySelector("[data-vat]"); // not there when AFRICAR makes the price

  function addUp() {
    slip.querySelectorAll("[data-extra]").forEach((line) => line.remove());
    let sum = Number(fixed);
    form.querySelectorAll("input[data-price]:checked").forEach(({ dataset }) => {
      const perDay = dataset.per === "day";
      const amount = dataset.price * (perDay ? days : 1);
      const line = document.createElement("div");
      line.dataset.extra = "";
      line.innerHTML = "<dt><small></small></dt><dd></dd>";
      line.firstChild.prepend(dataset.name);
      line.querySelector("small").textContent = money(Number(dataset.price)) + (perDay ? ` x ${days} day${days > 1 ? "s" : ""}` : ", once");
      line.lastChild.textContent = money(amount);
      (vat ?? total).before(line);
      sum += amount;
    });
    if (!fixed) return;
    const tax = Math.round(sum * vat.dataset.vat) / 100;
    vat.lastElementChild.textContent = money(tax);
    total.lastElementChild.textContent = form.querySelector(".book-total strong").textContent = money(sum + tax);
  }
  // From here on this script writes the lines of the extras
  [...slip.querySelectorAll("div:not(.price-total, [data-vat])")].slice(fixed ? 1 : 0).forEach((line) => { line.dataset.extra = ""; });
  form.addEventListener("change", addUp);
  addEventListener("pageshow", () => {
    addUp();
    form.querySelector(".book-send .button").disabled = false; // also after the back button
  });
  form.addEventListener("submit", () => {
    const button = form.querySelector(".book-send .button");
    button.disabled = true;
    button.textContent = "Sending";
  });
  form.querySelector(".book-errors")?.focus();
}
