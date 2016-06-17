<?php
/**
 * alltosun.com  test_oss.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2016-1-6 上午10:39:34 $
 * $Id$
 */

class Action
{
    public function index()
    {
        $object = mt_rand(0, 1000).'.png';
        $file = '/data/svn_data/outsourcing2014/web/baobaotang/web/static/upload/2016/01/04/14518992971048.png';
        $img_path = aliysso_helper::upload_file($object, $file);
        echo aliysso_helper::_image($img_path, 'small');
    }
}