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
                 style="direction:ltr;font-size:0px;padding:28px 0;text-align:center;"
              >
                <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:800px;" ><![endif]-->
            
      <div
         class="mj-column-per-100 mj-outlook-group-fix" style="border-radius: 6px;border: 1px solid #eee;font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;"
      >
        
      <table
         border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%"
      >
        <tbody>
            @php
                $hashids = new \Hashids\Hashids('student_wishlist_signup', 25);
            @endphp
              <tr>
                <td
                   align="center" style="font-size:0px;padding:29px 10px 10px 10px;word-break:break-word;"
                >
                  
      <div
         style="padding: 15px;"
      ><img src="{{ asset('/web/images/research_admission.png') }}" alt="" style="height:auto;width:25%;"></div>
    
                </td>
              </tr>
            
              <tr>
                <td
                   align="left" style="font-size:0px;padding:15px 30px 15px;word-break:break-word;"
                >
                  
      <div
         style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:bolder;line-height:1;text-align:left;color:#333e49;margin-top: 30px;"
      >Dear {{ $name }},</div>
    
                </td>
              </tr>

              <tr>
                <td
                   align="left" style="font-size:0px;padding:15px 30px 15px;word-break:break-word;"
                >
                  
      <div
         style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:400;line-height:1.4;text-align:left;color:#333e49;"
      >I have found the Research Admission Platform incredibly helpful in my own search for a research supervisor. The platform is a free and easy-to-use tool that can help you connect with potential supervisors.</div>
    
                </td>
              </tr>
            
              <tr>
                <td
                   align="left" style="font-size:0px;padding:15px 30px 15px;word-break:break-word;"
                >
                  
      <div
         style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:400;line-height:1.4;text-align:left;color:#333e49;"
      >To register, Please click the below link</div>
    
                </td>
              </tr>

              <tr>
                <td
                   align="left" style="font-size:0px;padding:15px 30px 15px;word-break:break-word;"
                >
                  
      <div
         style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:800;line-height:1;text-align:center;text-decoration:white;color:#333e49;"
      ><a href="{{ url('/applicant/register/'.$hashids->encode($student_id)) }}" style="text-align:center; display: inline-block; background: #141639c4; color: white; font-family: Helvetica,Arial,sans-serif !important; font-size: 14px; font-weight: bolder; line-height: 120%; letter-spacing: .4px;  margin: 0; text-decoration: none; text-transform: none; padding: 10px 25px; mso-padding-alt: 0px; border-radius: 30px;"> click here</a></div>
    
                </td>
              </tr>
            
    
            
              <tr>
                <td
                   align="left" style="font-size:0px;padding:15px 30px 15px;word-break:break-word;"
                >
                  
      <div
         style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:400;line-height:1.4;text-align:left;color:#333e49;"
      > It allows you to submit your research proposal to multiple supervisors with just a few clicks. You can then track the real-time status of your application and receive a decision quickly. I found this feature particularly useful, as it allowed me to keep track of the progress of my applications without having to constantly follow up with supervisors.</div>
    
                </td>
              </tr>
              <tr>
                <td
                   align="left" style="font-size:0px;padding:15px 30px 15px;word-break:break-word;"
                >
                  
      <div
         style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:400;line-height:1.4;text-align:left;color:#333e49;"
      >I think you would find it to be a valuable resource in your own search for a research supervisor. It's free to use and can save you a lot of time and effort in finding the right match for your research interests. If you have any questions about the platform or would like some help getting started, please don't hesitate to reach out to me.</div>
    
                </td>
              </tr>
            
              <tr>
                <td
                   align="left" style="font-size:0px;padding:15px 30px 0px;word-break:break-word;"
                >
                  
      <div
         style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:400;line-height:1;text-align:left;color:#333e49;"
      >Best regards,</div>
    
                </td>
              </tr>

              <tr>
                <td
                   align="left" style="font-size:0px;padding:7px 30px 33px;word-break:break-word;"
                >
                  
      <div
         style="font-family: Helvetica,Arial,sans-serif !important;font-size:14px;font-weight:bolder;line-height:1;text-align:left;color:#333e49;"
      >{{$applicant_name}}</div>
    
                </td>
              </tr>
            
              <tr>
                <td
                   align="center" style="font-size:0px;word-break:break-word;"
                >
                  
      <div
         style="padding: 22px 10px 22px 10px;border-radius: 0px;font-family: Helvetica,Arial,sans-serif !important;font-size: 14px;font-weight: 400;line-height: 1.4;text-align: center;color: #333e49;border-top: 1px solid #eee;width: 90%;"
      >This email was sent to {{$receive_email}} </div>
    
                </td>
              </tr>
            
              <tr>
                <td
                   align="center" style="font-size:0px;word-break:break-word;"
                >
                  
      <div
         style="padding: 0px 10px 22px 10px;border-radius: 0px;font-family: Helvetica,Arial,sans-serif!important;font-size:14px;font-weight:400;line-height:1.4;text-align:center;color:#333e49;"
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
  