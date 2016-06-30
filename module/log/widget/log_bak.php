<?php

/**
* alltosun.com 操作日志widget log.php
* ============================================================================
* 版权所有 (C) 2009-2012 北京互动阳光科技有限公司，并保留所有权利。
* 网站地址: http://www.alltosun.com
* ----------------------------------------------------------------------------
* 许可声明：这是一个开源程序，未经许可不得将本软件的整体或任何部分用于商业用途及再发布。
* ============================================================================
* $Author: 钱有明 (qianym@alltosun.com) $
* $Date: 2012-10-18 下午2:44:15 $
* $Id: log_bak.php 22423 2013-04-08 07:17:39Z weisd $
*/

/**
 * 可以通过框架的观察者调用log  // 具体使用看观察者ModelResObserver
 */
class log_widget
{
    private $allow_action = array('create', 'updateBEF', 'update', 'delete');    // 允许的类型
    private $log_table        = 'log';                                           // 默认的log表
    private $log_detail_table = 'log_detail';                                    // 默认的log详情表
    private $action;                                                             // 当前操作类型
    private $table_name;                                                         // 表名
    private $key;                                                                // 主键
    private $key_id;                                                             // 主键的值
    private $table_status;                                                       // 数据表的相关信息
    private $table_columns;                                                      // 数据表结构的相关信息
    private $columns_comment;                                                    // 数据表中各字段的注释
    private $log_id;                                                             // 操作日志id
    private $op_id;                                                              // 当前操作人
    private $old_res_info;                                                       // 编辑前的信息

    /**
     * 记录操作日志
     * @param string $res_name
     * @param int $res_id
     * @param string $action
     * @return mixed 成功:$log_id 失败:false;
     * 使用访方法记log的前提是：表中有pk字段（同观察者）
     */
    public function record($res_name, $res_id, $action)
    {
        if (empty($res_name) || empty($res_id) || !in_array($action, $this->allow_action)) {
            return false;
        }

        $this->op_id = user_helper::get_user_id();
        if (!$this->op_id) {
            return false;
        }

        $this->key = _model($res_name)->pk();
        if (!$this->key) {
            return false;
        }

        $this->table_name = $res_name;
        $this->key_id = $res_id;
        $this->action = $action;

        // 设置操作记录表
        $this->_set_log_table();

        // 表信息
        $this->table_status = _model($res_name)->getALL('show table status where name ="'.$res_name.'"');
        // 表结构
        $this->table_columns = _model($res_name)->getALL('show full columns from '.$res_name);
        foreach ($this->table_columns as $v) {
            $this->columns_comment[$v['Field']] = $v['Comment'];
        }

        if ($this->action != 'update') {
            // 操作日志，主表记录
            $this->_record_log_main();
        }

        if ($this->action != 'updateBEF') {
            // 操作日志，详情记录
            $this->_record_log_detail();
        }

        return $this->log_id;
    }

    /**
     * 记录主日志
     */
    private function _record_log_main()
    {
        $info = array(
                'admin_id' => '',
                'res_name' => $this->table_name,
                'res_id'   => $this->key_id,
                'action'   => $this->action,
                'comment'  => $this->table_status[0]['Comment']
        );
        $this->log_id = _model($this->log_table)->create($info);
    }

    /**
     * 记录操作变更详情
     */
    private function _record_log_detail()
    {
        // 取出数据表中当前的信息
        $res_info = _model($this->table_name)->read($this->key_id);
        if ($this->action == 'updateBEF') {
            $this->old_res_info = $res_info;
        }

        // 编辑操作
        if ($this->action == 'update') {
            if (!$this->res_id) {
                $current_log_info = _model($this->log_table)->read(array('op_id'=>user_id, 'res_name'=>$this->table_name, 'res_id'=>$this->key_id, 'action'=>'updateBEF'), 'ORDER BY `id` DESC ');
                if (!$current_log_info) {
                    return false;
                }

                $this->log_id = $current_log_info['id'];
            }
            if (!$this->log_id) {
                return false;
            }

            _model($this->log_table)->update($this->log_id, array('action'=>'update'));

            foreach ($res_info as $k=>$v) {
                if ($this->old_res_info[$k] == $v) {
                    continue;
                }

                $detail_info = array(
                        'log_id'     => $this->log_id,
                        'field_name' => $k,
                        'old_value'  => $this->old_res_info[$k],
                        'new_value'  => $v,
                        'comment'    => $this->columns_comment[$k]
                );

                _model($this->log_detail_table)->create($detail_info);
            }

            // 新增操作，删除操作，和编辑前的操作
        } else {
            foreach ($res_info as $k=>$v) {
                $detail_info = array(
                        'log_id'     => $this->log_id,
                        'field_name' => $k,
                        'old_value'  => '',
                        'new_value'  => $v,
                        'comment'    => $this->columns_comment[$k]
                );

                if ($this->action == 'delete') {
                    $detail_info['old_value'] = $v;
                    $detail_info['new_value'] = '';
                }

                _model($this->log_detail_table)->create($detail_info);
            }
        }
    }

