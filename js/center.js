;(function($){
$(function(){ 
	if(window.devicePixelRatio == 2) {
	  $("head").append("<link>");
	    css = $("head").children(":last");
	    css.attr({
	        rel: "stylesheet",
	        type: "text/css",
	        href: "/css/style-x1.css?v=2"
	    });
	}
  $('.foot-top li:last-child').css('padding-right','0');
  $('.circt .circt-box:nth-child(3n)').css('margin-right','0');
  $('.con-botm .shift:nth-child(4n)').css('margin-right','0');
  $('.help ul li:nth-child(3n)').css('margin-right','0');
  $('.who-help .who-list ul li:nth-child(3n)').css('margin-right','0');
  $('.order-deta table tr:last-child').css('border-bottom','0');
  //屏幕适应
  var screenWidth = $(window).width();

  //分页焦点
  $('.page-box .page-select input').focus(function(){
	$(this).siblings('.line3').css('display','none');  
  });
  
  //获取文本框焦点   边框有阴影
  $('.txt').focus(function(){
		$(this).parent().addClass('txt-wrap-focus');
	}).blur(function(){
		$(this).parent().removeClass('txt-wrap-focus');
	});
	
	//移入移出变化
	$('.con-botm .shift').mouseenter(function(){
		$(this).children('.add').css('display','block');
	}).mouseleave(function(){
		$(this).children('.add').css('display','none');
	});
	
	/*$('.collect .collect-list ul li').mouseenter(function(){
		$(this).children('.collect-hover').css('display','block');
	}).mouseleave(function(){
		$(this).children('.collect-hover').css('display','none');
	});*/
	
	$('.contact-box .contact-wary').mouseenter(function(){
		$(this).children('.contact-shade').css('display','block');
	}).mouseleave(function(){
		$(this).children('.contact-shade').css('display','none');
	});
	
	$('.myorder-bto .bto-box').mouseenter(function(){
		$(this).children('.bto-txt').css('display','block');
	}).mouseleave(function(){
		$(this).children('.bto-txt').css('display','none');
	});
	
	$('.circt .circt-box').mouseenter(function(){
		$(this).children('.circt-delect').css('display','block');
	}).mouseleave(function(){
		$(this).children('.circt-delect').css('display','none');
	});
	
	$('.sepk-list').on('mouseover', '.sepk-wary', function(){
	  $(this).children('.sepk-close').css('display','block');
	})
	$('.sepk-list').on('mouseout', '.sepk-wary', function(){
	   $(this).children('.sepk-close').css('display','none');
  })
	
	$('.circt .circt-box').mouseenter(function(){
		$(this).children('.circt-add').css('display','block');
	}).mouseleave(function(){
		$(this).children('.circt-add').css('display','none');
	});
	
	//左右滑动
	// var mySwiper = new Swiper('.swiper-container',{
 //    pagination: '.pagination',
 //    loop:true,
 //    grabCursor: true,
 //    paginationClickable: true,
 //  })
 //  $('.arrow-left').on('click', function(e){
 //    e.preventDefault()
 //    mySwiper.swipePrev()
 //  })
 //  $('.arrow-right').on('click', function(e){
 //    e.preventDefault()
 //    mySwiper.swipeNext()
 //  })
	
	$('.order-banner a').mouseenter(function(){
		//alert($(this).index());
		$(this).addClass('curr').siblings().removeClass('curr');
		$(this).parents('.my-order').find('.order-cou').children().eq($(this).index()).addClass('curr').siblings().removeClass('curr');
	});
	
	//垂直居中
	var myorder_li=$('.myorder-list .myorder-box ul li')
	$.each(myorder_li, function(){ 
	    //console.log($(this).find('.myorder-r').height());    
		$(this).find('.myorder-r').css({
		 'margin-top':(-$(this).find('.myorder-r').height()/2)+'px'
	    }); 
    });  
	
    //
	
	$('.know .key ul li:gt(1)').css('line-height','36px');
	
  
	
});
})(jQuery);