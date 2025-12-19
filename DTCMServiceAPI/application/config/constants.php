<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Display Debug backtrace
|--------------------------------------------------------------------------
|
| If set to TRUE, a backtrace will be displayed along with php errors. If
| error_reporting is disabled, the backtrace will not display, regardless
| of this setting
|
*/
defined('SHOW_DEBUG_BACKTRACE') OR define('SHOW_DEBUG_BACKTRACE', TRUE);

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
defined('FILE_READ_MODE')  OR define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') OR define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE')   OR define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE')  OR define('DIR_WRITE_MODE', 0755);

/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/
defined('FOPEN_READ')                           OR define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE')                     OR define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE')       OR define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESCTRUCTIVE') OR define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE')                   OR define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE')              OR define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT')            OR define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT')       OR define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

/*
|--------------------------------------------------------------------------
| Exit Status Codes
|--------------------------------------------------------------------------
|
| Used to indicate the conditions under which the script is exit()ing.
| While there is no universal standard for error codes, there are some
| broad conventions.  Three such conventions are mentioned below, for
| those who wish to make use of them.  The CodeIgniter defaults were
| chosen for the least overlap with these conventions, while still
| leaving room for others to be defined in future versions and user
| applications.
|
| The three main conventions used for determining exit status codes
| are as follows:
|
|    Standard C/C++ Library (stdlibc):
|       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
|       (This link also contains other GNU-specific conventions)
|    BSD sysexits.h:
|       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
|    Bash scripting:
|       http://tldp.org/LDP/abs/html/exitcodes.html
|
*/
defined('EXIT_SUCCESS')        OR define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR')          OR define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG')         OR define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE')   OR define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS')  OR define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') OR define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     OR define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE')       OR define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN')      OR define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      OR define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code


define('APP_ID', 'T94n0xReQGGt4JKKo2BbVTl8Yqjg98XUykpXmMJK');
define('REST_API_KEY', 'LWBkMQPs4GK0tbgEgznrzcfg6PhlgNrIcZfovSVp');
define('MASTER_KEY', 'cppv9f5dJmS6U5XPwODUAy4ZFsQ1QF9KHIe4XHCQ');
define('PER_PAGE', 20);
define('VMS_LOCATION_URL', "https://vmsinspectionserviceqa.dtcmdomain.com:44344/InspectionService.svc");
define('VMS_ACTION_URL', "http://vms.dtcm.gov.ae/IInspectionService/RequestXml");
define('VMS_ACTION_URL_AUTH', "http://vms.dtcm.gov.ae/IInspectionService/Authenticate");
define('VMS_LOCATION_URL_UPLOAD', "https://vmsinspectionserviceqa.dtcmdomain.com:44344/InspectionService.svc");
define('VMS_ACTION_URL_UPLOAD', "http://vms.dtcm.gov.ae/IInspectionService/UploadDocument");
define('VMS_USERNAME', "App1");
define('VMS_PASSWORD', "tNS9gbmyuQzF3s8FdYuqZ2KKp7xJt2iT+xbToY4cmO4=");

define('SMTP_HOST', "");
define('SMPT_PORT', 25);
define('SMPT_USER', "");
define('SMPT_PASSWORD', "");
define('SMPT_MAIL_TYPE', "html");
define('SMPT_CHARSET', "iso-8859-1");

define('SITE_URL', "https://imsqa.dtcmdomain.com/");
define('FILE_SERVER_PATH', "C://uploads/");

/*
define('EPERMIT_LOCATION_URL', "https://acauat.dtcm.ae/inspectionwebservices/inspectionservices.asmx");
define('EPERMIT_ACTION_URL', "http://InspectionWebservices/GetPermitSearchResult");
define('EPERMIT_AUT_ACTION_URL', "http://InspectionWebservices/AuthenticateUser");
define('DOWNLOAD_PDF_URL', "https://acauat.dtcm.ae/inspectionwebservices/permit.aspx");

define('EPERMIT_SAFARI_ACTION_URL', "http://InspectionWebservices/GetSafariPermits");
define('CLASSIFICATION_ACTION_URL', "http://InspectionWebservices/GetHotelClassification");
define('HH_EPERMIT_ACTION_URL', "http://InspectionWebservices/UpdateHHUnitInspection");
define('EPERMIT_CAMPS_ACTION_URL', "http://InspectionWebservices/GetCampPermits");
define('SALT', 'dfsdf*7%$^nvgdtsi44234344(*6%$43');
*/