    /**
     * 区分log存入哪张表中
     */
    private function _set_log_table()
    {
        if (in_array($this->table_name, log_config::$special_log_res)) {
            // 主log表
            $this->log_table = $this->table_name.'_log';
            // 详情表
            $this->log_detail_table = $this->table_name.'_log_detail';
        }
    }

    /**
     * 一些特定的关联表的操作记录
     * @param string $action
     * @param array $params
     * @return int
     */
    public function __call($action = '', $params = array())
    {
        if (!isset($params['action']) || !in_array($params['action'], $this->allow_action)) {
            return false;
        }

        if (!isset($params['res_name']) || empty($params['res_name'])) {
            return false;
        }
        if (!isset($params['res_id']) || empty($params['res_id'])) {
            return false;
        }

        $this->op_id = user_helper::get_user_id();
        if (!$this->op_id) {
            return false;
        }

        $this->action = $params['action'];
        $this->table_name = $params['res_name'];
        $this->key_id = $params['res_id'];

        // 设置操作记录表
        $this->_set_log_table();

        // 表信息
        $this->table_status = _model($this->table_name)->getALL('show table status where name ="'.$this->table_name.'"');

        $info = array(
                'admin_id'      => $this->op_id,
                'res_name'      => $this->table_name,
                'res_id'        => $this->key_id,
                'action'        => $this->action,
                'comment'       => $this->table_status[0]['Comment'],
                'real_res_name' => $this->action
        );

        // 关注某资源
        if ($action == 'follower') {
            if (!isset($params['follower_ids']) || empty($params['follower_ids']) || !is_array($params['follower_ids'])) {
                return false;
            }

            $info['difference'] = serialize($params['follower_ids']);
            // 某人关注了任务 or 某人提醒人A，人B，人C关注任务
            if (count($params['follower_ids']) == 1 && $params['follower_ids'][0] == $this->op_id) {
                $info['intro'] = user_helper::display_name($this->op_id).'关注了';
            } else {
                $info['intro'] = user_helper::display_name($this->op_id).'提醒';
                foreach ($params['follower_ids'] as $v) {
                    $info['intro'] .= user_helper::display_name($v).'，';
                }
                $info['intro'] = trim($info['intro'], '，');
            }
            if (array_key_exists($this->table_name, follower_config::$follower_res)) {
                $info['intro'] .= follower_config::$follower_res[$this->table_name];
            }

            // 在某资源中上传附件
        } elseif ($action == 'file_relation') {
            if (!isset($params['file_ids']) || empty($params['file_ids']) || !is_array($params['file_ids'])) {
                return false;
            }

            $info['difference'] = serialize($params['file_ids']);
            // 某人上传了附件:附件名字  or 某人删除了附件:附件名字
            $info['intro'] = user_helper::display_name($this->op_id);
            if (array_key_exists($this->table_name, follower_config::$follower_res)) {
                $info['intro'] .= follower_config::$follower_res[$this->table_name];
            }

            $info['intro'] .= log_config::$action[$params['action']].'了附件：'.display_title('file', $params['file_ids'][0]);

            // 添加任务关联
        } elseif ($action == 'task_relation') {

        }

        return _model($this->table_name)->create($info);
    }

    /**
     * 取得操作日志列表
     * @param array $params
     * @return array
     */
    public function get_list($params)
    {
        if (empty($params) || !is_array($params)) {
            return array();
        }

        $page = Request::getParam('page_no');
        $per_page = 30;

        $filter = array();
        if (isset($params['op_id']) && !empty($params['op_id'])) {
            $filter['op_id'] = $params['op_id'];
        }
        if (isset($params['res_name']) && !empty($params['res_name'])) {
            $filter['res_name'] = $params['res_name'];
        }
        if (isset($params['res_id']) && !empty($params['res_id'])) {
            $filter['res_id'] = $params['res_id'];
        }
        if (isset($params['start_time']) && !empty($params['start_time'])) {
            $filter['add_time >='] = $params['start_time'].' 00:00:00';
        }
        if (isset($params['end_time']) && !empty($params['end_time'])) {
            $filter['add_time <='] = $params['end_time'].' 23:59:59';
        }
        $filter['status'] = 1;

        $count = _model('log')->getTotal($filter);
        $log_list = array();
        if ($count) {
            $pager = new Pager($per_page);
            $log_list = _model('log')->getList($filter, 'ORDER BY `id` DESC '.$pager->getLimit($page));

            if ($pager->generate($count)) {
                Response::assign('pager', $pager);
            }
        }

        return $log_list;
    }

    /**
     * 取得通用操作日志的详情
     */
    public function get_log_detail_list($log_id)
    {
        return _model('log_detail')->getList(array('log_id'=>$log_id), 'ORDER BY `id` DESC');
    }
}
?>