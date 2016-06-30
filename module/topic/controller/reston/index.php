<?php
/**
 * alltosun.com reston专题页 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 张元昊 (zhangyh@alltosun.com) $
 * $Date: 2015-3-8 下午7:50:02 $
 * $Id$
*/

class Action {

    public function __construct()
    {
        if(is_ie678() && !Cookie::get('browser_update_notice')){
            header('Content-Type:text/html; charset=utf-8');
            Response::display('browser.html');
            Response::flush();
            exit;
        }
        //判断顶部导航是否高亮
        Response::assign('top_nav_curr', 'reston');
    }

    //概述
    public function __call($action = '', $param = array())
    {
        Response::assign('sub_nav_curr', 'index');
        display_template('reston/index.html');
    }

    //功能
    public function functional()
    {
        Response::assign('sub_nav_curr', 'functional');
        display_template('reston/functional.html');
    }

    //设计
    public function design()
    {
        Response::assign('sub_nav_curr', 'design');
        display_template('reston/design.html');
    }

    //参数
    public function params()
    {
        Response::assign('sub_nav_curr', 'params');
        display_template('reston/params.html');
    }
    //软件
    public function app()
    {
        Response::assign('sub_nav_curr', 'app');
        display_template('reston/app.html');
    }
}
?>