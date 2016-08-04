<?php

/**
 * xdq
 */
class Action
{

    private $per_page = 10;

    public function index() {

        $module_path = '/module/cinema_h5';


        Response::assign('module_path', $module_path);
        if (isset($_SESSION['user_id'])) {

            if (isset($_SESSION['day_pick']) && $_SESSION['day_pick']) {
                $day_pick = $_SESSION['day_pick'];
                Response::assign('day_pick', $day_pick);

            } else {
                $day_pick = date("Y-m-d");//当天日期
                Response::assign('day_pick', $day_pick);
            }


            //临时写成sign_user_id 以后再改
            $total = _model('store')->getTotal(array('sign_user_id' => $_SESSION['user_id']));

            // 拼装搜索条件
            //当日新增门店数
            $filter_day = array(
                'sign_user_id' => $_SESSION['user_id'],
                '`sign_time` LIKE' => date("Y-m-d").'%' ,
                'status' => 1
            );
            $add_day = _model('store')->getTotal($filter_day);
            if (!$add_day) {
                $add_day = 0;
            }

            //当月新增门店数
            $filter_month = array(
                'sign_user_id' => $_SESSION['user_id'],
                '`sign_time` >=' => date("Y-m-01"),
                'status' => 1
            );
            $add_month = _model('store')->getTotal($filter_month);
            if (!$add_month) {
                $add_month = 0;
            }



            $season = ceil((date('n')) / 3);//当月是第几季度
            $date = date('Y-m-01', mktime(0, 0, 0, $season * 3 - 3 + 1, 1, date('Y')));

            //当季度新增门店数
            $filter_season = array(
                'sign_user_id' => $_SESSION['user_id'],
                '`sign_time` <' => $date,
                'status' => 1
            );
            $add_season = _model('store')->getTotal($filter_season);
            if (!$add_season) {
                $add_season = 0;
            }

            //var_dump($filter_season);


            //当日订单数量和总金额 要与day接口的同步
            $filter_day = array(
                'agency_id' => $_SESSION['user_id'],
                'payoff_time LIKE' => $day_pick.'%',
                'status' => 1
            );
            $output['amount'] = _model('order')->getTotal($filter_day);
            if (!$output['amount']) {
                $output['amount'] = 0;
            }

            $output['money'] = _model('order')->getFields('price', $filter_day);
            if ($output['money']) {
                $output['money'] = array_sum($output['money']);
            } else {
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
            unset($_SESSION['user_name']);
        }
        Response::redirect('/cinema_h5');
    }

    public function login() {
        $username = Request::Post('username', 0);     //手机号
        $password = Request::Post('password', 0);     //密码

        // 验证手机号
        if (!(user_helper::is_mobile($username))) {
            api_helper::return_data(1, 'failed');
        }

         //通过手机号查询到密码
        $user_info1 = _model('user')->getList(array('mobile' => $username));
        if (empty($user_info1)) {
            return 0;
        }
        else{
            $user_info1 = $user_info1[0];
        }

        $encrypt_passwd = md5(md5($password) . $user_info1['hash']);

        // 新系统的密码，md5
        if (strlen($user_info1['password']) == 32 && $encrypt_passwd == $user_info1['password']) {
            $userinfo = user_helper::get_user_info( $user_info1['id']);
        }
        else{

            $fail_info = array(
                1 =>strlen($user_info1['password']),
                2 =>$password,
                3 =>$user_info1['hash'],
                4 =>$user_info1['password'],
            );
            api_helper::return_data($fail_info, 'failed');
        }

        //判断影院市场专员
        if (!(user_config::CINEMA_ASSISTANT == $userinfo['role_type'])) {
            api_helper::return_data(3, 'failed');
        }

        $_SESSION['user_id'] = $userinfo['id'];
        $_SESSION['user_name'] = $userinfo['realname'];
        api_helper::return_data(0, 'success');

    }


    public function day() {

        $date = Request::getParam('date', '');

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
            'agency_id' => $_SESSION['user_id'],
            '`payoff_time` LIKE' => $date.'%' ,
            'status' => 1
        );

        var_dump($filter_day); exit;
        $output['amount'] = _model('order')->getTotal($filter_day);
        if (!$output['amount']) {
            $output['amount'] = 0;
        }

        $output['money'] = _model('order')->getFields('price', $filter_day);
        if ($output['money']) {
            $output['money'] = array_sum($output['money']);
        } else {
            $output['money'] = 0;
        }

        echo json_encode($output);

    }


    public function month() {

        $date = Request::getParam('date', '');

        $_SESSION['day_pick'] = $date;  //设置选择日期的session，为了返回用

        $module_path = '/module/cinema_h5';


        Response::assign('module_path', $module_path);
        Response::assign('success', 0);

        if (!isset($_SESSION['user_id'])) {
            Response::redirect('cinema_h5');
            return false;
        }


        $date = date('Y-m-01');

        //当月
        $filter_day = array(
            'agency_id' => $_SESSION['user_id'],
            '`payoff_time` >=' => $date,
            'status' => 1
        );
        $output['amount'] = _model('order')->getTotal($filter_day);
        if (!$output['amount']) {
            $output['amount'] = 0;
        }

        $output['money'] = _model('order')->getFields('price', $filter_day);
        if ($output['money']) {
            $output['money'] = array_sum($output['money']);
        } else {
            $output['money'] = 0;
        }

        echo json_encode($output);

    }


