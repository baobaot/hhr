<?php

/**
* alltosun.com 商品控制器 index.php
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

class Action{
    private $per_page = 20;

    /**
     * 显示商品列表
     */
    public function index()
    {
        $page          = Request::Get('page_no', 1);
        $status        = Request::Get('status', 1);
        $stock         = Request::Get('stock', 1);
        $is_sale       = Request::getParam('is_sale', 1);
        $is_advenced   = Request::getParam('is_advenced', 0);
        $search_filter = Request::getParam('search_filter', array());
        $goods_snapshot_id = Request::getParam('goods_snapshot_id', 0);

        // 拼装搜索条件
        $is_empty = 0;
        $filter = array();
        if (isset($search_filter['title']) && $search_filter['title']) {
            $filter['`title` LIKE '] = '%'.$search_filter['title'].'%';
        }
        if (isset($search_filter['category_id']) && $search_filter['category_id']) {
            $filter['category_id'] = category_helper::get_children_ids($search_filter['category_id']);
            array_unshift($filter['category_id'], $search_filter['category_id']);
        }
        if ((isset($search_filter['start_price']) && $search_filter['start_price']) ||(isset($search_filter['end_price']) && $search_filter['end_price'])) {
            if ($start_price_res = goods_helper::get_goods_by_price($search_filter['start_price'], $search_filter['end_price'])) {
                $filter['id'] = $start_price_res;
            } else {
                $is_empty = 1;
            }
        }
        if (isset($search_filter['start_sale']) && $search_filter['start_sale']) {
            $filter['sale_count >='] = $search_filter['start_sale'];
        }
        if (isset($search_filter['end_sale']) && $search_filter['end_sale']) {
            $filter['sale_count <='] = $search_filter['end_sale'];
        }
        if (isset($search_filter['start_date']) && $search_filter['start_date']) {
            $filter['add_time >='] = $search_filter['start_date'].' 00:00:00';
        }
        if (isset($search_filter['end_date']) && $search_filter['end_date']) {
            $filter['add_time <='] = $search_filter['end_date'].' 23:59:59';
        }
        $filter['status']  = $status;
        $filter['is_sale'] = $is_sale;
        if ($stock == 1) {
            $filter['id'] = goods_helper::get_goods_ids_by_stock();
        } elseif($stock == 2) {
            if (goods_helper::get_goods_ids_by_stock()) {
                $filter['`id` NOT'] = goods_helper::get_goods_ids_by_stock();
            }
        }
        if (isset($goods_snapshot_id) && $goods_snapshot_id) {
            $filter['id'] = _uri('goods_snapshot', $goods_snapshot_id, 'goods_id');
        }

        $goods_list = array();
        if (!$is_empty) {
            $goods_count = _model('goods')->getTotal($filter);
            if ($goods_count) {
                $pager = new Pager($this->per_page);
                if ($pager->generate($goods_count)) {
                    Response::assign('pager', $pager);
                }

                $goods_list = _model('goods')->getList($filter, ' ORDER BY `id` DESC '.$pager->getLimit($page));
                foreach ($goods_list as $key=>$value) {
                    // 获取商品价格
                    $value['price'] = goods_helper::get_price_by_id($value['id']);
                    // 获取商品库存
                    $value['stock'] = goods_helper::get_stock_by_id($value['id']);
                }
            }
        }

        Response::assign('goods_list', $goods_list);
        Response::assign('status', $status);
        Response::assign('stock', $stock);
        Response::assign('is_sale', $is_sale);
        Response::assign('search_filter', $search_filter);
        Response::assign('is_advenced', $is_advenced);

        Response::display('admin/goods_list.html');
    }

    /**
     * 选择商品分类
     */
    public function select_category()
    {
        $category_id = Request::getParam('category_id', 0);
        $id          = Request::getParam('id', 0);

        $category_info = _uri('category', $category_id);

        Response::assign('category_info', $category_info);
        Response::assign('id', $id);
        Response::assign('category_id', $category_id);

        Response::display('admin/select_category.html');
    }

    /**
     * 添加商品
     */
    public function add()
    {
        $id          = Request::getParam('id', 0);
        $category_id = Request::getParam('category_id', 0);
        if (!$id) {
            if (!$category_id) {
                @$category_id = $_SESSION['goods_add_category_id'];
            } else {
                $_SESSION['goods_add_category_id'] = $category_id;
            }
        }

        // 获取商品信息
        if ($id) {
            $goods_info = _uri('goods', $id);
            if (!$goods_info) {
                return '该商品不存在或被删除';
            }
            if (!$category_id) {
                if ($goods_info['id']) {
                    $category_id = $goods_info['category_id'];
                }
            }
            $goods_info['market_price'] = goods_helper::get_market_price_by_id($id);
            $goods_info['price']        = goods_helper::get_price_by_id($id, 'max');
            $goods_info['stock']        = goods_helper::get_stock_by_id($id);

            $sku_ids = _model('sku_relation')->getFields('sku_id', array('goods_id'=>$id), ' ORDER BY `property_id` ASC , `property_value_id` ASC, `sku_id` ASC ');
            $sku_ids = array_unique($sku_ids);
            $sku_list = array();
            if (!empty($sku_ids[0])) {
                foreach ($sku_ids as $k=>$v) {
                    $sku_info = _uri('sku', array('id'=>$v));
                    $line_list = goods_helper::get_property_value_by_sku_id($v);

                    $sku_value_ids = '';
                    foreach ($line_list as $key=>$value) {
                        $sku_value_ids .= '-'.$value['property_value_id'];
                    }

                    $sku_info['line_list']     = $line_list;
                    $sku_info['sku_value_ids'] = trim($sku_value_ids, '-');
                    $sku_list[] = $sku_info;
                }
            }

            $ask_info = _model('ask')->getList(array('goods_id'=>$id, 'status'=>1));

            Response::assign('id', $id);
            Response::assign('ask_info', $ask_info);
            Response::assign('sku_list',$sku_list);
            Response::assign('goods_info', $goods_info);
        }


        Response::assign('category_id', $category_id);
        Response::display('admin/add.html');
    }

    /**
     * 保存
     */
    public function save()
    {
        $id        = Request::getParam('id', 0);
        $info      = Request::getParam('info', array());
        $sku       = Request::getParam('sku', array());
        $cover     = Request::getParam('cover', 0);
        $image     = Request::getParam('image', array());
        $ask       = Request::getParam('ask', array());
        $icon      = '';
        $sku_cover = '';
//         print_r($_POST);print_r($_FILES);exit;
        if (isset($_FILES['icon'])) {
            $icon = $_FILES['icon'];
        }
        if (isset($_FILES['sku_cover'])) {
            $sku_cover = $_FILES['sku_cover'];
        }

        foreach ($info as $k=>$v) {
            if (is_array($v)) {
                foreach ($v as $key=>$value) {
                    if (!is_numeric($value)) {
                        $v[$key] = trim(AnFilter::filter_string($value));
                    }
                }
            } elseif (!is_numeric($v)) {
                $info[$k] = trim(AnFilter::filter_string($v));
            }
        }

        foreach ($sku as $k=>$v) {
            if (is_array($v)) {
                foreach ($v as $key=>$value) {
                    if (!is_numeric($value)) {
                        $v[$key] = trim(AnFilter::filter_string($value));
                    }
                }
            } elseif (!is_numeric($v)) {
                $info[$k] = trim(AnFilter::filter_string($v));
            }
        }

        foreach ($ask as $k=>$v) {
            if (is_array($v)) {
                foreach ($v as $key=>$value) {
                    if (!is_numeric($value)) {
                        $v[$key] = trim(AnFilter::filter_string($value));
                    }
                }
            } elseif (!is_numeric($v)) {
                $ask[$k] = trim(AnFilter::filter_string($v));
            }
        }

        if (!isset($info['title']) || !$info['title']) {
            return '请填写商品标题';
        }
        if (!isset($info['price']) || !$info['price']) {
            return '请填写商品价格';
        }
        if (!isset($info['stock']) || $info['stock'] == '') {
            return '请填写商品库存数量';
        }
        if (!isset($info['content']) || !$info['content']) {
            return '请填写商品介绍';
        }

        if (!$ask) {
            return '请填写常见问题和答案';
        }
        foreach ($ask as $k=>$v) {
            if (!$v['title'] || !$v['answer']) {
                return '请填写常见问题和答案';
            }
        }

        $tmp_sku['market_price'] = $info['market_price'];
        $tmp_sku['price'] = $info['price'];
        $tmp_sku['stock'] = $info['stock'];
//         unset($info['stock']);

        // 查询属性
        if (isset($sku['price'])) {
            foreach ($sku['property'] as $k=>$v) {
                $property_value_ids[$v] = _model('property_value')->getFields('id', array('property_id'=>$v));
            }
        }

        // 上传封面图片
        $info['cover'] = $cover;

        // sku 封面
        $sku_cover_input = $this->exchangeArr($sku_cover);

        if ($id) {
            // 更新当前分类信息
            _model('goods')->update($id, $info);
        } else {
            $id = _model('goods')->create($info);

            // 上传商品图片
            foreach ($image as $k=>$v) {
                if (!$v) {
                    continue;
                }
                attachment_helper::add_attachment_relation('goods', $id, $v);
            }
            attachment_helper::add_attachment_relation('goods', $id, $cover);
        }

        // @chess 2015年1月5日 17:35:07常见问题添加和修改
        $ask_ids = _model('ask')->getFields('id', array('goods_id'=>$id));
        $new_ask_ids = array();
        foreach ($ask as $k=>$v) {
            $ask_info = array(
                    'title'=>$v['title'],
                    'answer'=>$v['answer'],
                    'view_order'=>$v['view_order'],
                    'goods_id'=>$id
            );
            if (!$v['id']) {
                _model('ask')->create($ask_info);
            } else {
                _model('ask')->update($v['id'], $ask_info);
                $new_ask_ids[] = $v['id'];
            }
        }
        $delete_ask_ids = array_diff($ask_ids, $new_ask_ids);
        if ($delete_ask_ids) {
            foreach ($delete_ask_ids as $k=>$v) {
                _model('ask')->update($v, array('status'=>0));
            }
        }

        // 检查筛选的属性
        $property_list = goods_helper::get_property_by_id($id);

        $old_property_count = count($property_list);
        $now_property_count = count($sku['property']);
        if ($old_property_count == $now_property_count && $now_property_count != 0) {
            $is_same = 0;
            foreach ($property_list as $k=>$v) {
                if (in_array($v['id'], $sku['property'])) {
                    $is_same++;
                }
            }
        }

        if ($is_same == $old_property_count && $old_property_count != 0) {
            // 更新icon列表信息
            $icon_relation_list = _model('icon_relation')->getList(array('goods_id'=>$id));
            $icon_keys = array_keys($icon['name']);
            $icon = $this->exchangeArr($icon);
            foreach ($icon_relation_list as $k=>$v) {
                $icon_id = $v['property_value_id'];
                if (in_array($icon_id, $icon_keys)) {
                    if (!empty($icon[$icon_id]['name'])) {
                        // 删除原有图片
                        _model('icon_relation')->delete(array('goods_id'=>$id, 'property_value_id'=>$icon_id));
                        attachment_helper::del_attachment('icon', false, $v['attachment_id']);

                        // 更新现有图片
                        try {
                            $icon_upload_info = upload_file($icon[$icon_id], true, 'icon');
                        } catch (Exception $e) {
                            return $e->getMessage();
                        }

                        // 建立图片关系
                        $icon_info['attachment_id']           = $icon_upload_info['id'];
                        $icon_info['goods_id']          = $id;
                        $icon_info['property_value_id'] = $icon_id;
                        _model('icon_relation')->create($icon_info);
                        unset($icon[$icon_id]);
                    }
                } else {
                    _model('icon_relation')->delete(array('goods_id'=>$id, 'property_value_id'=>$icon_id));
                    attachment_helper::del_attachment('icon', false, $v['attachment_id']);
                }
            }

            // 更新新添加的icon
            if (count($icon)) {
                foreach ($icon as $k=>$v) {
                    if (!empty($v['name'])) {
                        try {
                            $icon_info = upload_file($v, true, 'icon');
                        } catch (Exception $e) {
                            return $e->getMessage();
                        }
                        $icon_filter = array(
                            'goods_id'          => $id,
                            'property_value_id' => $k
                        );
                        $icon_relation_info = array(
                                'goods_id'          => $id,
                                'property_value_id' => $k,
                                'attachment_id'           => $icon_info['id']
                            );
                        $icon_relation = _uri('icon_relation', $icon_filter);
                        if (empty($icon_relation['id'])) {
                            _model('icon_relation')->create($icon_relation_info);
                        } else {
                            _model('icon_relation')->update($icon_relation['id'], $icon_relation_info);
                        }
                    }
                }
            }

            // 更新sku信息
            $sku_ids = _model('sku')->getFields('id', array('goods_id'=>$id));
            $sku_input = $sku['price'];
            foreach ($sku_ids as $k=>$sku_id) {
                $sku_relation_list = _model('sku_relation')->getList(array('sku_id'=>$sku_id));
                $property_value_ids_count = count($sku_relation_list);
                $have_same_property = 0;
                foreach ($sku_input as $sku_k=>$sku_v) {
                    $curr_property_value_ids = explode('-', $sku_k);
                    $value_same = 0;
                    foreach ($sku_relation_list as $value_k=>$value_v) {
                        if (in_array($value_v['property_value_id'], $curr_property_value_ids)) {
                            $value_same++;
                        }
                    }
                    if ($value_same == $property_value_ids_count) {
                        $have_same_property = 1;
                        $curr_sku_ids  = $sku_k;
                        unset($sku_input[$sku_k]);
                        break;
                    }
                }
                // 拥有相同属性就更新
                if ($have_same_property == 1) {
                    // 更新sku信息
                    $new_sku['goods_id']     = $id;
                    $new_sku['market_price'] = $sku['market_price'][$curr_sku_ids];
                    $new_sku['price']        = $sku['price'][$curr_sku_ids];
                    $new_sku['stock']        = $sku['stock'][$curr_sku_ids];
                    $new_sku['sku_code']     = $sku['sku_code'][$curr_sku_ids];
                    _model('sku')->update($sku_id, $new_sku);

                    // 上传sku图片
                    if (!empty($sku_cover_input[$curr_sku_ids]['name'])) {
                        // 删除原有图片
                        $attachment_relation_info = _uri('attachment_relation', array('res_name'=>'sku', 'res_id'=>$sku_id));
                        if (!empty($attachment_relation_info)) {
                            attachment_helper::del_attachment('sku', $sku_id, $attachment_relation_info['attachment_id']);
                        }

                        // 更新现有图片
                        try {
                            $sku_cover_info = upload_file($sku_cover_input[$curr_sku_ids], true, 'sku');
                        } catch (Exception $e) {
                            return $e->getMessage();
                        }

                        // 建立图片关系
                        attachment_helper::add_attachment_relation('sku', $sku_id, $sku_cover_info['id']);
                    }

                    // 更新sku_ralation信息
                    $curr_property_value_ids = explode('-', $curr_sku_ids);
                    foreach ($curr_property_value_ids as $curr_property_value_id) {
                        $tmp_value = $sku['tmp_value'][$curr_property_value_id];
                        $property_filter = array(
                            'sku_id'            => $sku_id,
                            'property_value_id' => $curr_property_value_id
                        );
                        _model('sku_relation')->update($property_filter, array('tmp_value'=>$tmp_value));
                    }
                    unset($new_sku);
                } else {
                    // 未拥有相同属性 删除原有数据
                    // 删除原有图片
                    $attachment_relation_info = _uri('attachment_relation', array('res_name'=>'sku', 'res_id'=>$sku_id));
                    if (!empty($attachment_relation_info)) {
                        attachment_helper::del_attachment('sku', $sku_id, $attachment_relation_info['attachment_id']);
                    }

                    // 删除sku信息
                    _model('sku')->delete($sku_id);
                    _model('sku_relation')->delete(array('sku_id'=>$sku_id));
                }
            }

            // 插入新添加的sku属性
            if(count($sku_input)) {
                foreach ($sku_input as $input_sku_ids=>$v) {
                    // 更新sku信息
                    $new_sku['goods_id']     = $id;
                    $new_sku['market_price'] = $sku['market_price'][$input_sku_ids];
                    $new_sku['price']        = $sku['price'][$input_sku_ids];
                    $new_sku['stock']        = $sku['stock'][$input_sku_ids];
                    $new_sku['sku_code']     = $sku['sku_code'][$input_sku_ids];
                    $sku_id = _model('sku')->create($new_sku);

                    // 上传sku图片
                    if (!empty($sku_cover_input[$input_sku_ids]['name'])) {
                        try {
                            $sku_cover_info = upload_file($sku_cover_input[$input_sku_ids], true, 'sku');
                        } catch (Exception $e) {
                            return $e->getMessage();
                        }

                        // 建立图片关系
                        attachment_helper::add_attachment_relation('sku', $sku_id, $sku_cover_info['id']);
                    }

                    // 插入sku_ralation信息
                    $curr_property_value_ids = explode('-', $input_sku_ids);
                    foreach ($curr_property_value_ids as $curr_property_value_id) {
                        foreach ($property_value_ids as $property_k=>$property_v) {
                            if (in_array($curr_property_value_id, $property_v)) {
                                $property_id = $property_k;
                                break;
                            }
                        }
                        $sku_relation_info['goods_id']          = $id;
                        $sku_relation_info['sku_id']            = $sku_id;
                        $sku_relation_info['property_value_id'] = $curr_property_value_id;
                        $sku_relation_info['property_id']       = $property_id;
                        $sku_relation_info['tmp_value']         = $sku['tmp_value'][$curr_property_value_id];
                        _model('sku_relation')->create($sku_relation_info);
                    }
                    unset($new_sku);
                }
            }
        } else {
            // 删除原有所有sku属性
            $sku_ids = _model('sku')->getFields('id', array('goods_id'=>$id));
            if (!empty($sku_ids)) {
                $attachment_relation_list = _model('attachment_relation')->getList(array('res_name'=>'sku','res_id'=>$sku_ids));
                /*
                if (!empty($attachment_relation_list)) {
                    foreach ($attachment_relation_list as $k=>$v) {
                        attachment_helper::del_file('sku', $v['sku_id'], $v['file_id']);
                    }
                }
                */
                _model('sku')->delete(array('goods_id'=>$id));
                _model('sku_relation')->delete(array('goods_id'=>$id));
                /*
                $file_ids = _model('icon_relation')->getFields('file_id', array('goods_id'=>$id));
                if (!empty($file_ids)) {
                    foreach ($file_ids as $k=>$v) {
                        attachment_helper::del_file('icon', false, $v['file_id']);
                    }
                }
                */
                _model('icon_relation')->delete(array('goods_id'=>$id));
            }

            // 创建新属性
            $tmp_sku['goods_id'] = $id;
            if (isset($sku['price'])) {
                //上传icon图片
                $icon = $this->exchangeArr($icon);
                foreach ($icon as $k=>$v) {
                    if (!empty($v['name'])) {
                        try {
                            $icon_info = upload_file($v, true, 'icon');
                        } catch (Exception $e) {
                            return $e->getMessage();
                        }

                        $icon_filter = array(
                            'goods_id'          => $id,
                            'property_value_id' => $k
                        );
                        $icon_relation_info = array(
                                'goods_id'          => $id,
                                'property_value_id' => $k,
                                'attachment_id'           => $icon_info['id']
                            );
                        $icon_relation = _uri('icon_relation', $icon_filter);
                        if (empty($icon_relation['id'])) {
                            _model('icon_relation')->create($icon_relation_info);
                        } else {
                            _model('icon_relation')->update($icon_relation['id'], $icon_relation_info);
                        }
                    }
                }

                //上传sku图片
                $sku_cover = $this->exchangeArr($sku_cover);
                foreach ($sku_cover as $k=>$v) {
                    if (!empty($v['name'])) {
                        try {
                            $sku_cover_info[$k] = upload_file($v, true, 'sku');
                        } catch (Exception $e) {
                            return $e->getMessage();
                        }
                    }
                }

                // 拼接sku_info
                $new_sku['market_price'] = $sku['market_price'];
                $new_sku['price'] = $sku['price'];
                $new_sku['stock'] = $sku['stock'];
                $new_sku['sku_code'] = $sku['sku_code'];
                $new_sku = $this->exchangeArr($new_sku);

                // 创建sku记录
                foreach ($new_sku as $k=>$v) {
                    $v['goods_id'] = $id;
                    $sku_id = _model('sku')->create($v);

                    // 建立图片关系
                    attachment_helper::add_attachment_relation('sku', $sku_id, $sku_cover_info[$k]['id']);

                    // 添加对应的sku_relation记录
                    $value_ids = explode('-', $k);
                    foreach ($value_ids as $key=>$value) {
                        // 获取属性id
                        foreach ($property_value_ids as $value_k => $value_v) {
                            if (in_array($value, $value_v)) {
                                $property_id = $value_k;
                                break;
                            }
                        }
                        $sku_relation_info['goods_id']          = $id;
                        $sku_relation_info['sku_id']            = $sku_id;
                        $sku_relation_info['property_value_id'] = $value;
                        $sku_relation_info['property_id']       = $property_id;
                        $sku_relation_info['tmp_value']         = $sku['tmp_value'][$value];
                        _model('sku_relation')->create($sku_relation_info);
                    }
                }
            } else {
                // 添加一条临时 sku
                _model('sku')->create($tmp_sku);
            }
        }

//         unset($info['sale_count']);
//         unset($info['category_id']);
//         unset($info['recommend']);
//         unset($info['type']);
//         unset($info['series_id']);
//         unset($info['market_price']);
//         unset($info['price']);
//         unset($info['is_sale']);
//         $info['goods_id'] = $id;
//         _model('goods_snapshot')->create($info);

        Response::redirect(AnUrl('goods/admin'));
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

            $goods_info = _uri('goods', (int)$v);
            if (!$goods_info) {
                continue;
            }

            if ($goods_info['is_sale']) {
                return '不能删除已上架的商品';
            }

            if (1 == $goods_info['status']) {
                _model('goods')->update($v, array('status'=>0));
            } else {
                _model('goods')->delete($v);
            }
        }

        return 'ok';
    }

    /**
     * 更改状态
     * @return array
     */
    public function change_status()
    {
        $id = Request::getParam('id', 0);
        $status = Request::getParam('status', 1);

        if (!$id) {
            return '请选择要更改的内容';
        }

        $goods_info = _uri('goods', $id);
        if ($status == $goods_info['status']) {
            return '已经执行过此操作，不用重复提交';
        }

        if (1 == $status) {
            _model('goods')->update($id, array('status'=>1));
        }

        return 'ok';
    }

    /**
     * 是否上架
     * @return array
     */
    public function change_sale()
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

            $goods_info = _uri('goods', (int)$v);
            if (!$goods_info) {
                continue;
            }

            $is_sale = $goods_info['is_sale'] ? 0 : 1;

            _model('goods')->update($v, array('is_sale'=>$is_sale));
        }

        return 'ok';
    }

    /**
     * ajax删除图片
     * @return array
     */
    public function set_cover()
    {
        $goods_id   = Request::getParam('goods_id', 0);
        $file_id  = Request::getParam('file_id', 0);

        if (!$goods_id) {
            return '请选择要设置位封面的图片';
        }

        _model('goods')->update($goods_id, array('cover'=>$file_id));

        return 'ok';
    }

    /**
     * ajax删除图片
     * @return array
     */
    public function delete_res()
    {
        $res_name = Request::getParam('res_name', 'recommend');
        $res_id   = Request::getParam('res_id', 0);
        $file_id  = Request::getParam('file_id', 0);
        $is_cover = Request::getParam('is_cover', 0);
        $cover    = Request::getParam('cover', 0);

        if (!$file_id) {
            return '请选择需要删除的图片';
        }

        attachment_helper::del_attachment_relation($res_name, $res_id, $file_id);

        if ($cover && $res_id) {
            _model('goods')->update($res_id, array('cover'=>$cover));
        } else {
            if ($is_cover == 1) {
                _model('goods')->update($res_id, array('cover'=>''));
            }
        }

        return 'ok';
    }

    /**
     * ajax查看推荐信息
     * @return array
     */
    public function view_recommend()
    {
        $goods_id = Request::getParam('goods_id', 0);

        if (!$goods_id) {
            return '请选择要推荐的内容';
        }

        $goods_info = _uri('goods', $goods_id);

        $recommend_relation_list = _model('attachment_relation')->getList(array('res_id'=>$goods_id, 'res_name'=>'recommend'), ' LIMIT 0,1');
        PRINT_R($recommend_relation_list);
        if (!empty($recommend_relation_list[0]['attachment_id'])) {
            $file_info = _uri('attachment', $recommend_relation_list[0]['attachment_id']);

            $view_info['recommend'] = $goods_info['recommend'];
            $view_info['attachment_path'] = $file_info['path'];
            $view_info['attachment_id']   = $file_info['id'];

            return array('info'=>'ok','data'=>$view_info);
        }

        return '暂无图片';
    }

    /**
     * ajax推荐到首页
     * @return array
     */
    public function check_recommend()
    {
        $goods_id  = Request::getParam('goods_id', 0);
        $recommend = Request::getParam('recommend', 0);
        $file_id   = Request::getParam('file_id', 0);
        if (!$goods_id) {
            return '请选择要推荐的内容';
        }

        $goods_info = _uri('goods', $goods_id);

        _model('goods')->update($goods_id, array('recommend'=>$recommend));

        return 'ok';
    }

    /**
     * 三维数组转换
     * @return array
     */
    private function exchangeArr($arr)
    {
        foreach ($arr as $key=>$value) {
            foreach ($value as $k=>$v) {
                $new_arr[$k][$key] = $v;
            }
        }
        return $new_arr;
    }

    public function test()
    {
        $info = _uri('attachment', 16);
        var_dump($info);
        var_dump(pathinfo($info['path']));
        echo _image($info['path'], 'big');
    }
}
?>