(function($) {
    "use strict";

    function handle_faq_($scope) {
        const $faqItems = $scope.find('.eel-faq-item');

        $faqItems.each(function () {
            const $item = $(this);
            const $question = $item.find('.eel-faq-question');
            const $answer = $item.find('.eel-faq-answer');

            // If active initially, set height
            if ($item.hasClass('active')) {
                $answer.css('max-height', $answer[0].scrollHeight + 'px');
            }

            $question.on('click', function () {
                const isActive = $item.hasClass('active');

                // Collapse all
                $faqItems.each(function () {
                    const $otherItem = $(this);
                    const $otherAnswer = $otherItem.find('.eel-faq-answer');
                    $otherItem.removeClass('active');
                    $otherAnswer.css('max-height', '0');
                });

                // Expand current
                if (!isActive) {
                    $item.addClass('active');
                    $answer.css('max-height', $answer[0].scrollHeight + 'px');
                }
            });
        });
    }

    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/global', handle_faq_);
        elementorFrontend.hooks.addAction('frontend/element_ready/eel-faq-accordion.default', handle_faq_);
    });

})(jQuery);
