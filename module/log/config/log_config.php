<?php

/**
* alltosun.com 操作日志配置 log_config.php
* ============================================================================
* 版权所有 (C) 2009-2012 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 钱有明 (qianym@alltosun.com) $
* $Date: 2012-10-18 下午7:46:09 $
* $Id: log_config.php 24687 2013-04-22 04:11:56Z qianym $
*/

class log_config
{
    // 操作类型
    public static $action = array(
                'create'   => '新增',
                'upateBEF' => '编辑前',
                'update'   => '编辑',
                'delete'   => '删除'
            );

    public static $special_log_res = array();

    // 操作的资源
    public static $log_res_relation = array(
                'dir'        => '目录',
                'file'       => '文件',
                'task'       => '任务',
                'message'    => '私信',
                'calendar'   => '日历',
                'knowledge'  => '知识',
                'work'       => '工作日志',
                'attendance' => '考勤',
                'group'      => '项目',
                'comment'    => '评论'
            );
}
?>