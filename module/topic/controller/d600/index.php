<?php
/**
 * alltosun.com d600专题页 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 张元昊 (zhangyh@alltosun.com) $
 * $Date: 2015-3-4 下午7:50:02 $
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
        $user_d_from = Request::Get('from', '');
		//判断顶部导航是否高亮
		Response::assign('top_nav_curr', 'd600');
        Response::assign('user_d_from', $user_d_from);
	}
    //概述
    public function __call($action = '', $param = array())
    {
        Response::assign('top_nav_select', 'index');
		display_template('d600/index.html');
    }

    //特性
    public function character()
    {
        Response::assign('top_nav_select', 'character');
        display_template('d600/character.html');
    }

    //智能
    public function capacity()
    {
        Response::assign('top_nav_select', 'capacity');
        display_template('d600/capacity.html');
    }

    //技术规格
    public function standard()
    {
        Response::assign('top_nav_select', 'standard');
        display_template('d600/standard.html');
    }
}
?>