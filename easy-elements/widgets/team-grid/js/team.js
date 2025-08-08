(function($) {
    "use strict";

    function initTeamPopup($scope) {
        $scope.find('.eel-popup-trigger').off('click').on('click', function(e) {
            e.preventDefault();
            var popupId = $(this).data('popup-id');
            var modal = document.getElementById(popupId);
            if(modal) modal.style.display = 'block';
        });
        $scope.find('.eel-popup-close').off('click').on('click', function() {
            $(this).closest('.eel-popup-modal').hide();
        });
        $(window).off('click.eelPopup').on('click.eelPopup', function(e) {
            $('.eel-popup-modal').each(function() {
                if (e.target === this) {
                    $(this).hide();
                }
            });
        });
    }

    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/eel-team-grid.default', initTeamPopup);
    });

})(jQuery);
