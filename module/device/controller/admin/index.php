<?php

/**
 * alltosun.com 终端设备控制器 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 刘德洪 (Liudh@alltosun.com) $
 * $Date: 20151124 $
 * $Id$
 */
class Action
{
    private $per_page = 100;

    /**
     * 显示列表
     */
    public function index() {

        $page_no = $status = $search_filter = $res_name = $is_excel = null;

        extract(URLTracker::init(array(
            'page_no' => 1,
            'status' => -1,
            'search_filter' => array(),
            'res_name' => 'old_machine',
            'is_excel' => 0,
        )));

        // 拼装搜索条件
        $is_empty = 0;
        $filter = array();

        if (-1 != $status) {
            $filter['status'] = $status;
        } else {
            $filter['status >= '] = '0';
        }

        $device_type_list = device_config::id_index();

        if (isset($search_filter['device_no']) && $search_filter['device_no']) {
            $type = device_helper::get_device_type_by_code($search_filter['device_no']);
            $table = device_config::$TYPES[$type]['table'];
            $field = $table === 'device' ? 'code' : $device_type_list[$res_name]['id'] . '_no';
            if ($type == 'ZX' || $type == 'MX' || $type == 'FX') {
                $field = 'machine_no';
            }
            $filter[$field] = $search_filter['device_no'];
            $res_name = device_config::$TYPES[$type]['id'];
        } else {
            if (!$res_name) {
                return '请选择设备类型';
            } else {
                if (!array_key_exists($res_name, $device_type_list)) {
                    return '设备类型不存在';
                }
            }

            $type = $device_type_list[$res_name]['prefix'];
            $table = $device_type_list[$res_name]['table'];
            $field = $table === 'device' ? 'code' : $device_type_list[$res_name]['id'] . '_no';

            switch ($table) {
                case 'machine':
                    if ($type == 'ZX' || $type == 'MX' || $type == 'FX') {
                        $field = 'machine_no';
                    }
                    $filter["$field LIKE "] = $type . '%';
                    break;
                case 'device':
                    $filter['type'] = $type;
                    break;
            }
        }

        if($is_excel == 1){
            if(isset($search_filter['realname']) && $search_filter['realname']){
                $device_list = get_data_list($table, $filter, 'ORDER BY id DESC', $page_no);
            }else{
                $device_list = get_data_list_all($table, $filter, 'ORDER BY id DESC');
            }
        }else{
            $device_list = get_data_list($table, $filter, 'ORDER BY id DESC', $page_no);
        }

        if ($device_list) {
            foreach ($device_list as $k => $v) {
                $device_list[$k]['device_no'] = $v[$field];
                if ($v['status'] == 2) {
                    $relation = array(
                        'res_id' => $v['id'],
                        'res_name' => $res_name,
                    );
                    if (isset($search_filter['realname']) && $search_filter['realname']) {
                        $user_info = user_helper::get_user_info_by_relname($search_filter['realname']);
                        if ($user_info) {
                            $store_info = store_helper::get_dealers_store_list($user_info['id']);
                            $store_ids = array();
                            foreach($store_info as $k3 => $v3){
                                $store_ids[] = $v3['id'];
                            }
                            $relation['store_id'] = $store_ids;
                            $relation['status'] = '2';
                            unset($relation['res_id']);
                            unset($relation['res_name']);
                        }
                    }

                    if (isset($search_filter['start_date']) && $search_filter['start_date']) {
                        $relation['add_time >='] = $search_filter['start_date'] . ' 00:00:00';
                    }

                    if (isset($search_filter['end_date']) && $search_filter['end_date']) {
                        $relation['add_time <='] = $search_filter['end_date'] . ' 23:59:59';
                    }
                    if($relation['res_name'] == "old_machine"){
                        $relation['res_name'] = array("old_machine", 'machine');
                    }
                    $relation_info = _uri('store_device_relation', $relation);

                    if ($relation_info) {
                        $store_info = store_helper::get_store($relation_info['store_id']);
                        $device_list[$k]['add_time'] = $relation_info['add_time'];
                        $device_list[$k]['agency_id'] = $store_info['agency_id'];
                        $device_list[$k]['realname'] = user_helper::get_realname_by_id($store_info['agency_id']);

                        if ($store_info) {
                            $province_info = area_helper::get_area_info(@$store_info['province_id']);
                            $city_info = area_helper::get_area_info(@$store_info['city_id']);
                            $county_info = area_helper::get_area_info(@$store_info['district_id']);
                            $store_info['province'] = @$province_info['area'];
                            $store_info['city'] = @$city_info['area'];
                            $store_info['county'] = @$county_info['area'];
                        } else {
                            $store_info['province'] = '';
                            $store_info['city'] = '';
                            $store_info['county'] = '';
                        }
                    } else {
                        $store_info = array();
                    }
                    $device_list[$k]['store_info'] = $store_info;
                }
                if(empty($device_list[$k]['store_info']) && $device_list[$k]['status'] == 2){
                    unset($device_list[$k]);
                }
            }
            foreach($device_list as $k => $v){
                if (isset($search_filter['realname']) && $search_filter['realname']) {
                    if(empty($device_list[$k]['realname'])){
                        unset($device_list[$k]);
                    }
                }
            }
            $device_count = count($device_list);
            if ($is_excel == 1) {
                $this->export_excel($device_list);
            }
            Response::assign('count', $device_count);
        }
        Response::assign('device_list', $device_list);
        Response::assign('res_name', $res_name);
        Response::assign('status', $status);
        Response::assign('search_filter', $search_filter);

        Response::display('admin/device_list.html');
    }

