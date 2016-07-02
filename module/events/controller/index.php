<?php

/**
* alltosun.com 活动控制器 inde.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 吴松键 (wusj@alltosun.com) $
* $Date: 2014-9-15 下午2:52:28 $
* $Id$
*/

class Action
{
    public function __call($action = '', $param =array())
    {

    }

    public function purifier()
    {
        if(ONDEV) {
            Response::assign('x330_goods_id', 32);
            Response::assign('x360_goods_id', 31);
        } else {
             Response::assign('x330_goods_id', 11);
             Response::assign('x360_goods_id', 12);
        }

        display_template('purifier.html');
    }

    public function mengqibi()
    {
        display_template('mengqibi.html');
    }
}
?>