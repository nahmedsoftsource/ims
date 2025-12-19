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

class Tasks_pool_setting extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'task');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/pool_model');
        $this->load->library("pagination");
        $this->load->helper("url");
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

       $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_role =  $this->_admin_profile["role"];

        $this->_group_id =  $this->_admin_profile["group_id"];

        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");
    }


    function index()
    {
        if(is_granted())
        {
            $this->_data["data"] = $this->pool_model->getPoolListing(array("group_id"=>$this->_group_id));

            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/pool/pool_listing_view', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else{
            $this->load->view("admin/404");
        }

    }

    function pool_setting($id="")
    {
        if(is_granted())
        {

            if($id!="" && is_numeric($id)){
                $this->_data["pool"] = $this->pool_model->getPoolSetting($id);
            }

            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['activity_codes'] =  $this->pool_model->getFreeActivityCodesForPool(array("group_id"=>$this->_group_id));

            // $this->_data['general_setting'] =  $this->admin_model->get_table_colums('general_settings', '*', " WHERE setting_key='book_task_release_days'", true);


            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/pool/pool_configuration_view', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else{
            $this->load->view("admin/404");
        }

    }

    function savePoolConfiguration()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            if(is_granted())
            {
                $activity_codes = array();

                if(isset($_POST["activity_codes"])){

                    $activity_codes = (isset($_POST["activity_codes"]) && is_array($_POST["activity_codes"]) && count($_POST["activity_codes"]) > 0)?$this->input->post("activity_codes", true):array();
                }
                $new_pool_falg = false;
                $poolID =   (isset($_POST["poolID"]) && $_POST["poolID"]!="" && is_numeric($_POST["poolID"]))?customSanitize($this->input->post("poolID", true)):"";
                $pool_title =   (isset($_POST["pool_title"]) && $_POST["pool_title"]!="")?customSanitize(trim($this->input->post("pool_title", true))):"";
                $cycle_duration = (isset($_POST["cycle_duration"]) && is_numeric($_POST["cycle_duration"]))?customSanitize($this->input->post("cycle_duration", true)):"";
                $booked_task_released_days = (isset($_POST["booked_task_released_days"]) && $_POST["booked_task_released_days"]!="" && is_numeric($_POST["booked_task_released_days"]))?customSanitize($this->input->post("booked_task_released_days", true)):"";
                $pool_cycle_duration = (isset($_POST["pool_cycle_duration"]) && $_POST["pool_cycle_duration"]!="" && is_numeric($_POST["pool_cycle_duration"]))?customSanitize($this->input->post("pool_cycle_duration", true)):"";
                $pool_booked_task_duration = (isset($_POST["pool_booked_task_duration"]) && $_POST["pool_booked_task_duration"]!="" && is_numeric($_POST["pool_booked_task_duration"]))?customSanitize($this->input->post("pool_booked_task_duration", true)):"";

                //pool start and expire date
                $pool_start_date = (isset($_POST["pool_start_date"]) && validateDate($_POST["pool_start_date"]))?customSanitize($this->input->post("pool_start_date", true)):"";
                $pool_expire_date = (isset($_POST["pool_expire_date"]) && validateDate($_POST["pool_expire_date"]))?customSanitize($this->input->post("pool_expire_date", true)):"";


                if($pool_title!="" && $cycle_duration!="" && $pool_start_date!="" && $pool_expire_date!="")
                {
                    $remove_tasks_flag = false;

                    $start_date = date("Y-m-d", time());
                    $due_date = date("Y-m-d", strtotime('+'.$cycle_duration.' days', time()));

                    $fieldArray = array("pool_title"=>$pool_title, "cycle_duration"=>$cycle_duration, "booked_task_released"=>$booked_task_released_days, "start_date"=>$start_date, "end_date"=>$due_date, "pool_start_date"=>$pool_start_date, "pool_expire_date"=>$pool_expire_date, "group_id"=>$this->_group_id);

                    if($poolID!="")
                    {
                        $poolSetting = $this->sql_model->get_table_colums("pool_settings", "*", " WHERE id=".$poolID."", true);
                        $this->sql_model->updateRecord("pool_settings", $fieldArray, array("id"=>$poolSetting["id"]));
                        $poolID =  $poolSetting["id"];


                        if($cycle_duration!=$poolSetting["cycle_duration"])
                        {
                            $this->pool_model->updatePoolTasksStartEndDate($poolID, $poolSetting["start_date"], $poolSetting["end_date"], $start_date, $due_date );
                        }
                    }else{
                        $new_pool_falg = true;
                        $poolID = $this->sql_model->insertRecord("pool_settings", $fieldArray);
                    }

                    if($poolID)
                    {
                        $selectedActivityCodes = "";

                        foreach($activity_codes as $activity_code)
                        {


                            $activityArray = array("pool_id"=>$poolID, "activity_id"=>$activity_code);

                            $activityData = $this->sql_model->get_table_colums("pool_activity_codes", "*", " WHERE activity_id=".$activity_code."  AND  pool_id = ".$poolID."", true);


                            if(is_array($activityData) && count($activityData) >0)
                            {


                                if($pool_cycle_duration!="" && $cycle_duration!=$pool_cycle_duration)
                                {

                                    $this->sql_model->updateRecord("pool_activity_codes", array("pool_state"=>2), array("id"=>$activityData["id"]));
                                }

                            }else
                            {
                                $this->sql_model->insertRecord("pool_activity_codes", $activityArray);
                            }
                            $selectedActivityCodes.=$activity_code.",";

                        }



                        if($selectedActivityCodes!=""){
                            $selectedActivityCodes =  substr($selectedActivityCodes, 0, -1);


                            $unUsedActivityCodes = $this->pool_model->getUnUsedActivityCodesInPool($selectedActivityCodes, $poolID);


                            if(is_array($unUsedActivityCodes) && count($unUsedActivityCodes)>0)
                            {

                                foreach($unUsedActivityCodes as $unUsedActCode)
                                {
                                    $this->sql_model->updateRecord("pool_activity_codes", array("pool_state"=>3), array("id"=>$unUsedActCode["id"]));

                                }

                                $remove_tasks_flag =  true;
                            }
                        }else{
                            if(count($activity_codes) ==0){
                                $unUsedActivityCodes =   $this->sql_model->get_table_colums('pool_activity_codes', '*', " WHERE pool_id=".$poolID."" );
                                if(is_array($unUsedActivityCodes) && count($unUsedActivityCodes) >0){
                                    foreach ($unUsedActivityCodes as $unID){
                                        $this->sql_model->updateRecord("pool_activity_codes", array("pool_state"=>3), array("id"=>$unID["id"]));

                                    }
                                }

                                $remove_tasks_flag =  true;

                            }

                        }


                        $this->createPoolByActivityCode($poolID, $new_pool_falg);
                        /* if(is_array($picked_pool_est) && count($picked_pool_est)>0) {
                             $this->createPoolTaskBySelectedCompanies($picked_pool_est);
                         }*/
                        if($remove_tasks_flag){
                            $this->deleteUnUsedPoolTasks($poolID);
                        }

                        $this->_data["poolID"] = $poolID;
                        $this->_data["response"] = "success";

                    }else
                    {
                        $this->_data["response"] = "error";
                        $this->_data["msg"] = "Something went wrong, please try again!";
                    }

                    //$this->_data["activity_codes"] =  $this->sql_model->get_table_colums("pool_activity_codes", "activity_id");
                    $this->_data["activity_codes"] =  $this->pool_model->getFreeActivityCodesForPool(array("group_id"=>$this->_group_id));
                    $this->output($this->_data);

                }else
                {
                    $this->_data["response"] = "error";
                    $this->_data["msg"] = "Mandatory parameters are missing!";
                    $this->output($this->_data);
                }



            }else{
                $this->load->view("admin/404");
            }

        }else{
            echo "Access denied";

        }



    }

    function countNoOfEstablishmentsWithActivityCode()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
                if($id!="")
                {
                    $this->_data['total_companies'] =  $this->sql_model->countRecord('company_activity_code','id',  " WHERE activity_id=".$id."" );
                    $this->_data["response"]="success";
                }else
                {
                    $this->_data["response"]="error";
                }
                $this->output($this->_data);

            }else{
                $this->load->view("admin/404");
            }
        }else{
            echo "Access denied";
        }


    }

    private function createPoolByActivityCode($poolID, $new_pool_falg)
    {
       if(is_granted())
       {

           $activityCodes = $this->pool_model->getLatestActivityCodes($poolID);


           $pool = $this->pool_model->getPoolSetting($poolID);
           $listID = 9;

           $listData = $this->pool_model->getRandomListID($pool["group_id"]);

           if(is_array($listData) && isset($listData["id"]) && $listData["id"]!=""){
            $listID =  $listData["id"];
           }

           if(strtotime(date("Y-m-d", time())) == strtotime($pool["pool_start_date"]) )
           {

               if(is_array($activityCodes) && count($activityCodes)>0)
               {
                   $taskType = $this->sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Periodic'", true);
                   foreach($activityCodes as $activity_code)
                   {

                       $companies = $this->pool_model->getActivityCompanies($activity_code["activity_id"], $pool["group_id"]);


                       if(is_array($companies) && count($companies)>0)
                       {
                           $dataArr = array();
                           $insertedCount = 0;
                           foreach($companies  as $company)
                           {
                               $dataArr[] = array('company_id'=>$company["company_id"], 'list_id'=>9,  'priority'=>2, 'inspection_type_id'=>$taskType["id"], 'start_date_time'=>$pool["start_date"], 'due_date'=>$pool["end_date"], "inspection_type"=>'single-task', 'is_pool_task'=>1, "poolID"=>$poolID, "group_id"=>$pool["group_id"]);

                               $insertedCount++;

                               if($insertedCount >= 900){

                                   if(is_array($dataArr) && count($dataArr)>0){

                                       $columns = array('company_id', 'list_id', 'priority', 'inspection_type_id', 'start_date_time', 'due_date', "inspection_type", 'is_pool_task', "poolID", "group_id");
                                       $this->sql_model->insertBatchRecord('tasks', $columns,  $dataArr);

                                       $dataArr= array();
                                       $insertedCount = 0;

                                   }

                               }



                           }

                           if(is_array($dataArr) && count($dataArr)>0){

                               $columns = array('company_id', 'list_id', 'priority', 'inspection_type_id', 'start_date_time', 'due_date', "inspection_type", 'is_pool_task', "poolID", "group_id");
                               $this->sql_model->insertBatchRecord('tasks', $columns,  $dataArr);
                               $dataArr= array();
                               $insertedCount = 0;

                           }

                       }


                   }
               }

           }

       }else{
           $this->load->view("admin/404");
       }

    }





    private function  deleteUnUsedPoolTasks($poolID)
    {
        if(is_granted())
        {
            $poolSetting =   $this->pool_model->getPoolSetting($poolID);
            $unUsedActivity_Codes = $this->sql_model->get_table_colums("pool_activity_codes", "*", " WHERE pool_state=3 and pool_id=".$poolID."");
            foreach($unUsedActivity_Codes as $ac)
            {
                $this->pool_model->deleteUnUsedPoolTasks($poolID, $ac["activity_id"], $poolSetting["start_date"], $poolSetting["end_date"]);
                $this->sql_model->deleteRecord("pool_activity_codes", array("id"=>$ac["id"]));
            }

        }else{
            $this->load->view("admin/404");
        }


    }

    function getAllActivityCodesAndEstCount()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $this->_data["data"] =  $this->pool_model->getActivityCodesWithTaskCounter();
                $this->output($this->_data);
            }else{
                $this->load->view("admin/404");
            }

        }else{
            echo "Access denied";
        }


    }

    function searchCompanyByNameForPool()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $query = (isset($_POST["query"]) && $_POST["query"]!="")?customSanitize($this->input->post("query", true)):"";

                if($query!=""){
                    $data = $this->pool_model->searchCompanyForPool($query);
                    if(is_array($data) && count($data) >0 )
                    {
                        $this->_data["response"] = "success";
                        $this->_data["data"] = $data;
                    }else{
                        $this->_data["response"] = "error";
                    }
                }else{
                    $this->_data["response"] = "error";
                }


                $this->output($this->_data);

            }else{
                $this->load->view("admin/404");
            }
        }else{
            echo "Access denied";
        }


    }

    function removePoolAndAllSettings(){

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $poolID = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?customSanitize($this->input->post("id", true)):"";

                if($poolID!="")
                {
                    $poolSetting =   $this->pool_model->getPoolSetting($poolID);
                    $unUsedActivity_Codes = $this->sql_model->get_table_colums("pool_activity_codes", "*", " WHERE pool_id=".$poolID."");

                    foreach($unUsedActivity_Codes as $ac)
                    {
                        $this->pool_model->deleteUnUsedPoolTasks($poolID, $ac["activity_id"], $poolSetting["start_date"], $poolSetting["end_date"]);
                    }

                    $this->sql_model->deleteRecord("pool_activity_codes", array("pool_id"=>$poolID));
                    $this->sql_model->deleteRecord("pool_settings", array("id"=>$poolID));

                    $this->_data["response"] = "success";


                }else
                {
                    $this->_data["response"] = "error";
                }
                $this->output($this->_data);


            }else{
                $this->load->view("admin/404");
            }
        }else
        {
            echo "Access denied";
        }



    }


    /*
     * General pool report - 2024-11-20
     * */
    
    function general_report()
    {
        if(is_granted())
        {
          
            $parameters = array("group_id"=>$this->_group_id);
            
          
         
            
            $config = array();
            $config["base_url"] = base_url() . "admin/tasks_pool_setting/general_report_ajax/";
            $total_records = $this->pool_model->getPoolTasksGeneralReportCount( $parameters);
            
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
            
            
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->load->view('admin/header', $this->_data);
            $this->_data["data"] =  $this->pool_model->getPoolTasksGeneralReport($parameters);
            $this->load->view('admin/footer', $this->_data);
            
           
            
          
            $this->load->view('admin/pool/general_pool_report', $this->_data);
          
            
            
        }else{
            $this->load->view("admin/404");
        }
        
    }
    
    function general_report_ajax()
    {
        
        
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                
                $parameters = array("group_id"=>$this->_group_id);
                
                $parameters["type"]= (isset($_POST["type"]) && $_POST["type"]!="" )? customSanitize($this->input->post("type", true)):"";
                $parameters["status"]= (isset($_POST["status"]) && $_POST["status"]!="" )? customSanitize($this->input->post("status", true)):"";
                $parameters["task_status"]= (isset($_POST["task_status"]) && $_POST["task_status"]!="" )? customSanitize($this->input->post("task_status", true)):"";
                $parameters["from_date"]= (isset($_POST["from_date"]) && $_POST["from_date"]!=""  && validateDate($_POST["from_date"]))? customSanitize($this->input->post("from_date", true)):"";
                $parameters["to_date"]= (isset($_POST["to_date"]) && $_POST["to_date"]!=""  && validateDate($_POST["to_date"]))? customSanitize($this->input->post("to_date", true)):"";
                
                
                
                
                $config = array();
                $config["base_url"] = base_url() . "admin/tasks_pool_setting/general_report_ajax/";
                $total_records = $this->pool_model->getPoolTasksGeneralReportCount( $parameters);
                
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
                
                $this->_data["data"] =  $this->pool_model->getPoolTasksGeneralReport($parameters);
                
                
                
              
                $this->load->view('admin/pool/general_pool_report_ajax', $this->_data);
              
                
                
            }else{
                $this->load->view("admin/404");
            }
        }
       
        
    }
    
    
    function summary_report()
    {
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        
        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name');
        
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/pool/pool_summary_report_view', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    
        
    }
    
    
    function getPoolSummaryReport()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $start_date = (isset($_POST["start_date"]) && $_POST["start_date"]!="" &&  validateDate($_POST["start_date"]))?customSanitize($this->input->post("start_date", true)):date("Y-m-d", strtotime("-1 week")) ;
                $end_date = (isset($_POST["end_date"]) && $_POST["end_date"]!="" &&  validateDate($_POST["end_date"]))?customSanitize($this->input->post("end_date", true)):date("Y-m-d", time());
                $inspector_id = (isset($_POST["inspector_id"]) && $_POST["inspector_id"]!="" &&  is_numeric($_POST["inspector_id"]))?customSanitize($this->input->post("inspector_id", true)):"";
                
                $parameters = array("start_date"=>$start_date, "end_date"=>$end_date, "inspector_id"=>$inspector_id, "group_id"=>$this->_group_id );
                $this->_data["pool_summary"] =  $this->pool_model->getPoolSumaryReport($parameters);
                $this->_data["pool_daily_summary"] =  $this->pool_model->getPoolDailySumaryReport($parameters);
                $this->_data["subvenue_summary"] =  $this->pool_model->getTotalSubVenuePoolTasksSummary($parameters);
                $this->_data["complaint_summary"] =  $this->pool_model->getTotalComplaintPoolTasksSummary($parameters);
                $this->_data["unit_classif_summary"] =  $this->pool_model->getTotalUnitClassificationPoolTasksSummary($parameters);
                $this->_data["operator_regis_summary"] =  $this->pool_model->getTotalOperatorRegistrationPoolTasksSummary($parameters);
                
                $this->output($this->_data);
                
                
            }
            else 
            {
                echo "Access denied";
            }
        }else {
            echo "Access denied";
        }
    }
    
    
    public function export_general_pool_report(){
        
        $this->lang->load('task');
        
        $parameters = array();
        
        $site_lang = "english";
        
        if(isset($_POST["site_lang"])){
            $site_lang= $this->input->post("site_lang", true);
        }
        
        
        $parameters = array("group_id"=>$this->_group_id);
        
        $parameters["type"]= (isset($_POST["type"]) && $_POST["type"]!="" )? customSanitize($this->input->post("type", true)):"";
        $parameters["status"]= (isset($_POST["status"]) && $_POST["status"]!="" )? customSanitize($this->input->post("status", true)):"";
        $parameters["task_status"]= (isset($_POST["task_status"]) && $_POST["task_status"]!="" )? customSanitize($this->input->post("task_status", true)):"";
        $parameters["from_date"]= (isset($_POST["from_date"]) && $_POST["from_date"]!=""  && validateDate($_POST["from_date"]))? customSanitize($this->input->post("from_date", true)):"";
        $parameters["to_date"]= (isset($_POST["to_date"]) && $_POST["to_date"]!=""  && validateDate($_POST["to_date"]))? customSanitize($this->input->post("to_date", true)):"";
        
        
        
        $data =  $this->pool_model->getPoolTasksGeneralReport($parameters);
        
        // $parameters["nopagination"] = "yes";
        
        
        
        header('Content-Type: text/html; charset=utf-8');
        
        require_once(APPPATH . 'libraries/PHPExcel.php');
        
        $heading=array(lang("label_t_cat"), lang("label_t_ins_name"),   lang("label_t_est_name"), lang("label_t_license_no"), lang("label_task_request_datetime"),lang("label_t_due_date"), lang('label_task_grab_date'), lang('label_t_completed_date') , lang('label_task_status'));
        //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');
        
        //Create a new Object
        $objPHPExcel = new PHPExcel();
        
        
        
        
        $objPHPExcel->getActiveSheet()->setTitle("General Pool Report");
        
        
        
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
            
            
            $inspectors =  array();
            $inspectorName = "";
            $createdTime = "";
            $dueDate = "";
            $grabTime = "";
            $completedTime = "";
            $status = "";
            if(isset($value['inspectors']) && $value['inspectors']!= ""){
                $inspectors = explode(",", $value['inspectors']);
            }
            
            if(count($inspectors) > 0)
            {
                foreach($inspectors as $Ins)
                {
                    $insData = explode(":", $Ins);
                    if(isset( $insData[0]) && isset( $insData[1]))
                    {
                        $inspectorName.= ($inspectorName!= "")? ",".$insData[1]:$insData[1];
                    }
                }
            }
            $categoryName =  "";
            
            if($value['record_id'] > 0)
            {
                if($value["record_type"] == "operator_registration")
                {
                    $categoryName =  lang("hh_operator_task");
                }else {
                    $categoryName =  lang("hh_classification_task");
                }
            }
            else if($value['subvenu_verification_id'] > 0)
            {
                $categoryName =  lang("subvenue_verification");
            }
            else if($value['complaintId'] > 0)
            {
                $categoryName =  lang("complaint_task");
            }
            
            if($value["created_datetime"]!= "")
            {
                $createdTime =  date('Y-m-d h:i a', strtotime($value['created_datetime']));
            }
            
            if($value["due_date"]!= ""){
                $dueDate =  date('Y-m-d h:i a', strtotime($value['due_date']));
            }
            
            if($value["grab_time"]!= "" && $value["grab_time"] > 0)
            {
                $grabTime =   date('Y-m-d h:i a',$value["grab_time"]  );
            }
            
            if($value["completed_date"]!= ""){
                $completedTime=  date('Y-m-d h:i a', strtotime($value['completed_date']));
            }
            
            
            if ( $value["task_status"]=="waiting_for_audit" ) {
                $status =  lang('asked_for_more_info');
            }
            else if ($value['task_status'] == "on_way") {
                $status =  lang('label_t_on_way');
            } else if ($value['task_status'] == "notstarted") {
                $status =    lang('label_t_not_started');
            }else if ($value['task_status'] == "unfinished") {
                $status =  lang('label_t_incomplete');
            }
            else if ($value['task_status'] == "completed") {
                $status =  lang('label_task_completed');
            }
            
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$categoryName);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$inspectorName );
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$value["company_name"] );
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$value["license_info"] );
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$createdTime);
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$dueDate);
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$grabTime);
            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,$completedTime);
            $objPHPExcel->getActiveSheet()->setCellValue('I'.$row, $status);
          
            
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
        
        
        $objPHPExcel->getActiveSheet()->getStyle('A1:K'.$maxrow)->applyFromArray($styleArray);
        
        $objPHPExcel->getActiveSheet()->getStyle('A1:K1')->getFont()->setBold(true);
        //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);
        
        
        //Save as an Excel BIFF (xls) file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="IMS-General-Pool-Report-'.date("Y-m-d", time()).'.xls"');
        header('Cache-Control: max-age=0');
        
        $objWriter->save('php://output');
        exit();
    }
    
    
    
    
    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

