$(function(){
  FastClick.attach(document.body); //如果不需要请删除 同时去掉页面的引用
  mySwiper();
});
//swiper js
function mySwiper(){
  var mySwiper = new Swiper('.swiper-container',{
    loop: true,
    speed:1000,
    paginationClickable: true,
    autoplay: 2000,
    autoplayDisableOnInteraction: false,
  });
}