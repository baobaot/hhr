//;(function(){
  var pages;
  var screenN = 1;
  $(function(){
//    alert($(window).height());
    if(navigator.userAgent.indexOf("Mac OS X")>0){
        $(".content, .content2, .title").css({
        'font-family': "number,'Microsoft Yahei'"
        });
    }
    //视频操作
    jwplayer.key="7F+jemkfvJE6Zl/3VCFHIdeIvtsVWrUBAiszNA==";
    var jwp = jwplayer("myVideo").setup({
        flashplayer: "/static/topic/d600/jwplayer/jwplayer.flash.swf",
        html5player:"/static/topic/d600/jwplayer/jwplayer.html5.js", 
        file: "/static/topic/d600/video/luftmed.mp4",
        width: 1000,  
        height: 550
    });
      

    $('.page').css({
      height: $(window).height()+'px'
    });

    //刚进页面执行第一页的动画
    $('html').removeClass();
    $('#pages').addClass('animate');
    pages=new pageSwitch('pages',{
      duration:800,
      start:0,
      direction:1,
      loop:false,
      ease:'ease',
      transition:'slide',
      mousewheel:true,
      arrowkey:true,
      canSlideFn: function(currentIdx, fixIndex){
        if(currentIdx == '5'){
            if(screenN == 2) return false;
            if(screenN == 1) {
              screenN = 2;
              screen7();
              addNum();
              return false;
            }
          }
        if(currentIdx == '0' && fixIndex == '0'){
          $('#header').css({ 'top':'0px' }).addClass('d600hideHeader');
          $('.side-con').css({ 'top':'60px' });
          return false;
        }
        if($('#header').hasClass('d600hideHeader')){
          $('#header').css({ 'top':'-62px' }).removeClass('d600hideHeader');
          $('.side-con').css({ 'top':'0px' });
          return false;
        } else {
          if($('#header').css('top') != '-62px') {
            return false;
          }
        }
      }
    });
    pages.on('before', function(l, b){
      $('.buttons li').removeClass('yes');
      $('.focus'+b).addClass('yes');
    });
    pages.on('after',function(l,b){
      $('#pages').removeClass('animate').addClass('animate');
      $('.pic6-5 .num, .pic6-6 .num').html('0%');
      $('.screen6-1').css({'top':'0'}, '1000');
      $('.screen6-2').css({'top':'100%'}, '1000');
      $('.pic6-1').addClass('flyTop');
//      if(l == '6') {
//        addNum();
//      }
      screenN = 1;
    });
    
  //点击观看视频
    $(".pic2-2").click(function(){
      $(".play-video").animate({'left':'0'});
      $('.buttons').hide();
      pages.freeze(true);
    });
    
    $('.video-mayer2').click(function(){
      $(".play-video").animate({'left':'-100%'});
      $('.buttons').show();
      jwp.stop();
      pages.freeze(false);
    })
    
    $('.programs a').mouseover(function(event) {
      $(this).find('img').animate({
        'height': '150%',
        'top':'-20%'
      });
    });
    $('.programs a').mouseout(function(event) {
      $(this).find('img').animate({
        'height': '100%',
        'top':'0'
      });
    });
    
    $(".buttons li").click(function(event) {
      $(this).addClass('yes').siblings().removeClass('yes');
      var screenId = $(this).data('id');
      pages.slide(screenId); 
    });
    
 // 12.27
    $(".program2").click(function(event) {
      $(".mayer-float").show();
      $('.lvwang').show();
      $(".mayer-float").animate({'left':'0'});
      $('.buttons').hide();
      pages.freeze(true);
    });
    $(".program3").click(function(event) {
      $(".mayer-float").show();
      $('.gaofenzi').show();
      $(".mayer-float").animate({'left':'0'});
      $('.buttons').hide();
      pages.freeze(true);
    });
    $(".program4").click(function(event) {
      $(".mayer-float").show();
      $('.huoxingtan').show();
      $(".mayer-float").animate({'left':'0'});
      $('.buttons').hide();
      pages.freeze(true);
    });
    $(".program5").click(function(event) {
      $(".mayer-float").show();
      $('.ait').show();
      $(".mayer-float").animate({'left':'0'});
      $('.buttons').hide();
      pages.freeze(true);
    });
    $(".mayer-float").click(function(event) {
      $(this).animate({"left":"-100%"});
      $('.program-mayer').hide();
      $('.buttons').show();
      pages.freeze(false);
    });
    // 12.27
    
  });
  
  function addNum(){
    var baifen = 0;
    var addNum = setInterval(function(){
      baifen = baifen + 3;
      if(baifen == '99') {
        screenN = 0;
        clearInterval(addNum);
      }
      $('#pages').addClass('animate');
      $('.pic6-5 .num, .pic6-6 .num').html(baifen+'%');
      //screenN = 0;
    }, '50');
  }
  
  function screen7(){
    $('.screen6-1').animate({
        'top':'-100%'
    }, '1000');
    $('.screen6-2').animate({
      'top':'0'
    }, '1000');
    $('#pages').removeClass('animate');
    $('.pic6-1').removeClass('flyTop');
//    $('#pages').removeClass('animate').addClass('animate');
//    $('.screen6-2').removeClass('screenAnimate').addClass('screenAnimate');
//    $('.pic6-5 .num, .pic6-6 .num').html('0%');
  }
  
//  function screen8(){
//    $('.screen6-1').animate({
//        'top':'0'
//    }, '1000');
//    $('.screen6-2').animate({
//      'top':'100%'
//    }, '1000');
//    screenN = 0;
//    $('.pic6-1').addClass('flyTop');
//    $('#pages').removeClass('animate');
//    $('#pages').addClass('animate');
////    $('#pages').removeClass('animate').addClass('animate');
////    $('.screen6-2').removeClass('screenAnimate').addClass('screenAnimate');
////    $('.pic6-5 .num, .pic6-6 .num').html('0%');
//  }
//});