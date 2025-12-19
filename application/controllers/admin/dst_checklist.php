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

class Dst_checklist extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;


    public function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'question');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/dst_model');
        $this->load->model('admin/epermit_model');
        $this->load->model('admin/zone_model');
        $this->load->library("pagination");
        $this->load->helper("url");
        $this->load->library('email');

        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;

        if( $this->_admin_profile['admin_profile']["role"]!="dst")die("You are not allowed, Please contact with IT department for Group");

    }

    function  index()
    {
        $list_id= $this->_admin_profile["ListID"];
        $this->_data["list_id"]= $this->_admin_profile["CategoryID"];
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        //$this->_data['data'] = $this->admin_model->get_list_questions($list_id);
        $data = $this->admin_model->get_list_questions($this->_admin_profile["ListID"], "", "", "yes");



        $classification_flag="";
        if(isset($data["is_classification_list"]) && $data["is_classification_list"]=="yes")
        {

           $classification_flag=$data["is_classification_list"];
            $this->_data["is_classification_list"]="yes";

            unset($data["is_classification_list"]);
             $whereClause =  (isset($this->_admin_profile["CategoryID"]) && $this->_admin_profile["CategoryID"]!="")?" where categoryID = ".$this->_admin_profile["CategoryID"]."":"";

            $this->_data["classification_categories"] = $this->sql_model->get_table_colums("classification_categories", "*", $whereClause);



        }



        $this->_data['data'] = $data;//$this->aasort($data,"violation_count");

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



        //$this->_data['assigned_data'] = $this->admin_model->get_assigned_list("","", " WHERE ial.list_id=".$list_id."");
        $this->_data['assigned_data'] = "";
        $this->_data['inspectors'] =  $this->admin_model->getInspector('', '', $list_id);
        $this->_data['change_flag'] =  true;
        $this->load->view('admin/header', $this->_data);
        $this->load->view("admin/dst/tasks/classification_list_questions", $this->_data);
        $this->load->view('admin/footer', $this->_data);


    }


   private  function aasort (&$array, $key) {
        $sorter=array();
        $ret=array();
        reset($array);

        foreach ($array as $ii => $va) {
            $sorter[$ii]=$va[$key];
        }
        asort($sorter);
        foreach ($sorter as $ii => $va) {
            $ret[$ii]=$array[$ii];
        }
        $array=$ret;

        return  array_reverse($array);
        // return $array;
    }

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

