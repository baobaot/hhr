<?php

/**
* alltosun.com  活动控制器
* ============================================================================
* 版权所有 (C) 2009-2015 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 张元昊 (zhangyh@alltosun.com) $
* $Date: 2015年08月06日12:14:17 $
* $Id$
*/

class Action
{
    public function __call($action = '', $param =array())
    {
        $newglass_count = _model('newglass_apply')->getTotal(array('status' => 1));
        Response::assign('newglass_count', $newglass_count);
        display_template('newglass.html');
        // Response::display('newglass.html');
    }

    public function newglass_apply()
    {
        $newglass_count = _model('newglass_apply')->getTotal(array('status' => 1));
        Response::assign('newglass_count', $newglass_count);
        // Response::display('newglass_apply.html');
        display_template('newglass_apply.html');
    }

    public function newglass_apply_add()
    {
        return array('对不起，报名结束！', 'error', AnUrl('events/newglass'));
        $info = Request::Post('info', array());

        foreach ($info as $k => $v) {
            $info[$k] = trim(AnFilter::filter_string($v));
        }

        if(!isset($info['name']) || empty($info['name'])) {
            return array('姓名必须填写！', 'error', AnUrl('events/newglass/apply'));
        }

        if(!isset($info['mobile']) || empty($info['mobile'])) {
            return array('联系电话必须填写！', 'error', AnUrl('events/newglass/apply'));
        }

        if(!isset($info['address']) || empty($info['address'])) {
            return array('收货地址必须填写！', 'error', AnUrl('events/newglass/apply'));
        }

        $newglass_id = _model('newglass_apply')->create($info);
        if($newglass_id) {
          return array('报名成功！', 'success', AnUrl('events/newglass'));
        }

    }
}
?>