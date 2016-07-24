(function ($) {
    $('#login_btn').click(function (e) {

        e.preventDefault();

        var form = $(this).closest('form');
        var data = {};
        form.serializeArray().forEach(function (item) {
            data[item['name']] = item['value'];
        });

        console.log(data);

        if (!data.username || !(/^\d{11}(0\d)?$/.test(data.username))) {
            form.find('.js-username').addClass('error');
            return false;
        }

        if (!data.password) {
            form.find('.js-password').addClass('error');
            return false;
        }

        $.post(Login_url, data, function (ret) {
            
        });
    });

    $('#login input').focus(function () {
        $(this).parent('.field').removeClass('error');
    })

})(jQuery);