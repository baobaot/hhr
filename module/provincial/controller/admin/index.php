<?php

/**
* alltosun.com 商品分类控制器 index.php
* ============================================================================
* 版权所有 (C) 2009-2014 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明: 这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 吴松键 (wusj@alltosun.com) $
* $Date: 2014-8-8 下午12:36:18 $
* $Id$
*/

class Action
{
    private $per_page = 20;
    /**
     * 显示分类列表
     */
    public function index()
    {
        $page          = Request::Get('page_no', 1);
        $status        = Request::Get('status', 1);
        $is_advenced   = Request::getParam('is_advenced', 0);
        $search_filter = Request::getParam('search_filter', array());

        // 拼装搜索条件
        $is_empty = 0;
        $filter = array();
        if (isset($search_filter['title']) && $search_filter['title']) {
            $filter['`title` LIKE '] = '%'.$search_filter['title'].'%';
        }
        if (isset($search_filter['parent_id']) && $search_filter['parent_id']) {
            $parent_info = _uri('provincial', $search_filter['parent_id']);
            $parent_filter['`path` LIKE '] = $parent_info['path'].'-'.$parent_info['id'].'%';
            $children_ids = _model('provincial')->getFields('id', $parent_filter);
            $filter['id'] = $search_filter['parent_id'];
            if ($children_ids) {
                $filter[' OR `id` '] = $children_ids;
            }
        }
        $filter['status'] = $status;

        $provincial_list = array();
        if (!$is_empty) {
            $provincial_count = _model('provincial')->getTotal($filter);
            if ($provincial_count) {
                $pager = new Pager($this->per_page);
                if ($pager->generate($provincial_count)) {
                    Response::assign('pager', $pager);
                }

                $provincial_list = _model('provincial')->getList($filter, " ORDER BY concat(path,'-',id) ASC ".$pager->getLimit($page));
                foreach ($provincial_list as $key => $value) {
                    $pathNum = count(explode('-', $value['path']));
                    $prefix = 0;
                    for ($i=0; $i < $pathNum-1; $i++) {
                        $prefix++;
                    }
                    $provincial_list[$key]['prefix'] = $prefix;
                }
//                 print_r($provincial_list);
            }
        }

        Response::assign('provincial_list', $provincial_list);
        Response::assign('status', $status);
        Response::assign('search_filter', $search_filter);
        Response::assign('is_advenced', $is_advenced);

        Response::display('admin/provincial_list.html');
    }

    /**
     * 添加分类
     */
    public function add()
    {
        Response::display('admin/add.html');
    }

    /**
     * 编辑分类
     */
    public function edit()
    {
        $id       = Request::getParam('id', 0);

        $provincial_info = _uri('provincial', $id);

        Response::assign('provincial_info', $provincial_info);
        Response::assign('id', $id);
        Response::display('admin/add.html');
    }

    /**
     * 保存
     */
    public function save()
    {
        $info = Request::getParam('info', array());
        $id   = Request::getParam('id', 0);

        foreach ($info as $k=>$v) {
            if (!is_numeric($v)) {
                $info[$k] = trim(AnFilter::filter_string($v));
            }
        }

        if (!isset($info['title']) || !$info['title']) {
            return '请填写分类标题';
        }

        // 查询path
        if ($info['parent_id'] != 0) {
            $parent_info = _uri('provincial', array('id'=>$info['parent_id']));
            $new_path = $parent_info['path'];
            $info['path'] = $new_path.'-'.$parent_info['id'];
        }else{
            $new_path = '0';
            $info['path'] = 0;
        }

        if ($id) {
            $provincial_info = _uri('provincial', $id);
            if (!$provincial_info) {
                return '该内容不存在';
            }

            if ($info['parent_id'] != $provincial_info['parent_id']) {
                // 获取所有子分类
                $filter = array(
                        '`path` LIKE ' => $provincial_info['path'].'-'.$provincial_info['id'].'%'
                    );

                // 查询分类path
                $old_path_prefix = $provincial_info['path'].'-'.$provincial_info['id'];      //原来path前缀
                if ($info['parent_id'] != 0) {
                    $curr_path_prefix  = $parent_info['path'].'-'.$parent_info['id'];    //现在path前缀
                    if ($this->is_contain($curr_path_prefix, $old_path_prefix)) {
                        return '不能移动到自己的子分类中';
                    }
                } else {
                    $curr_path_prefix  = '0';
                }

                // 更新所有子分类的path
                $provincial_list = _model('provincial')->getList($filter);
                if ($provincial_list) {
                    foreach ($provincial_list as $key=>$value) {
                        $new_path = preg_replace("/^$old_path_prefix/", $curr_path_prefix.'-'.$provincial_info['id'], $value['path']);
                         _model('provincial')->update($value['id'], array('path'=>$new_path));
                    }
                }
                $info['path'] = $curr_path_prefix;
            }

            // 更新当前分类信息
            _model('provincial')->update($id, $info);
        } else {
            _model('provincial')->create($info);
        }

        Response::redirect(AnUrl('provincial/admin'));
    }

    /**
     * 删除
     * @return array
     */
    public function delete()
    {
        $id = Request::getParam('id');

        if (!$id) {
            return '请选择要删除的内容';
        }

        $ids = explode(',', trim($id, ','));
        foreach ($ids as $k=>$v) {
            if (!$v) {
                continue;
            }

            // 查询是否含有子分类
            $children_info = _uri('provincial', array('parent_id'=>$v, 'status'=>1));
            if ($children_info) {
                return '请先删除子分类';
            }

            $provincial_info = _uri('provincial', $v);
            if (1 == $provincial_info['status']) {
                _model('provincial')->update($v, array('status'=>0));
            }
        }

        return 'ok';
    }

    /**
     * 更新状态
     * @return array
     */
    public function change_status()
    {
        $id     = Request::getParam('id', 0);
        $status = Request::getParam('status', 1);
        if (!$id) {
            return '请选择要更改的内容';
        }

        $provincial_info = _uri('provincial', $id);
        if ($status == $provincial_info['status']) {
            return '已经执行过此操作，不用重复提交';
        }

        if (1 == $status) {
            _model('provincial')->update($id, array('status'=>1));
        }

        return 'ok';
    }

    /**
     * ajax分类联动菜单
     */
    public function check_menu()
    {
        $parent_id = Request::getParam('parent_id', 0);

        $filter = array(
                'parent_id' => $parent_id,
                'status'    => 1
            );

        $provincial_list = _model('provincial')->getList($filter, ' ORDER BY `view_order` DESC');
        if (!$provincial_list) {
            $provincial_list = array();
        }
        return array('info'=>'ok', 'provincial_list'=>$provincial_list);
    }

    /**
     * ajax判断当前分类是否包含子分类
     */
    public function check_end()
    {
        $provincial_id = Request::getParam('provincial_id', 0);

        $provincial_list = _model('provincial')->getList(array('parent_id'=>$provincial_id));
        if (empty($provincial_list)) {
            return 'ok';
        }
        foreach ($provincial_list as $k => $v) {
            if ($v['status'] == 1) {
                return 'no_end';
            }
        }

        return 'ok';
    }

    /**
     * 是否包含字符串
     */
    private function is_contain($curr, $old)
    {
        if (strstr($curr, $old)) {
            $old_arr  = explode('-', $old);
            $curr_arr = explode('-', $curr);
            foreach ($old_arr as $k=>$v) {
                if ($curr_arr[$k] != $v) {
                    return false;
                }
            }
            return true;
        }
        return false;
    }
}
?>