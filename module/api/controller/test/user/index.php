<?php
/**
 * alltosun.com 用户接口测试 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: zhangyh (zhangyh@alltosun.com) $
 * $Date: 2015-11-30 15:29:22 $
 * $Id$
 */

require 'helper/AnCurl.php';
class Action
{
    public function test_login_auth()
    {
        $url = AnUrl('api/1/user/login_auth');
        $data['time']   = time();
        $data['source'] = 1001;
//         $data['user_name'] = '1521086589801';
        $data['user_name'] = '18844100485';
//         $data['password'] = '312294';
        $data['password'] = '101319';
        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        var_dump($json_param);
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr);
    }

    public function test_get_user_info()
    {
        $url = AnUrl('api/1/user/get_user_info');
        $data['token'] = 'a62087abfbd606cc07c8917dd21bc643';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }

    public function test_back_password()
    {
        $url = AnUrl('api/1/user/back_password');
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $data['user_name'] = '15010951593';
        $json_param = AnCurl::exec($url, 'POST', $data);
        var_dump($json_param);
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr);
    }

    public function test_check_code()
    {
        $url = AnUrl('api/1/user/check_code');
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $data['user_name'] = '15010951593';
        $data['code'] = '5016';
        $json_param = AnCurl::exec($url, 'POST', $data);
        var_dump($json_param);
        $new_json_arr = json_decode($json_param, true);
        // var_dump($new_json_arr['response'][1]['sku_list'][0]['property'][2]['value_list']);
        var_dump($new_json_arr);
    }

    // gaoa add 测试经销商首页
    public function test_agency_index()
    {
        $url = 'http://app.baobaot.com/api/1/user/agency_index';
        $data['time']   = time();
        $data['source'] = 1001;

        $data['token'] = Request::getParam('token', '3fe734447094c69d01be485568760d7e');
        $data['sign']  = api_helper::encode_sign($data);

        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;

    }


    /**
     * 根据手机号获取门店类型用户信息
     */
    public function get_store_user_info()
    {
        $mobile = Request::getParam('mobile', '18844100485');
        $user_info = _uri('user', array('mobile'=>$mobile));


        // 根据用户id获取用户角色
        $role_id = user_helper::get_user_role_id($user_info['id']);

        if ($role_id == user_config::AGENCY) {
            $store_info = _uri('store', array('agency_id'=>$user_info['id']));
        } elseif($role_id == user_config::MARKETING) {
            $store_info = _uri('store', array('marketing_id'=>$user_info['id']));
        } elseif ($role_id == user_config::STORE_MANAGER) {
            $store_info = _uri('store', array('user_id'=>$user_info['id']));
        } elseif ($role_id == user_config::STORE_OWNER) {
            $store_info = _uri('store', array('user_id'=>$user_info['id']));
        }

        echo '<pre>';
        print_r($store_info);
        echo '<hr/>';
        echo '门店类型:';
        if ($store_info) {
        	echo store_config::$status_arr[$store_info['type']];
        }


        echo '<hr/>';

        print_r($user_info);
        echo '</pre>';
    }




    // gaoa add 测试经销商首页
    public function test_marketing_index()
    {
        $url = 'http://app.baobaot.com/api/1/user/marketing_index';
        $data['time']   = time();

        $data['source'] = 1001;

        $data['token'] = Request::getParam('token', '62b4432e0bdb8a72d368433770ad38c5');
//         $data['user_name'] = Request::getParam('user_name', '18844100485');
        $data['sign']  = api_helper::encode_sign($data);

        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;

    }

    /**
     * 测试本地首页接口
     */

    public function test_check_sign()
    {
        // 用户身份
        $token = an_request('token');
        $check_params = array(
                'user_name' => '18611823713',
                'password'  => '111111',
                'device_id' => '070da9c2062'
            );
        // 签名验证
        $params = array(
            'token'  => '',
            'time'   => '1451458939019',
            'source' => '1002',
            'key'    => api_config::$source_key
        );
        $params = array_merge($params, $check_params);
        ksort($params, SORT_STRING);
        $params_str = join($params, '');
       // echo $params_str;
        $real_sign = md5($params_str);
        var_dump($real_sign);
    }

    public function test_get_agency_trade_order_num()
    {
        $user_id = 44784;
        $num = stat_helper::get_agency_trade_order_num($user_id);
        echo $num;
    }

    // 终端首页数据
    public function test_manager_index()
    {
        $url = 'http://app.baobaot.com/api/1/user/manager_index';
        $data['time']   = time();
        $data['source'] = 1001;

        $data['token'] = 'c48afe03f46a1795dce99bddc01e00c4';
        $data['store_id'] = '75';
        $data['sign']  = api_helper::encode_sign($data);

        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }

    public function test_get_soter()
    {
       echo '<pre>';
       print_r(_model('store')->getList(array('id'=>2)));
    }

    public function test_clear_mobile()
    {
        $user_name = array('18101386264');
        $filter = array(
                'mobile' => $user_name
        );
        $info = _model('user')->read($filter);
        if ($info) {

            _model('user_store')->delete(array('user_id'=>$info['id']));
            an_dump(_model('store')->delete(array('user_id'=>$info['id'])));
            an_dump(_model('user')->delete($info['id']));
            an_dump(_model('user')->delete(array('store_parent_id'=>$info['id'])));
        }
    }
}
?>