<?php
/**
 * alltosun.com  up_test_user.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 王德康 (wangdk@alltosun.com) $
 * $Date: 2016-3-18 下午3:24:29 $
 * $Id$
 */
class Action
{
    public function test()
    {
        var_dump(dealers_helper::get_unset_price_store_list(45123, 0));
    }

    public function update()
    {
        $update_user = array(
                '15555555556'
        );

        echo '<pre>';
        foreach ($update_user as $key => $val) {
            $info = _model('user')->read(array('mobile'=>$val));
            if ($info) {
                // 经销商
                $role_id = user_helper::get_user_role_id($info['id']);
                 if ($role_id == user_config::AGENCY) {

                      echo 'AGENCY';
                      var_dump(_model('user_store')->delete(array('user_id'=>$info['id'])));
                      var_dump(_model('store')->delete(array('user_id'=>$info['id'])));
                      var_dump(_model('user')->delete($info['id']));

                  // 市场人员
                 } else if ($role_id == user_config::MARKETING) {

                     echo 'MARKETING';
                     var_dump(_model('user_marketing')->delete(array('marketing_id'=>$info['id'])));
                     var_dump(_model('user')->delete($info['id']));

                 } else {
                     // 门店
                     echo 'STORE';

                     // 01店铺
                     $parent_list = _model('user')->getList(array('store_parent_id'=>$info['id']));
                     if ($parent_list) {
                         foreach ($parent_list as $parent_info) {
                             echo "******\n";
                             an_dump(_model('store')->delete(array('user_id'=>$parent_info['id'])));
                             an_dump(_model('user')->delete(array('store_parent_id'=>$info['id'])));
                         }
                     }

                     // 删除总店
                     an_dump(_model('user_store')->delete(array('user_id'=>$info['id'])));

                     // 删除分店
                     an_dump(_model('store')->delete(array('owner_id'=>$info['id'])));
                     an_dump(_model('user')->delete($info['id']));
                 }

            }

            echo 'ok';
        }

    }
}