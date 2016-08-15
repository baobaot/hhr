<?php

class excel_widget
{
    private $_HANDLE;
    private $_DATA = array();
    private $_file;
    private $_export_dir = '';
    private $_export = false;

    public function __construct() {
        $this->_HANDLE = new PHPExcel();
        $this->_HANDLE->getDefaultStyle()->getFont()->setName('宋体');
        $this->_export_dir = EXPORT_PATH;
    }

    private function set_data() {
        foreach ($this->_DATA as $sheet_id => $sheet_data) {
            if (is_array($sheet_data) && isset($sheet_data[0])) {
                $this->_HANDLE->createSheet($sheet_id);
                $_sheet = $this->_HANDLE->getSheet($sheet_id);
                $_sheet->setTitle($sheet_data[0]);


                if (is_array($sheet_data[1])) {
                    foreach ($sheet_data[1] as $column_id => $column_data) {

                    }
                }
            }
        }
    }

    private function exec_export() {
        $title = $this->_file;
        $objWriter = PHPExcel_IOFactory::createWriter($this->_HANDLE, 'Excel2007');
        if ($this->_export) {
            $objWriter->save($this->_export_dir . $title);
        } else {
            //设置页面类型
            header("Content-Type: application/vnd.ms-excel");
            //用于下载的文件头
            header("Content-Type: application/force-download");
            header("Content-Type: application/download");
            header("Content-Type: application/octet-stream");

            // ff正常，ie不正常，下面是从网站找到的解决方案
            if (preg_match('/MSIE/', $_SERVER['HTTP_USER_AGENT'])) {
                $title = rawurlencode($title);
            }
            header("Content-Disposition: attachment; filename=" . $title);
            header("Content-Transfer-Encoding: binary");
            //最后修改时间
            header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
            //不使用缓存
            header('Cache-Control: ust-revalidate, post-check=0, pre-check=0');
            header('Cache-Control: public');
            header("Expires: 0");
            header("Pragma: public");
            $objWriter->save('php://output');
            exit;
        }
    }

    public function export($file_name, $data, $export = false) {
        if (empty($data) || empty($file_name)) {
            return false;
        }

        $this->_file = $file_name;
        $this->_export = !!$export;

        $this->_data = $data;
        $this->set_data();

        $this->exec_export();
    }
}

?>