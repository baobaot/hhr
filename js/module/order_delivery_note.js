(function ($) {

    var Layer = $('.js-delivery-note-verify');

    /**
     * 审核送货单
     */
    $('.js-delivery-note-verify-btn').click(function () {
        var btn = $(this);
        var pic = btn.data('pic');
        var order_id = btn.data('id');

        Layer.data('order_id', order_id);
        Layer.find('.pic').css({'background-image': 'url(' + pic + ')'});
        Layer.find('.pic a').attr('href', pic);

        showConfirmLayer();
        return false;
    });

    function showConfirmLayer() {
        var width = $(window).width();
        var height = $(window).height();
        var divWidth = Layer.width();
        var divHeight = Layer.height();
        var leftWidth = $(window).scrollLeft() + (width - divWidth) / 2;
        var topHeight = $(window).scrollTop() + (height - divHeight) / 2;
        Layer.css({left: leftWidth + 'px', top: topHeight + 'px'}).show();
    }
})(jQuery);