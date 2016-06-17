<?php
/**
 * alltosun.com 首页控制器 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 张元昊 (zhangyh@alltosun.com) $
 * $Date: 2014-11-5 上午10:55:39 $
 * $Id$
*/

class Action
{
    // 首页
    public function __call($action = '', $params = array())
    {
        if (false !== stripos($_SERVER['HTTP_HOST'], 'order.baobaot.com')) {
            Response::redirect('http://app.baobaot.com/order/m/search_order.html');
            //Response::redirect('http://app.baobaot.com/order/m');
            Response::flush();
        } else if (false !== stripos($_SERVER['HTTP_HOST'], '123.baobaot.com')) {
            Response::redirect('http://app.baobaot.com/download');
            Response::flush();
        }
        exit('禁止访问');
    }
}
?>