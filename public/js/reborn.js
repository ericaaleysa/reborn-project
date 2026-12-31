/* ReBORN: menu di layar kecil dan slider banner. Tanpa library. */
(function () {
  "use strict";

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // Menu navbar (layar kecil)
  var toggle = document.querySelector("[data-nav-toggle]");
  if (toggle) {
    var menu = document.getElementById(toggle.getAttribute("aria-controls"));
    toggle.addEventListener("click", function () {
      var open = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", open ? "false" : "true");
      menu.classList.toggle("is-open", !open);
    });
  }

  // Slider banner: geser (swipe) di HP, panah dan titik di desktop
  document.querySelectorAll("[data-slider]").forEach(function (slider) {
    var track = slider.querySelector("[data-slider-track]");
    var prev = slider.querySelector("[data-slider-prev]");
    var next = slider.querySelector("[data-slider-next]");
    var dots = slider.querySelectorAll("[data-slider-dot]");
    var slides = track.children;

    function index() {
      return Math.round(track.scrollLeft / track.clientWidth);
    }

    function go(i) {
      i = Math.max(0, Math.min(slides.length - 1, i));
      track.scrollTo({ left: i * track.clientWidth, behavior: reduceMotion ? "auto" : "smooth" });
    }

    function sync() {
      var i = index();
      dots.forEach(function (dot, n) {
        if (n === i) { dot.setAttribute("aria-current", "true"); } else { dot.removeAttribute("aria-current"); }
      });
    }

    if (prev) { prev.addEventListener("click", function () { go(index() - 1); }); }
    if (next) { next.addEventListener("click", function () { go(index() + 1); }); }
    dots.forEach(function (dot) {
      dot.addEventListener("click", function () { go(parseInt(dot.getAttribute("data-slider-dot"), 10)); });
    });

    track.addEventListener("scroll", function () { window.requestAnimationFrame(sync); }, { passive: true });
    track.addEventListener("keydown", function (e) {
      if (e.key === "ArrowLeft") { e.preventDefault(); go(index() - 1); }
      if (e.key === "ArrowRight") { e.preventDefault(); go(index() + 1); }
    });

    sync();
  });
})();
