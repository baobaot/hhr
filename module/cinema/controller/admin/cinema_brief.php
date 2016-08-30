<?php

/**
 * 影院管理 -> 影院列表
 */
class Action
{
    private $per_page = 50;

    public function __construct() {

    }

    /**
     * 显示列表
     */
    public function brief() {
        $page = Request::getParam('page_no', 1);
//        $status = Request::getParam('status', -1);
//        $progress = Request::getParam('progress', '-1');
        $search_filter = Request::getParam('search_filter', array());
//        $is_delete = Request::getParam('is_delete', 1);
//        $test = Request::getParam('test', 0);
//        $type = Request::getParam('type', -1);
//        $movie_type = Request::getParam('movie_type', -1);
//        $cinema_type = Request::getParam('cinema_type', -1);
//        $no_long_lati = Request::getParam('no_long_lati', 0);
//        $no_cert_company = Request::getParam('no_cert_company', 0);
//        $no_id_card = Request::getParam('no_id_card', 0);
//        $is_multiple = Request::getParam('is_multiple', 0);// 是否要查看综合事业部旗下的门店
//        $multiple_id = Request::getParam('multiple_id', 0);// 综合事业部用户ID
        $order_type = Request::getParam('order_type', -1);

        // 拼装搜索条件
//        $is_empty = 0;
        $filter = array();
        if (isset($search_filter['id']) && $search_filter['id']) {
            $filter['id'] = $search_filter['id'];
        }
//        if ($type != -1) {
//            $filter['type'] = [$type];
//        } else {
            $filter['type'] = [100, 105]; //'100' => '电影院', '105' => '私人影吧',
//        }

//        if ($cinema_type > 0) {
//            $filter['cinema_type'] = $cinema_type;
//        }

        if (isset($search_filter['title']) && $search_filter['title']) {

            $filter['`title` LIKE '] = '%' . $search_filter['title'] . '%';
        }

//        if (isset($search_filter['dealer_name']) && $search_filter['dealer_name']) {
//            $dealer_ids = user_helper::get_user_ids_by_realname($search_filter['dealer_name']);
//            if (!$dealer_ids) {
//                $dealer_ids = user_helper::get_user_ids_by_nickname($search_filter['dealer_name']);
//            }
//            if ($dealer_ids) {
//                $filter['agency_id'] = $dealer_ids;
//            }
//        }
//
//        if (isset($search_filter['realname']) && $search_filter['realname']) {
//            $store_user_ids = user_helper::get_user_ids_by_realname($search_filter['realname']);
//            if (!$store_user_ids) {
//                $store_user_ids = user_helper::get_user_ids_by_nickname($search_filter['realname']);
//            }
//            if ($store_user_ids) {
//                $filter['user_id'] = $store_user_ids;
//            }
//        }

//        if (isset($search_filter['mobile']) && $search_filter['mobile']) {
//            $store_user_id_list = user_helper::get_user_ids_by_mobile($search_filter['mobile']);
//            if ($store_user_id_list) {
//                if (isset($filter['user_id'])) {
//                    $filter['user_id'] = array_intersect($filter['user_id'], $store_user_id_list);
//                } else {
//                    $filter['user_id'] = $store_user_id_list;
//                }
//            }
//        }

        if (isset($search_filter['district_id']) && $search_filter['district_id']) {
            $filter['district_id'] = $search_filter['district_id'];
            $area = _widget('area')->get_area_info_by_area_code($search_filter['district_id']);
            Response::assign('area', $area);
        } elseif (isset($search_filter['city_id']) && $search_filter['city_id']) {
            $filter['city_id'] = $search_filter['city_id'];
            $area = _widget('area')->get_area_info_by_area_code($search_filter['city_id']);
            Response::assign('area', $area);
        } elseif (isset($search_filter['province_id']) && $search_filter['province_id']) {
            $filter['province_id'] = $search_filter['province_id'];
            $area = _widget('area')->get_area_info_by_area_code($search_filter['province_id']);
            Response::assign('area', $area);
        }


//        if (isset($search_filter['start_date']) && $search_filter['start_date']) {
//            $filter['add_time >='] = $search_filter['start_date'] . ' 00:00:00';
//        }
//        if (isset($search_filter['end_date']) && $search_filter['end_date']) {
//            $filter['add_time <='] = $search_filter['end_date'] . ' 23:59:59';
//        }

//        if ($progress != '-1' || $status == 0) {
//            $filter['status'] = $status;
//        } else {
//            $filter['1'] = 1;
//        }
//
//        if ('-1' != $status) {
//            $filter['status'] = $status;
//        } else {
//            $filter['status >= '] = 0;
//        }
//
//        // 没有经纬度
//        if ($no_long_lati) {
//            $filter['(`longitude`'] = 0;
//            $filter['OR `latitude`'] = 0;
//            $filter[') and `id` > '] = 0;
//        }

        if(!isset($search_filter['month'])){
            $mlist = $this->getMonthList();
            $search_filter['month'] = end($mlist);
        }

        /**
         * 过滤掉指定的经销商对应的门店
         */
        //         $test_dealer_ids = user_helper::get_user_list_by_mobile(user_config::$test_user_mobile);
        //         if ($test_dealer_ids) {
        //             foreach ($test_dealer_ids as $k => $v) {
        //                 array_push($agency_id_filter, $v['id']);
        //             }
        //             $filter['`agency_id` NOT '] = $agency_id_filter;
        //         }
        // 传-1的时候查看所有的信息
//        $filter['is_enable'] = 1;

        //获取省市
        $area = _model('region')->getList(array('status' => 1));
        $areaList = array();
        foreach($area as $k => $v){
            $areaList[$v['area_code']] = $v['area'];
        }

        //筛选商店数据
        $store_list = _model('store')->getFields('id', $filter);
        if(!$store_list){
            $store_list = -1;
        }

        //排序
        $order_string = ' ORDER BY `id` DESC ';
        if($order_type == 1){
            $order_string = ' ORDER BY `box_office` DESC ';
        }
        if($order_type == 2){
            $order_string = ' ORDER BY `viewers` DESC ';
        }
        if($order_type == 3){
            $order_string = ' ORDER BY `order_money` DESC ';
        }
        if($order_type == 4){
            $order_string = ' ORDER BY `spp` DESC ';
        }
//        if($order_type == 5){
//            $orderlist = _model('order')->getFields('store_id',array('store_id' => $store_list), ' order by `add_time` DESC');
//            $store_list = array_unique($orderlist);
//            var_dump($store_list);
//        }

        //获取相关月份的数据
        $sectionMonth = $this->getTheMonth(date($search_filter['month'].'-01'));
        $last_month = array(
            'month >=' => $sectionMonth[0],
            'month <=' => $sectionMonth[1],
            'store_id' => $store_list,
        );

        $cinema_month_report = get_data_list('cinema_month_report', $filter = $last_month, $order = $order_string, $page_no = $page, $per_page = $this->per_page);
        foreach($cinema_month_report as $ck => $cv){
            $cinema = _model('store')->read(array('id' => $cv['store_id']));
            $cinema_month_report[$ck]['id'] = $cv['store_id'];
            $cinema_month_report[$ck]['zzb_id'] = $cinema['zzb_id'];


            $cinema_month_report[$ck]['cinema_name'] = $cinema['title'];
            if($cinema['zzb_id'] && $cinema['zzb_id'] > 0){
                $zzb_cinema = _model('cinema_zzb')->read(array('zzb_code' => $cinema['zzb_id']));
                if($zzb_cinema){
                    $cinema_month_report[$ck]['cinema_name'] = $zzb_cinema['cinema_name'];
                    $cinema_month_report[$ck]['circuit'] = $zzb_cinema['circuit'];
                    $cinema_month_report[$ck]['investment_company'] = $zzb_cinema['investment_company'];
                }
            }

            if($cinema['province_id']){
                $cinema_month_report[$ck]['province'] = $areaList[$cinema['province_id']];
            }
            if($cinema['city_id']){
                $cinema_month_report[$ck]['city'] = $areaList[$cinema['city_id']];
            }
            if($cinema['district_id']){
                $cinema_month_report[$ck]['county'] = $areaList[$cinema['district_id']];
            }


            $cinema_month_report[$ck]['add_time'] = $cinema['add_time'];
            $cinema_month_report[$ck]['type_name'] = $cinema['type'];

//            $last_order_time = _model('order')->read(array('store_id' =>$cv['store_id'], 'is_enable' => '1', 'status' => '1'), ' order BY `add_time` DESC ');
//            if($last_order_time){
//                $cinema_month_report[$ck]['last_order_time'] = $last_order_time['add_time'];
//            }
//
//
//            $new_month = array(
//                'add_time >=' => $this->getTheMonth(time()),
//                'status' => 1,
//                'is_enable' => 1);
//
//            //本月进货
//            $new_month['store_id'] = $cv['store_id'];
//            $new_month_cinema_order = _model('order')->getList($new_month);
//            $new_month_cinema_order_money = 0;
//            foreach ($new_month_cinema_order as $kn=>$vn){
//                $new_month_cinema_order_money = $new_month_cinema_order_money + (float)$vn['price'];;
//            }
//
//            $cinema_month_report[$ck]['payoff_money_new'] = $new_month_cinema_order_money;

        }

        Response::assign('store_list', $cinema_month_report);
        Response::assign('search_filter', $search_filter);
        Response::assign('monthList', $this->getMonthList());
        Response::assign('order_type', $order_type);
        Response::display('admin/cinema_brief.html');
    }

