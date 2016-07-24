(function ($) {

    var form = $('#task');

    $('#store_address').autocomplete({
        lookup: (function () {
            var s = [];
            STORE_LIST.forEach(function (item) {
                s.push({value: ' ' + item.title, data: item.id});
            });
            return s;
        })(),
        onSelect: function (suggestion) {
            $('#store_address').val($.trim(suggestion.value));
            form.find('[name="store_id"]').val(suggestion.data);

        },
        beforeRender: function (container) {
            console.log(container);
        }
    });
})(jQuery);