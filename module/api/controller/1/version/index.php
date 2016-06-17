<?php
/**
 * alltosun.com  index.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2016-1-4 下午2:53:06 $
 * $Id$
 */
class Action
{
    private $token     = '';
    private $user_id   = 0;
    private $user_info = array();
    //核销类型
    private $type = '';

    public function __construct()
    {
        $this->token             = an_request('token');

        if ($this->token) {
            $user_info = user_helper::get_user_info_by_token($this->token);
            if ($user_info && $user_info['status'] == 1) {
                $this->user_id   = $user_info['id'];
                $this->user_info = $user_info;
            }
        }
    }

    /**
    * 获取版本更新
    */
    public function get_version()
    {
        $source_config = api_config::$source;
        $res_name      = an_request('res_name');
        $source        = an_request('source');

        if (!isset($source_config[$source])) {
            api_helper::return_data(1, '无效的参数');
        }

        $data = _widget('version')->get_latest_version($source_config[$source], $res_name);

        if ($data) {
            api_helper::return_data(0, 'success', $data);
        } else {
            api_helper::return_data(1, '暂无记录');
        }
    }


}

?>