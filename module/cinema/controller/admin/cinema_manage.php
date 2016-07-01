<?php
/**
 * 影院管理 -> 影院列表
 */
class Action
{
    private $per_page = 50;

    public function __construct()
    {

    }

    /**
     * 显示列表
     */
    public function index()
    {
        $page            = Request::getParam('page_no', 1);
        $status          = Request::getParam('status', -1);
        $progress        = Request::getParam('progress', '-1');
        $search_filter   = Request::getParam('search_filter', array());
        $is_delete       = Request::getParam('is_delete', 1);
        $test            = Request::getParam('test', 0);
        $type            = Request::getParam('type', -1);
        $movie_type      = Request::getParam('movie_type', -1);
        $cinema_type      = Request::getParam('cinema_type', -1);
        $no_long_lati    = Request::getParam('no_long_lati', 0);
        $no_cert_company = Request::getParam('no_cert_company', 0);
        $no_id_card      = Request::getParam('no_id_card', 0);
        $is_multiple     = Request::getParam('is_multiple', 0);// 是否要查看综合事业部旗下的门店
        $multiple_id     = Request::getParam('multiple_id', 0);// 综合事业部用户ID

        // 拼装搜索条件
        $is_empty = 0;
        $filter = array();
        if (isset($search_filter['id']) && $search_filter['id']) {
            $filter['id'] = $search_filter['id'];
        }


        $cinema_type_list = [100, 105]; //'100' => '电影院', '105' => '私人影吧',

        if ($type != -1) {
            $filter['type'] = [$type];
        } else {
            $filter['type'] = $cinema_type_list;
        }

        if ($cinema_type > 0) {
            $filter['cinema_type'] = $cinema_type;
        }

        if (isset($search_filter['title']) && $search_filter['title']) {
            $filter['`title` LIKE '] = '%'.$search_filter['title'].'%';
        }

        if (isset($search_filter['title_branch']) && $search_filter['title_branch']) {
            $filter['`title_branch` LIKE '] = '%'.$search_filter['title_branch'].'%';
        }

        if (isset($search_filter['dealer_name']) && $search_filter['dealer_name']) {
            $dealer_ids = user_helper::get_user_ids_by_realname($search_filter['dealer_name']);
            if (!$dealer_ids) {
                $dealer_ids = user_helper::get_user_ids_by_nickname($search_filter['dealer_name']);
            }
            if ($dealer_ids) {
                $filter['agency_id'] = $dealer_ids;
            }
        }

        if (isset($search_filter['realname']) && $search_filter['realname']) {
            $store_user_ids = user_helper::get_user_ids_by_realname($search_filter['realname']);
            if (!$store_user_ids) {
                $store_user_ids = user_helper::get_user_ids_by_nickname($search_filter['realname']);
            }
            if ($store_user_ids) {
                $filter['user_id'] = $store_user_ids;
            }
        }

        if (isset($search_filter['mobile']) && $search_filter['mobile']) {
            $store_user_id_list = user_helper::get_user_ids_by_mobile($search_filter['mobile']);
            if ($store_user_id_list) {
                if (isset($filter['user_id'])) {
                    $filter['user_id'] = array_intersect($filter['user_id'], $store_user_id_list);
                } else {
                    $filter['user_id'] = $store_user_id_list;
                }
            }
        }

        if (isset($search_filter['district_id']) && $search_filter['district_id']) {
            $filter['district_id'] = $search_filter['district_id'];
            $area = _widget('area')->get_area_info_by_area_code($search_filter['district_id']);
            Response::assign('area', $area);
        } elseif (isset($search_filter['city_id']) && $search_filter['city_id']) {
            $filter['city_id'] = $search_filter['city_id'];
            $area = _widget('area')->get_area_info_by_area_code($search_filter['city_id']);
            Response::assign('area', $area);
        } elseif (isset($search_filter['province_id']) && $search_filter['province_id']) {
            $filter['province_id'] = $search_filter['province_id'];
            $area = _widget('area')->get_area_info_by_area_code($search_filter['province_id']);
            Response::assign('area', $area);
        }

        // 查看综合事业部旗下的门店
        if ($is_multiple) {
            $multiple_user_info = user_helper::get_user_info($multiple_id);

            $multiple_province_codes = _model('multiple_area')->getFields('province_code', array('user_id'=>$multiple_id, 'status' => 1));
            if (!isset($filter['province_id'])) {
                if ($multiple_province_codes) {
                    $filter['province_id'] = $multiple_province_codes;
                } else {
                    $filter['province_id'] = 0;
                }
            } else {
                if (!in_array($filter['province_id'], $multiple_province_codes)) {
                    $filter['province_id'] = 0;
                }
            }
            Response::assign('is_multiple', $is_multiple);
            Response::assign('multiple_user_info', $multiple_user_info);
        }

        if (isset($search_filter['start_date']) && $search_filter['start_date']) {
            $filter['add_time >='] = $search_filter['start_date'] . ' 00:00:00';
        }
        if (isset($search_filter['end_date']) && $search_filter['end_date']) {
            $filter['add_time <='] = $search_filter['end_date'] . ' 23:59:59';
        }

        if ($progress != '-1' || $status == 0) {
            $filter['status'] = $status;
        } else {
            $filter['1'] = 1;
        }

        if ('-1' != $status) {
            $filter['status'] = $status;
        } else {
            $filter['status >= '] = 0;
        }

        // 没有经纬度
        if ($no_long_lati) {
            $filter['(`longitude`'] = 0;
            $filter['OR `latitude`'] = 0;
            $filter[') and `id` > '] = 0;
        }

        $agency_id_filter = array(0);
        /**
         * 过滤掉指定的经销商对应的门店
         */
//         $test_dealer_ids = user_helper::get_user_list_by_mobile(user_config::$test_user_mobile);
//         if ($test_dealer_ids) {
//             foreach ($test_dealer_ids as $k => $v) {
//                 array_push($agency_id_filter, $v['id']);
//             }
//             $filter['`agency_id` NOT '] = $agency_id_filter;
//         }
        // 传-1的时候查看所有的信息
        if ($is_delete != -1) {
            $filter['is_delete'] = $is_delete;
        }

        if ($test != 1) {
            $filter['is_enable'] = 1;
        }

        $filter['`agency_id` !='] = 0;

        $store_list = array();
        $store_list = get_data_list('store', $filter, ' order BY `id` DESC ', $page, $this->per_page);
        if ($store_list) {
            $type_arr = store_config::$type_arr;

            foreach ($store_list as $k => $v) {
                $user_info = _uri('user', @$v['owner_id']);
                if ($user_info) {
                    $store_list[$k]['user_name'] = $user_info['user_name'];
                    $store_list[$k]['mobile']    = $user_info['mobile'];
                }
                if (isset($type_arr[$v['type']])) {
                    $store_list[$k]['type_name']  = $type_arr[$v['type']];
                }
                if ($v['agency_id']) {
                    $dealer_info = _uri('user', $v['agency_id']);
                    if ($dealer_info) {
                        $store_list[$k]['dealer_name'] = $dealer_info['realname'];
                        $store_list[$k]['dealer_mobile'] = $dealer_info['mobile'];
                    }
                }
            }
        }

        Response::assign('store_list', $store_list);
        Response::assign('status', $status);
        Response::assign('movie_type', $movie_type);
        Response::assign('is_delete', $is_delete);
        Response::assign('type', $type);
        Response::assign('cinema_type', $cinema_type);
        Response::assign('type_list', $cinema_type_list);
        Response::assign('progress', $progress);
        Response::assign('search_filter', $search_filter);
        Response::display('admin/cinema_list.html');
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

        $info = _uri('store', $id);
        if ($status == $info['status']) {
            return '已经执行过此操作，不用重复提交';
        }

        _model('store')->update($id, array('status' => $status));

        return 'ok';
    }

