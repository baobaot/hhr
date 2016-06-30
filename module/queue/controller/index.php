<?php 

/**
* alltosun.com  index.php
* ============================================================================
* 版权所有 (C) 2009-2013 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 钱有明 (qianym@alltosun.com) $
* $Date: 2013-11-15 下午7:51:38 $
* $Id$
*/

class Action
{
    public function mail_test()
    {
        var_dump(dispatch_helper::send_email('qianym@alltosun.com', 'q'.date('Y-m-d H:i:s'), 'qianqianf'.date('Y-m-d H:i:s')));
    }
}

?>