/**
 * Created by chris on 2016/7/27.
 */
(function ($) {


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



    $('#cinema').click(function(){

        window.location.href="/cinema_h5/lists";

    });

})(jQuery);
