<?php

class records_center_widget
{
    private $dir = '';

    public function __construct() {
        $this->dir = EXPORT_PATH;
    }

    public function daily_summary_agency_goods_sku_once() {
        return;
        $oldest = _model('order')->read(array('deliver_time !=' => '0000-00-00 00:00:00'), ' ORDER BY `deliver_time` ASC LIMIT 1');
        $oldest_time = strtotime($oldest['deliver_time']) - 86400;
        $last_time = strtotime('-1 day');

        while ($oldest_time < $last_time) {
            $this->daily_summary_agency_goods_sku($oldest_time);
            $oldest_time += 86400;
        }
    }

    /**
     * 存入数据表
     */
    public function daily_summary_agency_goods_sku($date = null) {
        if (!$date) {
            $date = strtotime('-1 day');
        }

        $date = date('Y-m-d', $date);

        $start_time = $date . ' 00:00:00';
        $end_time = $date . ' 23:59:59';

        $filter = array();

        $filter['is_enable'] = 1;
        $filter['type'] = 1;
        $filter['deliver_time >= '] = $start_time;
        $filter['deliver_time <= '] = $end_time;
        $filter['progress != '] = order_config::DEALER_CANCEL;

        $goods_category_index = goods_config::get_goods_category_ids();

        $sum = _model('metadata_dealer_order_goods_sku_daily')->getTotal(array('type' => 1, 'date' => $date));

        if ($sum) {
            echo 'EXISTS    ::' . $date . "\n";
            return;
        }

        $order_list = _model('order')->getList(enable_filter($filter));

        if (empty($order_list)) {
            echo 'NO RECORD ::' . $date . "\n";
            return;
        }

        foreach ($order_list as $order) {
            $location = dealers_helper::get_dealers_location($order['user_id'])[$order['user_id']];
            $detail = order_helper::get_order_relation_by_order_id($order['id']);

            foreach ($detail as $goods) {
                $data = array(
                    'order_id' => $order['id'],
                    'type' => $order['type'],
                    'store_id' => $order['store_id'],
                    'user_id' => $order['user_id'],
                    'agency_id' => $order['user_id'],
                    'category_id' => $goods_category_index[$goods['goods_id']],
                    'province_code' => $location[0],
                    'city_code' => $location[1],
                    'county_code' => $location[2],
                    'goods_id' => $goods['goods_id'],
                    'sku_id' => $goods['sku_id'],
                    'goods_price' => $goods['goods_price'],
                    'goods_num' => $goods['goods_num'],
                    'real_price' => $goods['real_price'],
                    'diff_sum_price' => $goods['diff_sum_price'],
                    'date' => $date,
                    'add_time' => datetime(),
                );

                _model('metadata_dealer_order_goods_sku_daily')->create($data);
            }
        }

        echo 'SUCCESS   ::' . $date . "\n";
    }
}