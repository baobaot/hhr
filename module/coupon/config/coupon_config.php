<?php

/**
* alltosun.com 优惠券配置文件 coupon_config.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 吴松键 (wusj@alltosun.com) $
* $Date: 2014-9-4 上午11:21:39 $
* $Id$
*/

class coupon_config
{
    const COUPON_AVAILABLE = 1;
    const COUPON_RECEIVE   = 2;
    const COUPON_USE       = 3;
    const COUPON_OVERDUE   = 4;

    static $coupon_status = array(
            '1' => '未领取',
            '2' => '已领取',
            '3' => '已使用',
            '4' => '不可用'
        );

    //导出表格每页数量
    static $excel_num_page = 2000;
    /**
     * 优惠券对应的商品ID
     */
    public static function general_coupon_goods_map()
    {
        if(ONDEV) {
            $map = array(
                            // x330
                            '28' => array(
                                            'KEEAxjepvqtEBnz' => array('type'=>'percent', 'discount'=>0.88)
                            ),
                            // x360
                            '30' => array(
                                            'rukyfZjt7Lkynd6' => array('type'=>'percent', 'discount'=>0.75)
                            )
            );
        } else {
            $map = array(
                            // x330
                            '3' => array(
                                            'KEEAxjepvqtEBnz' => array('type'=>'percent', 'discount'=>0.88)
                            ),
                            // x360
                            '9' => array(
                                            'rukyfZjt7Lkynd6' => array('type'=>'percent', 'discount'=>0.75)
                            )
            );
        }
        return $map;
    }


    public static $options_add_coupon = array(
                '1'  => '针对分类添加',
                '2'  => '针对商品添加'
        );
}
?>