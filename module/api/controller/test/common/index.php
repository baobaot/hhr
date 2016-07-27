<?php
/**
 * alltosun.com 用户接口测试 index.php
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
    // http://baobaotang.alltosun.net/api/test/common/test_upload_img
    public function test_upload_img()
    {
        $url = AnUrl('api/1/common/upload_img');
        $data['time']   = time();
        $data['source'] = 1001;
        $data['token'] = '151515';

        $file = 'http://upload.mcchina.com/2015/1119/1447922489249.jpg';
        $data['data']  = file_get_contents($file);
        $data['data']  = base64_encode($data['data']);

        $data['sign']  = api_helper::encode_sign($data);


        $json_param = AnCurl::exec($url, 'POST', $data);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        echo $json_param;
    }

    public function echo_image()
    {

    }
}
?>