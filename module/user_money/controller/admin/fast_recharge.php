<?php

class action
{
    /**
     * 快速充值
     */
    public function index() {
        $RES_TYPE = _model('user_money_type')->getList(array(
            'id' => array(
                user_money_config::RES_TYPE_DEALER_RECHARGE,
                user_money_config::RES_TYPE_DEVICE_BIND_RETURN,
            )
        ));
        Response::assign('RES_TYPE', $RES_TYPE);
        Response::display('admin/fast_recharge.html');
    }
}

?>