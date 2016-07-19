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
        $page = Request::Get('page_no', 1);
        $status = Request::getParam('status', -1);
        $search_filter = Request::getParam('search_filter', array());
        $res_name = Request::getParam('res_name', 'machine');

        // 拼装搜索条件
        $is_empty = 0;
        $filter = array();

        if (isset($search_filter['id']) && $search_filter['id']) {
            $filter['id'] = $search_filter['id'];
        }

        if (isset($search_filter['device_no']) && $search_filter['device_no']) {
            $res_name = machine_helper::get_device_type($search_filter['device_no']);
            $filter[$res_name . '_no'] = $search_filter['device_no'];
        }

        if (-1 != $status) {
            $filter['status'] = $status;
        } else {
            $filter['status'] = '>= 0';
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
                $device_list[$k]['device_no'] = $v[$res_name . '_no'];
                if ($v['status'] == 2) {
                    $relation = array(
                        'res_id' => $v['id'],
                        'res_name' => $res_name,
                    );
                    $relation_info = _uri('store_device_relation', $relation);
                    if ($relation_info) {
                        $store_info = store_helper::get_store($relation_info['store_id']);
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
     * 获取设备好记录列表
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

    public function create() {

        $is_last = Request::Get('last', 0);
        $is_create = Request::Get('create', 0);
        $is_excel = Request::Get('excel', 0);

        $TYPES = device_config::$TYPES;
        $RULES = device_config::$RULES;

        // 返回的数据
        $data = array();
        $last_file = '';

        if ($is_create) {

            $TYPE = Request::getParam('TYPE');
            $CLASS = Request::getParam('CLASS');
            $NUM = Request::getParam('num', 0);
            $SB_ID = Request::getParam('SB_ID', -1);

            if ($TYPE && $NUM > 0 && $_SESSION['SB_ID'] == $SB_ID) {
                // 生成
                $_type = $TYPES[$TYPE];
                $table = !empty($_type['table']) ? $_type['table'] : 'device';
                $field = $_type['table'] !== 'device' ? $table . '_no' : 'code';
                $FINDER = $_type['prefix'];

                $VALUES = array();
                foreach ($RULES[$CLASS] as $rule_id => $rule) {
                    if (is_array($rule)) {
                        $_v = Request::getParam($CLASS . '_' . $rule_id);
                        $FINDER .= $_v;
                        $VALUES[] = $_v . '|' . $rule[1];
                    } else {
                        $VALUES[] = '::' . $rule_id . '|' . $rule;
                    }
                }

                $existList = _model($table)->getFields($field, array(
                    "$field LIKE " => $FINDER . '%'
                ));

                $newList = array();

                while (count($newList) < $NUM) {
                    $_tmp = $_type['prefix'] . call_user_func_array(array('device_helper', 'code_generate'), $VALUES);
                    if (in_array($_tmp, $existList)) {
                        continue;
                    }
                    $newList[] = $_tmp;
                }

                // 写文件
                $file_path = ROOT_PATH . '/export';
                $last_file = $file_path . '/device_last.csv';
                $unquire_file = $file_path . '/device_' . $_type['prefix'] . '_' . $NUM . '_' . date('YmdHis') . '.csv';
                if (!is_dir($file_path)) {
                    mkdir($file_path, 0777);
                }
                file_put_contents($last_file, join("\n", $newList));
                file_put_contents($unquire_file, join("\n", $newList));

                // TODO 写入数据库
                if ($_type['table'] !== 'device') {
                    foreach ($newList as $code) {
                        _model($table)->create(array("$field" => $code));
                    }
                } else {
                    $dt = datetime();
                    foreach ($newList as $code) {
                        _model($table)->create(array("type" => $_type['prefix'], 'code' => $code, 'add_time' => $dt));
                    }
                }

                $data = $newList;

                unset($_SESSION['SB_ID']);

            } else {
                Response::redirect('device/admin/create');
            }
        } elseif ($is_last) {
            $file_path = ROOT_PATH . '/export';
            $last_file = $file_path . '/device_last.csv';
            if (is_readable($last_file)) {
                $data = file($last_file);
            }
        } elseif ($is_excel) {
            $file_path = ROOT_PATH . '/export';
            $last_file = $file_path . '/device_last.csv';
            if (is_readable($last_file)) {
                $data = file_get_contents($last_file);
            }
            header("Content-Type: application/force-download");
            header("Content-Type: application/download");
            header("Content-Type: application/octet-stream");

            $title = '自动生成设备导出' . datetime() . ".csv";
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
            exit($data);
        }

        if (!$is_create) {
            $_SESSION['SB_ID'] = $SB_ID = mt_rand(1000, 9999);
        }

        Response::assign('TYPES', $TYPES);
        Response::assign('RULES', $RULES);
        Response::assign('TYPES_CONFIG', json_encode($TYPES));
        Response::assign('RULES_CONFIG', json_encode($RULES));
        Response::assign('SB_ID', $SB_ID);
        Response::assign('data', $data);
        Response::display('admin/create.html');
    }
}
