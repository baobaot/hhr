<?php
/**
* alltosun.com  推广位测试接口
* ============================================================================
* 版权所有 (C) 2009-2015 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 张元昊 (zhangyh@alltosun.com) $
* $Date: 2016-01-13 15:16:06 $
* $Id$
*/
require 'helper/AnCurl.php';
class Action
{

    public function test_get_foucs_info()
    {
        $url = AnUrl('api/1/focus/get_foucs_info');
        $data['token'] = '2206869b7fcf3a147946d78a6b45ea1f';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['res_name'] = 'app_trade_cup';
        $data['num'] = 1;
        $data['store_id'] = 8;


        $data['sign']  = api_helper::encode_sign($data);
        $data['test_in'] = 1;
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }
}