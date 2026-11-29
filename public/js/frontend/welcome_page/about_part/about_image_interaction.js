/* ==========================================
   ABOUT - IMAGE INTERACTION
========================================== */

(function (window, document) {
    "use strict";

    window.AboutImageInteraction = {
        init: function () {
            const section = document.querySelector("#about");

            if (!section) return;

            const visual = section.querySelector(".about-visual");
            const frame = section.querySelector(".about-image-frame");

            if (!visual || !frame) return;

            const reducedMotion = window.matchMedia(
                "(prefers-reduced-motion: reduce)",
            );

            const finePointer = window.matchMedia(
                "(hover: hover) and (pointer: fine)",
            );

            if (reducedMotion.matches || !finePointer.matches) return;

            const resetFrame = () => {
                frame.style.setProperty("--about-rotate-x", "0deg");
                frame.style.setProperty("--about-rotate-y", "0deg");
            };

            visual.addEventListener("mousemove", (event) => {
                const rect = frame.getBoundingClientRect();

                const x = (event.clientX - rect.left) / rect.width;
                const y = (event.clientY - rect.top) / rect.height;

                const rotateY = (x - 0.5) * 4;
                const rotateX = (0.5 - y) * 4;

                frame.style.setProperty("--about-rotate-x", `${rotateX}deg`);

                frame.style.setProperty("--about-rotate-y", `${rotateY}deg`);
            });

            visual.addEventListener("mouseleave", resetFrame);

            reducedMotion.addEventListener?.("change", (event) => {
                if (event.matches) {
                    resetFrame();
                }
            });
        },
    };
})(window, document);
