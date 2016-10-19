(function ($) {
    $('.select-all').on('click', function() {
        if ($(this).attr('checked')) {
            $(this).closest('.search-f-map').find('input[type=checkbox]').each(function() {
                $(this).attr('checked', true);
            })
        } else {
            $(this).closest('.search-f-map').find('input[type=checkbox]').each(function() {
                $(this).removeAttr('checked');
            });
        }
    })
})(jQuery);
