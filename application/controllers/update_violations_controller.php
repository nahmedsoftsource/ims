<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class update_violations_controller extends CI_Controller {
	protected $_data 				= array();
	protected $_admin_profile 		= array();

	public function __construct()
	{
		parent::__construct();

		$this->load->model('admin/sql_model');
		$this->load->model('admin/vms_violation_model');
    }

	public function index()
	{
        echo "Access Denied";
    }

    function updateViolations()
    {
        $this->vms_violation_model->updateViolationsFromVMS();
    }

    function  setChecklistForHH()
    {
		
		die("Access denied");  

        $alreadyQuestions = $this->sql_model->get_table_colums("questions", " id ", " WHERE list_id = 15" );



        if(is_array($alreadyQuestions) && count($alreadyQuestions) >0)
        {
            echo "questions already exists";
        }
        else{

            $offenseCodes = "8101,8102,8103,8104,8105,8106,8107,8108,8109,8110,8111,8112,8113,8114,8115,8116,8117,8118,8119,8120,8121,8122,8123,8124,8125,8126,8127";
            $hhOffenseCode = explode(",", $offenseCodes);
            $typeID = $this->sql_model->insertRecord("company_types", array("id"=>14,"type_name"=>" بيوت العطلات"));
            $listID = $this->sql_model->insertRecord("questionnaire_list", array("id"=>15,"category_id"=>$typeID,"list_title"=>" بيوت العطلات"));

            $hhActivityCode = $this->sql_model->get_table_colums("activity_codes", " id ", " WHERE activity_code = '551010'" , true);
            $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>$hhActivityCode["id"]));


            foreach ($hhOffenseCode as $violationCode)
            {
                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id", " WHERE violation_code = ".$violationCode."" , true);

                if(is_array($vioData) && count($vioData) >0)
                {
                    $questionArray = array('question_desc' => $vioData["violation_name_arabic"], 'list_id' => $listID);

                    $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                    if($questionID)
                    {
                        $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                        $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                        $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                        $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                        $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
                        $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$vioData["id"]);

                        $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                        $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );

                    }



                }
            }

        }



    }


	##########################################Login Admin############################################

	function output($data)
	{
		header('Content-type: application/json');
		echo json_encode($data);
	}
}
/* End of file login.php */
/* Location: ./application/controllers/admin/Login.php */