    /**
     * 恢复运营
     */
    public function recover_store()
    {
        $id = Request::getParam('id', '0');
        $extra = Request::getParam('extra', '');
        $store_type = Request::getParam('store_type', -1);

        $extra = substr($extra, 0, 100);

        if (!$id) {
            return '请选择要更改的内容';
        }

        $info = _uri('store', $id);
//         if (store_config::STATUS_NORMAL == $info['status']) {
//             return '已经执行过此操作，不用重复提交';
//         }

        _model('store')->update($id, array('status' => store_config::STATUS_NORMAL, 'extra'=>$extra));

        if ($store_type == -1) {
            Response::redirect(AnUrl('store/admin'));
        } else {
            Response::redirect(AnUrl('store/admin/movie_store'));
        }

    }

    /**
     * 审核门店,显示门店信息
     */
    public function verify_store()
    {
        $id = Request::getParam('id', 0);
        $is_delete = Request::getParam('is_delete', 1);
        $store_type = Request::getParam('store_type', -1);

        if (!$id) {
            return '请选择门店!';
        }

        $info = _uri('store', $id);


        if ($info) {

            // 获取分店店长,总店店长和签约人员姓名
            $user_info = user_helper::get_user_info($info['user_id']);
            $owner_info = user_helper::get_user_info($info['owner_id']);
            $sign_user_info = user_helper::get_user_info($info['sign_user_id']);

            // 获取主店信息
            $user_store_info = store_helper::get_user_store($info['owner_id']);
            if ($user_store_info) {
//                 if ($user_store_info['cert_company']) {
//                     $user_store_info['cert_company'] = _image($user_store_info['cert_company'], 'store-small');
//                 }
//                 if ($user_store_info['cert_idcard_front']) {
//                     $user_store_info['cert_idcard_front'] = _image($user_store_info['cert_idcard_front'], 'store-small');
//                 }
//                 if ($user_store_info['cert_idcard_back']) {
//                     $user_store_info['cert_idcard_back'] = _image($user_store_info['cert_idcard_back'], 'store-small');
//                 }
                // 处理主店信息
                Response::assign('user_store_info', $user_store_info);
            }

            //  处理门店信息
            $store_info = array(
                'id'               => $info['id'],
                'user_name'        => $user_info['realname'], //分店店长
                'owner_name'       => @$owner_info['realname'], // 总店店长
                'sign_user_name'   => $sign_user_info['realname'], // 签约人员
                'sign_user_mobile' => $sign_user_info['mobile'], // 签约人员的手机号
                'sign_time'        => $info['sign_time'], // 签约时间
                'type'             => store_config::$type_arr[$info['type']], // 门店类型
                'score'            => $user_info['score'], //积分
                'level'            => score_record_helper::get_user_score_level($user_info['score']).'级', // 门店等级
                'address'          => $info['address'], // 门店地址
                'longitude'        => $info['longitude'], // 经度
                'latitude'         => $info['latitude'], // 纬度
                'store_title'      => $info['title'].'-'.$info['title_branch'], // 门店名称
//                 'cover'            => _image($info['cover'], 'store-small'), // 门头图
                'cover'            => $info['cover'], // 门头图
                'status'           => $info['status'], // 门店状态  1=>试运营 2=>正常 3=>撤店
                'is_delete'        => $info['is_delete']
            );

            $store_device_list = array();
            foreach (machine_config::$res_name_list as $k=>$v) {
                $list = _widget('machine')->get_store_device_list($id, $v);
                if ($list) {
                    $store_device_list[$k]['res_name'] = $v;
                    $store_device_list[$k]['res_name_str'] = machine_config::$res_name_str_list[$v];
                    $store_device_list[$k]['device_list'] = $list;
                }
            }
            $store_info['store_device_list'] = $store_device_list;
        }

        Response::assign('store_type', $store_type);
        Response::assign('is_delete', $is_delete);
        Response::assign('store_info', $store_info);
        Response::display('admin/verify_store.html');
    }


