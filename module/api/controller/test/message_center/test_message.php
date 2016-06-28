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

// require 'helper/AnCurl.php';

class Action
{
    /**
     * 消息列表接口测试
     */
    public function test_get_message_list()
    {
        $url = AnUrl('api/1/message_center/get_message_list');
        $data['token']    = 'QAZWSX';
        $data['time']     = time();
        $data['source']   = 1001;
        $data['sign']     = api_helper::encode_sign($data);
        $data['page_no']  = 1;
        $data['res_name'] = 'group';
        echo  json_encode($data);
        
        echo AnCurl::exec($url, 'POST', $data);

        $arr = array('asdfasdfasdf','asdfasdfsdfasdf','asdfasdasdfasd','asdfadfasdfasdf');

        for($i=0; $i<20; $i++){
            an_dump($arr);
        }

        $new_arr = array();
        for ($i=0; $i < 100; $i++) { 
            $new_arr = array_merge($new_arr,$arr);
        }
        echo '<hr/>';
        an_dump($new_arr);
        echo '<hr/>';
        echo '<pre>';
        print_r($new_arr);
        echo '</pre>';
    }

    
    /**
     * 测试发送单人发推送
     */
    public function test_push()
    {
        $title      = Request::getParam('title', '测试公告');
        $mobile     = Request::getParam('mobile', '15555555555');
        $content    = Request::getParam('content', '测试公告内容');
        $user_id    = Request::getParam('user_id', 0);
        $res_name   = Request::getParam('res_name', 'notice');
        $app_type   = Request::getParam('app_type', 'manage');
        $push_range = Request::getParam('push_range', 8);
        $add_time   = date('Y-m-d H:i:s');
        if (!$user_id) {
            $user_info = _uri('user', array('mobile'=>$mobile));
            if ($user_info) {
                $user_id = $user_info['id'];
            } else {
                exit('没有此用户信息');
            }
        }
        
        $message = array();
        $message['title'] = $title;
        $message['content'] = $content;
        $message['res_name'] = $res_name;
        $message['add_time'] = $add_time;
        $message['user_id']  = $user_id;
        $message['push_range'] = $push_range;
        $id = _model('message_center')->create($message);
        if ($id) {
            $message['url']      = AnUrl('message_center/notice_detail?id='.$id);
            _model('message_center')->update($id, array('url'=>$message['url']));
        }
        
        //处理消息内容
        $msg = array();
        $msg['content']  = $message['title'];
        $msg['res_id']   = $id;
        $msg['res_name'] = $message['res_name'];
        if ($msg['res_name'] == 'notice' || $msg['res_name'] == 'event') {
            $msg['url'] = $message['url'];
        }
        
        _widget('push')->send($msg, $user_id, $app_type);
        
    }
    
}
?>