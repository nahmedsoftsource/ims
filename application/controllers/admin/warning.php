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

class Warning extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public

    function __construct()
    {
        parent::__construct();
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->library("pagination");
        $this->load->helper("url");
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_group_id =  $this->_admin_profile["group_id"];
        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");
    }




    function  index()
    {


       /* $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] = $this->admin_model->getWarnings();

        $this->_data['companies'] = $this->sql_model->get_table_colums('companies', 'id, company_name');

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/warning/warning_listing', $this->_data);
        $this->load->view('admin/footer', $this->_data);*/
        $this->load->view("admin/404");


    }

    function filter_warning_by_company()
    {
       /* $company_id = $this->input->post('company_id');
        $this->_data['data'] = $this->admin_model->getWarnings('', $company_id);
        $this->load->view('admin/warning/warning_listing_ajax', $this->_data);*/
        $this->load->view("admin/404");
    }

    function  add_violation()
    {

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
        $this->load->view("admin/404");
    }

    function  edit_violation($id='')
    {

        /*$this->_data['msg'] = "";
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
        $this->load->view("admin/404");
    }


    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

