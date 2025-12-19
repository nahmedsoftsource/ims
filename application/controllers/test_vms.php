<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Test_vms extends CI_Controller {


	public function __construct()
	{
		parent::__construct();
    }



    function  index()
    {
         $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
   <soapenv:Header/>
   <soapenv:Body>
      <vms:RequestXml>
         <!--Optional:-->
         <vms:oInputXml>
           <GetViolationMasterCodeList APIVersion="1" ApplicationUserName="UV001" ViolationId=""/>
         </vms:oInputXml>
      </vms:RequestXml>
   </soapenv:Body>
</soapenv:Envelope>';
       echo  $this->sendVMSRequest($request);




    }

    private function sendVMSRequest($request_parameters)
    {

        $exception  = "";
        $token =  $this->doAuthentication();
        $responseObj = false;


        if($token!=""){
            $header = array(
                "Content-type: text/xml;charset=UTF-8",
                /*"Accept: text/xml",*/
                "Cache-Control: no-cache",
                "Pragma: no-cache",
                "SOAPAction: ".VMS_ACTION_URL."",
                "Content-length: ".strlen($request_parameters),
                "Token: ".$token
            );

            //$this->insertRecord("vms_service_log", array("request"=>json_encode($request_parameters)));

            $soap_do = curl_init();
            $options = array(
                CURLOPT_RETURNTRANSFER => true,
                //CURLOPT_HEADER         => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,

                CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
                //CURLOPT_VERBOSE        => true,
                CURLOPT_URL            => VMS_LOCATION_URL ,

                CURLOPT_POSTFIELDS => $request_parameters ,
                CURLOPT_HTTPHEADER => $header ,
            );

            curl_setopt_array($soap_do , $options);
            $response = curl_exec($soap_do);
             var_dump($response);
            die();

            if($response &&  strpos($response,"<s:Envelope") &&  strrpos($response,"</s:Envelope>"))
            {
                $start=strpos($response,"<s:Envelope");
                $end=strrpos($response,"</s:Envelope>");
                $response_string=substr($response,$start,$end-$start+13);
                $soap = simplexml_load_string($response_string);
                $responseObj = $soap->children('http://schemas.xmlsoap.org/soap/envelope/')->Body->children()->RequestXmlResponse->RequestXmlResult->Response;

            }
        }

        return $responseObj;

    }


    private function doAuthentication()
    {
        $token = "";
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


        if($response &&  strpos($response,"<s:Envelope") &&  strrpos($response,"</s:Envelope>"))
        {
            $start=strpos($response,"<s:Envelope");
            $end=strrpos($response,"</s:Envelope>");
            $response_string=substr($response,$start,$end-$start+13);
            $soap = simplexml_load_string($response_string);

            if(isset($soap->children('http://schemas.xmlsoap.org/soap/envelope/')->Body->children()->AuthenticateResponse->AuthenticateResult))
            {
                 $token  =  (string)$soap->children('http://schemas.xmlsoap.org/soap/envelope/')->Body->children()->AuthenticateResponse->AuthenticateResult;
            }


        }

        return $token;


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