/* ==========================================
   EXPERIENCE - PATH ANIMATION
========================================== */

(function (window, document) {
    "use strict";

    window.ExperiencePathAnimation = {
        init: function () {
            const section = document.querySelector("#experience");

            if (!section) return;

            const path = section.querySelector(".experience-path-progress");

            if (!path) return;

            const reducedMotion = window.matchMedia(
                "(prefers-reduced-motion: reduce)",
            );

            if (reducedMotion.matches) return;

            if (!("IntersectionObserver" in window)) return;

            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            path.classList.remove("experience-path-paused");
                        } else {
                            path.classList.add("experience-path-paused");
                        }
                    });
                },
                {
                    threshold: 0,
                },
            );

            observer.observe(section);

            reducedMotion.addEventListener?.("change", (event) => {
                if (event.matches) {
                    path.classList.add("experience-path-paused");
                } else {
                    path.classList.remove("experience-path-paused");
                }
            });
        },
    };
})(window, document);
