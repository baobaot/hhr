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
        //参数列表
        //TO DO
        $page_no = an_request('page_no', 1);
        $type = an_request('type', -1);
        $is_urgen = an_request('is_urgen', -1);
        $status = an_request('status', -1);

        $pager = new Pager($this->per_page);

        $sql = 'select i.*, u.realname, u.mobile from invoice i left join `user` u on i.user_id = u.id where i.is_enable = 1 and u.status = 1 /*and u.is_enable = 1*/ order by i.id desc ' . $pager->getLimit($page_no);

        $invoice_list = _model('invoice')->getAll($sql);

        Response::assign('type', $type);
        Response::assign('is_urgen', $is_urgen);
        Response::assign('status', $status);
        Response::assign('pager', 3);
        Response::assign('invoice_list', $invoice_list);
        Response::display('admin/invoice_list.html');
    }
}