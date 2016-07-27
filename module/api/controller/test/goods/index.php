<?php
/**
 * alltosun.com 商品接口测试 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: zhangyh (zhangyh@alltosun.com) $
 * $Date: 2015-11-30 15:29:22 $
 * $Id$
 */

require 'helper/AnCurl.php';
class Action
{
    public function test_get_goods_list()
    {
        $url = AnUrl('api/1/goods/get_store_goods_list');
        $data['token'] = '1afefc1681f9c0715cf2c2b55eeec280';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['store_id'] = 243;
        $data['page_no'] = 1;
        $data['sign']  = api_helper::encode_sign($data);
        $data['v'] = 2.0;
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }
}
?>