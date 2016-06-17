<?php
/**
 * alltosun.com  event_helper.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2016-1-8 下午7:00:46 $
 * $Id$
 */
class event_helper
{
    /**
     * 新活动推送
     * @param unknown_type $message_id
     * @param unknown_type $title
     */
    public static function push($message_id, $title)
    {
        // 执行推送
        $msg = array();

        $msg['res_id']   = $message_id;
        $msg['res_name'] = 'event';

        $tpl = message_center_helper::get_push_template('event', array('title'=>$title));
        $msg['content']  = $tpl['title'];

        // 全局消息，app需要
        $msg['role_id']  = 0;

        // 推送市场人员和经销商
        _widget('push')->send($msg, '', 'manage');

        // 推送商家段
        _widget('push')->send($msg, '', 'store');
    }
}