(function ($) {
    $('#login_btn').click(function (e) {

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

        alert(1);

        if (!data.password) {
            form.find('.js-password').addClass('error');
            return false;
        }

        alert(1);

        $.post(Login_url, data, function (ret) {
            if (ret) {
                alert(3);
                if (ret.flag === 0) {
                    alert(4);
                    window.location.reload();
                    return false;
                }
            }
            alert('登录失败');
            form.find('.js-username input,.js-password input').val('');
        });
    });

    $('#login input').focus(function () {
        $(this).parent('.field').removeClass('error');
    });

})(jQuery);