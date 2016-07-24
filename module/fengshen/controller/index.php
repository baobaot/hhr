<?php

/**
 * xdq
 */
class Action
{

    public function index() {
        $module_path = join('/', array_slice(explode('/', substr(dirname(__FILE__), 0, -11)), -2, 2));

        Response::assign('module_path', $module_path);
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            switch ($_SESSION['user_role_id']) {
                case user_config::AGENCY:
                    $store_list = _model('store')->getList(array('agency_id' => $user_id));
                    break;
                case user_config::MARKETING:
                    $store_list = _model('store')->getList(array('markting_id' => $user_id));
                    break;
            }

            $S = array();

            foreach ($store_list as $item) {
                $S[] = array('id' => $item['id'], 'title' => $item['title'] . '-' . $item['title_branch']);
            }

            Response::assign('store_list', json_encode($S));
            Response::display('task.html');
        } else {
            Response::display('login.html');
        }
    }

    public function logout() {
        if (isset($_SESSION['user_id'])) {
            unset($_SESSION['user_id']);
        }
        Response::redirect('fengshen');
    }

    public function login() {
        $username = Request::Post('username', 0);     //手机号
        $password = Request::Post('password', 0);     //密码

        //验证手机号
        if (!(user_helper::is_mobile($username))) {
            api_helper::return_data(1, 'failed');
        }

        //用手机号取用户信息
        $userinfo = _model('user')->getList(array('user_name' => $username));
        if (empty($userinfo)) {
            api_helper::return_data(1, 'failed');
        }
        $userinfo = $userinfo[0];

        //用用户ID取角色信息
        $roleinfo = _model('role_user')->getList(array('user_id' => $userinfo['id']));
        if (empty($roleinfo)) {
            api_helper::return_data(1, 'failed');
        }
        
        $roleinfo = $roleinfo[0];

        //判断是否为合伙人或市场人员
        if (!(user_config::AGENCY == $roleinfo['role_id'] || user_config::MARKETING == $roleinfo['role_id'])) {
            api_helper::return_data(1, 'failed');
        }

        //验证密码
        if ($userinfo['password'] !== user_helper::md5_password($password, $userinfo['hash'])) {
            api_helper::return_data(1, 'failed');
        }

        $_SESSION['user_role_id'] = $roleinfo['role_id'];
        $_SESSION['user_id'] = $userinfo['id'];
        api_helper::return_data(0, 'success');

    }


    public function upload() {

        $id = Request::getParam('id', 0);        //id
        $store = Request::getParam('store', 0);    //门店
        $image = Request::getParam('image', 0);    //门店对应的图片


        if ($code != $codetext) {
            return false;
        }


        //调用  upload_img接口


        $userinfo = _model('user')->getList(array('user_id' => $id));
        if (!$userinfo) {
            return false;
        }

        $info = array(
            'userid_id' => $store_id,
            'store' => $store,
            'src' => $image,
            'reason' => $reason
        );


        $storeinfo = _model('store')->create(array('cinema_assistant_id' => $userinfo['cinema_assistant_id']));
        if (!$storeinfo) {
            return false;
        }


        $storeinfo['title'];
        $storeinfo['title_branch'];
        $storeinfo['address'];

        if ($storeinfo) {
            foreach ($storeinfo as $k => $v) {

                // 旗下员工列表
                $storelist[$k]['store'] = $storeinfo['title'] . $storeinfo['title_branch'];

            }
        }


        $list['storelist'] = $storelist;
        $list['user_id'] = $storeinfo['cinema_assistant_id'];
        $list['user_name'] = $userinfo['nickname'];


        Response::assign('list', $list);
        Response::display('task.html');
    }


}

?>