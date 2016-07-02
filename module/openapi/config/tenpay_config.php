<?php

/**
* alltosun.com  tenpay_config.php for newbd
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* Author: 吴松键 (wusj@alltosun.com)
* Date: 15/1/26 下午4:01
*/


//合作身份者ID
Config::set('partner', '1220585001');

//安全检验码
Config::set('tenpay_key', '38ddbb3c4e72e5ddc771f53780a3c2e0');

// 私有证书
Config::set('user_cert', MODULE_PATH.'/openapi/helper/tenpay/1220585001.pem');

//证书密码
Config::set('cert_passwd', '1220585001');

// 字符编码格式 目前支持 GBK 或 utf-8
Config::set('input_charset', 'UTF-8');

// 加密方式 不需修改
Config::set('sign_type', 'MD5');

//ca证书路径地址，用于curl中ssl校验
//请保证cacert.pem文件在当前文件夹目录中
Config::set('cacert', MODULE_PATH.'/openapi/helper/tenpay/cacert.pem');

// 支付网关 -- 测试环境
//Config::set('tenpay_gateway', 'https://sandbox.tenpay.com/api');

// 支付网关 -- 正式环境
Config::set('tenpay_gateway', 'https://gw.tenpay.com/gateway/pay.htm');
?>