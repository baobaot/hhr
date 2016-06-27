<?php 
/**
 * alltosun.com 添加经销商
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-2-1 下午5:28:10 $
 * $Id: $
 */

class Action
{
    /**
     * 添加经销商
     */
    public function index()
    {
        $role_list = _model('role')->getList(array(1=>1));
        // 获取父级经销商列表
        $filter = array();
        $filter['dealer_level'] = 1;
        $filter['parent_id']    = 0;
        $filter['status']       = 1;
        $father_dealer_list = _model('user')->getList($filter, 'ORDER BY `id` DESC');
        
        /**
         * 获取助理列表 (@todo 多个经销商是否允许共用同一个助理?)
        */
        // 助理id是21
        $user_ids = array();
        $user_ids = user_helper::get_role_user_ids(user_config::ASSISTANT);
        if ($user_ids) {
            foreach ($user_ids as $k => $v) {
                $user_ids[$k] = user_helper::get_user_info($v);
            }
        }
        
        Response::assign('assistant_list', $user_ids);
        Response::assign('role', '经销商');
        Response::assign('role_id', user_config::AGENCY);
        Response::assign('role_list', $role_list);
        Response::assign('father_dealer_list', $father_dealer_list);
        Response::display('admin/add_dealer.html');
    }
}


?>