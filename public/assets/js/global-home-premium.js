(() => {
  "use strict";

  const quickQuote = document.getElementById("gieHomeQuickQuote");
  const quickTrigger = document.getElementById("gieHomeQuoteTrigger");

  if (quickQuote) {
    quickQuote.addEventListener("submit", (event) => {
      event.preventDefault();

      if (!quickQuote.checkValidity()) {
        quickQuote.reportValidity();
        return;
      }

      const destination = quickQuote.elements.destination?.value?.trim() || "";
      const weight = quickQuote.elements.weight?.value?.trim() || "";
      const category = quickQuote.elements.category?.value?.trim() || "";

      const inquiryForm = document.getElementById("gieInquiryForm");

      if (inquiryForm) {
        const destinationField = inquiryForm.querySelector('[name="destination"]');
        const messageField = inquiryForm.querySelector('[name="txtTMessage"]');

        if (destinationField && !destinationField.value.trim()) {
          destinationField.value = destination;
        }

        if (messageField && !messageField.value.trim()) {
          messageField.value =
            `Please share international courier charges for ${category || "my shipment"} ` +
            `weighing approximately ${weight} to ${destination}.`;
        }
      }

      quickTrigger?.click();
    });
  }

  const trackingForm = document.getElementById("gieHomeTrackingForm");
  const trackingMessage = document.getElementById("gieHomeTrackingMessage");

  if (trackingForm) {
    trackingForm.addEventListener("submit", (event) => {
      event.preventDefault();

      const awb = trackingForm.elements.awbno?.value?.trim() || "";

      if (!awb) {
        if (trackingMessage) {
          trackingMessage.textContent = "Please enter your airway bill or tracking number.";
        }
        trackingForm.elements.awbno?.focus();
        return;
      }

      const trackingUrl =
        "https://www.globalindiaexpress.com/Tracking.aspx?awbno=" +
        encodeURIComponent(awb);

      window.location.href = trackingUrl;
    });
  }

  document.querySelectorAll(".gie-home-faq-item button").forEach((button) => {
    button.addEventListener("click", () => {
      const item = button.closest(".gie-home-faq-item");
      const answer = item?.querySelector(".gie-home-faq-answer");
      const isOpen = button.getAttribute("aria-expanded") === "true";

      document.querySelectorAll(".gie-home-faq-item button").forEach((other) => {
        other.setAttribute("aria-expanded", "false");
      });

      document.querySelectorAll(".gie-home-faq-answer").forEach((other) => {
        other.classList.remove("is-open");
      });

      if (!isOpen) {
        button.setAttribute("aria-expanded", "true");
        answer?.classList.add("is-open");
      }
    });
  });
})();



(() => {
  const heroSlider = document.getElementById("gieHeroSlider");
  if (!heroSlider) return;

  const slides = Array.from(heroSlider.querySelectorAll("[data-slide]"));
  const dots = Array.from(heroSlider.querySelectorAll("[data-hero-dot]"));
  const prevBtn = heroSlider.querySelector("[data-hero-prev]");
  const nextBtn = heroSlider.querySelector("[data-hero-next]");
  const progress = heroSlider.querySelector(".gie-home-clean-progress");

  if (slides.length < 2) return;

  let current = 0;
  let timer = null;
  let animating = false;
  const autoplayDelay = 5400;
  const transitionDuration = 800;

  const restartProgress = () => {
    if (!progress) return;
    progress.classList.remove("is-running");
    void progress.offsetWidth;
    progress.classList.add("is-running");
  };

  const updateDots = () => {
    dots.forEach((dot, index) => {
      const active = index === current;
      dot.classList.toggle("is-active", active);
      dot.setAttribute("aria-current", active ? "true" : "false");
    });
  };

  const stopAutoplay = () => {
    if (timer !== null) {
      window.clearTimeout(timer);
      timer = null;
    }
  };

  const scheduleNext = () => {
    stopAutoplay();
    timer = window.setTimeout(() => goTo(current + 1, 1), autoplayDelay);
  };

  const goTo = (rawIndex, direction = 1) => {
    if (animating) return;

    const nextIndex = (rawIndex + slides.length) % slides.length;
    if (nextIndex === current) {
      restartProgress();
      scheduleNext();
      return;
    }

    animating = true;
    stopAutoplay();

    const currentSlide = slides[current];
    const nextSlide = slides[nextIndex];
    const enteringClass = direction > 0 ? "is-after" : "is-before";
    const leavingClass = direction > 0 ? "is-before" : "is-after";

    nextSlide.classList.remove("is-active", "is-before", "is-after");
    nextSlide.classList.add(enteringClass);
    nextSlide.setAttribute("aria-hidden", "false");

    void nextSlide.offsetWidth;

    currentSlide.classList.remove("is-active", "is-before", "is-after");
    currentSlide.classList.add(leavingClass);

    nextSlide.classList.remove(enteringClass);
    nextSlide.classList.add("is-active");

    current = nextIndex;
    updateDots();
    restartProgress();

    window.setTimeout(() => {
      slides.forEach((slide, index) => {
        if (index !== current) {
          slide.setAttribute("aria-hidden", "true");
        }
      });
      animating = false;
      scheduleNext();
    }, transitionDuration);
  };

  nextBtn?.addEventListener("click", () => goTo(current + 1, 1));
  prevBtn?.addEventListener("click", () => goTo(current - 1, -1));

  dots.forEach((dot, index) => {
    dot.addEventListener("click", () => {
      const direction = index >= current ? 1 : -1;
      goTo(index, direction);
    });
  });

  document.addEventListener("visibilitychange", () => {
    if (document.hidden) {
      stopAutoplay();
      progress?.classList.remove("is-running");
    } else {
      restartProgress();
      scheduleNext();
    }
  });

  slides.forEach((slide, index) => {
    slide.classList.remove("is-before", "is-after");
    slide.classList.add(index === 0 ? "is-active" : "is-after");
    slide.setAttribute("aria-hidden", index === 0 ? "false" : "true");
  });

  updateDots();
  restartProgress();
  scheduleNext();
})();
