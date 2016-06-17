<?php 
/**
 * alltosun.com 余额短信
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-5-23 上午11:26:17 $
 * $Id: $
 */
class user_money_message_widget
{
    public function add_user_money($user_info, $user_money, $extra = '')
    {
        if (!$user_info) {
            return false;
        }
        
        $msg_arr = array(
            'name'         => $user_info['realname'] ? $user_info['realname'] : $user_info['nickname'],
            'user_money'       => $user_money.'',
            'extra'        => $extra,
            'total_user_money' => $user_info['user_money'],
            'phone_num'    => '4008650003',
            'turn_to'      => '6'
        );
        
        $role_id = user_helper::get_user_role_id($user_info['id']);
        
        if ($role_id == user_config::AGENCY || $role_id == user_config::MARKETING) {
            $app_type = 'manage';
        } elseif ($role_id == user_config::STORE_MANAGER || $role_id == user_config::STORE_OWNER) {
            $app_type = 'store';
        } else {
            return false;
        }
        
        if ($user_money > 0) {
            $sms_res_name = 'admin_add_user_money';
        } elseif ($user_money < 0) {
            $sms_res_name = 'admin_minus_user_money';
        } else {
            return false;
        }
        
        aliysms_helper::sms_send('抱抱堂', $msg_arr, $user_info['mobile'], $sms_res_name);
        message_center_helper::get_config_add_message($sms_res_name, $msg_arr, $user_info['id'], $app_type, 0, 1, 'arrival');
        
        
    }
}


?>