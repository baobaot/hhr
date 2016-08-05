<?php

class bbcoin_config
{
    // 进货
    const RES_TYPE_PURCHASE = 2;

    // 白条支付自动返还
    const RES_TYPE_IOUS_RETURN = 10;

    // 取消订单返还
    const RES_TYPE_CANCEL_ORDER_SENDBACK = 11;

    // 兑换
    const RES_TYPE_EXCHANGE = 12;

    // 终端进货支付至经销商
    const RES_TYPE_CONFIRM_ORDER_SEND_DEALER = 13;
}