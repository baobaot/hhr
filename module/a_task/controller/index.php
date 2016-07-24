<?php

/**
 * xdq
 */
class Action
{
    //给手机发验证码
    public function send_user() {
        $mobile = Request::getParam('id');


        // 敬爱的合伙人${name}，您的抱抱币 ${bbcoin_num}个 已核实并发放到您的APP账户中，可在合伙人端首页左上角名字处查看，抱抱币可用于抵扣进货，将在${month}月发布的最新版本内开放使用，目前仅供查询，请留意最新版发布告知并及时下载，抱抱币如有疑问请联系${phone_num} 转${turn_to}。感谢您的支持，谢谢。
        // 将在5月发布的最新版本内开放使用，目前仅供查询，请留意最新版发布告知并及时下载，抱抱币如有疑问请联系400-865-0003 转6。感谢您的支持，谢谢。

        $msg_arr['month'] = '5';
        $msg_arr['phone_num'] = '400-865-0003';
        $msg_arr['turn_to'] = '6';


        aliysms_helper::sms_send('抱抱堂', $msg_arr, $dealer_user_info['mobile'], 'financial_confirm_collection_dealer');
        message_center_helper::get_config_add_message('financial_confirm_collection_dealer', $msg_arr, $dealer_user_info['id'], 'manage', $order_no, 1, 'arrival');

        echo '发送成功';
    }


    public function index() {
        $module_path = join('/', array_slice(explode('/', substr(dirname(__FILE__), 0, -11)), -2, 2));

        Response::assign('module_path', $module_path);
        Response::display('login.html');
    }


    public function login() {
        $id = Request::getParam('id', 0);
        $code = Request::getParam('code', 0);

        $codetext = 0;//从session取

        if ($code != $codetext) {
            return false;
        }


        $userinfo = _model('user')->getList(array('user_id' => $id));
        if (!$userinfo) {
            return false;
        }

        $storeinfo = _model('store')->getList(array('cinema_assistant_id' => $userinfo['cinema_assistant_id']));
        if (!$storeinfo) {
            return false;
        }

        $storeinfo['title'];
        $storeinfo['title_branch'];
        $storeinfo['address'];

        if ($storeinfo) {
            foreach ($storeinfo as $k => $v) {
                //用户对应的所有门店
                $storelist[$k]['store'] = $storeinfo['title'] . $storeinfo['title_branch'];

            }
        }


        $list['storelist'] = $storelist;
        $list['user_id'] = $storeinfo['cinema_assistant_id'];
        $list['user_name'] = $userinfo['nickname'];


        Response::assign('list', $list);
        Response::display('task.html');
    }


    public function upload() {

        $id = Request::getParam('id', 0);        //id
        $store = Request::getParam('store', 0);    //门店
        $image = Request::getParam('image', 0);    //门店对应的图片


        if ($code != $codetext) {
            return false;
        }


        //调用  upload_img接口


        $userinfo = _model('user')->getList(array('user_id' => $id));
        if (!$userinfo) {
            return false;
        }

        $info = array(
            'userid_id' => $store_id,
            'store' => $store,
            'src' => $image,
            'reason' => $reason
        );


        $storeinfo = _model('store')->create(array('cinema_assistant_id' => $userinfo['cinema_assistant_id']));
        if (!$storeinfo) {
            return false;
        }


        $storeinfo['title'];
        $storeinfo['title_branch'];
        $storeinfo['address'];

        if ($storeinfo) {
            foreach ($storeinfo as $k => $v) {

                // 旗下员工列表
                $storelist[$k]['store'] = $storeinfo['title'] . $storeinfo['title_branch'];

            }
        }


        $list['storelist'] = $storelist;
        $list['user_id'] = $storeinfo['cinema_assistant_id'];
        $list['user_name'] = $userinfo['nickname'];


        Response::assign('list', $list);
        Response::display('task.html');
    }


}

?>