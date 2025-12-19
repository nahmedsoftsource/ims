<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Dnrd_controller extends CI_Controller {
	protected $_data 				= array();
	protected $_admin_profile 		= array();

	public function __construct()
	{

		parent::__construct();

		$this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');


    }

	public function index()
	{
        echo "Access Denied";
    }


    function saveDailyDnrdTasks()
    {

        error_reporting(E_ALL);

        $today =  date("Y-m-d", time());

        $parameters = array("start_date"=>$today, "end_date"=>$today);
        $data = $this->admin_model->getDailyDnrdTasks($parameters);


        if(isset($data) && count($data) > 0)
        {

            header('Content-Type: text/html; charset=utf-8');

            require_once(APPPATH . 'libraries/PHPExcel.php');

            $heading=array("License Number", "Establishment Name", "Establishment Name (Arabic)", "Reference Number",  "Reason Description", "Reason Description (Arabic)", "Inspection Date" , "Comments");
            //  $heading2=array(lang("label_classification"),lang("label_total_tasks_for_dst"));
            //Create a new Object
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->getActiveSheet()->setTitle("Dnrd Tasks");



            //Loop Heading
            $rowNumberH = 1;

            $colH = 'A';

            foreach($heading as $h){
                $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
                $colH++;
            }

            $maxrow= (count($data)+1);

            $row = 2;
            $no = 1;
            if(isset($data) && is_array($data) && count($data) > 0)
            {
                foreach($data as $value){



                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["license_info"]);
                    $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$value["company_name"]);
                    $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$value["company_name_arabic"]);
                    $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$value["id"]);
                    $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$value["dnrd_reason"]);
                    $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$value["dnrd_reason_arabic"]);
                    $objPHPExcel->getActiveSheet()->setCellValue('G'.$row, date("Y-m-d H:i A",strtotime( $value["completed_date"])));
                    $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,$value["dnrd_notes"]);

                    $row++;
                    $no++;
                }
            }

            //Freeze pane
            $objPHPExcel->getActiveSheet()->freezePane('A2');
            //Cell Style
            $styleArray = array(
                'borders' => array(
                    'allborders' => array(
                        'style' => PHPExcel_Style_Border::BORDER_THIN
                    )
                )
            );


            $objPHPExcel->getActiveSheet()->getStyle('A1:H'.$maxrow)->applyFromArray($styleArray);

            $objPHPExcel->getActiveSheet()->getStyle('A1:H1')->getFont()->setBold(true);
            //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);






            //Save as an Excel BIFF (xls) file
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

            $fileName = date("Y-m-d", time()).".xls";
            //header('Content-Type: application/vnd.ms-excel');
            //header('Content-Disposition: attachment;filename="ExpiringLicenses-'.date("Y-m-d", time()).'.xls"');
            //header('Cache-Control: max-age=0');

            //$objWriter->save('php://output');

            $objWriter->save(str_replace(__FILE__,FILE_SERVER_PATH .$fileName,__FILE__));


            // send email to business

            exit();


        }



    }

	##########################################Login Admin############################################

	function output($data)
	{
		header('Content-type: application/json');
		echo json_encode($data);
	}
}
/* End of file login.php */
/* Location: ./application/controllers/admin/Login.php */