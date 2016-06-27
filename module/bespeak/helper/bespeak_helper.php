<?php

/**
* alltosun.com 商品静态方法 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 吴松键 (wusj@alltosun.com) $
* $Date: 2014-8-8 下午12:36:18 $
* $Id$
*/

class goods_helper
{
    public static function get_sku_list($goods_id = 0) {
        if (!$goods_id) {
            return false;
        }

        $list = array();
        $list = _model('sku')->getList(array('goods_id'=>$goods_id));

        foreach ($list as $k=>$v) {
            $sku_relation_list = _model('sku_relation')->getList(array('sku_id'=>$v['id']));
            foreach ($sku_relation_list as $k1=>$v1) {
                $list[$k]['property'][$v1['property_id']] = $v1['property_value_id'];
            }
        }

        return $list;
    }

    public static function create_sku_snapshot($sku_id, $order_relation_id) {
        if (!$sku_id) {
            return false;
        }

        if (!$order_relation_id) {
            return false;
        }

        $sku_info = _uri('sku', array('id'=>$sku_id, 'status'=>1));
        $order_relation_info = _uri('order_relation', array('id'=>$order_relation_id, 'status'=>1));

        if (!$sku_info) {
            return false;
        }

        if (!$order_relation_info) {
            return false;
        }

        $goods_info = _uri('goods', array('id'=>$sku_info['goods_id']));

        $sku_info['sku_reltion_list'] = _model('sku_relation')->getList($sku_info['id']);
        $info = array(
                'order_id'=>$order_relation_info['order_id'],
                'order_relation_id'=>$order_relation_info['id'],
                'sku_id'=>$sku_info['id'],
                'goods_id'=>$sku_info['goods_id'],
                'goods_title'=>$goods_info['title'],
                'sku_code'=>$sku_info['sku_code'],
                'market_price'=>$goods_info['market_price'],
                'price'=>$sku_info['price'],
                'stock'=>$sku_info['stock'],
                'view_order'=>$sku_info['view_order'],
                'status'=>1,
                'goods_data'=>json_encode($goods_info),
                'sku_content_data'=>json_encode($sku_info),
        );

        $id = _model('sku_snapshot')->create($info);
        return $id;
    }

    /**
     *通过商品的sku价格  查询商品的id号
     *@return array() 商品id数组
     */
    public static function get_goods_by_price($start_price = 0,$end_price = 0)
    {
        $goods_ids       = _model('goods')->getFields('id', array('`id` > ' => 0));
        $lower_goods_ids = array();
        $upper_goods_ids = array();
        if ($start_price) {
            $lower_goods_ids = _model('sku')->getFields('goods_id', array(' `price` < '=>(int)$start_price));

        }
        if ($end_price) {
            $upper_goods_ids = _model('sku')->getFields('goods_id', array(' `price` > '=>(int)$end_price));
        }

        $new_goods_ids = array_diff($goods_ids, array_unique($lower_goods_ids), array_unique($upper_goods_ids));

        return $new_goods_ids;
    }

    /**
     *通过商品的id  查询商品的价格区间
     *@param string $type  最大值或最小值 或区间
     *@return string 商品价格区间
     */
    public static function get_price_by_id($id, $type = '')
    {
        if (!$id) {
            return false;
        }

        $sku_prices = _model('sku')->getFields('price', array('goods_id'=>(int)$id));

        if ($sku_prices) {
            if ($type == '') {
                return min($sku_prices).'.00--'.max($sku_prices).'.00';
            } elseif($type == 'max') {
                return max($sku_prices);
            } elseif($type == 'min') {
                return min($sku_prices);
            }

        }

        return;
    }

    /**
     *通过商品的id  查询商品的市场价价格区间
     *@return string 商品市场价价格区间
     */
    public static function get_market_price_by_id($id)
    {
        if (!$id) {
            return false;
        }

        $sku_market_prices = _model('sku')->getFields('market_price', array('goods_id'=>(int)$id));

        if ($sku_market_prices) {
            return max($sku_market_prices);
        }

        return;
    }

