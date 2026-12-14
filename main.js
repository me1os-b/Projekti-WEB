document.addEventListener("DOMContentLoaded", function () {
  var yearElement = document.getElementById("year");
  if (yearElement) {
    yearElement.textContent = new Date().getFullYear();
  }

  initPasswordToggles();
  initSlider();
});

function initPasswordToggles() {
  var buttons = document.querySelectorAll(".toggle-password");
  Array.prototype.forEach.call(buttons, function (button) {
    button.addEventListener("click", function () {
      var input = document.getElementById(button.getAttribute("data-target"));
      if (!input) {
        return;
      }
      var isVisible = input.type === "text";
      input.type = isVisible ? "password" : "text";
      button.textContent = isVisible ? "Show" : "Hide";
    });
  });
}

function initSlider() {
  var slider = document.getElementById("slider");
  if (!slider) {
    return;
  }

  var track = slider.querySelector(".slider__track");
  var slides = slider.querySelectorAll(".slide");
  var dots = slider.querySelectorAll(".slider__dot");
  var prev = slider.querySelector(".slider__btn--prev");
  var next = slider.querySelector(".slider__btn--next");
  var count = slides.length;
  var index = 0;

  function show(i) {
    index = (i + count) % count; // loops around
    track.style.transform = "translateX(-" + index * 100 + "%)";
    for (var n = 0; n < count; n++) {
      if (n === index) {
        dots[n].setAttribute("aria-current", "true");
      } else {
        dots[n].removeAttribute("aria-current");
      }
      slides[n].inert = n !== index;
    }
  }

  if (prev) {
    prev.addEventListener("click", function () {
      show(index - 1);
    });
  }
  if (next) {
    next.addEventListener("click", function () {
      show(index + 1);
    });
  }
  for (var d = 0; d < dots.length; d++) {
    (function (n) {
      dots[n].addEventListener("click", function () {
        show(n);
      });
    })(d);
  }

  slider.addEventListener("keydown", function (e) {
    if (e.key === "ArrowLeft") show(index - 1);
    if (e.key === "ArrowRight") show(index + 1);
  });

  // swipe on touch screens
  var startX = null;
  slider.addEventListener(
    "touchstart",
    function (e) {
      startX = e.touches[0].clientX;
    },
    { passive: true },
  );
  slider.addEventListener("touchend", function (e) {
    if (startX === null) return;
    var dx = e.changedTouches[0].clientX - startX;
    if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
    startX = null;
  });

  show(0);
}
