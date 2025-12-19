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

class Group_hos extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_role ;
    protected  $_group_id;


    public  function __construct()
    {
        parent::__construct();

        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');

        $this->session->set_userdata('current_controller', 'groups');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/group_model');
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

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] = $this->group_model->getHosListing();


        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/admin_groups/hos_listing', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }




    function  add_hos()
    {
        if(is_granted("itadmin")) {

            $this->_data['msg'] = "";
            $this->_data['response'] = "";


            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if ($this->input->post("username", true) && $this->input->post("password", true)) {


                    if ($this->input->post("username", true) == "" || $this->input->post("password", true) == "") {
                        $this->_data['msg'] = "Mandatory parameters are missing";
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;

                    } else {


                        $name = (isset($_POST["name"]) && $_POST["name"]!="")?$this->input->post("name", true):"";
                        $hos_id = (isset($_POST["hos_id"]) && $_POST["hos_id"]!="")?$this->input->post("hos_id", true):"";
                        $office_no = (isset($_POST["office_cont_no"]) && $_POST["office_cont_no"]!="")?$this->input->post("office_cont_no", true):"";
                        $contact_no = (isset($_POST["contact_no"]) && $_POST["contact_no"]!="")?$this->input->post("contact_no", true):"";
                        $email = (isset($_POST["email"]) && $_POST["email"]!="")?$this->input->post("email", true):"";
                        $username = (isset($_POST["username"]) && $_POST["username"]!="")?$this->input->post("username", true):"";
                        $password = (isset($_POST["password"]) && $_POST["password"]!="")?$this->input->post("password", true):"";
                        $group_id = (isset($_POST["group_id"]) && $_POST["group_id"]!="")?$this->input->post("group_id", true):"";
                        $passwordFlag =  true;
                        $Msg= "";

                        if($name!="" && $username!="" && $password!="")
                        {

                            if($password!="")
                            {
                                if (strlen($password) < 12) {
                                    $Msg = "The password must be 12 characters long.";
                                    $passwordFlag=  false;

                                } else if (strtolower($password) == $password) {
                                    $Msg = "The password must contain at least one upper case character";
                                    $passwordFlag=  false;

                                } else if (strtoupper($password) == $password) {
                                    $Msg = "The password must contain at least one lower case character";
                                    $passwordFlag=  false;
                                }
                                else if(!preg_match('/[~!@#$%^&*(),.?":{}|<>|;\'_+]/', $password)){
                                    $Msg = "The password must contain at least one special character";
                                    $passwordFlag=  false;
                                }
                            }

                            if($passwordFlag)
                            {
                                $fieldArray = array("full_name"=>$name, "hos_id"=>$hos_id , "office_no"=>$office_no, "mobile_no"=>$contact_no,  "email"=>$email, "username"=>$username, "password"=>md5($password) , "group_id"=>$group_id);

                                $hos_id = $this->sql_model->insertRecord('inspection_hos', $fieldArray);
                                if ($hos_id) {

                                    $this->_data['msg'] = "HOS added successfully";
                                    $this->_data['response'] = "success";

                                    $this->session->set_flashdata("success","HOS added successfully");
                                    redirect("/admin/group_hos/add_hos");
                                } else {
                                    $this->_data['msg'] = "There is something wrong, try again";
                                    $this->_data['response'] = "error";
                                }
                            }else{
                                $this->_data['msg'] =$Msg;
                                $this->_data['response'] = "error";
                                $this->_data['data'] = $_POST;
                            }


                        }else{
                            $this->_data['msg'] = "Mandatory parameters are missing";
                            $this->_data['response'] = "error";
                            $this->_data['data'] = $_POST;
                        }

                    }
                }
            }


            $this->_data["groups"] =  $this->admin_model->get_table_colums("admin_groups");


            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/admin_groups/add_hos', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
        else
        {
            $this->load->view("admin/404");
        }
    }


    function  edit_hos($hos_id="")
    {
        if(is_granted("itadmin")) {

            $this->_data['msg'] = "";
            $this->_data['response'] = "";


            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if ($this->input->post("username", true) && $this->input->post("hos_id", true)) {
                    $hos_id =  $this->input->post("id", true);
                    if ($this->input->post("username", true) == "" || $this->input->post("hos_id", true) == "") {
                        $this->_data['msg'] = "Mandatory parameters are missing";
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    } else {

                        $name = (isset($_POST["name"]) && $_POST["name"]!="")?$this->input->post("name", true):"";
                        $hos_vms_id = (isset($_POST["hos_id"]) && $_POST["hos_id"]!="")?$this->input->post("hos_id", true):"";
                        $office_no = (isset($_POST["office_cont_no"]) && $_POST["office_cont_no"]!="")?$this->input->post("office_cont_no", true):"";
                        $contact_no = (isset($_POST["contact_no"]) && $_POST["contact_no"]!="")?$this->input->post("contact_no", true):"";
                        $email = (isset($_POST["email"]) && $_POST["email"]!="")?$this->input->post("email", true):"";
                        $username = (isset($_POST["username"]) && $_POST["username"]!="")?$this->input->post("username", true):"";
                        $password = (isset($_POST["password"]) && $_POST["password"]!="")?$this->input->post("password", true):"";
                        $group_id = (isset($_POST["group_id"]) && $_POST["group_id"]!="")?$this->input->post("group_id", true):"";
                        $is_active = (isset($_POST["is_active"]) && $_POST["is_active"]!="")?$this->input->post("is_active", true):"";
                        $password = (isset($_POST["password"]) && $_POST["password"]!="")?$this->input->post("password", true):"";
                        $Msg = "";
                        $passwordFlag= true;

                        if($name!="" && $username!="" && $hos_id!="")
                        {

                            if($password!="")
                            {
                                if (strlen($password) < 8) {
                                    $Msg = "The password must be 12 characters long.";
                                    $passwordFlag=  false;

                                } else if (strtolower($password) == $password) {
                                    $Msg = "The password must contain at least one upper case character";
                                    $passwordFlag=  false;

                                } else if (strtoupper($password) == $password) {
                                    $Msg = "The password must contain at least one lower case character";
                                    $passwordFlag=  false;
                                }else if(!preg_match('/[~!@#$%^&*(),.?":{}|<>|;\'_+]/', $password)){
                                    $Msg = "The password must contain at least one special character";
                                    $passwordFlag=  false;
                                }
                            }

                            if($passwordFlag){
                                $fieldArray = array("full_name"=>$name, "hos_id"=>$hos_vms_id , "office_no"=>$office_no,"mobile_no"=>$contact_no, "email"=>$email, "username"=>$username , "group_id"=>$group_id, "is_active"=>$is_active);

                                if(isset($password) && $password!="")
                                {
                                    $fieldArray["password"] = md5($password);

                                }


                                if ($this->sql_model->updateRecord('inspection_hos', $fieldArray, array("id"=>$hos_id))) {

                                    $this->_data['msg'] = "HOS updated successfully";
                                    $this->_data['response'] = "success";

                                    $this->session->set_flashdata("success","HOS updated successfully");
                                    redirect("/admin/group_hos/edit_hos/".$hos_id);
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
                            $this->_data['msg'] = "Mandatory parameters are missing";
                            $this->_data['response'] = "error";
                            $this->_data['data'] = $_POST;
                        }
                    }
                }
            }


            if($hos_id!="" && is_numeric($hos_id)){
                $this->_data["data"] =  $this->sql_model->get_table_colums("inspection_hos", "*", " WHERE id = ".$hos_id."", true);
                $this->_data["groups"] =  $this->sql_model->get_table_colums("admin_groups");

                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/admin_groups/edit_hos', $this->_data);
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
            $subq =  (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"])) ? " AND id != ".$this->input->post("id", true)."":"";

            if($username!="")
            {
                $data = $this->sql_model->get_table_colums("inspection_hos", "id", " WHERE  username = '".$username."' ".$subq."", true);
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

