<?php
/**
 * alltosun.com 新浪微博登录接口 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 张元昊 (zhangyh@alltosun.com) $
 * $Date: 2014-11-5 下午3:26:21 $
 * $Id$
*/

class Action
{
    private $appid;
    private $appkey;
    private $callback;
    private $user_id;
    private $password;
    private $hash;

    function __construct()
    {
        $openapi = Config::get('openapi');
        $this->appid = $openapi['sinaweibo'][0];
        $this->appkey = $openapi['sinaweibo'][1];
        $this->callback = $openapi['sinaweibo'][2];
        $this->hash = user_helper::random_hash(6);
    }

    function __call($action = "", $params = array())
    {
        $isBind = Request::Get('bind', 0);

        if(user_helper::get_user_id() && !$isBind) {
            return array('您已经登录过了。', 'error', AnUrl('user/setting'));
        }

        if($isBind) {
            $check_info = "https://api.weibo.com/oauth2/authorize?client_id=".$this->appid. "&redirect_uri=".$this->callback."&forcelogin=true";
        } else {
            $check_info = "https://api.weibo.com/oauth2/authorize?client_id=".$this->appid. "&redirect_uri=".$this->callback;
        }
        
        $rfUrl = Request::Get('rfUrl', '');
        if($isBind) {
            $_SESSION['bind'] = $isBind;
            if(!user_helper::get_user_id()) {
                unset($_SESSION['bind']);
                return array('您需要先登录才可以绑定第三方帐号。', 'error', AnUrl('user/login'));
            }
            
        } else {
            $_SESSION['bind'] = 0;
        }

        if(!isset($_SESSION['login_callback'])) {
            $_SESSION['login_callback'] = user_helper::get_jump_url($rfUrl);
        }
        
        Response::redirect($check_info);
    }

    public function callback()
    {
        $code = Request::Get('code', '');

        if(!$code) {
            return array('对不起，授权信息错误，请重试！', 'error', user_helper::get_jump_url());
        }

        $graph_url = "https://api.weibo.com/oauth2/access_token?client_id=".$this->appid."&client_secret=".$this->appkey."&grant_type=authorization_code&code=".$code."&redirect_uri=".$this->callback;
        $str  = curl_request($graph_url, 'post');
        $connect_info = json_decode($str, true);
        if(!$connect_info['uid']) {
            return array('对不起，授权信息错误，请重试！', 'error', user_helper::get_jump_url());
        } else {
            $connect_user = _uri('connect', array('connect_user_id' => $connect_info['uid']));
            // @TODO更新头像信息
            $connect_user_info = $this->get_connect_user_info($connect_info);
            if(!$connect_user) {
                $info = array(
                    'connect_user_id' => $connect_info['uid'],
                    'connect_site_id' => 1,
                    'user_name'       => $connect_user_info['user_name'],
                    'access_token'    => $connect_info['access_token'],
                    'expires_time'    => time() + $connect_info['expires_in'],
                    'is_bind'         => '0'

                );
                if($_SESSION['bind']) {
                    if(!user_helper::get_user_id()) {
                        return array('对不起，您还未登录！', 'error', user_helper::get_jump_url());
                    }
                    $info['user_id'] = user_helper::get_user_id();
                    $connect_id = _model('connect')->create($info);
                    if($connect_id) {
                        unset($_SESSION['bind']);
                        return array('绑定成功！', 'success', AnUrl('user/setting/account_bind'));
                    }
                }
                $connect_id = _model('connect')->create($info);
                $_SESSION['associatedConnectInfo']['id'] = $connect_id;
                $_SESSION['associatedConnectInfo']['type'] = 'sinaweibo';
                $_SESSION['associatedConnectInfo']['user_info'] = $connect_user_info;
                Response::redirect(AnUrl('openapi/choose_bind'));
            } else {

                //更新第三方connect信息
                $connect_update_info = array(
                    'user_name'       => $connect_user_info['user_name'],
                    'access_token'    => $connect_info['access_token'],
                    'expires_time'    => time() + $connect_info['expires_in']
                    );
                _model('connect')->update($connect_user['id'], $connect_update_info);

                if(!$connect_user['user_id']) {
                    if($_SESSION['bind']) {
                        if(!user_helper::get_user_id()) {
                            return array('对不起，您还未登录！', 'error', user_helper::get_jump_url());
                        }
                        $affected = _model('connect')->update($connect_user['id'], array('user_id' => user_helper::get_user_id()));
                        if($affected) {
                            unset($_SESSION['bind']);
                            return array('绑定成功！', 'success', AnUrl('user/setting/account_bind'));
                        }
                    }
                    $_SESSION['associatedConnectInfo']['id'] = $connect_user['id'];
                    $_SESSION['associatedConnectInfo']['type'] = 'sinaweibo';
                    $_SESSION['associatedConnectInfo']['user_info'] = $connect_user_info;
                    Response::redirect(AnUrl('openapi/choose_bind'));
                } else {
                    if($_SESSION['bind']) {
                        unset($_SESSION['bind']);
                        return array('此新浪微博帐号已经被其他帐号绑定过了', 'error', AnUrl('user/setting/account_bind'));
                    }
                    $this->user_id = $connect_user['user_id'];
                    $user_info = _uri('user', $this->user_id);
                    $info = array(
                            'nickname'         =>    $connect_user_info['user_name'],
                            'nickname_base64'  =>    base64_encode($connect_user_info['user_name']),
                            'user_from'        =>    'sinaweibo',
                            'last_login_time'  =>    date('Y-m-d H:i:s', time())
                    );
                    if(empty($user_info['nickname'])) {
                        $info['nickname'] = $connect_user_info['user_name'];
                    }
                    if(empty($user_info['avatar'])) {
                        $info['avatar'] = $connect_user_info['avatar'];
                    }
                    _model('user')->update($this->user_id, $info);
                    $return_info = $this->user_login($this->user_id);
                    if($return_info['info'] != 'error') {
                        echo $return_info;
                    } else {
                        return($return_info['msg']);
                    }
                }
            }
        }        
    }

    private function user_login($user_id)
    {
        // 本站登录，写入session
        $user_info = _uri('user', $user_id);
        user_helper::session_update($user_info, 'sinaweibo');

        //同步登录ucenter
        $callback = $_SESSION['login_callback'];
        $return_info = user_helper::uc_login($user_info['uc_id'], '', $callback,0,1);
        return $return_info;
    }

    private function get_connect_user_info($connect_info)
    {

        $graph_url = "https://api.weibo.com/2/users/show.json?access_token=".$connect_info['access_token']."&uid=".$connect_info['uid'];
        $str  = curl_request($graph_url, 'get');
        $connect_info = json_decode($str, true);

        if(!$connect_info || !empty($connect_info['error_code'])) {
            return array('获取新浪微博用户头像失败', 'error', AnUrl('user/login'));
        }

        return array(
                'avatar'    => $connect_info['avatar_large'],
                'user_name' => $connect_info['screen_name']
        );
    }
}

?>