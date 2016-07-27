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

require 'helper/AnCurl.php';
class Action
{
    public function test_store_type()
    {
        $arr = array('flag'=>0, 'message'=>'success', 'response'=>store_config::$type_arr);
        echo json_encode($arr);
    }
    
    public function test_get_baobaob_rule_text()
    {
        $url = AnUrl('api/1/store/get_baobaob_rule_text');;
        $data['token'] = 'ffdd73cced8274560d0560078b6b4194';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }

    public function test_del_user_store()
    {
        $url = AnUrl('api/1/store/del_user_store');;
        $data['token'] = 'ffdd73cced8274560d0560078b6b4194';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['owner_id'] = 45553;
        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }

    public function test_get_user_store()
    {
        $url = AnUrl('api/1/store/get_user_store');
        $data['token'] = 'ffdd73cced8274560d0560078b6b4194';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['owner_id'] = 45107;
        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }

    public function test_get_agency_store_info()
    {
        $url = AnUrl('api/1/store/get_agency_store_info');
        $data['token'] = 'b1180323cb848aaa4590a7c43a130162';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);
        $data['v']  = '1.7';
        echo $json_param;

    }


    public function format_cover()
    {
        $store_list = _model('store')->getList(array('cover != '=>''));
        if ($store_list) {
        	foreach ($store_list as $k=>$v) {
        	    $cur_store_id = $v['id'];
        	    $new_cover = str_replace('http://baobaotang.alltosun.net/static/upload', '', $v['cover']);
        	    $v['cover'] = $new_cover;
        	    _model('store')->update($cur_store_id, $v);
        	}
        }

    }

    /**
     * 测试获取撤店理由列表
     */
    public function test_stop_reason_list()
    {
        $url = AnUrl('api/1/store/stop_reason_list');
        $data['token'] = '0adcbebe02e3c1a308d5665fa4fd041b';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $json_param = AnCurl::exec($url, 'POST', $data);

       	echo $json_param;
    }

    public function test_is_username()
    {
        var_dump(user_helper::is_username_unique(18611265934));
    }

    public function test_list_agency_user_stores()
    {

        $url = AnUrl('/api/1/store/list_agency_user_stores');
       // $url = 'http://app.baobaot.com/api/1/store/list_agency_user_stores&powerby=alltosun&debug=1&cache=0';
        $data['token'] = 'a62087abfbd606cc07c8917dd21bc643';
       // $data['token'] = '2618340a3735fa4ed64b4903a0cd4802';
        $data['time']   = time();
        $data["page_no"] = 1;
        $data['page_size'] = 0;
        $data['type']  = 0;
        $data['status'] = 1;
        $data['only_chain_shop'] = 0;
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        $data['unset'] = 1;
        //$data['v'] = 2.0;

        $json_param = AnCurl::exec($url, 'POST', $data);

        echo $json_param;

    }


    public function test_list_agency_owner_stores()
    {
        /**
         * {
         "only_chain_shop" = 0;
         "page_no" = 1;
         "page_size" = 0;
         sign = a3673c9bfe3972e2758403ceaa18b864;
         source = 1001;
         status = 1;
         time = 1451565806;
         token = 0adcbebe02e3c1a308d5665fa4fd041b;
         type = 0;
         }

         */
        $url = AnUrl('/api/1/store/list_agency_owner_stores');
        $data['token'] = Request::getParam('token', '0adcbebe02e3c1a308d5665fa4fd041b');
        $data['time']   = time();
//         $data["page_no"] = 1;
//         $data['page_size'] = 0;
//         $data['type']  = 0;
        $data['status'] = Request::getParam('status', -1); // 1:试运营 2 正常 3:暂停 -1是全部
        $data['owner_id'] = Request::getParam('owner_id', 44784);
//         $data['only_chain_shop'] = 0;
        $data['source'] = 1001;
        $data['sign']  = api_helper::encode_sign($data);
        echo '<pre>';
        print_r($data);
        echo '</pre>';
        $json_param = AnCurl::exec($url, 'POST', $data);

//         echo $json_param;
        var_dump($json_param);

    }

    public function test_create_user()
    {
        $url = 'http://app.baobaot.com/api/1/store/create_store&powerby=alltosun&debug=1&cache=0';

        $data['token']  = '09c41136bc85e4888656aad5beaf97e8';
        $data['time']   = '1459515987';
        $data['source'] = 1001;
        $data['owner_id']      = '47256';
        $data['mobile']        = 13652198610;
        $data['name']          = ' 黄金雪';
        $data['title']         = 'vQ鲜榨果汁';
        $data['title_branch']  = '恒隆店';
        $data['type']          = "110";
        $data['address_code']  = '120101';
        $data['address']       = '天津市和平区劝业场街道和平影都(新华路店)';
        $data['longitude']     = '117.200565';
        $data['latitude']      = '39.124676';
        $data['cover']         = '2016/04/01/56fe01925991414594871221686.png';


        $data['sign']  = api_helper::encode_sign($data);
        print_r($data);
        exit;
        $json_param = AnCurl::exec($url, 'POST', $data);
        echo $json_param;
    }

    /**
     * 签约门店
     */
    public function test_create_user_store()
    {
        $url = AnUrl('/api/1/store/create_user_store');
        $data['token']  = '0adcbebe02e3c1a308d5665fa4fd041b';
        $data['time']   = time();
        $data['source'] = 1001;
        $data['name'] = 'wangdk';
        $data['mobile'] = 18618155653;
        $data['title'] = 'wangdk';
        $data['cert_type'] = Request::getParam('cert_type', 0);
        $data['cert_idcard_front'] = Request::getParam('cert_idcard_front', '2016/01/08/568f8440adbc814522460809919.png');
        $data['cert_idcard_back']  = Request::getParam('cert_idcard_back', '2016/01/08/568f84453068814522460857820.png');
        $data['cert_company']      = Request::getParam('cert_company', '2016/01/08/568f84349090f14522460681904.png');
        $data['sign']  = api_helper::encode_sign($data);

        echo '<pre>';
        print_r($data);
        echo '</pre>';
        $json_param = AnCurl::exec($url, 'POST', $data);

        var_dump($json_param);

    }

    /**
     * 测试新签约总店接口
     */
    public function test_create_new_user_store()
    {
        $url = AnUrl("api/1/store/create_new_user_store");
        // 总店信息
        $name              = an_request('name', '妖灵药阿哥');
        $mobile            = trim(an_request('mobile', '15555555101'));
        $title             = an_request('title', '测试接口签约总店');
        $type              = an_request('type', 110);
        $cert_type         = an_request('cert_type', 0);
        $cert_idcard_front = an_request('cert_idcard_front', '/2016/03/30/1459320712489.png');
        $cert_idcard_back  = an_request('cert_idcard_back', '/2016/03/30/14593207037111.png');
        $cert_company      = an_request('cert_company', '/2016/03/30/14593206776225.png');

        // 分店信息
        $title_branch      = an_request('title_branch', '主店');
        $address_code      = an_request('address_code', '110105');
        $address           = an_request('address', '北京市朝阳区北苑路靠近领地');
        $longitude         = an_request('longitude', '116.414329');
        $latitude          = an_request('latitude', '40.040227');
        $cover             = an_request('cover', '/2016/03/30/14593200889887.png');
        $token             = an_request('token', 'ffdd73cced8274560d0560078b6b4194'); // 签约人的token
        $source            = an_request('source', '1001');
        $time              = time();


        $data = array(
            // 总店店主名
            'name'              => $name,
            // 总店手机号
            'mobile'            => $mobile,
            // 门店名
            'title'             => $title,
            // 认证类型认证类型 0营业执照+身份证 1身份证
            'cert_type'         => $cert_type,
            // 身份证正面照
            'cert_idcard_front' => $cert_idcard_front,
            // 身份证背面照
            'cert_idcard_back'  => $cert_idcard_back,
            // 营业执照
            'cert_company'      => $cert_company,
            'title_branch'      => $title_branch,
            'type'              => $type,
            'address_code'      => $address_code,
            'address'           => $address,
            'longitude'         => $longitude,
            'latitude'          => $latitude,
            'cover'             => $cover,
            'token'             => $token,
            'source'            => $source,
            'time'              => $time
        );

        $data['sign'] = api_helper::encode_sign($data);

        $result = AnCurl::exec($url, 'post', $data);

        echo $result;
    }

    /**
     * 测试通过手机号获取店铺id
     */
    public function test_get_store_id_by_mobile_local()
    {
        $mobile      = Request::getParam('mobile', '');
        $is_owner    = Request::getParm('is_owner', 1);
        $store_order = Request::getParam('store_order', 1);
        var_dump(store_helper::get_store_id_by_mobile($mobile, $is_owner, $store_order));
    }

    /**
     * 测试绑定
     */
    public function test_bind_store_device_local()
    {

        $mobile      = Request::getParam('mobile', '');
        $is_owner    = Request::getParam('is_owner', 1);
        $store_order = Request::getParam('store_order', 1);
        $device_no   = Request::getParam('device_no', '');
        $status      = Request::getParam('status', 2);
        $store_id = store_helper::get_store_id_by_mobile($mobile, $is_owner, $store_order);
        var_dump(_widget('machine')->bind_store_device($store_id, $device_no, $status));

        echo '<hr/>';
        var_dump('store_device_record:');
        var_dump(_uri('store_device_record', array('status'=>$status, 'store_id'=>$store_id), 'ORDER BY `id` DESC'));
        echo '<hr/>';
        var_dump('store_device_relation:');
        var_dump(_uri('store_device_relation', array('status'=>$status, 'store_id'=>$store_id), 'ORDER BY `id` DESC'));
    }

    /**
     * 测试正式机绑定
     */
    public function test_bind_store_device()
    {
        $url = AnUrl('api/1/store/bind_store_device');

        $mobile      = Request::getParam('mobile', '');
        $is_owner    = Request::getParam('is_owner', 1);
        $store_order = Request::getParam('store_order', 1);
        $device_no   = Request::getParam('device_no', '');
        $status      = Request::getParam('status', 2);
        $store_id    = store_helper::get_store_id_by_mobile($mobile, $is_owner, $store_order);
        $store_info  = store_helper::get_store_info($store_id);
        $user_info   = user_helper::get_user_info($store_info['user_id']);
        var_dump(_widget('machine')->bind_store_device($store_id, $device_no, $status, '', ''));


        $data = array();
        $data['token']    = /* Request::getParam('token', 'c7cf0c103c8f37c0725c2a4ac3829598'); */ $user_info['token'];
        $data['source']   = Request::getParam('source', '1001');
        $data['time']     = time();
        $data['store_id'] = 45287;
        $data['status']   = $status;
        $data['unbind_reason'] = '';
        $data['device_no'] = $device_no;
        $data['extra']     = '';
        $data['sign']     = api_helper::encode_sign($data);

        echo '<pre>';
        var_dump($data);

        $json_param = AnCurl::exec($url, 'POST', $data);

        echo $json_param;
        echo '<hr/>';
        var_dump('store_device_record:');
        var_dump(_uri('store_device_record', array('status'=>$status, 'store_id'=>$store_id), 'ORDER BY `id` DESC'));
        echo '<hr/>';
        var_dump('store_device_relation:');
        var_dump(_uri('store_device_relation', array('status'=>$status, 'store_id'=>$store_id), 'ORDER BY `id` DESC'));
    }


    /**
     * 测试获取总店下分店的设备
     */
    public function test_get_store_device_num_list()
    {
        $url = AnUrl('api/1/store/get_store_device_num_list');


        $mobile      = Request::getParam('mobile', '');
        $is_owner    = Request::getParam('is_owner', 1);
        $store_order = Request::getParam('store_order', 1);

        $status      = Request::getParam('status', 2);
        $store_id    = store_helper::get_store_id_by_mobile($mobile, $is_owner, $store_order);

        $data = array();
        $data['token']    = Request::getParam('token', 'QAZWSX');
        $data['source']   = Request::getParam('source', '1001');
        $data['time']     = time();
        $data['store_id'] = 45287;
        $data['sign']     = api_helper::encode_sign($data);

        $json_param = AnCurl::exec($url, 'POST', $data);

        echo $json_param;
    }

    /**
     * 获取店铺状态
     */
    public function test_get_store_device()
    {
        $url = AnUrl('api/1/store/get_store_device');

        $mobile      = Request::getParam('mobile', '');
        $is_owner    = Request::getParam('is_owner', 1);
        $store_order = Request::getParam('store_order', 1);
        $store_user_id = Request::getParam('store_id', 0);

        $status      = Request::getParam('status', 2);
        if ($store_user_id) {
        	$store_id = $store_user_id;
        } else {
            $store_id = store_helper::get_store_id_by_mobile($mobile, $is_owner, $store_order);
        }

        $data = array();
        $data['token']    = Request::getParam('token', 'QAZWSX');
        $data['source']   = Request::getParam('source', '1001');
        $data['time']     = time();
        $data['store_id'] = 45287;
        $data['sign']     = api_helper::encode_sign($data);

        $json_param = AnCurl::exec($url, 'POST', $data);

        echo '<pre>';
        echo $json_param;

        echo json_encode(store_helper::get_store_device_list($store_id));

    }

    /*
     * 测试解绑方法
     */
    public function test_unbind_store_device()
    {
        $mobile      = Request::getParam('mobile', '');
        $is_owner    = Request::getParam('is_owner', 1);
        $store_order = Request::getParam('store_order', 1);
        $store_user_id = Request::getParam('store_id', 0);

        $status      = Request::getParam('status', 2);
        if ($store_user_id) {
            $store_id = $store_user_id;
        } else {
            $store_id = store_helper::get_store_id_by_mobile($mobile, $is_owner, $store_order);
        }

        var_dump(store_helper::unbind_store_device($store_id));

    }

    public function test_get_store_device_info_list()
    {
        $url      = AnUrl('api/1/store/get_store_device_info_list');
        $store_id = Request::getParam('store_id', 0);

        $data = array();
        $data['token']    = Request::getParam('token', '69461f8a9c7cabc9e92af9157dd869df');
        $data['source']   = Request::getParam('source', '1001');
        $data['time']     = time();
        $data['store_id'] = $store_id;
        $data['sign']     = api_helper::encode_sign($data);

        $res = AnCurl::exec($url, 'POST', $data);

        echo '<pre>';
        print_r($res);
    }

    public function test_get_store_device_list()
    {
        $url      = AnUrl('api/1/store/get_store_device_list');
        $store_id = Request::getParam('store_id', 0);
        $res_name = Request::getParam('res_name', '');

        $data = array();
        $data['token']    = Request::getParam('token', '69461f8a9c7cabc9e92af9157dd869df');
        $data['source']   = Request::getParam('source', '1001');
        $data['time']     = time();
        $data['store_id'] = $store_id;
        $data['res_name'] = $res_name;
        $data['sign']     = api_helper::encode_sign($data);

        $res = AnCurl::exec($url, 'POST', $data);

        echo '<pre>';
        print_r($res);
    }

    /**
     * 测试更新总店信息
     */
    public function test_update_user_store()
    {
        $url = AnUrl('api/1/store/update_user_store');
        // $owner_id, $name, $title, $cert_type, $cert_idcard_front, $cert_idcard_back, $cert_company
        $data['owner_id']          = Request::getParam('owner_id', 45207);
        $data['name']              = Request::getParam('name', '测试更新总店用户名');
        $data['title']             = Request::getParam('title', '测试更新总店-标题');
        $data['cert_type']         = Request::getParam('cert_type', 1);
        $data['cert_idcard_front'] = Request::getParam('cert_company','/2016/02/29/14567424314530.png');
        $data['cert_idcard_back']  = Request::getParam('cert_idcard_front','/2016/02/29/14567424588026.png');
        $data['cert_company']      = Request::getParam('cert_idcard_back','/2016/02/29/14567424484221.png');
        $data['token']             = Request::getParam('token', 'ffdd73cced8274560d0560078b6b4194');
        $data['source']            = Request::getParam('source', '1001');
        $data['time']              = time();
        $data['sign']              = api_helper::encode_sign($data);

        $res = AnCurl::exec($url, 'POST', $data);

        echo '<pre>';
        print_r($res);

    }

    /**
     * 测试更新分店信息
     */
    public function test_update_store_info()
    {
        $url = AnUrl('api/1/store/update_store_info');
        // $store_id, $name, $title_branch, $address_code, $address, $longitude, $latitude, $cover
        $data['store_id']          = Request::getParam('store_id', 56);
        $data['name']              = Request::getParam('name', '测试更新分店用户名');
        $data['title_branch']      = Request::getParam('title_branch', '测试更新分店-后缀');
        $data['address_code']      = Request::getParam('address_code', 110105);
        $data['address']           = Request::getParam('address','测试更新分店地址');
        $data['cover']             = Request::getParam('cover','/2016/02/29/14567424716439.png');
        $data['longitude']         = Request::getParam('longitude','116.41435000');
        $data['latitude']          = Request::getParam('latitude','40.04024700');
        $data['token']             = Request::getParam('token', 'ffdd73cced8274560d0560078b6b4194');
        $data['source']            = Request::getParam('source', '1001');
        $data['time']              = time();
        $data['sign']              = api_helper::encode_sign($data);

        $res = AnCurl::exec($url, 'POST', $data);

        echo '<pre>';
        print_r($res);

    }

}