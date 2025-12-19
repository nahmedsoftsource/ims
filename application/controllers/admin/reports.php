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

class Reports extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public  function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'reports');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/report_model');
        $this->load->library("pagination");
        $this->load->helper("url");
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');
        $this->_admin_profile['admin_profile'] = $this->_admin_profile;

        $this->_group_id =  $this->_admin_profile["group_id"];

        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");
    }


    public function index()
    {
        $this->company();
    }

    function company()
    {
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        //$this->_data['data'] = $this->sql_model->get_table_colums('companies');

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/reports/company_report', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function company_report_details($id="")
    {
        if($id!="" && is_numeric($id))
        {

            $insCond = "";
            if($this->_admin_profile["role"] =="hos" && $this->_group_id)
            {
                $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id = ".$this->_group_id."";
            }else{
                $insCond = " WHERE group_id = ".$this->_group_id."";
            }

            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['data'] = $this->admin_model->getCompanyDetailById($id);
            $this->_data['classification'] = $this->sql_model->get_table_colums('hotel_classifications', 'classification', " WHERE establishmentID=".$id."", true);


            $this->_data["tasks"] =  $this->admin_model->filterTasks("general", array("group_id"=>$this->_group_id, "company"=>$id, "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"]));


            $parameters = array("company_id"=>$id,  "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "group_id"=>$this->_group_id);
            $this->_data['violations'] = $this->admin_model->getViolationHistoryListing($parameters);


            $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name', $insCond);
           // $this->_data['company_data'] = $this->sql_model->get_table_colums('companies');

            $this->_data['company_id'] = $id;


            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/reports/individual_company_report', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }
        else
        {
            echo "Access denied";
        }
    }



    function getCompaniesGeneralReport()
    {


       $this->_data["lang"] = "eng";
        $label = array("active_tasks"=>"Active Tasks", "completed_tasks"=>"Completed Tasks", "not_started"=>"Not Started Tasks", "closed_tasks"=>"Closed Tasks", "with_violation"=>"Tasks with violations", "without_vio"=>"Tasks without violations");
        if($this->session->userdata("site_lang") == "arabic"){
            $label = array("active_tasks"=>"المهام الجارية", "completed_tasks"=>"المهام المكتملة", "not_started"=>"المهام الغير مبتدئة", "closed_tasks"=>"المهام المغلقة",  "with_violation"=>"مهام تحتوي على مخالفات", "without_vio"=>"مهام بدون مخالفات");
            $this->_data["lang"] = "arb";
        }

        $this->_data["labels"] = $label;

        $companyID = (isset($_POST["companyID"]) && $_POST["companyID"]!="" && is_numeric($_POST["companyID"]))?$this->input->post("companyID", true):"";
        $this->_data["tasks"] = $this->admin_model->getGeneralTaskReport("", "company",  $this->_admin_profile["role"], $this->_admin_profile["admin_id"], $this->_group_id);
        $this->_data["company_task"] = $this->admin_model->getSuccessfullAndUnSuccessfulTasks($companyID, $this->_admin_profile["role"], $this->_admin_profile["admin_id"], $this->_group_id);

        $this->output($this->_data);

    }
    function inspector()
    {

        $insCond = "";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id = ".$this->_group_id."";
        }else{
            $insCond = " WHERE  group_id = ".$this->_group_id."";
        }

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] = $this->sql_model->get_table_colums('inspectors', "id, first_name", $insCond." order by first_name");

        //$this->_data["active_ins"]


        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/reports/inspector_report', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function inspector_report_details($id="")
    {

        if($id!="" && is_numeric($id))
        {
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);


            $insCond = "";
            if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
            {
                $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id = ".$this->_group_id."";
            }else{
                $insCond = " WHERE group_id = ".$this->_group_id."";
            }

            $this->_data['data'] = $this->admin_model->getInspectordetailById($id);
            $this->_data["tasks"] =  $this->admin_model->filterTasksInspectorReports("general", array("group_id"=>$this->_group_id, "inspector"=>$id, "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"]), 0, 10);


            $parameters = array("inspector_id"=>$id,  "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "group_id"=>$this->_group_id,  "start"=>0, "limit"=>10);
            $this->_data['violations'] = $this->admin_model->getViolationHistoryListingForIndividualInspector($parameters);

            $this->_data['inspector_id'] = $id;
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/reports/individual_inspector_report', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else{
            $this->load->view("admin/404");
        }

    }


    function filter_individual_inspector_report()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(isset($_POST["formdata"]) && $_POST["formdata"]!="")
            {
                $formdata = $this->input->post("formdata", true);

                parse_str($_POST['formdata'], $request);
                $parameters = array("inspector"=>$request["inspector_id"], "company"=>$request["company"], "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"]);
                if(isset($request["start_date"]) && validateDate($request["start_date"]) && isset( $request["end_date"]) && validateDate( $request["end_date"]))
                {
                    $parameters["date"]= customSanitize($request["start_date"]).",".customSanitize($request["end_date"]);
                }

                if(isset($request["task_status"]) && $request["task_status"]!="")
                {
                    $parameters["task_status"]=customSanitize($request["task_status"]);
                }
                $type = "general";
                if(isset($request["task_status"]) && $request["task_status"]=="completed")
                    $type = "completed";


                $this->_data["data"] =  $this->admin_model->filterTasksInspectorReports($type, $parameters, 0, 10);
                $this->load->view('admin/reports/individual_inspector_report_ajax', $this->_data);
            }else{
                echo "Access denied";
            }

        }else{
            echo "Access denied";
        }

    }

    function getInspectorsReport()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $inspectorID = (isset($_POST["inspectorID"]) && $_POST["inspectorID"]!="")?customSanitize($this->input->post("inspectorID", true)):"";
            if($inspectorID!=""){
                $inspectorID =  substr($inspectorID, 0, -1);
            }
            $start_date = (isset($_POST["start_date"]) && validateDate($_POST["start_date"]))?customSanitize($this->input->post("start_date", true)):"";
            $end_date = (isset($_POST["end_date"]) && validateDate($_POST["end_date"]))?customSanitize($this->input->post("end_date", true)):"";

            $parameters = array("inspectorID"=>$inspectorID, "start_date"=>$start_date, "end_date"=>$end_date);
            $this->_data["task_duration"] =  $this->report_model->getInsAndOnWayDuration($parameters, "task_duration");
            $this->_data["task_on_way"] =  $this->report_model->getInsAndOnWayDuration($parameters, "on_way_duration");
            $this->_data["completed_tasks"] =  $this->report_model->getInsCompletedTasksCount($parameters);

            $this->output($this->_data);
        }else{
            echo "Access denied";

        }


    }

    function getInspectorsReportGeneral()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $inspectorID = (isset($_POST["inspectorID"]) && $_POST["inspectorID"]!="")?customSanitize($this->input->post("inspectorID", true)):"";
            if($inspectorID!=""){
                $inspectorID =  substr($inspectorID, 0, -1);
            }
            $start_date = (isset($_POST["start_date"]) && validateDate($_POST["start_date"]))?customSanitize($this->input->post("start_date", true)):date('Y-m-d', strtotime('-1 Week'));
            $end_date = (isset($_POST["end_date"]) && validateDate($_POST["end_date"]))?customSanitize($this->input->post("end_date", true)):date("Y-m-d", time());


            $begin = new DateTime( $start_date );



            $end = new DateTime( $end_date );
            $end = $end->modify( '+1 day' );

            $interval = new DateInterval('P1D');
            $daterange = new DatePeriod($begin, $interval ,$end);

            foreach($daterange as $date){
                $date_range[] =  $date->format("Y-m-d");
            }
            $this->_data["date_range"] =  $date_range;

            $parameters = array("inspectorID"=>$inspectorID, "start_date"=>$start_date, "end_date"=>$end_date);
            $this->_data["task_duration"] =  $this->report_model->getInsAndOnWayDuration($parameters, "task_duration");
            $this->_data["task_on_way"] =  $this->report_model->getInsAndOnWayDuration($parameters, "on_way_duration");
            $this->_data["completed_tasks"] =  $this->report_model->getInsCompletedTasksCountUpdated($parameters);
            $this->_data["active_time"] =  $this->report_model->getInspectorActiveTime($parameters);


            $this->output($this->_data);
        }else{
            echo "Access denied";
        }
        // date('Y.m.d', strtotime('-1 Week'));



    }

    function filter_individual_company_report()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(isset($_POST["formdata"]) && $_POST["formdata"]!="")
            {
                $formdata = $this->input->post("formdata", true);

                parse_str($_POST['formdata'], $request);

                $request["inspector"]= (isset($request["inspector"]) && $request["inspector"]!="" && is_numeric($request["inspector"]))?$request["inspector"]:"";
                $request["company"]= (isset($request["company"]) && $request["company"]!="" && is_numeric($request["company"]))?$request["company"]:"";

                $parameters = array("inspector"=>$request["inspector"], "company"=>$request["company"], "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "group_id"=>$this->_group_id);
                if(isset($request["start_date"]) && validateDate($request["start_date"]) && isset( $request["end_date"]) && validateDate( $request["end_date"]))
                {
                    $parameters["date"]= customSanitize($request["start_date"]).",".customSanitize($request["end_date"]);
                }

                if(isset($request["task_status"]) && $request["task_status"]!="")
                {
                    $parameters["task_status"]= customSanitize($request["task_status"]);
                }
                $type = "general";
                if(isset($request["task_status"]) &&  $request["task_status"]=="completed")
                    $type = "completed";


                $parameters["group_id"] = $this->_group_id;


                $this->_data["data"] =  $this->admin_model->filterTasks($type, $parameters);
                $this->load->view('admin/reports/individual_company_report_ajax', $this->_data);
            }else{
                echo "Access denied";
            }


        }else{
            echo "Access denied";
        }


    }

    function filter_individual_inspector_vio_report()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $inspectorID = (isset($_POST["inspectorID"]) && $_POST["inspectorID"]!="" && is_numeric($_POST["inspectorID"]))?customSanitize($this->input->post("inspectorID", true)):"";
            $companyID = (isset($_POST["companyID"]) && $_POST["companyID"]!="" && is_numeric($_POST["companyID"]))?customSanitize($this->input->post("companyID", true)):"";
            $start_date = (isset($_POST["start_date"]) && $_POST["start_date"]!="" && validateDate($_POST["start_date"]))?customSanitize($this->input->post("start_date", true)):"";
            $end_date = (isset($_POST["end_date"]) && $_POST["end_date"]!="" && validateDate($_POST["end_date"]))?customSanitize($this->input->post("end_date", true)):"";

            $parameters = array("inspector_id"=>$inspectorID,  "company_id"=>$companyID, "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "group_id"=>$this->_group_id, "start_date"=>$start_date, "end_date"=>$end_date, "start"=>0, "limit"=>10);
            $this->_data['violations'] = $this->admin_model->getViolationHistoryListingForIndividualInspector($parameters);


            $this->load->view('admin/reports/individual_inspector_vio_report_ajax', $this->_data);

        }else{
            echo "Access denied";
        }

    }

    function getInspectorGeneralReport()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST"){
            $this->_data["lang"] = "eng";
            $label = array("active_ins"=>"Active Inspectors", "inactive_ins"=>"Inactive Inspectors",   "active_tasks"=>"Active Tasks", "completed_tasks"=>"Completed Tasks", "not_started"=>"Not Started Tasks", "closed_tasks"=>"Closed Tasks");
            if($this->session->userdata("site_lang") == "arabic"){
                $label = array("active_ins"=>"المفتشون الفعالون", "inactive_ins"=>"المفتشون الغير فعالين", "active_tasks"=>"المهام الجارية", "completed_tasks"=>"المهام المكتملة", "not_started"=>"المهام الغير مبتدئة", "closed_tasks"=>"المهام المغلقة");
                $this->_data["lang"] = "arb";
            }
            $this->_data["labels"] = $label;
             $inspectorID = (isset($_POST["inspectorID"]) && is_numeric($_POST["inspectorID"]))?$this->input->post("inspectorID", true):"";

            $start_date = (isset($_POST["start_date"]) && $_POST["start_date"]!="" && validateDate($_POST["start_date"]))?customSanitize($this->input->post("start_date", true)):"";
            $end_date = (isset($_POST["end_date"]) && $_POST["end_date"]!="" && validateDate($_POST["end_date"]))?customSanitize($this->input->post("end_date", true)):"";

            $parameters = array("id"=>$inspectorID, "role"=>$this->_admin_profile["role"], "hos_id"=>$this->_admin_profile["admin_id"], "start_date"=>$start_date, "end_date"=>$end_date, "group_id"=>$this->_group_id);

            $this->_data["hours"]= array();
            $this->_data["avg_time"]= array();
            $this->_data["avg_daily_active_inactive"]= array();
            $this->_data["task_report"] = array();
            $this->_data["categories"]= array();

            $this->_data["tasks"] = $this->report_model->getInspectorTasksCountByTaskStatus( $parameters);

            if($inspectorID!=""){
                $this->_data["categories"] = $this->report_model->getInspectorAssignedTasksByCategory($parameters);
                $this->_data["hours"] = $this->report_model->getInspectorActiveInActiveHours($parameters);
                $this->_data["avg_time"] = $this->report_model->getAvgTaskAndOnWayTime($parameters);
                $this->_data["avg_daily_active_inactive"] = $this->report_model->getInspectorDailyAverageActiveInActiveTime($parameters);
                $this->_data["task_report"] = $this->report_model->getinspectorTaskReport($parameters);
            }
            //$this->_data["avg_active_inactive"] = $this->report_model->getInspectorAvgActiveInActiveHours($parameters);

            $this->output($this->_data);
        }


    }
    function violation()
    {
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $parameters = array("role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"]);
        $this->_data['data'] = $this->admin_model->get_violation_history($parameters);
        //$this->_data['violations'] = $this->sql_model->get_table_colums('violations', 'id, violation_name');

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/reports/violation_report', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function filter_violation_report()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(isset($_POST["formdata"]))
            {
                $formdata = $this->input->post("formdata", true);

                parse_str($_POST['formdata'], $request);

                $request["role"] = $this->_admin_profile["role"];
                $request["admin_id"] = $this->_admin_profile["admin_id"];



                $this->_data['data'] = $this->admin_model->get_violation_history($request);
                $this->load->view('admin/reports/violation_report_ajax', $this->_data);
            }

        }else{
            echo "Access denied";
        }

    }

    function get_inspector_report_details()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $inspector_id = (isset($_POST["inspector_id"]) && is_numeric($_POST["inspector_id"]))?customSanitize($this->input->post('inspector_id')):"";

            if($inspector_id!="")
            {
                $columns = "`first_name`, `last_name` , `picture` , `email` , `contact_no` , `status` , `earned_ratings` ";
                $this->_data['data'] = $this->admin_model->get_table_colums('inspectors', $columns, ' where id='.$inspector_id.'', true);
                $this->_data['response'] =   "success";

            }else{
                $this->_data['response'] =   "error";
            }
            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }

    function get_company_report_details()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $company_id = (isset($_POST["company_id"]) && $_POST["company_id"]!="" && is_numeric($_POST["company_id"]))?$this->input->post('company_id'):"";
            $type = $this->input->post('type');
            $this->_data['type'] = $type;

            if($company_id!="")
            {
                if($type==1)
                {
                    $this->_data['violations']     = $this->admin_model->get_company_violations($company_id);

                }
                else if($type==2)
                {
                    $this->_data['inspections']     = $this->admin_model->get_total_company_inspections($company_id);

                }
                else if($type==3)
                {
                    $this->_data['successful_inspections']     = $this->admin_model->get_total_successfull_inspection($company_id);
                }
                else if($type==4)
                {
                    $this->_data['unsuccessful_inspections']     = $this->admin_model->get_total_unsuccessfull_inspection($company_id);
                }
                else
                {
                    $violation = $this->admin_model->get_company_violations($company_id);
                    $inspections = $this->admin_model->get_total_company_inspections($company_id);
                    $successful =  $this->admin_model->get_total_successfull_inspection($company_id);
                    $unsuccessful = $this->admin_model->get_total_unsuccessfull_inspection($company_id);
                    $this->_data['violation'] =  0;
                    $this->_data['inspections'] =  0;
                    $this->_data['successful'] =  0;
                    $this->_data['unsuccessful'] =  0;

                    if(is_array($violation) && count($violation))
                        $this->_data['violation'] =   count($violation);

                    if(is_array($inspections) && count($inspections))
                        $this->_data['inspections'] =  count($inspections);

                    if(is_array($successful) && count($successful))
                        $this->_data['successful'] =  count($successful);

                    if(is_array($unsuccessful) && count($unsuccessful))
                        $this->_data['unsuccessful'] =  count($unsuccessful);


                }

                $this->load->view('admin/reports/individual_company_detail', $this->_data);
            }else{
                echo "Access denied";
            }

        }else{
            echo "Access denied";
        }




      /*  $earned_points = $this->admin_model->get_inspector_ranking($id, true);
        $this->_data['earned_points']  = 0;
        if (is_array($earned_points) && isset($earned_points['total_earned_points'])) {
            $this->_data['earned_points'] = $earned_points['total_earned_points'];
        }
        $this->_data['assigned_groups'] =  $this->admin_model->get_inspector_assigned_groups($id);
        $this->_data['total_tasks']     = $this->sql_model->countRecord('tasks', 'id', " WHERE inspector_id=".$id."");
        $this->_data['completed_tasks']     = $this->sql_model->countRecord('tasks', 'id', " WHERE inspector_id=".$id." AND task_status = 'completed'" );

        $this->output($this->_data);*/
    }

    /*
     * IMS-36 task
     * */

    function summary_report()
    {


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        /*$insCond = "";
        if($this->_admin_profile["role"] =="hos")
        {
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]."";
        }*/

        $this->_data["checklist"] =  $this->admin_model->getQuestionerListByGroup(array("group_id"=>$this->_group_id));

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/reports/summary_report_view', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function getTaskGeneralSummary()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST") {
            $startDate = (isset($_POST["start_date"]) && validateDate($_POST["start_date"]))?$this->input->post("start_date", true):"";
            $endDate = (isset($_POST["end_date"]) && validateDate($_POST["end_date"]))?$this->input->post("end_date", true):"";
            $categoryID = (isset($_POST["categoryID"]) && $_POST["categoryID"])?$this->input->post("categoryID", true):"";
            $parameters = array("startDate"=>$startDate, "endDate"=>$endDate, "categoryID"=>$categoryID, "group_id"=>$this->_group_id);

            if($this->_admin_profile["role"] =="hos")
            {
                $parameters["hos_id"] = $this->_admin_profile["admin_id"];
            }
            $dstCatData = $this->admin_model->getDSTChecklist();
            $dstCategoryID= (isset($dstCatData["id"]) && $dstCatData["id"]!="")?$dstCatData["id"]:"";

            $parameters["dstCategoryID"]=$dstCategoryID;
            $data = $this->report_model->getSummaryReport($parameters);
            $data["dst_cat_data"]=$dstCatData;


            if(is_array($data) && count($data) >0 )
            {
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }else{
                $this->_data["response"] = "error";
            }
            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }

    /*
     * IMS-37
     * */
    function inspector_time_off()
    {


        $parameters = array();
        $condition = "";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $parameters["hos_id"] = $this->_admin_profile["admin_id"];
           $condition =  " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id = ".$this->_group_id."";
        }else{
            $condition = " WHERE group_id = ".$this->_group_id."";
        }

        $parameters["group_id"] =  $this->_group_id;
        $total_records = $this->report_model->getInspectorOffSummaryCount($parameters);
        $config = array();
        $config["base_url"] = base_url() . "admin/reports/inspector_time_off_ajax";
        $config["total_rows"] = $total_records;
        $config["per_page"] = 20;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;

        $this->_data["inspectorList"] = $this->sql_model->get_table_colums("inspectors", "id, first_name", $condition);

        $this->_data['data'] = $this->report_model->getInspectorOffSummary($parameters, $config["per_page"], $page);




        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/reports/inspector_off_time', $this->_data);
        $this->load->view('admin/footer', $this->_data);


    }

    function inspector_time_off_ajax()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $parameters = array("group_id"=>$this->_group_id);

            if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
            {
                $parameters["hos_id"] = $this->_admin_profile["admin_id"];
            }

            $parameters["inspectorID"] = (isset($_POST["inspectorID"]) && $_POST["inspectorID"]!="" && is_numeric($_POST["inspectorID"]))?$this->input->post("inspectorID", true):"";
            $parameters["inactive_from"] = (isset($_POST["inactive_from"]) && $_POST["inactive_from"]!="" && validateDate($_POST["inactive_from"]))?$this->input->post("inactive_from", true):"";
            $parameters["inactive_to"] = (isset($_POST["inactive_to"]) && $_POST["inactive_to"]!="" && is_numeric($_POST["inactive_to"]))?$this->input->post("inactive_to", true):"";

            $total_records = $this->report_model->getInspectorOffSummaryCount($parameters);
            $config = array();
            $config["base_url"] = base_url() . "admin/reports/inspector_time_off_ajax";
            $config["total_rows"] = $total_records;
            $config["per_page"] = 20;
            $config["uri_segment"] = 4;
            $this->pagination->initialize($config);
            $this->_data['links'] = $this->pagination->create_links();
            $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $this->_data["start_no"] =  ($page+1);
            $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
            $this->_data["total_no"] =$total_records;

            $this->_data['data'] = $this->report_model->getInspectorOffSummary($parameters, $config["per_page"], $page);
            $this->load->view('admin/reports/inspector_off_time_ajax', $this->_data);
        }else{
            echo "Access denied";
        }


    }

    function unvisited_est()
    {
        $parameters = array();
        $condition = "";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $parameters["hos_id"] = $this->_admin_profile["admin_id"];
        }

        $parameters["group_id"] =  $this->_group_id;
        $parameters["is_closed"] =  0;

         $total_records = $this->report_model->getUnVisitedEstRecordCount($parameters);

        $config = array();
        $config["base_url"] = base_url() . "admin/reports/unvisited_est_ajax";
        $config["total_rows"] = $total_records;
        $config["per_page"] = 20;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;


        $this->_data['data'] = $this->report_model->getUnVisitedEstRecord($parameters, $config["per_page"], $page);


        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/reports/unvisited_establishment_view', $this->_data);
        $this->load->view('admin/footer', $this->_data);


    }

    function unvisited_est_ajax()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $parameters = array();

            if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
            {
                $parameters["hos_id"] = $this->_admin_profile["admin_id"];
            }

            $parameters["group_id"] =  $this->_group_id;

            $parameters["activity_code"] =  (isset($_POST["activity_code"]) && $_POST["activity_code"]!="" && is_numeric($_POST["activity_code"]))?$this->input->post("activity_code", true):"";
            $parameters["from_date"] =  (isset($_POST["from_date"]) && validateDate($_POST["from_date"]))?$this->input->post("from_date", true):"";
            $parameters["to_date"] =  (isset($_POST["to_date"]) && validateDate($_POST["to_date"]))?$this->input->post("to_date", true):"";

            $includeClosed = (isset($_POST["include_closed"]) && $_POST["include_closed"]!="")?$this->input->post("include_closed", true):0;

            $parameters["is_closed"]= $includeClosed;

            $total_records = $this->report_model->getUnVisitedEstRecordCount($parameters);
            $config = array();
            $config["base_url"] = base_url() . "admin/reports/unvisited_est_ajax";
            $config["total_rows"] = $total_records;
            $config["per_page"] = 20;
            $config["uri_segment"] = 4;
            $this->pagination->initialize($config);
            $this->_data['links'] = $this->pagination->create_links();
            $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $this->_data["start_no"] =  ($page+1);
            $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
            $this->_data["total_no"] =$total_records;

            $this->_data['data'] = $this->report_model->getUnVisitedEstRecord($parameters, $config["per_page"], $page);
            $this->load->view('admin/reports/unvisited_establishment_view_ajax', $this->_data);
        }else{
            echo "Access denied";
        }


    }


    function dst_summary_report()
    {

        $categoryData = $this->sql_model->get_table_colums('company_types', "*", " WHERE is_dst_category=1", true);


        $this->_data['activity_codes'] = $this->sql_model->get_table_colums('activity_codes',"*", " WHERE ID < 18");
        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name'," order by first_name asc");
        $this->_data['classifications'] =  $this->admin_model->get_table_colums('hotel_classifications', " DISTINCT  classification" , " order by classification");

        if(isset($categoryData["id"]) && $categoryData["id"]!="")
        {
            $this->_data['classification_categories'] =  $this->admin_model->get_table_colums('classification_categories', "*", " where categoryID=".$categoryData["id"]."");
        }

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/reports/dst_summary_report_view', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }


    function getDstSummaryReport()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $this->load->model('admin/dst_model');

            $categoryData = $this->sql_model->get_table_colums('company_types', "*", " WHERE is_dst_category=1", true);
            $result = array("summary_pie"=>array(), "summary_bar"=>array());

            if(isset($categoryData["id"]) && $categoryData["id"]!="")
            {
                $listData = $this->sql_model->get_table_colums('questionnaire_list', "*", " WHERE category_id=".$categoryData["id"]."", true);

                $parameters = array("ListID"=>$listData["id"]);

                $parameters["activityCodeID"] =  (isset($_POST["activityCodeID"]) && $_POST["activityCodeID"]!="" && is_numeric($_POST["activityCodeID"]))?$this->input->post("activityCodeID", true):"";
                $parameters["classification"] =  (isset($_POST["classification"]) && $_POST["classification"]!="" )?customSanitize(trim($this->input->post("classification", true))):"";
                $parameters["companyID"] =  (isset($_POST["companyID"]) && $_POST["companyID"]!="" && is_numeric($_POST["companyID"]) )?customSanitize(trim($this->input->post("companyID", true))):"";
                $parameters["complete_result"] =  (isset($_POST["complete_result"]) && $_POST["complete_result"]!="" )?customSanitize(trim($this->input->post("complete_result", true))):"";
                $parameters["classificationCategoryID"] =  (isset($_POST["classificationCategoryID"]) && $_POST["classificationCategoryID"]!="" && is_numeric($_POST["classificationCategoryID"]) )?customSanitize(trim($this->input->post("classificationCategoryID", true))):"";
                $parameters["license_no"] =  (isset($_POST["license_no"]) && $_POST["license_no"]!="" && is_numeric($_POST["license_no"]) )?customSanitize(trim($this->input->post("license_no", true))):"";
                $parameters["start_date"] =  (isset($_POST["start_date"]) && $_POST["start_date"]!=""  )?customSanitize(trim($this->input->post("start_date", true))):"";
                $parameters["end_date"] =  (isset($_POST["end_date"]) && $_POST["end_date"]!=""  )?customSanitize(trim($this->input->post("end_date", true))):"";
                $parameters["reference_no"] =  (isset($_POST["reference_no"]) && $_POST["reference_no"]!=""  )?customSanitize(trim($this->input->post("reference_no", true))):"";
                $parameters["inspector"] =  (isset($_POST["inspector"]) && is_array($_POST["inspector"]) && count($_POST["inspector"]) > 0 )?$this->input->post("inspector", true):"";

                $sumamryBar = $this->dst_model->getDSTSummaryReport($parameters);
                $summaryPie = $this->dst_model->getDSTSummaryReportForPie($parameters);


                if(isset($sumamryBar) && is_array($sumamryBar) && count($sumamryBar) > 0)
                {
                    $result["summary_bar"]=$sumamryBar;
                }

                if(isset($summaryPie) && is_array($summaryPie) && count($summaryPie) > 0)
                {
                    $result["summary_pie"]=$summaryPie;
                }

            }




            if(isset($result) && is_array($result) && count($result) > 0)
            {
                $this->_data["response"]="success";
                $this->_data["data"]= $result;
            }
            else{
                $this->_data["response"]="error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }


    // ##################################Add Question#####################################################

   private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

