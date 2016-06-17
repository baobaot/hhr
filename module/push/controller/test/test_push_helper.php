<?php
/**
 * alltosun.com  test_push_helper.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2015-11-29 下午5:15:00 $
 * $Id$
 */

class Action
{
    // 测试获取设备ID
    // http://baobaotang.alltosun.net/push/test/test_push_helper/test_get_device_ids
    public function test_get_device_ids()
    {
        an_dump(push_helper::get_device_ids(1));
        an_dump(push_helper::get_device_ids(array(1, 2)));
    }

    // 保存用户和设备的关联
    // http://baobaotang.alltosun.net/push/test/test_push_helper/test_save_user_reg_id
    public function test_save_user_reg_id()
    {
        an_dump(push_helper::save_user_reg_id(8, 'cc', 'android'));
        an_dump(push_helper::save_user_reg_id(8, 'cd', 'ios'));

    }
}