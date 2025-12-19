
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <!-- NAME: SOPHISTICATED -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DTCM E-Inspection</title>

    <style type="text/css">

        @font-face {
            font-family: 'DroidArabicKufi';
            src: url('http://dev.einspection.net/css/fonts/DroidArabicKufi.eot');
            src: url('http://dev.einspection.net/css/fonts/DroidArabicKufi.eot?#iefix') format('embedded-opentype'),
            url('http://dev.einspection.net/css/fonts/DroidArabicKufi.woff2') format('woff2'),
            url('http://dev.einspection.net/css/fonts/DroidArabicKufi.woff') format('woff'),
            url('http://dev.einspection.net/css/fonts/DroidArabicKufi.ttf') format('truetype'),
            url('http://dev.einspection.net/css/fonts/DroidArabicKufi.svg#DroidArabicKufi') format('svg');
            font-weight: normal;
            font-style: normal;

        }

        body,#bodyTable,#bodyCell{
            font-family: 'DroidArabicKufi', tahoma,arial;
            height:100% !important;
            margin:0;
            padding:0;
            width:100% !important;
        }
        table{
            border-collapse:collapse;
        }
        img,a img{
            border:0;
            outline:none;
            text-decoration:none;
        }
        h1,h2,h3,h4,h5,h6{
            margin:0;
            padding:0;
        }
        p{
            margin:1em 0;
            padding:0;
        }
        a{
            word-wrap:break-word;
            color: #FFFFFF !important;
        }

        a, a:hover, a:visited{
            color:#FFFFFF !important;
        }

        .ReadMsgBody{
            width:100%;
        }
        .ExternalClass{
            width:100%;
        }
        .ExternalClass,.ExternalClass p,.ExternalClass span,.ExternalClass font,.ExternalClass td,.ExternalClass div{
            line-height:100%;
        }
        table,td{
            mso-table-lspace:0pt;
            mso-table-rspace:0pt;
        }
        #outlook a{
            padding:0;
        }
        img{
            -ms-interpolation-mode:bicubic;
        }
        body,table,td,p,a,li,blockquote{
            -ms-text-size-adjust:100%;
            -webkit-text-size-adjust:100%;
        }
        #bodyCell{
            padding:20px;
        }
        .mcnImage{
            vertical-align:bottom;
        }
        .mcnTextContent img{
            height:auto !important;
        }
        a.mcnButton{
            display:block;
        }
        body,#bodyTable{
            background-color:#fff;
        }
        #bodyCell{
            border-top:0;
        }
        #templateContainer{
            border:0;
        }
        h1{
            color:#F9F8F7 !important;
            display:block;
            font-family:Helvetica;
            font-size:50px;
            font-style:normal;
            font-weight:bold;
            line-height:125%;
            letter-spacing:-2px;
            margin:0;
            text-align:left;
        }
        h2{
            color:#737475 !important;
            display:block;
            font-family:Helvetica;
            font-size:26px;
            font-style:normal;
            font-weight:bold;
            line-height:125%;
            letter-spacing:normal;
            margin:0;
            text-align:left;
        }
        h3{
            color:#F05A1A !important;
            display:block;
            font-family:Helvetica;
            font-size:18px;
            font-style:normal;
            font-weight:bold;
            line-height:125% !important;
            letter-spacing:normal;
            margin:0;
            text-align:left;
        }
        h4{
            color:#808080 !important;
            display:block;
            font-family:Helvetica;
            font-size:16px;
            font-style:normal;
            font-weight:bold;
            line-height:125%;
            letter-spacing:normal;
            margin:0;
            text-align:left;
        }
        #templatePreheader{
            background-color:#fff;
            border-top:0;
            border-bottom:1px solid #eee;
        }
        .preheaderContainer .mcnTextContent,.preheaderContainer .mcnTextContent p{
            color:#737475;
            font-family:Helvetica;
            font-size:12px;
            line-height:125%;
            text-align:left;
        }
        .preheaderContainer .mcnTextContent a{
            color:#F05A1A;
            font-weight:normal;
            text-decoration:underline;
        }
        #templateHeader{
            background-color:#fff;
            border-top:0;
            border-bottom:1px solid #eee;
        }
        .headerContainer .mcnTextContent,.headerContainer .mcnTextContent p{
            color:#737475;
            font-family:Helvetica;
            font-size:14px;
            line-height:150%;
            text-align:left;
        }
        .headerContainer .mcnTextContent a{
            color:#F05A1A;
            font-weight:normal;
            text-decoration:underline;
        }
        #templateBody{
            background-color:#fff;
            border-top:0;
            border-bottom:1px solid #eee;
        }
        .bodyContainer .mcnTextContent,.bodyContainer .mcnTextContent p{
            color:#737475;
            font-family:Helvetica;
            font-size:14px;
            line-height:150%;
            text-align:left;
        }
        .bodyContainer .mcnTextContent a{
            color:#F05A1A;
            font-weight:normal;
            text-decoration:underline;
        }
        #templateColumns{
            background-color:#fff;
            border-top:0;
            border-bottom:1px solid #eee;
        }
        .leftColumnContainer .mcnTextContent,.leftColumnContainer .mcnTextContent p{
            color:#737475;
            font-family:Helvetica;
            font-size:14px;
            line-height:150%;
            text-align:left;
        }
        .leftColumnContainer .mcnTextContent a{
            color:#F05A1A;
            font-weight:normal;
            text-decoration:underline;
        }
        .rightColumnContainer .mcnTextContent,.rightColumnContainer .mcnTextContent p{
            color:#737475;
            font-family:Helvetica;
            font-size:14px;
            line-height:150%;
            text-align:left;
        }
        .rightColumnContainer .mcnTextContent a{
            color:#F05A1A;
            font-weight:normal;
            text-decoration:underline;
        }
        #templateFooter{
            background-color:#fff;
            border-top:0;
            border-bottom:0;
        }
        .footerContainer .mcnTextContent,.footerContainer .mcnTextContent p{
            color:#737475;
            font-family:Helvetica;
            font-size:12px;
            line-height:125%;
            text-align:left;
        }
        .footerContainer .mcnTextContent a{
            color:#F05A1A;
            font-weight:normal;
            text-decoration:underline;
        }
        @media only screen and (max-width: 480px){
            body,table,td,p,a,li,blockquote{
                -webkit-text-size-adjust:none !important;
            }

        }	@media only screen and (max-width: 480px){
            body{
                width:100% !important;
                min-width:100% !important;
            }

        }	@media only screen and (max-width: 480px){
            td[id=bodyCell]{
                padding:10px !important;
            }

        }	@media only screen and (max-width: 480px){
            table[class=mcnTextContentContainer]{
                width:100% !important;
            }

        }	@media only screen and (max-width: 480px){
            table[class=mcnBoxedTextContentContainer]{
                width:100% !important;
            }

        }	@media only screen and (max-width: 480px){
            table[class=mcpreview-image-uploader]{
                width:100% !important;
                display:none !important;
            }

        }	@media only screen and (max-width: 480px){
            img[class=mcnImage]{
                width:100% !important;
            }

        }	@media only screen and (max-width: 480px){
            table[class=mcnImageGroupContentContainer]{
                width:100% !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=mcnImageGroupContent]{
                padding:9px !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=mcnImageGroupBlockInner]{
                padding-bottom:0 !important;
                padding-top:0 !important;
            }

        }	@media only screen and (max-width: 480px){
            tbody[class=mcnImageGroupBlockOuter]{
                padding-bottom:9px !important;
                padding-top:9px !important;
            }

        }	@media only screen and (max-width: 480px){
            table[class=mcnCaptionTopContent],table[class=mcnCaptionBottomContent]{
                width:100% !important;
            }

        }	@media only screen and (max-width: 480px){
            table[class=mcnCaptionLeftTextContentContainer],table[class=mcnCaptionRightTextContentContainer],table[class=mcnCaptionLeftImageContentContainer],table[class=mcnCaptionRightImageContentContainer],table[class=mcnImageCardLeftTextContentContainer],table[class=mcnImageCardRightTextContentContainer]{
                width:100% !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=mcnImageCardLeftImageContent],td[class=mcnImageCardRightImageContent]{
                padding-right:18px !important;
                padding-left:18px !important;
                padding-bottom:0 !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=mcnImageCardBottomImageContent]{
                padding-bottom:9px !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=mcnImageCardTopImageContent]{
                padding-top:18px !important;
            }

        }	@media only screen and (max-width: 480px){
            table[class=mcnCaptionLeftContentOuter] td[class=mcnTextContent],table[class=mcnCaptionRightContentOuter] td[class=mcnTextContent]{
                padding-top:9px !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=mcnCaptionBlockInner] table[class=mcnCaptionTopContent]:last-child td[class=mcnTextContent]{
                padding-top:18px !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=mcnBoxedTextContentColumn]{
                padding-left:18px !important;
                padding-right:18px !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=columnsContainer]{
                display:block !important;
                max-width:600px !important;
                width:100% !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=mcnTextContent]{
                padding-right:18px !important;
                padding-left:18px !important;
            }

        }	@media only screen and (max-width: 480px){
            table[id=templateContainer],table[id=templatePreheader],table[id=templateHeader],table[id=templateColumns],table[class=templateColumn],table[id=templateBody],table[id=templateFooter]{
                max-width:600px !important;
                width:100% !important;
            }

        }	@media only screen and (max-width: 480px){
            h1{
                font-size:24px !important;
                line-height:125% !important;
            }

        }	@media only screen and (max-width: 480px){
            h2{
                font-size:20px !important;
                line-height:125% !important;
            }

        }	@media only screen and (max-width: 480px){
            h3{
                font-size:18px !important;
                line-height:125% !important;
            }

        }	@media only screen and (max-width: 480px){
            h4{
                font-size:16px !important;
                line-height:125% !important;
            }

        }	@media only screen and (max-width: 480px){
            table[class=mcnBoxedTextContentContainer] td[class=mcnTextContent],td[class=mcnBoxedTextContentContainer] td[class=mcnTextContent] p{
                font-size:18px !important;
                line-height:125% !important;
            }

        }	@media only screen and (max-width: 480px){
            table[id=templatePreheader]{
                display:block !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=preheaderContainer] td[class=mcnTextContent],td[class=preheaderContainer] td[class=mcnTextContent] p{
                font-size:14px !important;
                line-height:115% !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=headerContainer] td[class=mcnTextContent],td[class=headerContainer] td[class=mcnTextContent] p{
                font-size:18px !important;
                line-height:125% !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=bodyContainer] td[class=mcnTextContent],td[class=bodyContainer] td[class=mcnTextContent] p{
                font-size:18px !important;
                line-height:125% !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=leftColumnContainer] td[class=mcnTextContent],td[class=leftColumnContainer] td[class=mcnTextContent] p{
                font-size:18px !important;
                line-height:125% !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=rightColumnContainer] td[class=mcnTextContent],td[class=rightColumnContainer] td[class=mcnTextContent] p{
                font-size:18px !important;
                line-height:125% !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=footerContainer] td[class=mcnTextContent],td[class=footerContainer] td[class=mcnTextContent] p{
                font-size:14px !important;
                line-height:115% !important;
            }

        }	@media only screen and (max-width: 480px){
            td[class=footerContainer] a[class=utilityLink]{
                display:block !important;
            }

        }
    </style>
