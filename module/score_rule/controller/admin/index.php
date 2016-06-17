<?php
/**
 * alltosun.com 积分规则控制器 index.php
 * ============================================================================
 * 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
 * 网站地址: http://www.alltosun.com
 * ----------------------------------------------------------------------------
 * 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
 * ============================================================================
 * $Author: 高昂 (gaoa@alltosun.com) $
 * $Date: 2014-9-15 下午2:52:28 $
 * $Id$
 */

class Action
{
    private $per_page = 20;
    
    /**
     * 积分规则列表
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
        
        $score_rule_list  = array();
        $score_rule_count = _model('score_rule')->getTotal($filter);
        
        if ($score_rule_count) {
            $pager = new Pager($this->per_page);
            if ($pager->generate($score_rule_count)) {
                Response::assign('pager', $pager);
            }
            $score_rule_list = _model('score_rule')->getList($filter, ' ORDER BY `sort` DESC '.$pager->getLimit($page));
        }

        Response::assign('score_rule_list', $score_rule_list);
        Response::assign('status', $status);
        Response::assign('is_advenced', $is_advenced);
        Response::assign('search_filter', $search_filter);
        Response::display('admin/index.html');
    }
    
    /**
     * 积分规则添加页面
     */
    public function add()
    {
        Response::display('admin/add.html');
    }
    
    /**
     * 积分规则编辑页面
     */
    public function edit()
    {
        //接受id
        $id = Request::getParam('id', 0);
        if (!$id) {
        	return '请选择积分规则';
        }
        $score_rule = _uri('score_rule', $id);
        
        Response::assign('is_edit', 1);
        Response::assign('score_rule', $score_rule);
        Response::display('admin/add.html');
    }
    
    /**
     * 积分规则更新
     */
    public function save()
    {
        //接受id
        $id = Request::getParam('id', 1);
        $score_rule = Request::getParam('score_rule', array());
        if (!$id) {
            return '请选择积分规则';
        }
        
        _model('score_rule')->update($id, $score_rule);
        
        Response::redirect('score_rule/admin/index.html');
    }
    
    /**
     * 积分规则填入
     */
    public function create()
    {
        // 接受数据
        $score_rule = Request::getParam('score_rule', array());
        if (!$score_rule['sort'] && $score_rule['sort'] != 0) {
        	$score_rule['sort'] = 1;
        }
//         an_dump($score_rule);
        _model('score_rule')->create($score_rule);
        
        Response::redirect('score_rule/admin/index.html');
    }
    
    /**
     * 积分规则删除
     */
    public function delete()
    {
        //接受积分规则id
        $id = Request::getParam('id');
        
        $ids = explode(',', $id);
        foreach ($ids as $k=>$v) {
            _model('score_rule')->update($v, array('status'=>0));
        }
        return 'ok';
    }
    
    /**
     * 积分规则恢复
     */
    public function change_status()
    {
        //接受积分规则id
        $id = Request::getParam('id');
        
        $ids = explode(',', $id);
        foreach ($ids as $k=>$v) {
            _model('score_rule')->update($v, array('status'=>1));
        }
         Response::redirect('score_rule/admin/index.html');
    }
    
    /**
     * 积分规则销毁
     */
    public function delete_score_rule()
    {
        //接受积分规则id
        $id = Request::getParam('id');
        
        $ids = explode(',', $id);
        foreach ($ids as $k=>$v) {
            _model('score_rule')->delete($v);
        }
        return 'ok';
    }
    
    
    
}


?>