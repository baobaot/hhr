<?php

/**
 * alltosun.com   总后台企业管理   index.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 韦仕达(weisd@alltosun.com)$
 * $2013-4-22  下午3:38:54 $
 * $Id: index.php 24810 2013-04-22 08:51:08Z weisd $
 */

class Action
{
    public function index()
    {
        $page_no = Request::getParam('page_no', 1);
        if (empty($page_no)) {
            $page_no = 1;
        }
        $per_page = Request::getParam('per_page', 20);

        $filter = array(1=>1);

        $company_list = array();
        $count = _model('company')->getTotal($filter);
        if ($count) {
            $pager = new Pager($per_page);

            $order = 'ORDER BY `id` ASC ';
            $limit = $pager->getLimit($page_no);

            $company_list = _model('company')->getList($filter, $order.' '.$limit);

            if ($pager->generate($count)) {
                Response::assign('pager', $pager);
            }

        }

        Response::assign('company_list', $company_list);
        Response::display('admin/index.html');
    }
}
?>