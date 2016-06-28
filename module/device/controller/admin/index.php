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
    private $per_page = 20;

    /**
     * 显示列表
     */
    public function index()
    {
        $page          = Request::Get('page_no', 1);
        $status        = Request::getParam('status', -1);
        $search_filter = Request::getParam('search_filter', array());
        $res_name      = Request::getParam('res_name', 'machine');

        // 拼装搜索条件
        $is_empty = 0;
        $filter = array();

        if (isset($search_filter['id']) && $search_filter['id']) {
            $filter['id'] = $search_filter['id'];
        }

        if (isset($search_filter['device_no']) && $search_filter['device_no']) {
            $res_name = machine_helper::get_device_type($search_filter['device_no']);
            $filter[$res_name.'_no'] = $search_filter['device_no'];
        }
        
        if (-1 != $status) {
            $filter['status'] = $status;
        } else {
            $filter['status'] = array(0, 1, 2, 3);
        }
        
        if (!$res_name) {
            return '请选择设备类型';
        } else {
            if (!in_array($res_name, machine_config::$type_list)) {
                return '设备类型不存在';
            }
        }

        $device_list = array();
        $device_list = get_data_list($res_name, $filter, 'ORDER BY id DESC', $page);
        if ($device_list) {
            foreach ($device_list as $k => $v) {
                $device_list[$k]['device_no'] = $v[$res_name.'_no'];
                if ($v['status'] == 2) {
                    $relation = array(
                        'res_id'   => $v['id'],
                        'res_name' => $res_name,
                        );
                    $relation_info = _uri('store_device_relation', $relation);
                    if ($relation_info) {
                        $store_info = store_helper::get_store($relation_info['store_id']);
                        if ($store_info) {
                            $province_info = area_helper::get_area_info(@$store_info['province_id']);
                            $city_info     = area_helper::get_area_info(@$store_info['city_id']);
                            $county_info   = area_helper::get_area_info(@$store_info['district_id']);
                            $store_info['province'] = @$province_info['area'];                            $store_info['city']     = @$city_info['area'];                            $store_info['county']   = @$county_info['area'];                        } else {
                            $store_info['province'] = '';
                            $store_info['city']     = '';
                            $store_info['county']   = '';
                        }
                    } else {
                        $store_info = array();
                    }
                    $device_list[$k]['store_info'] = $store_info;
                }
            }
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
    public function change_status()
    {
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
     * 获取设备好记录列表
     */
    public function get_device_no_record()
    {
        $id = Request::getParam('id', 0);
        $device_no = Request::getParam('device_no', '');
        $res_name  = Request::getParam('res_name', 'machine');
        if (!$id || !$device_no) {
            return array('没有设备id或设备号','error', AnUrl('device/admin'));
        }
        
        $record_list = array();
        $record_list = _widget('store')->get_device_no_record($id, $device_no);
        if ($record_list) {
            foreach ($record_list as $k => $v) {
                $store_info = store_helper::get_store($v['store_id']);
                if ($store_info) {                    $province_info = area_helper::get_area_info(@$store_info['province_id']);                    $city_info     = area_helper::get_area_info(@$store_info['city_id']);                    $county_info   = area_helper::get_area_info(@$store_info['district_id']);                    $store_info['province'] = @$province_info['area'];                    $store_info['city']     = @$city_info['area'];                    $store_info['county']   = @$county_info['area'];                } else {                    $store_info['province'] = '';                    $store_info['city']     = '';                    $store_info['county']   = '';                }
                
                $record_list[$k]['store_info'] = $store_info;
            }
        }
        
        Response::assign('res_name', $res_name);
        Response::assign('record_list', $record_list);
        Response::assign('device_no', $device_no);
        Response::display('admin/device_no_record.html');
    
    }
    
   
    
}
