<!doctype html>
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
  <head>
    <title>
      
    </title>
    <!--[if !mso]><!-->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!--<![endif]-->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style type="text/css">
      #outlook a { padding:0; }
      body { margin:0;padding:0;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%; }
      table, td { border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt; }
      img { border:0;height:auto;line-height:100%; outline:none;text-decoration:none;-ms-interpolation-mode:bicubic; }
      p { display:block;margin:13px 0; }
    </style>
    <!--[if mso]>
    <noscript>
    <xml>
    <o:OfficeDocumentSettings>
      <o:AllowPNG/>
      <o:PixelsPerInch>96</o:PixelsPerInch>
    </o:OfficeDocumentSettings>
    </xml>
    </noscript>
    <![endif]-->
    <!--[if lte mso 11]>
    <style type="text/css">
      .mj-outlook-group-fix { width:100% !important; }
    </style>
    <![endif]-->
    
      <!--[if !mso]><!-->
      <link href="https://fonts.googleapis.com/css?family=Ubuntu:300,400,500,700" rel="stylesheet" type="text/css">
      <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet" type="text/css">
      <style type="text/css">
         @import url(https://fonts.googleapis.com/css?family=Ubuntu:300,400,500,700);
         @import url(https://fonts.googleapis.com/css2?family=Oswald:wght@200&family=Quicksand:wght@400;500;600;700&display=swap);
      </style>
      <!--<![endif]-->

    
    
    <style type="text/css">
      @media only screen and (min-width:480px) {
        .mj-column-per-100 { width:100% !important; max-width: 100%; }
      }
    </style>
    <style media="screen and (min-width:480px)">
      .moz-text-html .mj-column-per-100 { width:100% !important; max-width: 100%; }
    </style>
    
  
    <style type="text/css">
    
    
    </style>
    <style type="text/css">
    
    </style>
    
  </head>
  <body style="word-spacing:normal;background-color:white;">
    
    
      <div
         style="background-color:white;"
      >
        
      
      <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" role="presentation" style="width:800px;" width="800" bgcolor="#ffffff" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
    
      
      <div  style="background:#ffffff;background-color:#ffffff;margin:0px auto;max-width:800px;">
        
        <table
           align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;background-color:#ffffff;width:100%;"
        >
          <tbody>
            <tr>
              <td
                 style="direction:ltr;font-size:0px;padding:80px 0;text-align:center;"
              >
                <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:800px;" ><![endif]-->
            
      <div
         class="mj-column-per-100 mj-outlook-group-fix" style="border-radius: 6px;border: 1px solid #eee;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;"
      >
        
      <table
         border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%"
      >
        <tbody>
          
              <tr>
                <td
                   align="center" style="font-size:0px;padding:30px 25px 0px;word-break:break-word;"
                >
                  
      <div
         style="padding: 15px;"
      ><img src="{{ asset('/web/images/ra-cafe-logo.png') }}" height="80" alt="" style="height:auto;width:35%;"></div>
    
                </td>
              </tr>

              <tr>
                <td
                   align="center" style="font-size:0px;padding:10px 25px;word-break:break-word;"
                >
                  
      <div
         style="padding: 10px;font-family:Ubuntu;font-size:18px;font-weight:bolder;line-height:1;text-align:center;color:#3c4858;"
      >Account Activation</div>
    
                </td>
              </tr>
            
              <tr>
                <td
                   align="left" style="font-size:0px;padding:15px 30px 15px;word-break:break-word;"
                >
                  
      <div
         style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:bolder;line-height:1;text-align:left;color:#333e49;margin-top: 30px;"
      >Hi {{$student->first_name}} {{$student->last_name}},</div>
    
                </td>
              </tr>
            
              <tr>
                <td
                   align="left" style="font-size:0px;padding:15px 30px 15px;word-break:break-word;"
                >
                  
      <div
         style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:400;line-height:1.4;text-align:left;color:#333e49;"
      >We received a request to reset your password. If you made this request, please click the button below to set a new password:</div>
    
                </td>
              </tr>
            
              <tr>
                <td
                   align="left" style="font-size:0px;padding:5px 30px 10px;word-break:break-word;"
                > 
                  
      <div
         style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:800;line-height:1;text-align:center;text-decoration:white;color:#333e49;"
      ><a href="{{ url('cafe/password/reset', $info['token_email']) }}" style="text-align:center; display: inline-block; background: #2c2d4d; color: white; font-family: Helvetica,Arial,sans-serif !important; font-size: 14px; font-weight: bolder; line-height: 120%; letter-spacing: .4px;  margin: 0; text-decoration: none; text-transform: none; padding: 10px 25px; mso-padding-alt: 0px; border-radius: 30px;"> Reset Password</a></div>
    
                </td>
              </tr>
            
              {{-- <tr>
                <td
                   align="left" style="font-size:0px;padding:15px 30px 30px;word-break:break-word;"
                > 
                  <div
                    style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:400;line-height:1;text-align:left;color:#333e49;"
                  >If the link doesn’t work, copy and paste this URL into your browser: <br>
                  {{ url('cafe/password/reset', $info['token_email']) }}</div>
    
                </td>
              </tr>  --}}

              <tr>
                <td
                   align="left" style="font-size:0px;padding:15px 30px 30px;word-break:break-word;"
                > 
                  <div
                    style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:400;line-height:1;text-align:left;color:#333e49;"
                  >If you did not request a password reset, you can safely ignore this email — your account will remain secure.</div>
    
                </td>
              </tr>

              {{-- <tr>
                <td
                   align="left" style="font-size:0px;padding:15px 30px 30px;word-break:break-word;"
                > 
                  <div
                    style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:400;line-height:1;text-align:left;color:#333e49;"
                  >Need help? Reach out to us anytime at support@reseachadmission.com</div>
    
                </td>
              </tr> --}}

              <tr>
                <td
                   align="left" style="font-size:0px;padding:15px 30px 0px;word-break:break-word;"
                >

                <div
                  style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:bolder;line-height:1;text-align:left;color:#333e49;"
                >Thank You,

                </div>

                </td>
              </tr>

              <tr>
                <td
                   align="left" style="font-size:0px;padding:7px 30px 20px;word-break:break-word;"
                >

                <div
                  style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:bolder;line-height:1;text-align:left;color:#333e49;"
                >The Research Café Team 

                </div>

                </td>
              </tr>
              <tr>
                <td
                   align="center" style="font-size:0px;word-break:break-word;"
                >
                  
      <div
         style="padding: 22px 10px 22px 10px;border-radius: 0px;font-family: Helvetica,Arial,sans-serif!important;font-size:14px;font-weight:400;line-height:1.4;text-align:center;color:#333e49;"
      >Research Admission Platform provides a pre-screening process to enhance the efficiency of the<br>doctoral admission procedure before submitting a formal application.</div>
    
                </td>
              </tr>
            
              <tr>
                <td
                   align="center" style="font-size:0px;word-break:break-word;"
                >
                  
      <div
         style="padding: 0px 10px 24px 10px;border-radius: 0px 0px 5px 5px;font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:400;line-height:1;text-align:center;color:#333e49;font-style: italic;"
      >Copyright © {{date('Y')}} Research Admission</div>
    
                </td>
              </tr>
            
        </tbody>
      </table>
    
      </div>
    
          <!--[if mso | IE]></td></tr></table><![endif]-->
              </td>
            </tr>
          </tbody>
        </table>
        
      </div>
    
      
      <!--[if mso | IE]></td></tr></table><![endif]-->
    
    
      </div>
    
  </body>
</html>
  