<?php
/**
 *
 */

class cinema_brief_widget{

//    生成每个月报表数据
    public function cinema_month_order($give_time){
        //上个月影院进货
        $month = array(
            'confirm_payoff_time >=' => $this->getTheMonth($give_time)[0],
            'confirm_payoff_time <=' => $this->getTheMonth($give_time)[1],
            'status' => 1,
            'is_payoff' => 1);

        $all_cinema_list = _model('store')->getList(array('type' => array(100, 105)));
        foreach($all_cinema_list as $k=>$v){
            //获取上个月的订单量
            $month['store_id'] = $v['id'];
            $month_cinema_order = _model('order')->getList($month);

            
        }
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