    /**
     * 编辑影院信息
     */
    public function edit()
    {
        $id = Request::getParam('id', 0);
        $store_type = Request::getParam('store_type', -1);

        if (!$id) {
            return '请选择门店';
        }

        $store_info = store_helper::get_store($id);
        if (!$store_info) {
            return '此门店不存在';
        }

        $user_info = user_helper::get_user_info($store_info['user_id']);
        if (!$user_info) {
            return '掌柜不存在';
        }

        $store_info['user_name'] = $user_info['realname'] ? $user_info['realname'] : $user_info['nickname'];
        $store_info['mobile'] = $user_info['mobile'];


//        获取合伙人列表
        $agency_list = user_helper::get_role_user_ids(5);
        $agency_info = _model('user')->getList(array('id' => $agency_list));;

//        $agency_info = user_helper::get_user_info($store_info['agency_id']);
//        $store_info['dealer_name'] = @$agency_info['realname'] ? $agency_info['realname'] : $agency_info['nickname'];

//        if ($store_info['agency_id'] == $store_info['marketing_id']) {
//            $store_info['marketing_name'] = '';
//        } else {

//        获取影院专员列表
        $marketing_list =  user_helper::get_role_user_ids(34);
        $marketing_info = _model('user')->getList(array('id' => $marketing_list));

//            $store_info['marketing_name'] = @$marketing_info['realname'] ? $marketing_info['realname'] : $marketing_info['nickname'];
//        }



        if ($store_info['district_id']) {
            $area = _widget('area')->get_area_info_by_area_code($store_info['district_id']);
        } elseif ($store_info['city_id']) {
            $area = _widget('area')->get_area_info_by_area_code($store_info['city_id']);
        } elseif ($store_info['province_id']) {
            $area = _widget('area')->get_area_info_by_area_code($store_info['province_id']);
        } else {
            $area = array();
        }

        // 门店图片
        if (ONDEV) {
            $store_info['cover'] = ltrim($store_info['cover'], '/');
        }

        Response::assign('id', $id);
        Response::assign('area', $area);
        Response::assign('store_type', $store_type);
        Response::assign('store_info', $store_info);
        Response::assign('agency_info', $agency_info);
        Response::assign('marketing_info', $marketing_info);
        Response::display('admin/edit.html');
    }

