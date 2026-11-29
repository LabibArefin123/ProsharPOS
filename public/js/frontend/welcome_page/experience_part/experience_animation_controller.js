/* ==========================================
   EXPERIENCE - ANIMATION CONTROLLER
========================================== */

(function (window, document) {
    "use strict";

    function initializeExperience() {
        if (window.ExperienceScrollAnimation) {
            window.ExperienceScrollAnimation.init();
        }

        if (window.ExperiencePathAnimation) {
            window.ExperiencePathAnimation.init();
        }

        console.log("[Experience] Connected timeline animations initialized.");
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initializeExperience, {
            once: true,
        });
    } else {
        initializeExperience();
    }
})(window, document);
