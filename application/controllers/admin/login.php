<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Login extends CI_Controller
{
    protected $_data = array();
    protected $_admin_profile = array();

    public function __construct()
    {

        parent::__construct();
        $this->session->set_userdata('current_controller', 'login');

        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/configuration_model');
        //$this->lang->load("login","english");

        if (!$this->session->userdata('site_lang')) {
            $this->session->set_userdata('site_lang', "english");
        }

        $this->_admin_profile = $this->session->userdata('admin_profile');


        if(isset($this->_admin_profile['admin_id']) && $this->_admin_profile['admin_id']!=""){
            if($this->_admin_profile["role"]=="bsadmin" || $this->_admin_profile["role"]=="hos"){
                redirect('admin/dashboard');
            }
            else if($this->_admin_profile["role"]=="dst")
            {
                redirect('admin/dst_dashboard');
            }
            else if($this->_admin_profile["role"]=="cst"){
                redirect('admin/request_to_attend');
            }else{
                redirect('admin/groups');
            }
        }


    }

    public function index()
    {
        $this->loginAdmin();
    }

    ##########################################Login Admin############################################

    function loginAdmin()
    {

        $this->_data['response'] = "";
         $loginAttempts = $this->sql_model->countRecord('login_attempts', 'id', " WHERE ip_address = '" . $_SERVER["REMOTE_ADDR"] . "'");

        if ($this->input->post('username', true) && $this->input->post('password', true)) {

            $admin_name = (isset($_POST["username"]) && $_POST["username"]!="")?customSanitize(trim($this->input->post('username', true))):"";
            $password = (isset($_POST["password"]) && $_POST["password"]!="")?customSanitize(trim($this->input->post('password', true))):"";
            $loginType = (isset($_POST["login_type"]) && $_POST["login_type"]!="")?customSanitize(trim($this->input->post('login_type', true))):"";

            if ($admin_name == "" || $password == "" || $loginType == "") {
                $this->_data['response'] = "Username or password is incorrect";
            } else {

                $captacha_flag = true;
                if (isset($_POST["captcha"])) {


                    if (strtolower($this->session->userdata("captcha"))!= strtolower($this->input->post("captcha")))
                    {
                        $captacha_flag = false;
                        $this->_data['response'] = "Invalid captcha";
                    }

                }

                if ($captacha_flag) {
                      if ($loginType == "super" || $loginType == "manager" || $loginType == "cst" ) {

                        $adminData = $this->admin_model->loginAdmin($admin_name, $password);
                    }else if($loginType == "dst") { $adminData = $this->admin_model->loginDSTAdmin($admin_name, $password);  }else {
                        $adminData = $this->admin_model->loginHOS($admin_name, $password); }
                        
                        $adminName = "";
                        if (is_array($adminData) && count($adminData) > 0) {
                            if ($loginType == "hos") {
                                $adminData["admin_id"] = $adminData["id"];
                                $adminData["role"] = "hos";
                                $adminName= $adminData["full_name"]; }else{  $adminName= $adminData["admin_name"]; }
                                
                                $successFlag = true;
                                if(($adminData["role"] =="hos" || $adminData["role"]=="bsadmin") &&  $adminData["group_id"]==""){
                                 $successFlag = false;
                                }


                            if($successFlag){


                                $StatusFlag = true;
                                if(($adminData["role"]=="bsadmin" ||  $adminData["role"]=="cst" ||  $adminData["role"]=="dst") && $adminData["admin_status"]==0 )
                                {
                                    $StatusFlag= false;
                                }else if($adminData["role"] == "hos" && (isset($adminData["is_active"]) &&  $adminData["is_active"]==0))
                                {
                                    $StatusFlag= false;
                                }

                                if($StatusFlag)
                                {
                                    if($adminData["role"] == "dst")
                                    {
                                        $DSTCategory= $this->admin_model->getDSTChecklist();
                                        if(isset($DSTCategory["id"]) && $DSTCategory["id"]!="")
                                        {
                                            $adminData["CategoryID"]= $DSTCategory["category_id"];
                                            $adminData["ListID"]= $DSTCategory["id"];
                                        }
                                    }

                                    $this->session->set_userdata('admin_profile', $adminData);
                                    
                                    if ($loginType == "hos") {
                                        
                                        $permissionList = $this->configuration_model->getHOSPermissionsById($adminData["id"]);
                                        $this->session->set_userdata('hos_permissions', $permissionList);
                                        
                                    }
                                    
                                    
                                    
                                    $this->sql_model->deleteRecord("login_attempts", array("ip_address" => $_SERVER["REMOTE_ADDR"]));
                                    $this->sql_model->insertRecord("admin_log", array("admin_id"=>$adminData["admin_id"], "admin_name"=>$adminName));


                                    $sessionId = $this->session->userdata('session_id');


                                    $this->admin_model->setSesison(array("sessionId"=>$sessionId, 'userId'=>$adminData["admin_id"], "userData"=>  $adminData));


                                    if($adminData["role"] == "itadmin"){
                                        redirect("/admin/groups/");
                                    }
                                    else if($adminData["role"] == "cst"){
                                        redirect("/admin/request_to_attend/");
                                    }
                                    else if($adminData["role"] == "dst")
                                    {
                                        redirect("/admin/dst_dashboard/");
                                    }
                                    else{
                                        redirect("/admin/dashboard/");
                                    }
                                }
                                else{
                                    $this->_data['response'] = "Please contact IT department for account activation.";
                                }


                            }else{
                                $this->_data['response'] = "No group is assigned, please contact IT department.";
                            }




                        ///

                    } else {


                        $loginAttempts++;
                        $this->sql_model->insertRecord("login_attempts", array("login" => $admin_name, "ip_address" => $_SERVER["REMOTE_ADDR"]));

                       $this->_data['response'] = "Username or password is incorrect";
                    }
                }


            }
        }
		  

        if ($loginAttempts >= 3) {

            $this->load->helper('captcha');
            $vals = array(
                'word'          =>  $this->getRandomCaptchaTxt(),
                'img_path'      => './captcha/',
                'img_url'       => base_url().'captcha/',
                'img_width'     => '120',
                'img_height'    => 40,
                'expiration'    => 360,
                'word_length'   => 4,
                'font_size'     => 16,
                'img_id'        => 'Imageid',
                'pool'          => '0123456789',

                // White background and border, black text and red grid
                'colors'        => array(
                    'background' => array(255, 255, 255),
                    'border' => array(255, 255, 255),
                    'text' => array(0, 0, 0),
                    'grid' => array(255, 40, 40)
                )
            );


            $cap = create_captcha($vals);
            $this->session->set_userdata("captcha", $cap['word']);
            $this->_data["captcha"] = $cap;
        }

        $this->load->view('admin/login', $this->_data);



    }

    private function getRandomCaptchaTxt(){
        $chars = "123456789";
        return  substr( str_shuffle( $chars ), 0, 6 );
    }
	public function TestEmail()
	{
		ini_set('display_errors', 1);
	
		  $this->load->library('email');
        
		
		  $this->email->attach(base_url()."/Import/Areas.xlsx", "Areas.xlsx");
           // $this->email->attach(FILE_SERVER_PATH.$fileName, $fileName);

            $subject = "Establishment Licenses Expiry List";
            //no-reply@dubaitourism.ae
            $result = $this->email
                ->from("no-reply@dubaitourism.ae")
                ->to("IMSQA01@dtcmdomain.com")
                ->subject("This is test subject")
                ->message("This is test message")
                ->send();

				
	}

	public function testhhapi()
	{
	    phpinfo();
	    die;
	    $result = array();
	    $bearerToken = $this->getAPIToken();
	    
	    if($bearerToken!="")
	    {
	        $url = 'https://tdhhapiqa.dtcmdomain.com/api/Guest/GuestRequestByPermit';
	        
	        // Parameters
	        $params = array(
	            'ClientUID' => 'IMSIntegrationClient',
	            'CorrelationUID' => 'IMSIntegrationClient',
	            'PermitNumber' => 'DUB-DPR-URMES'
	        );
	        
	        // Build query string
	        $queryString = http_build_query($params);
	        
	        // Append query string to URL
	        $url .= '?' . $queryString;
	        
	        
	        // Initialize curl
	        $curl = curl_init();
	        
	        // Set curl options
	        curl_setopt_array($curl, array(
	            CURLOPT_URL => $url,
	            CURLOPT_RETURNTRANSFER => true,
	            CURLOPT_ENCODING => '',
	            CURLOPT_MAXREDIRS => 10,
	            CURLOPT_SSL_VERIFYHOST => false,
	            CURLOPT_SSL_VERIFYPEER => false,
	            CURLOPT_TIMEOUT => 0,
	            CURLOPT_FOLLOWLOCATION => true,
	            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	            CURLOPT_CUSTOMREQUEST => 'GET',
	            CURLOPT_HTTPHEADER => array(
	                'Authorization: Bearer ' . $bearerToken
	            ),
	        ));
	        
	        // Execute curl request
	        $response = curl_exec($curl);
	        
	        if (curl_errno($curl)) {
	            echo 'Error: ' . curl_error($curl);
	        }
	        
	        // Close curl
	        curl_close($curl);
	        
	        // Output response
	        $responseArray = json_decode($response, true);
	        
	        if(isset($responseArray["guests"]) && is_array($responseArray["guests"]) && count($responseArray["guests"]) > 0)
	        {
	            $result = $responseArray["guests"];
	        }
	        
	        print_r($result);
	       
	        
	    }
	    
	    
	    
	    
	   
	    
	}
	
	private function getAPIToken()
	{
	    $token = "";
	    $url = 'https://ssoqa.dtcmdomain.com/connect/token';
	    
	    // Client credentials
	    $client_id = 'IMSIntegrationClient';
	    $client_secret = '511536EF-2021-4058-80CA-1C89C192F69A';
	    
	    // Request parameters
	    $params = array(
	        'client_id' => $client_id,
	        'client_secret' => $client_secret,
	        'grant_type' => 'client_credentials'
	    );
	    
	    // Initialize curl
	    $curl = curl_init();
	    
	    // Set curl options
	    curl_setopt_array($curl, array(
	        CURLOPT_URL => $url,
	        CURLOPT_RETURNTRANSFER => true,
	        CURLOPT_ENCODING => '',
	        CURLOPT_MAXREDIRS => 10,
	        CURLOPT_SSL_VERIFYHOST => false,
	        CURLOPT_SSL_VERIFYPEER => false,
	        CURLOPT_TIMEOUT => 0,
	        CURLOPT_FOLLOWLOCATION => true,
	        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	        CURLOPT_CUSTOMREQUEST => 'POST',
	        CURLOPT_POSTFIELDS => http_build_query($params),
	        CURLOPT_HTTPHEADER => array(
	            'Content-Type: application/x-www-form-urlencoded'
	        ),
	    ));
	    
	    
	    // Execute curl request
	    $response = curl_exec($curl);
	    
	    // Check for errors
	    if (curl_errno($curl)) {
	        echo 'Error: ' . curl_error($curl);
	    }
	    
	    
	    // Close curl
	    curl_close($curl);
	    
	    // Convert JSON response to array
	    $responseArray = json_decode($response, true);
	    
	    if(isset($responseArray["access_token"]) && $responseArray["access_token"]!= "" )
	    {
	        $token = $responseArray["access_token"];
	    }
	    
	    
	    return  $token;
	    
	}

	//OUTPUT FUNCTION
	private function output($data)
	{
		header('Content-type: application/json');
		echo json_encode($data);
	}
}
/* End of file login.php */
/* Location: ./application/controllers/admin/Login.php */