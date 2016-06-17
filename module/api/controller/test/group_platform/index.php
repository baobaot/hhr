<?php
/**
 * alltosun.com  index.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2015-11-29 下午12:17:43 $
 * $Id$
 */

require 'helper/AnCurl.php';
class Action
{
    public function  test_get_group_platform_list()
    {
        $url = AnUrl('api/1/group_platform/get_group_platform_list');
        $data['token'] = 'QAZWSX';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        echo AnCurl::exec($url, 'POST', $data);
    }
}
