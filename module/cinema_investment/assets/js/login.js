$(function() {
    //登陆
    $('#login_btn').click(function() {
        var form = $(this).closest('form');
        var data = {};
        form.serializeArray().forEach(function(item) {
            data[item['name']] = item['value'];
        });
        if (!data.username || !(/^1[3,5,8,4,7][0-9]{1}[0-9]{8}$/.test(data.username))) {
            $('.js-username').addClass('error');
            $('.error-info').html('手机号格式不正确').show();
            return false;
        }

        if (!data.password) {
            $('.js-password').addClass('error');
            $('.error-info').html('请输入密码').show();
            return false;
        }

        if (!data.validate_code) {
            $('.js-validate-code').addClass('error');
            $('.error-info').html('请输入验证码').show();
            return false;
        }

        $.post(Login_url, data, function (data) {
            if (data.flag != 0) {
                $('.error-info').html(data.message).show();
                return false;
            }

            window.location.reload();
        });
    });

    //文本框获取焦点清空错误提示
    $('#login input').focus(function () {
        $(this).parent('.field').removeClass('error');
    });
});