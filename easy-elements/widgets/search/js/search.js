(function($) {
    "use strict";
    $(document).ready(function(){
        $('.eel-search-open-btn').on('click', function(){
            $('.eel-search-lightbox').addClass('eel-lightbox');
            setTimeout(function() {
                $('.eel-search-lightbox .eel-search-field').focus();
            }, 1000);
        });
        $('.eel-search-close-btn, .eel-search-overlay').on('click', function(){
            $('.eel-search-lightbox').removeClass('eel-lightbox');
        });
    });
})(jQuery);
