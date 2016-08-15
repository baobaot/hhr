/**
 * Created by chris on 2016/7/27.
 */
(function ($) {
    $('#today').click(function () {

        window.location.reload();
       //window.location.href="/cinema_h5/index";

    });


    $('#login input').focus(function () {
        $(this).parent('.field').removeClass('error');
    });


    $('#datePicker').change(function(){

        //获取值
        if($(this).val() !== '0') {
            var date = $(this).val();
        }
        //alert(date);
        //发送ajax
        $.ajax({
            url : '/cinema_h5/day?date='+date,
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


   /*     if($('#datePicker').val() !== '0') {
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
*/
    });


    $('#month').click(function(){

      //$('#date').hide();

      $('#date').html(" <div><a>本月业绩</a></div>");

        //发送ajax
        $.ajax({
            url : '/cinema_h5/month?date',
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

        //发送ajax
        $.ajax({
            url : '/cinema_h5/season?date',
            type : 'get',
            dataType : 'json',
            async : false,
            success : function(res){
                var output = res;
                var months = 0;
                if(output.season==1){
                    months='1-3月';
                }else if(output.season==2){
                    months='4-6月';
                }else if(output.season==3){
                    months='7-9月';
                }else{
                    months='10-12月';
                }

                $('#date').html(" <div><a>第"+output.season+"季度("+months+")业绩</a></div>");
                $('#output_money').html(output.money);
                $('#output_amount').html(output.amount);


            }
        })
    });


    $('#output').click(function(){

        window.location.href="/cinema_h5/outputDetail.html";

    });


    $('#myinfo').click(function(){

        window.location.href="/cinema_h5/myinfo.html";

    });


    $('#cinema').click(function(){

        window.location.href="/cinema_h5/lists.html";

    });

    $('#newsigh').click(function(){

        window.location.href="/cinema_h5/sign.html";

    });


})(jQuery);
