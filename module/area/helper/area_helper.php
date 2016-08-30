<?php

/**
* alltosun.com 分类静态方法 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 高昂 (gaoa@alltosun.com) $
* $Date: 2014-8-8 下午12:36:18 $
* $Id$
*/

class area_helper
{
    /**
    * 根据地区id获取地区名称
    */
    public static function get_area($area_id)
    {
        if (!$area_id) {
            return false;
        }

        $area_info = _uri('region', $area_id);

        $filter = array();
        $fitler['status'] = 1;
        $fitler['`lft` >= '] = $area_info['lft'];
        $filter['`rgt` <= '] = $area_info['rgt'];

        $area_list = _model('region')->getList($filter, 'ORDER BY `depth`');

        return $area_list;
    }

    /**
     * 通过行政地区代码获取地区信息
     */
    public static function get_area_info($area_code)
    {
        if (!$area_code) {
            return array();
        }
        
        return _uri('region', array('area_code'=>$area_code));
    }

    
    /**
     * 根据地区名称获取地区编码
     * @param unknown $area 地区名称
     * @param unknown $depth 1=>省 2=>市 3=>1区
     */
    public static function get_area_code_by_area($area, $depth)
    {
        $filter = array();
        $filter['`area` LIKE '] = '%'.$area.'%';
        $filter['depth'] = $depth;
        
        $area_info = _uri('region', $filter);
        if ($area_info) {
            return $area_info['area_code'];
        } else {
            return 0;
        }
    }
}
?>