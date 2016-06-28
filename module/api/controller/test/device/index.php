<?php 
/**
 * alltosun.com 清楚设备
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-1-19 下午7:14:43 $
 * $Id: $
 */

/**
 * 清楚设备数据
 */
require 'helper/AnCurl.php';
class Action
{
    public function test_clear_device()
    {
        $device_no = Request::getParam('device_no', '');
        $res_name = machine_helper::get_device_type($device_no);
        $device_info = _uri($res_name, array($res_name.'_no'=>$device_no));
        if (!$device_info) {
        	echo '此设备码不存在';
        }
        $device_id = $device_info['id'];
        
        _model('store_device_record')->delete(array('res_id'=>$device_id, 'res_name'=>$res_name));
        _model('store_device_relation')->delete(array('res_id'=>$device_id, 'res_name'=>$res_name));
        
        echo _model($res_name)->update($device_id, array('status'=>0));
        
    }


}

?>