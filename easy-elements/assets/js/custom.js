(function($) {
    "use strict";
  	function initBackPostSlider($scope) {
  	    var $slider = $scope.find('.eel-all-slider');
  	    if (!$slider.length) {
  	        return;
  	    }
  	    var loop = $slider.data('loop') === true || $slider.data('loop') === 'true';
  	    var autoplay = $slider.data('autoplay') === true || $slider.data('autoplay') === 'true';
  	    var autoplayDelay = parseInt($slider.data('autoplay-delay'), 10) || 3000;
  	    var slidesPerView = parseInt($slider.data('slides-per-view'), 10) || 3;
  	    var speed = parseInt($slider.data('speed'), 10) || 600;
  	    var centeredSlides = $slider.data('centered-slides') === true || $slider.data('centered-slides') === 'true';
  	    var freeMode = $slider.data('free-mode') === true || $slider.data('free-mode') === 'true';
  	    var spaceBetween = parseInt($slider.data('space-between'), 10) || 0;
  	    var slidesPerViewTablet = parseInt($slider.data('slides-per-view-tablet'), 10) || 2;
  	    var slidesPerViewMobile = parseInt($slider.data('slides-per-view-mobile'), 10) || 1;
  	    var paginationType = $slider.data('pagination') !== 'none' ? $slider.data('pagination') : false;
  	    var navigation = $slider.data('navigation') === true || $slider.data('navigation') === 'true';
  	    var effect = $slider.data('effect') || 'slide';
  	    var mousewheel = $slider.data('mousewheel') === true || $slider.data('mousewheel') === 'true';
  	    
  	    // Find navigation elements within the scope
  	    var $nextButton = $scope.find('.swiper-next');
  	    var $prevButton = $scope.find('.swiper-prev');
  	    var $pagination = $scope.find('.swiper-pagination');
  	    
  	    new Swiper($slider[0], {
  	        loop: loop,
  	        speed: speed,
  	        effect: effect,
  	        simulateTouch: true,    
  	        touchRatio: 1, 
  	        grabCursor: true,
  	        autoplay: autoplay ? {
  	            delay: autoplayDelay,
  	            disableOnInteraction: false,
  	        } : false,
  	        slidesPerView: slidesPerView,
  	        spaceBetween: spaceBetween,
  	        centeredSlides: centeredSlides,
  	        freeMode: freeMode,            
  	        pagination: paginationType && $pagination.length ? {
  	            el: $pagination[0],
  	            clickable: true,
  	            type: paginationType,
  	        } : false,
  	        navigation: navigation && ($nextButton.length || $prevButton.length) ? {
  	            nextEl: $nextButton.length ? $nextButton[0] : null,
  	            prevEl: $prevButton.length ? $prevButton[0] : null,
  	        } : false,
  	        mousewheel: mousewheel ? { forceToAxis: true } : false,
  	        breakpoints: {
  	            0: {
  	                slidesPerView: slidesPerViewMobile,
  	            },
  	            768: {
  	                slidesPerView: slidesPerViewTablet,
  	            },
  	            1024: {
  	                slidesPerView: slidesPerView,
  	            },
  	        },
  	    });
  	}

    function addWidgetTypeToBody($scope) {
        var widgetType = $scope.data('widget_type');
        if (widgetType) {
            var className = 'easy-eel-has-widget-' + widgetType.replace(/[^a-z0-9_-]/gi, '-').toLowerCase();
            document.body.classList.add(className);
        }
    }

    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/global', initBackPostSlider);
        elementorFrontend.hooks.addAction('frontend/element_ready/global', addWidgetTypeToBody);
    });



})(jQuery);