    /**
     * 更新门店信息
     */
    public function update()
    {
        $info        = Request::getParam('info', array());
        $store_id    = $info['id'];

        $k = 'cover';
        if (isset($_FILES[$k]) && $_FILES[$k]['tmp_name']) {
            $image_info = upload_file($_FILES[$k], false);
            if ($image_info) {
                $info[$k] = isset($image_info['file_path']) ? $image_info['file_path'] : $image_info;
            }
        }

        $affected = _model('store')->update($store_id, $info);
        if ($affected) {
            Response::redirect(AnUrl('cinema/admin/cinema_manage/show?id='.$store_id));
        } else {
            Response::redirect(AnUrl('cinema/admin/cinema_manage/show?id='.$store_id));
        }

    }

    /**
     *
     * 影院详情页
     */
    public function show(){
        $id = Request::getParam('id', 0);
        $is_delete = Request::getParam('is_delete', 1);
        $store_type = Request::getParam('store_type', -1);

        if (!$id) {
            return '请选择门店!';
        }

        $info = _uri('store', $id);


        if ($info) {

            // 获取分店店长,总店店长和签约人员姓名
            $user_info = user_helper::get_user_info($info['user_id']);
            $owner_info = user_helper::get_user_info($info['owner_id']);
            $sign_user_info = user_helper::get_user_info($info['sign_user_id']);

            // 获取主店信息
            $user_store_info = store_helper::get_user_store($info['owner_id']);
            if ($user_store_info) {
//                 if ($user_store_info['cert_company']) {
//                     $user_store_info['cert_company'] = _image($user_store_info['cert_company'], 'store-small');
//                 }
//                 if ($user_store_info['cert_idcard_front']) {
//                     $user_store_info['cert_idcard_front'] = _image($user_store_info['cert_idcard_front'], 'store-small');
//                 }
//                 if ($user_store_info['cert_idcard_back']) {
//                     $user_store_info['cert_idcard_back'] = _image($user_store_info['cert_idcard_back'], 'store-small');
//                 }
                // 处理主店信息
                Response::assign('user_store_info', $user_store_info);
            }

            //  处理门店信息
            $store_info = array(
                'id'               => $info['id'],
                'user_name'        => $user_info['realname'], //分店店长
                'owner_name'       => @$owner_info['realname'], // 总店店长
                'sign_user_name'   => $sign_user_info['realname'], // 签约人员
                'sign_user_mobile' => $sign_user_info['mobile'], // 签约人员的手机号
                'sign_time'        => $info['sign_time'], // 签约时间
                'type'             => store_config::$type_arr[$info['type']], // 门店类型
                'score'            => $user_info['score'], //积分
                'level'            => score_record_helper::get_user_score_level($user_info['score']).'级', // 门店等级
                'address'          => $info['address'], // 门店地址
                'longitude'        => $info['longitude'], // 经度
                'latitude'         => $info['latitude'], // 纬度
                'store_title'      => $info['title'].'-'.$info['title_branch'], // 门店名称
//                 'cover'            => _image($info['cover'], 'store-small'), // 门头图
                'cover'            => $info['cover'], // 门头图
                'status'           => $info['status'], // 门店状态  1=>试运营 2=>正常 3=>撤店
                'is_delete'        => $info['is_delete']
            );

            $store_device_list = array();
            foreach (machine_config::$res_name_list as $k=>$v) {
                $list = _widget('machine')->get_store_device_list($id, $v);
                if ($list) {
                    $store_device_list[$k]['res_name'] = $v;
                    $store_device_list[$k]['res_name_str'] = machine_config::$res_name_str_list[$v];
                    $store_device_list[$k]['device_list'] = $list;
                }
            }
            $store_info['store_device_list'] = $store_device_list;
        }

        Response::assign('store_type', $store_type);
        Response::assign('is_delete', $is_delete);
        Response::assign('store_info', $store_info);
        Response::display('admin/cinema_details.html');
    }


