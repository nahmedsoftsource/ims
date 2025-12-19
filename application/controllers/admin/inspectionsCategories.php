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

class InspectionsCategories extends CI_Controller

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
      /* if(is_granted())
       {
           $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
           $this->_data['data'] = $this->admin_model->get_table_colums('company_types');

           $this->load->view('admin/header', $this->_data);
           $this->load->view('admin/company/type_listing', $this->_data);
           $this->load->view('admin/footer', $this->_data);

       }else
       {
        $this->load->view("admin/404");
       }*/
        $this->load->view("admin/404");

    }

     function  add_type()
    {
      /* if(is_granted())
       {
           $this->_data['msg'] = "";
           $this->_data['response'] = "";

           if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
           {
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
                           redirect("/admin/InspectionsCategories/add_type");
                       } else {
                           $this->_data['msg'] = "There is something wrong, try again";
                           $this->_data['response'] = "error";
                       }
                   }
               }
           }




           $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

           $this->load->view('admin/header', $this->_data);
           $this->load->view('admin/company/add_type', $this->_data);
           $this->load->view('admin/footer', $this->_data);
       }
        else{
            $this->load->view("admin/404");
        }*/

        $this->load->view("admin/404");
    }

    function  edit_type($id = '')
    {
       /* if(is_granted())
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
                        redirect("/admin/InspectionsCategories/edit_type/" . $id);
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

        }else
        {
            $this->load->view("admin/404");
        }*/

        $this->load->view("admin/404");


    }





    // ##################################Add Question#####################################################

    private  function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

