<?php 

/**
* alltosun.com 分发配置 dispatch_config.php
* ============================================================================
* 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 钱有明 (qianym@alltosun.com) $
* $Date: 2013-12-7 下午4:39:47 $
* $Id$
*/

class dispatch_config
{
    public static $send_mail_list = array(
                /* array(
                        'mail_host' => 'smtp.163.com',
                        'mail'      => 'ace2013websend@163.com',
                        'pwd'       => 'alltosun'
                    ),
                array(
                        'mail_host' => 'smtp.163.com',
                        'mail'      => 'clientweb_2014@163.com',
                        'pwd'       => 'alltosun'
                    ),*/ 
                array(
                        'mail_host' => 'smtp.163.com',
                        'mail'      => 'send_Email2@163.com',
                        'pwd'       => 'alltosun'
                    ),
                array(
                        'mail_host' => 'smtp.sohu.com',
                        'mail'      => 'acewebsend2013@sohu.com',
                        'pwd'       => 'alltosun2013'
                    ),
                array(
                        'mail_host' => 'smtp.gmail.com',
                        'mail'      => 'sendworemail@gmail.com',
                        'pwd'       => 'alltosun',
                        'port'      => 465
                )/*, 
                array(
                        'mail_host' => 'smtp.126.com',
                        'mail'      => 'acewebsend2014@126.com',
                        'pwd'       => 'alltosun'
                    ) */
            );
    
    public static $send_mail_list_bak = array(
            /*array(
             'mail_host' => 'smtp.tom.com',
                    'mail'      => 'qianwebclient@tom.com',
                    'pwd'       => 'alltosun'
            )
            array(
                    'mail_host' => 'smtp.sina.com',
                    'mail'      => 'webace2013@sina.com',
                    'pwd'       => 'alltosun'
            )
            array(
                    'mail' => 'aceweb002send@163.com',
                    'pwd'  => 'alltosun'
            ),
            array(
                    'mail' => 'aceweb003send@163.com',
                    'pwd'  => 'alltosun'
            ),
            array(
                    'mail' => 'aceweb004send@163.com',
                    'pwd'  => 'alltosun'
            ),
            array(
                    'mail' => 'aceweb005send@163.com',
                    'pwd'  => 'alltosun'
            ),
            array(
                    'mail' => 'aceweb006send@163.com',
                    'pwd'  => 'alltosun'
            )  */
        );
}
?>