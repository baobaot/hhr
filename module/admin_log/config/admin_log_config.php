<?php
/**
 * alltosun.com admin_log_config
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-4-1 下午4:29:34 $
 * $Id: $
 */
class admin_log_config
{
    // 操作类型
    public static $action_list = array(
        'create',
        'delete',
        'update',
        'change',
        'recover',
        'destroy'
    );

    // 操作类型名称
    public static $action_list_str = array(
        'create'  => '添加/创建',
        'delete'  => '删除/禁用',
        'update'  => '修改/更新',
        'change'  => '还原',
        'recover' => '恢复',
        'destroy' => '彻底删除'

    );
}




?>