define('EPERMIT_LOCATION_URL', "https://webservicesapp.dtcmdomain.com/inspectionwebservices/inspectionservices.asmx");
define('EPERMIT_ACTION_URL', "http://InspectionWebservices/GetPermitSearchResult");
define('EPERMIT_AUT_ACTION_URL', "http://InspectionWebservices/AuthenticateUser");
define('DOWNLOAD_PDF_URL', "https://acauat.dtcm.ae/inspectionwebservices/permit.aspx");
define('TIMESHARE_ACTION_URL', "http://InspectionWebservices/GetTSInspectionUnitSearchResult");
define('TIMESHARE_UPDATE_UNIT_ACTION_URL', "http://InspectionWebservices/SetTSInspectionUnitResult");

define('EPERMIT_SAFARI_ACTION_URL', "http://InspectionWebservices/GetSafariPermits");
define('CLASSIFICATION_ACTION_URL', "http://InspectionWebservices/GetHotelClassification");
define('HH_EPERMIT_ACTION_URL', "http://InspectionWebservices/UpdateHHUnitInspection");
define('EPERMIT_CAMPS_ACTION_URL', "http://InspectionWebservices/GetCampPermits");
define('SALT', 'dfsdf*7%$^nvgdtsi44234344(*6%$43');

define('DOMAIN_BASE_URL', 'http://localhost:8068');


define('MAKANI_LOCATION_URL', 'http://www.makani.ae/MakaniPublicDataService/MakaniPublic.svc/basic');
define('MAKANI_ACTION_URL', 'http://tempuri.org/IMakaniPublic/GetMakaniDetails');

define('FROM_EMAIL', 'no-reply@dubaitourism.ae');

define('PRIVATE_KEY', "-----BEGIN PRIVATE KEY-----\nMIICdwIBADANBgkqhkiG9w0BAQEFAASCAmEwggJdAgEAAoGBAK/jNG3sYC+b9E+O 8Ir/Bs+XeAHx5O+8d76jytldhhzT0NTZRobCmDySBDe/bKh0hjhtZcUz9SugZTA+ s3AEwE4kKpAeMz8gCwhiMbAr29LExdUfU8ykprtTWbR6cZ47N4EtTGGB2uvy8Pba JHMKJa8bV4UApsHxBv9KnJ/WxkdlAgMBAAECgYEAlNkst5IA3ImYufN3scmdU/UV hF/XpOLUW6t1sXoqUx8WberqeoUYHLpdg2gmZnEmXX6HT9pms2Lr/2YwqK38pz1K j+8G4+0B98ET/Jp1engONRjPsnYO4HG59TYMeHtw6p5+3yqlvwZHzLs4SNSJChhA AU84T12iTP0iB5yOMcECQQDY2YLMOq2ScG5lmJAaNKT0amzkOvgD0Qo78ArgIHiY Q3w3lIB42M978Wysafba1MctRoNb6Ztq5nzBrvFw/DN5AkEAz6R7KLYdkYcekxeN gcK0AXv2JIgL3vdR6VO2/Q8e3GnCG5HpR/tMwUMehl11ZVbzIY89mMRudNZ9Dc/V DCIsTQJAEOKG474h68gjYHfLqK62tW1gAzlwPGPXhyk+v4rnuPtwPaerhT1kkoMO 8jHiDdIJnEXkTpDXEDDYQACOPjz1CQJAXwSfr0OXSE8SuLDgem7EvKEjRBhVhlSa 0TET3b2bm7Vxs/gTTnM67n1ubII8BIHDhKntwAizmxfD5hwjHAhPSQJBAIbU7xts BAo+TGzWzbM1JHeb1hbN3+c9g2Dh9JIJdjsF6WVyCduNqERZ3Qc0vZhhAGq4rcuP VqqPgjdrxeaN6yY=\n-----END PRIVATE KEY-----"); // private key


define('DTA_SSO_AUTHTOKEN_URL', 'https://ssoqa.dtcmdomain.com/connect/token');
define('DTA_API_BASE_URL', 'https://tdhhapiqa.dtcmdomain.com/api/');
define('DTA_CLIENT_ID', 'IMSIntegrationClient');
define('DTA_CLIENT_SECRET', '511536EF-2021-4058-80CA-1C89C192F69A');
define('EPERMIT_HH_QRCODE_ACTION_URL', "http://InspectionWebservices/GetHHQRCodeUnitInfo");

define('NUM_REQUESTS_PER_HOUR', 5);
define('SMS_URL', "https://sms.ducont.com/RESTAPISMS/api/Service/PushSMSSub");
define('SMS_USERNAME', "UTPAPP");
define('SMS_PASSWORD', "AHvR#Oackf8Y1NJ3qcmh");
define('SMS_STATUS', "active");



