(function ($) {

    var imageSet, platformData, SELECTED;

    var mask = $('.js-image-set-viewer-selector-mask');
    if (mask.length == 0) {
        mask = $('<div class=".js-image-set-viewer-selector-mask">').css({
            'position': 'fixed',
            'top': 0,
            'left': 0,
            'bottom': 0,
            'right': 0,
            'z-index': 100,
            'display': 'none',
            'background-color': 'rgba(0,0,0,.8)'
        }).appendTo($(document.body));
    }


    var layer = $('.js-image-set-viewer-selector');
    var displayed = layer.find('.js-displayed');
    var acceptBtn = layer.find('.js-accept').hide();
    var rejectBtn = layer.find('.js-reject');
    var closeBtn = layer.find('.js-close');
    var platform = layer.find('.js-platform');

    layer.on('click', '.js-switcher', function () {
        show_index(parseInt($(this).data('index')));
    });

    closeBtn.on('click', closeLayer);
    acceptBtn.on('click', function () {
        showConfirm('确认审核通过', 0, function () {
            alert('通过');
            closeLayer();
        });
    });

    displayed.on('click', function () {
        var el = $(this);
        if (el.hasClass('selected')) {
            el.removeClass('selected');
            SELECTED = null;
            platform.find('.js-switcher').removeClass('selected');
        } else {
            el.addClass('selected');
            SELECTED = 1 * el.data('index');
            platform.find('.js-switcher').eq(SELECTED).addClass('selected');
        }
        check_selected();
    });

    function show_index(i) {
        displayed.removeClass('selected');
        if (SELECTED != null && SELECTED == i) {
            displayed.addClass('selected');
        }
        displayed.data('index', i);
        displayed.css({
            'background-image': 'url(' + imageSet[i] + ')'
        });
    }

    function check_selected() {
        if (SELECTED != null && SELECTED > -1) {
            acceptBtn.show();
        } else {
            acceptBtn.hide();
        }
    }

    function showLayer() {
        platform.html(platformData.join(''));
        layer.show();
        mask.show();
    }

    function closeLayer() {
        layer.hide();
        mask.hide();
    }

    $.fn.image_set_viewer_selector = function () {

        var images = $(this).find('img');

        if (images.length == 0) {
            return false;
        }

        SELECTED = null;
        imageSet = [];
        platformData = [];
        images.each(function (i) {
            var el = $(this);
            imageSet.push(el.attr('src'));
            platformData.push('<a data-index="' + i + '" class="js-switcher" href="javascript:void(0)"><img src="' + el.attr('src') + '"/></a>');
        });

        show_index(0);

        return {
            show: showLayer
        };
    };
})(jQuery);