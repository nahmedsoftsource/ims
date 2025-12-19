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

class Subvenu_verification extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;


    public function __construct()
    {


		error_reporting(1);
        parent::__construct();
        $this->session->set_userdata('current_controller', 'subvenu_verification');

        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');

        $this->load->model('admin/sql_model');
        $this->load->model('admin/subvenuverification_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/epermit_model');
        $this->load->library("pagination");
        $this->load->helper("url");
        $this->load->library('email');

        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_group_id =  $this->_admin_profile["group_id"];


        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");



    }

    function index()
    {

        $this->listing();
    }


    function listing($id="")
    {
        $parameters = array();
        
        if($id!= "" && is_numeric($id) && $id > 0)
        {
            $parameters["id"] =  $id;
        }
        
        $config = array();
        $config["base_url"] = base_url() . "admin/Subvenu_verification/listingAjax/";
        $total_records = $this->subvenuverification_model->getSubvenuVerificationRequestsCount( $parameters);

        //$this->admin_model->countTaskRecord($status,  $this->_admin_profile["role"], $this->_admin_profile["admin_id"], $whereClase);

        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();

        $page = 0;//($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;


        $parameters["start"] = $page;
        $parameters["limit"] =  $config["per_page"];

        $this->_data["data"] =  $this->subvenuverification_model->getSubvenuVerificationRequests($parameters);
      
      $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/subvenuverification/subvenue_verification_list', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function listingAjax()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $type = $this->input->post("type");
            $syn_with_vms = $this->input->post("syn_with_vms");

            if(isset($_POST['formdata']))
            {
                parse_str(str_replace(";", "", $_POST['formdata']), $parameters);

                $config = array();
                $config["base_url"] = base_url() . "admin/Subvenu_verification/listingAjax/";
                $total_records = $this->subvenuverification_model->getSubvenuVerificationRequestsCount( $parameters);

                //$this->admin_model->countTaskRecord($status,  $this->_admin_profile["role"], $this->_admin_profile["admin_id"], $whereClase);

                $config["total_rows"] = $total_records;
                $config["per_page"] = PER_PAGE;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();

                $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;


                $parameters["start"] = $page;
                $parameters["limit"] =  $config["per_page"];

                $this->_data["data"] =  $this->subvenuverification_model->getSubvenuVerificationRequests($parameters);
                $this->load->view('admin/subvenuverification/subvenue_verification_list_ajax', $this->_data);




            }else{
                echo "Access denied";
            }
        }else{
            echo "Access denied";
        }

    }

    function getSubvenueDetails()
    {

        $id = (isset($_POST["id"]) && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
        
        
        if($id!= "" && is_numeric($id) && $id > 0)
        {
            $this->_data["data"]= $this->subvenuverification_model->getSubvenueVerificationDetails($id);
            
           
            $this->load->view('admin/subvenuverification/subvenue_verification_details', $this->_data);
           

        }else{
            echo "Access denied";
            die;
        }
    }


    function getSubvenueAmendHistory()
    {
        
        $id = (isset($_POST["id"]) && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
        
      
        if($id!= "" && is_numeric($id) && $id > 0)
        {
         
            $this->_data["data"]=  $this->sql_model->get_table_colums("subvenue_list_history ", "*", " where subvenue_list_id = ".$id." order by entry_datetime desc ");
            
            $this->load->view('admin/subvenuverification/subvenue_amend_history_details', $this->_data);
            
            
        }else{
            echo "Access denied";
            die;
        }
    }
    

    function assignInspector($id= 0, $subvenueRequestId=0, $subvenueTaskId = 0)
    {


        if($_SERVER["REQUEST_METHOD"]=="POST")
        {

           
            $id = (isset($_POST["subvenu_verification_id"]) && is_numeric($_POST["subvenu_verification_id"]))?$this->input->post("subvenu_verification_id", true):"";
            $subvenueRequestId = (isset($_POST["subvenueRequestId"]) && is_numeric($_POST["subvenueRequestId"]))?$this->input->post("subvenueRequestId", true):"";
            $subvenueTaskId = (isset($_POST["taskId"]) && is_numeric($_POST["taskId"]))?$this->input->post("taskId", true):"";
            //$tTemp = (isset($_POST["unit_ins_type"]) && is_numeric($_POST["unit_ins_type"]))?$this->input->post("unit_ins_type", true):"";

            if($id!="" && $subvenueRequestId!= "" &&  isset($_POST["company_id"]) && is_numeric($_POST["company_id"]) )
            {

                $inspectionType = "single-task";
                $InspectorsIDs = array();


                $inspector_id = (isset($_POST["inspector_id"]) && is_numeric($_POST["inspector_id"]))?$this->input->post("inspector_id", true):"";
                $inspection_type_id = (isset($_POST["inspection_type_id"]) && is_numeric($_POST["inspection_type_id"]))?$this->input->post("inspection_type_id", true):"";
                $priority = (isset($_POST["priority"]) && is_numeric($_POST["priority"]))?$this->input->post("priority", true):"";
                $company_id = (isset($_POST["company_id"]) && is_numeric($_POST["company_id"]))?$this->input->post("company_id", true):"";
                $coinspector = (isset($_POST["coinspector"]) && $_POST["coinspector"]!="")?$this->input->post("coinspector", true):"";
                $start_date_time = (isset($_POST["start_date_time"]) && $_POST["start_date_time"]!="")?$this->input->post("start_date_time", true):date('Y-m-d h A', time());
                $due_date = (isset($_POST["due_date"]) && $_POST["due_date"]!="")?$this->input->post("due_date", true):date('Y-m-d h A', time()+3600);
                $task_notes = (isset($_POST["task_notes"]) && $_POST["task_notes"]!="")?$this->input->post("task_notes", true):"";
                $entityType = (isset($_POST["entityType"]) && $_POST["entityType"]!="")?$this->input->post("entityType", true):"";
                $taskID = (isset($_POST["taskId"]) && $_POST["taskId"]!="" && is_numeric($_POST["taskId"]))?$this->input->post("taskId", true):"";

                $start_time = explode(" ",$start_date_time );
                $due_time = explode(" ",$due_date );



                $start_date_time  = $start_time[0]." ".date("H:i", strtotime( $start_time[1].":00 ".$start_time[2]));
                $due_date_time  = $due_time[0]." ".date("H:i", strtotime( $due_time[1].":00 ".$due_time[2]));

                if(isset($_POST["coinspector"]) && $_POST["coinspector"]!="")
                {
                    $inspectionType = "co-inspection";
                    $InspectorsIDs =  explode(",",$_POST["coinspector"]);
                }
                if($inspector_id!= "" && is_numeric($inspector_id) && $inspector_id > 0)
                {
                    $InspectorsIDs[] =  $inspector_id;
                }
               

                $fieldArray = array();


                $fieldArray = array(
                    'task_notes'=>$task_notes, 'priority'=>$priority,
                    'inspection_type_id'=>$inspection_type_id,
                    'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                    "inspection_type"=>$inspectionType, "group_id"=>$this->_group_id,
                     "company_id"=>$company_id , "subvenu_verification_id"=>$id);

                if($taskID!="" && is_numeric($taskID) && $taskID > 0)
                {
                    $this->sql_model->updateRecord('tasks', $fieldArray, array("id"=>$taskID));
                }else
                {
                    $taskID = $this->sql_model->insertRecord('tasks', $fieldArray);
                }

               

                if(isset($taskID) && $taskID!=""  && is_numeric($taskID) && $taskID > 0)
                {
                    
                    
                    if($inspector_id!= "" && is_numeric($inspector_id) && $inspector_id > 0)
                    {
                        $this->sql_model->updateRecord("subvenue_list", array("inspectionStatus"=>"Inspection Created"),  array("id"=>$id));
                    }else{
                        $this->sql_model->updateRecord("subvenue_list", array("inspectionStatus"=>"Pending Inspection"),  array("id"=>$id));
                        
                    }
                    
                    


                    if(is_array($InspectorsIDs) &&  count($InspectorsIDs) > 0)
                    {
                        
                        $this->sql_model->deleteRecord("task_inspectors", array("taskID"=>$taskID));
                        
                        $selectedInspectors = array_unique($InspectorsIDs);
                        
                        
                        foreach($selectedInspectors as $InspectorID)
                        {
                            $this->sql_model->insertRecord("task_inspectors", array("taskID"=>$taskID, "inspectorID"=>$InspectorID));
                            
                            if($entityType!="Individual")
                            {
                                
                                //send notifications
                                $insData = $this->sql_model->get_table_colums("inspectors", "first_name, device_token, active_lang", " WHERE id = ".$InspectorID."", true);
                                
                                if(is_array($insData) && $insData["device_token"]!="")
                                {
                                    $companyData = $this->sql_model->get_table_colums("companies", "company_name, company_name_arabic", " WHERE id = ".$company_id."", true);
                                    
                                    
                                    $msg = $companyData["company_name"]." inspection task has been assigned to you.";
                                    if($insData["active_lang"] =="arabic")
                                    {
                                        $msg = "   تم تعيينك لمهمة تفتيش ".$companyData["company_name_arabic"];
                                        
                                    }
                                    $badgeNo = $this->admin_model->calculateBadgeNumber($InspectorID);
                                    
                                    //comment  notifications on local
                                    $this->sql_model->sendNotifications($insData["device_token"], $msg, $badgeNo);
                                    
                                    $noti_msg = $companyData["company_name"]." inspection task has been assigned to you.";
                                    
                                    $noti_msg_ar = "   تم تعيينك لمهمة تفتيش ".$companyData["company_name_arabic"];
                                    $this->sql_model->insertRecord("notifications", array("user_id"=>$InspectorID, "task_id"=>$taskID, "msg"=>$noti_msg, "msg_ar"=>$noti_msg_ar));
                                }
                                
                                
                            }
                        }
                        
                    }else 
                    {
                        $this->sql_model->deleteRecord("task_inspectors", array("taskID"=>$taskID));
                    }
                   


                    $this->_data['msg'] =  lang("label_d_task_added");
                    $this->_data['response'] = "success";

                    //get company details



                    $this->session->set_flashdata("success",  $this->_data['msg']);


                    redirect("/admin/Subvenu_verification/assignedSuccess/");
                }else{
                    $this->_data['msg'] = "There is something wrong, try again";
                    $this->_data['response'] = "error";
                }

            }else{
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
                $this->_data['data'] = $_POST;
            }
        }

        if($id > 0 && $subvenueRequestId > 0)
        {


            $this->_data["id"]= $id;
            $this->_data["subvenueRequestId"]= $subvenueRequestId;
            $this->_data["subvenueTaskId"]= $subvenueTaskId;
            
            $subVenuEstablishmentData =   $this->sql_model->get_table_colums('subvenues_ins_requests', '*', " WHERE id = ".$subvenueRequestId."", true);
            $estData = array();
            if(isset($subVenuEstablishmentData["company_id"]) && $subVenuEstablishmentData["company_id"] != "" && $subVenuEstablishmentData["company_id"] > 0)
            {
            
                $estData =   $this->sql_model->get_table_colums('companies', 'id, company_name, company_name_arabic, license_info', " WHERE id = '".$subVenuEstablishmentData["company_id"]."'", true);
                
                
            }else {
                $estData =   $this->sql_model->get_table_colums('companies', 'id, company_name, company_name_arabic, license_info', " WHERE license_info = '".$subVenuEstablishmentData["tradeLicenseNumber"]."'", true);
                
            }
            
            if(isset($estData["id"]) && $estData["id"]!= "" && $estData["id"] > 0)
            {
                $this->_data["sub_venu_request"] = $estData;
                $this->_data["subVenu_data"] = $this->sql_model->get_table_colums('subvenue_list', "*", " WHERE id = ".$id."", true);
                $this->_data["establishment"] =  $estData;
                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

                if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
                {
                    $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id=".$this->_group_id."";
                }else{
                    $insCond = " WHERE group_id = ".$this->_group_id."";
                }

                $this->_data['inspectors'] =  $this->sql_model->get_table_colums('inspectors', "id, concat('(', employee_id, ')', first_name, ' ', last_name)as 'name'", $insCond." order by first_name ASC");
                $colums = " id, group_name";
                if($this->session->userdata("site_lang") == "arabic")
                    $colums = " id, group_name_arabic as group_name";

                $this->_data['groups'] = $this->sql_model->get_table_colums('groups', $colums);
                $this->_data['inspection_types'] = $this->sql_model->get_table_colums('inspection_types');
                $this->_data["admin_group_id"]= $this->_group_id;

                
                if(isset($subvenueTaskId) && $subvenueTaskId!= "" && $subvenueTaskId > 0)
                {
                    $taskData =  $this->sql_model->get_table_colums('tasks', "*", " where  id =  ".$subvenueTaskId."", true);
                    
                    
                    if(isset($taskData["id"]) && $taskData["id"]!= "" )
                    {
                        $this->_data['task_data']   = $taskData;
                        $this->_data['task_inspector']  =  $this->sql_model->get_table_colums('task_inspectors', "*", " WHERE taskID = ".$taskData["id"]."", true);
                        
                        
                     
                        
                        
                    }
                }
               
               
                
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/subvenuverification/assing_inspector', $this->_data);
                $this->load->view('admin/footer', $this->_data);

            }else{
                die("No establishment found, please contact IT");
            }

        }else{
            die("Your are not allowed, please contact IT department");
        }
    }


    public function assignedSuccess()
    {
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/subvenuverification/assing_inspector_success', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }
    
    public function exportSubvenuVerificationReport(){

       
        //$this->lang->load('complaint');

        $parameters = array();

        $site_lang = "english";

        if(isset($_POST["site_lang"])){
            $site_lang= $this->input->post("site_lang", true);
        }

        $parameters = $_POST;
        
        $data = $this->subvenuverification_model->getSubvenuVerificationRequests($parameters);
       
        // $parameters["nopagination"] = "yes";
        header('Content-Type: text/html; charset=utf-8');

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $heading=array(lang("venue_reference_no"), lang("subvenu_id"),  lang("subvenu_name"), lang("subvenu_name_arb"),  lang("subvenu_est_name"), 
            lang("subvenu_est_name_arb"), lang("license_number"),lang("venue_est_license_validity"),
            lang('license_source'), lang('venue_type') ,lang('venue_address') ,lang('venue_width'),
            lang('venue_length'), lang('sub_venue_type'), lang('subvenu_location'), lang('venue_record_id'), 
            lang('subvenu_request_date')  , lang('subvenu_select_status'), lang('label_t_ins_name'), lang('venue_completed_datetime'),
            lang('venue_comments'),  lang("venue_hos_note")
            
        );
        
        //Create a new Object
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->getActiveSheet()->setTitle("Subvenue Verification");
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
            
            $inspectorName = "";
            $submitTime = "";
            $note = "";
            $requestDateTime = "";
            if(isset($value["result"]["id"]) && $value["result"]["id"]!= "")
            {
                $inspectorName = $value["result"]["inspectorName"];
                $submitTime =  date("Y-m-d h:i:s A", strtotime($value["result"]["submit_time"]));
                $note = $value["result"]["note"];
            }
            
            
            if(isset($value["request_datetime"]) &&  $value["request_datetime"]!= "")
            {
                $requestDateTime =  date('Y-m-d h:i a', strtotime($value['request_datetime']));
            }else if(isset($value["amendDateTime"]) &&  $value["amendDateTime"]!= ""){
                $requestDateTime =  date('Y-m-d h:i a', strtotime($value['amendDateTime']));
            }
            else {
                $requestDateTime =  date('Y-m-d h:i a', strtotime($value['requestDateTime']));
            }
            
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["venueLicenseNumber"] );
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$value["subvenueId"] );
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$value["subvenueNameEn"] );
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$value["subvenueNameAr"] );
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$value["facilityNameEn"]  );
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$value["facilityNameAr"]);
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$value["tradeLicenseNumber"]);
            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,$value["licenseValidUntil"]);
            $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,$value["licenseSource"]);
            $objPHPExcel->getActiveSheet()->setCellValue('J'.$row,$value["venueType"]);
            $objPHPExcel->getActiveSheet()->setCellValue('K'.$row,$value["venueAddress"]);
            $objPHPExcel->getActiveSheet()->setCellValue('L'.$row,$value["subvenueWidth"]);
            $objPHPExcel->getActiveSheet()->setCellValue('M'.$row,$value["subvenueLength"]);
            $objPHPExcel->getActiveSheet()->setCellValue('N'.$row,$value["subvenueType"]);
            $objPHPExcel->getActiveSheet()->setCellValue('O'.$row,$value["subvenueLocation"]);
            $objPHPExcel->getActiveSheet()->setCellValue('P'.$row,$value["amendmentRecordId"]);
            $objPHPExcel->getActiveSheet()->setCellValue('Q'.$row,$requestDateTime);
            $objPHPExcel->getActiveSheet()->setCellValue('R'.$row,$value["inspectionStatus"]);
            $objPHPExcel->getActiveSheet()->setCellValue('S'.$row,$inspectorName);
            $objPHPExcel->getActiveSheet()->setCellValue('T'.$row,$submitTime);
            $objPHPExcel->getActiveSheet()->setCellValue('U'.$row,$note);
            $objPHPExcel->getActiveSheet()->setCellValue('V'.$row,$value["hos_note"]);
            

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

        $objPHPExcel->getActiveSheet()->getStyle('A1:V'.$maxrow)->applyFromArray($styleArray);
        $objPHPExcel->getActiveSheet()->getStyle('A1:V1')->getFont()->setBold(true);
        //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);
        //Save as an Excel BIFF (xls) file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="SubvenueVerification.xls"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');
        exit();
    }

    function updateSubvenueInspectionStatus()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?customSanitize($this->input->post("id", true)):"";
            $taskid = (isset($_POST["taskid"]) && $_POST["taskid"]!="" && is_numeric($_POST["taskid"]))?customSanitize($this->input->post("taskid", true)):"";
            $status = (isset($_POST["status"]) && $_POST["status"]!="")?customSanitize($this->input->post("status", true)):"";
            $note = (isset($_POST["note"]) && $_POST["note"]!="")?customSanitize($this->input->post("note", true)):"";
            
            
            if($id!= "" && $taskid!= "" && $status!= "" && $note!= "")
            {
                $taskData  = $this->sql_model->get_table_colums("tasks", "id, subvenu_verification_id" , " WHERE id = ".$taskid."", true);
                
                if(isset($taskData["subvenu_verification_id"]) && $taskData["subvenu_verification_id"]!= "")
                {
                    
                    $inspectionStatus = "Compliant";
                    
                    if($status == "reject")
                    {
                        $inspectionStatus = "Not Compliant";
                    }else if($status == "moreinfo")
                    {
                        $inspectionStatus = "Asked for more information";
                        $this->sql_model->updateRecord("subvenue_list", array("inspectionStatus"=>$inspectionStatus, "hos_note"=>$note, "hos_updatedatetime"=>date("Y-m-d H:i:s", time())), array("id"=>$taskData["subvenu_verification_id"]));
                    
                       
                    }
                    
                    
                    if($status=="approve" || $status=="reject")
                    {
                        
                        $this->sql_model->updateRecord("subvenue_list", array("status"=>$inspectionStatus, "inspectionStatus"=>$inspectionStatus,  "hos_note"=>$note, "hos_updatedatetime"=>date("Y-m-d H:i:s", time())), array("id"=>$taskData["subvenu_verification_id"]));
                        
                        $this->sql_model->updateRecord("subvenue_verification_task", array("hos_note"=>$note, "hos_status"=>$inspectionStatus), array("task_id"=>$taskid));
                        
                        
                        $subvenueData   = $this->sql_model->get_table_colums("subvenue_list", "id, subvenueRequestId" , " WHERE id = ".$taskData["subvenu_verification_id"]."", true);
                        
                      
                        $pendingInspectionCount  = $this->sql_model->countRecord('subvenue_list', 'id', " WHERE subvenueRequestId =" . $subvenueData["subvenueRequestId"] . " AND inspectionStatus   IN ('Pending Inspection', 'Inspection Created', 'Inspection Completed', 'Asked for more information' ) AND id!= ".$taskData["subvenu_verification_id"]."");
                        
                        if($pendingInspectionCount  < 1)
                        {
                           
                           $result =  $this->epermit_model->updateSubvenueVerification($subvenueData["subvenueRequestId"]);
                           
                           if(isset($result["code"]) &&  $result["code"]== "true" )
                           {
                               $this->_data["response"] = "success";
                           }else{
                               
                               $this->sql_model->updateRecord("subvenue_list", array("inspectionStatus"=>"Inspection Completed"), array("id"=>$taskData["subvenu_verification_id"]));
                               
                               
                               $this->_data["response"] = "error";
                               $this->_data["msg"] = $result["message"];
                           }
                        }
                        else 
                        {
                            
                            $this->sql_model->updateRecord("subvenue_list", array("status"=>$inspectionStatus, "inspectionStatus"=>$inspectionStatus, "hos_note"=>$note, "hos_updatedatetime"=>date("Y-m-d H:i:s", time())), array("id"=>$taskData["subvenu_verification_id"]));
                            $this->_data["response"] = "success";
                            
                        }
                        
                        
                        
                    }
                    else if($status == "moreinfo")
                    {
                        
                        $this->sql_model->updateRecord("tasks", array("hh_is_reviewed"=>"YES", "task_status"=>"waiting_for_audit", "task_notes"=>$note), array("id"=>$taskid));
                        $this->_data['response'] = "success";
                    }
                    
                    
                }else {
                    $this->_data['msg'] = lang("label_mandatory_field");
                    $this->_data['response'] = "error";
                }
            }
            else {
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
            }
            
        }else
        {
            die("Access denied");
            
        }
        
        $this->output($this->_data);
        
        
    }
    
    function resubmitSubvenueVerificationInspection()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?customSanitize($this->input->post("id", true)):"";
            
            if($id!= "" && is_numeric($id) && $id > 0)
            {
                $result =  $this->epermit_model->updateSubvenueVerification($id);
                
                if(isset($result["code"]) &&  $result["code"]== "true" )
                {
                    $this->_data["response"] = "success";
                }
                else
                {
                    $this->_data["response"] = "error";
                    $this->_data["msg"] = $result["message"];
                }
                
            }
            else {
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
            }
            
        }else
        {
            die("Access denied");
            
        }
        
        $this->output($this->_data);
        
        
    }
    
    
    
    
    

    private  function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

