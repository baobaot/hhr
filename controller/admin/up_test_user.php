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
    public function test_order()
   {


	echo '<pre>';
	$order_info['id'] = 1416;
	$store_id = 413;
	$addon_price = 1;
	$goods_info['id']= 36;
	$goods_id = 36;
	$store_id = 413;
	///print_r(goods_helper::get_sku_list($goods_id));
	#print_r(_widget('order')->get_order_detail($order_info, $store_id, $addon_price));
}


    public function update()
    {
//         $update_user = array(
//                     '15518896299',
//                     '15236594555',
//                     '15738709023',
//                     '18939397826',
//                     '18039362433',
//                     '15838902801',
//                     '13782642291',
//                     '13462856672',
//                     '13608633689',
//                     '13513815076',
//                     '13806734149',
//                     '15804748760',
//                      '13701347656'
//                 );

        $update_user = array(
                'xxx'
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
		    echo 'STORE';
                     // 门店

                     // 01店铺
		    
                     $parent_list = _model('user')->getList(array('store_parent_id'=>$info['id']));
                     if ($parent_list) {
                         foreach ($parent_list as $parent_info) {
                             echo "******\n";
                             //an_dump(_model('store')->getList(array('user_id'=>$parent_info['id'])));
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
