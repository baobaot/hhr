<?php
/**
 * alltosun.com  test.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2016-3-3 上午10:26:41 $
 * $Id$
 */
class Action
{
    public function __call($action = '', $params = array())
    {
        // 更新 store_goods_sku 价格
        echo '<pre>';
        $sku_list = _model('store_goods_sku')->getList(array(1=>1));
        if ($sku_list) {
            foreach ($sku_list as $key => $val) {
                $goods_info = _uri('goods', $val['goods_id']);
                if ($goods_info) {
                    var_dump(_model('store_goods_sku')->update($val['id'], array('market_price'=>$goods_info['market_price'])));
                }
            }
        }
    }
}