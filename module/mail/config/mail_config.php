<?php
/**
 * alltosun.com 邮件配置文件 sms_config.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 张元昊 (zhangyh@alltosun.com) $
 * $Date: 2015-03-22 15:50:19 $
 * $Id$
*/

class mail_config
{
	/**
     * 发邮件的账户列表
     */
    public static $mall_account_list = array(
                    // array(
                    //                 'email'     => 'hddpm01@163.com',
                    //                 'password'  => 'hudongdapingmu07',
                    //                 'smtp_host' => 'smtp.163.com'
                    // ),
                    // array(
                    //                 'email'    => 'hddpm02@163.com',
                    //                 'password' => 'hudongdapingmu07',
                    //                 'smtp_host' => 'smtp.163.com'
                    // ),
                    // array(
                    //                 'email'    => 'hddpm03@163.com',
                    //                 'password' => 'hudongdapingmu07',
                    //                 'smtp_host' => 'smtp.163.com'
                    // ),
            array(
                    'email'     => 'lenovonbd1@163.com',
                    'password'  => 'mgoqiglqfpdwbzzp',
                    'smtp_host' => 'smtp.163.com'
            ),
            array(
                    'email'     => 'lenovo_nbd01@163.com',
                    'password'  => 'xxlkosivmjopmivc',
                    'smtp_host' => 'smtp.163.com'
            ),
            array(
                    'email'    => 'lenovo_nbd02@163.com',
                    'password' => 'wcoipqqjxsnpgrlm',
                    'smtp_host' => 'smtp.163.com'
            )
//             array(
//                     'email'    => 'lenovo_nbd03@163.com',
//                     'password' => 'lenovo_nbd',
//                     'smtp_host' => 'smtp.163.com'
//             ),
//             array(
//                     'email'    => 'lenovo_nbd04@163.com',
//                     'password' => 'lenovo_nbd',
//                     'smtp_host' => 'smtp.163.com'
//             ),
//             array(
//                     'email'    => 'lenovo_nbd05@163.com',
//                     'password' => 'lenovo_nbd',
//                     'smtp_host' => 'smtp.163.com'
//             ),
//             array(
//                     'email'    => 'lenovo_nbd06@163.com',
//                     'password' => 'lenovo_nbd',
//                     'smtp_host' => 'smtp.163.com'
//             ),
//             array(
//                     'email'    => 'lenovo_nbd08@163.com',
//                     'password' => 'lenovo_nbd',
//                     'smtp_host' => 'smtp.163.com'
//             ),
//             array(
//                     'email'    => 'lenovo_nbd09@163.com',
//                     'password' => 'lenovo_nbd',
//                     'smtp_host' => 'smtp.163.com'
//             ),
            // array(
            //         'email'    => 'lenovo_nbd10@163.com',
            //         'password' => 'sgmwhxranvrivrfy',
            //         'smtp_host' => 'smtp.163.com'
            // ),
            // array(
            //         'email'    => 'lenovo_nbd11@163.com',
            //         'password' => 'lenovo_nbd',
            //         'smtp_host' => 'smtp.163.com'
            // ),
            // array(
            //         'email'    => 'lenovo_nbd12@163.com',
            //         'password' => 'lenovo_nbd',
            //         'smtp_host' => 'smtp.163.com'
            // ),

            // array(
            //             'email'    => 'no_reply@newbd.com',
            //             'password' => 'lenovo2015325',
            //             'smtp_host' => 'smtp.163.com'
            //     ),
            // array(
            //             'email'    => 'no_reply2@newbd.com',
            //             'password' => 'lenovo2015325',
            //             'smtp_host' => 'smtp.163.com'
            //     ),
            // array(
            //             'email'    => 'no_reply3@newbd.com',
            //             'password' => 'lenovo2015325',
            //             'smtp_host' => 'smtp.163.com'
            //     ),


    );

    //激活邮件失效时间
    public static $mail_time = '86400';


    //邮件发送类型
    public static $send_mail_type = array(
        'register', //注册
        'getback', //找回密码
        'perfect', //完善信息
        'check' ,  //普通验证
        'edit',  //修改邮箱
        'shipments', // 发货通知
        'cancellation_order',
        'return_goods_success',
        'return_goods_error',
        'refund_msg',
        'refund_success',
        'refund_msg_admin'
    );

    //邮件发送内容定义
    public static $send_mail_content = array(
                    'register' => array(
                                'title' => '【联想NBD】邮件激活',
                                //'content' => '您在联想NBD商城（www.newbd.com）用此邮箱注册了帐号，请点击下面链接进行验证您的邮箱，如果没有以上操作，请忽略此邮件！',
                                'errorCallBack' => 'user/setting',
                                'successCallBack' => 'user/setting'
                    ),
                    'getback' => array(
                                'title' => '【联想NBD】找回密码',
                                //'content' => '您在联想NBD商城（www.newbd.com）用此邮箱进行了找回密码错误，请点击下面链接进行验证您的邮箱，如果没有以上操作，请忽略此邮件！',
                                'errorCallBack' => 'user/getback/get_back',
                                'successCallBack' => 'user/getback/set_newpass'
                    ),
                    'perfect' => array(
                                'title' => '【联想NBD】绑定邮箱',
                                //'content' => '您在联想NBD商城（www.newbd.com）用此邮箱绑定了帐号，请点击下面链接进行验证您的邮箱，如果没有以上操作，请忽略此邮件！',
                                'errorCallBack' => 'user/setting/account_safety',
                                'successCallBack' => 'user/setting'
                    ),
                    'edit' => array(
                                'title' => '【联想NBD】邮箱修改',
                                //'content' => '这是联想NBD商城（www.newbd.com）给您发送的一封验证邮件，请点击下面链接进行验证您的邮箱，如果没有以上操作，请忽略此邮件！',
                                'errorCallBack' => 'user/setting/account_safety',
                                'successCallBack' => 'user/setting/account_safety'
                    ),
                    'check' => array(
                                'title' => '【联想NBD】修改验证',
                                //'content' => '这是联想NBD商城（www.newbd.com）给您发送的一封验证邮件，请点击下面链接进行验证您的邮箱，如果没有以上操作，请忽略此邮件！',
                                'errorCallBack' => 'user/setting/account_safety',
                                'successCallBack' => 'user/setting/edit_account?edit_type=edit_email'
                    ),
                    'shipments'            => array('title' => '【联想NBD】发货通知'),
                    'cancellation_order'   => array('title' => '【联想NBD】订单取消通知'),
                    'return_goods_success' => array('title' => '【联想NBD】退换货通知'),
                    'return_goods_error'   => array('title' => '【联想NBD】退换货通知'),
                    'refund_msg'           => array('title' => '【联想NBD】退款通知'),
                    'refund_success'       => array('title' => '【联想NBD】退款成功通知'),
                    'refund_msg_admin'     => array(
                                'title' => '【联想NBD】，有一笔退款急需处理',
                                'content' => '【联想NBD】商城有一笔退款急需您的处理'
                    )
                );
}