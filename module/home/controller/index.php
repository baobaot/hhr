<?php

/**
* alltosun.com 个人中心控制器 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 吴松键 (wusj@alltosun.com) $
* $Date: 2014-9-10 上午10:15:50 $
* $Id$
*/

class Action
{

    public function index()
    {
	exit;
        $store_id = 1;

        $goods_list = _model('goods')->getList(array(1=>1));
        $store_goods_sku_list = _model('store_goods_sku')->getList(array('store_id'=>$store_id));
        foreach ($store_goods_sku_list as $k => $v) {
            foreach ($goods_list as $val) {
                if ($v['goods_id'] == $val['id']) {
                    $result = _model('store_goods_sku')->update($v['id'], array('price'=>$val['market_price']));
                    an_dump($result);
                }
            }
        }
    }
}
?>
