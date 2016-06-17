<?php
/**
 * alltosun.com  index.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2016-3-21 上午9:49:01 $
 * $Id$
 */
class Action
{
    private $per_page = 30;

    /**
     * 显示用户列表
     */
    public function index()
    {
        $table_name   = 'syslog';
        $page         = Request::Get('page_no', 1);
        $filter       = array(1=>1);
        $syslog_list  = array();

        $syslog_count = _model($table_name)->getTotal($filter);
        if ($syslog_count) {

            $pager = new Pager($this->per_page);
            if ($pager->generate($syslog_count)) {
                Response::assign('pager', $pager);
            }

            $syslog_list = _model($table_name)->getList($filter, ' ORDER BY `id` DESC '.$pager->getLimit($page));
        }

        Response::assign('syslog_list', $syslog_list);
        Response::display('admin/syslog_list.html');
    }
}