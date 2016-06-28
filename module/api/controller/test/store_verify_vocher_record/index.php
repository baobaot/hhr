<?php
/**
* alltosun.com 核销记录列表接口测试 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 高昂 (gaoa@alltosun.com) $
* $Date: 2015-7-3 上午9:42:33 $
* $Id$
*/

require 'helper/AnCurl.php';

class Action
{
    /**
     * 核销接口测试
     * http://baobaotang.alltosun.net/api/test/store_verify_vocher_record/test_get_store_verify_vocher_list
     */
    public function test_get_store_verify_vocher_list()
    {
        $url = AnUrl('api/1/store_verify_vocher_record/get_store_verify_vocher_list');

        $data['token']   = 'QAZWSX';
        $data['time']    = time();
        $data['source']  = 1001;
        
        $data['page_no'] = Request::getParam('page_no', 1);
        $data['type']    = Request::getParam('type', '');
        $data['group_platform_id'] = Request::getParam('group_platform_id', 0);
        $data['sign']    = api_helper::encode_sign($data);

        echo AnCurl::exec($url, 'POST', $data);
    }

}

?>