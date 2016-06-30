<?php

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
