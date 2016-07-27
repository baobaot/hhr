/**
 * Created by chris on 2016/7/27.
 */
(function ($) {
    $('#today').click(function (e) {

        e.preventDefault();

        var form = $(this).closest('form');
        var data = {};
        form.serializeArray().forEach(function (item) {
            data[item['name']] = item['value'];
        });

        $.post(Day_url, data, function (ret) {
            if (ret) {
                if (ret.flag === 0) {
                    window.location.reload();
                    return false;
                }
            }
            alert('查询失败');
            form.find('.js-username input,.js-password input').val('');
        });
    });

    $('#login input').focus(function () {
        $(this).parent('.field').removeClass('error');
    });


    $('#datePicdadadadaker').change(function (e) {

        e.preventDefault();

        var form = $(this).closest('form');
        var data = {};
        form.serializeArray().forEach(function (item) {
            data[item['name']] = item['value'];
        });

        $.post(Day_url, data, function (ret) {
            if (ret) {
                if (ret.flag === 0) {
                    window.location.reload();
                    return false;
                }
            }
            alert('查询失败');
            form.find('.js-username input,.js-password input').val('');
        });
    });


    $('#datePicker').change(function(){
        //获取值
        if($(this).val() !== '0') {
            var date = $(this).val();
        }

        //发送ajax
        $.ajax({
            url : 'cinema_h5/day?date='+date,
            type : 'get',
            dataType : 'json',
            async : false,
            success : function($output){
                $('.js_countyList').append('<option value="0">请选择区(县)</option>');
                $('#datePicker').replaceWith($("#datePicker"));
                }

        })


    });



})(jQuery);
