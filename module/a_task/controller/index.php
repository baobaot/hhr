<?php

/**
 * xdq
 */
class Action
{

    public function index() {
        $module_path = join('/', array_slice(explode('/', substr(dirname(__FILE__), 0, -11)), -2, 2));

        Response::assign('module_path', $module_path);
        Response::display('login.html');
    }


    public function login() {
        $mobile = Request::Post('username', 0);     //手机号
        $code = Request::Post('password', 0);     //密码

        //验证手机号
        if (!(user_helper::is_mobile($mobile))) {
            api_helper::return_data(1, 'failed');
        }

        //用手机号取用户信息
        $userinfo = _model('user')->getList(array('mobile' => $mobile));
        if (!$userinfo) {
            api_helper::return_data(1, 'failed');
        }

        //用用户ID取角色信息
        $roleinfo = _model('role_user')->getList(array('user_id' => $userinfo['user_id']));
        if (!$roleinfo) {
            api_helper::return_data(1, 'failed');
        }

        //判断是否为合伙人或市场人员
        if (!(user_config::AGENCY == $roleinfo['role_id'] || user_config::MARKETING == $roleinfo['role_id'])) {
            api_helper::return_data(1, 'failed');
        }

        //验证密码
        if ($userinfo['password'] != user_helper::md5_password($code)) {
            api_helper::return_data(1, 'failed');
        }

        api_helper::return_data(0, 'success');

    }


    public function upload() {


        $store_id = Request::Post('store_id', 0);    //门店
        $store_name = Request::Post('store_name', 0);    //门店
        $image = Request::Post('image', 0);    //门店对应的图片

        $check_result = check_size('x.png', $image);
        if (!$check_result['result']) {
            api_helper::return_data(1, '图片超过2M');
        }

        if (!ONDEV) {
            $result = aliysso_helper::sso_upload_file($check_result['tmp_file'], '/tmp/'.$check_result['tmp_file']);
        } else {
            $result = move_image($check_result['tmp_file']);
        }

        if(!$result){
            return false;
        }

        $user_id = !empty($_SESSION['user_id']) ? $_SESSION['user_id'] : '';

        //要插入fengshenpic的数据
        $info = array(
            'userid' => $user_id,
            'store_id' => $store_id,
            'src' => $result,
            'time' => datetime(),
            'status' => 0
        );

        $list = _model('fengshenpic')->getList(array('store_id'=>$store_id));
        if(empty($list)){
            $id = _model('fengshenpic')->create($info);
        }else{
            $id = _model('fengshenpic')->update($list[id],$info);
        }

        if (!$id) {
            api_helper::return_data(1, 'failed');
        }

        api_helper::return_data(0, 'success');

        //Response::display('task.html');
    }

}


?>