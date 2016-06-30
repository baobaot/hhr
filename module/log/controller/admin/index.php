<?php
/**
 * alltosun.com  index.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 李维 (liw@alltosun.com) $
 * $Date: 2014-11-26 下午3:21:09 $
 * $Id$
*/

class Action
{
    /**
     * 展示某个资源的log
     */
    public function show()
    {
        $res_name = AnFilter::filter_string(trim(Request::Get('res_name', '')));
        $res_id   = Request::Get('res_id', 0);

        if(!$res_name || !$res_id) {
            return "查看日志的资源参数不正确";
        }
        // 读文件
        $log_list = log_observer::generate_log($res_name, $res_id);

        if(Request::isAjax()) {
            return array(
                            'info'     => 'ok',
                            'log_list' => $log_list
            );
        }

        // @todo 展示一个模板
        Response::assign('log_list', array_reverse($log_list));
        Response::display('admin/log_detail.html');
    }

    public function test()
    {
        log_helper::create_pay_log(1, array(
            'order_id'=>1,
            'aa' => 'bbb'
        ));
    }
}
?>