<?php
/**
 * alltosun.com  api.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2016-3-20 下午4:18:43 $
 * $Id$
 */

class Action
{
    public function __call($action = '', $params = array())
    {
        $token   = an_request('token',  '', 'post');
        $content = an_request('content', '', 'post');
        $type    = an_request('type', '', 'post');
        $src     = an_request('src', '', 'post');


        if ($token != 'ZWKwDihYevYn7bmPoKwqtAUupjPmKsa6') {
             echo json_encode(array('result' => 'token fail'));
             exit;
        }

        if (!$content) {
            echo json_encode(array('result' => 'content is empty fail'));
            exit;
        }

        $result = syslog_helper::save_log($content, $type, $src);
        echo json_encode(array('info'=>'ok', 'msg' => $result));
        exit;
    }
}