/* ==========================================
   ABOUT - SCROLL ANIMATION
========================================== */

(function (window, document) {
    "use strict";

    window.AboutScrollAnimation = {
        init: function () {
            const section = document.querySelector("#about");

            if (!section) return;

            const revealElements = section.querySelectorAll(
                "[data-about-reveal]",
            );

            const highlightElements = section.querySelectorAll(
                "[data-about-highlight]",
            );

            const allElements = [...revealElements, ...highlightElements];

            if (!allElements.length) return;

            const revealImmediately = () => {
                allElements.forEach((element) => {
                    element.classList.add("is-visible");
                });
            };

            if (
                window.matchMedia("(prefers-reduced-motion: reduce)").matches ||
                !("IntersectionObserver" in window)
            ) {
                revealImmediately();
                return;
            }

            // Main section elements
            revealElements.forEach((element, index) => {
                element.style.setProperty("--about-delay", `${index * 160}ms`);
            });

            // Individual feature highlights
            highlightElements.forEach((element, index) => {
                element.style.setProperty(
                    "--about-highlight-delay",
                    `${index * 110}ms`,
                );
            });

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
                    rootMargin: "0px 0px -40px 0px",
                },
            );

            allElements.forEach((element) => {
                observer.observe(element);
            });

            // Enable hidden initial states only after observer setup.
            section.classList.add("about-motion-ready");
        },
    };
})(window, document);
