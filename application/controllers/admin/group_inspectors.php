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

class Group_inspectors extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_role ;
    protected  $_group_id;

    public

    function __construct()
    {
        parent::__construct();

        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');

        $this->session->set_userdata('current_controller', 'groups');

        $this->load->model('admin/sql_model');
        $this->load->model('admin/group_model');
        $this->load->model('admin/vms_model');
        $this->load->library("pagination");
        $this->load->library("functions");
        $this->load->library('encrypt');
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_role =  $this->_admin_profile["role"];
        $this->_group_id =  (isset($this->_admin_profile["group_id"]))?$this->_admin_profile["group_id"]:0;


        if(($this->_role=="hos" ||  $this->_role =="bsadmin" ||  $this->_role =="cst" ||  $this->_role =="dst") )
            die("Access denied");


    }


    function index()
    {


        $this->inspectorRecord();
    }

    function  inspectorRecord()
    {

        $total_records = $this->sql_model->countRecord('inspectors', 'id' );
        $config = array();
        $config["base_url"] = base_url() . "admin/group_inspectors/inspectorListingAjax";
        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;


        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;

        $parameters = array("limit"=>$config["per_page"], "start"=>$page);


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);


        $this->_data['data'] = $this->group_model->getInspector($parameters);


        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/admin_groups/inspector_listing', $this->_data);
        $this->load->view('admin/footer', $this->_data);


    }

    function  inspectorListingAjax()
    {

      //  parse_str(str_replace(";", "", $_POST['formdata']), $parameters);

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST"){

            $total_records = $this->sql_model->countRecord('inspectors', 'id' );

            $config = array();
            $config["base_url"] = base_url() . "admin/group_inspectors/inspectorListingAjax";
            $config["total_rows"] = $total_records;
            $config["per_page"] = PER_PAGE;
            $config["uri_segment"] = 4;
            $this->pagination->initialize($config);
            $this->_data['links'] = $this->pagination->create_links();
            $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;


            $parameters["limit"] = $config["per_page"];
            $parameters["start"] = $page;


            $this->_data["start_no"] =  ($page+1);
            $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
            $this->_data["total_no"] =$total_records;

            $this->_data['data'] = $this->group_model->getInspector($parameters);
            $this->load->view('admin/admin_groups/inspector_listing_ajax', $this->_data);

        }
        else{
            echo "Access denied";
        }


    }



    function  edit_inspector($inspector_id="")
    {
        if(is_granted("itadmin")) {

            $this->_data['msg'] = "";
            $this->_data['response'] = "";


            if ($this->input->post("username", true) && $this->input->post("group_id", true)) {

                $inspector_id =  $this->input->post("id", true);

                if ($this->input->post("username", true) == "" || $this->input->post("group_id", true) == "") {
                    $this->_data['msg'] = "Mandatory parameters are missing";
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;
                } else {

                    $username = (isset($_POST["username"]) && $_POST["username"]!="")?$this->input->post("username", true):"";
                    $group_id = (isset($_POST["group_id"]) && $_POST["group_id"]!="" && is_numeric($_POST["group_id"])) ?$this->input->post("group_id", true):"";
                    $is_active = (isset($_POST["is_active"]) && $_POST["is_active"]!="" ) ?$this->input->post("is_active", true):"";
                    $Password = (isset($_POST["password"]) && $_POST["password"]!="")?$this->input->post("password", true):"";
                    $Msg = "";
                    $passwordFlag = true;


                    if($username!="" && $group_id!="")
                    {

                        if($Password!="")
                        {
                            if (strlen($Password) < 12) {
                                $Msg = "The password must be 12 characters long.";
                                $passwordFlag=  false;

                            } else if (strtolower($Password) == $Password) {
                               $Msg = "The password must contain at least one upper case character";
                                $passwordFlag=  false;

                            } else if (strtoupper($Password) == $Password) {
                                $Response = "error";
                                $Msg = "The password must contain at least one lower case character";
                                $passwordFlag=  false;
                            }
                            else if(!preg_match('/[~!@#$%^&*(),.?":{}|<>|;\'_+]/', $Password)) {
                                $Response = "error";
                                $Msg = "The password must contain at least one special character";
                                $passwordFlag=  false;
                            }
                        }

                        if($passwordFlag)
                        {
                            $filedArray = array("username"=>$username, "group_id"=>$group_id, "is_active"=>$is_active);
                            if(isset($_POST["password"]) && trim($_POST["password"])!="")
                            {
                                $filedArray["password"] = md5($this->input->post("password", true));
                            }

                            if ($this->sql_model->updateRecord("inspectors", $filedArray, array("id"=>$inspector_id))) {

                                $this->_data['msg'] = "Inspector updated successfully";
                                $this->_data['response'] = "success";

                                $this->session->set_flashdata("success", "Inspector updated successfully");
                                redirect("/admin/group_inspectors/edit_inspector/".$inspector_id);
                            } else {
                                $this->_data['msg'] = "There is something wrong, try again";
                                $this->_data['response'] = "error";
                            }
                        }else{

                            $this->_data['msg'] = $Msg;
                            $this->_data['response'] = "error";
                            $this->_data['data'] = $_POST;
                        }


                    }else{
                        $this->_data['msg'] ="Mandatory parameters are missing";
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    }

                }
            }


            if($inspector_id!="" && is_numeric($inspector_id))
            {
                $this->_data["data"] =  $this->sql_model->get_table_colums("inspectors" , "id , first_name , username, group_id, is_active ", " WHERE id = ".$inspector_id."" , true);
                $this->_data["groups"] =  $this->sql_model->get_table_colums("admin_groups");

                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/admin_groups/edit_inspector', $this->_data);
                $this->load->view('admin/footer', $this->_data);

            }else{
                $this->load->view("admin/404");
            }

        }
        else
        {
            $this->load->view("admin/404");
        }
    }

    function validateUserName()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $isAvailable =  true;
            $username = (isset($_POST["username"]) && $_POST["username"]!="")?$this->input->post("username", true):"";
            $subq =  (isset($_POST["id"]) && $_POST["id"]!="")? " AND id != ".$this->input->post("id", true)."":"";


            if($username!="")
            {
                $data = $this->sql_model->get_table_colums("inspectors", "id", " WHERE  username = '".$username."' ".$subq."", true);
                if(is_array($data) && count($data)>0 && isset($data["id"]) && $data["id"]!="")
                {
                    $isAvailable = false;
                }
            }

            $this->output(array(  'valid' => $isAvailable));
        }else{
            echo "Access denied";
        }



    }



    /** Assigned group section end*/

    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

