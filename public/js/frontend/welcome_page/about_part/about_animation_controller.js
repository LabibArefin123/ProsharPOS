/* ==========================================
   ABOUT - ANIMATION CONTROLLER
========================================== */

(function (window, document) {
    "use strict";

    function initializeAboutAnimations() {
        if (window.AboutScrollAnimation) {
            window.AboutScrollAnimation.init();
        }

        if (window.AboutImageInteraction) {
            window.AboutImageInteraction.init();
        }

        console.log("[About] Premium section animations initialized.");
    }

    if (document.readyState === "loading") {
        document.addEventListener(
            "DOMContentLoaded",
            initializeAboutAnimations,
            { once: true },
        );
    } else {
        initializeAboutAnimations();
    }
})(window, document);
