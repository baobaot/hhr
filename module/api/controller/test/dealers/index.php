<?php
/**
* alltosun.com 经销商测试接口
* ============================================================================
* 版权所有 (C) 2009-2015 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 张元昊 (zhangyh@alltosun.com) $
* $Date: 2015-12-09 14:55:41 $
* $Id$
*/

require 'helper/AnCurl.php';
class Action
{
    public function test_create_marketing()
    {
        @$sign_param = array(
            'marketing_id' => $marketing_id,
            'realname'     => $realname,
            'bank_name'    => $bank_name,
            'bank_cardno'  => $bank_cardno,
            'idcard'       => $idcard,
            'gender'       => $gender,
            'email'        => $email,
            'qq'           => $qq,
            'weixin'       => $weixin,
            'department'   => $department,
            'job'          => $job
        );
        
        echo json_encode($sign_param);
    } 
    
    /**
     * 测试更新仓库地址
     */
    public function test_delete_dealer_address()
    {
        $url = AnUrl('api/1/dealers/delete_dealer_address');

        // 加密参数
        $data = array(
                'address_id'     => 54
        );

        $data['token'] = 'ffdd73cced8274560d0560078b6b4194';
        $data['source'] = 1001;
        $data['time'] = time();
        $data['sign'] = api_helper::encode_sign($data);
        $res = AnCurl::exec($url, 'POST', $data);
        echo $res;
    }

    /**
     * 测试更新仓库地址
     */
    public function test_update_dealer_address()
    {
        $url = AnUrl('api/1/dealers/update_dealer_address');

        // 加密参数
        $data = array(
                'province_code'     => '110000',
                'city_code'         => '110100',
                'county_code'       => '110102',
                'dealer_address'    => '领地office B座 110122',
                'dealer_name'       => '王德康112',
                'dealer_mobile'     => '18618155653',
                'address_id'        => 67
        );

        $data['token'] = 'ffdd73cced8274560d0560078b6b4194';
        $data['source'] = 1001;
        $data['time'] = time();
        $data['sign'] = api_helper::encode_sign($data);
        $res = AnCurl::exec($url, 'POST', $data);
        echo $res;
    }

    /**
     * 测试提交支付凭证
     */
    public function test_trade_payoff_voucher()
    {
        $url = AnUrl('api/1/dealers/trade_payoff_voucher');

        $mobile                = Request::getParam('mobile', '15555555555');
        $data['order_id']      = Request::getParam('order_id', 0);
        $data['payoff_person'] = Request::getParam('payoff_person', '阿迪发达');
        $data['payoff_time']   = Request::getParam('payoff_time', '2016-06-16');
        $data['payoff_extra']  = Request::getParam('payoff_extra', '');

        $user_info = user_helper::get_user_info_by_mobile($mobile);
        $data['token'] = $user_info['token'];
        $data['source'] = 1001;
        $data['time'] = time();
        $data['sign'] = api_helper::encode_sign($data);
        $res = AnCurl::exec($url, 'POST', $data);
        echo '<pre>';
        var_dump($res);
    }

    public function test_store_to_market()
    {
        $url = AnUrl('api/1/dealers/store_to_market'); $data['token'] = 'ffdd73cced8274560d0560078b6b4194';
        $data['time']   = time();
        $data['source'] = 1001;
        // ,45229, 45231
        $data['owner_ids'] = json_encode(array(45380));
        $data['market_id'] = 45412;
        $data['to_agency'] = -1;

        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }

