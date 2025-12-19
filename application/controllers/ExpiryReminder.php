<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class ExpiryReminder extends CI_Controller {
	protected $_data 				= array();
	protected $_admin_profile 		= array();

	public function __construct()
	{

		parent::__construct();

		$this->load->model('admin/sql_model');
		$this->load->model('admin/reminder_model');
        $this->load->library('email');
        ini_set('display_errors', 0);
    }

	public function index()
	{
        echo "Access Denied";
    }

    function sendLicenseExpiryReminderToEstablishment()
    {
        $today =  date("Y-m-d", time());
        $noOfDays = 30;
        $daysSetting =  $this->sql_model->get_table_colums("general_setting", "id, setting_key, setting_value", " WHERE setting_key = 'license_expiry_alert'", true  );

        if(isset($daysSetting["id"]) && $daysSetting["id"] > 0 &&  isset($daysSetting["setting_value"]) && $daysSetting["setting_value"] > 0)
        {
            $noOfDays = $daysSetting["setting_value"];
        }

      //  $nextDate =  date('Y-m-d', strtotime("+".$noOfDays." days"));

        // get licenses which are going to expire today
        $parameters = array("start_date"=>$today, "end_date"=>$today,"openStatus"=>0, "pagination"=>"no");

        $data = $this->reminder_model->getExpiredLicensesEstablishmentsListing($parameters);

		
        if(isset($data) && is_array($data) && count($data) > 0)
        {
            foreach ($data as $establishment)
            {
                //expiry reminder email
                $establishmentId = $establishment["id"];


                $emailReminderData =  $this->sql_model->get_table_colums("expiry_email_log", "id", " WHERE receivedId =".$establishmentId." AND type='reminder' AND convert(datetime, convert(varchar(10), sending_datetime, 102)) <= convert(datetime, convert(varchar(10), '".$today."', 102))", true  );
                if(!isset($emailReminderData["id"]))
                {
                    $this->_data["establishment"] = $establishment;

                    $message =$this->load->view("admin/email/license_expiry_template",$this->_data,TRUE);
                    /* if(isset($company_data["extra_email"]) && $company_data["extra_email"]!=""){
                         $email.= ",".$company_data["extra_email"];
                     }*/

                    $email =  "";
                    if(isset($establishment["email_address"]) && $establishment["email_address"]!="")
                    {
                        $email = $establishment["email_address"];
                    }

                    if(isset($establishment["pro_email"]) && $establishment["pro_email"]!="")
                    {
                        $email =($email!="")?", ".$establishment["pro_email"]:$establishment["pro_email"];
                    }
                    $fileName = $establishment["license_info"]."_".date("Y-m-d", time()).".html";

                    file_put_contents(FILE_SERVER_PATH.$fileName, $message);

					
                    $subject = "License Expiry Reminder  تذكير بإنتهاء صلاحية الرخصة";



                    //no-reply@dubaitourism.ae
                    $result = $this->email
                        ->from(FROM_EMAIL)
                        ->to($email)
                        ->subject($subject)
                        ->message($message)
                        ->send();

                    $expiryFieldData = array("receivedId"=>$establishmentId, "email"=>$email, "type"=>"reminder");

                    $this->sql_model->insertRecord("expiry_email_log", $expiryFieldData);
                }



            }
        }


        //get license  which are going to expire in coming  selected days

        $nextDate =  date('Y-m-d', strtotime("+".$noOfDays." days"));

        // get licenses which are going to expire today
        $parameters2 = array("start_date"=>$nextDate, "end_date"=>$nextDate,"openStatus"=>0, "pagination"=>"no");

        $data2 = $this->reminder_model->getExpiredLicensesEstablishmentsListing($parameters2);


        if(isset($data2) && is_array($data2) && count($data2) > 0)
        {
            foreach ($data2 as $establishment2)
            {
                $establishmentId = $establishment2["id"];

                $this->_data["establishment"] = $establishment2;

                $emailAlertData =  $this->sql_model->get_table_colums("expiry_email_log", "id", " WHERE receivedId =".$establishmentId." AND type='alert' AND convert(datetime, convert(varchar(10), sending_datetime, 102)) <= convert(datetime, convert(varchar(10), '".$today."', 102))", true  );

                if(!isset($emailAlertData["id"]))
                {
                    $message =$this->load->view("admin/email/license_expiry_template",$this->_data,TRUE);
                    /* if(isset($company_data["extra_email"]) && $company_data["extra_email"]!=""){
                         $email.= ",".$company_data["extra_email"];
                     }*/

                    $email =  "";
                    if(isset($establishment2["email_address"]) && $establishment2["email_address"]!="")
                    {
                        $email = $establishment2["email_address"];
                    }

                    if(isset($establishment2["pro_email"]) && $establishment2["pro_email"]!="")
                    {
                        $email =($email!="")?", ".$establishment2["pro_email"]:$establishment2["pro_email"];
                    }
                    $fileName = $establishment2["license_info"]."_".date("Y-m-d", time()).".html";

                    file_put_contents(FILE_SERVER_PATH.$fileName, $message);

                    $subject = "License Expiry Reminder  تذكير بإنتهاء صلاحية الرخصة";

                    //expiry alert email
                    //no-reply@dubaitourism.ae
                    $result = $this->email
                        ->from(FROM_EMAIL)
                        ->to($email)
                        ->subject($subject)
                        ->message($message)
                        ->send();


                    $expiryAlertFieldData = array("receivedId"=>$establishmentId, "email"=>$email, "type"=>"alert");

                    $this->sql_model->insertRecord("expiry_email_log", $expiryAlertFieldData);

                }
            }
        }

    }

    function sendUpdateToBusiness()
    {

        error_reporting(E_ALL);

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