    public function detail(){
        $id = Request::getParam('id', 0);

        if(!$id){
            api_helper::return_data(0, '商铺信息有误');
        }

        $returnArray = [];

        //总进货金额
        $all_order = _model('order')->getList(array('store_id' =>$id, 'is_enable' => '1', 'status' => '1'), ' order BY `add_time` DESC ');

        $returnArray['last_order_time'] = '';
        $returnArray['all_order_money'] = 0;

        if($all_order){
            $returnArray['last_order_time'] = $all_order[0]['add_time']; //最新进货时间
            $returnArray['all_order_money'] = 0;
            foreach($all_order as $k => $v){
                $returnArray['all_order_money'] += $v['price'];
            }
        }

        $new_month = array(
            'add_time >=' => $this->getTheMonth(time()),
            'status' => 1,
            'is_enable' => 1);

        //本月进货
        $new_month['store_id'] = $id;
        $new_month_cinema_order = _model('order')->getList($new_month);
        $new_month_cinema_order_money = 0;
        foreach ($new_month_cinema_order as $kn=>$vn){
            $new_month_cinema_order_money = $new_month_cinema_order_money + (float)$vn['price'];
        }

        $returnArray['new_month_cinema_order_money'] = $new_month_cinema_order_money;

        $cinema = _model('store')->read(array('id' => $id));
        if($cinema['zzb_id']){
            $zzb_cinema = _model('cinema_zzb')->read(array('zzb_code' => $cinema['zzb_id']));
            $returnArray['circuit'] = $zzb_cinema['circuit'];
            $returnArray['investment_company'] = $zzb_cinema['investment_company'];
        } else {
            $returnArray['circuit'] = '';
            $returnArray['investment_company'] = '';
        }

        $owner = _model('user')->read(array('id' => $cinema['owner_id']));
        $agency = _model('user')->read(array('id' => $cinema['agency_id']));
        $cinema_assistant = _model('user')->read(array('id' => $cinema['cinema_assistant_id']));

        $returnArray['owner'] = '';
        $returnArray['agency'] = '';
        $returnArray['cinema_assistant'] = '';

        if($owner){
            $returnArray['owner'] = $owner['realname'].' / '.$owner['mobile'];
        }
        if($agency){
            $returnArray['agency'] = $agency['realname'].' / '.$agency['mobile'];
        }
        if($cinema_assistant){
            $returnArray['cinema_assistant'] = $cinema_assistant['realname'].' / '.$cinema_assistant['mobile'];
        }

        api_helper::return_data(1, $returnArray);
    }

