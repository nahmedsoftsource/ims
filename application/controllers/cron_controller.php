<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Cron_controller extends CI_Controller {
	protected $_data 				= array();
	protected $_admin_profile 		= array();

	public function __construct()
	{

		parent::__construct();

		$this->load->model('admin/sql_model');
		$this->load->model('admin/vms_model');
        $this->load->model('admin/reminder_model');
        $this->load->library('email');
    }

	public function index()
	{
        echo "Access Denied";
    }

    function establishmentUpdator($date="")
    {

        if($date==""){
        $createdDateTime =  date("Y-m-d", strtotime("-1 day", time()));
        }else{
            $createdDateTime = $date;
        }
		
		
        $this->vms_model->insertUpdateEstablishments($createdDateTime);
        $this->sendUpdateToBusiness();
    }


    function getEstablishmentsByAC($activityCode = "")
    {
        if($activityCode!="" && is_numeric($activityCode))
        {
            $activityCodeData = $this->sql_model->get_table_colums('activity_codes', 'id', " WHERE activity_code=".$activityCode."", true);

            if(is_array($activityCodeData) && count($activityCode) >0)
            {
                $this->vms_model->getEstablishmentsFromVMSByAC($activityCode);
            }else{
                echo "no record found";
            }


        }else
        {
            echo "select activity code";
        }
    }

    function getEstablishmentsClassificationByAC($activityCode = "")
    {
        if($activityCode!="" && is_numeric($activityCode))
        {
            $activityCodeData = $this->sql_model->get_table_colums('activity_codes', 'id', " WHERE activity_code=".$activityCode."", true);

            if(is_array($activityCodeData) && count($activityCode) >0)
            {
                $this->vms_model->getEstablishmentsClassificationFromVMSByAC($activityCode);
            }else{
                echo "no record found";
            }


        }else
        {
            echo "select activity code";
        }
    }

    function sendUpdateToBusiness()
    {

       // error_reporting(E_ALL);

        header('Content-Type: text/html; charset=utf-8');

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $heading=array("Establishment Name", "Establishment Name((Arabic)", "License No.", "License Issue Date", "License Expiry Date", "Status" );
        //  $heading2=array(lang("label_classification"),lang("label_total_tasks_for_dst"));
        //Create a new Object
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->getActiveSheet()->setTitle("License Expiring Today");



        //Loop Heading
        $rowNumberH = 1;

        $colH = 'A';

        foreach($heading as $h){
            $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
            $colH++;
        }

        $today =  date("Y-m-d", time());

        $parameters = array("start_date"=>$today, "end_date"=>$today,"openStatus"=>0, "pagination"=>"no");

        $data = $this->reminder_model->getExpiredLicensesEstablishmentsListing($parameters);


        $maxrow= (count($data)+1);

        $row = 2;
        $no = 1;
        if(isset($data) && is_array($data) && count($data) > 0)
        {
            foreach($data as $value){
                $status = ($value["is_closed"] == 0)?"Open":"Closed";


                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["company_name"]);
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$value["company_name_arabic"]);
                $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$value["license_info"]);
                $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$value["license_issue_date"]);
                $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$value["license_expire_date"]);
                $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$status);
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


        $objPHPExcel->getActiveSheet()->getStyle('A1:F'.$maxrow)->applyFromArray($styleArray);

        $objPHPExcel->getActiveSheet()->getStyle('A1:F1')->getFont()->setBold(true);
        //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);


        $objPHPExcel->createSheet(1); //Setting index when creating
        $objPHPExcel->setActiveSheetIndex(1);
        $objPHPExcel->getActiveSheet()->setTitle("All Expired License");


        $rowNumberH = 1;

        $colH = 'A';

        foreach($heading as $h){
            $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
            $colH++;
        }

        $parameters = array("today"=>$today, "openStatus"=>0, "pagination"=>"no");

        $allExpiredLicenses = $this->reminder_model->getExpiredLicensesEstablishmentsListing($parameters);

        $maxrow = (is_array($allExpiredLicenses) && count($allExpiredLicenses) > 0 )?(count($allExpiredLicenses)+1):0;

        //$maxrow= (count($allExpiredLicenses)+1);

        $row = 2;
        $no = 1;

        if(isset($allExpiredLicenses) && is_array($allExpiredLicenses) && count($allExpiredLicenses) > 0)
        {
            foreach($allExpiredLicenses as $value){
                $status = ($value["is_closed"] == 0)?"Open":"Closed";


                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["company_name"]);
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$value["company_name_arabic"]);
                $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$value["license_info"]);
                $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$value["license_issue_date"]);
                $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$value["license_expire_date"]);
                $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$status);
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


        $objPHPExcel->getActiveSheet()->getStyle('A1:F'.$maxrow)->applyFromArray($styleArray);

        $objPHPExcel->getActiveSheet()->getStyle('A1:F1')->getFont()->setBold(true);


        //Save as an Excel BIFF (xls) file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

        $fileName = "ExpiringLicensesList-".date("Y-m-d", time()).".xls";
        //header('Content-Type: application/vnd.ms-excel');
        //header('Content-Disposition: attachment;filename="ExpiringLicenses-'.date("Y-m-d", time()).'.xls"');
        //header('Cache-Control: max-age=0');

        //$objWriter->save('php://output');

        $objWriter->save(str_replace(__FILE__,FILE_SERVER_PATH .$fileName,__FILE__));


        // send email to business

        if(file_exists(FILE_SERVER_PATH.$fileName))
        {

            $emailBusinessData =  $this->sql_model->get_table_colums("expiry_email_log", "id", " WHERE   type='business' AND convert(datetime, convert(varchar(10), sending_datetime, 102)) <= convert(datetime, convert(varchar(10), '".$today."', 102))", true  );

            if(!isset($emailBusinessData["id"]))
            {
                $emailSetting =  $this->sql_model->get_table_colums("general_setting", "id, setting_key, setting_value", " WHERE setting_key = 'license_expiry_email'", true  );

                if(isset($emailSetting) && isset($emailSetting["setting_value"]) && $emailSetting["setting_value"]!="")
                {
                    $email =$emailSetting["setting_value"];

                    $emailTemplateName = "Email-".date("Y-m-d", time()).".html";


                    $this->_data["fileName"]= $fileName;
                    $message =$this->load->view("admin/email/license_expiry_template_for_business",$this->_data,TRUE);


                    file_put_contents(FILE_SERVER_PATH.$emailTemplateName, $message);


                    //daily business email
                    $subject = "Establishment Licenses Expiry List";

                    $result = $this->email
                        ->from(FROM_EMAIL)
                        ->to($email)
                        ->subject($subject)
                        ->message($message)
                        ->send();

                    $expiryAlertFieldForBusinessData = array("receivedId"=>0, "email"=>$email, "type"=>"business");

                    $this->sql_model->insertRecord("expiry_email_log", $expiryAlertFieldForBusinessData);


                }
            }
        }

        exit();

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