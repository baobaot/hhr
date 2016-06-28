<?php 
/**
 * alltosun.com function_container
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-3-10 下午3:51:21 $
 * $Id: $
 */

class Action
{
    
    public function clear_test_user()
    {
        $new_test_mobile = Request::getParam('mobile', '');
        
        $test_mobile_list = user_config::$test_user_mobile;
        if ($new_test_mobile) {
            array_push($test_mobile_list, $new_test_mobile);
        }
        
        $dealer_list = user_helper::get_user_ids_by_mobile($test_mobile_list);
        if ($dealer_list) {
            foreach ($dealer_list as $k=>$v) {
                // 更新门店
                _model('store')->update(array('agency_id'=>$v), array('is_enable'=>0));
                // 更新订单
                _model('order')->update(array('agency_id'=>$v), array('is_enable'=>0));
                _model('order')->update(array('user_id'=>$v), array('is_enable'=>0));
                // 更新用户
                _model('user')->update($v, array('is_enable'=>0));
            }
        }
        
        echo '成功';
        
    }
    
}



?>