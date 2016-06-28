<?php 
/**
 * alltosun.com 清除用户
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-1-20 上午11:17:16 $
 * $Id: $
 */
require 'helper/AnCurl.php';
class Action
{
    public function clear_user()
    {
        $mobile = Request::getParam('mobile', '');
        $user_name = Request::getParam('user_name', '');
        if (!$mobile) {
            echo '没有手机号';
        }
        $user_info = _uri('user', array('mobile'=>$mobile, 'user_name'=>$user_name));
        if (!$user_info) {
            echo '此用户不存在';
        }
        $user_id = $user_info['id'];
        $store_info = _uri('store', array('user_id'=>$user_id));
        if ($store_info) {
            $store_id = $store_info['id'];
            _model('store')->delete(array('user_id'=>$user_id));
            _model('user_store')->delete(array('user_id'=>$user_id));
            
            // 删除设备绑定
            $relation_list = _model('store_device_relation')->getList(array('store_id'=>$store_id));
            if ($relation_list) {
                foreach ($relation_list as $k=>$v) {
                    $res_name = $v['res_name'];
                    $device_info = _uri($res_name, $v['res_id']);
                    $device_no = $device_info[$res_name.'_no'];
                    // AnCurl::exec('http://app.baobaot.com/api/test/device/test_clear_device', 'GET', array('device_no'=>$device_no));
                }
            } else {
                _model('store_device_record')->delete(array('store_id'=>$store_id));
            }
            
        }
        
        _model('role_user')->delete(array('user_id'=>$user_id));
        _model('user')->delete(array('user_id'=>$user_id));
        
        
    }
}


?>