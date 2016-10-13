<?php

/**
 * alltosun.com device_widget.php
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-1-16 上午11:46:44 $
 * $Id: $
 */
class machine_widget
{
    /**
     * TODO device 废弃, 嫁接到 device_helper::get_device_list_by_store_id
     * 获取设备绑定信息概览
     */
    public function get_store_device_info_list($store_id, $filter = array()) {
        if (!$store_id) {
            return array();
        }

        $filter['store_id'] = $store_id;
        $filter['status'] = 2;

        $list = array();
        foreach (machine_config::$type_list as $k => $v) {
            if (!in_array($v, machine_config::$allow_type_list)) {
                continue;
            }
            $filter['res_name'] = $v;
            // 统计每种类型的设备数量
            if ('machine' != $v) {
                $device_num = _model('store_device_relation')->getTotal($filter);
                $list_arr = array(
                    'res_name' => $v,
                    'device_num' => $device_num,
                    'device_num_str' => '已绑定设备：' . $device_num . '台',
                    'allow_bind' => machine_config::$allow_bind_list[$v]
                );
                array_push($list, $list_arr);
            } else {
                /**
                 * TODO device 我就日你大爷了! 能区分类型的还他妈用一样的!
                 */
                $machine_list = _model('store_device_relation')->getList($filter);
                if ($machine_list) {
                    $old_num = 0;
                    $new_num = 0;
                    foreach ($machine_list as $key => $val) {
                        $machine_info = _uri($v, $val['res_id']);
                        $is_old = machine_helper::is_old_machine($machine_info[$v . '_no']);
                        if ($is_old) {
                            $old_num++;
                        } else {
                            $new_num++;
                        }
                    }
                    $list_arr = array(
                        'res_name' => 'old_' . $v,
                        'device_num' => $old_num,
                        'device_num_str' => '已绑定设备：' . $old_num . '台',
                        'allow_bind' => machine_config::$allow_bind_list['old_' . $v]
                    );
                    array_push($list, $list_arr);
                    $list_arr = array(
                        'res_name' => $v,
                        'device_num' => $new_num,
                        'device_num_str' => '已绑定设备：' . $new_num . '台',
                        'allow_bind' => machine_config::$allow_bind_list[$v]
                    );
                    array_push($list, $list_arr);
                } else {
                    $list_arr = array(
                        'res_name' => 'old_' . $v,
                        'device_num' => 0,
                        'device_num_str' => '已绑定设备：0台',
                        'allow_bind' => machine_config::$allow_bind_list['old_' . $v]
                    );
                    array_push($list, $list_arr);
                    $list_arr = array(
                        'res_name' => $v,
                        'device_num' => 0,
                        'device_num_str' => '已绑定设备：0台',
                        'allow_bind' => machine_config::$allow_bind_list[$v]
                    );
                    array_push($list, $list_arr);
                }
            }
        }

        return $list;


    }

    /**
     * 获取门店所有类型的设备绑定的列表
     */
    public function get_store_all_device_list($store_id) {
        if (!$store_id) {
            return array();
        }

        $all_device_list = array();
        foreach (machine_config::$res_name_str_list as $res_name => $res_name_str) {
            if ('old_machine' == $res_name) {
                $real_res_name = 'machine';
            } else {
                $real_res_name = $res_name;
            }

            $filter['res_name'] = $real_res_name;
            $filter['store_id'] = $store_id;
            $filter['status'] = 2;
            $device_relation_list = _model('store_device_relation')->getList($filter);
            if (!$device_relation_list) {
                continue;
            }

            $device_list = array();
            foreach ($device_relation_list as $k => $v) {
                $device_info = _uri($real_res_name, $v['res_id']);
                if (!$device_info) {
                    continue;
                }
                $info['id'] = $device_info['id'];
                $info['device_no'] = $device_info[$real_res_name . '_no'];
                if ('machine' == $real_res_name) {
                    $is_old = machine_helper::is_old_machine($device_info[$real_res_name . '_no']);
                    if ($is_old && 'old_machine' == $res_name) {
                        $info['res_name'] = 'old_machine';
                        $info['res_name_str'] = machine_config::$res_name_str_list['old_machine'];
                        array_push($device_list, $info);
                    } elseif (!$is_old && 'machine' == $res_name) {
                        $info['res_name'] = $res_name;
                        $info['res_name_str'] = machine_config::$res_name_str_list[$res_name];
                        array_push($device_list, $info);
                    }
                } else {
                    $info['res_name'] = $res_name;
                    $info['res_name_str'] = machine_config::$res_name_str_list[$res_name];
                    array_push($device_list, $info);
                }
            }

            if ($device_list) {
                array_push($all_device_list, $device_list);
            }
        }

        return $all_device_list;
    }

