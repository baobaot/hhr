<?php
/**
 * 影投管理
 */
class Action
{
    private $per_page = 20;

    /**
     * 影投报表
     * @author xiaolin
     * @date   2016-10-16
     * @return
     */
    public function index() {
        $store_ids = array(307, 312);
        $deliver_order_num = order_helper::get_order_num_by_progress(array(5), $type = 5, array('store_id' => $store_ids));
        $receiver_order_num = order_helper::get_order_num_by_progress(array(10), $type = 5, array('store_id' => $store_ids));
        $cancel_order_num = order_helper::get_order_num_by_progress(array(15), $type = 5, array('store_id' => $store_ids));
        $all_order_num = order_helper::get_order_num_by_progress(array(1,3,5,10,15), $type = 5, array('store_id' => $store_ids));
        $all_money_num = _widget('stat.api_stat')->get_store_sale_data($store_ids, 'all', 'price');
        
        $res = array(
            'store_num' => count($store_ids),
            'purchase_money' => $all_money_num, //累计进货总金额
            'deliver_order_num' => $deliver_order_num, //配送中订单总数
            'receiver_order_num' => $receiver_order_num, //已收货订单总数
            'cancel_order_num' => $cancel_order_num, //撤销订单总数
            'all_order_num' => $all_order_num, //所有订单总数
            'store_half_year_order_data' => store_helper::get_half_year_order_by_store_id($store_ids), //近半年的进货金额与订单数量
        );

        Response::assign('data', $res);
        Response::display('admin/index.html');
    }

    /**
     * 订单列表
     * @author xiaolin
     * @date   2016-10-16
     * @return
     */
    public function order_list() {
        $page_no = $progress = $search_filter = null;

        extract(URLTracker::init(array(
            'page_no' => 1,
            'progress' => '-1',
            'search_filter' => array(),
        )));

        // 拼装搜索条件
        $filter['is_enable'] = 1;
        $filter['status'] = 1;

        if ($progress != -1) {
            $filter['progress'] = $progress;
        }

        if (isset($search_filter['order_code']) && $search_filter['order_code']) {
            $decoded_id = order_helper::order_id_decode($search_filter['order_code']);
            $filter['id'] = $decoded_id ? $decoded_id : -1;
        }

        if (isset($search_filter['user_name']) && $search_filter['user_name']) {
            $user_info = user_helper::get_user_info_by_username($search_filter['user_name']);
            $filter['user_id'] = $user_info ? $user_info['id'] : -1;
        }

        // 下单时间
        if (isset($search_filter['start_date_add']) && $search_filter['start_date_add']) {
            $filter['add_time >='] = $search_filter['start_date_add'] . ' 00:00:00';
        }
        if (isset($search_filter['end_date_add']) && $search_filter['end_date_add']) {
            $filter['add_time <='] = $search_filter['end_date_add'] . ' 23:59:59';
        }

        $order_list = array();
        $order_count = _model('order')->getTotal(enable_filter($filter));
        if ($order_count) {
            $pager = new Pager($this->per_page);
            if ($pager->generate($order_count)) {
                Response::assign('pager', $pager);
            }

            $order_list = _model('order')->getList(enable_filter($filter), ' ORDER BY `id` DESC ');
            foreach ($order_list as $k => $v) {
                // 获取订单分支表信息
                $order_branch_info = _uri('order_branch', array('order_id' => $v['id']));
                if (!empty($order_branch_info)) {
                    $order_list[$k]['receiver_type'] = $order_branch_info['receiver_type'];
                    if (1 == $order_branch_info['receiver_type']) {
                        $order_list[$k]['receiver_extra'] = '合伙人确认到货';
                    } elseif (3 == $order_branch_info['receiver_type']) {
                        $order_list[$k]['receiver_extra'] = '超过七天系统自动确认到货';
                    } elseif (2 == $order_branch_info['receiver_type']) {
                        $order_list[$k]['receiver_extra'] = $order_branch_info['receiver_extra'];
                    } else {
                        $order_list[$k]['receiver_extra'] = '';
                    }
                } else {
                    $order_list[$k]['receiver_type'] = 0;
                    $order_list[$k]['receiver_extra'] = '此单出现致命问题!请联系管理员';
                }

                $order_list[$k]['order_relation'] = _model('order_relation')->getList(array(
                    'order_id' => $v['id'],
                    'status' => 1
                ));
                $order_list[$k]['order_relation_count'] = count($order_list[$k]['order_relation']);

                $order_list[$k]['order_exchange_relation'] = _model('order_exchange_relation')->getList(array(
                    'order_id' => $v['id'],
                    'status' => 1
                ));
                $order_list[$k]['order_exchange_relation_count'] = count($order_list[$k]['order_exchange_relation']);

                $order_list[$k]['sku_count'] = $order_list[$k]['order_relation_count'] +
                    $order_list[$k]['order_exchange_relation_count'];

                $order_list[$k]['pay_time_long'] = '';
                $order_list[$k]['deliver_time_long'] = '';
                if ($v['pay_time'] != '0000-00-00 00:00:00') {
                    $add_time_tmp = strtotime($v['add_time']);
                    $pay_time_tmp = strtotime($v['pay_time']);
                    $pay_time_long = $pay_time_tmp - $add_time_tmp;
                    $order_list[$k]['pay_time_long'] = order_helper::time_format($pay_time_long);
                    if ($v['deliver_time']) {
                        $deliver_time_tmp = strtotime($v['deliver_time']);
                        if ($deliver_time_tmp) {
                            $deliver_time_long = $deliver_time_tmp - $pay_time_tmp;
                            $order_list[$k]['deliver_time_long'] = order_helper::time_format($deliver_time_long);
                        }
                    }
                }

            }
        }

        Response::assign('order_list', $order_list);
        Response::assign('progress', $progress);
        Response::assign('search_filter', $search_filter);

        Response::display('admin/order_list.html');
    }
}