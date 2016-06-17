<?php

/**
* alltosun.com 核销记录方法 store_verify_vocher_record_helper.php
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

class store_verify_vocher_record_helper
{
    /**
    * 获取登陆用户的核销数量
    * @param $user_id 当前登陆的用户id
    */
    public static function get_store_verify_vocher_num($user_id)
    {
        if (!$user_id) {
            return false;
        }

        //获取当前登陆用户的id
        $user_id = $user_id;
        $filter = array();
        $filter['status'] = 1;
        $filter['user_id'] = $user_id;

        $record_num = _model('store_verify_vocher_record')->getTotal($filter);

        return $record_num; 
    }
}

?>