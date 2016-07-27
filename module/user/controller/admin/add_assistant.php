<?php 
/**
 * alltosun.com 添加助理
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-2-1 下午5:24:26 $
 * $Id: $
 */

class Action
{
    /**
     * 添加助理
     */
    public function index()
    {
        $id = Request::Get('id', 0);
        if ($id) {
            $user_info          = _uri('user', $id);
            Response::assign('info', $user_info);
        }

        Response::assign('role', user_config::$role_arr[user_config::ASSISTANT]);
        Response::assign('role_id', user_config::ASSISTANT);
        Response::display('admin/add_user.html');
    }

}



?>