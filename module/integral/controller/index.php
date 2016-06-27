<?php

/**
* alltosun.com 商品前台控制器 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 吴松键 (wusj@alltosun.com) $
* $Date: 2014-9-11 下午3:50:37 $
* $Id$
*/

class Action
{
    public function __call($action = '', $param = array())
    {
        Response::display('integral.html');
    }

    public function index()
    {
        Response::display('integral.html');
    }

    public function check_sku()
    {
        $goods_id  = Request::getParam('goods_id', 0);
        $value_ids = Request::getParam('value_ids', '');

        if (!$goods_id) {
            return '当前商品不存在';
        }

        $value_ids = explode(',', $value_ids);
        foreach ($value_ids as $k=>$v) {
            $filter = array(
                    'property_value_id' => $v,
                    'goods_id'          => $goods_id
                );
            $sku_ids[] = _model('sku_relation')->getFields('sku_id', $filter);
        }
        $sku_id_arr = $this->array_intersect_array($sku_ids);

        if (count($sku_id_arr) != 1) {
            return '请选择完整的商品属性值';
        }

        $sku_id = array_pop($sku_id_arr);
        $sku_info = _uri('sku', $sku_id);

        // 获取sku封面
        $file_id = _uri('file_relation', array('res_name'=>'sku', 'res_id'=>$sku_info['id']), 'file_id');
        $cover   = _uri('file', $file_id, 'path');
        $sku_info['cover'] = _image($cover, 'big');

        return array('info'=>'ok', 'sku_info'=>$sku_info);
    }

    /**
     * 求二维数据交集
     */
    private function array_intersect_array($arr)
    {
        $new_arr = array();
        $i = 1;
        foreach ($arr as $k=>$v) {
            if ($i == 1) {
               $new_arr = $v;
            } else {
                $new_arr = array_intersect($new_arr, $v);
            }
            $i++;
        }

        return $new_arr;
    }

    public function select_sku()
    {
        $property_value_id = Request::Post('property_value_id', 0);
        $property_id       = Request::Post('property_id', 0);
        $goods_id          = Request::Post('goods_id', 0);

        if (!$property_id || !$property_value_id || !$goods_id) {
            return '请选择正确的属性';
        }

        $sku_relation_filter = array(
                'property_value_id' => $property_value_id,
                'property_id'       => $property_id,
                'goods_id'          => $goods_id,
        );

        $sku_relation_list = _model('sku_relation')->getList($sku_relation_filter);

        print_r($sku_relation_list);
    }

    public function get_stock()
    {
        $sku_id = Request::Post('sku_id', 0);

        $info = _uri('sku', $sku_id);

        if (!$info) {
            return '该商品不存在';
        }

        return array('info'=>'ok', 'stock'=>$info['stock']);
    }
}
?>