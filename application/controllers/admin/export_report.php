<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');
if (defined('DOMAIN_BASE_URL'))
{
    if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST" && isset($_SERVER["HTTP_ORIGIN"]) && $_SERVER["HTTP_ORIGIN"]!="" && $_SERVER["HTTP_ORIGIN"]!="")
    {
        $url = parse_url($_SERVER["HTTP_ORIGIN"]);

        if(isset($url["host"])  && $url["host"]!=DOMAIN_BASE_URL)
        {
            exit('Access denied');
        }
    }
}

class Export_report extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public  function __construct()
    {
        parent::__construct();
		
		error_reporting(E_ALL);
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/vms_model');
        $this->load->model('admin/report_model');
        $this->load->model('admin/incident_model');
        $this->load->model('admin/freezone_model');
        $this->load->library("pagination");
        $this->load->library("functions");
        $this->load->helper("url");
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');

        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_group_id =  $this->_admin_profile["group_id"];

        if($this->_admin_profile['admin_profile']["role"]=="itadmin" || (($this->_admin_profile['admin_profile']["role"]=="bsadmin" || $this->_admin_profile['admin_profile']["role"]=="hos" ) && $this->_group_id==0))die("You are not allowed, Please contact with IT department for Group");

    }


    function index()
    {

        echo "access denied";
    }

    public function exportEstablishmentsReport(){


        if(is_granted())
        {
            $this->lang->load('company', 'language');

            header('Content-Type: text/html; charset=utf-8');

            require_once(APPPATH . 'libraries/PHPExcel.php');

            $heading=array(lang("label_com_name"), lang("label_com_name_arabic"), lang("label_com_license"),  lang("label_com_lid"), lang("label_com_led"), lang("label_com_activity_code"));
            //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');

            //Create a new Object
            $objPHPExcel = new PHPExcel();


            $objPHPExcel->getActiveSheet()->setTitle("Establishment Listing");
            //Loop Heading
            $rowNumberH = 1;

            $colH = 'A';

            foreach($heading as $h){
                $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
                $colH++;
            }


            //Loop Result

            $license_no = (isset($_POST["license_no"]))?customSanitize($this->input->post("license_no", true)):"";
            $title = (isset($_POST["name"]))?customSanitize($this->input->post("name", true)):"";
            $address = (isset($_POST["address"]))?customSanitize($this->input->post("address", true)):"";
            $activity_code = (isset($_POST["activity_code"]))?customSanitize($this->input->post("activity_code", true)):"";

            $parameters = array("license_no"=>$license_no, "name"=>$title, "address"=>$address, "activity_code"=>$activity_code, "pagination"=>"no", "includeAC"=>"yes");


            $data = $this->admin_model->getCompanies($parameters);


            $maxrow= (count($data)+1);

            $row = 2;
            $no = 1;
            foreach($data as $value){
                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["company_name"]);
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['company_name_arabic']!="")?$value['company_name_arabic']:"");
                $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,($value['license_info']!="") ?$value["license_info"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,($value['license_issue_date']!="") ?$value["license_issue_date"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,($value['license_expire_date']!="") ?$value["license_expire_date"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,($value['activity_codes']!="") ?htmlspecialchars_decode($value["activity_codes"]):"");
                // $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$row,$n["id"],PHPExcel_Cell_DataType::TYPE_NUMERIC);
                //$objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$row,$n->salah,PHPExcel_Cell_DataType::TYPE_NUMERIC);
                //$objPHPExcel->getActiveSheet()->getStyle('F'.$row)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                //$objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$row,$n->nilai,PHPExcel_Cell_DataType::TYPE_NUMERIC);
                $row++;
                $no++;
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


            //Save as an Excel BIFF (xls) file
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="IMS-Establishments-Report-'.date("Y-m-d", time()).'.xls"');
            header('Cache-Control: max-age=0');

            $objWriter->save('php://output');
            exit();

        }
        else{
            $this->load->view("admin/404");
        }
    }


    public function exportAcEstablishmentsReport(){


        if(is_granted())
        {

            $this->lang->load('company', 'language');

            header('Content-Type: text/html; charset=utf-8');

            require_once(APPPATH . 'libraries/PHPExcel.php');

            $heading=array(lang("label_com_activity_code"), lang("label_com_ac_name"), lang("label_com_ac_name_arabic"),  lang("label_com_ac_total"));
            //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');

            //Create a new Object
            $objPHPExcel = new PHPExcel();


            $objPHPExcel->getActiveSheet()->setTitle(lang("label_com_ac_heading"));
            //Loop Heading
            $rowNumberH = 1;

            $colH = 'A';

            foreach($heading as $h){
                $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
                $colH++;
            }


            //Loop Result


            $activity_code = $this->input->post("activity_code", true);

            $parameters = array( "activity_id"=>$activity_code, "pagination"=>"no");

            $data = $this->admin_model->getACListingByEstCount($parameters);
            //$data = $this->admin_model->getCompanies($parameters);


            $maxrow= (count($data)+1);

            $row = 2;
            $no = 1;
            foreach($data as $value){
                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["activity_code"]);
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['activity_name']!="")?$value['activity_name']:"");
                $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,($value['activity_name_arabic']!="") ?$value["activity_name_arabic"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,($value['total_companies']!="") ?$value["total_companies"]:"");
                $row++;
                $no++;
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


            $objPHPExcel->getActiveSheet()->getStyle('A1:D'.$maxrow)->applyFromArray($styleArray);

            $objPHPExcel->getActiveSheet()->getStyle('A1:D1')->getFont()->setBold(true);
            //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);


            //Save as an Excel BIFF (xls) file
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="IMS-Establishments-Category-Report-'.date("Y-m-d", time()).'.xls"');
            header('Cache-Control: max-age=0');

            $objWriter->save('php://output');
            exit();

        }
        else{
            $this->load->view("admin/404");
        }
    }

    public function exportInspectorsReport(){

        $parameters = array();


        $parameters["role"] = $this->_admin_profile["role"];
        $parameters["admin_id"] = $this->_admin_profile["admin_id"];
        $parameters["admin_group_id"] = $this->_group_id;

        $parameters["isn_name"]= (isset($_POST["isn_name"]) && $_POST["isn_name"]!="")?customSanitize($_POST["isn_name"]):"";
        $parameters["hos_id"]= (isset($_POST["hos_id"]) && $_POST["hos_id"]!="" && is_numeric($_POST["hos_id"]))?customSanitize($_POST["hos_id"]):"";
        $parameters["job_id"]= (isset($_POST["job_id"]) && $_POST["job_id"]!="" && is_numeric($_POST["job_id"]))?customSanitize($_POST["job_id"]):"";
        $parameters["ins_status"]= (isset($_POST["ins_status"]) && $_POST["ins_status"]!="")?customSanitize($_POST["ins_status"]):"";
        $parameters["inactive_from"]= (isset($_POST["inactive_from"]) && $_POST["inactive_from"]!="")?customSanitize($_POST["inactive_from"]):"";
        $parameters["inactive_to"]= (isset($_POST["inactive_to"]) && $_POST["inactive_to"]!="")?customSanitize($_POST["inactive_to"]):"";
        $parameters["shift_id"]= (isset($_POST["shift_id"]) && is_array($_POST["shift_id"]))?customSanitize($_POST["shift_id"]):"";



        /*$parameters["isn_name"] = (isset($_POST["isn_name"]) )?customSanitize($this->input->post("isn_name")):"";
        $parameters["hos_id"]= (isset($parameters["hos_id"]) && $parameters["hos_id"]!="" && is_numeric($parameters["hos_id"]))?customSanitize($parameters["hos_id"]):"";
        $parameters["job_id"]= (isset($parameters["job_id"]) && $parameters["job_id"]!="" && is_numeric($parameters["job_id"]))?customSanitize($parameters["job_id"]):"";

        //$parameters["job_id"] = (isset($_POST["job_id"]) && is_numeric($_POST["job_id"]))?customSanitize($this->input->post("job_id")):"";
        $parameters["shift_id"] = (isset($_POST["shift_id"]))?customSanitize($this->input->post("shift_id")):"";
        $parameters["ins_status"] = (isset($_POST["ins_status"]))?customSanitize($this->input->post("ins_status")):"";
        $parameters["inactive_from"] = (isset($_POST["inactive_from"]) && validateDate($_POST["inactive_from"]))?customSanitize($this->input->post("inactive_from")):"";
        $parameters["inactive_to"] = (isset($_POST["inactive_to"]) && validateDate($_POST["inactive_to"]))?customSanitize($this->input->post("inactive_to")):"";
        $parameters["admin_group_id"] = $this->_group_id;

        if(isset($_POST["hos_id"]) && is_numeric($_POST["hos_id"]) && $this->_group_id!="")
        {
            $parameters["hos_id"] =  $this->input->get("hos_id");

        }

        if($this->_admin_profile["role"] =="hos") {
            $parameters["hos_id"] = $this->_admin_profile["admin_id"];
        }*/



        $this->lang->load('inspector');

        header('Content-Type: text/html; charset=utf-8');

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $heading=array(lang("label_ins_name"), lang("label_ins_job"),lang("label_ins_hos"), lang("label_ins_status") );
        //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');

        //Create a new Object
        $objPHPExcel = new PHPExcel();


        $objPHPExcel->getActiveSheet()->setTitle("Inspectors Report");
        //Loop Heading
        $rowNumberH = 1;

        $colH = 'A';

        foreach($heading as $h){
            $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
            $colH++;
        }



        //Loop Result


       // $activity_code = $this->input->get("activity_code", true);


        $data = $this->admin_model->getInspector($parameters);




        $maxrow= (count($data)+1);

        $row = 2;
        $no = 1;
        foreach($data as $value){
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["name"]);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['job']!="")?$value['job']:"");
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,($value['hos_name']!="") ?$value["hos_name"]:"");
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,ucfirst(str_replace("_", " ",$value['status'])));
            $row++;
            $no++;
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


        $objPHPExcel->getActiveSheet()->getStyle('A1:D'.$maxrow)->applyFromArray($styleArray);

        $objPHPExcel->getActiveSheet()->getStyle('A1:D1')->getFont()->setBold(true);
        //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);


        //Save as an Excel BIFF (xls) file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="IMS-Inspectors-Report-'.date("Y-m-d", time()).'.xls"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');
        exit();
    }

    public function exportInspectorOffSummary(){

        $parameters = array();
        if($this->_admin_profile["role"] =="hos")
        {
            $parameters["hos_id"] = $this->_admin_profile["admin_id"];
        }

        $parameters["inspectorID"] = (isset($_GET["inspectorID"]))?customSanitize($this->input->get("inspectorID", true)):"";
        $parameters["inactive_from"] = (isset($_GET["inactive_from"]) && $_GET["inactive_from"]!="")?customSanitize($this->input->get("inactive_from", true)):"";
        $parameters["inactive_to"] = (isset($_GET["inactive_to"]) && $_GET["inactive_to"]!="")?customSanitize($this->input->get("inactive_to", true)):"";
        $parameters["nopagination"] = "yes";
        $parameters["group_id"]= $this->_group_id;

        $this->lang->load('reports');

        header('Content-Type: text/html; charset=utf-8');

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $heading=array(lang("label_ins_name"), lang("label_ins_inactive_from"),lang("label_ins_inactive_to"), lang("label_ins_inactive_notes") );

        //Create a new Object
        $objPHPExcel = new PHPExcel();


        $objPHPExcel->getActiveSheet()->setTitle(lang("ins_time_off_heading"));
        //Loop Heading
        $rowNumberH = 1;

        $colH = 'A';

        foreach($heading as $h){
            $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
            $colH++;
        }



        $data = $this->report_model->getInspectorOffSummary($parameters);

        $maxrow= (count($data)+1);

        $row = 2;
        $no = 1;
        foreach($data as $value){
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["first_name"]);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['inactive_sdate']!="")?$value['inactive_sdate']:"");
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,($value['inactive_edate']!="") ?$value["inactive_edate"]:"");
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,($value['inactive_note']!="") ?$value["inactive_note"]:"");
            $row++;
            $no++;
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


        $objPHPExcel->getActiveSheet()->getStyle('A1:D'.$maxrow)->applyFromArray($styleArray);

        $objPHPExcel->getActiveSheet()->getStyle('A1:D1')->getFont()->setBold(true);
        //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);


        //Save as an Excel BIFF (xls) file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="IMS-Inspectors-Off-Summary-Report-'.date("Y-m-d", time()).'.xls"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');
        exit();
    }

    public function exportTaskResultSummary(){

        $parameters = array();
        $this->lang->load('task');


        $current_user= (isset($_POST["current_user"]) && $_POST["current_user"]!="")?customSanitize($this->input->post("current_user", true)):"";
        $parameters["inspector"] = (isset($_POST["inspector"]))?customSanitize($this->input->post("inspector", true)):"";

        $parameters["company"] = (isset($_POST["company"]) && is_numeric($_POST["company"]))?$this->input->post("company", true):"";
        $parameters["category"] = (isset($_POST["category"]) && is_numeric($_POST["category"]))?$this->input->post("category", true):"";
        $parameters["complete_result"] = (isset($_POST["complete_result"]))?customSanitize($this->input->post("complete_result", true)):"";

        $parameters["task_assignment"] = (isset($_POST["task_assignment"]))?customSanitize($this->input->post("task_assignment", true)):"";

        $parameters["license_no"] = (isset($_POST["license_no"]))?customSanitize($this->input->post("license_no", true)):"";

        $parameters["start_date"] = (isset($_POST["start_date"]))?customSanitize($this->input->post("start_date", true)):"";
        $parameters["end_date"] = (isset($_POST["end_date"]))?customSanitize($this->input->post("end_date", true)):"";
        $parameters["reference_no"] = (isset($_POST["reference_no"]) && is_numeric($_POST["reference_no"]))?$this->input->post("reference_no", true):"";
        $parameters["task_status"] = (isset($_POST["task_status"]))?customSanitize($this->input->post("task_status", true)):"";
        $parameters["task_type"] = (isset($_POST["task_type"]))?customSanitize($this->input->post("task_type", true)):"";
        $parameters["classification"] = (isset($_POST["classification"]))?customSanitize($this->input->post("classification", true)):"";
        $parameters["classificationCategoryID"] = (isset($_POST["classificationCategoryID"]))?customSanitize($this->input->post("classificationCategoryID", true)):"";
        $parameters["activityCodeID"] = (isset($_POST["activityCodeID"]))?customSanitize($this->input->post("activityCodeID", true)):"";
        $parameters["is_actioned"] = (isset($_POST["is_actioned"]))?customSanitize($this->input->post("is_actioned", true)):"";
        $parameters["driver_plate_number"] = (isset($_POST["driver_plate_number"]))?customSanitize($this->input->post("driver_plate_number", true)):"";
        $parameters["driver_license_number"] = (isset($_POST["driver_license_number"]))?customSanitize($this->input->post("driver_license_number", true)):"";
        $parameters["inspection_type_id"]= (isset( $_POST["inspection_type_id"]) &&  $_POST["inspection_type_id"]!="" )? customSanitize($_POST["inspection_type_id"]):"";


        //$parameters["zoneAssignmentID"] = (isset($_GET["zoneAssignmentID"]) && $_GET["zoneAssignmentID"]!="")?$this->input->get("zoneAssignmentID", true):"";


        if(isset($this->_admin_profile["CategoryID"]) && $this->_admin_profile["CategoryID"]!="" && is_numeric($this->_admin_profile["CategoryID"]))
        {
            $parameters["category"] = $this->_admin_profile["CategoryID"];
        }
        /* if(isset($current_user) && $current_user=="dst")
         {
             if(isset($parameters["complete_result"]) && $parameters["complete_result"]=="successfull")
             {
                 $parameters["complete_result"]= "met";
             }
             else if(isset($parameters["complete_result"]) && $parameters["complete_result"]=="violation")
             {
                 $parameters["complete_result"]= "unmet";
             }
         }*/

        $parameters["group_id"] = $this->_group_id;

        $parameters["zoneAssignmentID"] = (isset($_POST["zoneAssignmentID"]) && $_POST["zoneAssignmentID"]!="")?$this->input->post("zoneAssignmentID", true):"";
        $parameters["zone_id"] = (isset($_POST["zone_id"]) && $_POST["zone_id"]!="")?$this->input->post("zone_id", true):"";
        $parameters["area_id"] = (isset($_POST["area_id"]) && $_POST["area_id"]!="")?$this->input->post("area_id", true):"";

        if(isset( $parameters["inspector"]) && is_array( $parameters["inspector"]) && count( $parameters["inspector"])>0){
            $parameters["inspector"] = implode(",",  $parameters["inspector"]);
        }

        if(isset($parameters["task_type"]) && $parameters["task_type"] == "permit"){
            $parameters["include_epermit"] = 1;
        }

        if(isset($parameters["task_type"]) && $parameters["task_type"] == "subvenue"){
            $parameters["is_subvenue_task"] = 1;
        }

        if(isset($parameters["task_type"]) && $parameters["task_type"] == "license"){
            $parameters["only_license_tasks"] = 1;
        }

        if(isset($parameters["task_type"]) && $parameters["task_type"] == "individual_driver"){
            $parameters["freelance_driver_chk"] = 1;
        }


        /*  if(isset($_GET["freelance_driver_chk"]) && $_GET["freelance_driver_chk"]!="")
          {
              $parameters["freelance_driver_chk"] = 1;
              $parameters["driverID"] = $this->input->get("driverID", true);
          }*/

        if(isset($_POST["include_epermit"])){
            $parameters["include_epermit"] = $this->input->post("include_epermit", true);
        }

        $type = $this->input->post("type", true);
        $syn_with_vms = $this->input->post("syn_with_vms", true);

        $parameters["date"]  = "";
        if($parameters["start_date"]!="" && $parameters["end_date"]!="")
        {
            $parameters["date"] = $parameters["start_date"].",".$parameters["end_date"];
        }
        unset($parameters["start_date"]);
        unset($parameters["end_date"]);

        if ($type == "completed") {
            $parameters["task_status"] = "completed";
        }

        $parameters["sync_with_vms"] =  $syn_with_vms;
        $parameters["role"] =  $this->_admin_profile["role"];
        $parameters["admin_id"] =  $this->_admin_profile["admin_id"];
        $parameters["nopagination"] =  "yes";


        if(isset($parameters["task_type"]) && $parameters["task_type"]=="zone_task"  && $parameters["zoneAssignmentID"]==""){

            $zoneFields = array("type"=>$type, "zone_id"=>$parameters["zone_id"]);

            if(isset($parameters["inspector"]) )
            {
                // $zoneFields["inspectorID"] = implode(",", $parameters["inspector"]);
                $zoneFields["inspectorID"] = $parameters["inspector"];
            }
            $this->exportZoneTasks($zoneFields);
        }else{


            header('Content-Type: text/html; charset=utf-8');
            require_once(APPPATH . 'libraries/PHPExcel.php');
            $companyDriver = (isset($parameters["freelance_driver_chk"]))?lang("label_freelance_driver_name"):lang("label_t_company");
            $heading =array(lang("label_vms_reference_no"), lang("label_t_cat"), lang("label_t_ins_name"), $companyDriver,  lang("label_t_license_no"), lang("label_t_priority"));
            $sheetTitle = lang("label_t_heading");
            if($type == "completed")
            {
                $heading[]  =    lang("label_t_result"); ;
                if($parameters["complete_result"] =="unfinished")
                {
                    $heading[]  =    lang("completed_date");
                    $heading[]  =    lang("completed_time");

                }else{
                    $heading[]  =    lang("label_t_completed_date");
                    $heading[]  =    (isset($current_user) && $current_user=="dst")?lang("label_unmet"):lang("label_t_violation");
                    $heading[]= lang("label_t_warning");
                    $sheetTitle = lang("label_t_heading2");
                    $heading[] =  lang("driver_license_number");
                    $heading[] =  lang("plate_number");
                }


            }
            else{

                $heading[] = lang("label_t_status");
                $heading[] = lang("label_t_due_date");
            }



            //Create a new Object
            $objPHPExcel = new PHPExcel();


            $objPHPExcel->getActiveSheet()->setTitle($sheetTitle);
            //Loop Heading
            $rowNumberH = 1;

            $colH = 'A';

            foreach($heading as $h){
                $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
                $colH++;
            }

            if(isset( $parameters["freelance_driver_chk"]) &&  $parameters["freelance_driver_chk"]==1)
            {
                $data =  $this->admin_model->filterTasksFreelanceDriver($type, $parameters);

            }else{
                if(isset($current_user) && $current_user=="dst")
                {
                    $this->load->model('admin/dst_model');
                    $data = $this->dst_model->filterTasksForDST($type, $parameters);

                }else
                {

                    $data =  $this->admin_model->filterTasks($type, $parameters);
                }

            }





            $maxrow= (count($data)+1);
            $row = 2;
            $no = 1;



            foreach($data as $value){

                $task_status = $value['task_status'];
                $color_class = "";
                if ($value['task_status'] == 'completed') {
                    if (is_array($value['violations']) && count($value['violations']) > 0) {
                        $color_class = "violation_class";
                        if(isset($value["is_dst_category"]) && $value["is_dst_category"]==1)
                        {
                            $task_status = lang('label_unmet');
                        }else
                        {
                            $task_status = lang('label_t_violation');
                        }

                    }else if (isset($value["warnings"]) && is_array($value["warnings"]) && count($value["warnings"]) > 0 ){
                        $task_status = lang('label_t_warning');
                    }else {

                        if(isset($value["is_dst_category"]) && $value["is_dst_category"]==1)
                        {
                            $task_status = lang('label_met');
                        }else
                        {
                            $task_status = lang('label_t_pass');
                        }


                    }
                } else if ($value["waiting_for_audit"]==1) {
                    $task_status = lang('label_t_w_audit');
                } else if ($value['task_status'] == "on_way") {
                    $task_status = lang('label_t_on_way');
                } else if ($value['task_status'] == "notstarted") {
                    $task_status = lang('label_t_not_started');
                }else if ($value['task_status'] == "unfinished") {
                    $task_status = lang('label_t_incomplete');
                }
                $prinority = "";
                if($value['priority']==1)
                { $prinority =  lang('label_t_low');

                }else if($value['priority']==2){
                    $prinority =  lang('label_t_medium');

                }else{
                    $prinority =  lang('label_t_high');

                }

                $violations = "";
                $warnings = "";

                if(isset($value["violations"]) && is_array($value["violations"]) && count($value["violations"]) > 0)
                {
                    $totalViolations =  count($value["violations"]);
                    foreach ($value["violations"] as $key=>$vio)
                    {
                        if(isset($current_user) && $current_user=="dst")
                        {
                            $violations.= $vio["name"]." - ".$vio["question_desc_en"]."\r\n";
                        }else
                        {
                            $violations.= $vio["violation_name"]."(".$vio["violation_code"].")";
                        }


                        if($totalViolations >  ($key+1))
                        {
                            $violations.=",";
                        }

                    }
                }

                if(isset($value["warnings"]) && is_array($value["warnings"]) && count($value["warnings"]) > 0)
                {

                    foreach ($value["warnings"] as $key=>$warning)
                    {
                        $warnings .= ($warnings!= "")? ", ".$warning["question_desc"]:$warning["question_desc"];

                    }
                }

                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["id"]);
                
                if($value["type_name"]!= "")
                {
                    $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$value["type_name"]);
                }
                else if($value['subvenu_verification_id'] > 0)
                {
                   
                    $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,lang("subvenue_verification"));
                }
                else if($value["record_type"] == "operator_registration")
                {
                    
                    $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,lang("hh_operator_task"));
                }
                else if($value["record_type"] == "classification_unit")
                {
                    
                    $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,lang("hh_classification_task"));
                }
                else{
                    $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$value["type_name"]);
                    
                }
                
               
                $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$value['inspectorsList']);

                if(isset($parameters["freelance_driver_chk"]) && isset($value["driverName"]) && $value["driverName"]!="")
                {
                    $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$value["driverName"]);
                }else{
                    $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$value["company_name"]);
                }

                if(!isset($parameters["freelance_driver_chk"]))
                {
                    $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$value["license_info"]);
                }

                $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$prinority);
                
                if(isset($value["subvenueVerificationStatus"]) && $value["subvenueVerificationStatus"]!= "" && isset($value["subvenu_verification_id"]) && $value["subvenu_verification_id"] > 0)
                {
                    $objPHPExcel->getActiveSheet()->setCellValue('G'.$row, $value["subvenueVerificationStatus"]);
                    
                    
                }else{
                    $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$task_status);
                }
                
               

                if($parameters["complete_result"] == "unfinished")
                {
                    $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,date("M d,Y", strtotime($value['started_time'])) );
                    $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,date("h:i A", strtotime($value['started_time'])) );

                }else if($type=="completed"){


                    $safari_driver_license_number = "";
                    $safari_driver_plate_number = "";

                    if(isset($value["safari_driver_license_number"]) && $value["safari_driver_license_number"]!="")
                    {
                        $safari_driver_license_number =  $value["safari_driver_license_number"];
                    }

                    if(isset($value["safari_driver_plate_number"]) && $value["safari_driver_plate_number"]!="")
                    {
                        $safari_driver_plate_number =  $value["safari_driver_plate_number"];
                    }

                    $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,date("M d,Y h:i A", strtotime($value['completed_date'])));
                    $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,$violations);
                    $objPHPExcel->getActiveSheet()->setCellValue('J'.$row,$warnings);
                    $objPHPExcel->getActiveSheet()->setCellValue('K'.$row,$safari_driver_license_number);
                    $objPHPExcel->getActiveSheet()->setCellValue('L'.$row,$safari_driver_plate_number);

                }else{
                    $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,date("M d,Y h:i A", strtotime($value['due_date'])) );

                }



                $row++;
                $no++;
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


            if($type=="completed")
            {
                $objPHPExcel->getActiveSheet()->getStyle('A1:L'.$maxrow)->applyFromArray($styleArray);
                $objPHPExcel->getActiveSheet()->getStyle('A1:L1')->getFont()->setBold(true);

            }else{
                $objPHPExcel->getActiveSheet()->getStyle('A1:H'.$maxrow)->applyFromArray($styleArray);
                $objPHPExcel->getActiveSheet()->getStyle('A1:H1')->getFont()->setBold(true);
            }

            //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);


            //Save as an Excel BIFF (xls) file
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="IMS-Task-Report-'.date("Y-m-d", time()).'.xls"');
            header('Cache-Control: max-age=0');

            $objWriter->save('php://output');
            exit();

        }
    }

    public function exportZoneTasks($parameters){


        $this->load->model('admin/zone_model');

        $this->lang->load('task');

        $data =  $this->zone_model->getAssignedZoneListing($parameters);

        header('Content-Type: text/html; charset=utf-8');
        require_once(APPPATH . 'libraries/PHPExcel.php');

        $heading =array(lang("zone_name"), lang("zone_name_arabic"),  lang("label_t_ins_name"), lang("label_t_start_date"), lang("label_t_due_date"), lang("label_t_status"));

        //Create a new Object
        $objPHPExcel = new PHPExcel();


        $objPHPExcel->getActiveSheet()->setTitle("ZoneListing");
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

        foreach($data as $value){

            $zoneStatus = "";

            if($value["zone_status"]=="notstarted"){
                $zoneStatus=  "Not Started";
            }else if($value["zone_status"]=="on_way"){
                $zoneStatus=  "On Way";
            }else if($value["zone_status"]=="started"){
                $zoneStatus=  "Started";
            }else if($value["zone_status"]=="completed"){
                $zoneStatus =  "Completed";
            }

            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["zone_name"]);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$value['zone_name_arabic']);
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$value['first_name']);
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row, date("M d,Y h:i A", strtotime($value['start_date'])));
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row, date("M d,Y h:i A", strtotime($value['due_date'])));
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$zoneStatus);

            $row++;
            $no++;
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


        //Save as an Excel BIFF (xls) file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="IMS-Zone-Report-'.date("Y-m-d", time()).'.xls"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');
        exit();


    }

    public function exportUnvisitedEstablishments(){

        $parameters = array();

        $parameters["activity_code"] = (isset($_GET["activity_code"]) && is_numeric($_GET["activity_code"]))?$this->input->get("activity_code", true):"";
        $parameters["from_date"] = (isset($_GET["from_date"]) && $_GET["from_date"]!="")?customSanitize($this->input->get("from_date", true)):"";
        $parameters["to_date"] = (isset($_GET["to_date"]) && $_GET["to_date"]!="")?customSanitize($this->input->get("to_date", true)):"";

        $parameters["nopagination"] = "yes";

        $this->lang->load('reports');

        header('Content-Type: text/html; charset=utf-8');

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $heading=array(lang("label_com_name_eng"), lang("label_com_name_arabic"),lang("label_com_license"), lang('label_com_lid'), lang('label_com_led') , lang('label_ins_role'), lang('label_ins_contact'), lang('label_com_address'), lang("label_com_activity_code"));
        //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');

        //Create a new Object
        $objPHPExcel = new PHPExcel();


        $objPHPExcel->getActiveSheet()->setTitle(lang("unvisited_est_heading"));
        //Loop Heading
        $rowNumberH = 1;

        $colH = 'A';

        foreach($heading as $h){
            $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
            $colH++;
        }



        $data = $this->report_model->getUnVisitedEstRecord($parameters);

        $maxrow= (count($data)+1);

        $row = 2;
        $no = 1;

        $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");


        foreach($data as $value){

            $contactNumber = ($value['pro_contact_no']!="") ?$value["pro_contact_no"]:$value["landline"];

            if($value['pro_contact_no']!="" && $value['contact_designation']!=""){
                $role = $designationArb[$value['contact_designation']];
            }else{
                $role = "DED";
            }

            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["company_name"]);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['company_name_arabic']!="")?$value['company_name_arabic']:"");
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,($value['license_info']!="") ?$value["license_info"]:"");
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,($value['license_issue_date']!="") ?$value["license_issue_date"]:"");
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,($value['license_expire_date']!="") ?$value["license_expire_date"]:"");
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$role);
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$contactNumber);
            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,($value['address']!="") ?$value["address"]:"");
            $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,($value['activity_code']!="") ?$value["activity_code"]:"");
            $row++;
            $no++;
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


        $objPHPExcel->getActiveSheet()->getStyle('A1:I'.$maxrow)->applyFromArray($styleArray);

        $objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setBold(true);
        //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);


        //Save as an Excel BIFF (xls) file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="IMS-UnVisited-Est-Report-'.date("Y-m-d", time()).'.xls"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');
        exit();
    }

    public function exportRequestToAttendRecords(){

        $this->load->model('admin/request_to_atten_model');

        $parameters = array();

        $site_lang = "english";

        if(isset($_POST["site_lang"])){
            $site_lang= $this->input->post("site_lang", true);
        }

        if(isset($_POST["company"]) && is_numeric($_POST["company"])){
            $parameters["company_id"]= customSanitize($this->input->post("company", true));
        }
        if(isset($_POST["dept_id"]) && is_numeric($_POST["dept_id"])){
            $parameters["dept_id"]= customSanitize($this->input->post("dept_id", true));
        }
        if(isset($_POST["created_by"])){
            $parameters["created_by"]= customSanitize($this->input->post("created_by", true));
        }
        if(isset($_POST["created_date"])){
            $parameters["created_date"]= customSanitize($this->input->post("created_date", true));
        }
        if(isset($_POST["date_to_attend"])){
            $parameters["date_to_attend"]= customSanitize($this->input->post("date_to_attend", true));
        }

       // $parameters["nopagination"] = "yes";

        $this->lang->load('request_to_attend');

        header('Content-Type: text/html; charset=utf-8');

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $heading=array(lang("label_rep_com_name"), lang("label_com_license"), lang("created_by"),lang("created_date"), lang('date_to_attend'), lang('department') , lang('label_rep_status'), lang('notes'));
        //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');

        //Create a new Object
        $objPHPExcel = new PHPExcel();


        $objPHPExcel->getActiveSheet()->setTitle(lang("label_rep_heading"));
        //Loop Heading
        $rowNumberH = 1;

        $colH = 'A';

        foreach($heading as $h){
            $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
            $colH++;
        }



        $data = $this->request_to_atten_model->getRequestToAttendRecords($parameters);

        $maxrow= (count($data)+1);

        $row = 2;
        $no = 1;


        foreach($data as $value){

            $status = "";
            if($value["escalated"]==0 && $value["actioned"]==0)
            {
                $status= lang("pending");
            }else   if($value["escalated"]==0 && $value["actioned"]==1)
            {
                $status=lang("actioned");
            }
            else if($value["escalated"]==1 && $value["actioned"]==0)
            {
                $status=lang("escalated");
            }
            else if($value["escalated"]==1 && $value["actioned"]==1)
            {
                $status=lang("actioned");
            }
            $companyName="";
            if(isset($value['company_name_arabic']) && isset($value['company_name']))
            {
                $companyName = ($site_lang=="english")?$value['company_name']:$value['company_name_arabic'];
            }

            $deptName="";
            if(isset($value['department_name']) && isset($value['department_name_arabic']))
            {
                $deptName = ($site_lang=="english")?$value['department_name']:$value['department_name_arabic'];
            }


            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$companyName );
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,(isset($value['license_info']) && $value['license_info']!="")?$value['license_info']:"" );
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,(isset($value["created_by"]) && $value["created_by"]!="")?$value["created_by"]."-".$value["creater"]:"");
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,(isset($value['entry_datetime']) && $value['entry_datetime']!="") ?date("Y-m-d h:i A", strtotime($value['entry_datetime'])):"");
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,(isset($value['date_to_attend']) && $value['date_to_attend']!="") ?date("Y-m-d h:i A", strtotime($value["date_to_attend"])):"");
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$deptName);
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$status);
            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,(isset($value['notes']) && $value['notes']!="") ?$value["notes"]:"");
            $row++;
            $no++;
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

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="IMS-Request-to-attend-'.date("Y-m-d", time()).'.xls"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');
        exit();
    }

    public function exportViolationHistory(){


        $company_id  = (isset($_POST["company_id"]) && is_numeric($_POST["company_id"]))?$this->input->post("company_id", true):"";
        $violationID = (isset($_POST["violationID"]) && is_numeric($_POST["violationID"]))?$this->input->post("violationID", true):"";
        $inspectorID = (isset($_POST["inspectorID"]) && is_numeric($_POST["inspectorID"]))?customSanitize($this->input->post("inspectorID", true)):"";
        $categoryID  = (isset($_POST["categoryID"]) && is_numeric($_POST["categoryID"]))?$this->input->post("categoryID", true):"";
        $start_date  = (isset($_POST["start_date"]))?customSanitize($this->input->post("start_date", true)):"";
        $end_date    = (isset($_POST["end_date"]))?customSanitize($this->input->post("end_date", true)):"";

        $companyName = lang("label_vw_company");
        $parameters  = array("role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "company_id"=>$company_id, "violationID"=>$violationID, "inspector_id"=>$inspectorID, "category_id"=>$categoryID , "start_date"=>$start_date, "end_date"=>$end_date, "nopagination"=>"yes", "group_id"=>$this->_group_id);

        if(isset($_POST["freelance_driver_chk"]))
        {
            $parameters["freelance_driver_chk"] =  1;
            $this->_data["freelance_driver_chk"] = 1;

            if(isset($_POST["driverID"]) && $_POST["driverID"]!="" && is_numeric($_POST["driverID"]))
            {
                $parameters["driverID"] =  $this->input->post("driverID", true);
            }

            $companyName = lang("label_freelance_driver_name");
        }

        $this->lang->load('violation');

        header('Content-Type: text/html; charset=utf-8');

        require_once(APPPATH . 'libraries/PHPExcel.php');


        $heading=array(lang("label_vw_ins_name"), $companyName,lang("label_mv_title"), lang("label_mv_code") , lang("label_vw_date"));
        //Create a new Object
        $objPHPExcel = new PHPExcel();


        $objPHPExcel->getActiveSheet()->setTitle(lang("label_vw_heading"));
        //Loop Heading
        $rowNumberH = 1;

        $colH = 'A';

        foreach($heading as $h){
            $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
            $colH++;
        }



        $data = $this->admin_model->getViolationHistoryListing($parameters);

        $maxrow= (count($data)+1);

        $row = 2;
        $no = 1;
        foreach($data as $value){
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["name"]);

          if(isset($value['driverName']) && $value['driverName']!=""){
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['driverName']!="")?$value['driverName']:"");
          }else{
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['company_name']!="")?$value['company_name']:"");
          }


            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$value["violation_name"]);
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row, $value["violation_code"]);
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row, date('d-m-Y', strtotime($value['entry_datetime'])));
            $row++;
            $no++;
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


        $objPHPExcel->getActiveSheet()->getStyle('A1:E'.$maxrow)->applyFromArray($styleArray);

        $objPHPExcel->getActiveSheet()->getStyle('A1:E1')->getFont()->setBold(true);
        //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);


        //Save as an Excel BIFF (xls) file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="IMS-Violation-History-Report-'.date("Y-m-d", time()).'.xls"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');
        exit();
    }

    public function exportIncidentReport(){


        if(is_granted())
        {
            $inspector_id  = (isset($_POST["inspector_id"]) && is_numeric($_POST["inspector_id"]))?$this->input->post("inspector_id", true):"";
            $company_id = (isset($_POST["company_id"]) && is_numeric($_POST["company_id"]))?$this->input->post("company_id", true):"";
            $urgency = (isset($_POST["urgency"]))?customSanitize($this->input->post("urgency", true)):"";
            $is_actioned = (isset($_POST["is_actioned"]))?customSanitize($this->input->post("is_actioned", true)):"";
            $category= (isset($_POST["category"]))?$this->input->post("category", true):"";

            $parameters  = array("role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "inspector_id"=>$inspector_id, "company_id"=>$company_id, "urgency"=>$urgency, "is_actioned"=>$is_actioned, "nopagination"=>"yes", "category"=>$category);

            $this->lang->load('incident_report');

            header('Content-Type: text/html; charset=utf-8');

            require_once(APPPATH . 'libraries/PHPExcel.php');

            $heading=array(lang("incident_company"), lang("incident_inspector"),lang("incident_source"),lang("label_urgency"), lang("incident_datetime"));
            //Create a new Object
            $objPHPExcel = new PHPExcel();


            $objPHPExcel->getActiveSheet()->setTitle(lang("incident_heading"));
            //Loop Heading
            $rowNumberH = 1;

            $colH = 'A';

            foreach($heading as $h){
                $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
                $colH++;
            }



            $data =  $this->incident_model->getincidentReport($parameters);

            $maxrow= (count($data)+1);

            $row = 2;
            $no = 1;
            foreach($data as $value){

                $urgency = "Low";
                if($value["urgency"]==2){
                    $urgency = "Medium";
                }else if($value["urgency"]==3){
                    $urgency = "High";
                }

                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["company_name"]);
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['first_name']!="")?$value['first_name']:"");
                $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,($value['source']!="")?$value['source']:"");
                $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$urgency);
                $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,date('Y-m-d h:i a', strtotime($value['entry_datetime'])));
                $row++;
                $no++;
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


            $objPHPExcel->getActiveSheet()->getStyle('A1:E'.$maxrow)->applyFromArray($styleArray);

            $objPHPExcel->getActiveSheet()->getStyle('A1:E1')->getFont()->setBold(true);
            //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);


            //Save as an Excel BIFF (xls) file
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="IMS-Incident-Report-'.date("Y-m-d", time()).'.xls"');
            header('Cache-Control: max-age=0');

            $objWriter->save('php://output');
            exit();
        }else{
            $this->load->view("admin/404");
        }


    }

    function exportDSTSummaryReportForDSTAdmin()
    {

        $this->load->model('admin/dst_model');

        $ListID ="";
        if(isset($this->_admin_profile["ListID"]) && $this->_admin_profile["ListID"]!="")
        {
            $ListID=$this->_admin_profile["ListID"];
        }else
        {
            $categoryData = $this->sql_model->get_table_colums('company_types', "*", " WHERE is_dst_category=1", true);
            $listData = $this->sql_model->get_table_colums('questionnaire_list', "*", " WHERE category_id=".$categoryData["id"]."", true);
            $ListID=$listData["id"];
        }
        $parameters = array("ListID"=>$ListID);

        $parameters["activityCodeID"] =  (isset($_GET["activityCodeID"]) && $_GET["activityCodeID"]!="" && is_numeric($_GET["activityCodeID"]))?$this->input->get("activityCodeID", true):"";
        $parameters["classification"] =  (isset($_GET["classification"]) && $_GET["classification"]!="" )?customSanitize(trim($this->input->get("classification", true))):"";
        $parameters["companyID"] =  (isset($_GET["companyID"]) && $_GET["companyID"]!="" && is_numeric($_GET["companyID"]) )?customSanitize(trim($this->input->get("companyID", true))):"";
        $parameters["complete_result"] =  (isset($_GET["complete_result"]) && $_GET["complete_result"]!="" )?customSanitize(trim($this->input->get("complete_result", true))):"";
        $parameters["classificationCategoryID"] =  (isset($_GET["classificationCategoryID"]) && $_GET["classificationCategoryID"]!="" && is_numeric($_GET["classificationCategoryID"]) )?customSanitize(trim($this->input->get("classificationCategoryID", true))):"";
        $parameters["license_no"] =  (isset($_GET["license_no"]) && $_GET["license_no"]!="" && is_numeric($_GET["license_no"]) )?customSanitize(trim($this->input->get("license_no", true))):"";
        $parameters["start_date"] =  (isset($_GET["start_date"]) && $_GET["start_date"]!=""  )?customSanitize(trim($this->input->get("start_date", true))):"";
        $parameters["end_date"] =  (isset($_GET["end_date"]) && $_GET["end_date"]!=""  )?customSanitize(trim($this->input->get("end_date", true))):"";
        $parameters["reference_no"] =  (isset($_GET["reference_no"]) && $_GET["reference_no"]!=""  )?customSanitize(trim($this->input->get("reference_no", true))):"";
        $parameters["inspector"] =  (isset($_GET["inspector"]) && is_array($_GET["inspector"]) && count($_GET["inspector"]) > 0 )?$this->input->get("inspector", true):"";




            $this->lang->load('task');

            header('Content-Type: text/html; charset=utf-8');

            require_once(APPPATH . 'libraries/PHPExcel.php');

            $heading=array(lang("label_classification"), lang("label_met"),lang("label_unmet"));
             $heading2=array(lang("label_classification"),lang("label_total_tasks_for_dst"));
            //Create a new Object
            $objPHPExcel = new PHPExcel();
             $objPHPExcel->getActiveSheet()->setTitle("Met-Unmet by Classification");



            //Loop Heading
            $rowNumberH = 1;

            $colH = 'A';

            foreach($heading as $h){
                $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
                $colH++;
            }



            $data  = $this->dst_model->getDSTSummaryReport($parameters);

            $maxrow= (count($data)+1);

            $row = 2;
            $no = 1;
            foreach($data as $value){


                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["classification"]);
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['met']!="")?$value['met']:"0");
                $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,($value['unmet']!="")?$value['unmet']:"0");
               $row++;
                $no++;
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


            $objPHPExcel->getActiveSheet()->getStyle('A1:C'.$maxrow)->applyFromArray($styleArray);

            $objPHPExcel->getActiveSheet()->getStyle('A1:C1')->getFont()->setBold(true);
            //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);


            $objPHPExcel->createSheet(1); //Setting index when creating
            $objPHPExcel->setActiveSheetIndex(1);
            $objPHPExcel->getActiveSheet()->setTitle("Total Task By Classification");


            $rowNumberH = 1;

            $colH = 'A';

            foreach($heading2 as $h){
                $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
                $colH++;
            }

         $summaryPie = $this->dst_model->getDSTSummaryReportForPie($parameters);

            $maxrow= (count($summaryPie)+1);

            $row = 2;
            $no = 1;

        foreach ($summaryPie as $key=> $classification_wise)
        {
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$classification_wise["classification"]);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,(isset($classification_wise["TotalTasks"]))?$classification_wise["TotalTasks"]:"0");
            $row++;
            $no++;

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


        $objPHPExcel->getActiveSheet()->getStyle('A1:B'.$maxrow)->applyFromArray($styleArray);

        $objPHPExcel->getActiveSheet()->getStyle('A1:B1')->getFont()->setBold(true);


        //Save as an Excel BIFF (xls) file
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="IMS-DST-Report-'.date("Y-m-d", time()).'.xls"');
            header('Cache-Control: max-age=0');

            $objWriter->save('php://output');
            exit();

    }

    public function exportDSTGeneralReport(){

        $this->load->model('admin/dst_model');

        $parameters = array("ListID"=>$this->_admin_profile["ListID"], "CategoryID"=>$this->_admin_profile["CategoryID"]);

        $parameters["activityCodeID"] =  (isset($_GET["activityCodeID"]) && $_GET["activityCodeID"]!="" && is_numeric($_GET["activityCodeID"]))?$this->input->get("activityCodeID", true):"";
        $parameters["classification"] =  (isset($_GET["classification"]) && $_GET["classification"]!="" )?customSanitize(trim($this->input->get("classification", true))):"";
        $parameters["companyID"] =  (isset($_GET["companyID"]) && $_GET["companyID"]!="" && is_numeric($_GET["companyID"]) )?customSanitize(trim($this->input->get("companyID", true))):"";
        $parameters["license_no"] =  (isset($_GET["license_no"]) && $_GET["license_no"]!="" && is_numeric($_GET["license_no"]) )?customSanitize(trim($this->input->get("license_no", true))):"";
        $parameters["start_date"] =  (isset($_GET["start_date"]) && $_GET["start_date"]!=""  )?customSanitize(trim($this->input->get("start_date", true))):"";
        $parameters["end_date"] =  (isset($_GET["end_date"]) && $_GET["end_date"]!=""  )?customSanitize(trim($this->input->get("end_date", true))):"";
        $parameters["reference_no"] =  (isset($_GET["reference_no"]) && $_GET["reference_no"]!=""  )?customSanitize(trim($this->input->get("reference_no", true))):"";
        $parameters["complete_result"] =  (isset($_GET["complete_result"]) && $_GET["complete_result"]!=""  )?customSanitize(trim($this->input->get("complete_result", true))):"";
        $parameters["inspector"] =  (isset($_GET["inspector"]) && is_array($_GET["inspector"]) && count($_GET["inspector"]) > 0 )?$this->input->get("inspector", true):"";

        $metFlag = true;
        $unmetFlag = true;

        if(isset( $parameters["complete_result"]) &&  $parameters["complete_result"]=="successfull")
        {
            $unmetFlag= false;
        }

        if(isset( $parameters["complete_result"]) &&  $parameters["complete_result"]=="violation")
        {
            $metFlag= false;
        }


        $classification_categories_listing = $this->admin_model->get_table_colums('classification_categories', "*", " where categoryID=".$this->_admin_profile["CategoryID"]." ORDER BY id ASC");
        $dstListing = $classification_categories_listing;
        $dstCategoriesListing = array();


            $this->lang->load('task');

            header('Content-Type: text/html; charset=utf-8');

            require_once(APPPATH . 'libraries/PHPExcel.php');

            $heading=array(lang("label_t_est_name"), lang("label_dst_result"));



            if(isset($classification_categories_listing) && is_array($classification_categories_listing) && count($classification_categories_listing) > 0)
            {
                foreach ($classification_categories_listing as $dst_cat_list)
                {
                    $catName = (isset($dst_cat_list["name"]))?$dst_cat_list["name"]:"";
                    $catNameArabic = (isset($dst_cat_list["name_arabic"]))?$dst_cat_list["name_arabic"]:"";
                    $categoryName=  (isset($this->_data['site_lang'] ) && $this->_data['site_lang'] =="english")?$catName: $catNameArabic;
                    $heading[] = $categoryName;



                    $dstCategoriesListing[$dst_cat_list["id"]]= array("met"=>0, "unmet"=>0);

                }
            }



            //Create a new Object
            $objPHPExcel = new PHPExcel();


            $objPHPExcel->getActiveSheet()->setTitle("DST_General_Report");
            //Loop Heading
            $rowNumberH = 1;

            $colH = 'A';


            foreach($heading as $h){
                $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
                $colH++;
            }

            $rowAlphabate = array("C","D","E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z", "AA", "AB", "AC", "AD", "AE", "AF", "AG", "AH", "AI", "AJ", "AK", "AL", "AM", "AM", "AO", "AP", "AQ");



            $data = $this->dst_model->getDSTEstablishmentLastCompletedTask($parameters);


            $maxrow= (count($data)+1);

            $row = 2;
            $no = 1;
            $LastAlphabate = "";
            $startRow =2;
            $endRow= 5;
           if(isset($data) && is_array($data) && count($data) > 0)
           {
               foreach($data as $value){



                   //for total
                   $companyName = (isset($this->_data['site_lang'] ) && $this->_data['site_lang'] =="english")?$value["company_name"]."(".$value["license_info"].")": "(".$value["license_info"].")".$value["company_name_arabic"];

                   $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$companyName);
                   $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,lang("total_inspection"));


                   for($a = 0; $a< count($dstListing); $a++)
                   {
                       $SelectedValue= "";

                       if(isset($value["selected_options"]) && is_array($value["selected_options"]) && count($value["selected_options"]) >0)
                       {
                           foreach ($value["selected_options"] as $selected_option){
                               if(isset($selected_option["id"]) && $selected_option["id"]==$dstListing[$a]["id"])
                               {
                                   $SelectedValue= (isset($selected_option["met"]) && isset($selected_option["unmet"]))?($selected_option["met"]+$selected_option["unmet"]):"";

                                   $dstCategoriesListing[$selected_option["id"]]["met"]+=$selected_option["met"];
                                   $dstCategoriesListing[$selected_option["id"]]["unmet"]+=$selected_option["unmet"];

                                 /*  if(strtolower($SelectedValue)=="met")
                                   {
                                       $dstCategoriesListing[$selected_option["id"]]["met"]+=$selected_option["met"];
                                   }else
                                   {
                                       $dstCategoriesListing[$selected_option["id"]]["unmet"]+=$selected_option["unmet"];
                                   }*/
                               }

                           }
                       }

                       $objPHPExcel->getActiveSheet()->setCellValue($rowAlphabate[$a].$row,$SelectedValue);
                       $LastAlphabate= $rowAlphabate[$a];
                   }

                   //for met
                   $row++;
                   $no++;

                   $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,"");
                   $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,lang("label_met"));


                   for($a = 0; $a< count($dstListing); $a++)
                   {
                       $SelectedValue= "";

                       if(isset($value["selected_options"]) && is_array($value["selected_options"]) && count($value["selected_options"]) >0)
                       {
                           foreach ($value["selected_options"] as $selected_option){
                               if(isset($selected_option["id"]) && $selected_option["id"]==$dstListing[$a]["id"])
                               {
                                   if($metFlag){
                                       $SelectedValue= (isset($selected_option["met"]))?$selected_option["met"]:"";
                                   }else
                                   {
                                       $SelectedValue= "";
                                   }


                               }

                           }
                       }

                       $objPHPExcel->getActiveSheet()->setCellValue($rowAlphabate[$a].$row,$SelectedValue);
                       $LastAlphabate= $rowAlphabate[$a];
                   }

                   $row++;
                   $no++;
                   //unmet
                   $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,"");
                   $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,lang("label_unmet"));


                   for($a = 0; $a< count($dstListing); $a++)
                   {
                       $SelectedValue= "";

                       if(isset($value["selected_options"]) && is_array($value["selected_options"]) && count($value["selected_options"]) >0)
                       {
                           foreach ($value["selected_options"] as $selected_option){
                               if(isset($selected_option["id"]) && $selected_option["id"]==$dstListing[$a]["id"])
                               {
                                   if($unmetFlag){
                                       $SelectedValue= (isset($selected_option["unmet"]))?$selected_option["unmet"]:"";
                                   }else
                                   {
                                       $SelectedValue="";
                                   }


                               }

                           }
                       }

                       $objPHPExcel->getActiveSheet()->setCellValue($rowAlphabate[$a].$row,$SelectedValue);
                       $LastAlphabate= $rowAlphabate[$a];
                   }

                   $row++;
                   $no++;
                   //last inspection
                   $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,"");
                   $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,lang("last_inspection"));




                   for($a = 0; $a< count($dstListing); $a++)
                   {
                       $SelectedValue= "";

                       if(isset($value["last_cat_inspection"]) && is_array($value["last_cat_inspection"]) && count($value["last_cat_inspection"]) >0)
                       {
                           foreach ($value["last_cat_inspection"] as $last_ins){
                               if(isset($last_ins["id"]) && $last_ins["id"]==$dstListing[$a]["id"] && isset($last_ins["LastInspection"]) && $last_ins["LastInspection"]!="")
                               {
                                   $lastInspection = explode("=", $last_ins["LastInspection"]);
                                   $SelectedValue= (isset($lastInspection[0]) && $lastInspection[0]!="")?$lastInspection[0]."\n":"";
                                   $SelectedValue.= (isset($lastInspection[1]) && $lastInspection[1]!="")?$lastInspection[1]:"";
                               }

                           }
                       }

                       $objPHPExcel->getActiveSheet()->setCellValue($rowAlphabate[$a].$row,$SelectedValue);
                       $LastAlphabate= $rowAlphabate[$a];
                   }

                   $row++;
                   $no++;

                   $cellToMerge = 'A'.$startRow.':A'.($endRow);
                   $objPHPExcel->getActiveSheet()->mergeCells($cellToMerge);
                   $startRow= ($endRow+1);
                   $endRow=  ($endRow+4);
               }
               $incrementalKey=0;


               $objPHPExcel->getActiveSheet()->setCellValue("A".$row,lang("label_dst_result"));
               $objPHPExcel->getActiveSheet()->setCellValue("B".$row,"");


               foreach ($dstCategoriesListing as $key=>$dstResult)
               {
                   if($metFlag && $unmetFlag)
                   {
                       $dstResultValue = $dstResult["met"]."/".$dstResult["unmet"];
                   }else if($metFlag)
                   {
                       $dstResultValue = $dstResult["met"];
                   }else if($unmetFlag)
                   {
                       $dstResultValue = $dstResult["unmet"];
                   }else
                   {
                       $dstResultValue= "";
                   }

                   $objPHPExcel->getActiveSheet()->setCellValue($rowAlphabate[$incrementalKey].$row,$dstResultValue);
                   $incrementalKey++;
               }

               $cellToMerge = 'A'.$row.':B'.($row);
               $objPHPExcel->getActiveSheet()->mergeCells($cellToMerge);



               //$objPHPExcel->mergeCells("A".($startRow).":A".($row));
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


            if(isset($LastAlphabate)  && $LastAlphabate!="")
            {

                $objPHPExcel->getActiveSheet()->getStyle('A1:'.$LastAlphabate.$row)->applyFromArray($styleArray);

                $objPHPExcel->getActiveSheet()->getStyle('A1:'.$LastAlphabate."1")->getFont()->setBold(true);

                $objPHPExcel->getActiveSheet()->getStyle('A'.$row.':'.$LastAlphabate.$row)->getFont()->setBold(true);

            }


            //Save as an Excel BIFF (xls) file
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="IMS-DST-Report-'.date("Y-m-d", time()).'.xls"');
            header('Cache-Control: max-age=0');

            $objWriter->save('php://output');
            exit();



    }

    public function exportExpiredEstablishmentsReport(){


        if(is_granted())
        {
            $this->lang->load('company', '');

            header('Content-Type: text/html; charset=utf-8');

            require_once(APPPATH . 'libraries/PHPExcel.php');

            $heading=array(lang("label_com_name"), lang("label_com_name_arabic"), lang("label_com_license"),  lang("label_com_lid"), lang("label_com_led"),lang("label_com_status"),  lang("label_com_activity_code"));
            //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');

            //Create a new Object
            $objPHPExcel = new PHPExcel();


            $objPHPExcel->getActiveSheet()->setTitle("Establishment Listing");
            //Loop Heading
            $rowNumberH = 1;

            $colH = 'A';

            foreach($heading as $h){
                $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
                $colH++;
            }


            //Loop Result

            $license_no = (isset($_POST["license_no"]))?customSanitize($this->input->post("license_no", true)):"";
            $title = (isset($_POST["name"]))?customSanitize($this->input->post("name", true)):"";
            $address = (isset($_POST["address"]))?customSanitize($this->input->post("address", true)):"";
            $openStatus = (isset($_POST["openStatus"]))?customSanitize($this->input->post("openStatus", true)):"";
            $activity_code = (isset($_POST["activity_code"]))?customSanitize($this->input->post("activity_code", true)):"";
            $start_date = (isset($_POST["start_date"]) && $_POST["start_date"]!="")?customSanitize($this->input->post("start_date", true)):"";
            $end_date = (isset($_POST["end_date"]) && $_POST["end_date"]!="")?customSanitize($this->input->post("end_date", true)):"";

            $today =  date("Y-m-d", time());

            $parameters = array("today"=>$today,  "license_no"=>$license_no, "name"=>$title, "address"=>$address, "activity_code"=>$activity_code, "pagination"=>"no", "openStatus"=>$openStatus,  "includeAC"=>"yes");

            if($start_date!="" && $end_date!="")
            {
                $parameters["today"] = "";
                $parameters["start_date"] = $start_date;
                $parameters["end_date"] = $end_date;
            }

            $data = $this->admin_model->getExpiredLicensesEstablishments($parameters);


            $maxrow= (count($data)+1);

            $row = 2;
            $no = 1;
            foreach($data as $value){
                $status = lang("status_open");
                if($value["is_closed"]==1)
                {
                    $status = lang("status_closed");
                }
                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["company_name"]);
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['company_name_arabic']!="")?$value['company_name_arabic']:"");
                $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,($value['license_info']!="") ?$value["license_info"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,($value['license_issue_date']!="") ?$value["license_issue_date"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,($value['license_expire_date']!="") ?$value["license_expire_date"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$status);

                $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,($value['activity_codes']!="") ?htmlspecialchars_decode($value["activity_codes"]):"");
                // $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$row,$n["id"],PHPExcel_Cell_DataType::TYPE_NUMERIC);
                //$objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$row,$n->salah,PHPExcel_Cell_DataType::TYPE_NUMERIC);
                //$objPHPExcel->getActiveSheet()->getStyle('F'.$row)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                //$objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$row,$n->nilai,PHPExcel_Cell_DataType::TYPE_NUMERIC);
                $row++;
                $no++;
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


            $objPHPExcel->getActiveSheet()->getStyle('A1:G'.$maxrow)->applyFromArray($styleArray);

            $objPHPExcel->getActiveSheet()->getStyle('A1:G1')->getFont()->setBold(true);
            //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);


            //Save as an Excel BIFF (xls) file
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="IMS-Expired-Establishments-Report-'.date("Y-m-d", time()).'.xls"');
            header('Cache-Control: max-age=0');

            $objWriter->save('php://output');
            exit();

        }
        else{
            $this->load->view("admin/404");
        }
    }



    public function exportIndividualReports(){
       
        
        if(is_granted())
        {
            $this->lang->load('company', '');
            
            header('Content-Type: text/html; charset=utf-8');
            
            require_once(APPPATH . 'libraries/PHPExcel.php');
            
            $heading=array(lang("driver_fullname"), lang("driver_fullname_ar"), lang("driver_emirate_id"),  lang("driver_passport_no"),
                lang("driver_driving_no"),lang("driver_tourism_code"),  lang("driver_email"), lang("driver_contatc_no") , lang("driver_country_code"));
            //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');
            
            //Create a new Object
            $objPHPExcel = new PHPExcel();
            
            
            $objPHPExcel->getActiveSheet()->setTitle("Establishment Listing");
            //Loop Heading
            $rowNumberH = 1;
            
            $colH = 'A';
            
            foreach($heading as $h){
                $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
                $colH++;
            }
            
            
            //Loop Result
            
            $fullName = (isset($_POST["fullName"]) && $_POST["fullName"]!="")?$this->convert(trim(customSanitize($this->input->post("fullName", true)))):"";
            $emiratesID = (isset($_POST["emiratesID"]) && $_POST["emiratesID"]!="")?$this->convert(trim(customSanitize($this->input->post("emiratesID", true)))):"";
            $passportNumber = (isset($_POST["passportNumber"]) && $_POST["passportNumber"]!="")?customSanitize(trim($this->input->post("passportNumber", true))):"";
            $drivingLicenseNo = (isset($_POST["drivingLicenseNo"]) && $_POST["drivingLicenseNo"]!="")?customSanitize(trim($this->input->post("drivingLicenseNo", true)) ):"";
            $tourismCode = (isset($_POST["tourismCode"]) && $_POST["tourismCode"]!="" )?$this->input->post("tourismCode", true):"";
            $contactNumber = (isset($_POST["contactNumber"]) && $_POST["contactNumber"]!="" && $_POST["contactNumber"]==1)?$this->input->post("contactNumber", true):0;
            
            
            $parameters = array("fullName"=>$fullName, "emiratesID"=>$emiratesID, "passportNumber"=>$passportNumber, "drivingLicenseNo"=>$drivingLicenseNo,
                "tourismCode"=>$tourismCode, "contactNumber"=>$contactNumber, "pagination"=>"no");
            
           
            $data = $this->freezone_model->getFreelanceDriversListing($parameters);
            
            
            $maxrow= (count($data)+1);
            
            $row = 2;
            $no = 1;
            foreach($data as $value){
               
                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["fullName"]);
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['fullName_Arabic']!="")?$value['fullName_Arabic']:"");
                $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,($value['emiratesID']!="") ?$value["emiratesID"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,($value['passportNumber']!="") ?$value["passportNumber"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,($value['drivingLicenseNo']!="") ?$value["drivingLicenseNo"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,($value['tourismCode']!="") ?$value["tourismCode"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,($value['email']!="") ?$value["email"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,($value['contactNumber']!="") ?$value["contactNumber"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,($value['countryCode']!="") ?$value["countryCode"]:"");
              
                
              
                // $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$row,$n["id"],PHPExcel_Cell_DataType::TYPE_NUMERIC);
                //$objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$row,$n->salah,PHPExcel_Cell_DataType::TYPE_NUMERIC);
                //$objPHPExcel->getActiveSheet()->getStyle('F'.$row)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                //$objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$row,$n->nilai,PHPExcel_Cell_DataType::TYPE_NUMERIC);
                $row++;
                $no++;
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
            
            
            $objPHPExcel->getActiveSheet()->getStyle('A1:I'.$maxrow)->applyFromArray($styleArray);
            
            $objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setBold(true);
            //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);
            
            
            //Save as an Excel BIFF (xls) file
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');
            
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="IMS-Individual-Report-'.date("Y-m-d", time()).'.xls"');
            header('Cache-Control: max-age=0');
            
            $objWriter->save('php://output');
            exit();
            
        }
        else{
            $this->load->view("admin/404");
        }
    }
    
   
    public function exportFreezoneEstablishments(){
        
        
        if(is_granted())
        {
            $this->lang->load('company', '');
            
            header('Content-Type: text/html; charset=utf-8');
            
            require_once(APPPATH . 'libraries/PHPExcel.php');
            
            $heading=array(lang("label_com_name"), lang("label_com_name_arabic"), lang("label_com_license"),  lang("label_com_lid"),
                lang("label_com_led"));
            //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');
            
            //Create a new Object
            $objPHPExcel = new PHPExcel();
            
            
            $objPHPExcel->getActiveSheet()->setTitle("Establishment Listing");
            //Loop Heading
            $rowNumberH = 1;
            
            $colH = 'A';
            
            foreach($heading as $h){
                $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
                $colH++;
            }
            
            
            //Loop Result
            $license_no = (isset($_POST["license_no"]) && $_POST["license_no"]!="")?$this->convert(trim(customSanitize($this->input->post("license_no", true)))):"";
            $license_type = (isset($_POST["license_type"]) && $_POST["license_type"]!="")?$this->convert(trim(customSanitize($this->input->post("license_type", true)))):"";
            $title = (isset($_POST["name"]) && $_POST["name"]!="")?customSanitize(trim($this->input->post("name", true))):"";
            $address = (isset($_POST["address"]) && $_POST["address"]!="")?customSanitize(trim($this->input->post("address", true)) ):"";
            $activity_code = (isset($_POST["activity_code"]) && $_POST["activity_code"]!="" && is_numeric($_POST["activity_code"]))?$this->input->post("activity_code", true):"";
            $includeClosed = (isset($_POST["include_closed"]) && $_POST["include_closed"]!="" && $_POST["include_closed"]==1)?$this->input->post("include_closed", true):0;
            
            if($license_no!="" && !is_numeric($license_no))
            {
                $license_no="";
            }
            $parameters = array("pagination"=>"no", "license_no"=>$license_no, "name"=>$title, "address"=>$address, "activity_code"=>$activity_code,
                "is_closed"=>$includeClosed, "license_type"=>$license_type);
            
            
            $data = $this->freezone_model->getFreezoneEstablishments($parameters);
            
            
         
            $maxrow= (count($data)+1);
            
            $row = 2;
            $no = 1;
            foreach($data as $value){
                
                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["company_name"]);
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['company_name_arabic']!="")?$value['company_name_arabic']:"");
                $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,($value['license_info']!="") ?$value["license_info"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,($value['license_issue_date']!="") ?$value["license_issue_date"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,($value['license_expire_date']!="") ?$value["license_expire_date"]:"");
             
                
                
                
                
                $row++;
                $no++;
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
            
            
            $objPHPExcel->getActiveSheet()->getStyle('A1:E'.$maxrow)->applyFromArray($styleArray);
            
            $objPHPExcel->getActiveSheet()->getStyle('A1:E1')->getFont()->setBold(true);
            //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);
            
            
            //Save as an Excel BIFF (xls) file
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');
            
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="IMS-Freezone-Establishments-'.date("Y-m-d", time()).'.xls"');
            header('Cache-Control: max-age=0');
            
            $objWriter->save('php://output');
            exit();
            
        }
        else{
            $this->load->view("admin/404");
        }
    }
    
    
    public function exportUnLicensedEstablishments(){
        
        
        if(is_granted())
        {
            $this->lang->load('company', '');
            
            header('Content-Type: text/html; charset=utf-8');
            
            require_once(APPPATH . 'libraries/PHPExcel.php');
            
            $heading=array(lang("label_com_name"), lang("label_com_name_arabic"), lang("alternative_number"),  lang("est_contact_number"));
            //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');
            
            //Create a new Object
            $objPHPExcel = new PHPExcel();
            
            
            $objPHPExcel->getActiveSheet()->setTitle("Establishment Listing");
            //Loop Heading
            $rowNumberH = 1;
            
            $colH = 'A';
            
            foreach($heading as $h){
                $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
                $colH++;
            }
            
            
            $title = (isset($_POST["name"]) && $_POST["name"]!="")?customSanitize(trim($this->input->post("name", true))):"";
            $address = (isset($_POST["address"]) && $_POST["address"]!="")?customSanitize(trim($this->input->post("address", true)) ):"";
            $activity_code = (isset($_POST["activity_code"]) && $_POST["activity_code"]!="" && is_numeric($_POST["activity_code"]))?$this->input->post("activity_code", true):"";
            
            
            $parameters = array("pagination"=>"no", "name"=>$title, "address"=>$address, "activity_code"=>$activity_code);
            
            $data = $this->freezone_model->getUnlicensedCompanies($parameters );
            
            
            
            $maxrow= (count($data)+1);
            
            $row = 2;
            $no = 1;
            foreach($data as $value){
                
                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["company_name"]);
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['company_name_arabic']!="")?$value['company_name_arabic']:"");
                $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,($value['alternativeNumber']!="") ?$value["alternativeNumber"]:"");
                $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,($value['email_address']!="") ?$value["email_address"]:"");
              
                
                
                
                
                $row++;
                $no++;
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
            
            
            $objPHPExcel->getActiveSheet()->getStyle('A1:D'.$maxrow)->applyFromArray($styleArray);
            
            $objPHPExcel->getActiveSheet()->getStyle('A1:D1')->getFont()->setBold(true);
            //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);
            
            
            //Save as an Excel BIFF (xls) file
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');
            
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="IMS-Unlicensed-Establishments-'.date("Y-m-d", time()).'.xls"');
            header('Cache-Control: max-age=0');
            
            $objWriter->save('php://output');
            exit();
            
        }
        else{
            $this->load->view("admin/404");
        }
    }
    
    
    
    
    
}

