<?php

/**
* alltosun.com 收藏控制器 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 吴松键 (wusj@alltosun.com) $
* $Date: 2014-9-16 上午10:02:44 $
* $Id$
*/

class Action
{
    private $user_id;

    public function __construct()
    {
        $this->user_id = user_helper::get_user_id();
        if (!$this->user_id) {
            Response::redirect(AnUrl('user/login'));
        }
    }

    public function __call($action = '', $param = array())
    {
        Response::display('fav.html');
    }
}
?>