<?php

/**
 * Created by PhpStorm.
 * User: Pjan
 * Date: 16/7/12
 * Time: 下午5:00
 */
class user_money_config
{
    // 进货
    const RES_TYPE_PURCHASE = 2;

    // 白条支付自动返还
    const RES_TYPE_IOUS_RETURN = 10;

    // 取消订单返还
    const RES_TYPE_CANCEL_ORDER_SENDBACK = 11;

    // 涉及相关钱的类型
    public static $money_type = array(
        '0' => '余额',
        '1' => '押金',
        '2' => '保证金',
    );
}