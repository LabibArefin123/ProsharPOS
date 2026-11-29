/* ==========================================
   CURRENT DATE & TIME
========================================== */

(function (window, document) {
    "use strict";

    function updateDateTime() {
        const dateTimeElement = document.getElementById("currentDateTime");

        if (!dateTimeElement) return;

        const now = new Date();

        const options = {
            weekday: "long",
            day: "2-digit",
            month: "long",
            year: "numeric",
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit",
            hour12: true,
        };

        dateTimeElement.textContent = now.toLocaleString("en-US", options);
    }

    function initializeDateTime() {
        const dateTimeElement = document.getElementById("currentDateTime");

        if (!dateTimeElement) return;

        // Display immediately
        updateDateTime();

        // Update every second
        window.setInterval(updateDateTime, 1000);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initializeDateTime, {
            once: true,
        });
    } else {
        initializeDateTime();
    }
})(window, document);
