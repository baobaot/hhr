<?php
/**
* alltosun.com  下载管理配置文件
* ============================================================================
* 版权所有 (C) 2009-2015 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 张元昊 (zhangyh@alltosun.com) $
* $Date: 2016-01-15 16:19:12 $
* $Id$
*/

class download_config
{
    //  商户端
    public static $download_store_url = array(
                        'ios'     => 'http://a.app.qq.com/o/simple.jsp?pkgname=com.bobocorn.app',
                        'android' => 'http://a.app.qq.com/o/simple.jsp?pkgname=com.bobocorn.app'
        );

    //  经销商和市场人员
    public static $download_manage_url = array(
                        'ios' => 'http://a.app.qq.com/o/simple.jsp?pkgname=com.example.bobocorn_fw',
                        'android' => 'http://a.app.qq.com/o/simple.jsp?pkgname=com.example.bobocorn_fw'
        );
}