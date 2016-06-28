<?php

/**
 * alltosun.com  support_helper.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 石武浩 (shiwh@alltosun.com) $
 * $Date:  2014-6-19 下午6:44:09 $
 * $Id$
*/

class support_helper
{
    /**
     * 取某资源的点赞数量
     * @param string $res_name
     * @param int $res_id
     * @return int
     */
    public static function get_support_total($res_name, $res_id)
    {
        if (!$res_name || !$res_id) {
            return 0;
        }

        $filter = array();
        $filter['res_name'] = $res_name;
        $filter['res_id']   = $res_id;

        return _model('support')->getTotal($filter);
    }
}