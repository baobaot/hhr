<?php
/**
 * alltosun.com  syslog_helper.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2016-3-20 下午4:16:17 $
 * $Id$
 */
class syslog_helper
{
    /**
     * 保存系统日志
     * @param unknown_type $content
     * @param unknown_type $type
     * @param unknown_type $src
     */
    public static function save_log($content, $type, $src)
    {
        $result = false;
        $md5 = md5($content);

        $data['content'] = $content;
        $data['type']    = $type;
        $data['src']     = $src;
        $data['md5']     = $md5;
        $data['add_time'] = date('Y-m-d H:i:s');

        $info = _model('syslog')->read(array('md5'=>$md5));
        if (!$info) {
            $result = _model('syslog')->create($data);
        }
        return $result;
    }
}