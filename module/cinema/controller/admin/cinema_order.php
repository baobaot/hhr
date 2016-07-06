<?php

/**
 * alltosun.com 影院订单列表
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-5-9 下午12:03:55 $
 * $Id: $
 */
class Action
{
    private $per_page = 100;

    /**
     * 显示订单列表
     */
    public function index() {
        $page = Request::Get('page_no', 1);
        $status = Request::getParam('status', 1);
        $progress = Request::getParam('progress', '-1');
        $task_user_id = Request::getParam('task_user_id', '-1');
        $type = Request::getParam('type', 5);
        $search_filter = Request::getParam('search_filter', array());
        $is_excel = Request::getParam('is_excel', 0);
        $test = Request::getParam('test', 0);
        $store_type = Request::getParam('store_type', array(100, 105));

        // 拼装搜索条件
        $is_empty = 0;
        $filter = array();
        if (isset($search_filter['id']) && $search_filter['id']) {
            $filter['id'] = $search_filter['id'];
        }
        if ($store_type != -1) {
            $order_branch_ids = _model('order_branch')->getFields('order_id', array('store_type' => $store_type));
            $filter['id'] = $order_branch_ids;
        }

        if (isset($search_filter['progress']) && $search_filter['progress'] && $search_filter['progress'] != '-1') {
            $filter['progress'] = $search_filter['progress'];
        }
        if (isset($search_filter['order_code']) && $search_filter['order_code']) {
            $decoded_id = order_helper::order_id_decode($search_filter['order_code']);
            if (is_numeric($decoded_id)) {
                $filter['id'] = $decoded_id;
            }
        }
        // 获取当前登录人的角色
        $role_id = user_helper::get_admin_role_id();
        $cur_admin_id = user_helper::get_admin_id();
        if (user_config::ASSISTANT == $role_id) {
            // 获取此助理的所有经销商的订单
            $dealer_ids = user_helper::get_assistant_dealer_ids();
            if ($dealer_ids && is_array($dealer_ids)) {
                $filter['agency_id'] = $dealer_ids;
            }
        } elseif (user_config::MULTIPLE_DIVISION == $role_id) {
            $province_codes = _model('multiple_area')->getFields('province_code', array(
                'user_id' => $cur_admin_id,
                'status' => 1
            ));
            if ($province_codes) {
                $address_dealer_ids = _model('dealer_address')->getFields('user_id', array('province_code' => $province_codes));
                if ($address_dealer_ids) {
                    $store_ids = _model('store')->getFields('id', array(
                        'is_enable' => 1,
                        'is_delete' => 1,
                        'agency_id' => $address_dealer_ids
                    ));
                    $filter['store_id'] = $store_ids;
                } else {
                    $filter['store_id'] = 0;
                }

            } else {
                $filter['store_id'] = 0;
            }
        }

        if ($test != 1) {
            $filter['is_enable'] = 1;
        }

        if (isset($search_filter['user_name']) && $search_filter['user_name']) {
            $user_ids = user_helper::get_user_ids_by_mobile($search_filter['user_name']);
            $filter['user_id'] = $user_ids;
        }

        if (isset($search_filter['start_date']) && $search_filter['start_date']) {
            $filter['add_time >='] = $search_filter['start_date'] . ' 00:00:00';
        }
        if (isset($search_filter['end_date']) && $search_filter['end_date']) {
            $filter['add_time <='] = $search_filter['end_date'] . ' 23:59:59';
        }
        if (isset($progress) && $progress != '-1') {
            $filter['progress'] = intval($progress);
        }

        if ($status != -1) {
            $filter['status'] = $status;
        }

        // 代理
        if ($task_user_id == 1) {
            $filter['task_user_id > '] = 0;
        } else {
            if ($task_user_id == 0) {
                $filter['task_user_id'] = 0;
            }
        }

        if ($progress != '-1' || $status == 0) {
            $filter['status'] = $status;
        } else {
            $filter['1'] = 1;
        }
        // added type filter by ninghx 用来区分总部订单、经销商订单还是影院订单
        if (isset($type) && $type) {
            $filter['type'] = $type;
        }

        $order_list = array();
        if (!$is_empty) {
            $order_count = _model('order')->getTotal($filter);
            if ($order_count) {
                $pager = new Pager($this->per_page);
                if ($pager->generate($order_count)) {
                    Response::assign('pager', $pager);
                }
                $order_by = ' ORDER BY `id` DESC ';
                if (!$is_excel) {
                    $order_by .= $pager->getLimit($page);
                }
                $order_list = _model('order')->getList($filter, $order_by);
                foreach ($order_list as $k => $v) {
                    $order_list[$k]['order_relation'] = _model('order_relation')->getList(array(
                        'order_id' => $v['id'],
                        'status' => 1
                    ));
                }

                if ($is_excel) {
                    $this->export_excel($order_list);
                }
                Response::assign('count', $order_count);
            }
        }

        $express_list = _model('express')->getList(array('status' => 1));

        Response::assign('role_id', $role_id);
        Response::assign('express_list', $express_list);
        Response::assign('order_list', $order_list);
        Response::assign('status', $status);
        Response::assign('progress', $progress);
        Response::assign('task_user_id', $task_user_id);

        Response::assign('type', $type);
        Response::assign('store_type', $store_type);
        Response::assign('search_filter', $search_filter);

        Response::display('admin/cinema_order_list.html');
    }









