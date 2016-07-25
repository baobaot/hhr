<?php

/**
 * alltosun.com 商品控制器 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: xdq (wusj@alltosun.com) $
 * $Date: 2016-8-8 下午12:36:18 $
 * $Id$
 */

class Action
{
   
    /**
     * 显示列表
     */
    public function index()
    {

        Response::display('admin/check.html');
        $status        = Request::getParam('status', 0);
        $user_id   = Request::getParam('user_id', 0);


        $list = _model('topic_fengshen')->getList( array('status'=> $status));

        foreach ($list as $k=>$v) {

            $user_info = user_helper::get_user_info( $v['parent_id']);

            $store_info = _model('store')->getList( array('id'=> $v['store_id']));
            $store_info = $store_info[0];

            $v['store_name'] = $store_info['title'].$store_info['title_branch'];
            $v['real_name'] = $user_info['realname'];
        }


        Response::assign('list', $list);
        Response::display('admin/check.html');

    }


}
?>
