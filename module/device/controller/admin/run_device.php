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
    public function index()
    {
        Response::display('admin/import_device.html');
    }

    /**
     * 修改状态
     */
    public function import_device(){
        $renew_type = Request::getParam('device_type', 0);
        if ($_FILES["device_file"]["error"] > 0){
            echo '上传文件失败';
        } else {
//            echo strtolower($_FILES["device_file"]["type"]);
//            exit();
            if(strtolower($_FILES["device_file"]["type"]) != 'text/csv'){
                echo '上传文件类型错误';
                exit();
            }

            $file = fopen($_FILES["device_file"]["tmp_name"],"r");
            while(! feof($file)){
                $line = fgetcsv($file)[0];
                if($line){
                    $prefix = strtoupper(substr($line, 0, 2));
                    $db_name = machine_config::$device_prefix[$prefix];

                    if(!$db_name){
                        $db_name = 'device';
                    }

                    $device = _model($db_name) -> read(array($db_name.'_no' => $line));
                    if($device){
                        _model($db_name)->update(array($db_name.'_no' => $line), array('status'=>$renew_type));
                    } else {
                        _model($db_name)->create(array($db_name.'_no' => $line), array('status'=>$renew_type));
                    }
                }
            }
            fclose($file);

            Response::redirect(AnUrl('device/admin/index'));
        }
    }
}