    /**
     * 修改状态
     */
    public function change_status() {
        $id = Request::getParam('id', 0);
        $status = Request::getParam('status', -1);
        if (!$id) {
            return '请选择要更改的内容';
        }

        $info = _uri('store_machine', $id);
        if ($status == $info['status']) {
            return '已经执行过此操作，不用重复提交';
        }

        _model('store_machine')->update($id, array('status' => $status));

        return 'ok';
    }


    /**
     * 获取设备号记录列表
     */
    public function get_device_no_record() {
        $id = Request::getParam('id', 0);
        $device_no = Request::getParam('device_no', '');
        $res_name = Request::getParam('res_name', 'machine');
        if (!$id || !$device_no) {
            return array('没有设备id或设备号', 'error', AnUrl('device/admin'));
        }

        $record_list = array();
        $record_list = _widget('store')->get_device_no_record($id, $device_no);
        if ($record_list) {
            foreach ($record_list as $k => $v) {
                $store_info = store_helper::get_store($v['store_id']);
                if ($store_info) {
                    $province_info = area_helper::get_area_info(@$store_info['province_id']);
                    $city_info = area_helper::get_area_info(@$store_info['city_id']);
                    $county_info = area_helper::get_area_info(@$store_info['district_id']);
                    $store_info['province'] = @$province_info['area'];
                    $store_info['city'] = @$city_info['area'];
                    $store_info['county'] = @$county_info['area'];
                } else {
                    $store_info['province'] = '';
                    $store_info['city'] = '';
                    $store_info['county'] = '';
                }

                $record_list[$k]['store_info'] = $store_info;
            }
        }

        Response::assign('res_name', $res_name);
        Response::assign('record_list', $record_list);
        Response::assign('device_no', $device_no);
        Response::display('admin/device_no_record.html');

    }

    /**
     * 设备绑定信息
     */
    public function export_excel($list = array()) {
        $device_list = array();
        foreach($list as $k=>$v){
            if(empty($v['add_time'])){
                $device_list[$k]['add_time'] = "";
            }else{
                $device_list[$k]['add_time']   = substr($v['add_time'], 0, 10);
            }
            if(empty($v['machine_no'])){
                $device_list[$k]['device_no']  = $v['device_no'];
            }else{
                $device_list[$k]['device_no']  = $v['machine_no'];
            }

            if($v['status'] == 0){
                $device_list[$k]['status']     = '未出厂';
            }elseif($v['status'] == 1){
                $device_list[$k]['status']     = '已停用';
            }elseif($v['status'] == 2){
                $device_list[$k]['status']     = '已绑定';
            }elseif($v['status'] == 3){
                $device_list[$k]['status']     = '已损坏';
            }elseif($v['status'] == 6){
                $device_list[$k]['status']     = '已损坏';
            }
            if(empty($v['realname'])){
                $device_list[$k]['realname'] = "";
            }else{
                $device_list[$k]['realname'] = $v['realname'];
            }
            if(empty($v['agency_id'])){
                $device_list[$k]['agency_id'] = "";
            }else{
                $device_list[$k]['agency_id'] = $v['agency_id'];
            }
        }
        $device_lists = array();
        foreach($device_list as $k => $v){
            $device_lists[] = $v;
        }
        $lines = array();
        foreach($device_lists as $k=>$v){
            array_push($lines, array(
                $v['add_time'],
                $v['device_no'],
                $v['status'],
                $v['realname'],
                $v['agency_id'],
            ));
        }
        //初始化excel对象
        $objPHPExcel = new PHPExcel();
        $objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
        //设置当前的sheet索引，用于后续的内容操纵
        $objPHPExcel->setActiveSheetIndex(0);
        $objActSheet = $objPHPExcel->getActiveSheet();
        // 哪几列
        $col_arr = array('A', 'B', 'C', 'D', 'E');
        // 第一排的标题
        $col_title_arr = array('日期','箱体编码（序列号）','状态（已绑定）','合伙人','合伙人ID');

        foreach ($col_arr as $k => $v) {
            //设置单位格内容A1,B1,C1,D1
            $objActSheet->setCellValue($v."1", $col_title_arr[$k]);
        }
        //填充单元格
        $key = 2;
        foreach ($device_lists as $k=>$v) {
            foreach ($col_arr as $k2=>$v2) {
                $place = $v2.$key;
                $objActSheet->setCellValue($place, $lines[$k][$k2]);
            }
            $key++;
        }

        //设置页面类型
        header("Content-Type: application/vnd.ms-excel");
        //用于下载的文件头
        header("Content-Type: application/force-download");
        header("Content-Type: application/download");
        header("Content-Type: application/octet-stream");

        //$title = trim($catebirthday_gift_recordry_name."表").".xls";
        $title = "设备绑定信息.xls";
        // ff正常，ie不正常，下面是从网站找到的解决方案
        if (preg_match('/MSIE/', $_SERVER['HTTP_USER_AGENT'])) {
            $title = rawurlencode($title);
        }
        header("Content-Disposition: attachment; filename=" . $title);
        header("Content-Transfer-Encoding: binary");
        //最后修改时间
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        //不使用缓存
        header('Cache-Control: ust-revalidate, post-check=0, pre-check=0');
        header('Cache-Control: public');
        header("Expires: 0");
        header("Pragma: public");
        $objWriter->save('php://output');
        exit;
    }

    public function save_dealer_store_data(){
        _widget('admin_data.data')->save_dealer_store_data();
    }
}
