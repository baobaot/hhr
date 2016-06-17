<?php

/**
* alltosun.com order测试接口
* ============================================================================
* 版权所有 (C) 2009-2015 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 张元昊 (zhangyh@alltosun.com) $
* $Date: 2015-12-02 10:20:03 $
* $Id$
*/

require_once 'helper/AnCurl.php';
class Action
{

    /**
     * 测试自动确认
     */
    public function test_auto_confirm()
    {
        _widget('order.auto_order')->auto_confirm_order();
    }

    /**
     * 获取支付列表接口
     */
    public function test_get_pay_type_list()
    {
        $url = AnUrl('api/1/order/get_pay_type_list');
        $data['token'] = '14157f27225df092ab947b9007d2c437';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
        echo '<br/>';
        $new_json_arr = json_decode($json_param, true);
        var_dump($new_json_arr);
    }

    public function test_trade_order()
    {
        $url = AnUrl('api/1/order/trade_order');
        $data['token'] = '9c66b3e2a1af7aef3547e3ab70e241a1';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $data['store_id'] = 3;
        $order_goods_list = array(
                array(
                    'goods_id'  => '14',
                    'sku_id'    => '83',
                    'goods_num' => '5'
                ),
                array(
                    'goods_id'  => '12',
                    'sku_id'    => '85',
                    'goods_num' => '1'
                )
        );
        $data['order_goods_list'] = json_encode($order_goods_list);
        $cup_list = array(
                array(
                    'cup_type'  => '1',
                    'box_num'   => '5'
                ),
                array(
                    'cup_type'  => '2',
                    'box_num'   => '1'
                )
            );
        $data['cup_list'] = json_encode($cup_list);
        $data['price'] = '1020.00';
        $data['mobile'] = '15010951593';
        $data['pay_type'] = 1;
        $data['deliver_type'] = 1;
        $data['order_type'] = 5;
        // $data['cup_type'] = 15;
        $data['note'] = '这是备注';
        $json_param = AnCurl::exec($url, 'POST', $data);
        var_dump($json_param);
        $new_json_arr = json_decode($json_param, true);
        var_dump($new_json_arr);
    }

    public function test_check_order() {
        $url = AnUrl('api/1/order/check_order');
        $data['token'] = '151515';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $data['store_id'] = 1;
        $json_param = AnCurl::exec($url, 'POST', $data);
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr);
    }

    public function test_get_store_order_list()
    {
        $url = AnUrl('api/1/order/get_store_order_list');
        $data['token'] = '23d84a3fd21277e47ab9f7fc17855280';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['store_id'] = 6;
        $data['page_no'] = 1;
        $data['progress'] = '1,5,10';
        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        var_dump($json_param);
        echo '<br />';
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr['response']);
    }

    public function test_get_order_detail()
    {
        $url = AnUrl('api/1/order/get_order_detail');
        $data['token'] = 'd4d70f2f318c962c1f32372eea72572d';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['store_id'] = 260;
        $data['order_id'] =201605111586;
        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;

    }

    public function test_update_order_progress()
    {
        $url = AnUrl('api/1/order/update_order_progress');
        $data['token'] = '09f58b04c2ee11ed4c49efc39f4f1931';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['store_id'] = 6;
        $data['order_id'] = order_helper::order_id_encode('148');
        $data['progress'] = 10;
        $data['reason']   = '不想买了';
        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        var_dump($json_param);
        echo '<br />';
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr);
    }

    public function test_get_prev_order_detail()
    {
        $url = AnUrl('api/1/order/get_prev_order_detail');
        $data['token'] = '1728b7911cd4ec555f7b9469c6c1e730';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['store_id'] = "6";
        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        var_dump($json_param);
        echo '<br />';
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr);
    }

    public function test_change_order_pay_status()
    {
        $url = AnUrl('api/1/order/change_order_pay_status');
        $data['token'] = 'ffdd73cced8274560d0560078b6b4194';
        $data['time']  = time();
        $data['source'] = 1001;
        $user_info = user_helper::get_user_info_by_token($data['token']);

        $order_ids = _model('order')->getFields('id', array('agency_id'=>$user_info['id'], 'is_pay'=>1), ' ORDER BY `id` DESC LIMIT 0,1');
        $data['order_id'] = order_helper::order_id_encode($order_ids[0]);
        $data['is_pay']   = Request::getParam('is_pay', 0);
        $data['sign']  = api_helper::encode_sign($data);
        $res = AnCurl::exec($url, 'POST', $data);
        echo '<pre>';
        var_dump($res);
    }

    // public function test_create_user()
    // {
    //     $user_info = array(
    //             'user_name' => 'test_zamseam2',
    //         );
    //     $return_param = user_helper::create_user($user_info, 5);
    //     var_dump($return_param);
    // }

    // public function test_get_order_detail_func()
    // {
    //     $order_info = order_helper::get_order_detail(56);
    //     var_dump($order_info);
    // }
    //
    public function test_add_message()
    {
        // $return_status = message_center_helper::get_config_add_message($config_type, $replace_arr, $user_id, $app_type = 'manage', $res_id = '', $is_message = 0, $message_res_name = 'arrival');
        $replace_arr = array(
                'store_name' => '哥哥的店铺',
                'order_id'   => '12345600'
            );
        $return_status = message_center_helper::get_config_add_message('store_delivery_finished', $replace_arr, '44874', 'store', '909090', 1, 'arrival');
        var_dump($return_status);
    }

    public function test_add_sales()
    {
        $order_num = order_helper::get_store_order_num(1);
        var_dump($order_num);
        // var_dump(goods_helper::add_sales('34', '83', '14', '10'));
        // var_dump(goods_helper::subtract_stock('34', '83', '14', '10'));
    }

    public function test_get_cup_num() {
        $data = cup_helper::get_dealer_cup_num(3, 4, array('2' => '2', '3' =>'2'), 0);
        var_dump($data);
    }

    public function test_add_sale_record()
    {
        var_dump(_widget('order')->add_sale_record('142', '15', 20));
    }

}
?>