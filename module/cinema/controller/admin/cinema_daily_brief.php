<?php

/**
 * 影院管理 -> 影院列表
 */
class Action
{
    private $per_page = 100;

    public function __construct() {
    }

    /**
     * 显示列表
     */
    public function index() {
        $page = $order_type = $search_filter = $include_zzb_code = $is_excel = null;

        //给变量初始化一个值,如果获取到了其get值则重新赋值
        extract(URLTracker::init(array(
            'page' => 1,
            'search_filter' => array(),
            'order_type' => -1,
            'include_zzb_code' => -1,
            'is_excel' => 0
        )));

        // 拼装搜索条件
        $filter = array();
        if (isset($search_filter['id']) && $search_filter['id']) {
            $filter['id'] = $search_filter['id'];
        }

        if($include_zzb_code > -1){
            if($include_zzb_code == 0){
                $filter['zzb_id'] = 0;
            }else{
                $filter['zzb_id >'] = 0;
            }
        }

        $filter['type'] = '100';

        if (isset($search_filter['title']) && $search_filter['title']) {
            $filter['`title` LIKE '] = '%' . $search_filter['title'] . '%';
        }

        if (isset($search_filter['province_id']) && $search_filter['province_id']) {
            $filter['province_id'] = $search_filter['province_id'];
        }

        //获取省市
        $area = _model('area')->getList(array('status' => 1));
        $areaList = array();
        $provinceList = array();
        foreach($area as $k => $v){
            if($v['depth'] == 1){
                $provinceList[$v['area_code']] = $v['area'];
            }
            $areaList[$v['area_code']] = $v['area'];
        }

        $filter['is_delete'] = 1;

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

        $wlist = $this->get_weeks_by_start_end_date('2016-10-1', date('Y-m-d'));
        //获取相关月份的数据
        if (isset($search_filter['week'])) {
            $sectionDate = $wlist[$search_filter['week']];
        } else {
            $numweek = $this->get_weeks_by_before_numweek(6);
            $sectionDate['start'] = end($numweek)['start'];
            $sectionDate['end'] = $numweek[0]['end'];

            $week_key = array_keys($wlist);
            $search_filter['week'] = end($week_key);
        }

        //筛选商店数据
        $store_list = _model('store')->getFields('id', $filter);
        if(!$store_list){
            $store_list = -1;
        }

        $cinema_daily_reprot_filter = array(
            'date >=' => $sectionDate['start'],
            'date <=' => $sectionDate['end'],
            'store_id' => $store_list,
        );

        if($is_excel){
            $this->per_page = 3000;
        }

        $cinema_month_report = get_data_list('cinema_daily_report', $cinema_daily_reprot_filter, $order = $order_string, $page_no = $page, $per_page = $this->per_page);

        if($cinema_month_report){
            $ids = array_column($cinema_month_report, 'store_id');
            $all_cinema_store = _model('store')->getList(array('id' => $ids));
            $all_stores = array();
            foreach($all_cinema_store as $k => $v){
                $all_stores[$v['id']] = $v;
            }
        }
        $zzb_cinema_list = _model('cinema_zzb')->getList(array(1 => 1));
        $zzb_cinema_all = array();
        foreach($zzb_cinema_list as $k => $v){
            $zzb_cinema_all[$v['zzb_code']] = $v;
        }
/*
        $temp = array();
        foreach($cinema_month_report as $ck => $cv){
            $temp[][$cv['store_id']] = $cv;
        }

        $tempnew = array();
        foreach($temp as $ck => $cv){
            $store_id = $box_office = $viewers = $order_money = $spp = $province= null;
            foreach ($cv as $k => $v) {
                $store_id = $v['store_id'];
                $box_office += $v['box_office'];
                $viewers += $v['viewers'];
                $order_money += $v['order_money'];
                $province = $v['province'];
            }
            $tempnew[][$store_id]['store_id'] = $store_id;
            $tempnew[][$store_id]['box_office'] = $box_office;
            $tempnew[][$store_id]['viewers'] = $viewers;
            $tempnew[][$store_id]['order_money'] = $order_money;
            $tempnew[][$store_id]['spp'] = ($order_money > 0) ? ((float)$order_money / ((float)$viewers)) : -1.0;
            $tempnew[][$store_id]['province'] = $province;
        }
*/
        foreach($cinema_month_report as $ck => $cv){
            $cinema = $all_stores[$cv['store_id']];
            $cinema_month_report[$ck]['id'] = $cv['store_id'];
            $cinema_month_report[$ck]['zzb_id'] = $cinema['zzb_id'];


            $cinema_month_report[$ck]['cinema_name'] = $cinema['title'];
            if($cinema['zzb_id'] && $cinema['zzb_id'] > 0){
                $zzb_cinema = $zzb_cinema_all[$cinema['zzb_id']];
                if($zzb_cinema){
                    $cinema_month_report[$ck]['cinema_name'] = $zzb_cinema['cinema_name'];
                    $cinema_month_report[$ck]['circuit'] = $zzb_cinema['circuit'];
                    $cinema_month_report[$ck]['investment_company'] = $zzb_cinema['investment_company'];
                }
            }

            $cinema_month_report[$ck]['province'] = $areaList[$cinema['province_id']];
            $cinema_month_report[$ck]['city'] = $areaList[$cinema['city_id']];
            $cinema_month_report[$ck]['county'] = $areaList[$cinema['district_id']];

            $cinema_month_report[$ck]['add_time'] = $cinema['add_time'];
            $cinema_month_report[$ck]['type_name'] = $cinema['type'];
        }

        if($is_excel){
            $this->export_csv($cinema_month_report);
        }

        Response::assign('store_list', $cinema_month_report);
        Response::assign('search_filter', $search_filter);
        Response::assign('weekList', $wlist);
        Response::assign('order_type', $order_type);
        Response::assign('provinceList', $provinceList);
        Response::assign('include_zzb_code', $include_zzb_code);
        Response::display('admin/cinema_daily_brief.html');
    }

