<?php
/**
 * alltosun.com 测试文件 test.php
 * ============================================================================
 * 版权所有 (C) 2009-2012 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 李维 (liw@alltosun.com) $
 * $Date: 2013-1-22 下午5:33:33 $
 * $Id$
*/

class Action
{
    public function __call($action = '', $param = array())
    {
        Response::display('test.html');
    }

    public function test_iframe()
    {
        Response::display('test_iframe1.html');
    }

    public function parse()
    {
        echo '[高兴]sdfadd[悲伤]dfd
                 adf[吖吖d]';
        echo '<br />';
        echo '<br />';
         exit(_widget('emotion')->parse('[高兴]sdfadd[悲伤]dfd
                 adf[吖吖d]'));
    }
}
?>