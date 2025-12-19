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

class Ranking extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public

    function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'ranking');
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

    }

    function company()
    {
       /* $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] = $this->admin_model->get_company_ranking();

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/ranking/company_ranking', $this->_data);
        $this->load->view('admin/footer', $this->_data);*/
        $this->load->view('admin/404', $this->_data);
    }
    function inspector()
    {
       /* $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] = $this->admin_model->get_inspector_ranking();

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/ranking/inspector_ranking', $this->_data);
        $this->load->view('admin/footer', $this->_data);*/
        $this->load->view('admin/404', $this->_data);
    }


    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

