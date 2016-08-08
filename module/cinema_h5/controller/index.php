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

                if ($v['is_delete'] == '1') {
                    $info[$k]['is_delete'] = '正常';
                } else{
                    $info[$k]['is_delete'] = '删除';
                }

                if ($v['status'] == '0') {
                    $info[$k]['status'] = '删除';
                } elseif ($v['status'] == '1') {
                    $info[$k]['status'] = '试营业';
                } elseif ($v['status'] == '2') {
                    $info[$k]['status']= '正常';
                } else {
                    $info[$k]['status'] = '暂停';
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


    /**
     * ajax_get_provinces
     */
    public function ajax_get_provinces()
    {
        $filter = array();
        $filter['status'] = 1;
        $filter['depth'] = 1;
        $province_list = _model('area')->getList($filter);

        echo json_encode($province_list);
    }

    /**
     * ajax_get_citys
     */
    public function ajax_get_citys()
    {
        $province_code = Request::getParam('province_code');

        $pro_info = _model('area')->read(array('area_code' => $province_code));

        $filter = array();
        $filter['parent_id'] = $pro_info['id'];
        $filter['depth'] = 2;
        $filter['status'] = 1;

        $city_list = _model('area')->getList($filter);

        echo json_encode($city_list);
    }

    /**
     * ajax_get_countys
     */
    public function ajax_get_countys()
    {
        $province_code = Request::getParam('province_code', '');
        $city_code = Request::getParam('city_code', '');

        $pro_info = _model('area')->read(array('area_code' => $province_code));

        $city_filter = array();
        $city_filter['depth'] = 2;
        $city_filter['status'] = 1;
        $filter['parent_id'] = $pro_info['id'];
        $city_filter['area_code'] = $city_code;

        $city_info = _model('area')->read($city_filter);


        $county_filter = array();
        $county_filter['depth'] = 3;
        $county_filter['status'] = 1;
        $county_filter['parent_id'] = $city_info['id'];

        $county_list = _model('area')->getList($county_filter);

        echo json_encode($county_list);
    }



    /**
     * 显示列表
     */
    public function outputDetail() {
        $page = Request::Get('page_no', 1);

        $search = Request::Get('search', '');
        $info = null;

        $module_path = '/module/cinema_h5';
        Response::assign('module_path', $module_path);
        if (isset($_SESSION['user_id'])) {

            $filter = array();
            $filter['sign_user_id']= $_SESSION['user_id'];

            $info = get_data_list('store',$filter , 'ORDER BY id DESC', $page, $this->per_page);
            // $store_count = _model('store')->getTotal(enable_filter($filter));

            //  var_dump($info); exit;

            foreach ($info as $k => $v) {
                //当月
                $filter = array(

                    '`store_id`'   => $v['id'],
                    //  '`add_time` >'         => date("Y-m-01", strtotime(date("Y-m-d")))
                );
                $amount= _model('order')->getTotal($filter);
                if (!$amount) {
                    $amount = 0;
                }
                $info[$k]['amount'] =$amount;      //门店订单笔数



                $money = _model('order')->getFields('price', $filter);
                $info[$k]['money'] = array_sum($money);


            }

            $month = date('m'); //得到10

            Response::assign('month',$month);
            Response::assign('search',$search);
            Response::assign('info',$info);
            Response::display('outputDetail.html');


        } else {
            Response::display('login.html');
        }
    }




    /**
     * 签约门店
     */
    public function create_user_store()
    {
        //先上传图片
        if (!isset($_SESSION['user_id']) ) {
            Response::redirect('cinema_h5');
            return false;
        }

        $store_id = Request::Post('store_id', 0);    //门店
        $image = Request::Post('image', '');    //门店对应的图片
        $image_data = Request::Post('image_data', '');

        $extname = pathinfo($image, PATHINFO_EXTENSION);
        if ($extname == 'jpeg') {
            $extname = 'jpg';
        }




















        // 验证接口
        //$store_id = Request::Get('store_id', 0);
        $name              = Request::Post('name', '');
        $mobile            = trim(Request::Post('mobile', ''));

        //$cover = Request::Post('cover', '');
        $title             = Request::Post('title', '');
        $type              = Request::Post('type', 0);

        $cert_type         = Request::Post('cert_type', 0);
        $cert_idcard_front = Request::Post('cert_idcard_front', '');
        $cert_idcard_back  = Request::Post('cert_idcard_back', '');
        $cert_company      = Request::Post('cert_company', '');

        $check_params = array(
            // 店主名
            'name'              => $name,
            // 手机号
            'mobile'            => $mobile,
            // 门店名
            'title'             => $title,
            //                 'type'              => $type,
            // 认证类型认证类型 0营业执照+身份证 1身份证
            'cert_type'         => $cert_type,
            // 身份证正面照
            'cert_idcard_front' => $cert_idcard_front,
            // 身份证背面照
            'cert_idcard_back'  => $cert_idcard_back,
            // 营业执照
            'cert_company'      => $cert_company
        );
        $api_stat_id = api_helper::check_sign($check_params, 1);

        api_helper::get_user_info();

        if ($this->user_info['role_type'] == user_config::AGENCY) {
            // 如果是 合伙人 身份
            $agency_id    = $this->user_id;
            $marketing_id = $this->user_id;
        } elseif ($this->user_info['role_type'] == user_config::MARKETING) {
            // 如果是 市场人员 身份
            $arr = _model('user_marketing')->read(array(
                'marketing_id' => $this->user_id
            ));
            $agency_id = $arr['agency_id'];
            $marketing_id = $this->user_id;
        } else {
            api_helper::return_data(1, '身份不对');
        }

        $agency_user = user_helper::get_user_info($agency_id);

        if (!$mobile || !$name) {
            api_helper::return_data(1, '参数不能为空');
        }

        //判断 手机号是否存在
        if (!user_helper::is_username_unique($mobile)) {
            api_helper::return_data(1, '手机号已存在');
        }

        //先创建 用户信息
        //$user_id = user_helper::create_user();
        $user_info = array(
            'user_name' => $mobile,
            'realname'  => $name,
            'mobile'    => $mobile,
        );

        // 测试账号标记
        if (user_helper::is_test_dealers_user($agency_id)) {
            $user_info['is_enable']  = 0;
        }

        $role_type = user_config::STORE_OWNER;
        $ret_user = user_helper::create_user($user_info, $role_type);
        if (empty($ret_user)) {
            api_helper::return_data(1, '用户创建失败');
        }

        $user_id = $ret_user['user_id'];
        $password = $ret_user['password'];

        //添加总店信息
        $insert_arr = array(
            'user_id'           => $user_id,
            'agency_id'         => $agency_id,
            'marketing_id'      => $marketing_id,

            'cert_type'         => $cert_type,
            'cert_idcard_front' => $cert_idcard_front,
            'cert_idcard_back'  => $cert_idcard_back,
            'cert_company'      => $cert_company,

            'sign_user_id'      => $this->user_id,
            'sign_time'         => datetime(),
            'add_time'          => datetime(),
        );
        if (isset(store_config::$type_arr[$type])) {
            $insert_arr['type'] = $type;
        }
        if ($title) {
            $insert_arr['title'] = $title;
        }

        $id = _model('user_store')->create($insert_arr);

        $ret = array(
            'user_id'  => $user_id,
            'owner_id' => $user_id,
            // 'password' => $password,
        );


        global  $mc_wr;
        $mc_wr->set('store_passowrd_'.$user_id, $password, 60);

        if ($id) {
            api_helper::return_data(0, 'success', $ret);
        } else {
            api_helper::return_data(1, '创建出错了');
        }

    }






}


?>