    public function july(){
        $time =  date('2016-03-01');
        $this->cinema_month_order($time);
        echo 'done';
    }


    // 生成每个月报表数据
    private function cinema_month_order($give_time){
        //指定月影院进货


        $all_cinema_list = _model('store')->getList(array(
            'type' => array(100, 105),
            'is_enable' => 1
            ));
        foreach($all_cinema_list as $k=>$v){
            $give_month = $this->getTheMonth($give_time);
            $month = array(
                'store_id' => $v['id'],
                'add_time >=' => $give_month[0],
                'add_time <=' => $give_month[1],
                'status' => 1,
                );

            //获取的订单量
            $month_cinema_order = _model('order')->getList($month);
            //指定月份进货金额
            $month_cinema_order_money_count = 0;
            foreach($month_cinema_order as $mk => $mv){
                $month_cinema_order_money_count = $month_cinema_order_money_count + (float)$mv['price'];
            }

            //指定月份票房
            $month_cinema_box_office_count = -1;
            if($v['zzb_id']){
                $box_office_month = array(
                    'zzb_code' => $v['zzb_id'],
                    'box_office_month >=' => $give_month[0],
                    'box_office_month <=' => $give_month[1],
                    'is_enable' => 1);
                $box_office = _model('cinema_box_office') -> read($box_office_month);
                if($box_office){
                    $month_cinema_box_office_count = $box_office['box_office'];
                }

            }

            $cinema_month_report = _model('cinema_month_report')->create(array(
                'store_id' => $v['id'],
                'month' => $give_month[1],
                'box_office' => $month_cinema_box_office_count,
                'viewers' => ceil($month_cinema_box_office_count / 35),
                'order_money' => $month_cinema_order_money_count,
                'spp' => ($month_cinema_box_office_count > 0) ? ((float)$month_cinema_order_money_count / ((float)$month_cinema_box_office_count / 30.0)) : -1.0
            ));
        }
    }

