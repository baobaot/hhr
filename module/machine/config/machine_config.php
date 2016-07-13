<?php
/**
 * alltosun.com 用户配置文件 machine_config.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 刘德洪 (Liudh@alltosun.com) $
 * $Date: $
 * $Id$
*/

class machine_config
{
    // 爆米花状态
    public static $status_list = array(
            0 => '未激活',
            1 => '停用',
            2 => '已绑定',
            3 => '损坏',
            4 => '已发货',
            5 => '入库',
            6 => '生产完成',
    );

    // 设备类型(类型即为表名)
    public static $type_list = array(
        'machine',
        'adbox',
        'ibeacon',
        'game_table'
    );
    
    // 允许显示的类型(表名)
    public static $allow_type_list = array(
        'machine',
        'adbox',
        'game_table',
        'ibeacon'
    );
    
    // 允许绑定(类型不同于表名)
    public static $allow_bind_list = array(
        'old_machine' => 1,
        'machine'     => 1,
        'adbox'       => 1,
        'game_table'  => 1,
        'ibeacon'     => 1
    );
    
    // 设备实际类型(和表名不同)
    public static $res_name_list = array(
        'old_machine',
        'machine',
        'adbox',
        'ibeacon',
        'game_table'
    );
    
    // 设备类型对应的名称(和表名不对应)
    public static $res_name_str_list = array(
        'old_machine' => '一代保温箱',
        'machine'     => '二代保温箱',
        'adbox'       => '广告机',
        'ibeacon'     => 'ibeacon',
        'game_table'  => '游戏桌'
    );

    //设备前缀数据库关系
    public  static  $device_prefix = array(
        'ZX' => 'machine', //I代保温箱
        'MX' => 'machine', //II代保温箱
        'AD' => 'adbox', //液晶屏设备A款
        'TA' => 'game_table', //游戏娱乐桌
        'CM' => '', //自动咖啡机
        'OS' => 'ibeacon', //外置iBeacon
    );
}
