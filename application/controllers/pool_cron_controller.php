<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Pool_cron_controller extends CI_Controller {
    protected $_data 				= array();
    protected $_admin_profile 		= array();

    public function __construct()
    {

        parent::__construct();

        $this->load->model('admin/sql_model');
        $this->load->model('admin/pool_model');

    }

    public function index()
    {
        echo "Access Denied";
    }



    function updatePool(){
        $this->releasePoolTasks();
        $this->reinitializePool();
    }
    function releasePoolTasks()
    {

        $pool_tasks = $this->pool_model->getPoolReleasedTasks();

        if(is_array($pool_tasks) && count($pool_tasks) >0)
        {
            foreach($pool_tasks as $task)
            {
                $this->sql_model->deleteRecord("task_inspectors", array("id"=>$task["assigned_task"]));
            }
        }
    }

    function reinitializePool()
    {
        // $today = date("Y-m-d", time());
        $poolrecord = $this->pool_model->getPoolSetting();

        if(is_array($poolrecord) && count($poolrecord) >0){







                $taskType = $this->sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Periodic'", true);

                foreach ($poolrecord as $data){



                     $PoolNotStartedTasks = $this->pool_model->getAllNotStartedTasksRecord($data["id"]);


                    if($PoolNotStartedTasks==0) {

                        $pool_start_date =  $data["pool_start_date"];
                        $pool_expire_date = $data["pool_expire_date"];


                        if (strtotime(date("Y-m-d", time())) == strtotime($pool_start_date)) {

                            $start_date = date("Y-m-d", time());
                            $due_date = date("Y-m-d", strtotime('+' . $data["cycle_duration"] . ' days', time()));

                            $this->sql_model->updateRecord("pool_settings", array("start_date" => $start_date, "end_date" => $due_date), array("id" => $data["id"]));
                            //$this->pool_model->updatePoolTasksStartEndDate($data["id"], $data["start_date"], $data["end_date"], $start_date, $due_date );


                            foreach ($data["activity_codes"] as $activity_code) {

                                $companies = $this->pool_model->getActivityCompanies($activity_code["id"]);

                                if (is_array($companies) && count($companies) > 0) {
                                    $dataArr = array();
                                    $insertedCount = 0;

                                    foreach ($companies as $company) {

                                        $dataArr[] = array('company_id' => $company["company_id"], 'list_id' => 9, 'priority' => 2, 'inspection_type_id' => $taskType["id"], 'start_date_time' => $start_date, 'due_date' => $due_date, "inspection_type" => 'single-task', 'is_pool_task' => 1, "poolID" => $data["id"], "group_id" => $data["group_id"]);
                                        //$dataArr[] = array('company_id'=>$company["company_id"], 'list_id'=>9,  'priority'=>2, 'inspection_type_id'=>$taskType["id"], 'start_date_time'=>$start_date, 'due_date'=>$due_date, "inspection_type"=>'single-task', 'is_pool_task'=>1, "poolID"=>$data["id"]);

                                        $insertedCount++;


                                        if($insertedCount >= 900){

                                            if(is_array($dataArr) && count($dataArr)>0){

                                                $columns = array('company_id', 'list_id', 'priority', 'inspection_type_id', 'start_date_time', 'due_date', "inspection_type", 'is_pool_task', "poolID", "group_id");
                                                $this->sql_model->insertBatchRecord('tasks', $columns, $dataArr);

                                                $dataArr= array();
                                                $insertedCount = 0;

                                            }

                                        }

                                    }

                                    if (is_array($dataArr) && count($dataArr) > 0) {

                                        $columns = array('company_id', 'list_id', 'priority', 'inspection_type_id', 'start_date_time', 'due_date', "inspection_type", 'is_pool_task', "poolID", "group_id");
                                        $this->sql_model->insertBatchRecord('tasks', $columns, $dataArr);

                                        $dataArr= array();
                                        $insertedCount = 0;

                                    }

                                    /* if(is_array($dataArr) && count($dataArr)>0){
                                         $this->sql_model->insertBatchRecord('tasks', $dataArr);
                                     }*/


                                }


                            }


                        } else if (strtotime(date("Y-m-d", time())) >= strtotime($pool_start_date) && strtotime(date("Y-m-d", time())) <= strtotime($pool_expire_date)) {

                            if (strtotime($data["end_date"]) < time()) {
                                $start_date = date("Y-m-d", time());
                                $due_date = date("Y-m-d", strtotime('+' . $data["cycle_duration"] . ' days', time()));

                                $this->sql_model->updateRecord("pool_settings", array("start_date" => $start_date, "end_date" => $due_date), array("id" => $data["id"]));
                                $this->pool_model->updatePoolTasksStartEndDate($data["id"], $data["start_date"], $data["end_date"], $start_date, $due_date);


                                foreach ($data["activity_codes"] as $activity_code) {

                                    $companies = $this->pool_model->getActivityCompanies($activity_code["id"]);

                                    if (is_array($companies) && count($companies) > 0) {
                                        $dataArr = array();
                                        $insertedCount = 0;
                                        foreach ($companies as $company) {

                                            $dataArr[] = array('company_id' => $company["company_id"], 'list_id' => 9, 'priority' => 2, 'inspection_type_id' => $taskType["id"], 'start_date_time' => $start_date, 'due_date' => $due_date, "inspection_type" => 'single-task', 'is_pool_task' => 1, "poolID" => $data["id"], "group_id" => $data["group_id"]);
                                            $insertedCount++;

                                            if($insertedCount >= 900){

                                                if(is_array($dataArr) && count($dataArr)>0){

                                                    $columns = array('company_id', 'list_id', 'priority', 'inspection_type_id', 'start_date_time', 'due_date', "inspection_type", 'is_pool_task', "poolID", "group_id");
                                                    $this->sql_model->insertBatchRecord('tasks', $columns, $dataArr);

                                                    $dataArr= array();
                                                    $insertedCount = 0;

                                                }

                                            }


                                        }
                                        if (is_array($dataArr) && count($dataArr) > 0) {
                                            $columns = array('company_id', 'list_id', 'priority', 'inspection_type_id', 'start_date_time', 'due_date', "inspection_type", 'is_pool_task', "poolID", "group_id");
                                            $this->sql_model->insertBatchRecord('tasks', $columns, $dataArr);

                                            $dataArr= array();
                                            $insertedCount = 0;

                                        }

                                    }


                                }
                            }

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