(function($) {
    "use strict";

    function handleVideoPopup($scope) {
        const buttons = $scope[0].querySelectorAll(".eel-video-popup-btn");

        buttons.forEach(btn => {
            const popupId = btn.getAttribute("data-popup-id");
            const popup = document.getElementById(popupId);
            if (!popup) return;

            const closeBtn = popup.querySelector(".eel-video-popup-close");
            const wrapper = popup.querySelector(".eel-video-popup-iframe-wrapper");

            btn.addEventListener("click", function () {
                const type = this.getAttribute("data-video-type");
                const src = this.getAttribute("data-video-src");

                let embed = '';

                if (type === 'youtube') {
                    const ytID = src.includes('v=') ? src.split('v=')[1] : src;
                    embed = `<iframe src="https://www.youtube.com/embed/${ytID}?autoplay=1" frameborder="0" allowfullscreen></iframe>`;
                } else if (type === 'vimeo') {
                    const vimeoID = src.split('/').pop();
                    embed = `<iframe src="https://player.vimeo.com/video/${vimeoID}?autoplay=1" frameborder="0" allowfullscreen></iframe>`;
                } else {
                    embed = `<video controls autoplay><source src="${src}" type="video/mp4"></video>`;
                }

                wrapper.innerHTML = embed;
                popup.classList.add("active");
            });

            closeBtn.addEventListener("click", function () {
                popup.classList.remove("active");
                wrapper.innerHTML = '';
            });

            popup.addEventListener("click", function (e) {
                if (e.target === popup) {
                    popup.classList.remove("active");
                    wrapper.innerHTML = '';
                }
            });
        });
    }

    $(window).on("elementor/frontend/init", function () {
        elementorFrontend.hooks.addAction("frontend/element_ready/eel-video-popup.default", handleVideoPopup);
    });

})(jQuery);
