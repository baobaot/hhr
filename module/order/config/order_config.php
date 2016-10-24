<?php

/**
 * alltosun.com 订单配置 order_config.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 李维 (liw@alltosun.com) $
 * $Date: 2014-11-13 下午3:20:36 $
 * $Id$
 */
class order_config
{
    // 合伙人订单状态
    public static $progress = array(
        '1' => '待收款',
        '3' => '等待配送',
        '5' => '配送中',
        '10' => '配送完成',
        '15' => '订单取消',
    );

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

    /**
     * 订单Excel导出字段
     * @var array
     */
    public static $order_export_column = array(
        'order_id' => '订单编号',
        'id' => '序号',
        'order_time' => '下单时间',
        'order_status' => '订单状态',
        'order_type' => '订单类型',
        'goods_name' => '商品名称',
        'cup_type' => '杯型',
        'exchange_amount' => '兑换数量',
        'exchange_total_price' => '兑换总价格',
        'amount' => '数量',
        'total_price' => '总价格',
        'total_amount' => '总数量',
        'order_price' => '订单总价格',
        'order_pay_price' => '实际支付价格',
        'order_pay_type' => '支付方式',
        'order_pay_time' => '支付时间',
        'partner_name' => '合伙人姓名',
        'partner_phone' => '合伙人电话',
        'store_name' => '店铺名称',
        // 'store_type' => '店铺类型',
        'store_addr' => '店铺地址',
        'store_owner' => '掌柜信息',
        'receiver' => '收货人信息',
        'order_delivery_status' => '送货单状态',
    );
}

?>
