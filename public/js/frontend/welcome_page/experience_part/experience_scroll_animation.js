/* ==========================================
   EXPERIENCE - SCROLL REVEAL
========================================== */

(function (window, document) {
    "use strict";

    window.ExperienceScrollAnimation = {
        init: function () {
            const section = document.querySelector("#experience");

            if (!section) return;

            const elements = section.querySelectorAll(
                "[data-experience-reveal]",
            );

            if (!elements.length) return;

            if (
                window.matchMedia("(prefers-reduced-motion: reduce)").matches ||
                !("IntersectionObserver" in window)
            ) {
                elements.forEach((element) => {
                    element.classList.add("is-visible");
                });

                return;
            }

            elements.forEach((element, index) => {
                element.style.setProperty(
                    "--experience-delay",
                    `${index * 130}ms`,
                );
            });

            section.classList.add("experience-motion-ready");

            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;

                        entry.target.classList.add("is-visible");

                        observer.unobserve(entry.target);
                    });
                },
                {
                    threshold: 0.15,
                    rootMargin: "0px 0px -45px 0px",
                },
            );

            elements.forEach((element) => {
                observer.observe(element);
            });
        },
    };
})(window, document);
