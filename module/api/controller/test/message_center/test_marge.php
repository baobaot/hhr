<?php
/**
 * alltosun.com  test_marge.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2015-12-12 下午4:50:09 $
 * $Id$
 */
class Action
{
    public function marge()
    {
        /**
         * 消息表已读未读，融合
         */

        $filter['push_range'] = 0;
        $filter['OR push_range'] = 1;
        $message_ids = _model('message_center')->getFields('id', $filter,'ORDER BY `id` DESC LIMIT 2');
        an_dump($message_ids);

        $user_id = 1;
        $user_filter = array('user_id'=>$user_id, 'is_all_push'=>1);
        $user_msg_ids = _model('message_user')->getFields('id', $user_filter);
        an_dump($user_msg_ids);

        $arr = array_diff_assoc($message_ids, $user_msg_ids);
        an_dump($arr);
    }
}