    /**
     * 导出
     */
    //    public function export_excel($list = array())
    //    {
    //        //初始化excel对象
    //        $objPHPExcel = new PHPExcel();
    //        $objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
    //        //设置当前的sheet索引，用于后续的内容操纵
    //        $objPHPExcel->setActiveSheetIndex(0);
    //        $objActSheet = $objPHPExcel->getActiveSheet();
    //
    //        // 哪几列
    //        $col_arr = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'O', 'P', 'Q', 'R', 'S');
    //        // 第一排的标题
    //        $col_title_arr = array('订单编号', '下单日期', '商品', '单价(元)', '实际需支付(元)', '数量', '总数', '总价(元)', '合伙人', '影院专员', '影院名称', '影院负责人', '支付日期', '省', '市', '区', '详细地址', '交易状态');
    //        // 设置文档属性
    //        foreach ($col_arr as $k => $v) {
    //            //设置4个列的宽度
    ////            if(in_array($v, array('A'))) {
    ////                $objActSheet->getColumnDimension($v)->setWidth(8);
    ////            } else {
    ////                $objActSheet->getColumnDimension($v)->setWidth(20);
    ////            }
    //            //设置单位格内容A1,B1,C1,D1
    //            $objActSheet->setCellValue($v."1", $col_title_arr[$k]);
    //            //格式化数字为字符串，避免导致数字默认右对齐单元格
    ////            $objActSheet->getStyle($v)->getNumberFormat()->setFormatCode("@");
    //            //设置自动换行
    ////            $objActSheet->getStyle($v)->getAlignment()->setWrapText(true);
    //        }
    //
    //        // 填充单元格
    //        $key = 2;
    //        $mergeArr = array('A', 'B', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T');
    //        foreach ($list as $k=>$v) {
    //            $mergeCells = count($v['order_relation']);
    //            if ($mergeCells > 1) {
    //                foreach ($mergeArr as $k=>$v) {
    ////                    $objActSheet->mergeCells($v.$key.':'.$v.($key+$mergeCells-1));
    //                }
    //            }
    //
    ////            $order_type_list = order_config::$order_type;
    ////            $cup_name_list = cup_config::$cup_type;
    ////            $pay_type_list = order_config::$pay_type;
    //            $order_progress = order_config::$progress;
    //
    //            // 先将合并的信息填入excl
    //            foreach ($col_arr as $k2=>$v2) {
    //                $place = $v2.$key;
    //                //$col_title_arr = array('订单编号', '下单日期', '商品', '单价(元)', '实际需支付(元)', '数量', '总数', '总价(元)', '合伙人', '影院专员', '影院名称', '影院负责人', '支付日期', '省', '市', '区', '详细地址', '交易状态');
    //                if (!in_array($v2, $mergeArr)) {
    //                    continue;
    //                }
    //
    //                $value = '';
    //
    //                if ($k2 == 0) { //订单编号
    //                    $value = order_helper::order_id_encode($v['id']);
    //                }
    //                if ($k2 == 1) { //下单日期
    //                    $value = $v['add_time'];
    //                }
    ////                /* 不合并部分
    ////                if ($k2 == 2) { //商品
    //////                    $value = ' '.$v['add_time'];
    ////                }
    ////                if ($k2 == 3) { //单价
    //////                    $value = ' '.$v['add_time'];
    ////                }
    ////                if ($k2 == 4) { //实际需支付(元)
    //////                    $value = ' '.$v['add_time'];
    ////                }
    ////                if ($k2 == 5) { //数量
    //////                    $value = ' '.$v['add_time'];
    ////                }
    ////                */
    ////                if ($k2 == 6) { //总数
    ////                    $value = ' '.$v['goods_num'];
    ////                }
    ////                if ($k2 == 7) { //总价
    ////                    $value = ' '.$v['price'];
    ////                }
    ////                if ($k2 == 8) { //合伙人
    ////                    $value = ' '.$v['agency_id'];
    ////                }
    ////                if ($k2 == 9) { //影院专员
    ////                    $value = ' '.$v['marketing_id'];
    ////                }
    ////                if ($k2 == 10) { //影院名称
    ////                    $value = ' '.$v['add_time'];
    ////                }
    ////                if ($k2 == 11) { //影院负责人
    ////                    $value = ' '.$v['user_id'];
    ////                }
    ////                if ($k2 == 12) { //支付日期
    ////                    $value = ' '.$v['pay_time'];
    ////                }
    ////                $store_info = store_helper::get_store($v['store_id']);
    ////                if ($k2 == 13) { //省
    ////                    $value = ' '.$store_info['province_id'];
    ////                }
    ////                if ($k2 == 14) { //市
    ////                    $value = ' '.$store_info['city_id'];
    ////                }
    ////                if ($k2 == 15) { //区
    ////                    $value = ' '.$store_info['district_id'];
    ////                }
    ////                if ($k2 == 16) { //详细地址
    ////                    $value = ' '.$store_info['address'];
    ////                }
    ////                if ($k2 == 17) { //交易状态
    ////                    $value = ' '.$v['progress'];
    ////                }
    //
    ////                var_dump($value);
    //
    //
    ////                if ($k2 == 'order_id') {
    ////                    $value = ' '.order_helper::order_id_encode($v['id']);
    ////                } elseif ($col_content == 'price') {
    ////                    $value = ' '.$v['price'];
    ////                } elseif ($col_content == 'pay_type') {
    ////                    $value = $pay_type_list[$v['pay_type']];
    ////                } elseif ($col_content == 'sum') {
    ////                    //订单总商品数
    ////                    $value = ' '.$v['goods_num'];
    ////                } elseif ($col_content == 'store_info') {
    ////                    // 商家信息
    ////                    $user_info = user_helper::get_user_info($v['user_id']);
    ////                    $value = "收货人：".$user_info['realname']."\r手机号码：".$user_info['mobile'];
    ////                } elseif ($col_content == 'cup_info') {
    //////                    // 杯型信息
    //////                    $cup_list_info = cup_helper::get_order_cup_data($v['id']);
    //////                    if(!$cup_list_info) {
    //////                        $value = '没有散装商品';
    //////                    } else {
    //////                        $value = '';
    //////                        foreach ($cup_list_info as $cup_k => $cup_v) {
    //////                            $value .= $cup_name_list[$cup_v['cup_type']].'：'.$cup_v['true_cup_num']."\r";
    //////                        }
    //////                    }
    ////                } elseif ($col_content == 'order_type') {
    ////                    $value = $order_type_list[$v['type']];
    ////                } elseif ($col_content == 'progress') {
    ////                    $value = $order_progress[$v['progress']];
    ////                }
    //
    ////                $objActSheet->setCellValue($place, $value);
    //            }
    ////            foreach ($v['order_relation'] as $r_k => $order_relation_info) {
    ////                $num = $key+$r_k;
    ////                $goods_info = goods_helper::get_goods_info($order_relation_info['goods_id']);
    ////                $goods_title   = $goods_info['title'];
    ////                $goods_price   = $order_relation_info['goods_price'];
    ////                $goods_num     = $order_relation_info['goods_num'];
    ////                $real_price     = $order_relation_info['real_price'];
    ////                $objActSheet->setCellValue('D'.$num, $goods_title);
    ////                $objActSheet->setCellValue('E'.$num, ' '.$goods_price);
    ////                $objActSheet->setCellValue('F'.$num, $real_price);
    ////                $objActSheet->setCellValue('G'.$num, $goods_num);
    ////            }
    //
    //            if ($mergeCells > 1) {
    //                $key += $mergeCells;
    //            } else {
    //                $key++;
    //            }
    //
    //            usleep(1000);
    //        }
    //
    //        //设置页面类型
    //        header("Content-Type: application/vnd.ms-excel");
    //        //用于下载的文件头
    //        header("Content-Type: application/force-download");
    //        header("Content-Type: application/download");
    //        header("Content-Type: application/octet-stream");
    //
    //        //$title = trim($catebirthday_gift_recordry_name."表").".xls";
    //        $title = date('Y-m-d')."影院订单信息.xls";
    //        // ff正常，ie不正常，下面是从网站找到的解决方案
    //        if (preg_match('/MSIE/',$_SERVER['HTTP_USER_AGENT'])) {
    //            $title = rawurlencode($title);
    //        }
    //        header("Content-Disposition: attachment; filename=".$title);
    //        header("Content-Transfer-Encoding: binary");
    //        //最后修改时间
    //        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
    //        //不使用缓存
    //        header('Cache-Control: ust-revalidate, post-check=0, pre-check=0');
    //        header('Cache-Control: public');
    //        header("Expires: 0");
    //        header("Pragma: public");
    //        $objWriter->save('php://output');
    //        exit;
    //    }

