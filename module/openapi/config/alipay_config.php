<?php

/**
* alltosun.com 支付宝配置文件 alipay_config.php for newbd
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* Author: 吴松键 (wusj@alltosun.com)
* Date: 15/1/24 下午2:11
*/

// 支付宝支付列表
Config::set('alipay_account_list', array(
                // 0 => array(
                //                 'title'        => 'lenovot@dcwydigital.com',
                //                 //合作身份者ID
                //                 'partner'      => '2088411391707113',
                //                 //安全检验码
                //                 'alipay_key'   => '4ufa82l0hl66flzkg6vgq1ytclzt21ou',
                //                 //签约支付宝账号或卖家支付宝帐户
                //                 'seller_email' => 'lenovot@dcwydigital.com',
                //                 //收款方名称，如：公司名称、网站名称、收款人姓名等
                //                 'company_name' => '联想NBD',
                // ),
                1 => array(
                                'title'        => 'NBD@lenovo.com',
                                'partner'      => '2088911358258486',
                                'alipay_key'   => 'z02wndmr7r9oa1n5ejmd2kyaxf3usxnx',
                                'seller_email' => 'NBD@lenovo.com',
                                'company_name' => '联想NBD',
                ),
                2 => array(
                                'title'        => 'business@alltosun.com',
                                'partner'      => '2088801873562383',
                                'alipay_key'   => 'xwzd2tisblu56ds6n5cvjzinbrbc78cn',
                                'seller_email' => 'business@alltosun.com',
                                'company_name' => '北京互动阳光科技有限公司',
                ),
                3 => array(
                                'title'        => '210226656@qq.com',
                                'partner'      => '2088001858156912',
                                'alipay_key'   => 'r17gzbm5dt1gqbo70pbx2y4uul7kbixc',
                                'seller_email' => '210226656@qq.com',
                                'company_name' => '北京银思朗能源技术有限公司',
                ),
                4 => array(
                                'title'        => 'zgsm_qigj@unis.cn',
                                'partner'      => '2088801901095753',
                                'alipay_key'   => 'd3pazn30rn2w77iwlaeqxmrz6l9daepf',
                                'seller_email' => 'zgsm_qigj@unis.cn',
                                'company_name' => '清华紫光',
                )
                // 3 => array(
                //                 'title'        => 'lenovo_csc@163.com',
                //                 'partner'      => '2088511221824822',
                //                 'alipay_key'   => '2yrgboq7whimeeqmd14ch9j03z5zn4n5',
                //                 'seller_email' => 'lenovo_csc@163.com',
                //                 'company_name' => '联控创想（北京）科技有限公司'
                // )
));

// // 功能未上线的临时替代
// $alipay_account_list = Config::get('alipay_account_list');

// if (ONDEV) {
//     Config::set($alipay_account_list[2]);
// } elseif (false) {
//     Config::set($alipay_account_list[1]);
// } else {
//     Config::set($alipay_account_list[0]);
// }

// 字符编码格式 目前支持 GBK 或 utf-8
Config::set('input_charset', 'utf-8');

// 访问模式,根据自己的服务器是否支持ssl访问，若支持请选择https；若不支持请选择http
Config::set('transport', 'http');

// 加密方式 不需修改
Config::set('sign_type', 'MD5');

//ca证书路径地址，用于curl中ssl校验
//请保证cacert.pem文件在当前文件夹目录中
Config::set('cacert', MODULE_PATH.'/openapi/helper/alipay/cacert.pem');

// 支付宝网关
Config::set('alipay_gateway_new', 'https://mapi.alipay.com/gateway.do?');

// 移动网管
Config::set('alipay_m_geteway', 'http://wappaygw.alipay.com/service/rest.htm?');

?>