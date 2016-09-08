<?php
/**
 *
 * author: xiaolin
 * date: 2016-09-05
 */
class invoice_config
{
    public static $status = array(
        '0' => '待审核',
        '1' => '已审待开',
        '2' => '驳回',
        '3' => '已开待邮寄',
        '4' => '完成',
        /*'5' => '删除'*/
    );

    public static $invoice_type = array(
        '0' => '增值税普通发票',
        '1' => '增值税专用发票'
    );
}
