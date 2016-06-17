<?php
/**
* alltosun.com index.php
================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* @author: 祝利柯 (zhulk@alltosun.com)
* @date:2015-4-8
* $$Id$$
*/

class version_widget
{
    /**
     * 获取客户端版本号
     */
    public function get_latest_version($type, $res_name)
    {
        if ($type != 'ios' && $type != 'android') {
            return '设备类型有误';
        }

        // 按照时间排序或许最新的一次记录
        $result  = array();

        if ($type == 'ios') {
            // 获取iOS的相关信息
            $filter  = array('type'=>1, 'res_name'=>$res_name);
            $record  = _model('version')->read($filter, 'ORDER BY `update_time` DESC LIMIT 1');
        } else {
            $filter  = array('type'=>2, 'res_name'=>$res_name);
            $record  = _model('version')->read($filter, 'ORDER BY `update_time` DESC LIMIT 1');
        }

        if ($record) {
            $result['version'] = $record['version_no'];
            $result['link']    = $record['link'];
            $result['desc']    = $record['txt_desc'];
            $result['time']    = $record['update_time'];
        }

        return $result;
    }
}
?>