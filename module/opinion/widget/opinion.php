<?php 
/**
 * alltosun.com 意见反馈添加
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-1-25 下午4:44:00 $
 * $Id: $
 */

class opinion_widget
{
    public function create($opinion, $mobile)
    {
        if (!$opinion || !$mobile) {
            return array('flag'=>'error', 'info' => '意见内容或手机号不能为空');
        }
        
        $opinion_info = array();
        $opinion_info['opinion'] = substr($opinion, 0, 200);
        $opinion_info['mobile'] = substr($mobile, 0, 20);
        $opinion_info['add_time'] = date('Y-m-d H:i:s');
        
        $opinion_id = _model('opinion')->create($opinion_info);
        
        if ($opinion_id) {
            return array('flag'=>'success', 'info' => '发送成功');
        } else {
            return array('flag'=>'error', 'info' => '发送失败');
        }
        
        
    }
}


?>