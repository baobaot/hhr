<?php
/**
 * alltosun.com  machine_helper.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2016-1-15 下午12:24:03 $
 * $Id: adbox_helper.php 162372 2016-01-15 04:24:15Z wangdk $
 */
class adbox_helper
{
    /**
     * 保存用户设备的操作
     * @param unknown_type $store_id  店铺ID
     * @param unknown_type $res_name  设备相关
     * @param unknown_type $res_id    设备ID
     * @param unknown_type $desc      0 =>出厂，1=>停用，2=>绑定， 3=>损坏
     */
    public static function save_user_device_record($store_id,$devid,$type, $res_name, $res_id, $status, $unbind_reason = '', $extra = '')
    {
        $data['store_id'] = $store_id;
        $data['dev_id'] = $devid;
        $data['type']   = $type;
        $data['res_name'] = $res_name;
        $data['res_id']   = $res_id;
        $data['status']   = $status;
        $data['add_time'] = date('Y-m-d H:i:s');
        $data['unbind_reason'] = $unbind_reason;
        $data['extra'] = substr($extra, 0, 200);

        return _model('store_device_record')->create($data);
    }

    /**
     * 保存设备店铺的绑定关系
     */
    public static function save_store_device_relation($store_id,$devid,$type, $res_name, $res_id, $status)
    {
        $data['store_id'] = $store_id;
        $data['dev_id'] = $devid;
        $data['type']   = $type;
        $data['res_name'] = $res_name;
        $data['res_id']   = $res_id;
        $data['status']   = $status;
        $data['add_time'] = date('Y-m-d H:i:s');
        return _model('store_device_relation')->create($data);
    }

   /**
    * 返回广告机信息
    * @param unknown_type $adbox_no
    * @return unknown
    */
   public static function update_status($adbox_no, $status)
   {
       return _model('device')->update(array('type'=>'AD'), array('status'=>$status));
   }

   /**
    * 获取广告机id
    */
   public static function get_adbox_id($adbox_no)
   {
       if (!$adbox_no) {
            return false;
       }

       $adbox_info = _uri('device')->update(array('type'=>'AD'));
       if ($adbox_info) {
       	    return $adbox_info['id'];
       } else {
           return 0;
       }

   }
}