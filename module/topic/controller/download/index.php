<?php
/**
 * alltosun.com 固件下载专题页 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址:   http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 张元昊 (zhangyh@alltosun.com) $
 * $Date: 2015-2-9 下午7:50:02 $
 * $Id$
*/

class Action {

	public function __construct()
	{
		//判断顶部导航是否高亮
		Response::assign('top_nav_curr', 'download');
	}

    public function __call($action = '', $param = array())
    {
        $category_type = Request::Get('ctype', 0);
        $filter = array(
                    'status' => 1
            );
        if($category_type > 0) {
            $filter['category_type'] = $category_type;
        }
        $download_list = _model('download')->getList($filter, ' ORDER BY `view_order` ASC');
        if(!is_mobile()) {
            foreach ($download_list as $k => $v) {
                //生成各链接的二维码
                if(!empty($v['ios_download'])) {
                    $download_list[$k]['ios_er'] = qrcode_helper::get_code($v['ios_download'], 7, 2);
                }
                $download_list[$k]['download_er'] = qrcode_helper::get_code($v['download'], 7, 2);
                if(!empty($v['android_download'])) {
                    $download_list[$k]['android_er'] = qrcode_helper::get_code($v['android_download'], 7, 2);
                }
            }
        }
        
        Response::assign('ctype', $category_type);
        Response::assign('download_list', $download_list);
    	Response::assign('title', '相关下载');
        display_template('download/index.html');
        // Response::display('download/index.html');
    }
}
?>