    /**
     * @TODO device 废弃, 嫁接到 device_helper::get_device_by_store_id
     *
     * 获取门店具体某一类型的绑定设备列表
     */
    public function get_store_device_list($store_id, $res_name) {
        if (!$store_id) {
            return array();
        }

        if (!in_array($res_name, machine_config::$res_name_list)) {
            return array();
        }
        if ('old_machine' == $res_name) {
            $real_res_name = 'machine';
        } else {
            $real_res_name = $res_name;
        }

        $filter['res_name'] = $real_res_name;
        $filter['store_id'] = $store_id;
        $filter['status'] = 2;
        $device_relation_list = _model('store_device_relation')->getList($filter);
        if (!$device_relation_list) {
            return array();
        }

        $device_list = array();
        foreach ($device_relation_list as $k => $v) {
            $device_info = _uri($real_res_name, $v['res_id']);
            $info['id'] = $device_info['id'];
            $info['device_no'] = $device_info[$real_res_name . '_no'];
            if ('machine' == $real_res_name) {
                $is_old = machine_helper::is_old_machine($device_info[$real_res_name . '_no']);
                if ($is_old && 'old_machine' == $res_name) {
                    array_push($device_list, $info);
                } elseif (!$is_old && 'machine' == $res_name) {
                    array_push($device_list, $info);
                }
            } else {
                array_push($device_list, $info);
            }

        }

        return $device_list;
    }


    /**
     * @TODO device 废弃, 嫁接到 device_helper::bind_store_device
     *
     * 绑定店铺和设备
     * @param $store_id 店铺id
     * @param $device_no 设备号
     * @param $status 绑定状态  0 =>出厂，1=>停用，2=>绑定， 3=>损坏
     */
    public function bind_store_device($store_id, $device_no, $status, $unbind_reason = '', $extra = '') {
        if (!$store_id || !$device_no) {
            return array('flag' => 'error', 'info' => '没有店铺id或设备号');
        }

        $store_info = store_helper::get_store_info($store_id);
        $res_name = machine_helper::get_device_resname($device_no);
        $type = machine_helper::get_device_type($device_no);

        $device_id = machine_helper::get_device_id($device_no,'device');

        if (!$device_id) {
            $device_id = _model('device')->create(array('code' => $device_no, 'status' => $status));
        } elseif (!$device_id) {
            return array('flag' => 'error', 'info' => '设备序列号不存在');
        }

        $device_relation_info = _uri('store_device_relation', array('dev_id' => $device_id, 'type' => $type));
        $store_device_info = _uri('store_device_relation', array('store_id' => $store_id, 'type' => $type));

        // 防止多设备绑定
        //         if ($store_device_info) {
        //             if (2 == $store_device_info['status'] && $store_device_info['res_id'] != $device_id) {
        //                 // 如果已经有绑定信息判断是否是保温箱,需要进一步判断新老是否相同
        //                 if ($res_name == 'machine') {
        //                     $machine_no = machine_helper::get_device_no($device_id, $res_name);
        //                     $is_old = machine_helper::is_old_machine($machine_no);
        //                     if ($is_old == $is_old_machine) {
        //                         return array('flag'=>'error', 'info'=>'此店铺已绑定过此类型设备');
        //                     }
        //                 } else {
        //                     return array('flag'=>'error', 'info'=>'此店铺已绑定过此类型设备');
        //                 }

        //             }
        //         }

        // 增加或更新绑定关系
        if ($device_relation_info) {
            if (isset($device_relation_info['status']) && 2 == $device_relation_info['status'] && 2 == $status) {
                return array('flag' => 'error', 'info' => '此设备已绑定');
            } elseif (1 == $device_relation_info['status'] && 1 == $status) {
                return array('flag' => 'error', 'info' => '此设备已解除绑定');
            }
            _model('store_device_relation')->update($device_relation_info['id'], array(
                'status' => $status,
                'store_id' => $store_id
            ));
        } else {
            adbox_helper::save_store_device_relation($store_id,$device_id,$type, $res_name, $device_id, $status);
        }

        // 增加设备绑定记录
        // 停用,解除绑定
        if (1 == $status) {
            adbox_helper::save_user_device_record($store_id,$device_id,$type, $res_name, $device_id, $status, $unbind_reason, $extra);
        } else {
            adbox_helper::save_user_device_record($store_id,$device_id,$type, $res_name, $device_id, $status);
        }

        // 修改设备码状态
        machine_helper::update_device_status($device_no, 'device', $status);

        return array('flag' => 'success', 'info' => 'success');

    }

}


?>