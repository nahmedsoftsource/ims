<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Import_controller extends CI_Controller {
	protected $_data 				= array();
	protected $_admin_profile 		= array();

	public function __construct()
	{

		parent::__construct();
		$this->load->model('admin/sql_model');

    }


    function index(){


        $worksheets = array();
	    require_once(APPPATH . 'libraries/PHPExcel.php');
        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/tasksTimeSheet.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 0;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $key=>$worksheet) {
            $worksheets = $worksheet->toArray();
        }

        $counter= 0 ;
        $id = "";
        if(is_array($worksheets) && count($worksheets) >0)
        {

            foreach ($worksheets as $value)
            {
                if(isset($value[0]) && isset($value[1])){
                    $id =  $value[0];
                    $time =  strtotime($value[1]);
                    $started_time = date("Y-m-d H:i:s", $time );

                    $this->sql_model->updateRecord("tasks", array("started_time"=>$started_time), array("id"=>$id));
                    $counter++;
                }

            }
            echo $counter;
        }
    }
    




}
/* End of file login.php */
/* Location: ./application/controllers/admin/Login.php */