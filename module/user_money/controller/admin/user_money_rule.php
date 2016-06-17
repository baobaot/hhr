<?php
/**
 * alltosun.com 余额规则
 * ============================================================================
 * 版权所有 (C) 2009-2011 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2016-5-17 上午11:55:30 $
 * $Id: $
 */

class Action
{
    private $per_page = 20;
    
    /**
     * 余额规则列表
     */
    public function index()
    {
        $page          = Request::Get('page_no', 1);
        $status        = Request::Get('status', 1);
        $is_advenced   = Request::Get('is_advenced', 0);
        $search_filter = Request::getParam('search_filter', array());
        
        //过滤条件
        $filter = array();
        $filter['status'] = $status;
        if (isset($search_filter['question']) && $search_filter['question']) {
            $filter[' `question` LIKE '] = $search_filter['question'].'%';
        }
        
        $user_money_rule_list  = array();
        $user_money_rule_count = _model('user_money_rule')->getTotal($filter);
        
        if ($user_money_rule_count) {
            $pager = new Pager($this->per_page);
            if ($pager->generate($user_money_rule_count)) {
                Response::assign('pager', $pager);
            }
            $user_money_rule_list = _model('user_money_rule')->getList($filter, ' ORDER BY `sort` DESC '.$pager->getLimit($page));
        }

        Response::assign('user_money_rule_list', $user_money_rule_list);
        Response::assign('status', $status);
        Response::assign('is_advenced', $is_advenced);
        Response::assign('search_filter', $search_filter);
        Response::display('admin/user_money_rule_list.html');
    }
    
    /**
     * 余额规则添加页面
     */
    public function add()
    {
        Response::display('admin/add_user_money_rule.html');
    }
    
    /**
     * 余额规则编辑页面
     */
    public function edit()
    {
        //接受id
        $id = Request::getParam('id', 0);
        if (!$id) {
        	return '请选择余额规则';
        }
        $user_money_rule = _uri('user_money_rule', $id);
        
        Response::assign('is_edit', 1);
        Response::assign('user_money_rule', $user_money_rule);
        Response::display('admin/add_user_money_rule.html');
    }
    
    /**
     * 余额规则更新
     */
    public function save()
    {
        //接受id
        $id = Request::getParam('id', 1);
        $user_money_rule = Request::getParam('user_money_rule', array());
        if (!$id) {
            return '请选择余额规则';
        }
        
        _model('user_money_rule')->update($id, $user_money_rule);
        
        Response::redirect('user_money/admin/user_money_rule_list.html');
    }
    
    /**
     * 余额规则填入
     */
    public function create()
    {
        // 接受数据
        $user_money_rule = Request::getParam('user_money_rule', array());
        if (!$user_money_rule['sort'] && $user_money_rule['sort'] != 0) {
        	$user_money_rule['sort'] = 1;
        }
//         an_dump($user_money_rule);
        _model('user_money_rule')->create($user_money_rule);
        
        Response::redirect('user_money/admin/user_money_rule_list.html');
    }
    
    /**
     * 余额规则删除
     */
    public function delete()
    {
        //接受余额规则id
        $id = Request::getParam('id');
        
        $ids = explode(',', $id);
        foreach ($ids as $k=>$v) {
            _model('user_money_rule')->update($v, array('status'=>0));
        }
        return 'ok';
    }
    
    /**
     * 余额规则恢复
     */
    public function change_status()
    {
        //接受余额规则id
        $id = Request::getParam('id');
        
        $ids = explode(',', $id);
        foreach ($ids as $k=>$v) {
            _model('user_money_rule')->update($v, array('status'=>1));
        }
         Response::redirect('user_money/admin/user_money_rule_list.html');
    }
    
    /**
     * 余额规则销毁
     */
    public function delete_user_money_rule()
    {
        //接受余额规则id
        $id = Request::getParam('id');
        
        $ids = explode(',', $id);
        foreach ($ids as $k=>$v) {
            _model('user_money_rule')->delete($v);
        }
        return 'ok';
    }
    
    
    
}


?>