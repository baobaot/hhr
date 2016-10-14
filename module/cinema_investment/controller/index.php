<?php
/**
 * 冰川时代5海报上传
 */
class Action
{
    /**
     * 处理登陆
     * @return json
     */
    public function login() {
        $username = an_request('username', '');
        $password = an_request('password', '');
        $validate_code = an_request('validate_code', '');

        //数据必填及格式校验
        $this->login_vadation($username, $password);
        //验证验证码
        $this->code_vadation($validate_code);

        //验证用户名密码
        $parent_id = user_helper::get_user_id_by_password($username, $password);
        if (empty($parent_id)) {
            return_data(1, '用户名不存在或密码错误');
        }

        $userinfo = user_helper::get_user_info($parent_id);
        //判断是否为影投管理员
        if (!in_array($userinfo['role_type'], array(user_config::CINEMA_INVESTMENT_MANAGER))) {
            return_data(1, '您无权限登陆');
        }

        $_SESSION['user_role_id'] = intval($userinfo['role_type']);
        $_SESSION['user_id'] = $userinfo['id'];

        return_data(0, 'success');
    }

    /**
     * 任务上传页
     * @return json
     */
    public function index() {
        $module_path = '/module/cinema_investment';
        Response::assign('module_path', $module_path);

        if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
            Response::display('login.html');
            return false;
        }

        $parent_id = $_SESSION['user_id'];
        $user = user_helper::get_user_info($parent_id);

        $store_ids = array(307, 312);
        $deliver_order_num = order_helper::get_order_num_by_progress(array(5), $type = 5, array('store_id' => $store_ids));
        $receiver_order_num = order_helper::get_order_num_by_progress(array(10), $type = 5, array('store_id' => $store_ids));
        $cancel_order_num = order_helper::get_order_num_by_progress(array(15), $type = 5, array('store_id' => $store_ids));
        $all_order_num = order_helper::get_order_num_by_progress(array(1,3,5,10,15), $type = 5, array('store_id' => $store_ids));

        $res = array(
            'realname' => $user['realname'],
            'store_num' => count($store_ids),
            'deliver_order_num' => $deliver_order_num, //配送中订单总数
            'receiver_order_num' => $receiver_order_num, //已收货订单总数
            'cancel_order_num' => $cancel_order_num, //撤销订单总数
            'all_order_num' => $all_order_num, //所有订单总数
            'store_half_year_order_data' => store_helper::get_half_year_order_by_store_id($store_ids), //近半年的进货金额与订单数量
        );

        Response::assign('data', $res);
        Response::display('index.html');
    }

    //处理海报上传
    public function upload() {
        $module_path = '/module/glacial_era';
        Response::assign('module_path', $module_path);

        if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
            Response::display('login.html');
            return false;
        }

        $parent_id = $_SESSION['user_id'];
        $store_id = an_request('store_id', 0);
        $image = an_request('image', '');
        $image_data = an_request('image_data', '');

        //数据必填校验
        $this->upload_vadation($store_id, $image, $image_data);

        //将jpeg的扩展名改成jpg
        $extname = pathinfo($image, PATHINFO_EXTENSION);
        $extname = $extname == 'jpeg' ? 'jpg' : $extname;

        $file_name = md5($image . datetime()) . '.' . $extname;
        //图片上传
        file_put_contents('/tmp/' . $file_name, base64_decode($image_data));
        if (!ONDEV) {
            $file_path = aliysso_helper::sso_upload_file($file_name, '/tmp/' . $file_name);
        } else {
            $file_path = move_image($file_name);
        }

        $info = array();
        if (!$file_path) {
            $info = array('flag' => 1, 'message' => '文件上传失败');
        } else {
            $table_name = 'topic_glacial_era';
            $data = array(
                'parent_id' => $parent_id,
                'store_id' => $store_id,
                'src' => $file_path,
                'status' => 0, //重新上传时把状态改为待审核
                'upload_time' => datetime() //重新上传时更新上传时间
            );

            $res = _model($table_name)->read(array('store_id' => $store_id, 'parent_id' => $parent_id));
            if (!$res) {
                _model($table_name)->create($data);
            } else {
                if ($res['status'] == 1) {
                    $info = array('flag' => 1, 'message' => '此图片已审核通过, 不允许再次上传');
                } else {
                    _model($table_name)->update($res['id'], $data);
                }
            }

            if (!$info) {
                $info = array('flag' => 1, 'message' => '上传成功');
            }
        }

        Response::assign('info', $info);
        Response::display('result.html');
    }

    /**
     * 退出登陆
     * @return json
     */
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            unset($_SESSION['user_id']);
            unset($_SESSION['user_role_id']);
        }

        Response::redirect('glacial_era');
    }

    /**
     * 登陆验证
     * @param string $username 用户名
     * @param string $password 密码
     * @return json
     */
    private function login_vadation($username, $password) {
        if (!$username || !user_helper::is_mobile($username)) {
            return_data(1, '手机号格式不正确');
        }
        if (!$password) {
            return_data(1, '请输入密码');
        }
    }

    /**
     * 上传验证验证
     * @param int $store_id 门店id
     * @param string $image 图片名称
     * @param string $image 二进制图片
     * @return json
     */
    private function upload_vadation($store_id, $image, $image_data) {
        if (!$store_id) {
            return_data(1, '请选择门店');
        }
        if (!$image || !$image_data) {
            return_data(1, '请上传图片');
        }
    }

    private function code_vadation($validate_code) {
        if (!$validate_code) {
            return_data(1, '请输入验证码');
        }
        if (empty($_SESSION['securimage_code_value'])) {
            return_data(1, '验证码已过期，请点击图片刷新');
        }

        $captcha = strtolower($validate_code);
        $code    = strtolower($_SESSION['securimage_code_value']);

        if ($validate_code != $code) {
            return_data(1, '请按照图片中的字符正确填写验证码，不区分大小写');
        }
    }
}


?>