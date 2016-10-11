<?php

class Action
{
    public function index() {

        $basis = $data = $from = $to = $search_filter = null;

        extract(URLTracker::init(array(
            'search_filter' => array(
                'goods_id' => array(),
                'category_id' => array(),
                'province_id' => array(),
                'start_date' => $from,
                'end_date' => $to,
            ),
        )));

        $goods_id = $search_filter['goods_id'];
        $category_id = $search_filter['category_id'];

        $GOODS_LIST = goods_config::goods_list();
        $CATEGORY_LIST = goods_config::goods_category();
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

        //        if (empty($category_id) || (count($category_id) == 1 && $category_id[0] == 0)) {
        //            $category_id = array();
        //        }
        //
        //        if (empty($goods_id) || (count($goods_id) == 1 && $goods_id[0] == 0)) {
        //            $goods_id = array();
        //        }

        if (!empty($category_id)) {
            $basis = $category_id;
            $basis_name = 'category_id';
            $basis_index_list = $CATEGORY_LIST;
        } elseif (!empty($goods_id)) {
            $basis = $goods_id;
            $basis_name = 'goods_id';
            $basis_index_list = $GOODS_LIST;
        }

        if ($basis) {

            $filter = ' WHERE 1' .
                      ($from ? ' AND m.`date` >= \'' . $from . '\'' : '') .
                      ($to ? ' AND m.`date` <= \'' . $to . '\'' : '') .
                      ' AND m.`'.$basis_name.'` IN (' .
                      (join(',', $basis)) .
                      ')';

            // 地区出货,销售额汇总
            $SQL = 'SELECT ' . join(',', array(
                    'm.`' . $basis_name . '`',
                    'SUM(m.`real_price`) sum_price',
                    'SUM(m.`goods_num`) sum_num',
                )) . ' FROM `metadata_goods_sku_daily` m' . $filter . ' GROUP BY m.`' . $basis_name . '`';

            $sums = _model('operator')->run('metadata_goods_sku_daily', 'getAll', $SQL);

            $data = array();
            foreach ($sums as $item) {
                $item['name'] = $basis_index_list[$item[$basis_name]]['title'];
                $data[] = $item;
            }
        }
        // Response::assign('title_column', $title_column);
        Response::assign('data', $data);
        Response::assign('AGENCY_LIST', $AGENCY_LIST);
        Response::assign('CATEGORY_LIST', $CATEGORY_LIST);
        Response::assign('GOODS_LIST', $GOODS_LIST);
        Response::display('admin/goods.html');
    }
}

?>