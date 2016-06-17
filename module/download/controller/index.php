<?php
/**
* alltosun.com  下载管理
* ============================================================================
* 版权所有 (C) 2009-2015 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 张元昊 (zhangyh@alltosun.com) $
* $Date: 2016-01-15 10:36:07 $
* $Id$
*/

class Action
{

    public function __call($action = '', $params = array())
    {

        $download_store_url = download_config::$download_store_url;
        $download_manage_url = download_config::$download_manage_url;

        Response::assign('download_store_url', $download_store_url);
        Response::assign('download_manage_url', $download_manage_url);
        Response::display('m/index.html');
    }

    public function cinema()
    {

        $download_store_url = download_config::$download_store_url;
        $download_manage_url = download_config::$download_manage_url;

        Response::assign('download_store_url', $download_store_url);
        Response::assign('download_manage_url', $download_manage_url);
        Response::display('m/cinema_info.html');
    }

}