#!/usr/local/php/bin/php
<?php

/**
 * alltosun.com 以超级管理员身份模拟访问页面 run.php
 * ============================================================================
 * 版权所有 (C) 2007-2009 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高竞竞 (gaojj@alltosun.com) $
 * $Date: 2010-8-11 下午06:29:17 $
 * $Id: run.php 6581 2012-05-15 03:59:10Z qianym $
 */

/**
 * @notice 注意php解释器的地址，在windows上可能需要将第一行改为
 *     #!c:/program files/php/php.exe
 */

if (php_sapi_name() != 'cli') {
    echo "This script can not be executed through web server.";
    exit(1);
}

// 命令行参数一，程序名
$script_filename = array_shift($_SERVER['argv']);

// 命令行参数二，显示帮助信息
if (in_array('--help', $_SERVER['argv'])) {
    echo <<<EOF

Execute cron script for AnCMS

Usage: /usr/local/php/bin/php {$script_filename} [options] <HTTP_HOST> <URL>
Example: /usr/local/php/bin/php {$script_filename} --ondev "cms.alltosun.net" admin/fix_data/staff_friend

   --ondev        Execute this script on develop environment, which will use development config.
   HTTP_HOST      The domain for AnCMS to run with.
   URL            The url for the script to visit, temporarily only for path1/pathX/controller/action

EOF;
    exit();
}

// 命令行参数二，定义运行于开发机，采用Config中开发机的相关定义
if (in_array('--ondev', $_SERVER['argv'])) {
    array_shift($_SERVER['argv']);
    define('ONDEV', true);
} else {
    define('ONDEV', false);
}

// 命令行参数三，定义运行网站使用的域名
$http_host = !empty($_SERVER['argv']) ? array_shift($_SERVER['argv']) : '';

// 命令行参数四，定义访问的url
// @TODO 支持其他GET参数
// 初始化框架
if (ONDEV) {
    // define('ANPHP_PATH', '/data/framework/trunk');
    define('ANPHP_PATH', '/data/wwwroot/AppcenterFramework/trunk');
    $_GET['url'] = !empty($_SERVER['argv']) ? array_shift($_SERVER['argv']) : '';
    $_SERVER['HTTP_HOST'] = 'dev.app.baobaot.com';                    // 运行网站使用的域名
    // define('ANPHP_PATH', ROOT_PATH . '/Core');
} else {
    define('ANPHP_PATH', '/data/www/AppcenterFramework/trunk');
    $_GET['anu'] = !empty($_SERVER['argv']) ? array_shift($_SERVER['argv']) : '';
    $_SERVER['HTTP_HOST'] = 'app.baobaot.com';                    // 运行网站使用的域名
}


// 以超级管理员身份执行代码
$_SESSION['user_id'] = $_SESSION['admin_id'] = 1;

// 默认设置
$log_file = '/data/logs/ace_cron.log';           // 计划任务执行信息记录到的log文件默认地址
$log_email = 'qianym@alltosun.com';                  // 定义计划任务发生错误时报告错误日志的默认邮箱
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
$_SERVER['SERVER_SOFTWARE'] = 'PHP CLI';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['QUERY_STRING'] = '';
$_SERVER['PHP_SELF'] = $_SERVER['REQUEST_URI'] = '/cron.php';

// 如果命令行传入http_host参数的话，则采用命令行的http_host参数
if (!empty($http_host)) {
    $_SERVER['HTTP_HOST'] = $http_host;
}

error_reporting(E_ALL);

define('ROOT_PATH', substr(dirname(__FILE__), 0, -14));
define('SCRIPT_PATH', ROOT_PATH);
define('DATA_PATH', SCRIPT_PATH . '/data');
define('MODULE_PATH', SCRIPT_PATH . '/module');
define('MODULE_CORE', MODULE_PATH . '/core');

require ANPHP_PATH . '/init.php';

require ROOT_PATH . '/config/config.php';

if (defined('RUN_LOG')) {
    $log_file = RUN_LOG;
}
if (defined('SCRIPT_EMAIL')) {
    $log_email = SCRIPT_EMAIL;
}

// 连接MC
$mc_wr = MemcacheWrapper::connect('mc');
/*$mc = new Memcache();
$mc_cfg = Config::get('mc');
foreach ($mc_cfg as $k=>$v) {
    list($host, $port) = $v;
    if ($k == 0) {
        $mc->connect($host, $port);
    } else {
        $mc->addServer($host, $port);
    }
}

// $mc_wr = MemcacheWrapper::connect(Config::get('mc'));
$mc_wr = new MemcacheWrapper($mc);*/

//从框架加载类库
require_once ANPHP_PATH . '/Exception.php';
require_once ANPHP_PATH . '/Url.php';
require_once ANPHP_PATH . '/Module.php';
require_once ANPHP_PATH . '/Form.php';

require_once MODULE_CORE . '/helper/Message.php'; //有改动
require_once MODULE_CORE . '/helper/Rule.php'; //Rule.php 有改动
require_once MODULE_CORE . '/helper/Router.php'; //Router.php有改动
require_once MODULE_CORE . '/helper/Acl.php'; //ACL没有
require_once MODULE_CORE . '/helper/Filter.php'; //filter没有
require_once MODULE_CORE . '/helper/smarty.php'; //smarty

// 加载公用函数库
require_once MODULE_CORE . '/helper/common.php';
require_once ROOT_PATH . '/helper/common.php';


// 加载Smarty
$view = new Smarty();
$view->template_dir = Config::get('template_dir');
$view->compile_dir = Config::get('compile_dir');
$view->register_function('widget', 'smarty_function_widget');
$view->register_function('widget_group', 'smarty_function_widget_group');
//$view->register_prefilter('smarty_prefilter');
//$view->debugging = true;
Response::setView($view);

$start_time = date('Y-m-d H:i:s');

$logs = array();
$exception = false;

try {
    //    // Session
    //    session_set_cookie_params(time()+3600*24*30, Config::get('cookie_path'), Config::get('cookie_domain'));
    //    session_cache_limiter("private, must-revalidate");
    //    Session::start($mc);
    //    user_helper::remember_me();

    // 加载所有模块
    AnModule::loadAll();
    //an_dump(Config::get('db'));an_dump(Config::get('db_transfer'));exit;

    // 加载项目自有的Controller
    require_once ROOT_PATH . '/Controller.php';
    Controller::dispatch(Config::get('controller_dir'));

} catch (Exception $e) {
    $logs[] = $e;
    $exception = true;
}

$end_time = date('Y-m-d H:i:s');

$log = $start_time . ' - ' . $end_time . ' @' . $http_host . ': ' . implode('|', $logs) . "\n";

// 自动生成log文件
if (!empty($log_file) && !file_exists($log_file)) {
    $dirname = dirname($log_file);
    if (!is_dir($dirname)) {
        @mkdir($dirname);
    }
    $log_header = "#Generated by AnCMS for run script log. Any problems please connect {$log_email}\n";
    @file_put_contents($log_file, $log_header);
}

// 记录log
if (!empty($log_file) && is_readable($log_file)) {
    @error_log($log, 3, $log_file);
    // 如果发生报错信息时，同时进行email通知
    if ($exception) {
        @error_log($log, 1, $log_email);
    }
} else {
    // 如果log文件不可写，进行email通知
    $log = "Log file:'$log_file' is unreadable!\n$log";
    @error_log($log, 1, $log_email);
}
exit(1);
?>