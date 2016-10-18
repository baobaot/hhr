<?php
/**
 * alltosun.com 用户配置文件 user_config.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 张元昊 (zhangyh@alltosun.com) $
 * $Date: 2014-11-5 下午5:57:45 $
 * $Id$
*/

class user_config
{
    /**
     * 管理员
     */
    const ADMIN = 1;

    /**
     * 合伙人
     */
    const AGENCY = 5;

    /**
     * 财务管理
     */
    const FINANCIAL_MANAGEMENT = 7;

    /**
     * 合伙人的市场人员
     */
    const MARKETING = 10;

    /**
     * 店铺的店长
     */
    const STORE_OWNER = 15;

    /**
     * 分店店长
     */
    const STORE_MANAGER = 20;

    /**
     * 助理
     * 以合伙人为维度管理合伙人和合伙人订单,合伙人下面终端订单
     */
    const ASSISTANT = 21;

    /**
     * 综合业务部
     * 以地区为维度管理合伙人,终端,合伙人订单,终端订单
     */
    const MULTIPLE_DIVISION = 24;

    /**
     * 运营人员
     */
    const OPERATOR = 22;

    /**
     * 总监
     */
    const DIRECTOR = 32;

    /**
     * 大区经理
     * @var unknown_type
     */
    const AREA_MANAGER = 33;

    /**
     * 影院销售
     * @var unknown_type
     */
    const CINEMA_ASSISTANT = 34;
    /**
     * 院线管理员
     * @var unknown_type
     */
    const CINEMA_MANAGER = 35;
    /**
     * 影投管理员
     * @var unknown_type
     */
    const CINEMA_INVESTMENT_MANAGER = 36;

    /**
     * 影投管理员
     * @var unknown_type
     */
    const CINEMA_INVESTMENT_MANAGER = 36;

    /**
     * 散装事业部
     */
    const BULK_DIVISION  = 100;

    /**
     * 影院事业部
     */
    const CINEMA_DIVISION = 101;

    // 事业部
    public static $division_arr = array(
                '100' => '散装事业部',
                '101' => '影院事业部',
                '102' => '第五事业部',
                '103' => '商超事业部',
            );


    // 用户role等级
    public static $role_arr = array(
                                '1'   => '管理员',
                                '5'   => '合伙人',
                                '7'   => '财务',
                                '10'  => '市场人员',
                                '15'  => '终端总店用户',
                                '20'  => '终端分店用户',
//                                '21'  => '助理',
                                '22'  => '运营人员',
                                '24'  => '综合业务人员',
                                '32'  => '总监',
                                '33'  => '大区经理',
                                '34'  => '影院销售',
                                '35'  => '院线管理员',
                                '36'  => '影投管理员',
                                );

    // 银行类型
    public static $bank_type = array(
                                '1' => '中国银行',
                                '2' => '工商银行',
                                '3' => '民生银行',
                                '4' => '招商银行'
        );

    //用户性别定义
    public static $user_gender_type = array('0' => '女', '1' => '男', '2' => '未知');

    /**
     * 需要过滤掉的测试合伙人用户手机号
     */
    public static $test_user_mobile = array(
        '18844100485',
        '18888888888',
        '15210710725',
        '18077338031',
        '13471268818',
        '18844100000',
        '18844100001',
        '18077338050'
    );
}