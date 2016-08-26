<?php

/**
 * alltosun.com  订单开具发票接口
 * ============================================================================
 * 版权所有 (C) 2009-2015 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 张元昊 (zhangyh@alltosun.com) $
 * $Date: 2015-11-30 17:24:44 $
 * $Id$
 */
class Action
{

    private $per_page = 50;

    private $token = '';
    private $user_id = 0;
    private $user_info = array();
    private $api_stat_id = 0;

    public function __construct() {
        $this->token = an_request('token');

        if ($this->token) {
            $user_info = user_helper::get_user_info_by_token($this->token);
            if ($user_info && $user_info['status'] == 1) {
                $this->user_id = $user_info['id'];
                $this->user_info = $user_info;
            }
        }
    }

    /**
     * 根据订单的开票状态查询订单列表
     * @author xiaolin
     * @date   2016-08-26
     * @return json
     */
    public function make_invoice_order_list() {
        $make_invoice_status = an_request('make_invoice_status', 0);
        $page_no = an_request('page_no');

        //加密参数
        $sign_param = array(
            'page_no' => $page_no,
            'make_invoice_status' => $make_invoice_status,
        );

        // 验证接口
        $this->api_stat_id = api_helper::check_sign($sign_param, 1);

        $filter['make_invoice_status'] = $make_invoice_status;

        $pager = new Pager($this->per_page);
        $curr_order_list = _model('order')->getList($filter, 'ORDER BY `id` DESC ' . $pager->getLimit($page_no));

        if ($curr_order_list) {
            foreach ($curr_order_list as $key => $value) {
                //循环处理
                //TO DO
            }
            api_helper::return_data(0, 'success', array('order_list' => $curr_order_list), $this->api_stat_id);
        } else {
            api_helper::return_data(0, 'success', array('order_list' => array()), $this->api_stat_id);
        }
    }

    /**
     * 给订单开具发票
     * @author xiaolin
     * @date   2016-08-25
     * @return json
     */
    public function make_invoice() {
        $order_ids = an_request('order_ids', '', 'request', 0);

        //加密参数
        $sign_param = array(
            'order_ids' => $order_ids, // 要开具发票的订单ID列表
        );
        // 验证接口
        $this->api_stat_id = api_helper::check_sign($sign_param, 1);

        if (!$order_ids) {
            api_helper::return_data(1, '请选择您要开具发票的订单');
        }

        $order_ids = json_decode($order_ids, true);

        //其他验证
        //TO DO
        
        //验证是否全有已开票的订单
        $filter['id'] = $order_ids;
        $filter['make_invoice_status'] = 1;
        $current_order_count = _model('order')->getTotal($filter);
        if ($current_order_count) {
            api_helper::return_data(1, '您所选择的订单中有已开票的订单，请核对后再开票');
        }

        // 事务开始
        ts_helper::begin();
        try {
            //批量修改订单开票状态
            foreach ($order_ids as $id) {
                $update_order_data = array(
                    'make_invoice_status' = > 1,
                    'make_invoice_time' => date('Y-m-d H:i:s', time())
                );
                _model('order')->update($id, $update_order_data);
            }

            ts_helper::commit();
            api_helper::return_data(0, '开票成功');
        } catch (Exception $e) {
            ts_helper::trace_log($e);
            ts_helper::rollback();
            api_helper::return_data(1, '开票失败');
        }
    }
}