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

require_once 'helper/AnCurl.php';

class Action
{
    /**
     * 消息分类列表接口测试
     */
    public function test_get_message_center_list()
    {
        $url = 'http://app.baobaot.com/api/1/message_center/get_message_center_list';
        $data['token'] = Request::getParam('token', 'c48afe03f46a1795dce99bddc01e00c4');
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $data['page_no'] = 1;
        echo AnCurl::exec($url, 'POST', $data);
    }



    /**
     * 消息分类列表接口测试
     */
    public function test_get_message_center_list_local()
    {
        $user_info = _uri('user', array('mobile'=>'18844100485'));
        $res_name = Request::getParam('res_name', 'arrival');
        $res = _widget('message_center')->get_message_list($user_info['id'], $res_name, 1);
//         echo '<hr/>';
        echo json_encode($res);
    }


    public function test_get_unread_message_num()
    {
        $user_list = _model('user')->getList(array('mobile'=>'18844100485'));
        foreach ($user_list as $k=>$user_info) {
            echo message_center_helper::get_unread_message_num($user_info['id']);
            echo '<br/>';
            
        }
//         $res_name = Request::getParam('res_name', 'arrival');
    }

    /**
     * 消息列表接口测试
     */
    public function test_get_message_list()
    {
        $url = AnUrl('api/1/message_center/get_message_list');
        $data['token']    = Request::getParam('token', '29dd59345c1319f04f71a4144fa6efdb');
        $data['time']     = time();
        $data['source']   = 1001;
        $data['sign']     = api_helper::encode_sign($data);
        $data['page_no']  = Request::getParam('page_no', 1);
        $data['res_name'] = Request::getParam('res_name', 'group');
        echo AnCurl::exec($url, 'POST', $data);
    }


    /**
    * 测试返回用户未读消息数接口
    */
    public function test_get_not_read_message_num()
    {
        $token = Request::getParam('token', '44f53ef772bc7f29afaa15c36a093784');
        $user_info = user_helper::get_user_info_by_token($token);
        $res = message_center_helper::get_unread_message_num($user_info['id']);
        echo '<pre>';
        print_r($user_info);
        echo '</pre>';
        var_dump($res);
    }

    /**
     * 获取消息列表
     */

    public function test_store_message()
    {
        $order_id = '23456654321234';
        $mobile = '15010951593';
        $replace_arr = array('order_id' => $order_id, 'phone_num' => $mobile);
        aliysms_helper::sms_send('抱抱堂', $replace_arr, '15066630335', 'SMS_3495033');
        //发推送消息以及站内信
        $return_data = message_center_helper::get_config_add_message('store_delivery_finished', $replace_arr, '44925', 'store', $order_id, 1, 'arrival');
        var_dump($return_data);
    }

}

?>