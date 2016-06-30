<?php
/**
 * alltosun.com mengqibi专题页 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: liw (liw@alltosun.com) $
 * $Date: 2015-3-10 下午7:50:02 $
 * $Id$
*/

class Action {

    private $per_page = 20;

    public function __construct()
    {
        if(is_ie678() && !Cookie::get('browser_update_notice')){
            header('Content-Type:text/html; charset=utf-8');
            Response::display('browser.html');
            Response::flush();
            exit;
        }

        Response::assign('is_vip', Request::Get('f', '') === 'vip');
        Response::assign('vip_price', '499');
        Response::assign('vip_goods_id', '7');

        //判断顶部导航是否高亮
        Response::assign('top_nav_curr', 'mengqibi');
    }

    //概述
    public function __call($action = '', $param = array())
    {
        if(topic_helper::is_mac() && !in_mobile()) {
            display_template('mengqibi/2x/index.html');
        } else {
            display_template('mengqibi/index.html');
        }

    }

    //功能
    public function functional()
    {
        if(topic_helper::is_mac() && !in_mobile()) {
            display_template('mengqibi/2x/functional.html');
        } else {
            display_template('mengqibi/functional.html');
        }
    }

    //设计
    public function design()
    {
        if(topic_helper::is_mac() && !in_mobile()) {
            display_template('mengqibi/2x/design.html');
        } else {
            display_template('mengqibi/design.html');
        }
    }

    //性能
    public function performance()
    {
        if(topic_helper::is_mac() && !in_mobile()) {
            display_template('mengqibi/2x/performance.html');
        } else {
            display_template('mengqibi/performance.html');
        }
    }

    //软件
    public function app()
    {
        if(topic_helper::is_mac() && !in_mobile()) {
            display_template('mengqibi/2x/app.html');
        } else {
            display_template('mengqibi/app.html');
        }
    }

    //参数
    public function params()
    {
        if(topic_helper::is_mac() && !in_mobile()) {
            display_template('mengqibi/2x/params.html');
        } else {
            display_template('mengqibi/params.html');
        }
    }

    public function showpic()
    {
        Response::display('mengqibi/showpic.html');
    }

    public function showData()
    {
        $page = Request::Post('page_no', 1);
        $pic_list = array();
        $filter = array(
                'status' => 1,
                'width !=' => '0',
                'height !=' => '0'
            );
        $pic_count = _model('mengqibi_upload')->getTotal($filter);
        if ($pic_count) {
            $pager = new Pager($this->per_page);
            $pic_list = _model('mengqibi_upload')->getList($filter, ' ORDER BY `id` DESC '.$pager->getLimit($page));
        }
        return $pic_list;
    }


    //蒙奇笔app审核用的页面  add zhangyh 2015-04-28 17:35:06
    public function appdownload()
    {
        $showli = Request::Get('showli', '');

        Response::assign('showli', $showli);
        Response::display('mengqibi/appdownload.html');
    }
}
?>