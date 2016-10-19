<?php

/**
 *
 */
class order_config
{

    // 合伙人订单状态
    public static $dealer_progress = array(
        '1' => '待收款',
        '3' => '等待配送',
        '5' => '配送中',
        '10' => '配送完成',
        // 新流程
        '15' => '订单取消',

        '20' => '待扣款',
        '30' => '待确认',
        '41' => '待打印',
        '42' => '已打印',
        '50' => '待发货',
        '51' => '已发货',
        '52' => '配送中',
        '60' => '配送完成',
    );

    const DEALER_WAIT_PAY_OLD = 1;
    const DEALER_WAIT_SEND_OLD = 3;
    const DEALER_SENDING_OLD = 5;
    const DEALER_DONE_OLD = 10;

    // 合伙人订单类型掩码
    const DEALER_CANCEL = 15; //'取消'
    const DEALER_WAIT_PAY = 20; //'待扣款'
    const DEALER_WAIT_CONFIRM = 30; //'待确认'
    const DEALER_WAIT_PRINT = 41; //'待打印'
    const DEALER_HAD_PRINT = 42; //'已打印'
    const DEALER_WAIT_SEND = 50; //'待发货'
    const DEALER_HAD_SEND = 51; //'已发货(未填送货单号)'
    const DEALER_SENDING = 52; //'配送中(已填送货单号)'
    const DEALER_DONE = 60; //'配送完成'

    // 合伙人订单操作定义
    public static $dealer_order_action = array(
        '1' => '创建订单',
        '10' => '订单扣款',
        '20' => '附加赠品',
        '30' => '确认订单',
        '40' => '打印订单',
        '41' => '再次打印订单',
        '50' => '仓库备货',
        '60' => '发送物流',
        '70' => '填写快递单号',
        '80' => '确认收货',
    );

    // 合伙人订单操作掩码
    const DEALER_ACTION_CREATE = 1; // 创建订单
    const DEALER_ACTION_MINUS = 10; // 确认扣款
    const DEALER_ACTION_ADD_GOODS = 20; // 添加备注(赠品)
    const DEALER_ACTION_CONFIRM = 30; // 确认订单
    const DEALER_ACTION_PRINT = 40; // 打印订单
    const DEALER_ACTION_PREPARE = 50; // 备货完毕
    const DEALER_ACTION_SEND = 60; // 发货
    const DEALER_ACTION_FILL_DELIVERY = 70; // 填写订单号
    const DEALER_ACTION_DONE = 80; // 到货完结

    // 门店订单状态
    public static $store_progress = array(
        '1' => '未处理',
        '3' => '等待配送',
        '5' => '配送中',
        '10' => '配送完成',
        '15' => '订单取消',
    );

    //BTCP 订单状态
    public static $erp_order_status = array(
        '0' => '暂未处理',   //BTCP不抛送此状态
        '5' => '生成计划',
        '10' => '已打印',
        '15' => '已交接',
    );

    // 发票类型
    public static $invoice_type = array(
        '1' => '电子发票',
        '2' => '增值税普通发票',
    );

    // 配送时间
    public static $deliver_type = array(
        '1' => '送货上门',
    );

    public static $pay_type = array(
        '1' => '上门收款',
        '5' => '微信支付',
        '10' => '支付宝支付',
        '15' => '银联在线',
    );

    /**
     * 所有支付方式列表
     * @var unknown
     */
    public static $pay_type_list = array(
        '1' => '货到付款',
        '2' => '在线支付',
        '3' => '打白条',
    );

    /**
     * 允许的支付方式
     * @var unknown
     */
    public static $allow_pay_type_list = array(
        '1' => '货到付款',
        '2' => '在线支付',
        '3' => '打白条',
    );

    /**
     * 允许显示的支付方式
     * @var unknown
     */
    public static $allow_show_pay_type_list = array(
        '1' => '货到付款',
        '2' => '在线支付',
        '3' => '打白条'
    );


    public static $order_type = array(
        '1' => '总部订单',
        '5' => '合伙人订单'
    );

    // 设置经销商多少箱商品起订
    public static $dealers_trade_order_limit = array(
        'min' => '1',
        'max' => '9999'
    );

    /**
     * 送货审核单状态
     * 限定: 赊账用户
     * @var array
     */
    public static $delivery_status = array(
        '0' => '送货单未传',
        '1' => '送货单待审',
        '5' => '送货单预审完毕',
        '2' => '送货单已审待收款', // 等待回款
        '3' => '送货单驳回',
        '4' => '送货单已审已收款', // 确认已回款
    );

    /**
     * 下单奖励
     * @var array
     */
    public static $reward = array(
        'bulk_bbcoin' => 5
    );

    public static $delegation_type = array(
        '0' => '未知的',
        '1' => '指定合伙人',
        '2' => '指定门店',
    );
}

?>