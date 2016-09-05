<?php
/**
 * Created by PhpStorm.
 * User: musts
 * Date: 2016/9/4
 * Time: 14:51
 */
class Action
{
    private $per_page = 1;

    public function index() {
        $page = $type = $is_urgen = $status = $search_filter = null;
        //参数列表
        //TO DO

        //给变量初始化一个值,如果获取到了其get值则重新赋值
        extract(URLTracker::init(array(
            'page' => 1,
            'type' => -1,
            'is_urgen' => -1,
            'status' => -1,
            'search_filter' => array()
        )));

        $where = 'and 1 = 1 ';
        if (isset($search_filter['company_name']) && $search_filter['company_name']) {
            $where .= ' and i.company_name like "%' . $search_filter['company_name'] . '%"';
        }
        if (isset($search_filter['taxpayer_number']) && $search_filter['taxpayer_number']) {
            $where .= ' and i.taxpayer_number like "%' . $search_filter['taxpayer_number'] . '%"';
        }
        if (isset($search_filter['realname']) && $search_filter['realname']) {
            $where .= ' and u.realname like "%' . $search_filter['realname'] . '%"';
        }
        if (isset($search_filter['start_date']) && $search_filter['start_date']) {
            $where .= ' and i.add_time >= "' . $search_filter['start_date'] . ' 00:00:00"';
        }
        if (isset($search_filter['end_date']) && $search_filter['end_date']) {
            $where .= ' and i.add_time <= "' . $search_filter['end_date'] . ' 00:00:00"';
        }

        if ($type != -1) {
            $where .= ' and i.type = ' . $type;
        }
        if ($is_urgen != -1) {
            $where .= ' and i.is_urgen = ' . $is_urgen;
        }
        if ($status != -1) {
            $where .= ' and i.status = ' . $status;
        }

        $pager = new Pager($this->per_page);
        /*
        if ($pager->generate(3)) {
            Response::assign('pager', $pager);
        }*/

        $sql = 'select i.*, u.realname, u.mobile from invoice i left join `user` u on i.user_id = u.id where i.is_enable = 1 and u.status = 1 /*and u.is_enable = 1*/ ' . $where . ' order by i.id desc ' . $pager->getLimit($page);

        $invoice_list = _model('invoice')->getAll($sql);

        Response::assign('type', $type);

        Response::assign('is_urgen', $is_urgen);
        Response::assign('status', $status);
        Response::assign('search_filter', $search_filter);
        Response::assign('invoice_list', $invoice_list);
        Response::display('admin/invoice_list.html');
    }

    //确认开票
    public function confirm_invoice() {
        $id = an_request('id');
        $status = an_request('status');
        $changeRes = $this->change_status($id, $status);

        if(json_encode($changeRes, true)['flag'] == 1) {
            return $changeRes;
        }

        //推送短信
        //app推送
        //TODO
    }

    //确认收款
    public function confirm_receipt() {
        $id = an_request('id');
        $status = an_request('status');
        $changeRes = $this->change_status($id, $status);

        if(json_encode($changeRes, true)['flag'] == 1) {
            return $changeRes;
        }

        //推送短信
        //app推送
        //TODO
    }

    //发票详情
    public function invoice_detail() {
        $id = an_request('id');

        if(!$id){
            api_helper::return_data(1, '请选择一条记录');
        }

        //发票、合伙人信息、快递信息
        $sql = 'select i.*, u.realname, u.mobile, c.courier_number, c.courier_company_name, c.mailed_time, c.courier_remark from invoice i left join `user` u on i.user_id = u.id left join invoice_courier as c on i.id = c.invoice_id where i.is_enable = 1 and u.status = 1 /*and u.is_enable = 1*/ and i.id = ' . $id;
        $invoice = _model('invoice')->getAll($sql);

        if (!$invoice ) {
            api_helper::return_data(1, '当前记录不存在');
        }
        $invoice = $invoice[0];

        //订单和所下订单的店铺信息
        $order_sql = 'select o.deliver_time, o.price, s.title from invoice_relation as i left join `order` as o on i.order_id = o.id left join store as s on o.store_id = s.id where i.invoice_id = ' . $id;
        $order_list = _model('invoice_relation')->getAll($order_sql);
        $invoice['order_list'] = $order_list;

        Response::assign('invoice', $invoice);
        Response::display('admin/invoice_detail.html');
    }

    //填写快递信息
    public function create_courier() {
        $invoice_id = an_request('invoice_id', '', 'post');
        $courier_company_name = an_request('courier_company_name', '', 'post');
        $courier_number = an_request('courier_number', '', 'post');
        $mailed_time = an_request('mailed_time', '', 'post');
        $courier_remark = an_request('courier_remark', '', 'post');

        $data = array(
            'invoice_id' => $invoice_id,
            'courier_company_name' => $courier_company_name,
            'courier_number' => $courier_number,
            'mailed_time' => $mailed_time,
            'courier_remark' => $courier_remark
        );

        $this->validation_courier($data);

        $res = _model('invoice_courier')->create($data);

        if (!$res) {
            api_helper::return_data(1, '操作失败');
        }

        $this->change_status($invoice_id, 4);
    }
    
    private function validation_courier($params) {
        if (!$params['invoice_id']) {
            api_helper::return_data(1, '请选择一个发票记录');
        }
        if (!$params['courier_company_name']) {
            api_helper::return_data(1, '请填写快递公司名称');
        }
        if (!$params['courier_number']) {
            api_helper::return_data(1, '请填写快递单号');
        }
        if (!preg_match('/\d+/', $params['courier_number'])) {
            api_helper::return_data(1, '快递单号格式不正确');
        }
    }

    private function change_status($id, $status) {
        
        if (!$id) {
            api_helper::return_data(1, '请选择要更改的记录');
        }

        if (!$status) {
            api_helper::return_data(1, '请选择要更改的状态');
        }

        if (!array_key_exists($status, invoice_config::$status)) {
            api_helper::return_data(1, '状态不合法');
        }
        
        $invoice = _model('invoice')->field('id', 'status')->read($id);
        if (!$invoice) {
            api_helper::return_data(1, '该条记录不存在');
        }

        if ($status == $invoice['status']) {
            api_helper::return_data(1, '您当前的状态已经是' . invoice_config::$status[$status] . '了');
        }

        $res = _model('invoice')->update($id, array(
            'status' => $status,
            'update_time' => date('Y-m-d H:i:s')
        ));

        if (!$res) {
            api_helper::return_data(1, '操作失败');
        }

        api_helper::return_data(0, 'success');
    }
}