    /**
     *通过商品的id  查询商品的总库存
     *@return int 商品的总库存
     */
    public static function get_stock_by_id($id)
    {
        if (!$id) {
            return false;
        }

        $sku_stocks = _model('sku')->getFields('stock', array('goods_id'=>(int)$id));

        if ($sku_stocks) {
            return array_sum($sku_stocks);
        }

        return;
    }

    /**
     * 查询所有库存大于0的商品ids
     */
    public function get_goods_ids_by_stock()
    {
        $all_goods_ids = _model('goods')->getFields('id', array('status'=>1, 'is_sale'=>1));
        $goods_ids = array();
        foreach ($all_goods_ids as $k=>$v){
            if (goods_helper::get_stock_by_id($v) > 0) {
                $goods_ids[] = $v;
            }
        }

        if (empty($goods_ids)) {
            return false;
        }

        return $goods_ids;
    }

    /**
     *通过商品的id  获取商品的最新快照id
     *@return string 标题
     */
    public static function get_snapshot_id($goods_id)
    {
        if (!$goods_id) {
            return false;
        }

        $goods_snapshot_list = _model('goods_snapshot')->getList(array('goods_id'=>$goods_id), ' ORDER BY `add_time` DESC ');
        if (empty($goods_snapshot_list)) {
            return false;
        }

        return $goods_snapshot_list[0]['id'];
    }

    /**
     *通过商品id获取有顺序的属性列表
     *@return array 商品有顺序的属性列表
     */
    public static function get_property_by_id($id)
    {
        if (!$id) {
            return false;
        }

        $property_ids = _model('sku_relation')->getFields('property_id', array('goods_id'=>(int)$id), ' GROUP BY property_id ');
        if (!empty($property_ids)) {
            //通过icon表 确定第一个显示的属性
            $icon_relation_id = _uri('icon_relation', array('goods_id'=>$id));
            foreach ($property_ids as $k=>$v) {
                $property_value_ids = _model('property_value')->getFields('id', array('property_id'=>$v));
                if (in_array($icon_relation_id, $property_value_ids)) {
                    $first_property_id = $v;
                    unset($property_ids[$k]);
                    array_unshift($property_ids, $first_property_id);
                    break;
                }
            }

            $property_list = _model('property')->getList($property_ids);
            foreach ($property_list as $k=>$v) {
                $tmp = $property_list[0];
                if($v['title'] == '颜色') {
                    $property_list[0] = $v;
                    $property_list[$k] = $tmp;
                }
            }
        } else {
            $property_list = array();
        }


        return $property_list;
    }

    /**
     *通过商品id获取属性icon列表
     *@return array 商品属性列表
     */
    public static function get_icon_by_id($id)
    {
        if (!$id) {
            return false;
        }

        $property_value_ids = _model('sku_relation')->getFields('property_value_id', array('goods_id'=>(int)$id), ' GROUP BY property_value_id ');
        $icon_relation_list = _model('icon_relation')->getList(array('goods_id'=>(int)$id, 'property_value_id'=>$property_value_ids));
        foreach ($icon_relation_list as $k=>$v) {
            $file_info = _uri('attachment', $v['attachment_id']);
            $icon_list[$v['property_value_id']]['property_value_id'] = $v['property_value_id'];
            $icon_list[$v['property_value_id']]['attachment_path'] = $file_info['path'];
            $icon_list[$v['property_value_id']]['attachment_id']   = $file_info['id'];
        }

        return $icon_list;
    }

    /**
     *通过商品id获取属性value列表
     *@return array 商品属性value列表
     */
    public static function get_property_value_by_id($id)
    {
        if (!$id) {
            return false;
        }

        $property_value_list = _model('sku_relation')->getList(array('goods_id'=>(int)$id), ' GROUP BY property_value_id ');
        foreach ($property_value_list as $k=>$v) {
            $new_list[$v['property_value_id']] = $v;
        }

        return $new_list;
    }

    /**
     *通过商品id和属性id获取属性value列表
     *@return array 商品属性value列表
     */
    public static function get_property_value_by_property_id($goods_id, $property_id)
    {
        if (!$goods_id) {
            return false;
        }
        $filter = array(
                'goods_id'    => $goods_id,
                'property_id' => $property_id
            );
        $property_value_list = _model('sku_relation')->getList($filter, ' GROUP BY property_value_id ');

        return $property_value_list;
    }

