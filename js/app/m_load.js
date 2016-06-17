/**
 * Created by aifece on 14-12-11.
 */
(function(){
  $(function(){
    $('.js_loadMore').on('click', function(){
      var url     = $(this).data('url');
      var pageNo  = $(this).data('page_no');
      var isLogin = $(this).data('login');
      pageNo++;
      $(this).data('page_no', pageNo);

      if (isLogin) {
        checkLogin(function(){
          loadHtml(url, pageNo);
        });
      } else {
        loadHtml(url, pageNo);
      }
    });
  });

  function loadHtml(url, pageNo){
    $('.js_tmpDiv').load(url, { page_no:pageNo }, function(){
      var html = $('.js_tmpDiv').html();
      $('.js_loadingList').append(html);
      if (html == '') {
        showMsg('没有更多数据了');
      }
      $('.js_tmpDiv').html('');
    });
  }
})();