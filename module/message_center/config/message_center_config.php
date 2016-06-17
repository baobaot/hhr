<?php

/**
* alltosun.com  message_center_config.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* Author: 高昂 (gaoa@alltosun.com)
* Date: 15/2/4 上午10:30
*/

class message_center_config
{
    
    /**
    * 消息分类
    */
    public static $res_name_list = array(
            "event"   => "活动",
            "score"   => "积分",
            "group"   => "核销",
            "notice"  => "公告",
            "arrival" => "到货"
        );
    // @TODO 消息发送的范围
    public static $range = array(

        );




    /**
    * AppKey 和 Master Secret
    */
    public static $vocher = array(
            "dealer_and_market" => array(
                    "app_key"       => "cdde3568534b857ef31fee2a",
                    "master_secret" => "7f8c092e783f4abbce241871"
                ),

            "store" => array(
                    "app_key"       => "388906e0814712fc85d18c33",
                    "master_secret" => "a539af9f09f79b45ff59d0f6"
                )

        );

    // 推送模板
    public static $push_template = array(
                //  获取新密码（商家,市场人员,合伙人） 
            'register' => array(
    	            'res_name'     => 'register',
//     	            'res_name'     => 'SMS_4960530',
//                     'title' => '{store_name}您的账号：{user_name} 新密码为：{code} 欢迎使用抱抱堂门店管理系统。 '
                    'title' => '您的新密码为：{code} 欢迎使用抱抱堂门店管理系统。'
                ),            
            // 您的新密码为：{code} 欢迎使用抱抱堂门店管理系统。  ,
            
            // new_new  分店商家获取验证码（商家） 
            'store_change_password' => array(
                    'res_name'     => 'store_change_password',
                    'title' => '{store_name}您的账号{user_name}请求的验证码为：{code} 输入验证码后将下发新密码。'
            ),
            //  【商家名】您的账号【账号】请求的验证码为：123456 输入验证码后将下发新密码。 
        
            // new_new  分店商家获取新密码（商家） 
            'store_register' => array(
                    'res_name'     => 'store_register',
                    'title' => '{store_name}您的账号{user_name}新密码为：{code} 欢迎使用抱抱堂门店管理系统。'
            ),
            //  【商家名】您的账号【账号】新密码为：123456 欢迎使用抱抱堂门店管理系统。 
            
            //  获取验证码（商家） 
            'change_password' => array(
                    'res_name'     => 'change_password',
                    'title' => '您的验证码为：{code} 输入验证码后将下发新密码。',
                ),
            //  【商家名】您的账号【账号】请求的验证码为： 输入验证码后将下发新密码。 ,
            
            //  区域合伙人自己签的商户向区域合伙人进货（商户） ok  市场人员签的商户向区域合伙人进货（商家） 
            'store_stock_store' => array(
                    'res_name'     => 'store_stock_store',
                    'title' => '{store_name}店主您好，您的订单：{order_id}，正在等待配货，请耐心等候。配送前将会短信通知，紧急需求请联系 {dealer_name} {phone_num}',
                ),
            // 【商家名】店主您好，您的订单：【订单号】，正在等待配货，请耐心等候。配送前将会短信通知，紧急需求请联系 【区域合伙人名】【区域合伙人手机】 
            
            // 商户向区域合伙人进货-区域合伙人确认处理（商户） ok
            'store_stock_dealer_confirm_store' => array(
                    'res_name'     => 'store_stock_dealer_confirm_store',
                    'title' => '{store_name}店主您好，您的订单：{order_id}，{name}已经开始送货，正在前往门店，如有疑问请联系：{phone_num}。',
            ),
            //  【商家名】店主您好，您的订单：【订单号】，【区域合伙人名】已经开始送货，正在前往门店，如有疑问请联系：【区域合伙人手机】。 
            
            // 经销商进货(发给经销商) new
            'dealer_stock_dealer' => array(
                    'res_name'     => 'dealer_stock_dealer',
                    'title' => '经销商您好，您的订单：{order_id}，正在等待总部确认，请耐心等候。配送前将会跟您电话确认，谢谢。',
                ),
            // 'SMS_4421160' => '经销商您好，您的订单：{order_id}，正在等待总部确认，请耐心等候。配送前将会跟您电话确认，谢谢。',
            
            // 经销商进货(总部确认之后,发给经销商2) new
            'dealer_stock_confirmed_dealer' => array(
                    'res_name'     => 'dealer_stock_confirmed_dealer',
                    'title' => '经销商您好，您的订单：{order_id}，总部已经为您发货，物流为：{express_name}-{express_no}。到货后请在App内确认收货，谢谢。',
                ),
            // 'SMS_4451031' => '经销商您好，您的订单：{order_id}，总部已经为您发货，物流为：{express_name}-{express_no}。到货后请在App内确认收货，谢谢。',
            
            // 商户进货（经销商） 区域合伙人自己签的商户向区域合伙人进货（区域合伙人） ok 市场人员签的商户向区域合伙人进货（区域合伙人） ok
            'store_stock_dealer' => array(
                    'res_name'     => 'store_stock_dealer',
                    'title' => ' 抱抱堂合伙人您好，{store_name}有新的订单{order_id}，正在等待您的处理，请登录客户端配送中心查看并处理。 ',
                ),
            //  抱抱堂合伙人您好，【商家名】有新的订单【订单号】，正在等待您的处理，请登录客户端配送中心查看并处理。 
            
            // 商户进货（告知签约的市场人员）市场人员签的商户向区域合伙人进货（市场人员） ok
            'store_stock_marketing' => array(
                    'res_name'     => 'store_stock_marketing',
                    'title' => '{name}您好，{store_name}有新的订单：{order_id}，正在等待区域合伙人决策配送处理方式、请在24小时内留意是否需要送货的短信及App通知。',
                ),
            //  【市场人员名】您好，【商家名】有新的订单：【订单号】，正在等待区域合伙人决策配送处理方式、请在24小时内留意是否需要送货的短信及App通知。 
            
            // 商户进货 经销商指派给了第三方（告知签约的市场人员）new
            'store_stock_person_marketing' => array(
                    'res_name'     => 'store_stock_person_marketing',
                    'title' => '{marketing_name}您好，{store_name}有新的订单：{order_id}，经销商指派{people_name}替代你完成配送、如有疑问 请联系：{phone_num}。',
                ),
            // 'SMS_4480891' => '{marketing_name}您好，{store_name}有新的订单：{order_id}，经销商指派{people_name}替代你完成配送、如有疑问 请联系：{phone_num}。',
            
            //  商户向区域合伙人进货-区域合伙人撤销订单（商户） ok  商家主动撤销订单（商家） ok  区域合伙人主动撤销订单（商家） ok
            'store_cancel_store' => array(
                    'res_name'     => 'store_cancel_store',
                    'title' => '{store_name}店主您好，您的订单：{order_id}已撤销，您可以重新下单。',
                ),
            // 【商家名】店主您好，您的订单：【订单号】已撤销，您可以重新下单。 
            
            // 商户向区域合伙人进货-商户撤销订单（区域合伙人）  ok  商户向区域合伙人进货-区域合伙人撤销订单（区域合伙人） ok  商家主动撤销订单（区域合伙人） ok  区域合伙人主动撤销订单（区域合伙人） ok 市场人员主动撤销订单（区域合伙人） 
            'dealer_cancel' => array(
                    'res_name'     => 'dealer_cancel',
                    'title' => '抱抱堂合伙人您好，{store_name}的订单：{order_id}已撤销，本单无需配送。',
                ),
            //  抱抱堂合伙人您好，【商家名】的订单：【订单号】已撤销，本单无需配送。 
            
            //  商家主动撤销订单（市场专员） ok  区域合伙人主动撤销订单（市场专员） ok 市场人员主动撤销订单（市场专员） 
            'store_cancel_marketing' => array(
                    'res_name'     => 'store_cancel_marketing',
                    'title' => '{name}小伙伴您好，{store_name}的订单：{order_id}已撤销，本单无需配送。 ',
                ),
            //  【市场人员名】小伙伴您好，【商家名】的订单：【订单号】已撤销，本单无需配送。 
            
            // 选择发货（店主，经销商发货）  商户向区域合伙人进货-区域合伙人确认处理（商户） ok
            'dealer_delivery_store' => array(
                    'res_name'     => 'dealer_delivery_store',
//                     'title' => '{store_name}店主您好，您的订单：{order_id}，经销商已经安排为您送货，如有疑问，请联系经销商的手机号码：{phone_num}。',
                    'title' => '{store_name}店主您好，您的订单：{order_id}，{name}已经开始送货，正在前往门店，如有疑问请联系：{phone_num}。',
                ),
            // 'SMS_4416004' => '{store_name}店主您好，您的订单：{order_id}，经销商已经安排为您送货，如有疑问，请联系经销商的手机号码：{phone_num}。',
            
            //  区域合伙人指派签约商户市场人员处理（商家） ok
            'marketing_delivery_store' => array(
                    'res_name'     => 'marketing_delivery_store',
                    'title' => '{store_name}店主您好，您的订单：{order_id}，抱抱堂 {name}正在为您送货，如有疑问请联系手机号码：{phone_num}。',
                ),
            // 【商家名】店主您好，您的订单：【订单号】，抱抱堂 【市场人员名】正在为您送货，如有疑问请联系手机号码：【市场人员手机号】。 
            // 'SMS_4421161' => '{store_name}店主您好，您的订单：{order_id}，经销商已经安排”市场专员 {name}“为您送货，如有疑问请联系手机号码：{phone_num}。',
            
            // 选择发货（店主经销商安排指定人员发货）  区域合伙人指派给第三方人员（商家） ok
            'person_delivery_store' => array(
                    'res_name'     => 'person_delivery_store',
                    'title' => '{store_name}店主您好，您的订单：{order_id}，抱抱堂已经安排 {name} 为您送货，如有疑问请联系手机号码：{phone_num}。',
                ),
            //  【商家名】店主您好，您的订单：【订单号】，抱抱堂已经安排 【第三方人员名】为您送货，如有疑问请联系手机号码：【第三方人员名号码】。 
            
            //  区域合伙人指派签约商户市场人员处理（市场人员） ok  市场A签的商户区域合伙人指派B处理（市场人员B） ok
            'dealer_assign_marketing_marketing' => array(
                    'res_name'     => 'dealer_assign_marketing_marketing',
                    'title' => '{name}小伙伴您好，{store_name}的订单：{order_id}，区域合伙人已经安排由您送货，请登录客户端查看订单详情并及时处理。',
                ),
            //  【市场人员名】小伙伴您好，【商家名】的订单：【订单号】，区域合伙人已经安排由您送货，请登录客户端查看订单详情并及时处理。 
            
            // 选择发货（指定人员）  区域合伙人指派给第三方人员（第三方人员）  ok
            'person_get_delivery_message_person' => array(
                    'res_name'     => 'person_get_delivery_message_person',
                    'title' => '{name}您好，{store_name}的订单：{order_id}，抱抱堂区域合伙人已经安排由您送货，请访问http://order.baobaot.com 查看订单详情并及时处理。',
                ),
            //  【第三方人员名】您好，【商家名】的订单：【订单号】，抱抱堂区域合伙人已经安排由您送货，请访问http://order.baobaot.com 查看订单详情并及时处理。 
            // 'SMS_4765594' => '{name}您好，因送货需要，{store_name}的订单：{order_id}，经销商{dealer_name}已经安排由您送货，查看订单请访问并输入订单号查询任务具体内容：【H5地址】注意：送货后请务必让商家在其客户端确认收货。',
            
            // 指派指定人员(签约的市场人员)  区域合伙人将市场人员的指派给第三方（市场人员） ok
            'dealer_assign_person_marketing' => array(
                    'res_name'     => 'dealer_assign_person_marketing',
                    'title' => '{name}小伙伴您好，{store_name}订单：{order_id}，区域合伙人已经安排“{person_name}”负责送货。请登录客户端查看进展。'
            ),
            //  【市场人员名】小伙伴您好，【商家名】订单：【订单号】，区域合伙人已经安排“【第三方人名】”负责送货。请登录客户端查看进展。 
            // 【市场人员名】小伙伴您好，【商家名】订单：【订单号】，经销商已经安排“【第三方人名】”负责送货。请登录客户端查看进展。 
            
            //  市场人员确认处理（商家） ok
            'store_confirm' => array(
                    'res_name'     => 'store_confirm',
                    'title' => '{store_name}店主您好，您的订单：{order_id}，抱抱堂已经开始送货正在前往门店，如有疑问请联系：{phone_num}。',
                ),
            //  【商家名】店主您好，您的订单：【订单号】，抱抱堂已经开始送货正在前往门店，如有疑问请联系：【市场专员手机号】。 
            
            // 市场人员确认处理（区域合伙人） ok 市场人员B确认处理（区域合伙人） 
            'marketing_confirm_dealer' => array(
                    'res_name'     => 'marketing_confirm_dealer',
                    'title' => '抱抱堂合伙人您好，{store_name}的订单：{order_id}，市场专员已经开始送货正在前往门店，如有疑问请联系：市场专员 {phone_num}。 ',
                ),
            //  抱抱堂合伙人您好，【商家名】的订单：【订单号】，市场专员已经开始送货正在前往门店，如有疑问请联系：市场专员【市场专员手机号】。 
            
            //  市场人员B确认处理（区域合伙人） 
            'marketing_b_confirm_dealer' => array(
                    'res_name'     => 'marketing_b_confirm_dealer',
                    'title' => '抱抱堂合伙人您好，{store_name}的订单：{order_id}，{name}已经开始送货正在前往门店，如有疑问请联系：{phone_num}。'
            ),
            //  抱抱堂合伙人您好，【商家名】的订单：【订单号】，【市场人员B名】已经开始送货正在前往门店，如有疑问请联系：【市场专员B手机号】。 
        
            // new_new(手机号问题) 配送完成（店主） [ 市场人员确认送达（商家） ] ok
            'marketing_confirm_delivery_finished_store' => array(
                    'res_name'     => 'marketing_confirm_delivery_finished_store',
                    'title' => '{store_name}店主您好，您的订单：{order_id}，已经确认到货，如有疑问请联系：{phone_num}',
                ),
            //  【商家名】店主您好，您的订单：【订单号】，已经确认到货，如有疑问请联系：区域【区域合伙人手机号】 
            //  【商家名】店主您好，您的订单：【订单号】，已经确认到货，如有疑问请联系：经销商 【经销商手机号】或市场人员：【市场人员手机号】。 ,
            
            // 商户向区域合伙人进货-区域合伙人确认送达（商户） ok  商家确认送达（商家） 
            'person_confirm_delivery_finished_store' => array(
                    'res_name'     => 'person_confirm_delivery_finished_store',
                    'title' => '{store_name}店主您好，您的订单：{order_id}，已经确认到货，如有疑问请联系：区域合伙人{phone_num}。'
            ),
            // 【商家名】店主您好，您的订单：【订单号】，已经确认到货，如有疑问请联系：区域合伙人【区域合伙人手机】。 
        
            // 市场A签的商户区域合伙人指派B处理（市场人员A） 
            'dealer_assign_marketing_b_marketing' => array(
                    'res_name'     => 'dealer_assign_marketing_b_marketing',
                    'title' => '{a_name}小伙伴您好，{store_name}订单：{order_id}，区域合伙人已经安排”{b_name}“负责送货。请登录客户端查看进展。',
                ),
            // 【市场人员A名】小伙伴您好，【商家名】订单：【订单号】，区域合伙人已经安排”【市场人员B名】“负责送货。请登录客户端查看进展。 
            
            // 市场人员B确认送达（商户）new_new
            'marketing_b_confirm_finish_store' => array(
                    'res_name'     => 'marketing_b_confirm_finish_store',
                    'title' => '{store_name}店主您好，您的订单：{order_id}，{name}已经开始送货正在前往门店，如有疑问请联系：{phone_num}。'
            ),
            
            //  经销商您好，【商家名】的订单：【订单号】，【市场人员B名】已经开始送货正在前往门店，如有疑问请联系：【市场专员B手机号】。 
            
            //  市场人员B确认处理（商户） ok 
            'marketing_b_confirm_store' => array(
                    'res_name'     => 'marketing_b_confirm_store',
                    'title' => '{store_name}店主您好，您的订单：{order_id}，{name}已经开始送货正在前往门店，如有疑问请联系：{phone_num}。'
                ),
            // 【商家名】店主您好，您的订单：【订单号】，【市场人员B名】已经开始送货正在前往门店，如有疑问请联系：【市场专员B手机号】。 
            
            //  商家确认送达（市场人员） ok 商户确认送达（市场人员B） 
            'store_confirm_delivery_finished_marketing' => array(
                    'res_name'     => 'store_confirm_delivery_finished_marketing',
                    'title' => '{name}小伙伴您好，{store_name}的订单：{order_id}，已经由商家确认到货。如需回访请联系：{phone_num}',
                ),
            //  【市场人员名】小伙伴您好，【商家名】的订单：【订单号】，已经由商家确认到货。如需回访请联系：【商家手机号】 
            
            //  市场人员确认送达（区域合伙人） ok  市场人员B确认送达（区域合伙人） 
            'dealer_delivery_finished_dealer' => array(
                    'res_name'     => 'dealer_delivery_finished_dealer',
                    'title' => '抱抱堂合伙人您好，{store_name}订单：{order_id}，已经确认到货，如有疑问请联系市场专员 {marketing_phone_num}。或联系商家：{store_phone_num}',
                ),
            // 抱抱堂合伙人您好，【商家名】订单：【订单号】，已经确认到货，如有疑问请联系市场专员 【市场人员手机号】。或联系商家：【商家手机号】 
            
            // 配送完成（经销商指定人员）
            'person_delivery_finished_dealer' => array(
                    'res_name'     => 'person_delivery_finished_dealer',
                    'title' => '经销商您好，{store_name}订单：{order_id}，已经确认到货，如有疑问请联系：第三方配送人员 {phone_num}。',
                ),
            // 'SMS_4396095' => '经销商您好，{store_name}订单：{order_id}，已经确认到货，如有疑问请联系：第三方配送人员 {phone_num}。',
            
            // 商户向区域合伙人进货-商户确认送达（区域合伙人） ok
            'store_stock_store_confirm_dealer' => array(
                    'res_name'     => 'store_stock_store_confirm_dealer',
                    'title' => '抱抱堂合伙人您好，{store_name}的订单{order_id}，已经确认到货，如有疑问请联系：{phone_num}。',
                ),
            //  抱抱堂合伙人您好，【商家名】的订单【订单号】，已经确认到货，如有疑问请联系：【商家手机号】。 
            
            // new_new 商家确认送达（区域合伙人） (有市场人员) ok 
            'store_stock_store_confirm_dealer_have_marketing' => array(
                    'res_name'     => 'store_stock_store_confirm_dealer_have_marketing',
                    'title' => '抱抱堂合伙人您好，{store_name}订单：{order_id}，已经确认到货，如有疑问请联系市场专员 {marketing_phone_num}。或联系商家：{store_phone_num}'
            ),
            //  抱抱堂合伙人您好，【商家名】订单：【订单号】，已经确认到货，如有疑问请联系市场专员 【市场人员手机号】。或联系商家：【商家手机号】 
            
            // new_new  市场人员签约商家确认送达（区域合伙人） 
            'store_stock_store_confirm_dealer_have_marketing2' => array(
                    'res_name'     => 'store_stock_store_confirm_dealer_have_marketing2',
                    'title' => '抱抱堂合伙人您好，{store_name}的订单：{order_id}，已经由商家确认到货。如需回访请联系：{phone_num}'
            ),
            //  抱抱堂合伙人您好，【商家名】的订单：【订单号】，已经由商家确认到货。如需回访请联系：【商家手机号】 
        
            //  经销商指派签约商户市场人员处理（商家）  区域合伙人指派签约商户市场人员处理（商家） ok
            'dealer_assign_marketing_store' => array(
                    'res_name'     => 'dealer_assign_marketing_store',
//                     'title' => '{store_name}店主您好，您的订单：{order_id}，经销商已经安排“市场专员{name}”为您送货，如有疑问请联系手机号码：{phone_num}。 ',
                    'title' => '{store_name}店主您好，您的订单：{order_id}，抱抱堂 {name}正在为您送货，如有疑问请联系手机号码：{phone_num}。',
                ),
            //  【商家名】店主您好，您的订单：【订单号】，抱抱堂 【市场人员名】正在为您送货，如有疑问请联系手机号码：【市场人员手机号】。 
            //  【商家名】店主您好，您的订单：【订单号】，经销商已经安排“市场专员【市场人员名】”为您送货，如有疑问请联系手机号码：【市场人员手机号】。 
            
            // new_new 市场A签的商户区域合伙人指派B处理（商家）
            'dealer_assign_marketing_b_store' => array(
                    'res_name'     => 'dealer_assign_marketing_b_store',
                    'title' => '{store_name}店主您好，您的订单：{order_id}，抱抱堂已经安排{name}送货，如有疑问请联系手机号码：{phone_num}。'
            ), 
            //  【商家名】店主您好，您的订单：【订单号】，抱抱堂已经安排【市场人员B名】送货，如有疑问请联系手机号码：【市场人员B号码】。 
            
            // 新增市场人员 ok
            'add_marketing' => array(
                    'res_name'     => 'add_marketing',
                    'title' => '{name}欢迎成为抱抱堂市场人员，您的帐号密码为：{user_name}: ，{code}，请到 http://123.baobaot.com 下载客户端并登陆操作。',
                ),
            //  【市场人员名】欢迎成为抱抱堂市场人员，您的帐号密码为：登录帐号: ，密码 ，请到 http://123.baobaot.com 下载客户端并登陆操作。 
            // 'SMS_4421162' => '{name}欢迎成为抱抱堂市场人员，您的帐号密码为：帐号:{user_name}，密码{code}，请到 http://123.baobaot.com 下载客户端并登陆操作。',
            
            // 签约门店（门店） ok
            'store_sign' => array(
                    'res_name'     => 'store_sign',
                    'title' => '{store_name}欢迎成为抱抱堂门店，您的帐号密码为：{user_name}:，{code}，请到 http://123.baobaot.com 下载客户端并登陆操作 ',
                ),
            // 【商家名】欢迎成为抱抱堂门店，您的帐号密码为：登录帐号:，密码，请到 http://123.baobaot.com 下载客户端并登陆操作 
            // 'SMS_4401159' => '{store_name}欢迎成为抱抱堂门店，您的帐号密码为：帐号:{user_name}，密码{code}，请到 http://123.baobaot.com 下载客户端并登陆操作。',
            
            // 市场人员签约门店(发给经销商) ok
            'marketing_sign_dealer' => array(
                    'res_name'     => 'marketing_sign_dealer',
                    'title' => '抱抱堂合伙人您好,您新增一个门店 {store_name}，由:{name} 完成签约,请登录管理端区域管理查看详情。',
                ),
            // 抱抱堂合伙人您好,您新增一个门店【商家名】，由:【市场人员名】完成签约,请登录管理端区域管理查看详情。  
            // 'SMS_4401160' => '经销商您好,您新增一个门店{store_name}，由:{name}完成签约,请登录管理端查看详情。',
            
            // new_new  区域合伙人为商家注册分店账号（区域合伙人） 
            'dealer_sign_dealer'   => array(
                    'res_name'     => 'dealer_sign_dealer',
                    'title' => '抱抱堂合伙人,您新增一个门店{store_name}请登录管理端区域管理查看详情。'
            ),
            //  抱抱堂合伙人,您新增一个门店【商家名】请登录管理端区域管理查看详情。 
        
            // 签约门店(发给市场人员)  new 2种  【市场或经销商人名】 ok
            'sign_store' => array(
                    'res_name'     => 'sign_store',
                    'title' => '{name}你已新签约一个门店{store_name},请登录管理端查看详情，并协助商家安装及了解如何使用商家客户端。',
                ),
            // 【区域合伙人名】你已新签约一个门店【商家名】,请登录管理端查看详情，并协助商家安装及了解如何使用商家客户端。
            // 'SMS_4441149' => '{name},你已新签约一个门店{store_name}，请登录管理端查看详情，并协助商家安装及了解如何使用商家客户端。',
            
            // 新增经销商 ok
            'add_dealer' => array(
                    'res_name'     => 'add_dealer',
                
                    'title' => '{name}欢迎成为抱抱堂合伙人，您的帐号密码为：{user_name} ，{code} ，请到 http://123.baobaot.com 下载客户端并登陆操作。 ',
                ),
            // 【区域合伙人名】欢迎成为抱抱堂合伙人，您的帐号密码为：登录帐号 ，密码 ，请到 http://123.baobaot.com 下载客户端并登陆操作。
        
            // 市场人员调价 ok
            'marketing_modify_price_dealer' => array(
                    'res_name'     => 'marketing_modify_price_dealer',
                    'title' => '抱抱堂合伙人您好,您的市场人员{name}已经为{store_name}调价，请登录客户端查看。',
                ),
            //  抱抱堂合伙人您好,您的市场人员【市场人员名】已经为【商家名】调价，请登录客户端查看。 
            
            //  区域合伙人向总部进货（销售助理）
            'dealer_stock_assistant' => array(
                    'res_name'     => 'dealer_stock_assistant',
                
                    'title' => '销售助理{assistant_name}，您的客户 {dealer_name} 刚递交了一个订单{order_id}，请到管理后台查看并及时处理发货事宜。'
            ),
            //  销售助理【销售助理名】，您的客户【经销商名】刚递交了一个订单【订单号】，请到管理后台查看并及时处理发货事宜。 
            
            // 区域合伙人向总部进货（财务）  ok
            'dealer_stock_financial' => array(
                    'res_name'     => 'dealer_stock_financial',
                    'title' => '{assistant_name}，客户{dealer_name}刚递交了一个订单{order_id}，请到管理后台查看并及时处理发货事宜。'
            ),
            //  【销售助理名】，客户【区域合伙人名】刚递交了一个订单【订单号】，请到管理后台查看并及时处理发货事宜。 
            
            //  区域合伙人向总部进货-尚未确认（区域合伙人） ok
            'dealer_stock_from_back_dealer' => array(
                    'res_name'     => 'dealer_stock_from_back_dealer',
                    'title' => '{dealer_name}您好,您的订单:{order_id}将在付款后发货，付款方式为：付款账号：{bank_code}，户名：{account_name}，银行：{bank_name}，如需帮助请联系客服：{assistant_name} 电话号码：{phone_num}，如已经支付货款请耐心等候发货。'
            ),
            //  【区域合伙人名】您好,您的订单:【订单号】将在付款后发货，付款方式为：【付款账号+户名+银行】，如需帮助请联系客服【助理名字及电话号码】，如已经支付货款请耐心等候发货。 
        
            // 区域合伙人向总部进货-确认收款（区域合伙人） ok
            'financial_confirm_collection_dealer' => array(
                    'res_name'     => 'financial_confirm_collection_dealer',
                    'title' => '{dealer_name}您好,您的订单:{order_id}已收到款项 正在安排发货，如需帮助请联系客服 {assistant_name} {phone_num}。'
            ),
            // 【区域合伙人名】您好,您的订单:【订单号】已收到款项 正在安排发货，如需帮助请联系客服【助理名字及电话号码】。  

            //  区域合伙人向总部进货-确认发货（区域合伙人） ok
            'assistant_delivery_dealer' => array(
                'res_name'     => 'assistant_delivery_dealer',
                'title' => '{name}您好,您的订单:{order_id}已发货,请收货后务必自行确认到货，否则将影响库存导致掌柜无法向您进货，若未确认超过{day}天APP将自动为您确认到货，如有疑问请联系{phone_num}转{turn_to}',
            ),
            //  【区域合伙人名】您好,您的订单:【订单号】已发货,请收货后务必自行确认到货，否则将影响库存导致掌柜无法向您进货，若未确认超过7天APP将自动为您确认到货，如有疑问请联系4008650003转6
            

            // 经销商向总部进货-确认发货 (收货人) new
            'assistant_delivery_receiver' => array(
                    'res_name'     => 'assistant_delivery_receiver',
                    'title' => '{name}您好,{dealer_name} 的订单:{order_id} 将要发货到：{address}，请近期留意， 如需帮助请联系您的合伙人电话： {phone_num}。'
            ),
        
            //   区域合伙人向总部进货-财务确认（销售助理） ok
            'financial_confirm_collection_assistant' => array(
                    'res_name'     => 'financial_confirm_collection_assistant',
                    'title' => '{assistant_name}，您的客户{dealer_name}已由财务确认收款，请到管理后台查看并及时安排发货处理。'
            ),
            // 【销售助理名】，您的客户【区域合伙人名】已由财务确认收款，请到管理后台查看并及时安排发货处理。  
            
            // 经销商提交支付凭证 new
            'dealer_trade_pay_order' => array(
                    'res_name'     => 'dealer_trade_pay_order',
                    'title' => '销售助理{assistant_name}，您的客户 {dealer_name} 刚递交了一个支付凭证，订单号{order_id}，请到管理后台查看并及时处理发货事宜。'
            ),
        
            // 区域合伙人撤销订单（销售助理） 
            'dealer_cancel_order_assistant' => array(
                    'res_name'     => 'dealer_cancel_order_assistant',
                    'title' => '{assistant_name}，您的客户{dealer_name}已撤销订单{order_id}，请与区域合伙人确认：{dealer_name} 电话：{phone_num}。 '
            ),
            // 【销售助理名】，您的客户【区域合伙人名】已撤销订单【订单号】，请与区域合伙人确认【区域合伙人名字+电话】。  
            
            // 区域合伙人撤销订单（财务） ok
            'dealer_cancel_order_financial' => array(
                    'res_name'     => 'dealer_cancel_order_financial',
                    'title' => '{financial_name},{assistant_name}的客户 {dealer_name}已撤销订单{order_id}。该订单无需处理。'
            ),
            // 【财务人名】,【销售助理名】的客户【区域合伙人名】已撤销订单【订单号】。该订单无需处理。 
            
            // 区域合伙人确认收货（销售助理） ok
            'dealer_confirm_delivery_finished_assistant' => array(
                    'res_name'     => 'dealer_confirm_delivery_finished_assistant',
                    'title' => '{assistant_name}，您的客户{dealer_name}已经确认完成收货{order_id}，如需回访请联系：{dealer_name} 电话：{phone_num}'
            ),
            // 【销售助理名】，您的客户【区域合伙人名】已经确认完成收货【订单号】，如需回访请联系【区域合伙人名字+电话】 
            
            // new_new(市场人员名变量改变) 市场人员撤店（区域合伙人）  
            'marketing_stop_store_dealer' => array(
                    'res_name'     => 'marketing_stop_store_dealer',
//                     'title' => '经销商您好，市场人员 {marketing_name} 已对 {store_name} 做撤销店铺处理。请到管理平台查看详情。'
                    'title' => '抱抱堂合伙人您好，市场人员{name}已对{store_name}做撤销店铺处理。请到管理平台查看详情。'
            ),
            //  抱抱堂合伙人您好，市场人员【市场人员名】已对【商家名】做撤销店铺处理。请到管理平台查看详情。 
            //  经销商您好，市场人员【市场人员名】已对【商家名】做撤销店铺处理。请到管理平台查看详情。 
            
            //  市场人员撤店（商家） 
//             'marketing_stop_store_store' => array(
//                     'res_name'     => 'SMS_5235102',
//                     'title' => '{store_name}店主您好，您的店铺已被市场人员 {marketing_name} 做撤店处理。如有疑问请联系市场人员 {marketing_phone_num} 或经销商 {dealer_phone_num}'
//             ),
            //  【商家名】店主您好，您的店铺已被市场人员【市场人员名】做撤店处理。如有疑问请联系市场人员【市场人员手机号】或经销商【经销商手机号】 
            
            // new_new 市场人员撤店 (商家) (只留市场人员手机号)
            'marketing_stop_store_store' => array(
                    'res_name'     => 'marketing_store_store_store',
                    'title' => '{store_name}店主您好，您的店铺已被抱抱堂做撤店处理。如有疑问请联系 {phone_num}'
            ),
            //  【商家名】店主您好，您的店铺已被抱抱堂做撤店处理。如有疑问请联系 【区域合伙人手机号】 
        
            // 区域合伙人对自己签约的商家撤店（区域合伙人） ok
            'dealer_stop_store_dealer' => array(
                    'res_name'     => 'dealer_stop_store_dealer',
                    'title' => ' 抱抱堂合伙人您好，您已对{store_name}做撤销店铺处理。如不是本人操作，请到管理平台查看详情。 '
            ),
            //  抱抱堂合伙人您好，您已对【商家名】做撤销店铺处理。如不是本人操作，请到管理平台查看详情。 
            
            //  经销商对自己签约的商家撤店（商家） 或  经销商对市场人员签约的商家撤店（商家）  区域合伙人对自己签约的商家撤店（商家） 
            'dealer_stop_store_store' => array(
                    'res_name'     => 'dealer_stop_store_store',
                    'title' => ' {store_name}店主您好，您的店铺已被抱抱堂做撤店处理。如有疑问请联系 {phone_num} '
            ),
            // 【商家名】店主您好，您的店铺已被抱抱堂做撤店处理。如有疑问请联系 【区域合伙人手机号】 
            
            //  经销商对市场人员签约的商家撤店（市场人员） 
            'dealer_stop_store_marketing' => array(
                    'res_name'     => 'dealer_stop_store_marketing',
//                     'title' => '{marketing_name}小伙伴您好，{store_name}的店铺已被经销商做撤店处理。请到管理平台查看详情。'
                    'title' => '{name}小伙伴您好，{store_name}的店铺已被区域合伙人做撤店处理。请到管理平台查看详情。'
            ),
            //  【市场人员名】小伙伴您好，【商家名】的店铺已被经销商做撤店处理。请到管理平台查看详情。 
            
            //  经销商对市场人员签约的商家撤店（经销商） 
//             'dealer_stop_marketing_store_dealer' => array(
//                     'res_name'     => 'SMS_5260106',
//                     'title' => '经销商您好，您已对 {store_name} 做撤销店铺处理。如不是本人操作，请到管理平台查看详情。'
//             ),
//             //  经销商您好，您已对【商家名】做撤销店铺处理。如不是本人操作，请到管理平台查看详情。 
            
//             //  经销商对市场人员签约的商家撤店（商家） 
//             'dealer_stop_marketing_store_store' => array(
//                     'res_name'     => 'SMS_5230106',
//                     'title' => '{store_name}店主您好，您的店铺已被经销商 {dealer_name} 做撤店处理。如有疑问请联系经销商 {phone_num}'
//             ),
            //  【商家名】店主您好，您的店铺已被经销商【经销商名】做撤店处理。如有疑问请联系经销商【经销商手机号】 
            
            // new_new(市场人员名改变) 市场人员恢复店铺（区域合伙人） ok
            'marketing_recover_store_dealer' => array(
                    'res_name'     => 'marketing_recover_store_dealer',
//                     'title' => '经销商您好，市场人员 {marketing} 已对 {store_name} 做恢复店铺处理。请到管理平台查看详情。'
                    'title' => '抱抱堂合伙人您好，市场人员{name}已对{store_name}做恢复店铺处理。请到管理平台查看详情。'
            ),
            //  抱抱堂合伙人您好，市场人员【市场人员名】已对【商家名】做恢复店铺处理。请到管理平台查看详情。 
            //  经销商您好，市场人员【市场人员名】已对【商家名】做恢复店铺处理。请到管理平台查看详情。 
            
            //  市场人员恢复店铺（商家）  市场人员恢复店铺（商家） ok
            'marketing_recover_store_store' => array(
                    'res_name'     => 'marketing_recover_store_store',
                    'title' => '{store_name}店主您好，您的店铺已被抱抱堂做恢复店铺处理。如有疑问请联系{phone_num}'
            ),
            //  【商家名】店主您好，您的店铺已被抱抱堂做恢复店铺处理。如有疑问请联系【区域合伙人手机号】 
            
            // new_new 市场人员恢复店铺(商家)
            'marketing_recover_store_store_new' => array(
                    'res_name'     => 'marketing_recover_store_store_new',
                    'title' => '{store_name}店主您好，您的店铺已被抱抱堂做恢复店铺处理。如有疑问请联系{phone_num}'
            ),
            //  【商家名】店主您好，您的店铺已被抱抱堂做恢复店铺处理。如有疑问请联系【区域合伙人手机号】 
        
            //   区域合伙人对自己签约的商家恢复店铺（区域合伙人） 
            'dealer_recover_store_dealer' => array(
                    'res_name'     => 'dealer_recover_store_dealer',
                    'title' => '抱抱堂合伙人您好，您已对{store_name}做恢复店铺处理。如不是本人操作，请到管理平台查看详情。'
            ),
            //  抱抱堂合伙人您好，您已对【商家名】做恢复店铺处理。如不是本人操作，请到管理平台查看详情。 
            
            //  经销商对自己签约的商家恢复店铺（商家）  或 经销商对市场人员签约的商家恢复店铺（商家） 区域合伙人对自己签约的商家撤店（商家） 
            'dealer_recover_store_store' => array(
                    'res_name'     => 'dealer_recover_store_store',
                    'title' => '{store_name}店主您好，您的店铺已被抱抱堂做恢复店铺处理。如有疑问请联系{phone_num}'
            ),
            //  【商家名】店主您好，您的店铺已被抱抱堂做撤店处理。如有疑问请联系 【区域合伙人手机号】 
            
            // 区域合伙人对市场人员签约的商家恢复店铺（市场人员）  
            'dealer_recover_store_marketing' => array(
                    'res_name'     => 'dealer_recover_store_marketing',
                    //'title' => '{marketing_name}小伙伴您好，{store_name}的店铺已被经销商做恢复店铺处理。请到管理平台查看详情。'
                    'title' => '{name}小伙伴您好，{store_name}的店铺已被区域合伙人做恢复店铺处理。请到管理平台查看详情。'
            ),
            //  【市场人员名】小伙伴您好，【商家名】的店铺已被区域合伙人做恢复店铺处理。请到管理平台查看详情。 
            
            //  经销商对市场人员签约的商家恢复店铺（经销商） 
//             'dealer_recover_marketing_store_dealer' => array(
//                     'res_name'     => 'SMS_5245082',
//                     'title' => '经销商您好，您已对 {store_name} 做恢复店铺处理。如不是本人操作，请到管理平台查看详情。'
//             ),
            //  经销商您好，您已对【商家名】做恢复店铺处理。如不是本人操作，请到管理平台查看详情。 
            
            //  经销商对市场人员签约的商家恢复店铺（商家） 
//             'dealer_recover_marketing_store_store' => array(
//                     'res_name'     => 'SMS_5275078',
//                     'title' => '{store_name}店主您好，您的店铺已被经销商 {dealer_name} 做恢复店铺处理。如有疑问请联系经销商 {dealer_phone_num}'
//             ),
            //  【商家名】店主您好，您的店铺已被经销商【经销商名】做恢复店铺处理。如有疑问请联系经销商【经销商手机号】 
        
            // 批量生成门店(合伙人)
            'create_stores_dealer' => array(
                    'res_name'     => 'create_stores_dealer',
                    'title' => '敬爱的合伙人{name}，您区域的电影院账号已由系统自动生成并下发密码，届时请留意您的门店列表内将会自动新增，影院将会向您进货请留意进货信息并及时送货。借助25日左右发布新版APP，1.您可以指派任意门店（影院）归属给任意市场人员、2.在商家向您进货且确认到货后对未收到钱的订单进行标记：未收款。请下载更新 谢谢',
            ),
            
            // 批量生成门店(门店)
            'create_stores_store' => array(
                    'res_name'     => 'create_stores_store',
                    'title' => '{store_name}，我们即将为您生成影院专用进货账号及密码，请留意稍后的短信，请及时下载最新版的APP登录进行快速下单，下单后合伙人将能更快的为您配送。谢谢 在收到账号及密码后全国统一为APP进货 不再接受电话进货尽请谅解，如有异议请联系您的影院业务对接人员。',
            ),
            
            // 批量生成门店-改价(合伙人)
            'create_stores_change_price_dealer' => array(
                    'res_name'     => 'create_stores_change_price_dealer',
                    'title' => '系统通知-敬爱的合伙人，您区域的电影院账号已由系统自动生成并下发密码，届时请留意您的门店列表内将会自动新增。温馨提示：跟普通商户一样 新增影院是默认价格 您可以对影院进行调价。'
            ),
        
            // 抱抱币下发通知合伙人
            'create_bbcoin_dealer' => array(
                    'res_name'     => 'create_bbcoin_dealer',
                    'title' => '敬爱的合伙人{name}，您的抱抱币 {bbcoin_num}个 已核实并发放到您的APP账户中，可在合伙人端首页左上角名字处查看，抱抱币可用于抵扣进货，将在{month}月发布的最新版本内开放使用，目前仅供查询，请留意最新版发布告知并及时下载，抱抱币如有疑问请联系{phone_num} 转{turn_to}。感谢您的支持，谢谢。'
            ),
            
            //  app新功能贴士
            'new_app_tip' => array(
                'res_name'     => 'new_app_tip',
                'title' => '尊敬的合伙人，App新功能贴士：向总部进货后现在可直接上传凭证啦：下单后订单列表内点击上传凭证即可加速优先处理您的订单。注意：必须更新最新版App。'
            ),
            
            // app下发发送给影院端
            'new_app_for_movie_store' => array(
                'res_name'     => 'new_app_for_movie_store',
                'title' => '尊敬的影院负责人，App新增了电影院专用商品（原料、薯条、杯子）均可下单进货，若商品显示缺货，暂时无法下单请联系当地合伙人。'
            ),
            
            //  APP下发发给合伙人
            'new_app_for_dealer' => array(
                'res_name'     => 'new_app_for_dealer',
                'title' => '尊敬的合伙人，App目前新增了电影院渠道专用商品（原料、薯条、杯子等）若您已有库存请使用盘点功能或向总部进货，否则商家端以及影院将无法向您进货。'
            ),
            
            //  抱抱堂APP小贴士  发给影院端
            'new_app_tip_for_movie_store' => array(
                'res_name'     => 'new_app_tip_for_movie_store',
                'title' => '抱抱堂APP专用客服热线4008650003转6，手机13858140579，微信15988861092，客服MM工作时间8：30—20：30。请您惠存。抱抱堂祝您生意兴隆！'
            ),
            
            //  后台核发抱抱币（到账）
            'admin_add_bbcoin' => array(
                'res_name'     => 'admin_add_bbcoin',
                'title' => '尊敬的合伙人{name}，系统已为您到账抱抱币{bbcoin}个{extra}，添加后总额为{total_bbcoin}抱抱币，请使用最新版APP前往首页左上角个人中心查看，如有疑问请联系客服：{phone_num}转{turn_to}'
            ),
            //  尊敬的合伙人【合伙人名】，系统已为您到账抱抱币0个【后台备注的添加理由】，添加后总额为【最新数量】抱抱币，请使用最新版APP前往首页左上角个人中心查看，如有疑问请联系客服：4008650003转6
            
            // 后台核发抱抱币（减扣）
            'admin_minus_bbcoin' => array(
                'res_name'     => 'admin_minus_bbcoin',
                'title' => '尊敬的合伙人{name}，系统已为您减扣抱抱币{bbcoin}个{extra}，减少后总额为{total_bbcoin}抱抱币，请使用最新版APP前往首页左上角个人中心查看，如有疑问请联系客服：{phone_num}转{turn_to}'
            ),
            // 尊敬的合伙人【合伙人名】，系统已为您减扣抱抱币0个【后台备注的添加理由】，减少后总额为【最新数量】抱抱币，请使用最新版APP前往首页左上角个人中心查看，如有疑问请联系客服：4008650003转6
            
            //  超过7天自动确认到货时触发短信
            'auto_confirm_order_arrival' => array(
                'res_name'     => 'auto_confirm_order_arrival',
                'title' => '尊敬的合伙人{name}，您的订单{order_id}已配送超过{day}日,APP已自动为您确认到货并计入库存，请收货后务必自行确认到货，否则将影响库存导致掌柜无法向您进货，如有疑问请联系{phone_num}转{turn_to}'
            ),
            //  尊敬的合伙人【合伙人名】，您的订单【订单号】已配送超过7日,APP已自动为您确认到货并计入库存，请收货后务必自行确认到货，否则将影响库存导致掌柜无法向您进货，如有疑问请联系4008650003转6
            
            // 后台手工确认自动到货
            'admin_confirm_order_arrival' => array(
                'res_name'     => 'admin_confirm_order_arrival',
                'title' => '尊敬的合伙人{name}，您的订单{order_id}已由后台客服为您确认到货并计入库存，请收货后务必自行确认到货，否则将影响库存导致掌柜无法向您进货，如有疑问请联系{phone_num}转{turn_to}'
            ),
                //  尊敬的合伙人【合伙人名】，您的订单【订单号】已由后台客服为您确认到货并计入库存，请收货后务必自行确认到货，否则将影响库存导致掌柜无法向您进货，如有疑问请联系4008650003转6
            
                
                // 后台积分
                "score" => array(
                        "title"    => "后台为您人工添加了{score}积分,请查收!",
                        "res_name" => "score"
                    ),
                // 后台公告
                "notice" => array(
                        "title"    => "【公告】{title}",
                        "res_name" => "notice"
                    ),
                // 后台活动
                "event" => array(
                        "title"    => "【活动】{title}",
                        "res_name" => "event"
                    ),
                // 后台核销
                "group" => array(
                        "title"    => "{title}",
                        "res_name" => "group"
                    ),
                // 后台到货
                "arrival" => array(
                        "title"    => "{title}",
                        "res_name" => "arrival"
                    ),

    );




}


?>