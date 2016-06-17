<?php
/**
 * alltosun.com newbd发送短信 sendsms.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 李维 (liw@alltosun.com) $
 * $Date: 2014-11-5 下午8:42:53 $
 * $Id$
*/

class sendsms
{
    //BechSMS平台上的accesskey
    private static $akey = '2643';
    private static  $skey = '291cd057c515502409808250b824e73999f2146d';

    /**
     * 发送短信
     * @param string $mobile
     * @param string $content
     * @todo 将短信记录在数据库 liw add 2014-11-05
     * @return Ambigous <string, mixed>
     */
    public static function send($mobile, $content)
    {
        $url ="http://sms.bechtech.cn/Api/send/data/json?accesskey=".self::$akey."&secretkey=".self::$skey."&mobile={$mobile}&content=".urlencode($content);
//         var_dump($url);
        return curl_request($url, 'get');
    }
}
?>