    //根据店铺id获取商铺额外信息
    private function get_detail($id = 0){
        if(!$id){
            return false;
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
            'add_time >=' => $this->getTheMonth(date("Y-m-d")),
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

        return $returnArray;
    }

    public function detail(){
        $id = Request::getParam('id', 0);

        if(!$id){
            api_helper::return_data(0, '商铺信息有误');
        }

        $returnArray = $this->get_detail($id);

        api_helper::return_data(1, $returnArray);
    }

    public function july(){
        // 以防万一,先注释掉执行代码
        $time =  date('2016-09-30');
        $this->cinema_month_order($time);
        echo 'done 2016-09-30';
    }


    // 生成每个月报表数据
    private function cinema_month_order($give_time){
        //指定月影院进货
        $all_cinema_list = _model('store')->getList(array(
            'type' => '100',
            'is_enable' => 1,
            'is_delete' => 1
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
            $month_cinema_audience = -1;
            if($v['zzb_id']){
                $box_office_month = array(
                    'zzb_code' => $v['zzb_id'],
                    'box_office_month >=' => $give_month[0],
                    'box_office_month <=' => $give_month[1],
                    'is_enable' => 1);
                $box_office = _model('cinema_box_office') -> read($box_office_month);
                if($box_office){
                    $month_cinema_box_office_count = $box_office['box_office'];
                    $month_cinema_audience = $box_office['audience'];
                }

            }

            $cinema_month_report = _model('cinema_month_report')->create(array(
                'store_id' => $v['id'],
                'month' => $give_month[1],
                'box_office' => $month_cinema_box_office_count,
                'viewers' => $month_cinema_audience,
                'order_money' => $month_cinema_order_money_count,
                'spp' => ($month_cinema_box_office_count > 0) ? ((float)$month_cinema_order_money_count / ((float)$month_cinema_audience)) : -1.0
            ));
        }
    }

    //返回今年到目前的所有周
    private function getWeekList() {
        $year = date('Y');
        $weeks = date('W', mktime(0, 0, 0, 12, 28, $year));

        $list = array();
        for ($i = 0; $i < $weeks; $i++) {
            $week = $i + 1;
            if ($week < 10) {
                $week = '0' . $week;
            }

            $start = strtotime($year . 'W' . $week);
            $end = strtotime('+1 week -1 day', $start);

            if ($end > time()) {
                break;
            }
            $list[] = date("Y-m-d", $start) . ' ~ ' . date("Y-m-d", $end);
        }

        return $list;
    }

    //根据年,周返回其起始结束日期
    private function get_week_by_year_week($year, $week = 1) {
        if (!$year) {
            $year = date('Y');
        }

        if ($week < 10) {
            $week = '0' . $week;
        }

        $start = strtotime($year . 'W' . $week);
        $end = strtotime('+1 week -1 day', $start);

        $timestamp['start'] = date("Y-m-d", $start);
        $timestamp['end'] = date("Y-m-d", $end);

        return $timestamp;
    }

    /**
     * 获取指定日期之间的各个周
     */
    public function get_weeks_by_start_end_date($sdate, $edate) {
        $range_arr = array();
        do {
            $weekinfo = $this->get_weekinfo_by_date($sdate);
            $start = $weekinfo['week_start_day'];
            $end = $weekinfo['week_end_day'];
            $range_arr[] = array('start' => $start, 'end' => $end);
            $sdate = date('Y-m-d', strtotime($sdate) + 7 * 86400);
        //} while (date('Y-m-d', strtotime($end) + 7 * 86400) <= $edate);
        } while ($end <= $edate);
        return $range_arr;
    }

    /**
     * 获取前几周的开始日期和结束日期
     */
    public function get_weeks_by_before_numweek($num) {
        $sdate = date('Y-m-d');
        $range_arr = array();
        $i = 0;
        do {
            $weekinfo = $this->get_weekinfo_by_date($sdate);
            $start = $weekinfo['week_start_day'];
            $end = $weekinfo['week_end_day'];
            $range_arr[] = array('start' => $start, 'end' => $end);
            $sdate = date('Y-m-d', strtotime($sdate) - 7 * 86400);
            $i++;
        } while ($i < $num);
        return $range_arr;
    }

    /**
     * 根据指定日期获取所在周的起始时间和结束时间
     */
    public function get_weekinfo_by_date($date) {
        $idx = strftime('%u', strtotime($date));
        $mon_idx = $idx - 1;
        $sun_idx = $idx - 7;
        return array(
            'week_start_day' => strftime('%Y-%m-%d', strtotime($date) - $mon_idx * 86400),
            'week_end_day' => strftime('%Y-%m-%d', strtotime($date) - $sun_idx * 86400),
        );
    }

    //返回上个月时间段
    private function getLastMonth(){
        $time = time();
        $firstday=date('Y-m-01',strtotime(date('Y',$time).'-'.(date('m',$time)-1).'-01'));
        $lastday=date('Y-m-d',strtotime("$firstday +1 month -1 day"));
        return array($firstday, $lastday);
    }

    private function getTheMonth($date){//获取指定日期所在月的第一天和最后一天
        $firstday = date("Y-m-01 00:00:00", strtotime($date));
        $lastday = date("Y-m-d 23:59:59",strtotime("$firstday +1 month -1 day"));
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

    private function export_csv($data){
        if(!$data){
            return;
        }

        $li[] = explode(',', '后台id,专资编码,影院名称,院线,影投公司,签约时间,省,市,区,票房/元,观影人次,进货金额,SPP');

        foreach($data as $k=>$v){
            $li[] = array($v['store_id'],$v['zzb_id'],$v['cinema_name'],$v['circuit'],$v['investment_company'],$v['add_time'],$v['province'],$v['city'],$v['county'],$v['box_office'],$v['viewers'],$v['order_money'],$v['spp']);
        }

        _widget('tools.excel')->export('影院月数据_'.time(), array(
            array(
                'name' => '影院月报表',
                'data' => array(
                    'data' => $li,
                ),
            )
        ));
    }
}
