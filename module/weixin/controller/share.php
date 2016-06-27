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
 * $Date: 2015-1-21 上午10:28:12 $
 * $Id$
 */

require MODULE_PATH.'/weixin/helper/wxsdk.php';
class Action
{
    public function __call($action = '', $params = array())
    {
        $url = an_request('url', '');
        $sign_info = wxsdk::getSignPackage($url);
        $data = json_encode($sign_info);
        echo "jsonpFunc($data)";
        exit;
    }
}
?>