jQuery(function() {
    jQuery('.pwlpara-help-question').on('click', function(e) {
        jQuery(this).siblings('.pwlpara-help-answer').toggle();
    });
});
