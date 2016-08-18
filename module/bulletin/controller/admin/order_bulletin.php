<?php

class Action
{
    private $per_page = 10;

    public function index(){
        $page_no  = $search_filter = $is_excel = null;

        extract(URLTracker::init(array(
            'page_no' => 1,
            'search_filter' => array(),
            'is_excel' => 0,
        )));
        $relation = array();
        $relation['date !='] = "";
        if (isset($search_filter['start_date']) && $search_filter['start_date']) {
            $relation['date >='] = $search_filter['start_date'];
        }

        if (isset($search_filter['end_date']) && $search_filter['end_date']) {
            $relation['date <='] = $search_filter['end_date'];
        }
        $relation_count = _model('admin_app_order_device_bulletin_day')->getTotal($relation);
        if($relation_count){
            $pager = new Pager($this->per_page);
            if ($pager->generate($relation_count)) {
                Response::assign('pager', $pager);
            }
            $device_by = ' ORDER BY `id` DESC ';
            if ($is_excel != 1) {
                $device_by .= $pager->getLimit($page_no);
            }

            $relation_info = _model('admin_app_order_device_bulletin_day')->getList($relation, $device_by);
            foreach($relation_info as $k => $v){
                $relation_info[$k]['partner_order_data'] = json_decode($v['partner_order_data'], true);
                $relation_info[$k]['manager_order_data'] = json_decode($v['manager_order_data'], true);
            }
            /*if ($is_excel == 1) {
                $this->export_excel($relation_info);
            }*/
            Response::assign('count', $relation_count);
        }
        if (empty($relation_info)) {
            $relation_info = array();
        }

        Response::assign('relation_info', $relation_info);
        Response::assign('search_filter', $search_filter);

        Response::display('admin/order_bulletin.html');
    }
}