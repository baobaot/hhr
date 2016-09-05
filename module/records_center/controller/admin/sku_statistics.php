<?php

class Action
{
    public function index(){
        $search_filter = null;

        extract(URLTracker::init(array(
            'search_filter' => array(),
        )));
        $order_filter['type'] = 1;
        $order_filter['is_enable'] = 1;
        $order_filter['status'] = 1;
        $order_filter['progress != '] = 15;
        if (isset($search_filter['start_date']) && $search_filter['start_date']) {
            $order_filter['add_time >='] = $search_filter['start_date']." 00:00:00";
        }

        if (isset($search_filter['end_date']) && $search_filter['end_date']) {
            $order_filter['add_time <='] = $search_filter['end_date']." 23:59:59";
        }
        $order_id_list = _model("order")->getFields('id',$order_filter);
        $sku_message_list = sku_statistics_helper::get_goods_message($order_id_list);
        $sku_message = array();
        $sku_message['goods_num'] = $sku_message_list[$search_filter['sku_name'].'_goods_name'];
        $sku_message['real_price'] = $sku_message_list[$search_filter['sku_name'].'_real_price'];
print_r($sku_message);exit;


    }
}
?>