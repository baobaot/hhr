<?php

class excel_widget
{
    private $_HANDLE;
    private $_DATA = array();
    private $_FILE;
    private $_EXPORT_DIR = '';
    private $_EXPORT = false;

    public function __construct() {
        $this->_HANDLE = new PHPExcel();
        $this->_HANDLE->getDefaultStyle()->getFont()->setName('宋体');
        $this->_EXPORT_DIR = EXPORT_PATH;
    }

    /**
     * @throws Exception
     *
     * [
     *   {
     *     name: 'sheet_name',
     *     data: {
     *       title: [],
     *       format: [],
     *       data: []
     *     }
     *   }
     * ]
     */
    private function set_data() {
        foreach ($this->_DATA as $sheet_id => $sheet_data) {
            if (is_array($sheet_data)) {
                $this->_HANDLE->createSheet($sheet_id);
                $_sheet = $this->_HANDLE->getSheet($sheet_id);

                // 补名字
                if (!isset($sheet_data['name'])) {
                    $sheet_name = 'sheet_' . $sheet_id;
                } else {
                    $sheet_name = $sheet_data['name'];
                }

                $_sheet->setTitle($sheet_name);

                if (is_array($sheet_data['data'])) {

                    $table = $sheet_data['data'];

                    if (isset($table['title'])) {

                    }

                    if (isset($table['format'])) {
                        foreach ($table['format'] as $column_key => $column_config) {
                            $column_index = tools_helper::excel_column_encode($column_key);
                            if (isset($column_config['type'])) {
                                switch ($column_config['type']) {
                                    case 'string':
                                        $_sheet->getStyle($column_index)->getNumberFormat()->setFormatCode("@");
                                        break;
                                }
                            }
                        }
                    }

                    $row_index = 1;
                    foreach ($table['data'] as $row_key => $row_data) {
                        $column_index = 0;
                        foreach ($row_data as $column_key => $column_data) {
                            $index = tools_helper::excel_column_encode($column_index) . $row_index;
                            $_sheet->setCellValue($index, $column_data);
                            $column_index++;
                        }
                        $row_index++;
                    }
                }
            }
        }
    }

    private function exec_export() {
        $title = $this->_FILE;
        $objWriter = PHPExcel_IOFactory::createWriter($this->_HANDLE, 'Excel2007');
        if ($this->_EXPORT) {
            $objWriter->save($this->_EXPORT_DIR . $title);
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
            header("Content-Disposition: attachment; filename=" . $title . '.xls');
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

        $this->_FILE = $file_name;
        $this->_EXPORT = !!$export;
        $this->_DATA = $data;

        $this->set_data();

        $this->exec_export();
    }
}

?>