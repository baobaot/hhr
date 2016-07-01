<?php

/**
* alltosun.com 地址widget address.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 吴松键 (wusj@alltosun.com) $
* $Date: 2014-9-3 下午6:13:08 $
* $Id$
*/

class address_widget
{
    /**
     * 获取地址列表
     */
    public function get_list($param = array())
    {
        $user_id = user_helper::get_user_id();

        if (!$user_id) {
            return array();
        }

        $filter['user_id'] = $user_id;
        $filter['status'] = 1;

        $list = _model('address')->getList($filter, ' ORDER BY `id` DESC ');

        return $list;
    }
}
?>