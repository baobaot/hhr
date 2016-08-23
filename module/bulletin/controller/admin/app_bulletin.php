<?php

class Action
{
    private $per_page = 10;

    public function index(){
        $page_no  = $search_filter = $is_excel = null;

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
        if($relation_count){
            $pager = new Pager($this->per_page);
            if ($pager->generate($relation_count)) {
                Response::assign('pager', $pager);
            }
            $device_by = ' ORDER BY `id` DESC ';
            if ($is_excel != 1) {
                $device_by .= $pager->getLimit($page_no);
            }

            $relation_info = _model('admin_app_order_device_bulletin_day')->getList($relation, $device_by);
            foreach($relation_info as $k => $v){
                $relation_info[$k]['partner_dealer_data'] = json_decode($v['partner_dealer_data'], true);
                $relation_info[$k]['manager_dealer_data'] = json_decode($v['manager_dealer_data'], true);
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

        Response::display('admin/app_bulletin.html');
    }

    /**
     * APP简报信息导出
     */
    public function export_excel($list = array()) {
        $lines = array();
        foreach ($list as $k => $v) {
            array_push($lines, array(
                $v['partner_dealer_data']['partner_num'],
                $v['partner_dealer_data']['today_order_partner_num'],
                $v['partner_dealer_data']['place_an_order'],
                $v['partner_dealer_data']['un_place_an_order'],
                $v['partner_dealer_data']['is_sign_store'],
                $v['partner_dealer_data']['marketing_num'],
                $v['manager_dealer_data']['store_num'],
                $v['manager_dealer_data']['stock_manage_num'],
                $v['manager_dealer_data']['unstock_manage_num'],
                $v['manager_dealer_data']['unstock_device_num'],
                $v['date'],
            ));
        }
        //初始化excel对象
        $objPHPExcel = new PHPExcel();
        $objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
        //设置当前的sheet索引，用于后续的内容操纵
        $objPHPExcel->setActiveSheetIndex(0);
        $objActSheet = $objPHPExcel->getActiveSheet();
        // 哪几列
        $col_arr1 = array('A', 'F');
        $col_arr2 = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'H');
        // 第一排的标题
        $col_title_arr1 = array('合伙人APP数据', '掌柜端APP数据');
        // 第二排的标题
        $col_title_arr2 = array('合伙人总数', '今日下单人数', '已下单人数', '未下单人数', '已签门店人数', '员工总数', '掌柜数量', '未绑设备数', '已进货门店数', '未进货门店数', '日期');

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
        $title = '截至'.date("Y-m-d")."APP简报信息.xls";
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