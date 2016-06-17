<?php 
/**
 * alltosun.com 发送短信专用
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-4-30 上午11:23:06 $
 * $Id: $
 */

class Action
{
    /**
     * 发给所有合伙人
     */
    public function send_all_dealer()
    {
        $sms_res_name = Request::getParam('sms_res_name', 'new_app_for_dealer');
        $is_send = Request::getParam('is_send', 0);
        
        $filter = array();
        if ($is_send) {
            $filter['`dealer_level` > '] = 0;
            $filter['is_enable'] = 1;
        } else {
            $filter['mobile'] = '15555555555';
            $filter['mobile'] = '18844100485';
        }
        
        $dealer_list = _model('user')->getList($filter);
        if ($dealer_list) {
            foreach ($dealer_list as $k=>$v) {
                if (!$v['bbcoin']) {
                    continue;
                }
                // 敬爱的合伙人${name}，您的抱抱币 ${bbcoin_num}个 已核实并发放到您的APP账户中，可在合伙人端首页左上角名字处查看，抱抱币可用于抵扣进货，将在${month}月发布的最新版本内开放使用，目前仅供查询，请留意最新版发布告知并及时下载，抱抱币如有疑问请联系${phone_num} 转${turn_to}。感谢您的支持，谢谢。
                // 将在5月发布的最新版本内开放使用，目前仅供查询，请留意最新版发布告知并及时下载，抱抱币如有疑问请联系400-865-0003 转6。感谢您的支持，谢谢。
                $msg_arr = array();
                $msg_arr['name'] = $v['realname'] ? $v['realname'] : $v['nickname'];
                $msg_arr['bbcoin_num'] = $v['bbcoin'].'';
                $msg_arr['month'] = '5';
                $msg_arr['phone_num'] = '400-865-0003';
                $msg_arr['turn_to'] = '6';
                
                aliysms_helper::sms_send('抱抱堂', $msg_arr, $v['mobile'], $sms_res_name);
                message_center_helper::get_config_add_message($sms_res_name, $msg_arr, $v['id'], 'manage', '', 0, 'arrival');
                
            }
        }
        
        echo '发送成功';
    }
    
    
    /**
     * 发给所有的影院端
     */
    public function send_all_movie_store()
    {
        // new_app_for_movie_store
        $sms_res_name = Request::getParam('sms_res_name', 'new_app_for_movie_store');
        $is_send = Request::getParam('is_send', 0);
        
        $list = array();
        if ($is_send) {
            $store_filter['type'] = 100;
            $store_filter['is_delete'] = 1;
            $store_list = _model('store')->getFields('user_id', $store_filter);
        } else {
            $dealer_info = user_helper::get_user_info_by_mobile('15555555555');
            $dealer_info = user_helper::get_user_info_by_mobile('18844100485');
            $store_filter['type'] = 100;
            $store_filter['agency_id'] = $dealer_info['id'];
            $store_list = _model('store')->getFields('user_id', $store_filter);
        }
        
        $owner_store_list = _model('store')->getFields('owner_id', $store_filter);
        $list = array_unique(array_merge($store_list, $owner_store_list));
        
        $i = 0;
        if ($list) {
            foreach ($list as $k=>$v) {
                $user_info = user_helper::get_user_info($v);
                if (!$user_info) {
                    continue;
                }
                $msg_arr = array('name'=>$user_info['realname']);
                aliysms_helper::sms_send('抱抱堂', $msg_arr, $user_info['mobile'], $sms_res_name);
                message_center_helper::get_config_add_message($sms_res_name, $msg_arr, $v, 'store', '', 0, 'arrival');
                echo $i++,'<br/>';
            }
        }
        
        echo '发送成功';
    }
}


?>