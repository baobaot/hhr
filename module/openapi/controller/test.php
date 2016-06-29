<?php

/**
* alltosun.com  test.php for newbd
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* Author: 吴松键 (wusj@alltosun.com)
* Date: 15/1/20 下午5:03
*/

class Action
{
    public function index()
    {
        $order_id = Request::getParam('order_id', 0);
        if (!$order_id) {
            return '请选择需要支付的订单';
        }

        $info = array(
            'pay_time' => date('Y-m-d H:i:s', time()),
            'progress' => 10
        );

        $update = _model('order')->update(array('id'=>$order_id), $info);

        if ($update) {
            return array('支付成功', 'success', AnUrl('order'));
        } else {
            return array('支付失败', 'success', AnUrl('order'));
        }
    }
}