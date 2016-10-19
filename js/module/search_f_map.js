(function ($) {
    $('.select-all').on('click', function() {
        $(this).closest('.search-f-map').find('input[type=checkbox]').each(function() {
            if ($(this).attr('checked')) {
                $(this).removeAttr('checked');
            } else {
                $(this).attr('checked', true);
            }
        });
        //自身状态更改
        if ($(this).attr('checked')) {
            $(this).removeAttr('checked');
        } else {
            $(this).attr('checked', true);
        }
    })
})(jQuery);