    /**
     *通过skuid 获取有顺序的商品属性value列表
     *@return array 商品属性value列表
     */
    public static function get_property_value_by_sku_id($sku_id)
    {
        if (!$sku_id) {
            return false;
        }

        $property_value_list = _model('sku_relation')->getList(array('sku_id'=>(int)$sku_id));
        $new_list = array();
        if (!empty($property_value_list)) {
            $property_list = goods_helper::get_property_by_id($property_value_list[0]['goods_id']);
            foreach ($property_list as $k=>$v) {
                foreach ($property_value_list as $key=>$value) {
                    if ($value['property_id'] == $v['id']) {
                        $new_list[] = $property_value_list[$key];
                    }
                }
            }
        }

        return $new_list;
    }

    /**
     *通过skuid 获取sku图片
     *@return array sku图片
     */
    public static function get_sku_cover_by_sku_id($sku_id)
    {
        if (!$sku_id) {
            return false;
        }

        $filter = array('res_name'=>'sku', 'res_id'=>$sku_id);
        $file_relation_list = _model('attachment_relation')->getList($filter);
        if (!empty($file_relation_list)) {
            $file_relation_info = $file_relation_list[0];
            $file_path = _uri('attachment', array('id'=>$file_relation_info['attachment_id']), 'path');
        } else {
            $file_path = '';
        }

        return $file_path;
    }

    /**
     *通过goodsid 获取goods图片
     *@return array goods图片
     */
    public static function get_goods_image_list($id)
    {
       if (!$id) {
            return false;
        }

        $file_relation_ids = _model('attachment_relation')->getFields('attachment_id', array('res_name'=>'goods', 'res_id'=>$id));
        if (!empty($file_relation_ids)) {
            $file_list = _model('attachment')->getList($file_relation_ids);
        } else {
            $file_list = array();
        }

        return $file_list;
    }

    /**
     *通过skuId 获取属性值
     *@return string 如  颜色：红色  规格：大
     */
    public static function get_sku_property_value($sku_id)
    {
        if (!$sku_id) {
            return '';
        }

        $property_value = '';
        $list = self::get_sku_property_list($sku_id);
        foreach ($list as $k=>$v) {
            $property_value .= $v['title'].':'.$v['value'].' ';
        }

        return $property_value;
    }

    public static function get_sku_property_list($sku_id)
    {
        if (!$sku_id) {
            return array();
        }

        $property_list = array();
        $list = _model('sku_relation')->getList(array('sku_id'=>$sku_id));

        if (!empty($list)) {
            foreach ($list as $k=>$v) {
                $property_title = _uri('property', $v['property_id'], 'title');
                $property_list[$property_title['id']]['title'] = $property_title;
                $property_list[$property_title['id']]['value'] = $v['tmp_value'];
            }
            krsort($property_list);
        }

        return $property_list;
    }

    /**
     *通过goodsid 获取当前商品评论总数
     *@return int
     */
    public static function get_comment_total($goods_id)
    {
        if (!$goods_id) {
            return 0;
        }

        $goods_snapshot_ids = _model('goods_snapshot')->getFields('id', array('goods_id'=>$goods_id));

        $comment_total = 0;
        foreach ($goods_snapshot_ids as $k=>$v) {
            $comment_total += _model('comment')->getTotal(array('res_id'=>$v, 'res_name'=>'goods_snapshot', 'status'=>1));
        }

        return $comment_total;
    }

    /**
     *通过goodsid 获取当前商品评论的 快照ids列表
     *@return array();
     */
    public static function get_comment_res_ids($goods_id)
    {
        if (!$goods_id) {
            return 0;
        }

        return _model('goods_snapshot')->getFields('id', array('goods_id'=>$goods_id));
    }

    /**
     * 通过属性值ids获取商品sku_id
     */
    public static function get_sku_id($property_value_ids){
        if (empty($property_value_ids)) {
            return false;
        }

        $sku_ids = _model('sku_relation')->getFields(array('property_value_id'=>$property_value_ids));
        $olny_sku_ids = array_unique($sku_ids);

        if (count($olny_sku_ids) == 1) {
            return $olny_sku_ids[0];
        }

        return false;
    }

