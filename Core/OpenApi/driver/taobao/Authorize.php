<?php

/**
 * alltosun.com  Authorize.php
 * ============================================================================
 * 版权所有 (C) 2009-2012 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 宁海新 (ninghx@alltosun.com) $
 * $Date: 2012-9-18 下午5:42:36 $
 * $Id: Authorize.php 643 2013-02-07 12:16:41Z anr $
*/

class taobaoAuthorize
{
    private $callback;
    private $code;
    private $oauth;

    public function __construct($code = '')
    {
        $this->callback      = AnOpenApiAbstract::$callback;
        $this->code = $code;
        $this->oauth = new TopClient;
        $this->oauth->appkey = AnOpenApiAbstract::$akey;
        $this->oauth->secretKey = AnOpenApiAbstract::$skey;
    }

    public function authorize()
    {
        $result = array();

        $openapi_connect = AnOpenApiConnect::connect();
        $auth_status = $openapi_connect->checkAuth();
        $result['status'] = $auth_status;

        if ($auth_status != 'ok') {
            $result['url'] = 'https://oauth.taobao.com/authorize?response_type=code&client_id='.$this->oauth->appkey.'&redirect_uri='.$this->callback.'&view=server';
        }

        return $result;
    }

    public function callback()
    {
        if (!$this->code) {
            return false;
        }

        $params = array();
        $params['client_id']     = $this->oauth->appkey;
        $params['client_secret'] = $this->oauth->secretKey;
        $params['grant_type']    = 'authorization_code';
        $params['code']          = $this->code;
        $params['redirect_uri']  = $this->callback;

        $token_info_str = $this->oauth->curl('https://oauth.taobao.com/token', $params);
        $token = json_decode($token_info_str, true);

        //$token = $this->oauth->getAccessTokenFromCode($this->code);
        if (empty($token['access_token'])) {
            throw new AnException('authorize_fail');
        }

        $token['user_name'] = $token['taobao_user_nick'];
        $token['uid']       = $token['taobao_user_id'];

        // 调用回调函数的方法
        $openapi_connect = AnOpenApiConnect::connect();

        return $openapi_connect->saveAuth($token);
    }
}
?>