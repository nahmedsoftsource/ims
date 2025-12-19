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

class Violation extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'violation');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->library("pagination");
        $this->load->helper("url");
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_group_id =  $this->_admin_profile["group_id"];

        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");
    }


    function index()
    {
        $this->violationRecord();
    }

    function  violationRecord()
    {

        $insCond = "";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $this->_data["role"] = "hos";
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id= ".$this->_group_id."";
        }else{
            $insCond = " WHERE group_id = ".$this->_group_id."";
        }

        $parameters = array("role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "group_id"=>$this->_group_id);

        $total_records = $this->admin_model->getViolationHistoryListingCount($parameters);

        $config = array();
        $config["base_url"] = base_url() . "admin/violation/violationRecordAjax";
        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;

        $parameters["start"] = $page;
        $parameters["limit"] = $config["per_page"];



        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name', $insCond." order by first_name ASC");
        $this->_data["checklist"] =  $this->admin_model->getQuestionerListByGroup(array("group_id"=>$this->_group_id));


        $this->_data["data"] = $this->admin_model->getViolationHistoryListing($parameters);
        $this->_data['drivers'] = $this->sql_model->get_table_colums('freelance_drivers', 'id, fullName');


        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/violation/violation_listing_new', $this->_data);
        $this->load->view('admin/footer', $this->_data);


    }

    function  violationRecordAjax()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $company_id  = (isset($_POST["company_id"]) && is_numeric($_POST["company_id"]))?$this->input->post("company_id", true):"";
            $violationID = (isset($_POST["violationID"]) && is_numeric($_POST["violationID"]))?$this->input->post("violationID", true):"";
            $inspectorID = (isset($_POST["inspectorID"]) && is_numeric($_POST["inspectorID"]))?$this->input->post("inspectorID", true):"";
            $categoryID  = (isset($_POST["categoryID"]) && is_numeric($_POST["categoryID"]))?$this->input->post("categoryID", true):"";
            $start_date  = (isset($_POST["start_date"]) && validateDate($_POST["start_date"]))?customSanitize($this->input->post("start_date", true)):"";
            $end_date    = (isset($_POST["end_date"]) && validateDate($_POST["end_date"]))?customSanitize($this->input->post("end_date", true)):"";



            $parameters  = array("role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "company_id"=>$company_id, "violationID"=>$violationID, "inspector_id"=>$inspectorID, "category_id"=>$categoryID , "start_date"=>$start_date, "end_date"=>$end_date, "group_id"=>$this->_group_id);

            if(isset($_POST["freelance_driver_chk"]))
            {
                $parameters["freelance_driver_chk"] =  1;
                $this->_data["freelance_driver_chk"] = 1;

                if(isset($_POST["driverID"]) && $_POST["driverID"]!="" && is_numeric($_POST["driverID"]))
                {
                    $parameters["driverID"] =  $this->input->post("driverID", true);
                }
            }

            $total_records = $this->admin_model->getViolationHistoryListingCount($parameters);
            $config = array();
            $config["base_url"] = base_url() . "admin/violation/violationRecordAjax";
            $config["total_rows"] = $total_records;
            $config["per_page"] = PER_PAGE;
            $config["uri_segment"] = 4;
            $this->pagination->initialize($config);
            $this->_data['links'] = $this->pagination->create_links();
            $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;


            $this->_data["start_no"] =  ($page+1);
            $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
            $this->_data["total_no"] =$total_records;


            $parameters["start"] = $page;
            $parameters["limit"] = $config["per_page"];


            $this->_data["data"] = $this->admin_model->getViolationHistoryListing($parameters);
            $this->load->view('admin/violation/violation_listing_new_ajax_listing', $this->_data);
        }else{
            echo "Access denied";
        }

    }

    function getViolationDetailsFromVMS()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
            $type = (isset($_POST["type"]) && $_POST["type"]!="")?$this->input->post("type", true):"";
            $column = "id";
            if($type=="result"){
                $column = "result_id";
            }

            if($id!="" && is_numeric($id))
            {
                $data = $this->sql_model->get_table_colums("violation_history", "*", " WHERE ".$column." = ".$id."", true);
                if(is_array($data) && count($data)>0)
                {
                    $this->_data["response"] = "success";
                    $this->_data["data"] =  $data;
                }else{
                    $this->_data["response"] = "error";
                }

            }else{
                $this->_data["response"] = "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }
    }

    function  violation_warning()
    {
        $this->load->view("admin/404");
        /*$this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $data = array();
        $parameters = array( "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"]);

        $violations = $this->admin_model->getViolationHistoryListing($parameters);
        $warnings = $this->admin_model->getWarnings();

        if (is_array($violations) && count($violations) > 0) {
            foreach ($violations as $violation) {
                $violation['type'] = 'violation';
                $data[] = $violation;
            }
        }

        if (is_array($warnings) && count($warnings) > 0) {
            foreach ($warnings as $warning) {
                $warning['type'] = 'warning';
                $data[] = $warning;
            }
        }
        $this->_data['data'] = $data;
        //$this->_data['companies'] = $this->sql_model->get_table_colums('companies', 'id, company_name');
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/violation/warning_violation_listing_new', $this->_data);
        $this->load->view('admin/footer', $this->_data);*/

    }

    function manage_violation()
    {

        if(is_granted())
        {
            $config = array();
            $config["base_url"] = base_url() . "admin/violation/manage_violation/" ;
            $total_records = $this->sql_model->countRecord('violations', 'id');
            $config["total_rows"] = $total_records;
            $config["per_page"] = PER_PAGE;
            $config["uri_segment"] = 4;
            $this->pagination->initialize($config);
            $this->_data['links'] = $this->pagination->create_links();
            $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['data'] = $this->admin_model->getViolationListing($config["per_page"], $page);
            //$this->_data['companies'] = $this->sql_model->get_table_colums('companies', 'id, company_name');

            $this->_data["start_no"] =  ($page+1);
            $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
            $this->_data["total_no"] =$total_records;

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/violation/violation_listing', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }else{
            $this->load->view("admin/404");
        }


    }

    function filter_violation_by_company()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $company_id = (isset($_POST["company_id"]) && $_POST["company_id"]!="" && is_numeric($_POST["company_id"]))?$this->input->post('company_id'):"";

                $parameters = array("company_id"=>$company_id, "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"]);
                $total_records = $this->admin_model->getViolationHistoryListingCount($parameters);

                $config = array();
                $config["base_url"] = base_url() . "admin/violation/violationRecordAjax";
                $config["total_rows"] = $total_records;
                $config["per_page"] = PER_PAGE;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();
                $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;

                $parameters["start"] = $page;
                $parameters["limit"] = $config["per_page"];


                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;



                $this->_data['data'] = $this->admin_model->getViolationHistoryListing($parameters);
                $this->load->view("admin/violation/violation_listing_new_ajax_listing", $this->_data);
            }else{
                $this->load->view("admin/404");
            }
        }else{
            echo "Access denied";
        }

    }

    function getViolationAttachedMedia()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $result_id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
            if($result_id!="")
            {
                $data = $this->admin_model->getResultMedia($result_id);

                if(is_array($data) && count($data)>0)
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
            echo "Access denied";
        }


    }
    function result($list_id = '', $task_id = '')
    {

       if(is_numeric ($list_id) &&  is_numeric ($task_id) )
       {

           $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

           $data = $this->admin_model->get_list_questions($list_id, $task_id);

           $classification_flag="";
           $selectedPage ="admin/questions/violation_list_result_questions";
           if(isset($data["is_classification_list"]) && $data["is_classification_list"]=="yes")
           {
               $selectedPage = "admin/questions/violation_list_classification_result_questions";
               $classification_flag=$data["is_classification_list"];
               $this->_data["is_classification_list"]="yes";
               unset($data["is_classification_list"]);

               $this->_data["classification_categories"] = $this->sql_model->get_table_colums("classification_categories");

           }
           $this->_data['data'] =$data;

           $result= array();
           if($classification_flag=="yes")
           {
               foreach ($this->_data['data'] as $question)
               {
                   if(isset($question["classification_category_id"]) && is_numeric($question["classification_category_id"]) && $question["classification_category_id"] >0)
                   {
                       $result[$question["classification_category_id"]][] = $question;
                   }
               }
               $this->_data['data']= $result;
           }


           $this->_data['list_data'] = $this->admin_model->get_details_by_id('questionnaire_list', $list_id);


           $this->load->view('admin/header', $this->_data);
           $this->load->view($selectedPage, $this->_data);
           $this->load->view('admin/footer', $this->_data);
       }
        else
        {
            $this->load->view('admin/404', $this->_data);
        }


    }
    function evidence($result_id='')
    {
        if($result_id!="" && is_numeric($result_id))
        {
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['data'] = $this->admin_model->getResultMedia($result_id);

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/violation/evidance', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
        else{
            $this->load->view('admin/404', $this->_data);
        }
    }


    function  add_violation()
    {
        $this->load->view('admin/404', $this->_data);
        /*$this->_data['msg'] = "";
        $this->_data['response'] = "";


        if(isset($_POST['violation_code']) && isset($_POST['violation_name'])) {
            if ($_POST['violation_code'] == "" || $_POST['violation_name'] == "") {
                $this->_data['msg'] = "Mandatory fields are missing";
                $this->_data['response'] = "error";
                $this->_data['data'] = $_POST;
            } else {

                if ($this->sql_model->insertRecord('violations', $_POST)) {

                    $this->_data['msg'] = "Violation '".$_POST['violation_name']."' added successfully";
                    $this->_data['response'] = "success";

                    $this->session->set_flashdata("success", "Violation  '".$_POST['violation_name']."' added successfully");
                    redirect("/admin/violation/add_violation");
                } else {
                    $this->_data['msg'] = "There is something wrong, try again";
                    $this->_data['response'] = "error";
                }
              }
        }

        $this->_data['tab'] = "inspector";

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/violation/add_violation', $this->_data);
        $this->load->view('admin/footer', $this->_data);*/
    }

    function  edit_violation($id='')
    {
        $this->load->view('admin/404', $this->_data);

       /* $this->_data['msg'] = "";
        $this->_data['response'] = "";


        if(isset($_POST['violation_name']) && isset($_POST['violation_code'])) {
            if ($_POST['violation_name'] == "" | $_POST['violation_code'] == "") {
                $this->_data['msg'] = "Mandatory fields are missing";
                $this->_data['response'] = "error";
            } else {

                $id = $_POST['id'];
                unset($_POST['id']);

                if ($this->sql_model->updateRecord('violations', $_POST, array('id'=>$id))) {

                    $this->_data['msg'] = "Violation '".$_POST['violation_name']."' record updated successfully";
                    $this->_data['response'] = "success";

                    $this->session->set_flashdata("success", "Inspector '".$_POST['violation_name']."' updated successfully");
                    redirect("/admin/violation/edit_violation/".$id);
                } else {
                    $this->_data['msg'] = "There is something wrong, try again";
                    $this->_data['response'] = "error";
                }
              }
        }



        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['id'] =  $id;
        $this->_data['data'] =  $this->admin_model->get_details_by_id('violations', $id);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/violation/edit_violation', $this->_data);
        $this->load->view('admin/footer', $this->_data);*/
    }

    function get_inspector_record()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
            // $id = $this->input->post('id');
            if($id!="")
            {
                $data = $this->sql_model->get_table_colums('inspectors', '*', ' WHERE id=' . $id . '', true);
                if (is_array($data) && count($data) > 0) {
                    $this->_data['response'] = "success";
                    $this->_data['data'] = $data;
                } else {
                    $this->_data['response'] = "error";
                }

            }else{
                $this->_data['response'] = "error";
            }
            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }

    function get_company_record()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
            //$id = $this->input->post('id');
            if($id!="")
            {
                $data = $this->sql_model->get_table_colums('companies', '*', ' WHERE id=' . $id . '', true);
                if (is_array($data) && count($data) > 0) {
                    $this->_data['response'] = "success";
                    $this->_data['data'] = $data;
                } else {
                    $this->_data['response'] = "error";
                }
            }else{
                $this->_data['response'] = "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }


    function searchViolationByName()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $query = (isset($_POST["query"]) && $_POST["query"]!="")?$this->input->post('query', true):"";
            $data=  $this->admin_model->searchViolationBYNameOrCode(array("query"=>$query, "site_lang"=>$this->_data['site_lang']));
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }
            else
            {
                $this->_data["response"] = "error";
            }


            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }


    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

