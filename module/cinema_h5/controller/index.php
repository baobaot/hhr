<?php

/**
 * xdq
 */
class Action
{

    private $per_page = 50;

    public function index() {

        $module_path = '/module/cinema_h5';

        $_SESSION['user_id'] = '45204';  //临时写死的

        Response::assign('module_path', $module_path);
        if (isset($_SESSION['user_id'])) {

            if (isset($_SESSION['day_pick'])){
                $day_pick = $_SESSION['day_pick'];
            }else{
                $day_pick = date("Y-m-d",strtotime("-1 day"));
            }

            //临时写成sign_user_id 以后再改
            $total = _model('store')->getTotal(array('sign_user_id' => $_SESSION['user_id']));

            // 拼装搜索条件
            //当日
            $filter_day = array(
                'sign_user_id' => $_SESSION['user_id'],
                'sign_time'         => date("Y-m-d",strtotime("last month"))
            );
            $add_day = _model('store')->getTotal($filter_day);

            //当月
            $filter_month = array(
                'sign_user_id' => $_SESSION['user_id'],
                '`sign_time` >'         => date("Y-m-d",strtotime("last month"))
            );
            $add_month = _model('store')->getTotal($filter_month);


            //当年
            $filter_season = array(
                'sign_user_id' => $_SESSION['user_id'],
                '`sign_time`'         => date("Y-m-d",strtotime("last year"))
            );
            $add_season = _model('store')->getTotal($filter_season);

            //var_dump($filter_season);



            //当日订单数量和总金额 要与day接口的同步
            $filter_day = array(
                'agency_id'      => $_SESSION['user_id'],
                'add_time <'      =>$day_pick
            );
            $output['amount'] = _model('order')->getTotal($filter_day);
            if ( !$output['amount']) {
                $output['amount'] = 0;
            }

            $output['money'] = _model('order')->getFields('price', $filter_day);
            if ( $output['money']) {
                $output['money'] =  array_sum($output['money']);
            }else{
                $output['money'] = 0;
            }

            Response::assign('output', $output);
            

            Response::assign('total', $total);
            Response::assign('add_day', $add_day);
            Response::assign('add_month', $add_month);
            Response::assign('add_season', $add_season);
            Response::display('output.html');
        } else {
            Response::display('login.html');
        }
    }

    public function logout() {
        if (isset($_SESSION['user_id'])) {
            unset($_SESSION['user_id']);
            unset($_SESSION['user_role_id']);
        }
        Response::redirect('fengshen');
    }

    public function login() {
        $username = Request::Post('username', 0);     //手机号
        $password = Request::Post('password', 0);     //密码

        // 验证手机号
        if (!(user_helper::is_mobile($username))) {
            api_helper::return_data(1, 'failed');
        }

        // 验证用户名密码
//        $user_id = user_helper::get_user_id_by_password($username, $password);
//        if (empty($user_id)) {
//            api_helper::return_data(1, 'failed');
//        }
//        $userinfo = user_helper::get_user_info($user_id);

        //判断是否为合伙人或市场人员
 //       if (!(user_config::AGENCY == $userinfo['role_type'] || user_config::MARKETING == $userinfo['role_type'])) {
//            api_helper::return_data(1, 'failed');
//        }
        //
        //        //验证密码
        //        if ($userinfo['password'] !== user_helper::md5_password($password, $userinfo['hash'])) {
        //            api_helper::return_data(1, 'failed');
        //        }

        $_SESSION['user_id'] = $username;//$userinfo['id'];
        api_helper::return_data(0, 'success');

    }


    public function day() {

        $date = Request::getParam('date','');

        $_SESSION['day_pick'] = $date;  //设置选择日期的session，为了返回用

        $module_path = '/module/cinema_h5';


        Response::assign('module_path', $module_path);
        Response::assign('success', 0);

        if (!isset($_SESSION['user_id'])) {
            Response::redirect('cinema_h5');
            return false;
        }


        //当日
        $filter_day = array(
            'agency_id'      => $_SESSION['user_id'],
             '`add_time` <'      =>$date
        );
        $output['amount'] = _model('order')->getTotal($filter_day);
        if ( !$output['amount']) {
            $output['amount'] = 0;
        }

        $output['money'] = _model('order')->getFields('price', $filter_day);
        if ( $output['money']) {
            $output['money'] =  array_sum($output['money']);
        }else{
            $output['money'] = 0;
        }

        echo json_encode($output);

    }


    public function myinfo() {

        $module_path = '/module/cinema_h5';

      //  $_SESSION['user_id'] = '45204';  //临时写死的

        Response::assign('module_path', $module_path);
        if (isset($_SESSION['user_id'])) {

            //临时写成sign_user_id 以后再改
            $user_info = _model('user')->getList(array('id' => $_SESSION['user_id']));
            if (empty($user_info)) {
                    return '查无此人！';
            }
            $user_info=$user_info[0];
            Response::assign('user_info',$user_info);
            Response::display('myinfo.html');
        } else {
            Response::display('login.html');
        }
    }



    public function lists(){

        $module_path = '/module/cinema_h5';
        Response::assign('module_path', $module_path);
        if (isset($_SESSION['user_id'])) {

            $info = _model('store')->getList(array('sign_user_id' => $_SESSION['user_id']));
            if (empty($user_info)) {
                return '无门店！';
            }
            $info=$info[0];


            Response::assign('info',$info);
            Response::display('lists.html');
        } else {
            Response::display('login.html');
        }
    }



}


?>