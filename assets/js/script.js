document.addEventListener("DOMContentLoaded", function () {
    const popup = document.getElementById("smartPopupOverlay");
    const closeButton = document.getElementById("smartPopupClose");
    const form = document.querySelector(".smart-popup-form");

    let hasShown = false;

    if (!popup) {
        return;
    }

    function showPopup() {
        if (hasShown) {
            return;
        }

        hasShown = true;
        popup.classList.add("smart-popup-show");
    }

    function closePopup() {
        popup.classList.remove("smart-popup-show");
    }

    if (closeButton) {
        closeButton.addEventListener("click", closePopup);
    }

    popup.addEventListener("click", function (event) {
        if (event.target === popup) {
            closePopup();
        }
    });

    if (form) {
        form.addEventListener("submit", function (event) {
            event.preventDefault();

            alert("Thank you! Your email has been submitted.");
            closePopup();
        });
    }

    if (smartPopupSettings.triggerType === "scroll") {
        window.addEventListener("scroll", function () {
            const scrollTop = window.scrollY;
            const documentHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = (scrollTop / documentHeight) * 100;

            if (scrollPercent >= Number(smartPopupSettings.scrollPercent)) {
                showPopup();
            }
        });
    }

    if (smartPopupSettings.triggerType === "exit") {
        document.addEventListener("mouseleave", function (event) {
            if (event.clientY <= 0) {
                showPopup();
            }
        });
    }
});