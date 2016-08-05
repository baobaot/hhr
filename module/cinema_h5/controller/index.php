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

       //     if (isset($_SESSION['day_pick']) && $_SESSION['day_pick']) {
       //         $day_pick = $_SESSION['day_pick'];
      //          Response::assign('day_pick', $day_pick);

      //      } else {
                $day_pick = date("Y-m-d");//当天日期
                Response::assign('day_pick', $day_pick);
       //     }


            //sign_user_id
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
            Response::assign('user_name',  $_SESSION['user_name'] );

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


        //没有用_url缓存的，_model现查的
        $_SESSION['user_id'] = $user_info1['id'];
        $_SESSION['user_name'] = $user_info1['realname'];
        api_helper::return_data(0, 'success');

    }


    public function day() {

        $date = Request::getParam('date', '');


        //日期格式转化  2016-8-1 ->  2016-08-01
        $var=explode("-",$date);

        if(strlen($var[1]) == 1){
            $var[1] = '0'.$var[1];
        }
        if(strlen($var[2]) == 1){
            $var[2] = '0'.$var[2];
        }

        $date = implode("-",$var);

        //var_dump($date);exit;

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
            'marketing_id' => $_SESSION['user_id'],
            '`payoff_time` LIKE' => $date.'%' ,
            'status' => 1
        );

        //var_dump($filter_day); exit;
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
            'marketing_id' => $_SESSION['user_id'],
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
            'marketing_id' => $_SESSION['user_id'],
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

        //$id = Request::Get('id', 1);

        if (isset($_SESSION['user_id'])) {

            $filter = array();
            $filter['id'] =  $_SESSION['user_id'];

            $info = _model('store')->getList($filter);
            if ($info) {

                $info = $info[0];

            }else{
                return "查无此店！？";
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

        $search = Request::Get('search', '');
        $info = null;

        $module_path = '/module/cinema_h5';
        Response::assign('module_path', $module_path);
        if (isset($_SESSION['user_id'])) {

            $filter = array();
            $filter['sign_user_id']= $_SESSION['user_id'];
            if(empty($search)!=1){
                $filter['title LIKE']= '%'.$search.'%';
                $filter['OR title LIKE']= '%'.$search.'%';
            }

        //    var_dump("adadada".$filter['sign_user_id']);exit;

            $info = get_data_list('store',$filter , 'ORDER BY id DESC', $page, $this->per_page);
            // $store_count = _model('store')->getTotal(enable_filter($filter));

          //  var_dump($info); exit;

            foreach ($info as $k => $v) {
                //当月
                $filter = array(

                    '`store_id`'   => $v['id'],
                  //  '`add_time` >'         => date("Y-m-01", strtotime(date("Y-m-d")))
                );
                $amount= _model('order')->getFields('goods_num',$filter);
                $info[$k]['amount'] = array_sum($amount);



                $money = _model('order')->getFields('price', $filter);
                $info[$k]['money'] = array_sum($money);


                if ($v['status'] == '0') {
                    $v['status'] = '删除';
                } elseif ($v['status'] == '1') {
                    $v['status'] = '试营业';
                } elseif ($v['status'] == '2') {
                    $v['status'] = '正常';
                } else {
                    $v['status'] = '暂停';
                }
            }

            $month = date('m'); //得到10

            Response::assign('month',$month);
            Response::assign('search',$search);
            Response::assign('info',$info);
            Response::display('lists.html');


        } else {
            Response::display('login.html');
        }
    }

    public function sign() {

        $module_path = '/module/cinema_h5';
        Response::assign('module_path', $module_path);

        Response::assign('sign_user', $_SESSION['user_name'] );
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