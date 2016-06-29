<?php

/**
 * alltosun.com 统一入口 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高竞竞 (gaojj@alltosun.com) $
 * $Date: 2010-12-28 下午02:38:03 $
 * $Id: index.php 24564 2013-04-19 10:38:39Z qianym $
 */

/**
 * 定义是否在开发服务器上
 */
define('ONDEV', 0 === stripos($_SERVER['HTTP_HOST'], 'dev.'));

/**
 * 网站根目录
 */
define('ROOT_PATH', dirname(__FILE__));

/**
 * 程序根目录
 */
define('SCRIPT_PATH', ROOT_PATH);

/**
 * 模块根目录
 */
define('MODULE_PATH', SCRIPT_PATH . '/module');
/**
 * 核心模块根目录
 */
define('MODULE_CORE', MODULE_PATH . '/core');
/**
 * 网站产生的数据目录
 */
define('DATA_PATH', SCRIPT_PATH . '/data');
/**
 * 页面执行开始时间
 */
define('START_TIME', microtime(true));
/**
 * AnPHP框架根目录
 */
//if (ONDEV) {
//    // define('ANPHP_PATH', '/data/framework/trunk');
//    // define('ANPHP_PATH', '/data/framework/tags/1096');
//    define('ANPHP_PATH', ROOT_PATH . '/Core');
//} else {
//    //define('ANPHP_PATH', '/data/framework/tags/1097');
//}
define('ANPHP_PATH', ROOT_PATH . '/Core');

// phpmail 最新版本 在框架autoload之前
// require ROOT_PATH.'/helper/PHPMailer-5.2.9/PHPMailerAutoload.php';


require ANPHP_PATH . '/init.php';
require ROOT_PATH . '/config/config.php';

if (D_BUG) {
    function shutdown_debug() {
        include_once ANPHP_PATH . '/Debug.php';
        if (class_exists('AnDebug')) {
            AnDebug::echoMsg();
        }
    }

    register_shutdown_function("shutdown_debug");
}

require ROOT_PATH . '/helper/setup.php';

/*
if (D_BUG) {
    include_once ANPHP_PATH.'/Debug.php';
    if (class_exists('AnDebug')) {
        AnDebug::echoMsg();
    }
}
*/