    //返回从今年1月到目前的月份
    private function getMonthList(){
        $nowMonth = (int)date('m');
        $nowYear = (int)date('Y');

        $month_array = array();
        for($i=2016; $i <= $nowYear; $i++){
            for($j=1; $j <= 12; $j++){
                if($nowYear == $i){
                    if($j > $nowMonth){
                        break;
                    }
                }
                if($j < 10){
                    $month_array[] = $i.'-0'.$j;
                } else {
                    $month_array[] = $i.'-'.$j;
                }
            }
        }
        return $month_array;
    }

    //返回上个月时间段
    private function getLastMonth(){
        $time = time();
        $firstday=date('Y-m-01',strtotime(date('Y',$time).'-'.(date('m',$time)-1).'-01'));
        $lastday=date('Y-m-d',strtotime("$firstday +1 month -1 day"));
        return array($firstday, $lastday);
    }

    private function getTheMonth($date){//获取指定日期所在月的第一天和最后一天
        $firstday = date("Y-m-01",strtotime($date));
        $lastday = date("Y-m-d",strtotime("$firstday +1 month -1 day"));
        return array($firstday,$lastday);
    }


    /**
     * 三维数组转换
     * @return array
     */
    private function exchangeArr($arr) {
        if (!is_array($arr)) {
            return;
        }
        foreach ($arr as $key => $value) {
            foreach ($value as $k => $v) {
                $new_arr[$k][$key] = $v;
            }
        }
        return $new_arr;
    }
}
