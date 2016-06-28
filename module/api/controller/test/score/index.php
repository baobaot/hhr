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
 * $Date: 2015-11-29 上午11:46:24 $
 * $Id$
 */

require 'helper/AnCurl.php';
class Action
{   
    // 测试积分列表
    public function  test_get_score_record_list()
    {
        $url = AnUrl('api/1/score/get_score_record_list');
        $data['token'] = 'QAZWSX';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        echo AnCurl::exec($url, 'POST', $data);
    }
    
    // 测试列表返回值
    public function test_record_list()
    {
        $user_info = _uri('user', array('mobile'=>'15066630335'));
        $res = _widget('score_record')->get_score_record_list($user_info['id'], 1);
//         echo '<hr/>';
        echo json_encode($res);
    }
    
    /**
     * 测试积分规则的接口
     */
    // 测试积分列表
    public function  test_get_score_rule_list()
    {
        $url = AnUrl('api/1/score/get_score_rule_list');
        $data['token'] = 'QAZWSX';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        echo AnCurl::exec($url, 'POST', $data);
    }
    
    //测试积分增加接口
    public function test_change_score()
    {
        $url = AnUrl('api/1/score/change_score');
        $data['token'] = 'QAZWSX';
        $data['time']  = time();
        $data['source'] = 1001;
        $data['sign']   = api_helper::encode_sign($data);
        $data['store_id'] = 1;
        $data['order_id'] = 10;
        $data['score'] = 100;
        $data['res_id'] = 2;

        echo AnCurl::exec($url, 'POST', $data);
        
    }

    //测试积分增加接口
    public function test_score_format()
    {
        $url = AnUrl('api/1/score/score_format');
        $data['token'] = '0adcbebe02e3c1a308d5665fa4fd041b';
        $data['time']  = time();
        $data['source'] = 1001;
        $data['store_id'] = 2;
        $data['box_num'] = 100;
        $data['price']  = '120.00';
        $data['sign']   = api_helper::encode_sign($data);
        echo AnCurl::exec($url, 'POST', $data);
        
    }
    
}
?>