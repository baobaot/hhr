<?php

/**
* alltosun.com 商品前台控制器 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 吴松键 (wusj@alltosun.com) $
* $Date: 2014-9-11 下午3:50:37 $
* $Id$
*/

class Action
{
    /**
     * 订单列表
     */
    public function __call($action = '', $param = array())
    {
        checkLogin(get_url());

        $page_no = Request::getParam('page_no', 1);
        $refund_status  = Request::getParam('refund_status', 0);
        service_helper::update_view_status(3);

        if (is_mobile()) {
            $service_list = _widget('service')->get_service_list(array('page_no'=>$page_no, 'type'=>3));

            Response::assign('service_list', $service_list);

            if (Request::isAjax()) {
                Response::assign('is_ajax', 1);
            }
        }
        
        Response::assign('page_no', $page_no);
        Response::assign('refund_status', $refund_status);

        display_template('repair.html');
    }
}
?>