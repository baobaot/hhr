<?php

/**
* alltosun.com 焦点图函数库 focus_helper.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 吴松键 (wusj@alltosun.com) $
* $Date: 2014-9-1 下午12:35:16 $
* $Id$
*/

class focus_helper
{
    /**
     * 获取推广位信息
     * @param  [type]  推广位标识 [description]
     * @param  integer 获取几条           [description]
     * @return [type]                  [description]
     */
    public static function get_focus($focus_position, $num = 0)
    {
        if (!$focus_position) {
            return array();
        }
        if($num) {
            $limit = ' LIMIT '.$num;
        } else {
            $limit = '';
        }
        $list = _model('focus')->getList(array('res_name'=>$focus_position, 'status'=>1), 'ORDER BY `view_order` ASC, `add_time` DESC'.$limit);
        return $list;
    }

    /**
     * 验证推广位标识
     * @param  [type] 推广位标识 [description]
     * @return [type]                 [description]
     */
    public static function check_focus_position_list($focus_position)
    {

        if(!$focus_position) {
            return false;
        }
        $focus_position_list = focus_config::$focus_position_list;

        if(!$focus_position_list[$focus_position]) {
            return false;
        }
        return true;
    }
}
?>