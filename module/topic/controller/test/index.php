<?php
/**
 * alltosun.com  index.php
 * ============================================================================
 * 版权所有 (C) 2009-2015 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 李维 (liw@alltosun.com) $
 * $Date: 2015-3-16 下午7:35:43 $
 * $Id$
*/

class Action
{
    public function test_replace_2x_image()
    {
        $tmplate_path = MODULE_PATH.'/topic/template/mengqibi/2x';

        topic_helper::replace_2x_image(MODULE_PATH.'/topic/template/mengqibi/index.html', $tmplate_path);
        topic_helper::replace_2x_image(MODULE_PATH.'/topic/template/mengqibi/functional.html', $tmplate_path);
        topic_helper::replace_2x_image(MODULE_PATH.'/topic/template/mengqibi/design.html', $tmplate_path);
        topic_helper::replace_2x_image(MODULE_PATH.'/topic/template/mengqibi/performance.html', $tmplate_path);
        topic_helper::replace_2x_image(MODULE_PATH.'/topic/template/mengqibi/app.html', $tmplate_path);
        topic_helper::replace_2x_image(MODULE_PATH.'/topic/template/mengqibi/params.html', $tmplate_path);
    }

    public function test_sql()
    {
        if(ONDEV) {
            //$ret = _model('user')->exec("UPDATE `user` set `birthday`='1988-09-12' WHERE `id` IN(1, 2, 3)");
            $db = DB::connect('db');
            $ret = $db->exec("UPDATE `user` set `birthday`='1988-09-13' WHERE `id` IN(1, 2, 3)");
            var_dump($ret);
        }

    }
}
?>