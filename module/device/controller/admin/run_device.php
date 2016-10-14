<?php

/**
 * 设备管理状态更新
 */
class Action
{
    private $per_page = 100;

    /**
     * 显示列表
     */
    public function index() {
        Response::display('admin/import_device.html');
    }

    /**
     * 修改状态
     */
    public function import_device() {
        $renew_type = Request::getParam('device_type', 0);
        $device_ids = Request::getParam('device_ids', '');
        if ($device_ids) {
            //            echo strtolower($_FILES["device_file"]["type"]);
            //            exit();
            //            if(strtolower($_FILES["device_file"]["type"]) != 'text/csv'){
            //                echo '上传文件类型错误';
            //                exit();
            //            }

            //            $file = fopen($_FILES["device_file"]["tmp_name"],"r");
            //            while(! feof($file)){
            //                $line = fgetcsv($file)[0];
            //                if($line){
            //                    $prefix = strtoupper(substr($line, 0, 2));
            //                    $device = _model('device') -> read(array('code' => $line));
            //                    if($device){
            //                        _model('device')->update(array('code' => $line), array('type'=>$prefix, 'status'=>$renew_type));
            //                        $new_device = $device['id'];
            //                    } else {
            //                        $new_device = _model('device')->create(array('code' => $line, 'type'=>$prefix, 'status'=>$renew_type, 'add_time' => date('Y-m-d H:i:s', time())));
            //                    }
            //
            //                    // 将修改历史插入设备历史中
            //                    _model('store_device_record')->create(array('store_id' => '' ,'type'=>$prefix, 'dev_id' => $new_device, 'status' => $renew_type, 'add_time' => date('Y-m-d H:i:s', time())));
            //                }
            //            }
            //            fclose($file);

            $device_list = explode(PHP_EOL, $device_ids);
            //            var_dump($device_list);
            //            exit();
            foreach ($device_list as $k => $v) {
                $code = trim($v);
                if ($code) {
                    $code = strtoupper($code);
                    $type = device_helper::get_device_type_by_code($code);
                    $device = _model('device')->read(array('code' => $code));
                    if ($device) {
                        _model('device')->update(array('code' => $code), array(
                            'type' => $type,
                            'status' => $renew_type
                        ));
                        $new_device = $device['id'];
                    } else {
                        $new_device = _model('device')->create(array(
                            'code' => $code,
                            'type' => $type,
                            'status' => $renew_type,
                            'add_time' => date('Y-m-d H:i:s', time())
                        ));
                    }

                    // 将修改历史插入设备历史中
                    _model('store_device_record')->create(array(
                        'store_id' => '',
                        'type' => $type,
                        'dev_id' => $new_device,
                        'status' => $renew_type,
                        'add_time' => date('Y-m-d H:i:s', time())
                    ));
                }
            }

            Response::redirect(AnUrl('device/admin/index'));
        } else {
            return '请选择文件';
        }
    }
}
