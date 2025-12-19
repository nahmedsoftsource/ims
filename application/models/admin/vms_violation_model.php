<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Vms_violation_model extends Sql_model
{
    protected $_token ;
    function __construct()
    {
        parent::__construct();
        //$this->doAuthentication();

    }



    /*
     * Dump Violations Date
     * ***/
    function  updateViolationsFromVMS()
    {
        $returnResult  = false;
        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
           <soapenv:Header/>
           <soapenv:Body>
              <vms:RequestXml>
                 <!--Optional:-->
                 <vms:oInputXml>
                   <GetViolationMasterCodeList APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'" ViolationId=""/>
                 </vms:oInputXml>
              </vms:RequestXml>
           </soapenv:Body>
        </soapenv:Envelope>';
        $data = $this->sendVMSRequest($request);


        if ($data && isset($data['Success']) && $data['Success'] == 1) {

            $violation_updated = 0;
            $questions_updated = 0;
            $inserted = 0;
            foreach($data->DataListRoot->ViolationMasterCodes->ViolationMasterCode as $key=> $violation)
            {


                $OffenceCode  = (string)$violation->OffenceCode;

                $fieldArray = array("violation_name"=> (string)$violation->ViolationName, "violation_name_arabic"=> (string)$violation->ViolationName_Arb);
                $vioData = $this->get_table_colums("violations", "id", " WHERE violation_code = ".(string)$violation->OffenceCode."" , true);
                if (is_array($vioData) && count($vioData) > 0) {

                    $this->updateRecord('violations', $fieldArray, array('id'=>$vioData['id']));
                   if($OffenceCode!= 8125 && $OffenceCode != 8126 && $OffenceCode != 8124)
                   {

                       $questions = $this->getQuestionIDByViolationCode($vioData['id']);
                       if(is_array($questions) && count($questions) >0 ){
                           foreach ($questions as $question){
                               if(isset($question["question_id"]) && $question["question_id"]!=""){
                                   $this->updateRecord("questions", array("question_desc"=>(string)$violation->ViolationName_Arb), array("id"=>$question["question_id"]));
                                   $questions_updated++;
                               }
                           }
                       }

                   }

                    $violation_updated++;
                }else{

                    $fieldArray["violation_id"] =  (string)$violation->ViolationId;
                    $fieldArray["violation_code"] =  (string)$violation->OffenceCode;
                    $violationID = $this->insertRecord("violations", $fieldArray);
                    $inserted++;
                }
            }

            $this->insertRecord("vms_service_log", array("request"=>json_encode( array("type"=>"VMS update violations and questions", "date"=>date("Y-m-d h:i:s", time()) , "questions"=>$questions_updated, "violations"=>$violation_updated))));


             $inserted." violations inserted<br>";
             $violation_updated." violations updated<br>";
            $questions_updated." questions updated ";

            $returnResult = true;
        }

        return $returnResult;
    }


    /*
     * get question id by violation
     * */

    private function getQuestionIDByViolationCode($violationID){

        $sql = "SELECT
              qo.id,
              qo.question_id
            FROM
              question_extra_option qeo,
              question_options qo,
              questions q,
              violations v
            WHERE
              v.id =  qeo.violation_id and qo.id = qeo.option_id AND q.id = qo.question_id AND qeo.violation_id =  ".$violationID."";

       return $this->runQuery($sql);

    }
    /*
     * Send request to VMS
     * **/
    private function sendVMSRequest($request_parameters)
    {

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

            $this->insertRecord("vms_service_log", array("request"=>json_encode($request_parameters)));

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
            curl_close($soap_do);





            if($response &&  strpos($response,"<s:Envelope") &&  strrpos($response,"</s:Envelope>"))
            {
                $start=strpos($response,"<s:Envelope");
                $end=strrpos($response,"</s:Envelope>");
                 $response_string=substr($response,$start,$end-$start+13);
                $soap = simplexml_load_string($response_string);
                $responseObj = $soap->children('s', true)->Body->children()->RequestXmlResponse->RequestXmlResult->Response;

            }
        }


         return $responseObj;

    }

    /*
     * Get Auth token
     * */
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

        //$this->insertRecord("vms_service_log", array("request"=>json_encode($header)));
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
        curl_close($soap_do);

        //$this->insertRecord("vms_service_log", array("request"=>json_encode($response)));
        if($response &&  strpos($response,"<s:Envelope") &&  strrpos($response,"</s:Envelope>"))
        {
            $start=strpos($response,"<s:Envelope");
            $end=strrpos($response,"</s:Envelope>");
            $response_string=substr($response,$start,$end-$start+13);
            $soap = simplexml_load_string($response_string);

            if(isset($soap->children('s', true)->Body->children()->AuthenticateResponse->AuthenticateResult))
            {
                 $token  =  (string)$soap->children('s', true)->Body->children()->AuthenticateResponse->AuthenticateResult;
            }


        }

    return $token;


    }
}