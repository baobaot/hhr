<?php

class Action
{
    private $per_page = 10;

    public function index() {
        $page_no = $search_filter = $is_excel = null;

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
        if ($relation_count) {
            $pager = new Pager($this->per_page);
            if ($pager->generate($relation_count)) {
                Response::assign('pager', $pager);
            }
            $device_by = ' ORDER BY `id` DESC ';
            if ($is_excel != 1) {
                $device_by .= $pager->getLimit($page_no);
            }

            $relation_info = _model('admin_app_order_device_bulletin_day')->getList($relation, $device_by);
            foreach ($relation_info as $k => $v) {
                $relation_info[$k]['partner_order_data'] = json_decode($v['partner_order_data'], true);
                $relation_info[$k]['manager_order_data'] = json_decode($v['manager_order_data'], true);
            }
            if ($is_excel == 1) {
                $this->export_excel($relation_info);
            }
            Response::assign('count', $relation_count);
        }
        if (empty($relation_info)) {
            $relation_info = array();
        }

        Response::assign('relation_info', $relation_info);
        Response::assign('search_filter', $search_filter);

        Response::display('admin/order_bulletin.html');
    }

    /**
     * 订单简报信息导出
     */
    public function export_excel($list = array()) {
        $lines = array();
        foreach ($list as $k => $v) {
            array_push($lines, array(
                $v['date'],
                $v['partner_order_data']['partner_order_num'],
                $v['partner_order_data']['partner_new_order_num'],
                $v['partner_order_data']['partner_prepare_pay_order_num'],
                $v['partner_order_data']['partner_prepare_delivery_order_num'],
                $v['partner_order_data']['partner_in_delivery_order_num'],
                $v['partner_order_data']['partner_finish_delivery_order_num'],
                $v['partner_order_data']['partner_dealer_cancel_order_num'],
                $v['manager_order_data']['manager_order_num'],
                $v['manager_order_data']['manager_new_order_num'],
                $v['manager_order_data']['manager_dealer_cancel_order_num'],
            ));
        }
        //初始化excel对象
        $objPHPExcel = new PHPExcel();
        $objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
        //设置当前的sheet索引，用于后续的内容操纵
        $objPHPExcel->setActiveSheetIndex(0);
        $objActSheet = $objPHPExcel->getActiveSheet();
        // 哪几列
        $col_arr1 = array('A', 'I');
        $col_arr2 = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K');
        // 第一排的标题
        $col_title_arr1 = array('合伙人订单数据', '掌柜端订单数据');
        // 第二排的标题
        $col_title_arr2 = array(
            '日期',
            '订单总数',
            '当日新增',
            '待收款(总)',
            '待配送(总)',
            '配送中(总)',
            '配送完成(总)',
            '撤销(总)',
            '订单总数',
            '当日订单',
            '撤销(总)',
        );

        foreach ($col_arr1 as $k => $v) {
            //设置单位格内容A1,B1,C1,D1
            $objActSheet->setCellValue($v . "1", $col_title_arr1[$k]);
        }
        foreach ($col_arr2 as $k => $v) {
            //设置单位格内容A1,B1,C1,D1
            $objActSheet->setCellValue($v . "2", $col_title_arr2[$k]);
        }
        //填充单元格
        $key = 3;
        foreach ($list as $k => $v) {
            foreach ($col_arr2 as $k2 => $v2) {
                $place = $v2 . $key;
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
        $title = '截至' . date("Y-m-d") . "订单简报信息.xls";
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