    public function test_create_people()
    {
        $url = AnUrl('api/1/dealers/create_people');
        $data['token'] = '555';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $data['realname'] = '张元昊';
        $data['mobile'] = '15010951510';
        $data['qq'] = '353182225';
        $data['idcard'] = '142732199702240811';
        $data['gender'] = '1';
        // $data['bank_name'] = '1';
        // $data['bank_cardno'] = '6222122232122312312';
        $json_param = AnCurl::exec($url, 'POST', $data);
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr);
    }

    public function test_get_people_list()
    {
        $url = AnUrl('api/1/dealers/get_people_list');
        $url = 'http://app.baobaot.com/api/1/dealers/get_people_list&powerby=alltosun&debug=1&cache=0';
        $data['token'] = 'b1f098878b92227e2d35be9258cea748';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']   = api_helper::encode_sign($data);
        //$data['t']      = 1;
        //$data['marketing_id'] = 45353;
        $json_param     = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }

    public function test_get_people_detail()
    {
        $url = 'http://app.baobaot.com/api/1/dealers/get_people_detail';
        $data['token'] = '66b230179eb7850bc11a4ea76a154936';
        $data['marketing_id'] = 45353;
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
    }

    public function test_save_people_info()
    {
        $url = AnUrl('api/1/dealers/save_people_info');
        $data['token'] = '555';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $data['marketing_id'] = 44616;
        $data['realname'] = '张元昊';
        $data['mobile'] = '15010951510';
        $data['qq'] = '353182222';
        $data['idcard'] = '142732199702240811';
        $data['gender'] = '0';
        // $data['bank_name'] = '2';
        $data['email'] = 'admin2@guizai.net';
        // $data['bank_cardno'] = '62221222321222233';
        $json_param = AnCurl::exec($url, 'POST', $data);
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr);
    }

    // @wangdk 说是不用了，待删除
    public function test_remove_people()
    {
        $url = AnUrl('api/1/dealers/remove_people');
        $data['token'] = '555';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $data['marketing_id'] = 44616;
        $data['other_marketing_id'] = 44524;
        $json_param = AnCurl::exec($url, 'POST', $data);
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr);
    }

    public function test_get_goods_list()
    {
        $url = AnUrl('/api/1/dealers/get_goods_list');
        $data['token'] = 'b1180323cb848aaa4590a7c43a130162';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['page'] = 1;
        $data['sign']  = api_helper::encode_sign($data);
        $data['v'] = 2.0;
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }

    public function test_get_goods_stock()
    {
        $url = AnUrl('api/1/dealers/get_goods_stock');
        $data['token'] = '1afefc1681f9c0715cf2c2b55eeec280';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['page'] = 1;
        $data['sign']  = api_helper::encode_sign($data);

        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }

    public function test_edit_goods_price()
    {
        $url = AnUrl('api/1/dealers/edit_goods_price');
        $data['token'] = '0adcbebe02e3c1a308d5665fa4fd041b';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $goods_list = array(
                array(
                    'goods_id'   => '14',
                    'sku_id'     => '83',
                    'edit_price' => '171.00'
                ),
                array(
                    'goods_id'   => '12',
                    'sku_id'     => '85',
                    'edit_price' => '165.00'
                )
        );
        $data['goods_list'] = json_encode($goods_list);
        $data['store_id'] = 3;
        $json_param = AnCurl::exec($url, 'POST', $data);
        var_dump($json_param);
        echo '<br />';
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr);
    }

    public function test_shelves_goods()
    {
        $url = AnUrl('api/1/dealers/shelves_goods');
        $data['token'] = '909090';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $data['goods_id'] = 14;
        $data['sku_id'] = 83;
        $json_param = AnCurl::exec($url, 'POST', $data);
        var_dump($json_param);
        echo '<br />';
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr);
    }

    public function test_edit_addon_price()
    {
        $url = AnUrl('api/1/dealers/edit_addon_price');
        $data['token'] = '909090';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $data['owner_id'] = 44525;
        $data['edit_addon_price'] = '5.00';
        $json_param = AnCurl::exec($url, 'POST', $data);
        var_dump($json_param);
        echo '<br />';
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr);
    }

    public function test_get_delivery_list()
    {
        $url = AnUrl('api/1/dealers/get_delivery_list');
        $data['token']    = 'ffdd73cced8274560d0560078b6b4194';
        $data['time']     = time();
        $data['source']   = 1001;
        $data['page']     = 1;
        $data['progress'] = 15;
        $data['sign']     = api_helper::encode_sign($data);
        $data['v']        = 2.0;
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;

    }

    public function test_assigned_order()
    {

        $url = AnUrl('api/1/dealers/assigned_order');
        $data['token'] = '909090';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $data['order_no'] = '201512171162';
        // $data['assigned_id'] = 44524;
        $data['other_assigned_mobile'] = '18101386264';
        $data['other_assigned_name'] = '马占文';
        $json_param = AnCurl::exec($url, 'POST', $data);
        var_dump($json_param);
        echo '<br />';
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr);
    }

    public function test_trade_order()
    {
        $url = AnUrl('api/1/dealers/trade_order');
        $data['token'] = '9dcf2654c95f13c6e982c025627a69f2';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $data['store_id'] = 1;
        $order_goods_list = array(
                array(
                    'goods_id'  => '14',
                    'sku_id'    => '83',
                    'goods_num' => '50'
                ),
                array(
                    'goods_id'  => '12',
                    'sku_id'    => '85',
                    'goods_num' => '50'
                )
        );
        $data['order_goods_list'] = json_encode($order_goods_list);
        $cup_list = array(
                array(
                    'cup_type'  => '1',
                    'box_num'   => '50'
                ),
                array(
                    'cup_type'  => '2',
                    'box_num'   => '50'
                )
            );
        $data['cup_list'] = json_encode($cup_list);
        $data['price'] = '12000.00';
        $data['test_in'] = 1;
        $data['mobile'] = '15010951593';
        $data['pay_type'] = 1;
        $data['deliver_type'] = 1;
        $data['order_type'] = 1;
        // $data['cup_type'] = 15;
        $data['note'] = '这是备注';
        $json_param = AnCurl::exec($url, 'POST', $data);
        var_dump($json_param);
        // echo $json_param;
        $new_json_arr = json_decode($json_param, true);
        var_dump($new_json_arr);
    }

    // 初始化库存
    public function test_init_stock()
    {
        $url = AnUrl('api/1/dealers/init_stock&cache=0');
        $data['token'] = '9dcf2654c95f13c6e982c025627a69f2';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['store_id'] = 8;
        $init_goods_list = array(
                array(
                    'goods_id'  => '14',
                    'sku_id'    => '83',
                    'goods_num' => '50'
                )
        );
        $data['init_goods_list'] = json_encode($init_goods_list);
        $init_cup_list = array(
                1 => 1,
                2 => 1,
                3 => 1,
                4 => 1,
                5 => 1,
                6 => 1
        );
        $data['init_cup_list'] = json_encode($init_cup_list);
        $data['sign']  = api_helper::encode_sign($data);
        $data['test_in']  = 1;
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }

    // 测试经销商仓库地址列表
    public function test_get_dealer_address_list()
    {
        $url = AnUrl('api/1/dealers/get_dealer_address_list');
        $mobile = Request::getParam('mobile', '18181818181');
        $user_list = user_helper::get_user_list_by_mobile($mobile);
        echo '<pre>';
        var_dump($user_list);
        $user_info = $user_list[0];
        $data['token'] = $user_info['token'];
        $data['source'] = '1001';
        $data['time'] = time();
        $data['sign'] = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }


}
?>