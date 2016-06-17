// JavaScript Document

$(function(){ 

  //导航吸顶
  // var rightBox = $('.header-fix');
  // var parentBox = rightBox.parent();
  // document.onscroll = function() {
  //     var docTop = document.body.scrollTop | document.documentElement.scrollTop;
  //     var rightBoxW = rightBox.width();
  //     var postActTop = parentBox.offset().top + 60;
  //     if (postActTop < (docTop + 100)) {
  //       rightBox.attr("style", "position:fixed;top:0px;");
  //     }
  //     if (postActTop > docTop) {
  //       rightBox.attr("style", "");
  //     }
  // }

  $('.prev').click(function(){
    var imgnum = $('#jswbox ul').find("li[class='jsw_curr']").data('imgnum');
    var prevnum = imgnum+1;

    var imgtxt = $('#jswbox ul').find("li[class='jsw_curr']").next().data('imgtxt');

    if(prevnum <= 9) {
      $('#jsw_show'+prevnum).parent().removeClass().addClass('jsw_app clearfix jsw_app'+prevnum);
      $('#jsw_show'+prevnum).addClass('jsw_curr');
      $('#jsw_show'+prevnum).siblings().removeClass('jsw_curr');
      $('.soft_app span').html(imgtxt);
    }
  });

  $('.next').click(function(){
    var imgnum = $('#jswbox ul').find("li[class='jsw_curr']").data('imgnum');
    var prevnum = imgnum-1;

    var imgtxt = $('#jswbox ul').find("li[class='jsw_curr']").prev().data('imgtxt');
    if(prevnum > 0) {
      $('#jsw_show'+prevnum).parent().removeClass().addClass('jsw_app clearfix jsw_app'+prevnum);
      $('#jsw_show'+prevnum).addClass('jsw_curr');
      $('#jsw_show'+prevnum).siblings().removeClass('jsw_curr');
      $('.soft_app span').html(imgtxt);
    }
  });

  $('#jswbox ul li').click(function(){
    var imgnum = $(this).data('imgnum');
    var imgtxt = $(this).data('imgtxt');
    $(this).parent().removeClass().addClass('jsw_app clearfix jsw_app'+imgnum);
    $(this).addClass('jsw_curr');
    $(this).siblings().removeClass('jsw_curr');

    $('.soft_app span').html(imgtxt);

    // $('#soft_app' + imgnum).show();
    // $('#soft_app' + imgnum).siblings('span').hide();
  });


  // 移动端
  $('#m_jswbox ul li').click(function(){
    var imgnum = $(this).data('imgnum');
    var imgtxt = $(this).data('imgtxt');
    $(this).parent().removeClass().addClass('jsw_app clearfix jsw_app'+imgnum);
    $(this).addClass('jsw_curr');
    $(this).siblings().removeClass('jsw_curr');

    $('.soft_app span').html(imgtxt);
  });

  $('.m_prev').click(function(){
    var imgnum = $('#m_jswbox ul').find("li[class='jsw_curr']").data('imgnum');
    var prevnum = imgnum+1;

    var imgtxt = $('#m_jswbox ul').find("li[class='jsw_curr']").next().data('imgtxt');

    if(prevnum <= 9) {
      $('#jsw_show'+prevnum).parent().removeClass().addClass('jsw_app clearfix jsw_app'+prevnum);
      $('#jsw_show'+prevnum).addClass('jsw_curr');
      $('#jsw_show'+prevnum).siblings().removeClass('jsw_curr');
      $('.soft_app span').html(imgtxt);
    }
  });

  $('.m_next').click(function(){
    var imgnum = $('#m_jswbox ul').find("li[class='jsw_curr']").data('imgnum');
    var prevnum = imgnum-1;

    var imgtxt = $('#m_jswbox ul').find("li[class='jsw_curr']").prev().data('imgtxt');
    if(prevnum > 0) {
      $('#jsw_show'+prevnum).parent().removeClass().addClass('jsw_app clearfix jsw_app'+prevnum);
      $('#jsw_show'+prevnum).addClass('jsw_curr');
      $('#jsw_show'+prevnum).siblings().removeClass('jsw_curr');
      $('.soft_app span').html(imgtxt);
    }
  });
  
});