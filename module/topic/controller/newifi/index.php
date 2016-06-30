<?php

/**
* alltosun.com newifi专题 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 吴松键 (wusj@alltosun.com) $
* $Date: 2015-01-27 上午10:50:12 $
* $Id$
*/

class Action
{
    /**
     * 专题首页
     */
    public function __call($action = '', $param = array())
    {
        if(is_ie678() && !Cookie::get('browser_update_notice')){
            header('Content-Type:text/html; charset=utf-8');
            Response::display('browser.html');
            Response::flush();
            exit;
        }

        if ($action == 'function') {
            display_template('newifi/function.html');
        } elseif ($action == 'design') {
            // if (is_mobile()) {
            //     Response::display('newifi/m/design.html');
            //     Response::flush();
            //     exit;
            // }

            // Response::display('newifi/design.html');
            display_template('newifi/design.html');
        } elseif ($action == 'software') {
            display_template('newifi/software.html');
        } elseif ($action == 'performance') {
            display_template('newifi/performance.html');
        } elseif ($action == 'parameter') {
            display_template('newifi/parameter.html');
        } else {
            $v = Request::Get('v', 0);
            Response::assign('v', $v);
            display_template('newifi/responsive.html');
        }
    }
}
?>