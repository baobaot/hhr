<?php
/**
* alltosun.com 企业信息管理widget company.php
* ============================================================================
* 版权所有 (C) 2009-2012 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 钱有明 (qianym@alltosun.com) $
* $Date: 2012-9-20 上午11:20:58 $
* $Id: company.php 4822 2012-11-16 10:21:40Z weisd $
*/

class company_widget
{
    /**
     * 创建企业信息
     * @param array $params
     * @return boolean
     */
    public function create($params)
    {
        if (!$params || !is_array($params)) {
            return false;
        }

        _model('company')->create($params);
    }

    /**
     * 显示企业概况
     */
    public function get_total_info()
    {
        //只显示自己企业的信息
        $company_id = company_helper::get_company_id();
        $total_members = company_helper::get_total_members($company_id);

        Response::assign('total_members', $total_members);
    }
}
?>