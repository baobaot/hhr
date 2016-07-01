<?php

/**
* alltosun.com 活动方法 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 张元昊 (zhangyh@alltosun.com) $
* $Date: 2015-07-23 01:49:20 $
* $Id$
*/

class events_helper
{
    public static function get_qualification($goods_id, $is_cart = false)
    {
        $cheers_goods_list = events_config::$cheers_purchase_list;
        if(isset($cheers_goods_list[$goods_id])) {

            $user_id = user_helper::get_user_id();
            if(!$user_id) {
                return array('请先登录，然后再购买此商品！', 'error', AnUrl('user/login'));
            }
            $cheers_purchase_info = _model('cheers_purchase')->read(array('user_id'=>$user_id, 'goods_id' => $goods_id));
            if(!$cheers_purchase_info) {
                return array('您没有抢购资格，无法购买此商品！', 'error', AnUrl(''));
            } else {
                if(!$is_cart) {
                    $filter = array(
                        'goods_id' => $goods_id,
                        'user_id'  => $user_id,
                        'status'   => 1
                      );
                    $order_relation_info = _model('order_relation')->read($filter);
                    if($order_relation_info) {
                      return array('您已经下单或者购买过此商品了，没有抢购资格无法继续购买！', 'error', AnUrl('cart'));
                    }
                }
            }
            return true;
        }
        return false;
    }
}