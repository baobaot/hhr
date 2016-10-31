<?php

/**
 * alltosun.com 抱抱币记录控制器 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2014-11-17 下午6:41:46 $
 * $Id: index.php 156254 2015-12-17 03:28:07Z gaoa $
 */
class Action
{
    private $per_page = 20;

    /**
     * 为用户添加抱抱币
     */
    public function add_bbcoin() {
        $id = Request::getParam('id', 0);

        if (!$id) {
            return false;
        }

        $user_info = _uri('user', $id);
        if (!$user_info) {
            return '此用户不存在!';
        }

        $parent_type_list = _model('bbcoin_type')->getList(array('parent_id' => 0, 'status' => 1));

        $parent_ids = array();
        $bbcoin_type_list = array();
        if ($parent_type_list) {
            foreach ($parent_type_list as $key => $value) {

                array_push($parent_ids, $value['id']);
                $bbcoin_type_list[$key]['id'] = $value['id'];

                $bbcoin_type_list[$key]['res_name'] = $value['res_name'];
                $bbcoin_type_list[$key]['type_list'] = _model('bbcoin_type')->getList(array(
                    'parent_id' => $value['id'],
                    'status' => 1
                ));

            }
        }

        Response::assign('user_info', $user_info);
        Response::assign('bbcoin_type_list', $bbcoin_type_list);
        Response::display('admin/add_bbcoin.html');
    }

    /**
     * 后台人工修改抱抱币
     */
    public function change() {
        $param = Request::getParam('bbcoin', array());

        $data = array();
        $data['user_id'] = $param['user_id'];
        $data['admin_id'] = user_helper::get_user_id();
        $data['bbcoin'] = intval($param['bbcoin']); // TODO bbcoin 取整, 后台为忽略取整
        $data['res_id'] = $param['res_id'];
        $data['extra'] = $param['extra'];

        $user_info = _uri('user', $data['user_id']);
        if ($user_info) {
            $ret = bbcoin_helper::change_bbcoin($data);
            if (!$ret) {
                return '添加失败!';
            }
        } else {
            return '未找到此用户信息!';
        }

        Response::assign('status', 1);
        Response::redirect('bbcoin/admin.html');
    }


    /**
     * 抱抱币记录列表
     */
    public function index() {
        $page_no = $status = $search_filter = $res_id = $is_excel = null;

        extract(URLTracker::init(array(
            'page_no' => 1,
            'status' => 1,
            'search_filter' => array(),
            'res_id' => '0',
            'is_excel' => '0',
        )));

        //过滤条件
        $filter = array();

        // 用户名的过滤
        if (isset($search_filter['user_name']) && $search_filter['user_name']) {
            $ids = user_helper::get_user_ids_by_name($search_filter['user_name']);
            $filter['user_id'] = $ids;
        }

        // 操作人的过滤
        if (isset($search_filter['admin_name']) && $search_filter['admin_name']) {
            $ids = user_helper::get_user_ids_by_name($search_filter['admin_name']);
            $filter['admin_id'] = $ids;
        }

        if (isset($search_filter['start_date']) && $search_filter['start_date']) {
            $filter['add_time >='] = $search_filter['start_date'] . ' 00:00:00';
        }

        if (isset($search_filter['end_date']) && $search_filter['end_date']) {
            $filter['add_time <='] = $search_filter['end_date'] . ' 23:59:59';
        }

        if ($res_id != '0') {
            $filter['res_id'] = $res_id;
        }

        if (!$filter) {
            $filter['user_id >'] = 0;
        }

        $table_name = 'bbcoin_record';

        if ($is_excel == 1) { // 导出
            if (empty($search_filter['start_date']) && empty($search_filter['end_date'])) {
                return '请先选择需要导出的时间范围,点击搜索按钮查询结果,再导出excel';
            } elseif (empty($search_filter['start_date'])) {
                $filter['add_time >='] = date('Y-m-d', strtotime($search_filter['end_date']) - (364 * 86400)) .
                                         ' 00:00:00';
            } elseif (empty($search_filter['end_date'])) {
                $filter['add_time <='] = date('Y-m-d') . ' 23:59:59';
            }
            if (abs(strtotime($filter['add_time >=']) - strtotime($filter['add_time <='])) > 365 * 86400) {
                return '时间跨度过大, 请选择范围一年以内';
            }
            $bbcoin_list = get_data_list_all($table_name, $filter);
        } else {
            $bbcoin_list = get_data_list($table_name, $filter, ' ORDER BY `id` DESC ', $page_no, $this->per_page);
        }

        if ($bbcoin_list) {

            // $bbcoin_list = bbcoin_helper::bbcoin_record_format($bbcoin_list);
            // 分配用户名和操作人姓名
            foreach ($bbcoin_list as $k => $v) {
                // 抱抱币类型
                $type_info = _uri('bbcoin_type', $v['res_id']);
                if ($type_info && $type_info['status'] == 1) {
                    $bbcoin_list[$k]['res_name'] = $type_info['res_name'];
                } else {
                    $bbcoin_list[$k]['res_name'] = '其他途径';
                }
                $bbcoin_list[$k]['user_name'] = user_helper::display_name($v['user_id']);

                $user_info = _uri('user', $v['user_id']);
                $bbcoin_list[$k]['user_name'] = $user_info['user_name'];
                $bbcoin_list[$k]['realname'] = $user_info['realname'];

                if ($v['admin_id']) {
                    $admin_name = _uri('user', $v['admin_id'], 'realname');
                    $bbcoin_list[$k]['admin_name'] = $admin_name;
                } else {
                    $bbcoin_list[$k]['admin_name'] = '系统';
                }

                if ($v['order_id']) {
                    $order_info = order_helper::get_order_detail($v['order_id']);
                    $store_info = store_helper::get_store($order_info['store_id']);
                    $agency_info = _uri('user', $order_info['agency_id']);
                    $bbcoin_list[$k]['order_info'] = $order_info;
                    $bbcoin_list[$k]['store_info'] = $store_info;
                    $bbcoin_list[$k]['agency_info'] = $agency_info;
                }
            }
        }

        // 导出二次处理
        if ($is_excel == 1) {
            $file = $table_name .
                    (!empty($search_filter['user_name']) ? '_' . $search_filter['user_name'] : '') .
                    (!empty($search_filter['admin_name']) ? '_' . $search_filter['admin_name'] : '') .
                    (!empty($search_filter['start_date']) ? '_' . $search_filter['start_date'] : '_~') .
                    (!empty($search_filter['end_date']) ? '_' . $search_filter['end_date'] : '_~');
            $this->export_excel($file, $bbcoin_list);
        }

        $bbcoin_type = _model('bbcoin_type')->getList(array(1 => 1));

        Response::assign('bbcoin_list', $bbcoin_list);
        Response::assign('bbcoin_type', $bbcoin_type);
        Response::assign('status', $status);
        Response::assign('search_filter', $search_filter);

        Response::display('admin/bbcoin_record_list.html');
    }