</head>
<body leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0" style="margin: 0;padding: 0;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;background-color: #eee;height: 100% !important;width: 100% !important;">
<table align="left" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" id="bodyTable" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;margin: 0;padding: 0;background-color: #eee;height: 100% !important;width: 100% !important;">
    <tr>
        <td align="left" valign="top" id="bodyCell" style="mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;margin: 0;padding: 10px;border-top: 0;height: 100% !important;width: 100% !important;">
            <!-- BEGIN TEMPLATE // -->
            <table border="0" cellpadding="0" cellspacing="0" width="600" id="templateContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;border: 0;">

                <tr>
                    <td align="center" valign="top" style="mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                        <!-- BEGIN HEADER // -->
                        <table border="0" cellpadding="0" cellspacing="0" width="600" id="templateHeader" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;background-color: #fff;border-top: 1px solid #eee; border-bottom: 1px solid #eee;">
                            <tr>
                                <td valign="top" class="headerContainer" style="padding-top: 9px;padding-bottom: 9px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnTextBlock" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%; ">
                                        <tbody class="mcnTextBlockOuter">
                                        <tr>
                                            <td valign="top" class="mcnTextBlockInner" style="mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%; ">

                                                <table align="left" border="0" cellpadding="0" cellspacing="0" width="600" class="mcnTextContentContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%; ">
                                                    <tbody><tr>

                                                        <td width="50%" valign="top" class="mcnTextContent" style="padding-top: 9px;padding-right: 18px;padding-bottom: 9px;padding-left: 18px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #F05A1A;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align: left;">

                                                            <img src="http://dev.einspection.net/images/logo.png"   width="140"   alt="Dubai Tourism">
                                                        </td>
                                                        <td width="50%" valign="top" class="mcnTextContent" style="padding-top: 9px;padding-right: 18px;padding-bottom: 9px;padding-left: 18px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #F05A1A;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align: right;">

                                                            <img src="http://dev.einspection.net/images/dubai-logo.png"  width="100"   alt="Government of Dubai" />

                                                        </td>
                                                    </tr>
                                                    </tbody></table>

                                            </td>
                                        </tr>
                                        </tbody>
                                    </table></td>
                            </tr>
                        </table>
                        <!-- // END HEADER -->
                    </td>
                </tr>
                <tr>
                    <td align="center" valign="top" style="mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                        <!-- BEGIN BODY // -->
                        <table border="0" cellpadding="0" cellspacing="0" width="600" id="templateBody" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;background-color: #fff;border-top: 0;border-bottom: 1px solid #eee;">
                            <!-- START TABLE -->
                            <tr>
                                <td>
                                    <table align="center" border="0" cellpadding="0" cellspacing="0" width="580" class="mcnTextContentContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                                        <tbody>
                                        <tr>

                                            <td valign="top" width="50%" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align:right; border-bottom:1px dashed #ededed;">

                                                <p style="font-style: normal;text-align: left; direction:ltr;">Time<span style="font-family: 'DroidArabicKufi', tahoma,arial;">: <?php echo (isset($emailDateTime) && $emailDateTime!="")?date('h:i A', strtotime($emailDateTime)):date('h:i A', time());?> </span>
                                                    <br />Reference# <span style="font-family: 'DroidArabicKufi', tahoma,arial;">: <?php echo (isset($taskID))?$taskID:""?></span></p>

                                            </td>
                                            <td valign="top" width="50%" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align:right; border-bottom:1px dashed #ededed;">

                                                <p style="font-style: normal;text-align: right; direction:ltr;">Date <span style="font-family: 'DroidArabicKufi', tahoma,arial;">: <?php echo (isset($emailDateTime) && $emailDateTime!="")?date('d/m/Y', strtotime($emailDateTime)):date('d/m/Y', time()) ;?></span>

                                                </p>

                                            </td>

                                        </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            <!-- END TABLE -->
                            <tr>
                                <td valign="top" class="bodyContainer">
                                    <table align="center" border="0" cellpadding="0" cellspacing="0" width="580" class="mcnTextContentContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                                        <tbody>


                                        <!-- START TABLE -->
                                        <tr>
                                            <td>
                                                <table align="center" border="0" cellpadding="0" cellspacing="0" width="580" class="mcnTextContentContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                                                    <tbody>
                                                    <tr>

                                                        <td valign="middle"class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;background:#f8f8f8;font-size: 14px;line-height: 150%;text-align:right;border-bottom:4px solid #fff;">

                                                            <p style="font-style: normal;text-align: left; direction:ltr;">License Number</p>

                                                        </td>
                                                        <td valign="top" width="70%" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align:right; border-bottom:4px solid #fff;">

                                                            <p style="font-family: 'DroidArabicKufi', tahoma,arial;font-style: normal;text-align: left; direction:ltr;"><?php echo (isset($company_data["license_info"]))?$company_data["license_info"]:""?></p>

                                                        </td>

                                                    </tr>
                                                    <tr>

                                                        <td valign="middle"class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;background:#f8f8f8;font-size: 14px;line-height: 150%;text-align:left;border-bottom:4px solid #fff;">

                                                            <p style="font-family: 'DroidArabicKufi', tahoma,arial;font-style: normal;text-align: left; direction:ltr;">Hotel Name</p>

                                                        </td>
                                                        <td valign="top" width="70%" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align:right;border-bottom:4px solid #fff;">

                                                            <p style="font-family: 'DroidArabicKufi', tahoma,arial;font-style: normal;text-align: left; direction:ltr;"><?php echo (isset($company_data["company_name"]))?$company_data["company_name"]:""?></p>

                                                        </td>
                                                    </tr>




                                                    </tbody>
                                                </table>
                                            </td>
                                            <!-- END TABLE -->
                                        </tr>

                                        <!-- TABLE 2-->
                                        <tr>
                                            <td>
                                                <table align="center" border="0" cellpadding="0" cellspacing="0" width="580" class="mcnTextContentContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                                                    <tbody>
                                                    <tr>
                                                        <td valign="middle"class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;background:#f8f8f8;font-size: 14px;line-height: 150%;text-align:right;border-bottom:4px solid #fff;">

                                                            <p style="font-family: tahoma,arial;font-style: normal;text-align: left; direction:ltr;">
                                                                Dear valued partner, </p>
                                                            <p style="font-family: tahoma,arial;font-style: normal;text-align: left; direction:ltr;">
                                                                Greetings from Dubai Tourism. </p>
                                                            <p style="font-family: tahoma,arial;font-style: normal;text-align: left; direction:ltr;">
                                                                Your hotel has recently been inspected for the implementation of the ‘DTCM Hotel Sustainability Requirements’ (<b>Sustainability Requirements</b>), issued as a circular on 30 December 2018 in order to enable compliance with Dubai Tourism’s hotel classification system sustainability requirements.
                                                            </p>
                                                            <p style="font-family: tahoma,arial;font-style: normal;text-align: left; direction:ltr;">
                                                                The inspection results show that your hotel has unmet requirements numbers.
                                                                <br>
                                                                <br>
                                                            <table style="border: grey; " border="1">
                                                                <tr>
                                                                    <th style="padding:10px; width: 30%; text-align: initial">Sustainability Requirement No.</th>
                                                                    <th style="padding:10px; text-align: initial">Reasons Not Met</th>
                                                                </tr>

                                                                <?php
                                                                if(isset($expected_violations) && is_array($expected_violations) && count($expected_violations) > 0)
                                                                {
                                                                    foreach ($expected_violations as $expected_violation)
                                                                    {
                                                                        ?>
                                                                        <tr>
                                                                            <td style="padding:10px; width: 30%; text-align: initial"><?php echo (isset($expected_violation["name"]))?$expected_violation["name"]:""?></td>
                                                                            <td style="padding:10px;  text-align: initial"><?php echo (isset($expected_violation["question_desc_en"]))?$expected_violation["question_desc_en"]:""?></td>
                                                                        </tr>
                                                                        <?php
                                                                    }
                                                                }
                                                                ?>

                                                                </table>

                                                            </p>
                                                            <p style="font-family: tahoma,arial;font-style: normal;text-align: left; direction:ltr;">
                                                                We strongly encourage your team to read the ‘12 Steps Towards Sustainability Manual’ which provides tips and easy to implement measures for driving environmental initiatives within a hotel establishment. The manual can be accessed through the following link <a href="https://dst.dubaitourism.ae/Home/Programme" target="_blank" style=" color: blue !important;">https://dst.dubaitourism.ae/Home/Programme</a>
                                                            </p>
                                                            <p style="font-family: tahoma,arial;font-style: normal;text-align: left; direction:ltr;">
                                                                Dubai Tourism inspectors will be visiting your hotel again to follow up on the implementation of the unmet requirements within the next <?php echo (isset($workingDays) && $workingDays!="" && is_numeric($workingDays))?$workingDays:30; ?> working days. We remind you that although there is a grace period of 18 months for implementation, compliance with the Sustainability Requirements is mandatory in order to comply with Dubai Tourism’s hotel classification system.
                                                                 <br>
                                                                 <br>
                                                                Best of luck!
                                                                <br>
                                                                <br>
                                                                <br>
                                                                Best regards,

                                                            </p>

                                                        </td>
                                                    </tr>
                                                    
                                                      <?php 
                                                   if(isset($additional_notes) && $additional_notes!= "")
                                                   {
                                                       ?>
                                                        <tr>

                                                        
                                                        <td valign="top" width="" colspan="2" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;line-height: 150%;text-align:right; border-bottom:1px dashed #ededed;">

                                                            <p style="font-style: normal;text-align: right; direction:rtl; font-family: 'DroidArabicKufi', tahoma,arial; font-size: 13px;"><span style="font-family: 'DroidArabicKufi', tahoma,arial; text-align: right; "><?php echo $additional_notes;?> </span></p>

                                                        </td>
                                                        <td valign="top" width="" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;line-height: 150%;text-align:right; border-bottom:1px dashed #ededed;">

                                                            <p style="font-style: normal;text-align: right; direction:rtl; font-family: 'DroidArabicKufi', tahoma,arial; font-size: 13px;"><span style="font-family: 'DroidArabicKufi', tahoma,arial; text-align: right; ">ملاحظات إضافية :</span><br><b></b></p>

                                                        </td>

                                                    </tr>
                                                    
                                                       <?php 
                                                   }
                                                   ?>
                                                   
                                                   
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>

                                        <!-- END TABLE 2-->

                                        <!-- External Notes Start-->

                                        <!-- External notes end-->

                                        <!-- START TABLE -->

                                        <!-- END TABLE -->
                                        </tbody></table>

                                </td>
                            </tr>
                        </table>
                        <!-- // END BODY -->
                    </td>
                </tr>

                </tr>
            </table>
            <!-- // END TEMPLATE -->
        </td>
    </tr>
</table>
</body>
</html>