    /**
     *
     * 获取门店设备绑定记录
     */
    public function get_store_device_record()
    {
        $id = Request::getParam('id', 0);
        $is_delete = Request::getParam('is_delete', 1);
        $store_type = Request::getParam('store_type', -1);

        if (!$id) {
            return false;
        }

        $store_info = _uri('store', $id);

        $record_list = array();
        $record_list = store_helper::get_store_device_record($id);

        Response::assign('store_type', $store_type);
        Response::assign('is_delete', $is_delete);
        Response::assign('store_info', $store_info);
        Response::assign('record_list', $record_list);
        Response::display('admin/store_device_record.html');

    }

    /**
     * 获取门店设备信息
     */
    public function get_store_device_list()
    {
        $id = Request::getParam('id', 0);
        $is_delete = Request::getParam('is_delete', 1);
        $store_type = Request::getParam('store_type', -1);

        if (!$id) {
            return false;
        }

        $store_info = _uri('store', $id);

//         $record_list = store_helper::get_store_device_list($id);

        $record_list = array();
        foreach (machine_config::$res_name_list as $k=>$v) {
            $list = _widget('machine')->get_store_device_list($id, $v);
            if ($list) {
                $record_list[$k]['res_name'] = $v;
                $record_list[$k]['res_name_str'] = machine_config::$res_name_str_list[$v];
                $record_list[$k]['device_list'] = $list;
            }
        }

        Response::assign('store_type', $store_type);
        Response::assign('is_delete', $is_delete);
        Response::assign('store_info', $store_info);
        Response::assign('record_list', $record_list);
        Response::display('admin/store_device_list.html');

    }

    /**
     * 删除门店
     */
    public function delete_store()
    {
        $id = Request::getParam('id');
        if (!$id) {
            return '请选择要删除的内容';
        }
        $ids = explode(',', trim($id, ','));
        foreach ($ids as $k=>$v) {
            if (!$v) {
                continue;
            }

            $store_info = _uri('store', (int)$v);
            if (!$store_info) {
                continue;
            }

            if (1 == $store_info['is_delete']) {
                _model('store')->update($v, array('is_delete'=>0));
            }
        }

        return 'ok';

    }

    /**
     * 取消删除
     */
    public function undelete_store()
    {
        $id = Request::getParam('id');
        if (!$id) {
            return '请选择要删除的内容';
        }
        $ids = explode(',', trim($id, ','));
        foreach ($ids as $k=>$v) {
            if (!$v) {
                continue;
            }

            $store_info = _uri('store', (int)$v);
            if (!$store_info) {
                continue;
            }

            if (0 == $store_info['is_delete']) {
                _model('store')->update($v, array('is_delete'=>1));
            }
        }

        return 'ok';
    }


    /**
     * 三维数组转换
     * @return array
     */
    private function exchangeArr($arr)
    {
        if (!is_array($arr)) {
            return;
        }
        foreach ($arr as $key=>$value) {
            foreach ($value as $k=>$v) {
                $new_arr[$k][$key] = $v;
            }
        }
        return $new_arr;
    }

}
