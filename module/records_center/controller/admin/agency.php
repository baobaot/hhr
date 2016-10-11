<?php

class Action
{
    public function index() {

        $data = $from = $to = $search_filter = null;

        extract(URLTracker::init(array(
            'search_filter' => array(
                'agency_id' => 0,
                'start_date' => $from,
                'end_date' => $to,
            ),
        )));

        $agency_id = $search_filter['agency_id'];

        $AGENCY_LIST = user_helper::get_all_dealers_info();

        // 支付时间
        if (isset($search_filter['start_date']) && $search_filter['start_date']) {
            $from = $search_filter['start_date'];
        }
        if (isset($search_filter['end_date']) && $search_filter['end_date']) {
            $to = $search_filter['end_date'];
        }

        if (!$from || !$to) {
            $from = $to = date('Y-m-d', strtotime('-1 day'));
            URLTracker::parse(array(
                'search_filter' => array(
                    'start_date' => $from,
                    'end_date' => $to
                )
            ), 1);
        }

        if ($agency_id > 0) {
            $filter = array();
            $filter['date >='] = $from;
            $filter['date <='] = $to;
            $filter['agency_id'] = $agency_id;

            $index = goods_helper::get_goods_category_ids();

            $ret = _model('metadata_goods_sku_daily')->getList($filter);
            var_dump($index, $ret);
        }

        Response::assign('data', $data);
        Response::assign('AGENCY_LIST', $AGENCY_LIST);
        Response::display('admin/agency.html');
    }
}