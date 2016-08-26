<?php

class action
{

    private $per_page = 100;

    public function index() {

        $search_filter = $page_no = $status = null;

        extract(URLTracker::init(array(
            'search_filter' => array(),
            'page_no' => 1,
            'status' => '-1',
        )));

        $filter = array();

        //地域筛选
        if (isset($search_filter['district_id']) && $search_filter['district_id']) {
            $store_filter['district_id'] = $search_filter['district_id'];
            $area = _widget('area')->get_area_info_by_area_code($search_filter['district_id']);
            Response::assign('area', $area);
        } elseif (isset($search_filter['city_id']) && $search_filter['city_id']) {

            $store_filter['city_id'] = $search_filter['city_id'];
            $area = _widget('area')->get_area_info_by_area_code($search_filter['city_id']);
            Response::assign('area', $area);
        } elseif (isset($search_filter['province_id']) && $search_filter['province_id']) {

            $store_filter['province_id'] = $search_filter['province_id'];
            $area = _widget('area')->get_area_info_by_area_code($search_filter['province_id']);
            Response::assign('area', $area);
        }

        $store_filter = array();
        if (isset($search_filter['store_name']) && $search_filter['store_name']) {
            $store_filter['title'] = $search_filter['store_name'];
        }
        if ($store_filter) {
            $store_list = _model('store')->getFields('id', $store_filter);
            if (!empty($store_list)) {
                $filter['`store_id`'] = $store_list;
            } else {
                $filter['`store_id`'] = '-1';//所输条件没有查到店铺
            }
        }

        if ('-1' != $status) {
            $filter['status'] = $status;
        } else {
            $filter['status >='] = '0';
        }

        if (!isset($search_filter['job_id']) || !$search_filter['job_id']) {
            $job_id = topic_helper::get_default_job_id();
            $filter['job_id'] = $job_id;
            $search_filter['job_id'] = $job_id;
        }

        $job_comply_count = _model('topic_job_comply')->getTotal(enable_filter($filter));
        $job_comply_list = array();
        if ($job_comply_count) {
            $pager = new Pager($this->per_page);
            if ($pager->generate($job_count)) {
                Response::assign('pager', $pager);
            }
            $job_comply_list = get_data_list('topic_job_comply', enable_filter($filter), ' ORDER BY `upload_time` DESC', $pager->getLimit($page_no));
            foreach ($job_comply_list as $key => $item) {
                $store_info = store_helper::get_store_info($item['store_id']);
                $store_info['cover'] = store_helper::cover($store_info['cover']);

                $job_comply_list[$key]['store_info'] = $store_info;

                $job_comply_list[$key]['dealer_info'] = user_helper::get_user_info($item['parent_id']);
                if ($item['parent_id'] == $item['uploader_id']) {
                    $job_comply_list[$key]['uploader_info'] = $job_comply_list[$key]['dealer_info'];
                } else {
                    $job_comply_list[$key]['uploader_info'] = user_helper::get_user_info($item['uploader_id']);
                }

                $pics = json_decode($item['pics'], 1);
                foreach ($pics as $p => $pic) {
                    $pics[$p] = _image($pic);
                }
                $job_comply_list[$key]['pics'] = $pics;
            }
        }

        Response::assign('search_filter', $search_filter);
        Response::assign('job_list', topic_helper::get_job_list());
        Response::assign('job_comply_list', $job_comply_list);
        Response::display('admin/job_comply_list.html');
    }
}