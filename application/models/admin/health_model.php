<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Health_model extends Sql_model
{
    protected $_token ;
    function __construct()
    {
        parent::__construct();
        ini_set('max_execution_time', 120000);
        //$this->doAuthentication();

    }

    public function doAuthenticationForVMS()
    {
	
        $token = "";
        $returnResult = "";
        $result = array("is_connected"=>"no");
          $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
               <soapenv:Header/>
               <soapenv:Body>
                  <vms:Authenticate>
                     <!--Optional:-->
                     <vms:creds>
                        <!--Optional:-->
                        <vms:ApplicationUserName>'.VMS_USERNAME.'</vms:ApplicationUserName>
                        <!--Optional:-->
                        <vms:ApplicationPassword>'.VMS_PASSWORD.'</vms:ApplicationPassword>
                     </vms:creds>
                  </vms:Authenticate>
               </soapenv:Body>
            </soapenv:Envelope>';



        $header = array(
            "Content-type: text/xml;charset=UTF-8",
            /*"Accept: text/xml",*/
            "Cache-Control: no-cache",
            "Pragma: no-cache",
            "SOAPAction: " . VMS_ACTION_URL_AUTH . "",
            "Content-length: " . strlen($request)

        );

        $soap_do = curl_init();
        $options = array(
            CURLOPT_RETURNTRANSFER => true,
            //CURLOPT_HEADER         => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,

            CURLOPT_USERAGENT => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
            //CURLOPT_VERBOSE        => true,
            CURLOPT_URL => VMS_LOCATION_URL,

            CURLOPT_POSTFIELDS => $request,
            CURLOPT_HTTPHEADER => $header,
        );

        curl_setopt_array($soap_do, $options);
             $response = curl_exec($soap_do);
			 var_dump($response);
			 
        curl_close($soap_do);
		
		
		
        $result["response"]=$response;

        if($response &&  strpos($response,"<s:Envelope") &&  strrpos($response,"</s:Envelope>"))
        {
            $start=strpos($response,"<s:Envelope");
            $end=strrpos($response,"</s:Envelope>");
             $response_string=substr($response,$start,$end-$start+13);
            $soap = simplexml_load_string($response_string);

            if(isset($soap->children('s', true)->Body->children()->AuthenticateResponse->AuthenticateResult))
            {
                 $token  =  (string)$soap->children('s', true)->Body->children()->AuthenticateResponse->AuthenticateResult;

                 if($token!=""){
                    $result["is_connected"]="yes";
                 }
            }

        }

    return $result;


    }

    public function doEpermitAuthenticationForHealthCheckup()
    {

        $returnResult = array("is_connected"=>"no");

        if(!defined('EPERMIT_AGENT') && !defined('EPERMIT_USERNAME') && !defined('EPERMIT_PASSWORD'))
        {
            $epermit_credentials = $this->get_table_colums("epermit_credential", "*", "", true);

            define('EPERMIT_AGENT', $this->decrypt($epermit_credentials["epermit_agent"]));
            define('EPERMIT_USERNAME', $this->decrypt($epermit_credentials["username"]));
            define('EPERMIT_PASSWORD', $this->decrypt($epermit_credentials["epermit_pass"]));
        }

		

        $token = "";
          $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ins="http://InspectionWebservices/">
               <soapenv:Header/>
               <soapenv:Body>
                  <ins:AuthenticateUser>
                     <ins:agency>'.EPERMIT_AGENT.'</ins:agency>
                     <ins:username>'.EPERMIT_USERNAME.'</ins:username>
                     <ins:password>'.EPERMIT_PASSWORD.'</ins:password>
                  </ins:AuthenticateUser>
               </soapenv:Body>
            </soapenv:Envelope>';

		


        $header = array(
            "Content-type: text/xml; charset=utf-8",
            /*"Accept: text/xml",*/
            "Cache-Control: no-cache",
            "Pragma: no-cache",
            "SOAPAction: " . EPERMIT_AUT_ACTION_URL . "",
            "Content-length: " . strlen($request)

        );

        $soap_do = curl_init();
        $options = array(
            CURLOPT_RETURNTRANSFER => true,
            //CURLOPT_HEADER         => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_CONNECTTIMEOUT =>10,

            CURLOPT_USERAGENT => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
            //CURLOPT_VERBOSE        => true,
            CURLOPT_URL => EPERMIT_LOCATION_URL,

            CURLOPT_POSTFIELDS => $request,
            CURLOPT_HTTPHEADER => $header,
        );

        curl_setopt_array($soap_do, $options);
         $response = curl_exec($soap_do);
        curl_close($soap_do);

        $returnResult["response"]=$response;


        if($response &&  strpos($response,"<soap:Envelope") &&  strrpos($response,"</soap:Envelope>"))
        {
            $start=strpos($response,"<soap:Envelope");
            $end=strrpos($response,"</soap:Envelope>");
            $response_string=substr($response,$start,$end-$start+16);


            $soap = simplexml_load_string($response_string);


            if(isset($soap->children('soap', true)->Body->children()->AuthenticateUserResponse->AuthenticateUserResult))
            {
                $result  =  $soap->children('soap', true)->Body->children()->AuthenticateUserResponse->AuthenticateUserResult;

                if((string)$result->Code ==0)
                {
                    $token = (string)$result->Result;

                    if($token!=""){
                        $returnResult["is_connected"]="yes";
                    }
                }

            }


        }

        return $returnResult;


    }

    function decrypt($passwordText)
    {
        return trim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, SALT, base64_decode($passwordText), MCRYPT_MODE_ECB, mcrypt_create_iv(mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB), MCRYPT_RAND)));
    }

    function getLastEstablishmentUpdaterRecord(){
        $sql = "select top 1 id , recordInserted, recordUpdated, lastCreatedDateTime 
                from vms_logs order by id desc ";

        return $this->runQuery($sql, true);
    }


     function getFailedTasksToVMS(){
        $sql = "select 
            id , completed_date, error_code, error_description
            from tasks where error_code is not null and error_description is not null and establishment_violation_id is null
            and task_status='completed' 
            order by completed_date desc ";

        return $this->runQuery($sql);
    }

    function getLastPermitRecordDate(){
        $sql = "select top 1 EntryDatetime from permits_info order by EntryDatetime desc  ";
        return $this->runQuery($sql, true);
    }





}