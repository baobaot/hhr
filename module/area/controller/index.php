<?php

/**
* alltosun.com 地区控制器 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 高昂 (gaoa@alltosun.com) $
* $Date: 2014-9-4 上午9:22:02 $
* $Id$
*/

class Action
{
    public function test()
    {
        $area_list = _widget('area')->get_area_list();
        echo '<pre>';   
        print_r($area_list);
        echo '</pre>';

        Response::assign('area_list', $area_list);
        Response::display('test/area_list.html');
    }

}
?>