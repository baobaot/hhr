<?php
/**
 *
 */

class cinema_brief_widget{

//    生成每个月报表数据
    public function cinema_month_order($give_time){
        //指定月影院进货
        $give_month = $this->getTheMonth($give_time);
        $month = array(
            'confirm_payoff_time >=' => $give_month[0],
            'confirm_payoff_time <=' => $give_month[1],
            'status' => 1,
            'is_payoff' => 1);

        $all_cinema_list = _model('store')->getList(array('type' => array(100, 105)));
        foreach($all_cinema_list as $k=>$v){
            //获取上个月的订单量
            $month['store_id'] = $v['id'];
            $month_cinema_order = _model('order')->getList($month);

            //指定月份进货金额
            $month_cinema_order_money_count = 0;
            foreach($month_cinema_order as $mk => $mv){
                $month_cinema_order_money_count += (int)$mv['payoff_money'];
            }

            //指定月份票房
            if($v['zzb_id']){
                $box_office_month = array(
                    'zzb_code' => $v['zzb_id'],
                    'box_office_month >=' => $give_month[0],
                    'box_office_month <=' => $give_month[1],
                    'is_enable' => 1);
                $box_office = _model('cinema_box_office') -> getList($box_office_month);
                $month_cinema_box_office_count = $box_office['box_office'];
            } else {
                $month_cinema_box_office_count = -1;
            }
        }
    }

    //生成每天的报表数据
    public function cinema_daily_order($date) {
        if (!$date) {
            $date = strtotime('-1 day');
        }
        $date = date('Y-m-d', $date);
        //判断是否已经有数据了
        $sum = _model('cinema_daily_box_office')->getTotal(array('box_office_date' => $date));
        if ($sum) {
            echo 'EXISTS    ::' . $date . "\n";
            return;
        }
        $ndate = str_replace('-', '', $date);
        $key = 'FN6LQQtZz3VprtbrW377gDatjBlskVPyuMuvXc5Q';
        $str = 'ymd=' . $ndate;
        $sign = md5($str . $key);
        $url = 'http://a.cinemasmedia.cn/api/bbt-gjdyzjb_cinema_read.do';
        $data = array(
            'ymd' => $ndate,
            'sign' => $sign
        );
        $res = curl_request($url, 'post', $data);
        if (!$res) {
            echo 'CRUL DATA IS NULL ::' . $date . "\n";
            return;
        }
        $res = json_decode($res, 1);
        if ($res['code'] != 0) {
            echo $res['message'] . ' ::' . $date . "\n";
            return;
        }
        $result = $res['result']['data'];
        if (!$result) {
            echo 'NO RECORD ::' . $date . "\n";
            return;
        }
        foreach ($result as $value) {
            _model('cinema_daily_box_office')->create(array(
                'zzb_code' => $value['cinemacode'],
                'box_office' => $value['boxoffice_total'],
                'audience' => $value['person_total'],
                'countshow' => $value['play_num'],
                'box_office_date' => $date
            ));
        }
        $store_filter = array(
            'type' => '100',
            'is_enable' => 1,
            'is_delete' => 1
        );
        $all_cinema_list = _model('store')->getList(enable_filter($store_filter));
        foreach ($all_cinema_list as $k=>$v) {
            $order_filter = array(
                'store_id' => $v['id'],
                'receiver_time >=' => $date . ' 00:00:00',
                'receiver_time <=' => $date . ' 23:59:59',
                'status' => 1,
                'is_enable' => 1,
                'progress !=' => 15
            );
            //指定日期进货金额
            $month_cinema_order_money_count = _model('order')->getFields('price', enable_filter($order_filter));
            $month_cinema_order_money_count = $month_cinema_order_money_count ? format_money(array_sum($month_cinema_order_money_count)) : 0.00;
            //指定日期票房、观影人数
            $month_cinema_box_office_count = null;
            $month_cinema_audience = null;
            if ($v['zzb_id']) {
                $box_office_date = array(
                    'zzb_code' => $v['zzb_id'],
                    'box_office_date =' => $date,
                    'is_enable' => 1
                );
                $box_office = _model('cinema_daily_box_office')->field('box_office', 'audience')->read($box_office_date);
                if ($box_office) {
                    $month_cinema_box_office_count = $box_office['box_office'];
                    $month_cinema_audience = $box_office['audience'];
                }
            }
            _model('cinema_daily_report')->create(array(
                'store_id' => $v['id'],
                'date' => $date,
                'box_office' => $month_cinema_box_office_count,
                'viewers' => $month_cinema_audience,
                'order_money' => $month_cinema_order_money_count,
                'spp' => ($month_cinema_box_office_count > 0) ? ((float)$month_cinema_order_money_count / ((float)$month_cinema_audience)) : null,
                'province' => $v['province_id']
            ));
        }
        echo 'SUCCESS   ::' . $date . "\n";
    }

    /**
     * 导出excel发送邮件
     */
    public function export_list_email()
    {
        // 导出
//        _widget('admin_data.data')->export_list(0);
        $url = STATIC_URL .'/images/data/'.basename($this->path);
        // 给客户发一封
        if (ONDEV) {
            _widget('email')->mail(email_config::$coder_email_list, '抱抱堂运营数据', '下载地址： '.$url);
        } else {
            _widget('email')->mail(email_config::$user_email_list, '抱抱堂运营数据', '下载地址： '.$url);
        }
    }

    /**
     * 按照时间返回对应的日，周，月，统计用
     * @param unknown_type $type
     * @param unknown_type $time
     * @return string
     */
    private function get_date($type, $time = '')
    {
        if (!$time)  $time = time();

        if ($type == 'day') {
            $date = date('Y-m-d', $time);
        } else if ($type == 'week') {
            // 第几周
            $date = strftime('%Y%W', $time);
        } else if ($type == 'month') {
            $date = date('Ym', $time);
        }
        return $date;
    }


    //返回上个月时间段
    private function getLastMonth(){
        $time = time();
        $firstday=date('Y-m-01',strtotime(date('Y',$time).'-'.(date('m',$time)-1).'-01'));
        $lastday=date('Y-m-d',strtotime("$firstday +1 month -1 day"));
        return array($firstday, $lastday);
    }

    //获取指定日期所在月的第一天和最后一天
    function getTheMonth($date){
        $firstday = date("Y-m-01",strtotime($date));
        $lastday = date("Y-m-d",strtotime("$firstday +1 month -1 day"));
        return array($firstday,$lastday);
    }
}
?>
