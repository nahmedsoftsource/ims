<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
define('FILE_READ_MODE', 0644);
define('FILE_WRITE_MODE', 0666);
define('DIR_READ_MODE', 0755);
define('DIR_WRITE_MODE', 0777);

/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/

define('FOPEN_READ',							'rb');
define('FOPEN_READ_WRITE',						'r+b');
define('FOPEN_WRITE_CREATE_DESTRUCTIVE',		'wb'); // truncates existing file data, use with care
define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE',	'w+b'); // truncates existing file data, use with care
define('FOPEN_WRITE_CREATE',					'ab');
define('FOPEN_READ_WRITE_CREATE',				'a+b');
define('FOPEN_WRITE_CREATE_STRICT',				'xb');
define('FOPEN_READ_WRITE_CREATE_STRICT',		'x+b');

define('APP_ID', 'T94n0xReQGGt4JKKo2BbVTl8Yqjg98XUykpXmMJK');
define('REST_API_KEY', 'LWBkMQPs4GK0tbgEgznrzcfg6PhlgNrIcZfovSVp');
define('MASTER_KEY', 'cppv9f5dJmS6U5XPwODUAy4ZFsQ1QF9KHIe4XHCQ');
define('PER_PAGE', 10);

define('VMS_LOCATION_URL', "https://vmsinspectionserviceqa.dtcmdomain.com:44344/InspectionService.svc");
define('VMS_ACTION_URL', "http://vms.dtcm.gov.ae/IInspectionService/RequestXml");
define('VMS_ACTION_URL_AUTH', "http://vms.dtcm.gov.ae/IInspectionService/Authenticate");
define('VMS_LOCATION_URL_UPLOAD', "https://vmsinspectionserviceqa.dtcmdomain.com:44344/InspectionService.svc");
define('VMS_ACTION_URL_UPLOAD', "http://vms.dtcm.gov.ae/IInspectionService/UploadDocument");

define('VMS_USERNAME', "App1");
define('VMS_PASSWORD', "tNS9gbmyuQzF3s8FdYuqZ2KKp7xJt2iT+xbToY4cmO4=");
define('FILE_SERVER_PATH', "C://Uploads/");




define('recaptcha_public_key', '6LdpmRwTAAAAACEaUgLENsX-h2H9QONtGPqrsfv-');
define('recaptcha_private_key', '6LdpmRwTAAAAAEM_TpZodzJU4j_HjIw55m1xvUGI');




define('EPERMIT_LOCATION_URL', "https://webqprosv9.dtcmdomain.com/inspectionwebservices/inspectionservices.asmx");
define('EPERMIT_ACTION_URL', "http://InspectionWebservices/GetPermitSearchResult");
define('EPERMIT_AUT_ACTION_URL', "http://InspectionWebservices/AuthenticateUser");
define('DOWNLOAD_PDF_URL', "https://acauat.dtcm.ae/inspectionwebservices/permit.aspx");
define('TIMESHARE_ACTION_URL', "http://InspectionWebservices/GetTSInspectionUnitSearchResult");

define('EPERMIT_SAFARI_ACTION_URL', "http://InspectionWebservices/GetSafariPermits");
define('CLASSIFICATION_ACTION_URL', "http://InspectionWebservices/GetHotelClassification");
define('HH_EPERMIT_ACTION_URL', "http://InspectionWebservices/UpdateHHUnitInspection");
define('EPERMIT_CAMPS_ACTION_URL', "http://InspectionWebservices/GetCampPermits");
define('SALT', 'dfsdf*7%$^nvgdtsi44234344(*6%$43');
define('FROM_EMAIL', 'no-reply@dubaitourism.ae');
define('DOMAIN_BASE_URL', 'localhost');

