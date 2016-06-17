<?php
/**
 * alltosun.com  up_store_goods.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2016-3-24 上午11:29:37 $
 * $Id$
 */
class Action
{
class Action
{
    public function __call($action = '', $params = array())
    {
        echo '<pre>';
        $goods_ids = array(31,30,29,28,27);
        //$store_goods_list  =_model('store_goods')->delete(array('goods_id' => $goods_ids));
        var_dump($store_goods_list);
/*
        if ($store_goods_list) {
            foreach ($store_goods_list as $k => $v) {
                $store_info = user_helper::get_user_info($v['user_id']);
                if ($store_info) {
                    $store_goods_list[$k]['store_title'] = $store_info['nickname'];
                    $store_goods_list[$k]['store_mobile'] = $store_info['mobile'];
                }
            }
        }
        print_r($store_goods_list);
*/
    }

    public function sku()
    {
        echo '<pre>';
        $goods_ids = array(31,30,29,28,27);
        //$store_goods_list  =_model('store_goods_sku')->delete(array('goods_id' => $goods_ids));
        var_dump(count($store_goods_list));
        /*if ($store_goods_list) {
            foreach ($store_goods_list as $k => $v) {
                $store_info = user_helper::get_user_info($v['user_id']);
                if ($store_info) {
                    $store_goods_list[$k]['store_title'] = $store_info['nickname'];

                }
            }
        }
        print_r($store_goods_list);
        */
    }
}