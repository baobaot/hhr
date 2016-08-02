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
            success : function(res){
                var output = res;
                $('#output_money').html(output.money);
                $('#output_amount').html(output.amount);
            }
        })

    });



    $('#day').click(function(){

        if($('#datePicker').val() !== '0') {
            var date = $(this).val();
        }

        $('#date').html("");

        $('#table1').html("");

        //发送ajax
        $.ajax({
            url : 'day?date='+date,
            type : 'get',
            dataType : 'json',
            async : false,
            success : function(res){
                var output = res;
                $('#output_money').html(output.money);
                $('#output_amount').html(output.amount);
            }
        })

    });


    $('#month').click(function(){

      //$('#date').hide();

      $('#date').html(" <div><a>本月业绩</a></div>");

        //发送ajax
        $.ajax({
            url : 'month?date',
            type : 'get',
            dataType : 'json',
            async : false,
            success : function(res){
                var output = res;
                $('#output_money').html(output.money);
                $('#output_amount').html(output.amount);
            }
        })

    });


    $('#season').click(function(){


        $('#date').html(" <div><a>本季业绩</a></div>");

        //发送ajax
        $.ajax({
            url : 'season?date',
            type : 'get',
            dataType : 'json',
            async : false,
            success : function(res){
                var output = res;
                $('#output_money').html(output.money);
                $('#output_amount').html(output.amount);
            }
        })
    });


    $('#myinfo').click(function(){

        window.location.href="myinfo";

    });


    $('#cinema').click(function(){

        window.location.href="cinema_h5/lists";

    });

})(jQuery);
