<?php
/**
* 	配置账号信息
*/

class WxPayConf_pub
{
    //微信公众号身份的唯一标识。审核通过后，在微信发送的邮件中查看
    const APPID = 'wx4136a5512f49e4e5';
    //受理商ID，身份标识
    const MCHID = '1236093102';
    //商户支付密钥Key。审核通过后，在微信发送的邮件中查看
    const KEY = '38ddbb3c4e72e5ddc771f53780a3c2ep';
    //JSAPI接口中获取openid，审核后在公众平台开启开发模式后可查看
    const APPSECRET = '4c591018e2dc1cdced9fcb5c3d607b77';

    //=======【JSAPI路径设置】===================================
    //获取access_token过程中的跳转uri，通过跳转将code传入jsapi支付页面
    const JS_API_CALL_URL = 'http://huitaoche.alltosun.net/order/index.html';
    //const JS_API_CALL_URL = 'http://huitaoche.alltosun.net/pay/demo/js_api_call.php';

    //=======【证书路径设置】=====================================
    //证书路径,注意应该填写绝对路径
    const SSLCERT_PATH = '/data/svn_data/weixin/web/huitaoche/trunk/web/module/openapi/controller/wxpay/pay_v3/WxPayPubHelper/cacert/apiclient_cert.pem';
    const SSLKEY_PATH = '/data/svn_data/weixin/web/huitaoche/trunk/web/module/openapi/controller/wxpay/pay_v3/WxPayPubHelper/cacert/apiclient_key.pem';

    //=======【异步通知url设置】===================================
    //异步通知url，商户根据实际开发过程设定
    const NOTIFY_URL = 'http://huitaoche.alltosun.net/openapi/weixin/pay/notify.html';
    //const NOTIFY_URL = 'http://xiaoxiongtc.alltosun.net/pay/demo/notify_url.php';

    //=======【curl超时设置】===================================
    //本例程通过curl使用HTTP POST方法，此处可修改其超时时间，默认为30秒
    const CURL_TIMEOUT = 30;
}

?>