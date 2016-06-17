<?php
/**
 * alltosun.com  test.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2015-12-28 上午11:16:03 $
 * $Id$
 */

class Action
{
    public function test_cookie()
    {
       an_dump($_COOKIE);
       an_dump(user_helper::get_user_id());
       an_dump($_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);

       $url = AnUrl('message_center/test/test_cookie2');
       echo '<a href="'.$url.'">test</a>';
    }

    public function test_cookie2()
    {
        an_dump($_COOKIE);
        an_dump(user_helper::get_user_id());
        an_dump($_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
    }
}
?>