    /**
     * 伪删除
     */
    public function delete() {
        $id = Request::getParam('id');

        $ids = explode(',', $id);
        foreach ($ids as $k => $v) {
            _model('bbcoin_record')->update($v, array('status' => 0));
        }

        return 'ok';
    }

    /**
     * 恢复
     */
    public function change_status() {
        //接收id
        $id = Request::Get('id', 1);

        _model('bbcoin_record')->update($id, array('status' => 1));

        Response::assign('status', 1);
        Response::redirect(AnUrl('bbcoin/admin?status=1'));
    }

    /**
     * 物理删除
     */
    public function delete_record() {
        //接收id
        $id = Request::getParam('id');

        $ids = explode(',', $id);
        foreach ($ids as $k => $v) {
            _model('bbcoin_record')->delete($v);
        }

        return 'ok';
    }

    /**
     * 接受ajax传递的用户名,进行查询
     */
    public function ajax_search() {
        $user_name = Request::getParam('user_name', '');

        if (!$user_name) {
            echo 0;
        }
        //根据接受的值查询符合条件的用户
        $user_ids = user_helper::get_user_ids_by_name($user_name);

        // $user_id_list = explode(',', $user_ids);

        $user_list = array();
        foreach ($user_ids as $k => $v) {
            array_push($user_list, user_helper::get_user_info($v));
        }
        if ($user_list) {
            echo json_encode($user_list);
        } else {
            echo 0;
        }

    }

    /**
     * 接受ajax传递的用户id,获取对应旗下的分店列表
     */
    public function ajax_search_store_list() {
        $user_id = Request::getParam('user_id', 1);

        if (!$user_id) {
            echo 0;
        }

        $store_list = array();

        // 根据用户id获取旗下的商铺列表
        $store_list = store_helper::get_store($user_id);

        if ($store_list) {
            echo json_encode($store_list);
        } else {
            echo 0;
        }

    }

    private function export_excel($file, $data){
        if(!$data){
            return;
        }

        $export[] = explode(',', '用户名, 姓名, 抱抱币, 来源, 操作人, 记录时间, 备注, 店铺id, 店铺名称, 合伙人id, 合伙人姓名, 订单号');

        $send = 0;
        $back = 0;
        foreach ($data as $k => $v) {
            if ($v['bbcoin'] > 0) {
                $send += $v['bbcoin'];
            } elseif ($v['bbcoin'] < 0) {
                $back += $v['bbcoin'];
            }

            $store_id = $store_title = $agency_id = $agency_realname = $order_no = '';
            if (isset($v['store_info']) && $v['store_info']) {
                $store_id = $v['store_info']['id'];
                $store_title = $v['store_info']['title'] . '(' . $v['store_info']['title_branch'] . ')';
            }

            if (isset($v['agency_info']) && $v['agency_info']) {
                $agency_id = $v['agency_info']['id'];
                $agency_realname = $v['agency_info']['realname'];
            }

            if (isset($v['order_info']) && $v['order_info']) {
                $order_no = $v['order_info']['order_no'];
            }

            $export[] = array(
                $v['user_name'],
                $v['realname'],
                intval($v['bbcoin']),
                $v['res_name'],
                $v['admin_name'],
                $v['add_time'],
                $v['extra'],
                $store_id,
                $store_title,
                $agency_id,
                $agency_realname,
                $order_no,
            );
        }

        array_unshift($export, array(
            '发放总计',
            intval($send),
            '回收总计',
            intval(-1 * $back),
        ), array());

        _widget('tools.excel')->export($file, array(
            array(
                'name' => 'sheet',
                'data' => array(
                    'data' => $export,
                ),
            )
        ));
    }
}

?>