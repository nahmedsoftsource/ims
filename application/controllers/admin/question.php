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

class Question extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public

    function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'question');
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

    function  question_list()
    {

       if(is_granted())
       {
           $config = array();
           $config["base_url"] = base_url() . "admin/question/question_list";
           $config["total_rows"] = $this->sql_model->countRecord('questionnaire_list', 'id');
           $config["per_page"] = 20;
           $config["uri_segment"] = 4;
           $this->pagination->initialize($config);
           $this->_data['links'] = $this->pagination->create_links();
           $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
           $this->_data['tab'] = "questions";

           $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
           $this->_data['data'] = $this->admin_model->getQuestionsList($config["per_page"], $page, $this->_group_id);


           $this->load->view('admin/header', $this->_data);

           $this->load->view('admin/questions/question_listing', $this->_data);
           $this->load->view('admin/footer', $this->_data);

       }else{
           $this->load->view('admin/404');
       }


    }

    function  view_list_questions($list_id='')
    {


        if(is_granted())
        {
            $companyTypeID = "";
            $dstFlag = false;

            if($list_id!="" && is_numeric($list_id))
            {
                $companyType = $this->sql_model->get_table_colums("questionnaire_list", "category_id", " where id = ".$list_id."", true);


                if(is_array($companyType) && isset($companyType["category_id"]) && $companyType["category_id"]!="")
                {
                    $companyTypeID= $companyType["category_id"];

                    $companyTypeData = $this->sql_model->get_table_colums("company_types", "is_dst_category", " where id = ".$companyType["category_id"]."", true);

                    if(isset($companyTypeData["is_dst_category"]) && $companyTypeData["is_dst_category"]==1)
                    {
                        $dstFlag= true;
                    }
                }




                $this->_data["list_id"]= $companyTypeID;
                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                //$this->_data['data'] = $this->admin_model->get_list_questions($list_id);

                $data = $this->admin_model->get_list_questions($list_id,'', '', $dstFlag);


                $classification_flag="";
                $selectedPage = "admin/questions/list_questions";
                if(isset($data["is_classification_list"]) && $data["is_classification_list"]=="yes")
                {
                    $selectedPage = "admin/questions/classification_list_questions";
                    $classification_flag=$data["is_classification_list"];
                    $this->_data["is_classification_list"]="yes";
                    unset($data["is_classification_list"]);
                    $whereClause =  (isset($companyTypeID) && $companyTypeID!="")?" where categoryID = ".$companyTypeID."":"";
                    $this->_data["classification_categories"] = $this->sql_model->get_table_colums("classification_categories", "*", $whereClause);

                }

                if(!$dstFlag)
                {
                    $this->_data['data'] = $this->aasort($data,"violation_count");
                }else{
                    $this->_data['data'] = $data;
                }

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
                $this->load->view($selectedPage, $this->_data);
                $this->load->view('admin/footer', $this->_data);
            }
            else
            {
                echo "Access denied";
            }
        }else
        {
            $this->load->view('admin/404');
        }
    }

    private function aasort (&$array, $key) {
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

    function render_inspector_list()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $list_id = (isset($_POST["list_id"]) && $_POST["list_id"]!="" && is_numeric($_POST["list_id"]))?$this->input->post("list_id", true):"";
                $this->_data['list_data']= array();
                if($list_id!="")
                {
                    $this->_data['list_data'] = $this->admin_model->get_details_by_id('questionnaire_list', $list_id);
                }
                $this->_data['list_data'] = $this->admin_model->get_details_by_id('questionnaire_list', $list_id);
                //$this->_data['assigned_data'] = $this->admin_model->get_assigned_list("", "", " WHERE ial.list_id=" . $list_id . "");
                $this->_data['assigned_data'] = array();
                $this->_data['inspectors'] = $this->admin_model->getInspector('', '', $list_id);
                $this->load->view('admin/questions/ajax_inpector_view', $this->_data);

            }else{
                $this->load->view('admin/404');
            }
        }
        else{
            echo "Access denied";
        }


    }
    function  question_record()
    {
        $this->load->view('admin/404');
       /* if(is_granted())
        {
            $config = array();
            $config["base_url"] = base_url() . "admin/question/question_record";
            $config["total_rows"] = $this->sql_model->countRecord('questions', 'id');
            $config["per_page"] = 20;
            $config["uri_segment"] = 4;
            $this->pagination->initialize($config);
            $this->_data['links'] = $this->pagination->create_links();
            $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
            $this->_data['tab'] = "questions";

            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['data'] = $this->admin_model->getActualQuestionsList($config["per_page"], $page);

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/questions/actual_question_listing', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else
        {
            $this->load->view('admin/404');
        }*/

    }

    function question_details($id="")
    {
        $this->load->view('admin/404');
       /* if(is_granted())
        {
            if($id!="" && is_numeric($id))
            {

                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

                $this->_data['question_data'] = $this->admin_model->get_details_by_id('questions', $id);
                $this->_data['data'] = $this->admin_model->get_list_questions($this->_data['question_data']['list_id'], false, $id);


                //$this->_data['assigned_data'] = $this->admin_model->get_assigned_list("","", " WHERE ial.list_id=".$list_id."");
                $this->_data['assigned_data'] = "";
                // $this->_data['inspectors'] =  $this->admin_model->getInspector('', '', $list_id);


                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/questions/question_details', $this->_data);
                $this->load->view('admin/footer', $this->_data);

            }
            else
            {
                echo "Access denied";
            }
        }else
        {
            $this->load->view('admin/404');
        }*/


    }
    function  add_list()
    {
        $this->load->view('admin/404');
       /* if(is_granted())
        {
            $this->_data['msg'] = "";
            $this->_data['response'] = "";


            if(isset($_POST['list_title'])) {
                if ($_POST['list_title'] == "") {
                    $this->_data['msg'] = "Mandatory fields are missing";
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;
                } else {
                    $qlist = $this->sql_model->get_table_colums('questionnaire_list', 'id', "  WHERE category_id=".$_POST['category_id']." AND list_title='".$_POST['list_title']."'", true);
                    if(is_array($qlist) && count($qlist)>0)
                    {
                        $this->_data['msg'] = "Inspection list already present";
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    }
                    else
                    {
                        $id = $this->sql_model->insertRecord('questionnaire_list', $_POST);
                        if ($id) {
                            $this->_data['id'] = $id;

                            $this->_data['msg'] = "List added successfully";
                            $this->_data['response'] = "success";

                            $this->session->set_flashdata("success", "List added successfully");
                            $this->session->set_flashdata("id", $id);
                            redirect("/admin/question/add_list");
                        } else {
                            $this->_data['msg'] = "There is something wrong, try again";
                            $this->_data['response'] = "error";
                        }
                    }


                }
            }


            $this->_data['tab'] = "questions";

            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['company_types'] = $this->sql_model->get_table_colums('company_types', '*');


            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/questions/add_list', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
        else
        {
            $this->load->view('admin/404');
        }*/

    }
    function  add_question($list_id='')
    {
        $this->load->view('admin/404');
      /*  if(is_granted())
        {
            $this->_data['msg'] = "";
            $this->_data['response'] = "";

            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $this->_data['list'] = $this->admin_model->getQuestionsList();
            if($list_id!="")
            {
                $this->_data['list_data'] = $this->admin_model->get_details_by_id('questionnaire_list', $list_id);
                $this->_data['data'] = $this->admin_model->get_list_questions($list_id);


            }
            $this->_data['violations'] = $this->sql_model->get_table_colums('violations', 'id, violation_name, violation_code');

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/questions/add_question', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else{
            $this->load->view('admin/404');
        }*/

    }

    function  edit_question($question_id="")
    {
        $this->load->view('admin/404');
       /* if(is_granted())
        {
            if($question_id!="" && is_numeric($question_id))
            {
                $this->_data['msg'] = "";
                $this->_data['response'] = "";

                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

                $this->_data['list'] = $this->admin_model->getQuestionsList();
                $this->_data['violations'] = $this->sql_model->get_table_colums('violations', 'id, violation_name, violation_code');
                $data = $this->sql_model->get_table_colums('questions','*', ' WHERE id = '.$question_id.'');
                $data[0]['options'] = $this->admin_model->get_question_options($question_id);
                $this->_data['data'] = $data;


                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/questions/edit_question', $this->_data);
                $this->load->view('admin/footer', $this->_data);

            }
            else
            {
                echo "Access denied";
            }
        }else
        {
            $this->load->view('admin/404');
        }*/



    }

    function  render_question_list_ajax()
    {
        $this->load->view('admin/404');
        /*$list_id = $_POST['list_id'];

        $this->_data['data'] = $this->admin_model->get_list_questions($list_id);
        $this->load->view('admin/questions/live_view_listing', $this->_data);*/

    }
    
    function save_questions()
    {
        $this->load->view('admin/404');
       /*if(is_granted())
       {
           parse_str($_POST['formdata'], $data);
           $lis_id = $data['list_id'];
           $flag_code  = array();
           $violation_flag_code = $data['flag_violation_code'];

           if(is_array($violation_flag_code) && count($violation_flag_code)>0)
           {
               foreach($violation_flag_code as $code)
               {
                   if($code!="")
                   {
                       $flag_code[] = $code;
                   }
               }
           }
           if(is_array($data['question']))
           {
               foreach($data['question'] as $key=>$value)
               {
                   $question_id = $this->sql_model->insertRecord('questions', array('list_id'=>$lis_id, 'question_desc'=>$value['title']));

                   $labels = array();
                   $type = array();
                   $inner = array();
                   $desc = array();
                   $req  = array();

                   $labels  =  $value['label'];
                   $option_type   =  array();
                   $inner  =  $value['type'];
                   $desc   =  $value['hdesc'];
                   $req    =  $value['req'];


                   $element_type = array();
                   $counter = 0;

                   $type_arr = array();

                   $type_key= "";
                   $counter_key = 0;
                   foreach ($inner as $type)
                   {
                       if(isset($type['title']))
                       {
                           $type_key =  $type['title'];
                           $counter_key++;
                       }

                       if (isset($type['label'])) {
                           //$type_arr['label'] = $type['label'];
                       } else if (isset($type['value'])) {
                           $type_arr['value'] = $type['value'];
                       }else if (isset($type['select'])) {
                           $type_arr['select'] = $type['select'];
                       } else if (isset($type['violation'])) {
                           $type_arr['violation'] = $type['violation'];
                           $key_t = $type_key."-".$counter_key;
                           $element_type[$key_t][$counter] = $type_arr;
                           $counter++;

                           $type_arr = array();
                       }


                   }


                   $insert_counter =0;
                   foreach($element_type as $key=>$op_type)
                   {
                       $extract_key = explode("-", $key);
                       $key = $extract_key[0];
                       $required = 0;
                       if($req[$insert_counter]==1)
                           $required = 1;

                       $fields = array('question_id'=>$question_id,  'option_type'=>$key, 'is_required'=>$required, 'option_label'=>$labels[$insert_counter]);

                       if ($key == "flag") {
                           if (is_array($flag_code) && count($flag_code) > 0) {
                               $fields['violation_code'] = array_pop($flag_code);
                           }
                       }

                       $option_id =  $this->sql_model->insertRecord('question_options', $fields);
                       if ($key == "radio" || $key == "checkbox" || $key == "drop_down")
                       {

                           foreach($op_type as $extra_opt)
                           {

                               if(isset($extra_opt['value']) && $extra_opt['value']!="")
                               {
                                   $is_selected= 0;
                                   if($extra_opt['select']==1)
                                       $is_selected = 1;
                                   $extra_fields = array('option_id'=>$option_id,'value'=>$extra_opt['value'], 'is_selected'=>$is_selected, 'violation_id'=>$extra_opt['violation']);
                                   $this->sql_model->insertRecord('question_extra_option', $extra_fields);
                               }
                           }
                       }

                       $insert_counter++;
                   }
               }
           }

           $this->_data['response'] = "success";
           $this->output($this->_data);
       }
        else{
            $this->load->view('admin/404');
        }*/

    }


    function update_questions()
    {
        $this->load->view('admin/404');

      /*  if(is_granted())
        {
            parse_str($_POST['formdata'], $data);
            $lis_id = $data['list_id'];
            $question_id = $data['question_id'];


            if(is_array($data['question']))
            {

                $value = $data['question'][0];

                $this->sql_model->updateRecord('questions', array('list_id'=>$lis_id, 'question_desc'=>$value['title']), array('id'=>$question_id));
                $this->sql_model->deleteRecord('question_options', array('question_id'=>$question_id));

                $labels = array();
                $type = array();
                $inner = array();
                $desc = array();
                $req  = array();

                $labels  =  $value['label'];
                $option_type   =  array();
                $inner  =  $value['type'];
                $desc   =  $value['hdesc'];
                // $req    =  $value['req'];

                $element_type = array();
                $counter = 0;

                $type_arr = array();


                $type_key = "";
                $counter_key = 0;
                foreach ($inner as $type) {
                    if (isset($type['title'])) {
                        $type_key = $type['title'];
                        $counter_key++;
                    }

                    if (isset($type['label'])) {
                        //$type_arr['label'] = $type['label'];
                    } else if (isset($type['value'])) {
                        $type_arr['value'] = $type['value'];
                    } else if (isset($type['select'])) {
                        $type_arr['select'] = $type['select'];
                    } else if (isset($type['violation'])) {
                        $type_arr['violation'] = $type['violation'];
                        $key_t = $type_key . "-" . $counter_key;
                        $element_type[$key_t][$counter] = $type_arr;
                        $counter++;

                        $type_arr = array();
                    }


                }

                $insert_counter =0;
                foreach($element_type as $key=>$op_type)
                {

                    $extract_key = explode("-", $key);
                    $key = $extract_key[0];

                    $required = 0;
                    if($req[$insert_counter]==1)
                        $required = 1;

                    $fields = array('question_id'=>$question_id,  'option_type'=>$key, 'is_required'=>$required,  'option_label'=>$labels[$insert_counter]);


                    $option_id =  $this->sql_model->insertRecord('question_options', $fields);

                    if ($key == "radio" || $key == "checkbox" || $key == "drop_down")
                    {

                        foreach($op_type as $extra_opt)
                        {

                            if(isset($extra_opt['value']) && $extra_opt['value']!="")
                            {
                                $is_selected= 0;
                                if($extra_opt['select']==1)
                                    $is_selected = 1;
                                $extra_fields = array('option_id'=>$option_id,'value'=>$extra_opt['value'], 'is_selected'=>$is_selected, 'violation_id'=>$extra_opt['violation']);
                                $this->sql_model->insertRecord('question_extra_option', $extra_fields);
                            }
                        }
                    }

                    $insert_counter++;
                }

            }

            $this->_data['response'] = "success";
            $this->output($this->_data);
        }else{
            $this->load->view('admin/404');
        }*/


    }

    function  edit_list($id='')
    {
        $this->load->view('admin/404');

      /*  if(is_granted())
        {
            if($id !="" && is_numeric($id))
            {
                $this->_data['msg'] = "";
                $this->_data['response'] = "";


                if (isset($_POST['list_title']) && isset($_POST['id'])) {
                    if ($_POST['list_title'] == "") {
                        $this->_data['msg'] = "Mandatory fields are missing";
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    } else {

                        $id = $_POST['id'];
                        unset($_POST['id']);

                        $qlist = $this->sql_model->get_table_colums('questionnaire_list', 'id', "  WHERE  id!=".$id." AND  category_id=" . $_POST['category_id'] . " AND list_title='".$_POST['list_title']."'", true);
                        if (is_array($qlist) && count($qlist) > 0) {
                            $this->_data['msg'] = "Inspection list already present";
                            $this->_data['response'] = "error";
                            $this->_data['data'] = $_POST;
                        } else {
                            if ($this->sql_model->updateRecord('questionnaire_list', $_POST, array('id' => $id))) {
                                $this->_data['msg'] = "List updated successfully";
                                $this->_data['response'] = "success";

                                $this->session->set_flashdata("success", "List updated successfully");
                                $this->session->set_flashdata("id", $id);
                                redirect("/admin/question/edit_list/" . $id);
                            } else {
                                $this->_data['msg'] = "There is something wrong, try again";
                                $this->_data['response'] = "error";
                            }
                        }


                    }
                }

                $this->_data['tab'] = "questions";

                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->_data['id'] =  $id;
                $this->_data['data'] =  $this->admin_model->get_details_by_id('questionnaire_list', $id);
                $this->_data['company_types'] = $this->sql_model->get_table_colums('company_types', '*');

                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/questions/edit_list', $this->_data);
                $this->load->view('admin/footer', $this->_data);

            }
            else{
                echo "Access denied";
            }
        }
        else
        {
            $this->load->view('admin/404');
        }*/


    }


    function assign_list_to_inspector_ajax()
    {
        $this->load->view('admin/404');

      /*  if(is_granted())
        {
            parse_str($_POST['formdata'], $data);
            $msg = "";
            if(isset($data['inspector']) && count($data['inspector'])>0)
            {
                $list_id = $data['list_id'];
                foreach($data['inspector'] as $inspector_id)
                {
                    $condition = " WHERE `list_id` = " . $list_id . " AND `inspector_id` = " . $inspector_id . "";
                    $is_assigned = $this->sql_model->countRecord('inspector_assigned_list', 'id', $condition);

                    if ($is_assigned <1) {
                        if ($this->sql_model->insertRecord('inspector_assigned_list', array('list_id' => $list_id, 'inspector_id' => $inspector_id))) {
                            $this->_data['response'] = "success";

                        } else {
                            $this->_data['response'] = "error";
                            $this->_data['msg'] = "There is something wrong!";

                        }
                    }
                    else
                    {

                        $inspector_data =$this->admin_model->get_details_by_id('inspectors', $inspector_id);
                        $msg .= "List already assigned to ".$inspector_data['first_name']." ".$inspector_data['last_name']." <br/>";

                    }

                }
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Please select inspector!";
            }

            if($msg!="")
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] =  $msg;
            }

            $this->output($this->_data);
        }else
        {
            $this->load->view('admin/404');
        }*/

    }

    function updateFollowUpStatus()
    {
        if(is_granted())
        {
            $questionID = (isset($_POST["questionID"]) && is_numeric($_POST["questionID"]))?trim($this->input->post("questionID", true)):"";
            $isfollowup = (isset($_POST["isfollowup"]) && ($_POST["isfollowup"]==1 || $_POST["isfollowup"]==0))?$this->input->post("isfollowup", true):"";
            $duration = (isset($_POST["duration"]) )?$this->input->post("duration", true):"";

            if($questionID!="" &&  $isfollowup!="" && $duration!="")
            {
                if($this->sql_model->updateRecord("questions", array("is_followup"=>$isfollowup, "followup_period"=>$duration), array("id"=>$questionID)))
                {
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] = "error";
                }
            }else{
                $this->_data["response"] = "error";
            }




        }
        else
        {
            $this->_data["response"] = "error";
        }

        $this->output($this->_data);
    }

    
    function updateChecklistColorCode()
    {
        if(is_granted())
        {
            $id = (isset($_POST["id"]) && is_numeric($_POST["id"]))?trim($this->input->post("id", true)):"";
            $code = (isset($_POST["code"]) && $_POST["code"]!="" && $this->validateHexColorCode($_POST["code"]) )?$this->input->post("code", true):"";

            if($id!="" &&  $code!="")
            {
                if($this->sql_model->updateRecord("questionnaire_list", array("colorCode"=>$code, ), array("id"=>$id)))
                {
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] = "error";
                }
            }else{
                $this->_data["response"] = "error";
            }
        }
        else
        {
            $this->_data["response"] = "error";
        }

        $this->output($this->_data);
    }

    
    function validateHexColorCode($colorCode) {
        // Regular expression to match a valid hexadecimal color code
        $pattern = '/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/';
        
        // Check if the color code matches the pattern
        return preg_match($pattern, $colorCode) === 1;
    }
    
    function manage_categories($listID="")
    {

        $this->_data["listID"]= $listID;
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data["data"]= $this->admin_model->getClassificationCategoriesListWithQuestions($listID);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/questions/manage_categories_listing', $this->_data);
        $this->load->view('admin/footer', $this->_data);


    }

    function edit_assigned_questions($category_id="", $listID="")
    {


        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $category_id= $this->input->post("id", true);
            $listID= (isset($_POST["listID"]) && $_POST["listID"]!="" && is_numeric($_POST["listID"]))?$this->input->post("listID", true):"";
            if(isset($_POST["questions"]) && is_array($_POST["questions"]) && count($_POST["questions"]) >0  && isset($_POST["id"]))
            {
                $questions =  $this->input->post("questions", true);
                $this->sql_model->updateRecord("questions", array("classification_category_id"=>NULL), array("classification_category_id"=>$category_id));

                foreach ($questions as $questionID)
                {
                    $this->sql_model->updateRecord("questions", array("classification_category_id"=>$category_id), array("id"=>$questionID));
                }

                $this->session->set_flashdata("success", lang("assigned_success"));
                redirect("/admin/question/edit_assigned_questions/" . $category_id."/".$listID);


            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Please select at least one question!";
            }
        }
        if($category_id!="" && is_numeric($category_id))
        {
            $this->_data["id"]= $category_id;
            $this->_data["listID"]= (isset($listID) && $listID!="" && is_numeric($listID))?$listID:"";
             $whereClause = (isset($listID) && $listID!="" && is_numeric($listID))?" WHERE id=".$listID."":" where classification_flag=1";
             $ListData = $this->sql_model->get_table_colums("company_types", "id", $whereClause, true);

            $questionListID = "";
            if(isset($ListData["id"]) && is_numeric($ListData["id"]) && $ListData["id"] > 0)
            {
                $questionListData = $this->sql_model->get_table_colums("questionnaire_list", "id", " where category_id=".$ListData["id"]."", true);

                if(isset($questionListData["id"]) && is_numeric($questionListData["id"]) && $questionListData["id"] >0)
                {
                    $questionListID=$questionListData["id"];
                }


            }
            $assignQuestionsList=array();
            $assigned_questions = $this->sql_model->get_table_colums("questions", "id", " where classification_category_id=".$category_id."");

            if(is_array($assigned_questions) && count($assigned_questions) >0)
            {
                foreach ($assigned_questions as $assigned_question)
                {
                    $assignQuestionsList[] = $assigned_question["id"];
                }
            }
            $this->_data["assignedQuestions"]=$assignQuestionsList;
            if($questionListID!=""){
                $this->_data["questions_list"] = $this->admin_model->getQuestionListByListID($questionListID, $category_id);
                //$this->_data["questions_list"] = $this->sql_model->get_table_colums("questions", "id, question_desc", " where list_id=".$questionListID." and ( classification_category_id=".$category_id." OR classification_category_id is null  OR classification_category_id=0 )");
            }
            $this->_data["data"] = $this->sql_model->get_table_colums("classification_categories", "*", " where id=".$category_id."", true);


            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/questions/edit_assigned_questions', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
    }

    function add_new_category($listID="")
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            if($this->input->post("name")!="" && $this->input->post("name_arabic")!="")
            {
                $name = $this->input->post("name", true);
                $listID = (isset($_POST["listID"]) && $_POST["listID"]!="" && is_numeric($_POST["listID"]))?$this->input->post("listID", true):"";
                $name_arabic = $this->input->post("name_arabic", true);

                $fieldArray =  array("name"=>$name, "name_arabic"=>$name_arabic);
                if(isset($listID) && $listID!="" && is_numeric($listID))
                {
                    $fieldArray["categoryID"]= $listID;
                }

                if($this->sql_model->insertRecord("classification_categories",$fieldArray))
                {
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("category_added"));
                    redirect("/admin/question/add_new_category/".$listID);
                }else{
                    $this->_data["response"]= "error";
                    $this->_data["msg"]= lang("nav_general_error_msg");
                }

                //added_success_msg
            }else{
                $this->_data["data"]= $_POST;
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
            }
        }

        $this->_data["listID"]= (isset($listID) && is_numeric($listID))?$listID:"";
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/questions/add_classification_category', $this->_data);
        $this->load->view('admin/footer', $this->_data);

    }

    function edit_classification_category($category_id="", $listID="")
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $category_id= $this->input->post("id", true);
            $listID= (isset($_POST["listID"]) && $_POST["listID"]!="" && is_numeric($_POST["listID"]))?$this->input->post("listID", true):"";
            if($this->input->post("name")!="" && $this->input->post("name_arabic")!="")
            {
                $name = $this->input->post("name", true);
                $name_arabic = $this->input->post("name_arabic", true);
                if($this->sql_model->updateRecord("classification_categories", array("name"=>$name, "name_arabic"=>$name_arabic), array("id"=>$category_id)))
                {
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("category_updated"));
                    redirect("/admin/question/edit_classification_category/".$category_id."/".$listID);
                }else{
                    $this->_data["response"]= "error";
                    $this->_data["msg"]= lang("nav_general_error_msg");
                }

                //added_success_msg
            }else{
                $this->_data["data"]= $_POST;
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
            }
        }

        if($category_id!="" && is_numeric($category_id) && $category_id>0)
        {
            $this->_data["listID"]= (isset($listID) && $listID!="" && is_numeric($listID))?$listID:"";
            $this->_data["category_id"]= (isset($category_id) && $category_id!="" && is_numeric($category_id))?$category_id:"";
            $this->_data["data"] = $this->sql_model->get_table_colums("classification_categories", "*", " where id=".$category_id."", true);
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/questions/edit_classification_category', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }else{
            $this->load->view('admin/404', $this->_data);
        }


    }

    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

