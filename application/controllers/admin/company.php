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

class Company extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;
    
    public  function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'company');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/freezone_model');
        $this->load->model('admin/vms_model');
        
        $this->load->library("pagination");
        $this->load->library("functions");
        $this->load->helper("url");
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');
        
        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        
        $this->_group_id =  $this->_admin_profile["group_id"];
        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");
    }
    
    
    function index()
    {
        $this->companyListing();
    }
    
    
    function  companyListing()
    {
        
        if(is_granted())
        {
            $total_records =$this->sql_model->countRecord("companies", "id", " WHERE is_closed=0");
            $config = array();
            $config["base_url"] = base_url() . "admin/company/companyListingAjax";
            $config["total_rows"] = $total_records;
            $config["per_page"] = 20;
            $config["uri_segment"] = 4;
            $this->pagination->initialize($config);
            $this->_data['links'] = $this->pagination->create_links();
            $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
            
            $parameters = array("is_closed"=>0);
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['data'] = $this->admin_model->getCompanies($parameters, $config["per_page"], $page);
            
            
            $this->_data["start_no"] =  ($page+1);
            $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
            $this->_data["total_no"] =$total_records;
            
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/company/company_listing', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }else{
            $this->load->view("admin/404");
        }
        
    }
    
    
    
    function  companyListingAjax()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $license_no = (isset($_POST["license_no"]) && $_POST["license_no"]!="")?$this->convert(trim(customSanitize($this->input->post("license_no", true)))):"";
                $title = (isset($_POST["name"]) && $_POST["name"]!="")?customSanitize(trim($this->input->post("name", true))):"";
                $address = (isset($_POST["address"]) && $_POST["address"]!="")?customSanitize(trim($this->input->post("address", true)) ):"";
                $activity_code = (isset($_POST["activity_code"]) && $_POST["activity_code"]!="" && is_numeric($_POST["activity_code"]))?$this->input->post("activity_code", true):"";
                $includeClosed = (isset($_POST["include_closed"]) && $_POST["include_closed"]!="" && $_POST["include_closed"]==1)?$this->input->post("include_closed", true):0;
                
                if($license_no!="" && !is_numeric($license_no))
                {
                    $license_no="";
                }
                $parameters = array("license_no"=>$license_no, "name"=>$title, "address"=>$address, "activity_code"=>$activity_code, "is_closed"=>$includeClosed);
                
                $total_records = $this->admin_model->getCompaniesCount($parameters);
                
                $config = array();
                $config["base_url"] = base_url() . "admin/company/companyListingAjax";
                $config["total_rows"] = $total_records;
                $config["per_page"] = 20;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();
                $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                
                
                $this->_data['data'] = $this->admin_model->getCompanies($parameters, $config["per_page"], $page);
                
                
                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;
                
                $this->load->view("admin/company/company_listing_ajax_listing", $this->_data);
                
            }else{
                $this->load->view("admin/404");
            }
        }else{
            echo "Access denied";
        }
        
        
        
    }
    
    function getFilteredCompanies()
    {
        
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $parameters = array();
                
                parse_str(str_replace(";", "", $_POST['formdata']), $parameters);
                
                $license_no = (isset($parameters["license_no"]) && $parameters["license_no"]!="")?$this->convert($parameters["license_no"]):"";
                $title = (isset($parameters['name']) && $parameters['name']!="")?$parameters['name']:"";
                $address = (isset($parameters['address']) && $parameters['address']!="")?$parameters['address']:"";
                
                
                
                $subq = "";
                if ($license_no != "") {
                    $subq .= " license_info like '%" . $license_no . "%'";
                }
                if ($title != "") {
                    if ($subq != "") {
                        $subq .= " AND ( company_name like '%" . $title . "%'  OR company_name_arabic like '%".$title."%') " ;
                    } else {
                        $subq .= "  company_name like '%" . $title . "%'";
                    }
                }
                
                if ($address != "") {
                    if ($subq != "") {
                        $subq .= " AND address like '%" . $address . "%'";
                    } else {
                        $subq .= "  address like '%" . $address . "%'";
                    }
                }
                
                if ($subq != "") {
                    $subq = " WHERE (" . $subq . ")";
                }
                
                $total_records =$this->sql_model->countRecord('companies', 'id', $subq);
                
                $config = array();
                $config["base_url"] = base_url() . "admin/company/companyListingAjax";
                $config["total_rows"] = $total_records;
                $config["per_page"] = 20;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();
                $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                
                
                
                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;
                
                
                $this->_data['data'] = $this->admin_model->getCompanies($parameters, $config["per_page"], $page);
                
                //$this->_data["data"] = $this->admin_model->searchCompaniesByMultipleParameters($license_no, $title, $address,  $config["per_page"] , $page);
                $this->load->view("admin/company/company_listing_ajax_listing", $this->_data);
            }else{
                $this->load->view("admin/404");
            }
        }else{
            echo "Access denied";
        }
        
    }
    
    
    function listing()
    {
        $this->load->view("admin/404");
        
        /*$config = array();
         $config["base_url"] = base_url() . "admin/company/listing";
         $config["total_rows"] = $this->sql_model->countRecord('companies', 'id');
         $config["per_page"] = 20;
         $config["uri_segment"] = 4;
         $this->pagination->initialize($config);
         $this->_data['links'] = $this->pagination->create_links();
         $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
         
         $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
         $this->_data['data'] = $this->admin_model->getCompanies(array(), $config["per_page"], $page);
         $this->_data['categories'] = $this->sql_model->get_table_colums('company_types');
         
         $this->load->view('admin/header', $this->_data);
         $this->load->view('admin/company/company_listing_manager', $this->_data);
         $this->load->view('admin/footer', $this->_data);*/
    }
    
    function company_details($id='', $is_report='')
    {
        $this->load->view("admin/404");
        
        /* if($id!="" && is_numeric($id))
         {
         $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
         $this->_data['data'] = $this->admin_model->geCompanyInfo($id);
         $this->_data['tasks'] = $this->admin_model->get_task_list(false, 'notstarted', '', " AND t.company_id=".$id."");
         $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name');
         
         
         $this->_data['company_id'] = $id;
         $this->_data['is_report'] = $is_report;
         
         
         $this->load->view('admin/header', $this->_data);
         $this->load->view('admin/company/individual_company_detail', $this->_data);
         $this->load->view('admin/footer', $this->_data);
         
         }
         else
         {
         echo "Access denied";
         }*/
        
        
    }
    
    function filter_individual_company()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $type = (isset($_POST["type"]) && $_POST["type"]!="")?$this->input->post('type', true):"";
            $company_id = (isset($_POST["company_id"]) && $_POST["company_id"]!="" && is_numeric($_POST["company_id"]))?$this->input->post('company_id'):"";
            if($type!="" && $company_id!="")
            {
                $this->_data['data'] = $this->admin_model->get_task_list(false, $type, '', " AND t.company_id=" . $company_id . "");
                $this->load->view('admin/company/company_filter_listing_ajax', $this->_data);
            }else{
                echo "No record found";
            }
            
        }else{
            echo "Access denied";
        }
        
        
    }
    function filter_individual_company_by_result()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $status = (isset($_POST["status"]) && $_POST["status"]!="")?$this->input->post('status', true):"";
            $company_id = (isset($_POST["company_id"]) && $_POST["company_id"]!="" && is_numeric($_POST["company_id"]))?$this->input->post('company_id', true):"";
            $inspector_id = (isset($_POST["inspector_id"]) && $_POST["inspector_id"]!="" && is_numeric($_POST["inspector_id"]))?$this->input->post('inspector_id', true):"";
            
            $this->_data['data'] = $this->admin_model->get_task_list_by_status('completed', $status, '',  $company_id, '', '', $inspector_id);
            
            
            $this->load->view('admin/company/company_filter_listing_ajax', $this->_data);
        }else{
            echo "Access denied";
        }
        
        
    }
    function filter_individual_company_by_result_by_date()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $status = (isset($_POST["status"]) && $_POST["status"]!="")?$this->input->post('status', true):"";
            
            $company_id = (isset($_POST["company_id"]) && $_POST["company_id"]!="" && is_numeric($_POST["company_id"]))?$this->input->post('company_id', true):"";
            $start_date = (isset($_POST["start_date"]) && $_POST["start_date"]!="")?$this->input->post('start_date', true):"";
            $end_date =(isset($_POST["end_date"]) && $_POST["end_date"]!="")? $this->input->post('end_date'):"";
            
            $this->_data['data'] = $this->admin_model->get_task_list_by_status('completed', $status, '',  $company_id, $start_date, $end_date);
            
            
            $this->load->view('admin/company/company_filter_listing_ajax', $this->_data);
        }else{
            echo "Access denied";
        }
        
        
    }
    
    function filter_company()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $type = (isset($_POST["type"]) && $_POST["type"]!="")?$this->input->post('type', true):"";
            $category_id = (isset($_POST["category"]) && $_POST["category"]!="")?$this->input->post('category', true):"";
            $this->_data['type'] = $type;
            
            if($category_id=='all')
                $category_id = "";
                
                $this->_data['data']  = $this->admin_model->getCompaniesFilter($category_id, $type);
                
                $this->load->view('admin/company/company_filters_ajax', $this->_data);
                
        }else{
            echo "Access denied";
        }
        
    }
    function  add_company()
    {
        $this->load->view("admin/404");
        /*
         $this->_data['msg'] = "";
         $this->_data['response'] = "";
         
         
         if ($this->input->post("license_info", true) && $this->input->post("company_name")) {
         
         
         
         if ( $this->input->post("license_info", true) == "" || $this->input->post("company_name") =="" || $this->input->post("address")=="") {
         $this->_data['msg'] = "Mandatory fields are missing";
         $this->_data['response'] = "error";
         $this->_data['data'] = $_POST;
         } else {
         
         $activityCodes = array();
         if($this->input->post("activity_code", true)){
         $activityCodes = $_POST["activity_code"];
         }
         
         
         
         //unset($_POST['emirate_id']);
         
         
         $fieldArray = array('company_name' => $this->input->post("company_name", true), 'company_name_arabic' => $this->input->post("company_name_arabic", true), 'license_info' =>$this->input->post("license_info", true), 'license_issue_date' => $this->input->post("license_issue_date", true), 'license_expire_date'=> $this->input->post("license_expire_date", true),'address'=>$this->input->post("address", true),
         'landline'=>$this->input->post("landline", true), 'phone_no'=>$this->input->post("phone_no", true), 'email_address'=>$this->input->post("email_address", true), 'latitude'=>$this->input->post("latitude", true), 'longitude'=>$this->input->post("longitude", true),
         'created_date'=>date("Y-m-d H:i:s", time()));
         
         $companyID = $this->sql_model->insertRecord('companies', $fieldArray);
         if ($companyID) {
         
         if(is_array($activityCodes) && count($activityCodes)>0)
         {
         foreach($activityCodes as $code)
         {
         $this->sql_model->insertRecord('company_activity_code', array("company_id"=>$companyID, "activity_id"=>$code));
         }
         }
         $this->_data['msg'] = "Company added successfully";
         $this->_data['response'] = "success";
         
         $this->session->set_flashdata("success", "Company added successfully");
         redirect("/admin/company/add_company");
         } else {
         $this->_data['msg'] = "There is something wrong, try again";
         $this->_data['response'] = "error";
         }
         }
         }
         
         $this->_data["csrf"] = array(
         'name' => $this->security->get_csrf_token_name(),
         'hash' => $this->security->get_csrf_hash()
         );
         
         $this->_data['activity_codes'] = $this->sql_model->get_table_colums('activity_codes');
         $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
         
         $this->load->view('admin/header', $this->_data);
         $this->load->view('admin/company/add_company', $this->_data);
         $this->load->view('admin/footer', $this->_data);
         */
    }
    
    function  edit_company($id='')
    {
        
        
        if($id!="" && is_numeric($id))
        {
            $this->_data['msg'] = "";
            $this->_data['response'] = "";
            
            
            if ($this->input->post("company_name") && $this->input->post("id", true) && is_numeric($this->input->post("id", true)))
            {
                
                if ( $this->input->post("id")=="" ||  $this->input->post("company_name") =="" || $this->input->post("address")=="")  {
                    $this->_data['msg'] = "Mandatory fields are missing";
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;
                }
                else {
                    
                    
                    
                    // unset($_POST['emirate_id']);
                    $id = $this->input->post("id", true);
                    $comapnyInfo  =  $this->sql_model->get_table_colums('companies', "establishment_type, alternativeNumber", " WHERE id=".$id."", true);
                    
                    if(isset($comapnyInfo["establishment_type"]) && ($comapnyInfo["establishment_type"] == "Unlicensed" || $comapnyInfo["establishment_type"] == "free_zone" ) &&  $comapnyInfo["alternativeNumber"]!= "")
                    {
                        $activityCodes = array();
                        if($this->input->post("activity_code", true)){
                            $activityCodes = $_POST["activity_code"];
                        }
                        
                        $fieldArray = array();
                        $fieldArray["company_name"] = $this->input->post("company_name", true);
                        $fieldArray["company_name_arabic"] = $this->input->post("company_name_arabic", true);
                        $fieldArray["address"] = $this->input->post("address", true);
                        $fieldArray["phone_no"] = $this->input->post("phone_no", true);
                        $fieldArray["email_address"] = $this->input->post("email_address", true);
                        $fieldArray["latitude"] = $this->input->post("latitude", true);
                        $fieldArray["longitude"] = $this->input->post("longitude", true);
                        $fieldArray["longitude"] = $this->input->post("longitude", true);
                        
                        if($comapnyInfo["establishment_type"] == "free_zone")
                        {
                            
                            $license_info = (isset($_POST["license_info"]) && $_POST["license_info"]!= "")?$this->input->post("license_info", true):"";
                            $license_issue_date = (isset($_POST["license_issue_date"]) && $_POST["license_issue_date"]!= "")?$this->input->post("license_issue_date", true):"";
                            $license_expire_date= (isset($_POST["license_expire_date"]) && $_POST["license_expire_date"]!= "")?$this->input->post("license_expire_date", true):"";
                            $zone_id= (isset($_POST["zone_id"]) && $_POST["zone_id"]!= "" && is_numeric($_POST["zone_id"]))?$this->input->post("zone_id", true):"";
                            if($license_info!= "")
                            {
                                $fieldArray["license_info"] = $license_info;
                            }
                            
                            if($license_issue_date!= "")
                            {
                                $fieldArray["license_issue_date"] = $license_issue_date;
                            }
                            if($license_expire_date!= "")
                            {
                                $fieldArray["license_expire_date"] = $license_expire_date;
                            }
                            
                            if($zone_id!="" )
                            {
                                $fieldArray["zone_id"] = $zone_id;
                            }
                        }
                        
                        
                        
                        
                        
                        if ($this->sql_model->updateRecord('companies', $fieldArray, array('id'=>$id))) {
                            
                            $this->sql_model->deleteRecord("company_activity_code", array("company_id"=>$id));
                            foreach($activityCodes as $code)
                            {
                                $this->sql_model->insertRecord('company_activity_code', array("company_id"=>$id, "activity_id"=>$code));
                            }
                            
                            
                            
                            $companyData =  $this->sql_model->get_table_colums('companies', "*", " WHERE id=".$id, true);
                            
                            $companyData["activity_list"] = $this->admin_model->getCompanyActivityCodeListById($id);
                            
                            
                            
                            $response  =  $this->vms_model->InsertUpdateEstablishmentDetails($companyData);
                            
                            
                            
                            if(isset($response["response"]) && $response["response"]!= "" )
                            {
                                if($response["response"] == "success")
                                {
                                    $this->sql_model->updateRecord('companies', array("alternativeNumber"=>$response["AlternativeNumber"]), array('id'=>$id));
                                    $this->_data['response'] = "success";
                                    $this->session->set_flashdata("success", "Company record updated successfully");
                                    $this->_data['msg'] = "Company record updated successfully";
                                    redirect("/admin/company/edit_company/".$id);
                                }else
                                {
                                    $this->_data['response'] = "error";
                                    $this->_data['msg'] = $response["description"];
                                }
                                
                            }
                            
                            
                            
                            
                            
                        } else {
                            $this->_data['msg'] = "There is something wrong, try again";
                            $this->_data['response'] = "error";
                        }
                        
                    }else {
                        
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = "No VMS NonLicRefNumber found";
                    }
                    
                    
                    
                }
            }
            
            $this->_data['id'] = $id;
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            
            $this->_data['data'] =  $this->admin_model->get_details_by_id('companies', $id);
            
            
            $this->_data['activity_codes'] = $this->sql_model->get_table_colums('activity_codes');
            
            $this->_data['freezone_zones'] = $this->sql_model->get_table_colums('freezone_zones');
            
            $selectedComActCodes = array();
            $companyActCodes =  $this->sql_model->get_table_colums('company_activity_code', "activity_id", " WHERE company_id=".$id);
            if(is_array($companyActCodes) && count($companyActCodes)>0)
            {
                foreach($companyActCodes as $actCode)
                {
                    $selectedComActCodes[] =  $actCode["activity_id"];
                }
                
            }
            $this->_data["selected_ac"] = $selectedComActCodes;
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/company/edit_company', $this->_data);
            $this->load->view('admin/footer', $this->_data);
            
        }
        else
        {
            echo "Access denied";
        }
        
    }
    
    function getAreasByEmirateId()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $emirate_id = (isset($_POST["emirate_id"]) && $_POST["emirate_id"]!="" && is_numeric($_POST["emirate_id"]))?$this->security->xss_clean($this->input->post('emirate_id', true)):"";
            
            if($emirate_id!="")
            {
                $data = $this->sql_model->get_table_colums('areas', "*", " WHERE emirate_id=".$emirate_id."" );
                
                if(is_array($data) && count($data)>0)
                {
                    $this->_data['data'] =  $data;
                    $this->_data['response'] = "success";
                }
                else
                {
                    $this->_data['response'] = 'error';
                }
            }
            else{
                $this->_data['response'] = 'error';
            }
            
            $this->output($this->_data);
            
        }else
        {
            echo "Access denied";
        }
        
        
    }
    
    /** Emirate Section*/
    function emirate()
    {
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] = $this->sql_model->get_table_colums('emirates');
        
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/company/emirate_listing', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }
    
    
    
    /*Area section  */
    function area()
    {
        
        $config = array();
        $config["base_url"] = base_url() . "admin/company/area";
        $config["total_rows"] = $this->sql_model->countRecord('areas', 'id');
        $config["per_page"] = 20;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
        
        
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] = $this->admin_model->get_area_record($config["per_page"], $page);
        
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/company/area_listing', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }
    
    function  add_area()
    {
        
        $this->_data['msg'] = "";
        $this->_data['response'] = "";
        
        
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            
            if(isset($_POST['area_name']) && isset($_POST['area_name_arabic'])) {
                if ( $_POST['area_name'] == ""  || trim(strip_tags( $_POST['area_name']))=="" || $_POST['area_name_arabic'] == "" || trim(strip_tags( $_POST['area_name_arabic']))=="") {
                    $this->_data['msg'] = "Mandatory fields are missing or invalid input";
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;
                } else {
                    
                    
                    $area_name= (isset($_POST["area_name"]) && $_POST["area_name"]!="")?customSanitize($this->input->post("area_name", true), true, 254):"";
                    $area_name_arabic= (isset($_POST["area_name_arabic"]) && $_POST["area_name_arabic"]!="")?customSanitize($this->input->post("area_name_arabic", true)):"";
                    
                    if($area_name!="" && $area_name_arabic!="")
                    {
                        if ($this->sql_model->insertRecord('areas', array("area_name"=>$area_name, "area_name_arabic"=>$area_name_arabic ))) {
                            
                            $this->_data['msg'] = "Area added successfully";
                            $this->_data['response'] = "success";
                            
                            $this->session->set_flashdata("success", "Area added successfully");
                            redirect("/admin/company/add_area");
                        } else {
                            $this->_data['msg'] = "There is something wrong, try again";
                            $this->_data['response'] = "error";
                        }
                        
                    }else
                    {
                        $this->_data['msg'] = "Mandatory fields are missing or invalid input";
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    }
                    
                }
            }
            
        }
        
        $this->_data['emirates'] = $this->sql_model->get_table_colums('emirates');
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/company/add_area', $this->_data);
        $this->load->view('admin/footer', $this->_data);
        
    }
    
    function  add_new_area()
    {
        $this->load->view("admin/404");
        /*
         $area = $this->input->post('area_name', true);
         $emirate = $this->sql_model->get_table_colums('emirates', '*', " WHERE emirate_name='Dubai'", true);
         
         $area_id = $this->sql_model->insertRecord('areas', array('emirate_id'=>$emirate['id'], 'area_name'=>$area));
         
         if ($area_id) {
         $this->_data['response'] = "success";
         $this->_data['area_id'] = $area_id;
         } else {
         $this->_data['response'] = "error";
         }
         
         $this->output($this->_data);*/
    }
    
    function  add_new_category()
    {
        /*
         $type_name = $this->input->post('type_name');
         $type_id  = $this->sql_model->insertRecord('company_types', array( 'type_name'=>$type_name));
         
         if ($type_id) {
         $this->_data['response'] = "success";
         $this->_data['type_id'] = $type_id;
         } else {
         $this->_data['response'] = "error";
         }
         
         $this->output($this->_data);*/
    }
    function  edit_area($id='')
    {
        
        
        
        $this->_data['msg'] = "";
        $this->_data['response'] = "";
        
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(isset($_POST['area_name']) && isset($_POST['area_name_arabic'])) {
                
                $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
                
                if ( $_POST['area_name'] == ""  || trim(strip_tags( $_POST['area_name']))=="" || $_POST['area_name_arabic']=="" || trim(strip_tags( $_POST['area_name_arabic']))=="") {
                    $this->_data['msg'] = "Mandatory fields are missing or invalid input";
                    $this->_data['response'] = "error";
                } else {
                    $area_name= (isset($_POST["area_name"]) && $_POST["area_name"]!="")?customSanitize($this->input->post("area_name", true), true, 254):"";
                    $area_name_arabic= (isset($_POST["area_name_arabic"]) && $_POST["area_name_arabic"]!="")?customSanitize($this->input->post("area_name_arabic", true)):"";
                    
                    if($area_name!="" && $area_name_arabic!="" && $id!="")
                    {
                        if ($this->sql_model->updateRecord('areas', array("area_name"=>$area_name, "area_name_arabic"=>$area_name_arabic ), array('id'=>$id))) {
                            
                            $this->_data['msg'] = "Area record updated successfully";
                            $this->_data['response'] = "success";
                            
                            $this->session->set_flashdata("success", "Area record updated successfully");
                            redirect("/admin/company/edit_area/".$id);
                        } else {
                            $this->_data['msg'] = "There is something wrong, try again";
                            $this->_data['response'] = "error";
                        }
                        
                    }else{
                        $this->_data['msg'] = "Mandatory fields are missing or invalid input";
                        $this->_data['response'] = "error";
                    }
                    
                }
            }
        }
        
        if($id!="" && is_numeric($id))
        {
            
            $this->_data['emirates'] = $this->sql_model->get_table_colums('emirates');
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['id'] =  $id;
            $this->_data['data'] =  $this->admin_model->get_details_by_id('areas', $id);
            
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/company/edit_area', $this->_data);
            $this->load->view('admin/footer', $this->_data);
            
            
        }
        else
        {
            echo "Access denied";
        }
        
    }
    
    /**Area section end*/
    
    /*Company Type Section*/
    
    function type()
    {
        
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] = $this->admin_model->get_table_colums('company_types');
        
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/company/type_listing', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }
    
    function  add_type()
    {
        
        $this->load->view("admin/404");
        
        /*$this->_data['msg'] = "";
         $this->_data['response'] = "";
         
         
         if (isset($_POST['type_name'])) {
         if ($_POST['type_name'] == "") {
         $this->_data['msg'] = "Mandatory fields are missing";
         $this->_data['response'] = "error";
         $this->_data['data'] = $_POST;
         } else {
         
         $id = $this->sql_model->insertRecord('company_types', $_POST);
         if ($id) {
         $this->_data['msg'] = "Company type added successfully";
         $this->_data['response'] = "success";
         $this->session->set_flashdata("id", $id);
         $this->session->set_flashdata("success", "Company type added successfully");
         redirect("/admin/company/add_type");
         } else {
         $this->_data['msg'] = "There is something wrong, try again";
         $this->_data['response'] = "error";
         }
         }
         }
         
         
         $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
         
         $this->load->view('admin/header', $this->_data);
         $this->load->view('admin/company/add_type', $this->_data);
         $this->load->view('admin/footer', $this->_data);*/
    }
    
    function  edit_type($id = '')
    {
        $this->load->view("admin/404");
        /*if($id!="" && is_numeric($id))
         {
         
         $this->_data['msg'] = "";
         $this->_data['response'] = "";
         
         
         if (isset($_POST['type_name']) && isset($_POST['id'])) {
         if ($_POST['type_name'] == "" | $_POST['id'] == "") {
         $this->_data['msg'] = "Mandatory fields are missing";
         $this->_data['response'] = "error";
         } else {
         
         $id = $_POST['id'];
         unset($_POST['id']);
         
         if ($this->sql_model->updateRecord('company_types', $_POST, array('id' => $id))) {
         
         $this->_data['msg'] = "Company type record updated successfully";
         $this->_data['response'] = "success";
         
         $this->session->set_flashdata("success", "Company type record updated successfully");
         redirect("/admin/company/edit_type/" . $id);
         } else {
         $this->_data['msg'] = "There is something wrong, try again";
         $this->_data['response'] = "error";
         }
         }
         }
         
         
         $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
         $this->_data['id'] = $id;
         $this->_data['data'] = $this->admin_model->get_details_by_id('company_types', $id);
         
         $this->load->view('admin/header', $this->_data);
         $this->load->view('admin/company/edit_type', $this->_data);
         $this->load->view('admin/footer', $this->_data);
         
         }
         else
         {
         echo "Access denied";
         }*/
        
    }
    
    /** Company type section end*/
    
    /* Company Group section start*/
    
    function company_group()
    {
        $this->load->view("admin/404");
    }
    
    function  add_company_group()
    {
        $this->load->view("admin/404");
        
        /*$this->_data['msg'] = "";
         $this->_data['response'] = "";
         
         
         if (isset($_POST['group_name'])) {
         if ($_POST['group_name'] == "") {
         $this->_data['msg'] = "Mandatory fields are missing";
         $this->_data['response'] = "error";
         $this->_data['data'] = $_POST;
         } else {
         
         
         if ($this->sql_model->insertRecord('company_groups', $_POST)) {
         
         $this->_data['msg'] = "Company group added successfully";
         $this->_data['response'] = "success";
         
         $this->session->set_flashdata("success", "Company group added successfully");
         redirect("/admin/company/add_company_group");
         } else {
         $this->_data['msg'] = "There is something wrong, try again";
         $this->_data['response'] = "error";
         }
         }
         }
         
         
         $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
         
         $this->load->view('admin/header', $this->_data);
         $this->load->view('admin/company/add_cgroup', $this->_data);
         $this->load->view('admin/footer', $this->_data);
         */}
        
        function  edit_company_group($id = '')
        {
            $this->load->view("admin/404");
            /* if($id!="" && is_numeric($id)){
            
            $this->_data['msg'] = "";
            $this->_data['response'] = "";
            
            
            if (isset($_POST['group_name']) && isset($_POST['id'])) {
            if ($_POST['group_name'] == "" | $_POST['id'] == "") {
            $this->_data['msg'] = "Mandatory fields are missing";
            $this->_data['response'] = "error";
            } else {
            
            $id = $_POST['id'];
            unset($_POST['id']);
            
            if ($this->sql_model->updateRecord('company_groups', $_POST, array('id' => $id))) {
            
            $this->_data['msg'] = "Company group record updated successfully";
            $this->_data['response'] = "success";
            
            $this->session->set_flashdata("success", "Company group record updated successfully");
            redirect("/admin/company/edit_company_group/" . $id);
            } else {
            $this->_data['msg'] = "There is something wrong, try again";
            $this->_data['response'] = "error";
            }
            }
            }
            
            
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['id'] = $id;
            $this->_data['data'] = $this->admin_model->get_details_by_id('company_groups', $id);
            
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/company/edit_cgroup', $this->_data);
            $this->load->view('admin/footer', $this->_data);
            }
            else{
            echo "Access denied";
            }*/
        }
        
        
        /** Company Group section end*/
        
        
        function deleteUser()
        {
            $this->load->view("admin/404");
            
            /*$user_id = $this->input->post('user_id');
             if ($this->sql_model->deleteRecord('users', array(
             'id' => $user_id
             ))
             ) {
             $this->_data['response'] = "success";
             } else {
             $this->_data['response'] = "error";
             }
             
             $this->output($this->_data);*/
        }
        
        /*
         * Search companies by address
         * **/
        
        function getCompanyByAddress()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                $query = (isset($_POST["query"]) && $_POST["query"]!="")?customSanitize($this->input->post('query', true)):"";
                $category_id = (isset($_POST["category_id"]) && is_numeric($_POST["category_id"]))?$this->input->post('category_id', true):"";
                
                if($query!="" && $category_id!="")
                {
                    $data = $this->admin_model->getCompaniesByAddress($query, $category_id);
                    $this->_data['response'] = "error";
                    if (is_array($data) && count($data) > 0) {
                        $this->_data['response'] = "success";
                        $this->_data['data'] = $data;
                    }
                }else{
                    $this->_data['response'] = "error";
                }
                
                $this->output($this->_data);
            }else{
                echo "Access denied";
            }
            
            
            
        }
        
        /*
         * Get interested comapies for assigning tasks
         * **/
        
        function getrequestedCompanies()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                $license_no = (isset($_POST["est_license_no"]) && $_POST["est_license_no"]!="")?$this->convert($this->input->post("est_license_no", true)):"";
                $title = (isset($_POST["est_title"]) && $_POST["est_title"]!="") ?$this->input->post("est_title", true):"";
                $address = (isset($_POST["est_address"]) && $_POST["est_address"]!="")?$this->input->post("est_address", true):"";
                $activity_code = (isset($_POST["activity_code"]) && $_POST["activity_code"]!="" && is_numeric($_POST["activity_code"]))?$this->input->post("activity_code", true):"";
                $permit_category = (isset($_POST["permit_category"]) && $_POST["permit_category"]!="" )?$this->input->post("permit_category", true):"";
                
                if($permit_category == "Timeshare")
                {
                    $permit_category = "HolidayHome";
                }
                
                
                $data = $this->admin_model->searchCompaniesByMultipleParameters(array("license_no"=>$license_no, "title"=>$title, "address"=>$address, "activity_code"=>$activity_code, "permit_category"=>$permit_category));
                $this->_data['response'] = "error";
                if (is_array($data) && count($data) > 0) {
                    $this->_data['response'] = "success";
                    $this->_data['data'] = $data;
                }
                $this->output($this->_data);
            }else{
                echo "Access denied";
            }
            
            
            
        }
        
        function searchCompanyByName()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if(isset($_POST["query"]) && $_POST["query"]!="")
                {
                    $query =  customSanitize($this->security->xss_clean($this->input->post('query', true)));
                    $data= $this->sql_model->get_searched_companies(array("query"=>$query, "site_lang"=>$this->_data['site_lang']));
                    if(is_array($data) && count($data)>0)
                    {
                        $this->_data["response"] = "success";
                        $this->_data["data"] =  $data;
                    }
                    else
                    {
                        $this->_data["response"] = "error";
                    }
                    
                    
                }else{
                    
                    $data= $this->sql_model->get_searched_companies(array("query"=>"", "site_lang"=>$this->_data['site_lang']));
                    if(is_array($data) && count($data)>0)
                    {
                        $this->_data["response"] = "success";
                        $this->_data["data"] =  $data;
                    }
                    else
                    {
                        $this->_data["response"] = "error";
                    }
                }
                $this->output($this->_data);
            }
            else{
                echo "Access denied";
            }
            
            
            
        }
        
        function searchActivityCodeByName()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                $query = (isset($_POST["query"]) && $_POST["query"]!="") ? customSanitize(trim($this->input->post('query', true))):"";
                $condition = "ORDER BY activity_name asc offset 0  rows fetch next 30 rows only ";
                if($query!="")
                {
                    $condition = " WHERE ((activity_name like '%".$query."%'  OR activity_name_arabic  like '%".$query."%') OR activity_code LIKE '%".$query."%') order by activity_name asc  offset 0 rows fetch next 20 rows only ";
                }
                $data= $this->sql_model->get_table_colums("activity_codes", "id , concat(activity_name, ' ', activity_code) as 'text' ", $condition);
                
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
        
        
        function searchActivityCodeByIds()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                $query = (isset($_POST["query"]) && $_POST["query"]!="") ? customSanitize(trim($this->input->post('query', true))):"";
                $condition = "ORDER BY activity_name asc offset 0  rows fetch next 30 rows only ";
                if($query!="")
                {
                    $condition = " WHERE id in (".$query.") ";
                }
                $data= $this->sql_model->get_table_colums("activity_codes", "id , concat(activity_name, ' ', activity_code) as 'text' ", $condition);
                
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
        
        
        function searchActivityCodeByID()
        {
            
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                $query = (isset($_POST["query"]) && $_POST["query"]!="")?$this->input->post('query', true):"";
                if($query=="")
                {
                    $data= $this->sql_model->get_table_colums("activity_codes");
                    
                }else
                {
                    $data= $this->sql_model->get_table_colums("activity_codes", "*" , "WHERE activity_code like '%".$query."%' LIMIT 0, 50 ");
                }
                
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
        
        private  function convert($string) {
            
            $persian = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
            $num = range(0, 9);
            return str_replace($persian, $num, $string);
        }
        
        function approveUnLicensedEstablishment()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if(is_granted())
                {
                    $this->load->model("user_model");
                    $this->load->model('admin/vms_model');
                    $company_name= (isset($_POST["company_name"]) && $_POST["company_name"]!="")? customSanitize(trim($this->input->post('company_name'))):"";
                    $company_name_arb= (isset($_POST["company_name_arb"]) && $_POST["company_name_arb"]!="")? customSanitize(trim($this->input->post('company_name_arb'))):"";
                    $address= (isset($_POST["address"]) && $_POST["address"]!="")? customSanitize(trim($this->input->post('address'))):"";
                    $company_id= (isset($_POST["company_id"]) && $_POST["company_id"]!="" && is_numeric($_POST["company_id"]))? customSanitize(trim($this->input->post('company_id'))):"";
                    $activity_code =  (isset($_POST["activity_id"]) && $_POST["activity_id"]!="")?explode(",", $this->input->post('activity_id')):"";
                    $task_id= (isset($_POST["task_id"]) && $_POST["task_id"]!="" && is_numeric($_POST["task_id"]))? customSanitize(trim($this->input->post('task_id'))):"";
                    $inspector_id = (isset($_POST["inspector_id"]) && $_POST["inspector_id"]!="" && is_numeric($_POST["inspector_id"]))? customSanitize(trim($this->input->post('inspector_id'))):"";
                    
                    if($company_name!="" && $company_id!="" && $task_id!="" && $inspector_id!="" )
                    {
                        if($this->sql_model->updateRecord("companies", array("company_name"=>$company_name,  "company_name_arabic"=>$company_name_arb, "sync_with_vms"=>1, "address"=>$address), array("id"=>$company_id)))
                        {
                            if(isset($activity_code) &&  is_array($activity_code) && count($activity_code)>0)
                            {
                                
                                foreach($activity_code as $code)
                                {
                                    if(is_numeric($code))
                                    {
                                        $this->sql_model->insertRecord("company_activity_code", array("company_id"=>$company_id, "activity_id"=>$code));
                                    }
                                    
                                }
                            }
                            
                            $taskData = $this->user_model->getTaskDetailByID($task_id);
                            
                            
                            
                            
                            $expectedViolations = $this->user_model->getTaskViolationHistory($task_id);
                            $inspectorData = $this->sql_model->get_table_colums("inspectors", " employee_id , first_name", " WHERE id = ".$inspector_id."", true);
                            
                            
                            
                            
                            if(isset($expectedViolations) && is_array($expectedViolations) && count($expectedViolations)>0)
                            {
                                //commit vms untill vms add new add inspection functionality
                                $activityCode = 5510002;
                                $activityName = "Guest House";
                                $activityNameArb = "نزَل";
                                
                                if(isset($taskData["activity_codes"][0]["activity_code"]))
                                {
                                    $activityCode = $taskData["activity_codes"][0]["activity_code"];
                                    $activityName = $taskData["activity_codes"][0]["activity_name"];
                                    $activityNameArb = $taskData["activity_codes"][0]["activity_name_arabic"];
                                }
                                
                                $vmsFields = array("InspectionRefNumber"=>$task_id,  "LicenseNumber"=>$taskData["license_info"],   "EmployeeID"=>$inspectorData["employee_id"], "InspectionTypeID"=>$taskData["ins_type_id"], "InspectorName"=>$inspectorData["first_name"], "EstablishmentName"=>$taskData["company_name"],
                                    "EstablishmentName_Arb"=>$taskData["company_name_arabic"],"ActivityCode"=>$activityCode, "Activity"=>$activityName,
                                    "Activity_Arb"=>$activityNameArb, "InspectionDate"=>date("Y-m-d H:i:s", time()), "alternativeNumber"=>$taskData["alternativeNumber"], 
                                    "vioaltionData"=>$expectedViolations, "Comment"=>$taskData["externalNotes"], "Establishment_type"=>$taskData["establishment_type"]);
                                
                                
                                
                                
                                $vmsResponse = $this->vms_model->InsertInspectionDetails($vmsFields) ;
                                
                                
                                if($vmsResponse["response"] == "success")
                                {
                                    $task_fields["establishment_violation_id"] = $vmsResponse["EstablishmentViolationId"];
                                    $expectedViolations["EstablishmentViolationId"] = $vmsResponse["EstablishmentViolationId"];
                                    $expectedViolations["referenceID"] = $task_id;
                                  
                                    
                                    if(isset($vmsResponse["TotalAmount"]) && $vmsResponse["TotalAmount"]!= "")
                                    {
                                        $this->sql_model->updateRecord("tasks", array("TotalAmount"=>$vmsResponse["TotalAmount"]), array("id"=>$task_id));
                                    }
                                    
                                    if(isset($vmsResponse['Violations']['Violation']))
                                    {
                                        foreach ($vmsResponse['Violations']['Violation'] as $key => $violation) 
                                        {
                                            
                                            $OriginalAmount = floatval((string)$violation->OriginalAmount);
                                            $OffenceCode = floatval((string)$violation->OffenceCode);
                                            
                                          //  $ViolationOffenseCodeFromVMS[] = array("OffenceCode"=>(string)$violation->OffenceCode,"OriginalAmount"=>(string)$violation->OriginalAmount);
                                          //  $resultTDAmount[(string)$violation->ViolationId] = ($OriginalAmount > 0) ? $OriginalAmount : 0;
                                            $violationHistioryData = $this->freezone_model->getViolationHistoryIDByTaskAndVioaltionID(array("taskID" => $task_id, "OffenceCode" => $OffenceCode));
                                            
                                            if (is_array($violationHistioryData) && isset($violationHistioryData["id"]) && $violationHistioryData["id"] != "") {
                                                $this->sql_model->updateRecord("violation_history", array("violationAmount" => $OriginalAmount), array("id" => $violationHistioryData["id"]));
                                            }
                                        }
                                    }
                                   
                                    
                                    if(isset($vmsResponse["AlternativeNumber"]))
                                    {
                                        $this->sql_model->updateRecord("companies", array("alternativeNumber"=>$vmsResponse["AlternativeNumber"]), array("id"=>$company_id));
                                        
                                    }
                                    
                                    $this->sql_model->updateRecord("tasks", array("establishment_violation_id"=>$vmsResponse["EstablishmentViolationId"]), array("id"=>$task_id));
                                    
                                    $this->vms_model->UploadDocumentRec($expectedViolations);
                                    
                                    //
                                }
                                else
                                {
                                    $task_fields["error_code"] = $vmsResponse["error_no"];
                                    $task_fields["error_description"] = $vmsResponse["description"];
                                    
                                    $this->sql_model->updateRecord("tasks", $task_fields, array("id"=>$task_id));
                                }
                                
                            }
                            
                            
                            $this->_data["response"] = "success";
                        }
                        else
                        {
                            $this->_data["response"] = "error";
                            $this->_data["msg"] = "Not approved";
                        }
                        
                    }else
                    {
                        $this->_data["response"] = "error";
                        $this->_data["msg"] = "Mandatory parameters are missing.";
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
        
        function getSelectedCategoriesActivityCode()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if(isset($_POST["categoryID"]) && is_array($_POST["categoryID"]))
                {
                    $categoriesIDs =  implode(",", $this->input->post('categoryID', true));
                    if($categoriesIDs!="")
                    {
                        $data = $this->admin_model->getActivityCodeBycategories($categoriesIDs);
                        if(is_array($data) && count($data)>0)
                        {
                            $this->_data["response"] = "success";
                            $this->_data["data"] = $data;
                        }
                        else
                        {
                            $this->_data["response"] = "error";
                        }
                    }
                    else
                    {
                        $this->_data["response"] = "error";
                    }
                    
                    
                    $this->output($this->_data);
                }
                
            }else{
                echo "Access denied";
            }
            
            
        }
        
        
        function validateLicenseNo()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if((isset($_POST["license_info"]))  && $_POST["license_info"]!="")
                {
                    $isAvailable =  true;
                    $licenseNo = $this->input->post("license_info", true);
                    $subq = "";
                    
                    if(isset($_POST["id"]) && $_POST["id"]!=""){
                        $subq =  " AND id != ".$this->input->post("id");
                    }
                    $data = $this->sql_model->get_table_colums("companies", "id", " WHERE  license_info = '".$licenseNo."' ".$subq, true);
                    if(is_array($data) && count($data)>0)
                    {
                        $isAvailable = false;
                    }
                    
                    $this->output(array(  'valid' => $isAvailable));
                }
            }
            else{
                echo "Access denied";
            }
            
            
            
            
        }
        
        function validateEmail()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST"){
                if(isset($_POST["email_address"]) && $_POST["email_address"]!="")
                {
                    $isAvailable =  true;
                    $email_address = $this->input->post("email_address", true);
                    $subq = "";
                    
                    if(isset($_POST["id"]) && $_POST["id"]!=""){
                        $subq =  " AND id != ".$this->input->post("id");
                    }
                    $total_records =$this->sql_model->countRecord('companies', 'id', " WHERE  email_address = '".$email_address."' ".$subq);
                    // $data = $this->sql_model->get_table_colums("companies", "id", " WHERE  email_address = '".$email_address."' ".$subq, true);
                    if($total_records > 0 )
                    {
                        $isAvailable = false;
                    }
                    
                    $this->output(array(  'valid' => $isAvailable));
                }
            }else{
                echo "Access denied";
            }
            
        }
        
        function getCompanyDetailById()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if($this->input->post("id", true) && is_numeric($this->input->post("id", true)))
                {
                    $id = $this->input->post("id", true);
                    $this->_data["company"] = $this->admin_model->getCompanyDetailById($id);
                    $this->load->view("admin/company/company_detail_ajax", $this->_data);
                }else{
                    $this->load->view("admin/404");
                }
            }else{
                echo "Access denied";
            }
            
        }
        
        function  establishmentCategory()
        {
            if(is_granted())
            {
                $total_records =$this->sql_model->countRecord('activity_codes', 'id');
                $config = array();
                $config["base_url"] = base_url() . "admin/company/establishmentCategoryAjax";
                $config["total_rows"] = $total_records;
                $config["per_page"] = 20;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();
                $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                
                $parameters = array("is_closed"=>0);
                
                
                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->_data['data'] = $this->admin_model->getACListingByEstCount($parameters, $config["per_page"], $page);
                
                
                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;
                
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/company/company_ac_listing', $this->_data);
                $this->load->view('admin/footer', $this->_data);
            }else{
                $this->load->view("admin/404");
            }
            
            
        }
        
        
        function  establishmentCategoryAjax()
        {
            
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if(is_granted())
                {
                    $activity_code = (isset($_POST["activity_code"]) && $_POST["activity_code"]!="" && is_numeric($_POST["activity_code"]))?$this->input->post("activity_code", true):"";
                    $includeClosed = (isset($_POST["include_closed"]) && $_POST["include_closed"]!="")?$this->input->post("include_closed", true):0;
                    
                    $parameters = array("activity_id"=>$activity_code, "is_closed"=>$includeClosed);
                    $acCondition = "";
                    
                    if($activity_code!="")
                    {
                        $acCondition =  " WHERE id = ".$activity_code."";
                    }
                    $total_records =$this->sql_model->countRecord('activity_codes', 'id', $acCondition);
                    $config = array();
                    $config["base_url"] = base_url() . "admin/company/establishmentCategoryAjax";
                    $config["total_rows"] = $total_records;
                    $config["per_page"] = 20;
                    $config["uri_segment"] = 4;
                    $this->pagination->initialize($config);
                    $this->_data['links'] = $this->pagination->create_links();
                    $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                    
                    $this->_data['data'] = $this->admin_model->getACListingByEstCount($parameters, $config["per_page"], $page);
                    
                    $this->_data["start_no"] =  ($page+1);
                    $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                    $this->_data["total_no"] =$total_records;
                    $this->load->view('admin/company/company_ac_listing_ajax', $this->_data);
                }else{
                    $this->load->view("admin/404");
                }
            }
            else{
                echo "Access denied";
            }
            
            
        }
        
        /*
         * Mark company as closed/open ---IMS-227
         * */
        function changeCompanyStatus()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                $companyID = (isset($_POST["companyID"]) && $_POST["companyID"]!="")?$this->input->post("companyID", true):"";
                $status = (isset($_POST["status"]))?$this->input->post("status", true):"";
                $is_closed =  ($status=="open")?0:1;
                
                if($companyID!="" && is_numeric($companyID)){
                    if($this->sql_model->updateRecord("companies", array("is_closed"=>$is_closed), array("id"=>$companyID))){
                        $this->_data["response"]="success";
                    }
                    else{
                        $this->_data["response"]="error";
                    }
                }else{
                    $this->_data["response"]="error";
                }
                
                $this->output($this->_data);
            }else{
                echo "Access denied";
            }
            
            
        }
        
        //expired licenses module
        
        function  expiredLicenses()
        {
            
            if(is_granted())
            {
                $today = date("Y-m-d", time());
                $parameters = array("today" => $today , "openStatus"=>0);
                
                $this->_data["start_date"] = "";
                $this->_data["end_date"] = "";
                
                if(isset($_GET["ts"]) && $_GET["ts"]=="today")
                {
                    $parameters["today"] = "";
                    $parameters["start_date"] = $today;
                    $parameters["end_date"] = $today;
                    
                    $this->_data["start_date"] = $today;
                    $this->_data["end_date"] = $today;
                    
                }
                $total_records =$this->admin_model->getExpiredLicensesEstablishmentsCount($parameters);
                $config = array();
                $config["base_url"] = base_url() . "admin/company/expiredLicensesAjax";
                $config["total_rows"] = $total_records;
                $config["per_page"] = 20;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();
                $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                
                
                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->_data['data'] = $this->admin_model->getExpiredLicensesEstablishments($parameters, $config["per_page"], $page);
                
                $activityCodeList="7,5510002,5510006,5510008,5510001,5021003,5229016,7911004,7010010,7990003,7912005,7912004,5510003,7020004,7020033,8211001,809026";
                $this->_data["activityCodes"]= $this->sql_model->get_table_colums("activity_codes", "id ,activity_name, activity_name_arabic, activity_code ", " WHERE activity_code IN (".$activityCodeList.")");
                
                
                
                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;
                
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/company/expired_company_listing', $this->_data);
                $this->load->view('admin/footer', $this->_data);
            }else{
                $this->load->view("admin/404");
            }
            
        }
        
        
        function  expiredLicensesAjax()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if(is_granted())
                {
                    $license_no = (isset($_POST["license_no"]) && $_POST["license_no"]!="")?$this->convert(trim(customSanitize($this->input->post("license_no", true)))):"";
                    $title = (isset($_POST["name"]) && $_POST["name"]!="")?customSanitize(trim($this->input->post("name", true))):"";
                    $address = (isset($_POST["address"]) && $_POST["address"]!="")?customSanitize(trim($this->input->post("address", true)) ):"";
                    $activity_code = (isset($_POST["activity_code"]) && $_POST["activity_code"]!="" && is_numeric($_POST["activity_code"]))?$this->input->post("activity_code", true):"";
                    $includeClosed = (isset($_POST["include_closed"]) && $_POST["include_closed"]!="" && $_POST["include_closed"]==1)?$this->input->post("include_closed", true):0;
                    $openStatus = (isset($_POST["openStatus"]) && $_POST["openStatus"]!="")?customSanitize(trim($this->input->post("openStatus", true)) ):"";
                    $start_date = (isset($_POST["start_date"]) && $_POST["start_date"]!="")?customSanitize(trim($this->input->post("start_date", true)) ):"";
                    $end_date = (isset($_POST["end_date"]) && $_POST["end_date"]!="")?customSanitize(trim($this->input->post("end_date", true)) ):"";
                    
                    if($license_no!="" && !is_numeric($license_no))
                    {
                        $license_no="";
                    }
                    
                    $today =  date("Y-m-d", time());
                    $parameters = array("today"=>$today, "license_no"=>$license_no, "name"=>$title,
                        "address"=>$address, "activity_code"=>$activity_code, "openStatus"=>$openStatus
                    );
                    
                    if($start_date!="" && $end_date!="")
                    {
                        $parameters["today"] = "";
                        $parameters["start_date"] = $start_date;
                        $parameters["end_date"] = $end_date;
                        
                    }
                    
                    $total_records = $this->admin_model->getExpiredLicensesEstablishmentsCount($parameters);
                    
                    $config = array();
                    $config["base_url"] = base_url() . "admin/company/expiredLicensesAjax";
                    $config["total_rows"] = $total_records;
                    $config["per_page"] = 20;
                    $config["uri_segment"] = 4;
                    $this->pagination->initialize($config);
                    $this->_data['links'] = $this->pagination->create_links();
                    $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                    
                    
                    $this->_data['data'] = $this->admin_model->getExpiredLicensesEstablishments($parameters, $config["per_page"], $page);
                    
                    
                    $this->_data["start_no"] =  ($page+1);
                    $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                    $this->_data["total_no"] =$total_records;
                    
                    $this->load->view("admin/company/expired_company_listing_ajax_listing", $this->_data);
                    
                }else{
                    $this->load->view("admin/404");
                }
            }else{
                echo "Access denied";
            }
            
            
            
        }
        
        function  getTodayExpiredLicense()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if(is_granted())
                {
                    $this->_data["response"] = "error";
                    
                    $today =  date("Y-m-d", time());
                    $parameters = array("start_date"=>$today, "end_date"=>$today,"openStatus"=>0, "pagination"=>"no");
                    $data = $this->admin_model->getExpiredLicensesEstablishments($parameters);
                    
                    if(isset($data) && is_array($data) && count($data) > 0)
                    {
                        $this->_data["response"] = "success";
                        $this->_data['data']  = $data;
                    }
                    
                    $this->output($this->_data);
                }else{
                    $this->load->view("admin/404");
                }
            }else{
                echo "Access denied";
            }
            
            
            
        }
        
        /***
         *
         * Sprint 53
         * Unlicensed and freezone establishment listing
         */
        
        function  unlicensedCompanyListing()
        {
            
            
            if(is_granted())
            {
                $parameters = array();
                
                $total_records = $this->freezone_model->getUnlicensedCompaniesCount($parameters);
                
                
                $config = array();
                $config["base_url"] = base_url() . "admin/company/unlicensedCompanyListingAjax";
                $config["total_rows"] = $total_records;
                $config["per_page"] = 20;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();
                $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                
                
                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->_data['data'] = $this->freezone_model->getUnlicensedCompanies($parameters, $config["per_page"], $page);
                
                
                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;
                
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/company/unlicensed_company_listing', $this->_data);
                $this->load->view('admin/footer', $this->_data);
            }else{
                $this->load->view("admin/404");
            }
            
        }
        
        
        
        function  unlicensedCompanyListingAjax()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if(is_granted())
                {
                    $title = (isset($_POST["name"]) && $_POST["name"]!="")?customSanitize(trim($this->input->post("name", true))):"";
                    $address = (isset($_POST["address"]) && $_POST["address"]!="")?customSanitize(trim($this->input->post("address", true)) ):"";
                    $alternativeNumber = (isset($_POST["alternativeNumber"]) && $_POST["alternativeNumber"]!="" && is_numeric($_POST["alternativeNumber"]))?customSanitize(trim($this->input->post("alternativeNumber", true)) ):"";
                    $activity_code = (isset($_POST["activity_code"]) && $_POST["activity_code"]!="" && is_numeric($_POST["activity_code"]))?$this->input->post("activity_code", true):"";
                    
                    
                    $parameters = array( "name"=>$title, "address"=>$address, "activity_code"=>$activity_code, "alternativeNumber"=>$alternativeNumber);
                    
                    
                    $total_records =  $this->freezone_model->getUnlicensedCompaniesCount($parameters);
                    
                    
                    $config = array();
                    $config["base_url"] = base_url() . "admin/company/unlicensedCompanyListingAjax";
                    $config["total_rows"] = $total_records;
                    $config["per_page"] = 20;
                    $config["uri_segment"] = 4;
                    $this->pagination->initialize($config);
                    $this->_data['links'] = $this->pagination->create_links();
                    $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                    
                    
                    $this->_data['data'] = $this->freezone_model->getUnlicensedCompanies($parameters, $config["per_page"], $page);
                    
                    
                    $this->_data["start_no"] =  ($page+1);
                    $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                    $this->_data["total_no"] =$total_records;
                    
                    $this->load->view("admin/company/unlicensed_company_listing_ajax", $this->_data);
                    
                }else{
                    $this->load->view("admin/404");
                }
            }else{
                echo "Access denied";
            }
            
            
            
        }
        
        function  freezoneCompanyListing()
        {
            
            if(is_granted())
            {
                $parameters = array();
                
                
                $total_records = $this->freezone_model->getFreezoneEstablishmentCount($parameters);
                
                
                $config = array();
                $config["base_url"] = base_url() . "admin/company/freezoneCompanyListingAjax";
                $config["total_rows"] = $total_records;
                $config["per_page"] = 20;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();
                $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                
                $parameters = array("is_closed"=>0);
                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->_data['data'] = $this->freezone_model->getFreezoneEstablishments($parameters, $config["per_page"], $page);
                
                
                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;
                
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/company/freezone_company_listing', $this->_data);
                $this->load->view('admin/footer', $this->_data);
            }else{
                $this->load->view("admin/404");
            }
            
        }
        
        
        
        function  freezoneCompanyListingAjax()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if(is_granted())
                {
                    $license_no = (isset($_POST["license_no"]) && $_POST["license_no"]!="")?$this->convert(trim(customSanitize($this->input->post("license_no", true)))):"";
                    // $license_type = (isset($_POST["license_type"]) && $_POST["license_type"]!="")?$this->convert(trim(customSanitize($this->input->post("license_type", true)))):"";
                    $title = (isset($_POST["name"]) && $_POST["name"]!="")?customSanitize(trim($this->input->post("name", true))):"";
                    $address = (isset($_POST["address"]) && $_POST["address"]!="")?customSanitize(trim($this->input->post("address", true)) ):"";
                    $activity_code = (isset($_POST["activity_code"]) && $_POST["activity_code"]!="" && is_numeric($_POST["activity_code"]))?$this->input->post("activity_code", true):"";
                    $alternativeNumber = (isset($_POST["alternativeNumber"]) && $_POST["alternativeNumber"]!="" && is_numeric($_POST["alternativeNumber"]))?$this->input->post("alternativeNumber", true):"";
                    $includeClosed = (isset($_POST["include_closed"]) && $_POST["include_closed"]!="" && $_POST["include_closed"]==1)?$this->input->post("include_closed", true):0;
                    
                    if($license_no!="" && !is_numeric($license_no))
                    {
                        $license_no="";
                    }
                    $parameters = array("license_no"=>$license_no, "name"=>$title, "address"=>$address, "activity_code"=>$activity_code,
                        "is_closed"=>$includeClosed, "alternativeNumber"=>$alternativeNumber);
                    
                    
                    $total_records = $this->freezone_model->getFreezoneEstablishmentCount($parameters);
                    
                    $config = array();
                    $config["base_url"] = base_url() . "admin/company/freezoneCompanyListingAjax";
                    $config["total_rows"] = $total_records;
                    $config["per_page"] = 20;
                    $config["uri_segment"] = 4;
                    $this->pagination->initialize($config);
                    $this->_data['links'] = $this->pagination->create_links();
                    $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                    
                    
                    $this->_data['data'] =  $this->freezone_model->getFreezoneEstablishments($parameters, $config["per_page"], $page);
                    
                    
                    $this->_data["start_no"] =  ($page+1);
                    $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                    $this->_data["total_no"] =$total_records;
                    
                    $this->load->view("admin/company/freezone_company_listing_ajax", $this->_data);
                    
                }else{
                    $this->load->view("admin/404");
                }
            }else{
                echo "Access denied";
            }
            
            
            
        }
        
        
        
        function  freelance_drivers()
        {
            
            if(is_granted())
            {
                $parameters = array("pagination"=>"yes");
                
                
                $total_records = $this->freezone_model->getFreelanceDriversListingCount($parameters);
                
                
                $config = array();
                $config["base_url"] = base_url() . "admin/company/freelance_drivers_ajax";
                $config["total_rows"] = $total_records;
                $config["per_page"] = 20;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();
                $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                
                
                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->_data['data'] = $this->freezone_model->getFreelanceDriversListing($parameters, $config["per_page"], $page);
                
                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;
                
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/company/freelance_drivers_listing', $this->_data);
                $this->load->view('admin/footer', $this->_data);
            }else{
                $this->load->view("admin/404");
            }
            
        }
        
        
        
        function  freelance_drivers_ajax()
        {
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if(is_granted())
                {
                    $fullName = (isset($_POST["fullName"]) && $_POST["fullName"]!="")?$this->convert(trim(customSanitize($this->input->post("fullName", true)))):"";
                    $emiratesID = (isset($_POST["emiratesID"]) && $_POST["emiratesID"]!="")?$this->convert(trim(customSanitize($this->input->post("emiratesID", true)))):"";
                    $passportNumber = (isset($_POST["passportNumber"]) && $_POST["passportNumber"]!="")?customSanitize(trim($this->input->post("passportNumber", true))):"";
                    $drivingLicenseNo = (isset($_POST["drivingLicenseNo"]) && $_POST["drivingLicenseNo"]!="")?customSanitize(trim($this->input->post("drivingLicenseNo", true)) ):"";
                    $tourismCode = (isset($_POST["tourismCode"]) && $_POST["tourismCode"]!="" )?$this->input->post("tourismCode", true):"";
                    $contactNumber = (isset($_POST["contactNumber"]) && $_POST["contactNumber"]!="" && $_POST["contactNumber"]!= "")?$this->input->post("contactNumber", true):0;
                    
                    
                    $parameters = array("pagination"=>"yes", "fullName"=>$fullName, "emiratesID"=>$emiratesID, "passportNumber"=>$passportNumber, "drivingLicenseNo"=>$drivingLicenseNo,
                        "tourismCode"=>$tourismCode, "contactNumber"=>$contactNumber, "pagination"=>"yes");
                    
                    $total_records = $this->freezone_model->getFreelanceDriversListingCount($parameters);
                    
                    $config = array();
                    $config["base_url"] = base_url() . "admin/company/freelance_drivers_ajax";
                    $config["total_rows"] = $total_records;
                    $config["per_page"] = 20;
                    $config["uri_segment"] = 4;
                    $this->pagination->initialize($config);
                    $this->_data['links'] = $this->pagination->create_links();
                    $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                    
                    
                    $this->_data['data'] =  $this->freezone_model->getFreelanceDriversListing($parameters, $config["per_page"], $page);
                    
                    
                    $this->_data["start_no"] =  ($page+1);
                    $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                    $this->_data["total_no"] =$total_records;
                    
                    $this->load->view("admin/company/freelance_drivers_listing_ajax", $this->_data);
                    
                }else{
                    $this->load->view("admin/404");
                }
            }else{
                echo "Access denied";
            }
            
            
            
        }
        
        
        public function freelance_driver_tasks($id="")
        {
            
            if($id!= "" && $id!= "" && is_numeric($id))
            {
                $this->_data['freelance_drivers'] = $this->sql_model->get_table_colums('freelance_drivers', " id , fullName");
                
                
                $parameters = array("pagination"=>"yes", "driverID"=>$id, "group_id"=>$this->_group_id);
                
                
                $total_records = $this->freezone_model->getFreelanceDriverTaskDetailsCount($parameters);
                
                
                $config = array();
                $config["base_url"] = base_url() . "admin/company/freelance_driver_tasks_ajax";
                $config["total_rows"] = $total_records;
                $config["per_page"] = 20;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();
                $page = 0;//($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                
                $this->_data['data'] =  $this->freezone_model->getFreelanceDriverTaskDetails($parameters, $config["per_page"], $page);
                
                
                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;
                
                $this->load->view('admin/header', $this->_data);
                $this->load->view("admin/company/freelance_drivers_task_listing", $this->_data);
                $this->load->view('admin/footer', $this->_data);
                
                
                
                
                
            }else
            {
                die("Access denied");
            }
        }
        
        
        function freezone_zones()
        {
            
            $config = array();
            $config["base_url"] = base_url() . "admin/company/area";
            $config["total_rows"] = $this->sql_model->countRecord('freezone_zones', 'id');
            
            
            
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['data'] =  $this->sql_model->get_table_colums('freezone_zones', "*");
            
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/company/freezone_zone_listing', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
        
        function  add_freezone_zone()
        {
            
            $this->_data['msg'] = "";
            $this->_data['response'] = "";
            
            
            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                
                if(isset($_POST['name']) && isset($_POST['name_arabic'])) {
                    if ( $_POST['name'] == ""  || trim(strip_tags( $_POST['name']))=="" || $_POST['name_arabic'] == "" || trim(strip_tags( $_POST['name_arabic']))=="") {
                        $this->_data['msg'] = "Mandatory fields are missing or invalid input";
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    } else {
                        
                        
                        $name= (isset($_POST["name"]) && $_POST["name"]!="")?customSanitize($this->input->post("name", true), true, 254):"";
                        $name_arabic= (isset($_POST["name_arabic"]) && $_POST["name_arabic"]!="")?customSanitize($this->input->post("name_arabic", true)):"";
                        $ims_code= (isset($_POST["ims_code"]) && $_POST["ims_code"]!="")?customSanitize($this->input->post("ims_code", true)):"";
                        
                        if($name!="" && $name_arabic!="" && $ims_code!= "")
                        {
                            if ($this->sql_model->insertRecord('freezone_zones', array("name"=>$name, "name_arabic"=>$name_arabic, "ims_code"=>$ims_code ))) {
                                
                                $this->_data['msg'] = "Freezone zone added successfully";
                                $this->_data['response'] = "success";
                                
                                $this->session->set_flashdata("success", "Freezone zone added successfully");
                                redirect("/admin/company/add_freezone_zone");
                            } else {
                                $this->_data['msg'] = "There is something wrong, try again";
                                $this->_data['response'] = "error";
                            }
                            
                        }else
                        {
                            $this->_data['msg'] = "Mandatory fields are missing or invalid input";
                            $this->_data['response'] = "error";
                            $this->_data['data'] = $_POST;
                        }
                        
                    }
                }
                
            }
            
            $this->_data['emirates'] = $this->sql_model->get_table_colums('emirates');
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/company/add_freezone_zone', $this->_data);
            $this->load->view('admin/footer', $this->_data);
            
        }
        
        
        // ##################################Add Question#####################################################
        
        private function output($data)
        {
            header('Content-type: application/json');
            echo json_encode($data);
        }
}

