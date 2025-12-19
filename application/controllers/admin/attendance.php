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

class Attendance extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public  function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'attendance');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/attendance_model');
        $this->load->library("pagination");
        $this->load->helper("url");
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_group_id =  $this->_admin_profile["group_id"];

        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");
    }


    public function index()
    {
        $this->inspector_activity_report();
    }

    function inspector_activity_report()
    {

        $parameters = array("date"=>date("Y-m-d", time()), "role"=>"admnin", "group_id"=>$this->_group_id);

        $insCond = "";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id = ".$this->_group_id."";
            $parameters["role"] = "hos";
            $parameters["hos_id"] = $this->_admin_profile["admin_id"];
        }else{
            $insCond = " WHERE  group_id = ".$this->_group_id."";

        }

        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name' , $insCond." ORDER BY first_name asc");


        $this->_data["data"] = $this->attendance_model->getInspectorAttendance($parameters);


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/attendance/attendance_report', $this->_data);
        $this->load->view('admin/footer', $this->_data);

    }


    function filterAttendanceReport()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $parameters = array("role"=>"admnin", "group_id"=>$this->_group_id);

            if($this->_admin_profile["role"] =="hos")
            {
                $parameters["role"] = "hos";
                $parameters["hos_id"] = $this->_admin_profile["admin_id"];
            }

            if(isset($_POST["inspector"]) && is_array($_POST["inspector"]) && count($_POST["inspector"]) > 0 )
            {
                $parameters["inspector_id"] = customSanitize(implode(",", $this->input->post("inspector", true)));
            }
            if(isset($_POST["inactive_from"]) && validateDate($_POST["inactive_from"]) && isset($_POST["inactive_to"])  && validateDate($_POST["inactive_to"]))
            {
                $parameters["start_date"] =  customSanitize($this->input->post("inactive_from", true));
                $parameters["end_date"] =  customSanitize($this->input->post("inactive_to", true));
            }else{
                $parameters["date"] = date("Y-m-d", time());
            }


            if(isset($parameters["start_date"]) && isset($parameters["start_date"]))
            {

                $this->_data["data"] = $this->attendance_model->getInspectorAttendanceByDateRange($parameters);
            }else{

                $this->_data["data"] = $this->attendance_model->getInspectorAttendance($parameters);
            }


            $this->load->view('admin/attendance/attendance_report_ajax', $this->_data);
        }
        else
        {
            echo "Access denied";
        }

   }

    public function exportReport(){


        header('Content-Type: text/html; charset=utf-8');

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $heading=array(lang("label_ins_name"), lang("label_date"), lang("label_active_time"),lang("label_ins_inactive_time"),lang("label_first_task"),lang("label_last_task"),lang("label_active_hours"),lang("label_inactive_hours"), lang("label_completed_tasks"));
        //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');

        //Create a new Object
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->getActiveSheet()->setTitle(lang("nav_activity_report"));
        //Loop Heading
        $rowNumberH = 1;
        $colH = 'A';
        foreach($heading as $h){
            $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
            $colH++;
        }

        //Loop Result
        $parameters = array("role"=>"admnin", "group_id"=>$this->_group_id);

        if($this->_admin_profile["role"] =="hos")
        {
            $parameters["role"] = "hos";
            $parameters["hos_id"] = $this->_admin_profile["admin_id"];
        }


        if($this->input->get("inspector", true)!="")
        {
            $parameters["inspector_id"] = $this->input->get("inspector", true);

            if(isset( $parameters["inspector_id"]) && is_array( $parameters["inspector_id"]) && count( $parameters["inspector_id"])>0){
                $parameters["inspector_id"] = implode(",",  $parameters["inspector_id"]);
            }


        }
        if($this->input->get("inactive_from", true)!="" && $this->input->get("inactive_to", true)!="" )
        {
            $parameters["start_date"] =  $this->input->get("inactive_from", true);
            $parameters["end_date"] =  $this->input->get("inactive_to", true);
        }else{
            $parameters["date"] = date("Y-m-d", time());
        }

        if(isset($parameters["start_date"]) && isset($parameters["start_date"]))
        {
            $data = $this->attendance_model->getInspectorAttendanceByDateRange($parameters);
        }else{
            $data = $this->attendance_model->getInspectorAttendance($parameters);
        }


       // $inspectors = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name' , " ORDER BY first_name asc");

        $maxrow= (count($data)+1);

        $row = 2;
        $no = 1;
        foreach($data as $value){
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["first_name"]);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,($value['date']!="")?$value['date']:"");
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,($value['active']!="") ?date("h:i A", strtotime($value['active'])):"");
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,($value['inactive']!="") ?date("h:i A", strtotime($value['inactive'])):"");
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,($value['task_started']!="") ?date("h:i A", strtotime($value['task_started'])):"");
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,($value['task_completed']!="") ?date("h:i A", strtotime($value['task_completed'])):"");
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,(isset($value["checkin"]) && $value["checkin"]!= FALSE)?gmdate("H:i:s", $value["checkin"]):"");
            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,(isset($value["checkout"]) && $value["checkout"]!= FALSE)?gmdate("H:i:s", $value["checkout"]):"");
            $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,$value["performed_tasks"]);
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
        header('Content-Disposition: attachment;filename="IMS-Attendance-'.date("Y-m-d", time()).'.xls"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');
        exit();
    }




    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

