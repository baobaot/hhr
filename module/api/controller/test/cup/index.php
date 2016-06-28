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
 * $Date: 2015-12-24 下午4:53:33 $
 * $Id$
 */
require 'helper/AnCurl.php';

class Action
{
    // http://baobaotang.alltosun.net/api/test/cup/get_cup_data
    public function get_cup_data()
    {
        $url = AnUrl('api/1/cup/get_cup_data');
        $data['token'] = '09f58b04c2ee11ed4c49efc39f4f1931';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['box_num'] = 33;
        $data['store_id'] = 1;
        $data['scale']   = json_encode(array(1=>12, 2=>2, 3=>20), 0);
        // $data['scale']   = '';
        $data['sign']  = api_helper::encode_sign($data);
        echo '<pre>';
        print_r($data);
        echo AnCurl::exec($url, 'POST', $data);
        var_dump(json_decode(AnCurl::exec($url, 'POST', $data)));
    }

    public function get_app_store_cup_data()
    {
        $url = AnUrl('api/1/cup/get_app_store_cup_data');
        $data['token'] = '40bce2d6011eddffcd96fb795d326498';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['box_num'] = 20;
        $data['store_id'] = 2;
        $data['sign']  = api_helper::encode_sign($data);
        // $data['scale']   = json_encode(array(1=>12, 2=>1, 3=>14, 4=>15, 5=>16, 6=>17), 0);
        $data['scale']   = '';
        //echo json_encode($data);
        echo AnCurl::exec($url, 'POST', $data);
    }


    public function get_app_dealer_stock()
    {
        $url = 'http://app.baobaot.com/api/1/cup/get_app_dealer_stock';
        $data['token'] = '2b5c9ab354e17af6d202e8ab25f85319';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['store_id'] = 2;
        $data['sign']  = api_helper::encode_sign($data);
        echo json_encode($data);
        //echo AnCurl::exec($url, 'POST', $data);
    }

}
?>