    /**
     * 获取某系列下 一件最新推荐的商品的封面图
     */
    public static function get_goods_by_series($series_id)
    {
        $goods_list = _model('goods')->getList(array('series_id'=>$series_id, 'recommend'=>1), ' ORDER BY `add_time` DESC LIMIT 1');

        $cover = $goods_list[0]['cover'];
        $cover = _uri('file', $cover, 'path');

        return $cover;
    }

    /**
     * 通过goodsid 获取商品图片
     */
    public static function get_goods_cover($goods_id = '')
    {
        if (!$goods_id) {
            return '';
        }

        $sku_ids = _model('sku')->getFields('id', array('goods_id'=>$goods_id));

        $file_path = goods_helper::get_sku_cover_by_sku_id($sku_ids);
        if (!$file_path) {
            $cover      = _uri('goods', array('id'=>$goods_id), 'cover');
            $file_path = _uri('attachment', array('id'=>$cover), 'path');
        }

        if (!$file_path) {
            return '';
        }

        return $file_path;
    }

    public static function sku_cover($sku_id)
    {
        if (!$sku_id) {
            return '';
        }

        $file_path = goods_helper::get_sku_cover_by_sku_id($sku_id);
        if (!$file_path) {
            $goods_id  = _uri('sku', array('id'=>$sku_id), 'goods_id');
            $cover     = _uri('goods', array('id'=>$goods_id), 'cover');
            $file_path = _uri('attachment', array('id'=>$cover), 'path');
        }

        if (!$file_path) {
            return '';
        }

        return $file_path;
    }

    /**
     * 获取goods_relation信息
     * @param $goods_id
     * @param $realtion_goods_id
     * @return array
     */
    public static function get_goods_relation_info($goods_id, $realtion_goods_id)
    {
        if (!$goods_id || !$realtion_goods_id) {
            return array();
        }

        $info = _uri('goods_relation', array('goods_id'=>$goods_id, 'relation_goods_id'=>$realtion_goods_id));
        if ($info) {
            return $info;
        }

        return array();
    }

    /**
     * 通过商品id 获取 关联商品ids
     * @param $goods_id
     * @return array
     */
    public static function get_goods_relation_ids($goods_id)
    {
        if (!$goods_id) {
            return array();
        }

        $relation_ids = _model('goods_relation')->getFields('relation_goods_id', array('goods_id'=>$goods_id));

        if ($relation_ids) {
            return $relation_ids;
        }

        return array();
    }

    /**
     * 通过主商品id 获取关联商品列表
     * @param $goods_id
     * @return array
     */
    public static function get_goods_relation_list($goods_id)
    {
        if (!$goods_id) {
            return array();
        }

        $list = _model('goods_relation')->getList(array('goods_id'=>$goods_id));

        if ($list) {
            foreach ($list as $k=>$v) {
                $goods_info = _uri('goods', array('id'=>$v['relation_goods_id']));
                $list[$k]['title'] = $goods_info['title'];
                $list[$k]['price'] = $goods_info['price'];
                $list[$k]['cover'] = $goods_info['cover'];
                $sku_ids = self::get_sku_ids_by_goods_id($v['relation_goods_id']);
                $list[$k]['sku_ids'] = join(',', $sku_ids);
                $list[$k]['sku_num'] = count($sku_ids);
            }

            return $list;
        }

        return array();
    }

    public static function get_sku_ids_by_goods_id($goods_id)
    {
        if (!$goods_id) {
            return array();
        }

        $sku_ids = _model('sku')->getFields('id', array('goods_id'=>$goods_id));

        return $sku_ids;
    }

    public static function get_only_sku_id($goods_id)
    {
        if (!$goods_id) {
            return '';
        }

        $sku_ids = self::get_sku_ids_by_goods_id($goods_id);

        if ($sku_ids) {
            return $sku_ids[0];
        }

        return '';
    }

    /**
     * 是否是加价购
     * @param $goods_id
     * @return bool
     */
    public static function is_relation($goods_id)
    {
        if (!$goods_id) {
            return false;
        }

        $info = _uri('goods_relation', array('goods_id'=>$goods_id));

        if (!empty($info)) {
            return true;
        }

        return false;
    }
}
?>