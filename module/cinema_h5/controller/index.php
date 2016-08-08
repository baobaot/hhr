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
    public function create_user_store() {


        //判断影院市场专员
        if (!(user_config::CINEMA_ASSISTANT == $userinfo['role_type'])) {
            api_helper::return_data(3, 'failed');
        } else {
            api_helper::return_data(1, '身份不对');
        }

        //第一步：先上传图片
        if (!isset($_SESSION['user_id'])) {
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


        if (!$image || !$image_data || !$store_id) {
            $message = '上传失败, 请确认门店与图片';
        } else {
            $table_name = 'store';
            $file_name = md5($image . datetime()) . '.' . $extname;

            // 图片上传
            file_put_contents('/tmp/' . $file_name, base64_decode($image_data));

            if (!ONDEV) {
                $file_path = aliysso_helper::sso_upload_file($file_name, '/tmp/' . $file_name);
            } else {
                $file_path = move_image($file_name);
            }

            if (!$file_path) {

            }
        }


        //第二步：签约门店
        {
            // 总店信息
            $name              = an_request('name', '', 'post');
            $mobile            = trim(an_request('mobile', '', 'post'));
            $title             = an_request('title', '', 'post');
            $type              = an_request('type', 0, 'post');
            $cert_type         = an_request('cert_type', 0, 'post');
            $cert_idcard_front = an_request('cert_idcard_front', '', 'post');
            $cert_idcard_back  = an_request('cert_idcard_back', '', 'post');
            $cert_company      = an_request('cert_company', '', 'post');

            // 分店信息
            $title_branch      = an_request('title_branch', '', 'post');
            $address_code      = an_request('address_code', -1, 'post');
            $address           = an_request('address', '', 'post');
            $longitude         = an_request('longitude', '', 'post');
            $latitude          = an_request('latitude', '', 'post');
            $cover             = an_request('cover', '', 'post');

            $check_params = array(
                // 总店店主名
                'name'              => $name,
                // 总店手机号
                'mobile'            => $mobile,
                // 门店名
                'title'             => $title,
                // 认证类型认证类型 0营业执照+身份证 1身份证
                'cert_type'         => $cert_type,
                // 身份证正面照
                'cert_idcard_front' => $cert_idcard_front,
                // 身份证背面照
                'cert_idcard_back'  => $cert_idcard_back,
                // 营业执照
                'cert_company'      => $cert_company,
                'title_branch'      => $title_branch,
                'type'              => $type,
                'address_code'      => $address_code,
                'address'           => $address,
                'longitude'         => $longitude,
                'latitude'          => $latitude,
                'cover'             => $cover
            );

            // ios系统的bug,当定位失败address_code字段未提交，提示接口加密失败
            if ($address_code == -1) {
                unset($check_params['address_code']);
            }

            $api_stat_id = api_helper::check_sign($check_params, 1);

            if (!$mobile) {
                api_helper::return_data(1, '手机号不能为空');
            }

            if (!$name) {
                api_helper::return_data(1, '姓名不能为空');
            }

            if (!$title) {
                api_helper::return_data(1, '门店名称不能为空');
            }

            if (!$address) {
                api_helper::return_data(1, '门店地址不能为空');
            }

            if (in_array($type, store_config::$type_arr)) {
                api_helper::return_data(1, '门店类型不对');
            }

            if (!$this->user_id) {
                api_helper::return_data(1, '请登录后操作!');
            }

            //判断 手机号是否存在
            if (!user_helper::is_username_unique($mobile)) {
                api_helper::return_data(1, '手机号已存在');
            }

            // 创建总店
            $user_store_data  = _widget('store')->create_new_user_store($this->user_info, $name, $mobile, $title, $type, $cert_type, $cert_idcard_front, $cert_idcard_back, $cert_company);
            if (!$user_store_data[0]) {
                api_helper::return_data(1, $user_store_data[1]);
            } else {
                // 创建分店
                $store_data = _widget('store')->create_store($this->user_id, $user_store_data[1], $mobile, $name, $title, $title_branch, $type, $address_code, $address, $longitude, $latitude, $cover, $this->user_info);
                if (!$store_data[0]) {
                    api_helper::return_data(1, $store_data[1]);
                } else {
                    api_helper::return_data(0, 'success', $store_data[1]);
                }
            }


        }

    }






}


?>