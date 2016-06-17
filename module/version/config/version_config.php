<?php
/**
 * alltosun.com  config.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2016-1-8 下午11:34:49 $
 * $Id$
 */

class version_config
{
    /**
     * app三端
     * @var unknown_type
     */
    public static $app_res_list = array(
                'store' => '终端',
                'dealer' => '经销商'
            );

    /**
     * app类型
     * @var unknown_type
     */
    public static $app_type_list = array(
            1 => 'iOS',
            2 => 'Android'
    );
}