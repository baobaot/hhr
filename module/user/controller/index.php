<?php
/**
* alltosun.com  index.php for newbd
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* Author: 吴松键 (wusj@alltosun.com)
* Date: 15/1/19 下午1:46
*/

class Action
{
    private $user_id;

    public function __construct()
    {
        $this->user_id = user_helper::get_user_id();
    }

    /**
     * 获取登录状态
     * @return string
     */
    public function check_login_status()
    {
        if ($this->user_id) {
            return 'ok';
        }

        return '请登录';
    }


    /*
    * 邮件中转控制器
    */
    public function mail_jump()
    {
        $email_url = Request::Get('email_url', '');
        Response::assign('email_url', $email_url);
        Response::display('mail_jump.html');
    }


}