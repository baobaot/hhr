(function ($) {
    $('#login_button').click(function (e) {

        e.preventDefault();

        var form = $(this).closest('form');
        var data = {};
        form.serializeArray().forEach(function (item) {
            data[item['name']] = item['value'];
        });

        if (!data.username || !(/^\d{11}(0\d)?$/.test(data.username))) {
            form.find('.js-username').addClass('error');
            return false;
        }


        if (!data.password) {
            form.find('.js-password').addClass('error');
            return false;
        }


        $.post(Login_url, data, function (ret) {
            if (ret) {
                if (ret.flag === 0) {
                    window.location.reload();
                    return false;
                }
            }
            alert('登录失败了，咋整的');
            form.find('.js-username input,.js-password input').val('');
        });
    });

    $('#login input').focus(function () {
        $(this).parent('.field').removeClass('error');
    });

})(jQuery);