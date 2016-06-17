<?php

/**
* alltosun.com 角色配置文件 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 吴松键 (wusj@alltosun.com) $
* $Date: 2014-8-25 25 上午10:36:18 $
* $Id$
*/

class role_config
{
    public static $role_type = array(
                1   => '后台管理员',
                5  => '注册用户'
        );

    /*public static $privilege_list = array(
            array(
                    'title' => '用户管理',
                    'privilege' => array(
                    'user/admin/index' => '用户列表',
                    'user/admin/add'   => '用户添加',
                    'user/admin/edit'  => '用户修改',
                    'user/admin/delete'=> '用户删除',
                ),
            ),
            array(
                    'title' => '商品管理',
                    'privilege' => array(
                    'goods/admin/index' => '商品列表',
                    'goods/admin/add'   => '商品添加',
                    'goods/admin/edit'  => '商品修改',
                    'goods/admin/delete'=> '商品删除',
                    'order/admin/index' => '订单列表',
                ),
            ),
        );*/
}