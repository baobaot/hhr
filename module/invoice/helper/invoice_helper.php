<?php

/**
 * 发票辅助方法
 * User: xiaolin
 * Date: 16/8/31
 * Time: 上午10:51
 */
class invoice_helper
{
    /**
     * 根据发票的ID获取订单的数量
     * @author xiaolin
     * @date   2016-08-31
     * @return int
     */
    public static function get_order_total_by_invoiceId($invoice_id) {
        return _model('invoice_relation')->getTotal(array(
            'invoice_id' => $invoice_id,
            'status' => 1
        ));
    }
}