    //    public function export_csv($list = array()){
    //        $col_title_arr = array('订单编号', '下单日期', '商品', '单价(元)', '实际需支付(元)', '数量', '总数', '总价(元)', '合伙人', '影院专员', '影院名称', '影院负责人', '支付日期', '省', '市', '区', '详细地址', '交易状态');
    //        $cvs = '';
    //        foreach ($list as $k=>$v) {
    //            $cvs = order_helper::order_id_encode($v['id']);
    //            $cvs = ','.$v['add_time'];
    //            $goods_info = goods_helper::get_goods_info($order_relation_info['goods_id']);
    //            $cvs = ','.$v['add_time'];
    //        }
    //
    //
    //    }


    /**
     * 用户订单表
     */
    public function export_excel($list = array()) {
        //初始化excel对象
        $objPHPExcel = new PHPExcel();
        $objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
        //设置当前的sheet索引，用于后续的内容操纵
        $objPHPExcel->setActiveSheetIndex(0);
        $objActSheet = $objPHPExcel->getActiveSheet();
        // 哪几列
        $col_arr = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S');
        // 第一排的标题
        $col_title_arr = array(
            '序号',
            '订单编号',
            '商品名称',
            '单价',
            '实际支付',
            '商品数量',
            '总数量',
            '总价',
            '商家信息',
            '杯型信息(杯)',
            '订单类型',
            '订单状态',
            '支付方式',
            '影院名称',
            '影院id',
            '省',
            '市',
            '区',
            '合伙人'
        );
        $col_content_arr = array(
            'number',
            'order_id',
            'goods_title',
            'goods_price',
            'real_price',
            'goods_num',
            'sum',
            'price',
            'store_info',
            'cup_info',
            'order_type',
            'progress',
            'pay_type',
            'cinema_name',
            'cinema_id',
            'province',
            'city',
            'country',
            'agency'
        );
        // 设置文档属性
        foreach ($col_arr as $k => $v) {
            //设置4个列的宽度
            if (in_array($v, array('A'))) {
                $objActSheet->getColumnDimension($v)->setWidth(8);
            } else {
                $objActSheet->getColumnDimension($v)->setWidth(20);
            }
            //设置单位格内容A1,B1,C1,D1
            $objActSheet->setCellValue($v . "1", $col_title_arr[$k]);
            //格式化数字为字符串，避免导致数字默认右对齐单元格
            $objActSheet->getStyle($v)->getNumberFormat()->setFormatCode("@");
            //设置自动换行
            $objActSheet->getStyle($v)->getAlignment()->setWrapText(true);
        }

        // 填充单元格
        $key = 2;
        $mergeArr = array('A', 'B', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S');
        foreach ($list as $k => $v) {
            $mergeCells = count($v['order_relation']);
            if ($mergeCells > 1) {
                $objActSheet->mergeCells('A' . $key . ':A' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('B' . $key . ':B' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('G' . $key . ':G' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('H' . $key . ':H' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('I' . $key . ':I' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('J' . $key . ':J' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('K' . $key . ':K' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('L' . $key . ':L' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('M' . $key . ':M' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('N' . $key . ':N' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('O' . $key . ':O' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('P' . $key . ':P' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('Q' . $key . ':Q' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('R' . $key . ':R' . ($key + $mergeCells - 1));
                $objActSheet->mergeCells('S' . $key . ':S' . ($key + $mergeCells - 1));
            }

            $order_type_list = order_config::$order_type;
            $cup_name_list = cup_config::$cup_type;
            $pay_type_list = order_config::$pay_type;
            $order_progress = order_config::$progress;
            $store_info = store_helper::get_store($v['store_id']);
            // 先将合并的信息填入excl
            foreach ($col_arr as $k2 => $v2) {
                $place = $v2 . $key;
                $col_content = $col_content_arr[$k2];
                if (!in_array($v2, $mergeArr)) {
                    continue;
                }

                $value = '';
                if ($col_content == 'order_id') {
                    $value = ' ' . order_helper::order_id_encode($v['id']);
                } elseif ($col_content == 'price') {
                    $value = ' ' . $v['price'];
                } elseif ($col_content == 'pay_type') {
                    $value = $pay_type_list[$v['pay_type']];
                } elseif ($col_content == 'sum') {
                    //订单总商品数
                    $value = ' ' . $v['goods_num'];
                } elseif ($col_content == 'store_info') {
                    // 商家信息
                    $user_info = user_helper::get_user_info($v['user_id']);
                    $value = "收货人：" . $user_info['realname'] . "\r手机号码：" . $user_info['mobile'];
                } elseif ($col_content == 'cup_info') {
                    // 杯型信息
                    $cup_list_info = cup_helper::get_order_cup_data($v['id']);
                    if (!$cup_list_info) {
                        $value = '没有散装商品';
                    } else {
                        $value = '';
                        foreach ($cup_list_info as $cup_k => $cup_v) {
                            $value .= $cup_name_list[$cup_v['cup_type']] . '：' . $cup_v['true_cup_num'] . "\r";
                        }
                    }
                } elseif ($col_content == 'order_type') {
                    $value = $order_type_list[$v['type']];
                } elseif ($col_content == 'progress') {
                    $value = $order_progress[$v['progress']];
                } elseif ($col_content == 'number') {
                    $value = $k + 1;
                } elseif ($col_content == 'cinema_name') {
                    $user_role_id = user_helper::get_user_role_id($v['user_id']);
                    if ($user_role_id == user_config::STORE_MANAGER || $user_role_id == user_config::STORE_OWNER) {
                        $store_info = store_helper::get_store($v['store_id']);
                        $cinema_info = cinema_helper::get_cinema_info_by_id($store_info['zzb_id']);
                        $value = $cinema_info['cinema_name'] ? $cinema_info['title'] : $store_info['title'];
                    }
                } elseif ($col_content == 'agency') {
                    $user_info = user_helper::get_user_info($v['agency_id']);
                    $value = $user_info['realname'];
                } elseif ($col_content == 'cinema_id') {
                    $value = $v['store_id'];
                } elseif ($col_content == 'province') {
                    $province_info = area_helper::get_area_info($store_info['province_id']);
                    $value = $province_info['area'];
                } elseif ($col_content == 'city') {
                    $city_info = area_helper::get_area_info($store_info['city_id']);
                    $value = $city_info['area'];
                } elseif ($col_content == 'country') {
                    $county_info = area_helper::get_area_info($store_info['district_id']);
                    $value = $county_info['area'];
                }


                $objActSheet->setCellValue($place, $value);
            }
            foreach ($v['order_relation'] as $r_k => $order_relation_info) {
                $num = $key + $r_k;
                $goods_info = goods_helper::get_goods_info($order_relation_info['goods_id']);
                $goods_title = $goods_info['title'];
                $goods_price = $order_relation_info['goods_price'];
                $goods_num = $order_relation_info['goods_num'];
                $real_price = $order_relation_info['real_price'];
                $objActSheet->setCellValue('C' . $num, $goods_title);
                $objActSheet->setCellValue('D' . $num, ' ' . $goods_price);
                $objActSheet->setCellValue('E' . $num, $real_price);
                $objActSheet->setCellValue('F' . $num, $goods_num);
            }

            if ($mergeCells > 1) {
                $key += $mergeCells;
            } else {
                $key++;
            }

            usleep(1000);
        }

        //设置页面类型
        header("Content-Type: application/vnd.ms-excel");
        //用于下载的文件头
        header("Content-Type: application/force-download");
        header("Content-Type: application/download");
        header("Content-Type: application/octet-stream");

        //$title = trim($catebirthday_gift_recordry_name."表").".xls";
        $title = date('Y-m-d') . "影院订单信息.xls";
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
}