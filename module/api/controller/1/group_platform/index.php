<?php

/**
* alltosun.com 核销平台接口 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 高昂 (gaoa@alltosun.com) $
* $Date: 2015-7-3 上午9:42:33 $
* $Id$
*/

class Action
{
    private $token = '';
    private $user_id = 0;
    private $user_info = array();

    public function __construct()
    {
        $this->token = an_request('token');

        if ($this->token) {
            $user_info = user_helper::get_user_info_by_token($this->token);
            if ($user_info && $user_info['status'] == 1) {
                $this->user_id = $user_info['id'];
                $this->user_info = $user_info;
            }
        }
    }

    /**
    * 获取核销平台的展示列表
    */
    public function get_group_platform_list()
    {
        // 验证接口
        $api_stat_id = api_helper::check_sign(array());
        $platform_list = _widget('group_platform')->get_group_platform_list();

        if ($platform_list) {
            api_helper::return_data(0, 'success', $platform_list, $api_stat_id);
        } else {
            api_helper::return_data(1, '暂无核销记录');
        }
    }

}
?>