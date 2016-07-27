<?php
/**
* alltosun.com 市场人员
* ============================================================================
* 版权所有 (C) 2009-2015 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 张元昊 (zhangyh@alltosun.com) $
* $Date: 2015-12-09 14:55:41 $
* $Id$
*/

require 'helper/AnCurl.php';
class Action
{

    /**
     * 测试解约和恢复市场人员
     */
    public function test_change_people_status()
    {
        $url = AnUrl('api/1/dealers/change_people_status');
        $mobile = Request::getParam('mobile', '18181818181');
        $user_list = user_helper::get_user_list_by_mobile($mobile);
        var_dump($user_list);
        $user_info = $user_list[0];
        $data['token'] = $user_info['token'];
        $data['source'] = '1001';
        $data['time'] = time();
        $data['marketing_status'] = Request::getParam('marketing_status', 0);
        $data['marketing_id'] = Request::getParam('marketing_id', $user_info['id']);
        $data['sign'] = api_helper::encode_sign($data);
        $res = AnCurl::exec($url, 'POST', $data);
        echo '<pre>';
        var_dump($res);
    }
}
?>