<?php

/**
 * 任务执行管理
 */

class action
{

    private $per_page = 100;

    /**
     * 任务执行列表
     *
     * @throws AnException
     */
    public function index() {

        $search_filter = $page_no = $status = $job_id = null;

        extract(URLTracker::init(array(
            'search_filter' => array(),
            'page_no' => 1,
            'status' => '-1',
            'job_id' => 0,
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

        //        if (!isset($search_filter['job_id']) || !$search_filter['job_id']) {
        //            $job_id = topic_helper::get_default_job_id();
        //            $search_filter['job_id'] = $job_id;
        //        }
        //
        //        $filter['job_id'] = $search_filter['job_id'];

        if ($job_id == 0) {
            $job_id = topic_helper::get_default_job_id();
            URLTracker::set('job_id', $job_id, 1);
        }

        $filter['job_id'] = $job_id;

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

                if (!empty($item['extra'])) {
                    $job_comply_list[$key]['extra'] = nl2br($item['extra']);
                }

                if (!empty($item['reject_reason'])) {
                    $job_comply_list[$key]['reject_reason'] = nl2br($item['reject_reason']);
                }
            }
        }

        Response::assign('search_filter', $search_filter);
        Response::assign('job_list', topic_helper::get_job_list());
        Response::assign('job_comply_list', $job_comply_list);
        Response::display('admin/job_comply_list.html');
    }

    /**
     * 审批
     *
     * @throws AnException
     */
    public function verify() {
        $action = an_request('action', '');
        $id = an_request('id', 0);

        if (!$action || $id == 0) {
            return_data(1, '无效的操作');
        }

        $data = array();

        switch ($action) {
            case 'accept':
                $selected = intval(an_request('selected', -1));
                if ($selected < 0) {
                    return_data(1, '未选择任何图片');
                }
                $info = _uri('topic_job_comply', $id);
                if (empty($info)) {
                    return_data(1, '数据错误');
                }
                $pics = json_decode($info['pics'], true);
                $pics = array_slice($pics, $selected, 1);
                $data['pics'] = json_encode($pics);
                $data['status'] = 1;
                break;
            case 'reject':
                $reject_reason = trim(an_request('reject_reason', ''));
                if (empty($reject_reason)) {
                    return_data(1, '请填写驳回理由');
                }
                $data['status'] = 2;
                $data['reject_reason'] = $reject_reason;
                break;
        }

        $ret = _model('topic_job_comply')->update(array('id' => $id), $data);

        if ($ret) {
            return_data(0, '审批成功', _uri('topic_job_comply', $id));
        }

        return_data(1, '审批失败, 请稍后重试');
    }
}