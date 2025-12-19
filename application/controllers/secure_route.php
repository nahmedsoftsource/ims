<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Secure_route extends CI_Controller {
	protected $_data 				= array();

	public function __construct()
	{

       parent::__construct();

		$this->load->model('admin/sql_model');
		$this->load->model('secure_model');

    }

	public function index()
	{
        echo "Access Denied";
    }

    function grant_permissions()
    {

        if($this->input->get("token", true) && $this->input->get("status", true))
        {

            $token = $this->input->get("token", true);
            $status = $this->input->get("status", true);

            $tokenData =  $this->sql_model->get_table_colums("non_permit_requests", "id, companyID, inspectorID, categoryID", " WHERE requestToken = '".$token."' AND  isUsed=0", true);

            if(is_array($tokenData) && count($tokenData) > 0)
            {

                if($status == "approved")
                {
                    $listData = $this->sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$tokenData["categoryID"].'', true);




                    $taskType = $this->sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                    $taskFields = array('company_id'=>$tokenData["companyID"], 'list_id'=>$listData['id'],
                        'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d h:i:s', time()), 'task_status'=>'notstarted',
                    );


                    if($tokenData["inspectorID"]!=""){
                        $inspectorGroupData = $this->sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$tokenData["inspectorID"]."", true);
                        if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                            $taskFields["group_id"] = $inspectorGroupData["group_id"];
                        }
                    }


                    if(is_array($taskType) && isset($taskType['id']))
                        $taskFields['inspection_type_id'] = $taskType['id'];

                      $task_id = $this->sql_model->insertRecord('tasks', $taskFields);

                    if ($task_id) {

                        if($this->sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$tokenData["inspectorID"])))
                        {

                            $this->sql_model->updateRecord("non_permit_requests", array("isUsed"=>1), array("id"=>$tokenData["id"]));

                            $insData = $this->sql_model->get_table_colums("inspectors", "first_name, device_token, active_lang", " WHERE id = ".$tokenData["inspectorID"]."", true);

                            $companyData = $this->sql_model->get_table_colums("companies", "company_name, company_name_arabic", " WHERE id = ".$tokenData["companyID"]."", true);



                            $not_msg = $companyData["company_name"]." inspection task has been assigned to you.";
                            $msg = $companyData["company_name"]." inspection task has been assigned to you.";
                            $msg_ar = "   تم تعيينك لمهمة تفتيش ".$companyData["company_name_arabic"];
                            if($insData["active_lang"] == "arabic" ){
                                $not_msg ="   تم تعيينك لمهمة تفتيش ".$companyData["company_name_arabic"];
                            }

                            $badgeNo = $this->secure_model->calculateBadgeNumber($tokenData["inspectorID"]);
                            $this->sql_model->sendNotifications($insData["device_token"], $not_msg, $badgeNo);
                            $this->sql_model->insertRecord("notifications", array("user_id"=>$tokenData["inspectorID"], "msg"=>$msg, "msg_ar"=>$msg_ar));
                            echo "Permissions granted successfully";
                        }else{
                            echo "Bad request";
                        }


                    } else {
                        echo "Bad request";
                    }
                }else{
                    $this->sql_model->updateRecord("non_permit_requests", array("isUsed"=>1), array("id"=>$tokenData["id"]));
                    $tokenData =  $this->sql_model->get_table_colums("non_permit_requests", "id, companyID, inspectorID, categoryID", " WHERE requestToken = '".$token."'", true);

                    $insData = $this->sql_model->get_table_colums("inspectors", "first_name, device_token, active_lang", " WHERE id = ".$tokenData["inspectorID"]."", true);

                    $companyData = $this->sql_model->get_table_colums("companies", "company_name, company_name_arabic", " WHERE id = ".$tokenData["companyID"]."", true);


                    $not_msg = $companyData["company_name"]." HOS rejected your permission request.";
                    $msg = $companyData["company_name"]." HOS rejected your permission request.";

                    $msg_ar = "  رفض رئيس طلب الإذن الخاص بك".$companyData["company_name_arabic"];
                    if($insData["active_lang"] == "arabic" ){
                        $not_msg = "  تم رفض طلبك من طرف رئيس القسم".$companyData["company_name_arabic"];
                    }

                    $badgeNo = $this->secure_model->calculateBadgeNumber($tokenData["inspectorID"]);
                    $this->sql_model->sendNotifications($insData["device_token"], $not_msg, $badgeNo);
                    $this->sql_model->insertRecord("notifications", array("user_id"=>$tokenData["inspectorID"], "msg"=>$msg, "msg_ar"=>$msg_ar));



                    echo "Request rejected successfully";

                }




            }
            else
            {
                echo "Invalid token";
            }
        }
        else
        {
            echo "Access denied!";
        }
    }
	##########################################Login Admin############################################


}
/* End of file login.php */
/* Location: ./application/controllers/admin/Login.php */