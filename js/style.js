// JavaScript Document
;(function($){
$(function(){
	if(window.devicePixelRatio == 2) {
	  $("head").append("<link>");
	    css = $("head").children(":last");
	    css.attr({
	        rel: "stylesheet",
	        type: "text/css",
	        href: "/css/style-x1.css?v=7"
	    });
	}
    //边距
	$('.foot-top li:last-child').css('padding-right','0');
	$('.login-box .input-box .txt-wrap:last-child').css('border-bottom','none');
	$('.social a:last-child').css('margin-right','0');
	$('.tab-product-order td:first-child').css('text-align','left');
	$('.tab-product-order td:last-child').css({ 'text-align':'right', paddingRight:'22px' });
	$('.tab-product-order tr:not(".head") td:nth-child(4)').css({ 'color':'#c7070d' });
	$('.section-right .comments-block .list dl:last-child').css('border-bottom','none');
	$('.tab-buy-car tr.disabled td').css('color','#c8c8c8');
	$('.tab-buy-car td:last-child').css({ 'text-align':'center' });
	/*$('.tab-buy-car td:nth-child(1)').css('width','790px');
	$('.tab-buy-car td:nth-child(3)').css('width','165px');
	$('.tab-buy-car td:nth-child(2)').css('width','88px');
	$('.tab-buy-car td:nth-child(4)').css({ 'width':'58px','padding':'0 15px' });
	$('.tab-buy-car td:nth-child(5)').css('width','65px');*/
	$('.float-sel-colors .list li:nth-child(3n)').css('margin-right','0');
    $('.operation .logined-infor li:last-child').css('border-bottom','none');
	$('.circt .circt-box:nth-child(3n)').css('margin-right','0');
	$('.search-page-box .circt .circt-box:nth-child(3n)').css('margin-right','4%');
	$('.search-page-box .circt .circt-box:nth-child(4n)').css('margin-right','0');
	$('.con-botm .shift:nth-child(4n)').css('margin-right','0');
	$('.search-page-top .sort li:last-child a').css('border-right','none');
	$('.search-page-top .sort dd:last-child a').css('border-right','none');
	//banner 暂时注释 liw
	// setBanner();
	// function setBanner(){
	// 	var windowWidth=$(window).width();
	// 	$('.focus .banner li').width(windowWidth);
	// 	$('.focus .banner').height(windowWidth/(1920/631));
	// }
	// $(window).resize(function(){
	// 	setBanner();
	// });

	//浮动的右边栏
	var windowHeight=$(window).height();
	var windowWidth=$(window).width();

	//产品场景
	$('.product-scenario .img-box').parent().mouseenter(function(){

		// $(this).find('.layer').stop().animate({
		// 	opacity:0.2,
		// 	},800);
		$(this).find('.layer-box').show();
		$(this).find('.hover-img').removeClass('hidden').siblings('img').hide();

	}).mouseleave(function(){
		// $(this).find('.layer').stop().animate({
		// 	opacity:0,
		// 	},800);
		$(this).find('.layer-box').hide();
		$(this).find('.hover-img').addClass('hidden').siblings('img').show();
	});
	$('.product-scenario dd').mouseenter(function(){
		var con=$(this).find('.con');
		// setTimeout(function(){
		// 	con.addClass('layer2');
		// 	con.find('.know-more').show();
		// 	},300);
		con.addClass('curr');
	}).mouseleave(function(){
		var con=$(this).find('.con')
		// setTimeout(function(){
		// 	con.removeClass('layer2');
		// 	con.find('.know-more').hide();
		// 	},300);
		con.removeClass('curr');
	});



	//wrap1
	if($('body').height()<$(window).height()){
		$('.wrap1').height($(window).height());
	}
	else{
		$('.wrap1').height($('body').height());
	}
	//手机注册邮箱注册切换
	$('.register-head a:eq(0)').click(function(){
		$(this).addClass('curr').siblings('a').removeClass('curr');
		$('.register-box .phone').show().siblings('.email').hide();
	});
	$('.register-head a:eq(1)').click(function(){
		$(this).addClass('curr').siblings('a').removeClass('curr');
		$('.register-box .email').show().siblings('.phone').hide();
	});
//	$('.look-for-pwd .step2 .validation-code .obtain').click(function(){
//		$(this).hide().siblings('.time').show();
//		var time=$(this).siblings('.time').text();
//		var Timer=null;
//		Timer=setInterval(function(){
//			if(time>0){
//				time--;
//				$('.look-for-pwd .step2 .validation-code .time').text(time);
//			}
//		},1000);
//	});
	//buy-user-infor chechbox1
	$('.check-wrap').click(function(){
		var diy = $(this).data('diy');
		if (diy == 1) {
		  return;
		}
		if($(this).children('.chechbox1').attr("checked")){
			$(this).addClass('checked').parents('.head').addClass('current');
		}
		else{
			$(this).removeClass('checked').parents('.head').removeClass('current');
		}
	});
	$('.add-moneny label .check-wrap').click(function(){
		$(this).parents('li').addClass('current');
		if($(this).children('.chechbox1').attr("checked")){
			$(this).addClass('checked').parents('.head').addClass('current');
		}
		else{
			$(this).removeClass('checked').parents('li').removeClass('current');
		}
	});
	$('.add-moneny label').mouseenter(function(){
		$(this).closest('li').addClass('hover');
	}).mouseleave(function(){
		$(this).closest('li').removeClass('hover');
	});
	//float-sel-colors chechbox1
	$('.float-sel-colors .list li label .check-wrap').click(function(){
		$(this).parents('li').addClass('curr').siblings().removeClass('curr');
		$(this).parents('li').siblings().find('.check-wrap').removeClass('checked');
		$(this).parents('li').siblings().find('.chechbox1').attr("checked",false);
		if($(this).children('.chechbox1').attr("checked")){
			$(this).addClass('checked').parents('.head').addClass('current');
		}
		else{
			$(this).removeClass('checked').parents('li').removeClass('current');
		}
		if($('.float-sel-colors .list li .check-wrap').hasClass('checked')){
			$('.float-sel-colors .add-buy-car').removeClass('disabled');
		}
	});
	//float-sel-colors
	$('.float-sel-colors .list li').mouseenter(function(){
		$(this).addClass('curr').siblings().removeClass('curr');
	});


	//goods-coupons  radio
	$('.invoice .radio-box label').click(function(){
		$(this).children('.radio1').attr("checked",true);
		$(this).siblings().children('.radio1').attr("checked",false);
		if($(this).children('.radio1').attr("checked")){
			$(this).children('.radio-bg').addClass('checked').end().siblings().children('.radio-bg').removeClass('checked');
		}
	});
	//perfect-infor radio
	$('.perfect-infor .radio-box label').click(function(){
		$(this).children('.radio1').attr("checked",true);
		$(this).siblings().children('.radio1').attr("checked",false);
		if($(this).children('.radio1').attr("checked")){
			$(this).children('.radio-bg').addClass('checked').end().siblings().children('.radio-bg').removeClass('checked');
		}
	});
	//my-coupons
	$('.coupons-nav a').mouseenter(function(){
		//alert($(this).index());
		$(this).addClass('curr').siblings().removeClass('curr');
		$(this).parents('.my-coupons').find('.tab-coupons').children().eq($(this).index()).addClass('curr').siblings().removeClass('curr');
	});
	//con-botm 热门商品
	$('.hot-product').on('mouseenter', '.con-botm .shift', function(){
		$(this).children('.add').css('display','block');
		//$(this).find('dd').show();
	}).on('mouseleave', '.con-botm .shift', function(){
		$(this).children('.add').css('display','none');
		//$(this).find('dd').hide();
	});
    //.product-display .right-extra .items
	$('.product-display .right-extra .items li').mouseenter(function(){
		$(this).addClass('curr').siblings().removeClass('curr');
	})
	//.add-sub
	/*$('.add-sub .add').click(function(){
		var add_sub_count=$(this).siblings('.txt1').val();
		if($(this).hasClass('add-disabled')){
			$(this).siblings('.txt1').val(add_sub_count);
		}
		else{
			add_sub_count++;
			$(this).siblings('.txt1').val(add_sub_count);
			if(add_sub_count>1){
				$(this).siblings('.sub').removeClass('sub-disabled');
			}
		}
	});
	$('.add-sub .sub').click(function(){
		var add_sub_count=$(this).siblings('.txt1').val();
		if(add_sub_count>1){
	    	add_sub_count--;
		}
		if(add_sub_count==1){
		    $(this).addClass('sub-disabled');
		}
		else{
		    add_sub_count=1;

		}
		$(this).siblings('.txt1').val(add_sub_count);
	});*/
	// $('.txt').focus(function(){
	// 	$(this).parent().addClass('txt-wrap-focus');
	// }).blur(function(){
	// 	$(this).parent().removeClass('txt-wrap-focus');
	// });
    $('.circt .circt-box').mouseenter(function(){
		$(this).children('.circt-delect').css('display','block');
	}).mouseleave(function(){
		$(this).children('.circt-delect').css('display','none');
	});
	
});
})(jQuery);