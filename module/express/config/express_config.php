<?php

/**
* alltosun.com  express_config.php for newbd
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* Author: 吴松键 (wusj@alltosun.com)
* Date: 15/2/4 下午8:35
*/

class express_config
{
    // 快递100key
    public static $express_key = 'f61ee56481ce55e3';

    // 爱快递key
    public static $express_ickd = array(
            'id' => 108827,
            'key'  => 'e76a308980c93dc8e4d6d85b746d24d4'
        );
    
    public static $express_list = array(
            array('name'=>'顺丰快递', 'code'=>'shunfeng'),
            array('name'=>'百世汇通', 'code'=>'huitongkuaidi'),
            array('name'=>'圆通速递', 'code'=>'yuantong'),
            array('name'=>'申通快递', 'code'=>'shentong'),
            array('name'=>'邮政小包', 'code'=>'youzhengguonei'),
            array('name'=>'EMS', 'code'=>'esm'),
            array('name'=>'EMS-国际', 'code'=>'emsguoji')
        );
}