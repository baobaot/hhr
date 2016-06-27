<?php
/**
 * alltosun.com x330专题页 index.php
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
		//判断顶部导航是否高亮
		Response::assign('top_nav_curr', 'x330');
	}

    public function __call($action = '', $param = array())
    {
        $preferential = Request::Get('preferential', 0);
        
        Response::assign('preferential', $preferential);
        display_template('x330/index.html');
    	// if(is_mobile()) {
    	// 	Response::display('x330/m/index.html');
    	// } else {
    	// 	Response::display('x330/index.html');
    	// }
    }
}
?>