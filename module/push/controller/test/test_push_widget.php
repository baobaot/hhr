<?php
/**
 * alltosun.com  test_push_widget.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2015-11-29 下午6:02:45 $
 * $Id$
 */

class Action
{
    public function test_send()
    {
        $msg = array('content'=>'广播', 'res_id'=>'10010', 'res_name'=>'event');
        $user_ids = array(44898);
        an_dump(_widget('push')->send($msg, $user_ids, 'manage'));
    }

    public function test_user_send()
    {
        $msg = '单用户推送';
        $user_ids = '44898';
        an_dump(_widget('push')->send($msg, $user_ids, 'manage'));
    }

    public function test_update_tag()
    {
        var_dump(_widget('push')->update_device_tags('021bab15d5d', 'add', 'wangdk'));
    }

    // http://baobaotang.alltosun.net/push/test/test_push_widget/test_get_device_tags
    public function test_get_device_tags()
    {
        var_dump(_widget('push')->get_device_tags('021bab15d5d'));
    }
}
?>