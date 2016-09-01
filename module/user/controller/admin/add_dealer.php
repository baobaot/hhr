<?php 
/**
 * alltosun.com 添加合伙人
 */

class Action
{
    /**
     * 添加合伙人
     */
    public function index()
    {
        $role_list = _model('role')->getList(array(1=>1));
        // 获取父级合伙人列表
        $filter = array();
        $filter['dealer_level'] = 1;
        $filter['parent_id']    = 0;
        $filter['status']       = 1;
        $father_dealer_list = _model('user')->getList($filter, 'ORDER BY `id` DESC');
        
        /**
         * 获取助理列表 (@todo 多个合伙人是否允许共用同一个助理?)
         * 去掉助理角色 by Pjan
        */
        // 助理id是21
//        $user_ids = array();
//        $user_ids = user_helper::get_role_user_ids(user_config::ASSISTANT);
//        if ($user_ids) {
//            foreach ($user_ids as $k => $v) {
//                $user_ids[$k] = user_helper::get_user_info($v);
//            }
//        }

        /*
         * 获取大区经理
         * 大区经理按区域管理,不再做归属
         * */
//        $area_manager = user_helper::get_role_user_ids(user_config::AREA_MANAGER);
//        if ($area_manager) {
//            foreach ($area_manager as $k => $v) {
//                $area_manager[$k] = user_helper::get_user_info($v);
//            }
//        }

        
//        Response::assign('assistant_list', $user_ids);
//        Response::assign('area_manager_list', $area_manager);
//        Response::assign('role', user_config::$role_arr[21]);
        Response::assign('role_id', user_config::AGENCY);
        Response::assign('role_list', $role_list);
        Response::assign('father_dealer_list', $father_dealer_list);
        Response::display('admin/add_dealer.html');
    }
}


?>