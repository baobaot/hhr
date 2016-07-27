<?php
/**
 * Created by PhpStorm.
 * User: Pjan
 * Date: 16/7/12
 * Time: 下午5:00
 */

class user_money_config
{
    /**
     * 管理员
     */
//    const ADMIN = 1;

    // 涉及相关钱的类型
    public static $money_type = array(
        '0' => '余额',
        '1' => '押金',
        '2' => '保证金',
    );
}