    public function season() {


        $module_path = '/module/cinema_h5';


        Response::assign('module_path', $module_path);
        Response::assign('success', 0);

        if (!isset($_SESSION['user_id'])) {
            Response::redirect('cinema_h5');
            return false;
        }

        $season = ceil((date('n')) / 3);//当月是第几季度
        $date = date('Y-m-d H:i:s', mktime(0, 0, 0, $season * 3 - 3 + 1, 1, date('Y')));

        //本季
        $filter_day = array(
            'agency_id' => $_SESSION['user_id'],
            '`payoff_time` >' => $date,
            'status' => 1
        );
        $output['amount'] = _model('order')->getTotal($filter_day);
        if (!$output['amount']) {
            $output['amount'] = 0;
        }

        $output['money'] = _model('order')->getFields('price', $filter_day);
        if ($output['money']) {
            $output['money'] = array_sum($output['money']);
        } else {
            $output['money'] = 0;
        }

        $output['season'] = $season;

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
            $user_info = $user_info[0];
            Response::assign('user_info', $user_info);
            Response::display('myinfo.html');
        } else {
            Response::display('login.html');
        }
    }


    public function store_detail() {

        $module_path = '/module/cinema_h5';

        Response::assign('module_path', $module_path);

        $_SESSION['user_id'] = '45123';

        //$id = Request::Get('id', 1);

        if (isset($_SESSION['user_id'])) {

            $filter = array();
            // $filter['agency_id']= '45102';
            $filter['id'] = '27';

            $info = _model('store')->getList($filter);
            if ($info) {

                $info = $info[0];

            }

            if ($info['movie_type'] == '1') {
                $info['movie_type'] = '直营';
            } elseif ($info['movie_type'] == '2') {
                $info['movie_type'] = '加盟';
            } else {
                $info['movie_type'] = '私营';
            }

            if ($info['status'] == '0') {
                $info['status'] = '删除';
            } elseif ($info['status'] == '1') {
                $info['status'] = '试营业';
            } elseif ($info['status'] == '2') {
                $info['status'] = '正常';
            } else {
                $info['status'] = '暂停';
            }


            // var_dump($info);
            Response::assign('info', $info);
            Response::display('detail.html');
        } else {
            Response::display('login.html');
        }
    }


    /**
     * 显示列表
     */
    public function lists() {
        $page = Request::Get('page_no', 1);
        $status = Request::getParam('status', -1);
        $search_filter = Request::getParam('search_filter', array());
        $res_name = Request::getParam('res_name', 'machine');

        // 拼装搜索条件
        $is_empty = 0;
        $filter = array();

        if (isset($search_filter['id']) && $search_filter['id']) {
            $filter['id'] = $search_filter['id'];
        }

        if (isset($search_filter['device_no']) && $search_filter['device_no']) {
            $res_name = machine_helper::get_device_type($search_filter['device_no']);
            $filter[$res_name . '_no'] = $search_filter['device_no'];
        }

        if (-1 != $status) {
            $filter['status'] = $status;
        } else {
            $filter['status'] = '>= 0';
        }

        if (!$res_name) {
            return '请选择设备类型';
        } else {
            if (!in_array($res_name, machine_config::$type_list)) {
                return '设备类型不存在';
            }
        }

        $device_list = array();
        $device_list = get_data_list($res_name, $filter, 'ORDER BY id DESC', $page ,$per_page );
        if ($device_list) {
            foreach ($device_list as $k => $v) {
                $device_list[$k]['device_no'] = $v[$res_name . '_no'];
                if ($v['status'] == 2) {
                    $relation = array(
                        'res_id' => $v['id'],
                        'res_name' => $res_name,
                    );
                    $relation_info = _uri('store_device_relation', $relation);
                    if ($relation_info) {
                        $store_info = store_helper::get_store($relation_info['store_id']);
                        if ($store_info) {
                            $province_info = area_helper::get_area_info(@$store_info['province_id']);
                            $city_info = area_helper::get_area_info(@$store_info['city_id']);
                            $county_info = area_helper::get_area_info(@$store_info['district_id']);
                            $store_info['province'] = @$province_info['area'];
                            $store_info['city'] = @$city_info['area'];
                            $store_info['county'] = @$county_info['area'];
                        } else {
                            $store_info['province'] = '';
                            $store_info['city'] = '';
                            $store_info['county'] = '';
                        }
                    } else {
                        $store_info = array();
                    }
                    $device_list[$k]['store_info'] = $store_info;
                }
            }
        }

        Response::assign('device_list', $device_list);
        Response::assign('res_name', $res_name);
        Response::assign('status', $status);
        Response::assign('search_filter', $search_filter);

        Response::display('lists.html');
    }



    public function sign() {

        $module_path = '/module/cinema_h5';
        Response::assign('module_path', $module_path);

        Response::assign('sign_user', "王二小");
        Response::display('sign.html');


    }


    public function zzb_info() {

        $module_path = '/module/cinema_h5';
        Response::assign('module_path', $module_path);
        $zzb_code = Request::getParam('zzb_code', 1);


        $zzb_info = _model('cinema_zzb')->getList(array('zzb_code'=> $zzb_code));
        if(empty($zzb_info)){

            return "没找到";

        }
        else{

            $zzb_info = $zzb_info[0];
            echo json_encode($zzb_info);

        }

    }




}



?>