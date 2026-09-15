<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <title>Admin Login &bull; Research Admission</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      {{-- <meta name="description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many" /> --}}
      <meta name="description" content="Simplify your PhD Supervisor Search — Connect, Collaborate, and Begin your doctoral journey with ease." />
      <meta name="keywords" content="" />
      <!-- facebook tags -->
      <meta property="og:type" content="website" />
      <meta property="og:url" content="{{ url()->current() }}" />
      <meta property="og:title" content="Research Admission" />
      <meta property="og:description" content="Simplify your PhD Supervisor Search — Connect, Collaborate, and Begin your doctoral journey with ease." />
      <meta property="og:image" content="{{ asset('website/thumbnail.jpg') }}" />
      <meta property="og:image:width" content="1200" />
      <meta property="og:image:height" content="630" />

      <!-- Social profile links -->
      <meta property="article:publisher" content="https://www.facebook.com/researchadmission" />
      <meta property="article:author" content="https://www.linkedin.com/company/researchadmission" />

      {{-- <meta property="og:url" content="http://www.facebook.com/researchadmission" />
      <meta property="og:type" content="website" />
      <meta property="og:title" content="Research Admission" />
      <meta property="og:description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many" />
      <!-- Linkedin tags -->
      <meta property="og:url" content="https://www.linkedin.com/company/researchadmission" />
      <meta property="og:type" content="website" />
      <meta property="og:title" content="Research Admission" />
      <meta property="og:description" content="Information & Guidance on the PhD Process, Connect with Supervisor and Many" />  --}}

      <link rel="shortcut icon" href="{{asset('web/images/ra-square-logo.png') }}">
      <link href="{{ asset('web/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Assistant:wght@200..800&display=swap" rel="stylesheet">
      <link href="{{asset('assets/flaticon-2.6-0/css/uicons-regular-rounded.css')}}" rel="stylesheet" type="text/css" />
      <link href="{{ asset('css/noty/lib/noty.css') }}" rel="stylesheet" type="text/css">
      <link href="{{ asset('css/noty/lib/themes/sunset.css') }}" rel="stylesheet" type="text/css">
      <link href="{{ asset('css/wait-me/waitMe.min.css') }}" rel="stylesheet" type="text/css">
      <link href="{{asset('web/css/style.css')}}" rel="stylesheet" type="text/css" id="theme-opt" />

      <link rel="stylesheet" href="{{asset('web/css/tiny-slider.css')}}"/>

      <!-- Google tag (gtag.js) -->
      <script async src="https://www.googletagmanager.com/gtag/js?id=G-00ED5742H3"></script>
      <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', 'G-00ED5742H3');
      </script>

      <style>
      * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Assistant", serif;
      }
      html, body {
            height: 100%;
            margin: 0;
      }
      body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: #afaad659;
            font-size: .95rem;
            color: #716979d9;
            font-weight: 300;
      }
      *, *:after, *:before {
            box-sizing: border-box;
            padding: 0;
            margin: 0;
      }
      .full_body {
            grid-template-columns: 1fr 1fr;
            height: 100vh;
      }
      .full_body .main_area {
            order: 1;
            padding:  40px;
            background: #fff;
            height: 100vh;
            background-size: cover !important;
            background-position: bottom !important;
      }
      .full_body .menu_btn{
            position: absolute;
            right: 2rem;
            top: 2rem;
            display: flex;
      }
      .full_body .btn_item a{
            background: #fff;
            height: 2.05rem;
            border-radius: .375rem;
            color: #50519e;
            border: 1px solid #afaad62e;
            justify-content: center;
            display: flex;
            font-size: .75rem;
            line-height: 2rem;
            padding: 0 .75rem;
            font-weight: 500;
      }
      .full_body .btn_item a .fi{
            margin-top: .1rem;
      }
      .full_body .btn_item a:hover {
            color: #1e2125;
            background-color: #ddd2db;
            transition: all 0.5s ease;
            border: 1px solid #cdccd1d4;
      }
      .full_body .centered {
            display: flex;
            align-items: center;
            justify-content: center;
      }
      .full_body .no_overflow {
            display: flex;
            align-items: center;
            overflow: hidden;
      }
      .full_body h5 {
            font-size: 1.25rem !important;
            font-weight: 500;
            position: relative;
            color: #372580;
      }
      .full_body p {
            color: #867992;
      }
      .full_body .img {
            height: 100%;
            object-fit: cover;
            max-width: auto;
      }
      .full_body .login_button {
            outline-color: #734E96;
            width: 100%;
            border: none;
            background-color: #372580;
            padding: 13px 17px;
            color: #fff;
            border-radius: 0.375rem;
            font-size: .95rem;
            cursor: pointer;
            transition: box-shadow 0.25s ease-in-out, background-color 0.3s;
      }
      .full_body .login_button:hover {
            box-shadow: 0 0 0 0.1rem #37258069;
      }
      .full_body .login_button:active {
            background-color: #372580ad;
            box-shadow: 0 0 0 0.1rem #37258069;
      }

      .full_body .main_area .form_box {
            width: 25rem;
            /* display: none; */
            border: 1px solid #dee2e6;
            border-radius: .375rem;
            background: rgb(0 0 0 / 5%);
            backdrop-filter: blur(27px);
            border: 1px solid rgb(255 255 255 / 13%);
            box-shadow: 0 32px 64px rgb(0 0 0 / 20%), inset 0 1px 0 rgb(255 255 255 / 30%);
      }
      .full_body .main_area .form_box .top{
            width: 16rem;
            text-align: center;
            margin: 0 auto;
            padding: 2rem 0;
      }
      .full_body .main_area .form_box .form_part{
            background: #fff;
            padding: 2rem;
            border-bottom-left-radius: .375rem;
            border-bottom-right-radius: .375rem;
      }
      .full_body .main_area .form_box .top img{
            width: 100%;
      }
      .full_body .main_area .form_box .form_part h5{
            margin-top: -0.5rem;
            margin-bottom: .5rem;
            text-align: center;
      }
      .full_body .main_area .title_box {
            display: flex;
            width: 100%;
            padding-bottom: 2rem;
      }
      .full_body .main_area .title_box .left {
            width: 3.5rem;
      }
      .full_body .main_area .title_box .right {
            width: calc(100% - 3.5rem);
            align-self: center;
            line-height: 1.25;
      }
      .full_body .main_area .title_box .left img {
            width: 2.75rem;
            height: 2.75rem;
            border: 1px solid #afaad62e;
            margin-top: 0.05rem;
      }
      .full_body .main_area .title_box .right .light_text{
            font-weight: 400;
            color: #291e35d9;
      }
      .full_body .main_area input[type=text], .full_body .main_area input[type=password], .full_body .main_area select, .full_body .main_area input[type=email] {
            width: 100%;
            padding: .5rem .75rem;
            margin: 1rem 0;
            display: block;
            border: 1px solid #dee2e6;
            border-radius: .375rem;
            box-sizing: border-box;
            background-color: #F6F5F7;
            font-size: .85rem;
            color: #4F4659;
            outline: none;
            transition: box-shadow 0.25s ease-in-out,  background-image 0.25s;
        }
            .full_body .main_area input[type=text]:focus, .full_body .main_area input[type=password]:focus, .full_body .main_area select:focus, .full_body .main_area input[type=email]:focus {
                border-color: #afaad6;
                background: #FAF8FD;
                background: #FDFCFE;
        }

      @media only screen and (max-width:  800px) {
            .full_body {
               grid-template-columns: auto;
            }
            .full_body .main_area {
               order: 2;
               padding: 20px;
            }
            .full_body .order_right {
               order: 1;
            }
            .full_body .centered {
               align-items: flex-start;
            }
            .full_body .no_overflow {
               align-items: flex-start;
            }
            .full_body .img {
               width: 100vw;
            }
      }
      @media only screen and (max-height:  600px) {
            .full_body .img {
               width: 120%;
            }
      }

      /* Custom Tooltip */
      .tooltip-popup {
            position: fixed;
            background: #333;
            color: #fff;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 13px;
            z-index: 9999;
            white-space: nowrap;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            transform: translateY(-8px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.2s ease;
      }
      .tooltip-popup.show {
            opacity: 1;
            transform: translateY(0);
      }
      .tooltip-popup::after {
            content: '';
            position: absolute;
            width: 0;
            height: 0;
      }
      .tooltip-popup::after {
            bottom: -6px;
            left: 50%;
            margin-left: -6px;
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-top: 6px solid #333;
      }
      .tooltip-popup.left::after {
            top: 50%;
            left: auto;
            right: -6px;
            margin-left: 0;
            margin-top: -6px;
            border: none;
            border-top: 6px solid transparent;
            border-bottom: 6px solid transparent;
            border-left: 6px solid #333;
      }


      canvas#bg { position: fixed; inset: 0; width: 100%; height: 100%; }

      </style>
   </head>

   <body>
      <canvas id="bg"></canvas>
      <div class="full_body">
            <div class="menu_btn">
                  <div class="btn_item">
                        <a href="{{ url('https://www.researchadmission.com/') }}">
                              <i class="fi fi-rr-house-chimney me-2"></i>
                              Home
                        </a>
                  </div>
            </div>
         {{-- <div class="main_area centered" style="background: url('{{ asset('web/images/ra-bg-banner1.png') }}') center center;"> --}}
         <div class="main_area centered">

            <div class="form_box">
                <div class="top">
                  <img class="img-responsive" src="{{ asset('web/images/ra-cafe-logo.png') }}" alt="Logo">
                </div>
                    <div class="form_part">
                        <h5>Login to your Account</h5>
                        <form id="cafe_signin" method="POST" action="{{ route('cafe-admin-signin') }}"  class="wait">
                            @csrf
                            <input type="hidden" name="validation" value="invalid"/>
                            <input type="hidden" id="cafe_last_logged_timezone" name="last_logged_timezone"/>
                             @if ($message = Session::get('success'))
                                 <div class="row mb-1">
                                     <div class="col-md-12">
                                         <div class="alert alert-success">
                                         {{@$message}}
                                         </div>
                                     </div>
                                 </div>
                             @endif
                             <div class="row">
                                 <div class="col-md-12">
                                     <input type="email" id="email" class="form-control" name="email" value="{{ old('email') }}"  placeholder="Email Address">
                                     <input type="password" id="password" name="password" class="form-control" placeholder="Password">
                                     <button type="submit" class="btn login_button mt-3">
                                         {{ __('Login') }}
                                     </button>
                                 </div>
                             </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

      <script src="{{ asset('css/jquery.min.js') }}"></script>
      <script src="{{asset('web/js/bootstrap.bundle.min.js')}}"></script>

      <script src="{{ asset('css/jquery-form/dist/jquery.form.min.js') }}"></script>
      <script src="{{ asset('css/noty/lib/noty.min.js') }}"></script>
      <script src="{{ asset('css/wait-me/waitMe.min.js') }}"></script>

      <script src="{{ asset('css/moment/min/moment-with-locales.min.js') }}"></script>
      <script src="{{ asset('css/moment-timezone/builds/moment-timezone-with-data.min.js') }}"></script>
      <script src="{{asset('web/js/feather.min.js')}}"></script>
      <script src="{{asset('web/js/app.js')}}"></script>

      <script src="{{asset('web/js/tiny-slider.js')}}"></script>


    @if ($message = Session::get('error'))
    <script type="text/javascript">
        $(document).ready(function(){
            var msg = "{{ $message }}";
            notify('error',msg);
        });
    </script>
    @endif

      <script>

            function wait_me(selector, config=null){

               if(config){

                  selector.waitMe(config);

               }else{

                  selector.waitMe({
                        effect: 'facebook',
                        //color: '#000',
                        text: 'Please! Wait ...'
                  });
               }
            }


            function pop_up_msg(msg='No message specified', type='success', callback=null){
               new Noty({
               theme:'sunset',
               text: msg,
               type: type,
               timeout:1500,
               callbacks:{
                  afterClose: callback
               }
               }).show();
            }

            function err_msg(err){

               var msg="Request failed to process, try again later.";

               if(err.responseJSON && err.responseJSON.msg){
               msg=err.responseJSON.msg;
               }

               return msg;

            }

            function ajax_form(form, cllback=null, config={spinner: true}){

               $('.btn-submit').prop('disabled', true);
               var redirect=$(form).data('redirect');

               if(typeof config=='object'){

               if(config.spinner) wait_me($(form));

               }

               $(form).ajaxSubmit({
                  xhrFields: {
                     withCredentials: true
                  },
               success:function(res){
                  wait_me($(form), 'hide');
                  if(res.msg){

                     pop_up_msg(res.msg, 'success', function(){

                        $('.btn-submit').prop('disabled', false);

                        if(redirect) window.location.replace(redirect);
                        else if(typeof cllback=='function'){
                        cllback(form, res);
                        }
                     });
                  }

                  //$.notify(res.msg, 'success');
               },
               error:function(res){

                  wait_me($(form), 'hide');

                  var msg="Request failed to process, try again later.";

                  if(res.responseJSON && res.responseJSON.msg){
                  msg=res.responseJSON.msg;
                  }

                  pop_up_msg(msg, 'error');
                  $('.btn-submit').prop('disabled', false);

               }

               });

            } //End of ajax form definition


            $('.inline-ajax-form').on('submit', function(event){
               event.preventDefault();
               ajax_form(this, function(){
                  window.location.replace(res.data.redirect_url);
               });
            });

            $(function(){
                $('#cafe_last_logged_timezone').val(moment.tz.guess());

                $('#cafe_signin').on('submit', function(event){
                    $('.wait').waitMe({effect : 'facebook', text : 'Please wait...'});
                    var v=$("input[name='validation']").val();
                    var self =$(this);
                    if(v=='invalid'){
                    event.preventDefault();
                    var email =$("#email").val();
                    var password =$("#password").val();

                    var form_data ={
                        'email':email,
                        'password':password,
                    }
                    $.post("{{route('post-ajax',['name'=>'cafe_sigin_form_validation'])}}", form_data, function(res){
                        $("input[name='validation']").val('valid');
                        $('.wait').waitMe("hide");
                        self.submit();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                            $('.wait').waitMe("hide");
                    });
                    }
                });

               $('.bg-img').css({
                  'background': "url('web/images/bg.png') center center",
                  'background-repeat': 'no-repeat',
                  'background-size': 'cover',
                     'height': '99.7vh'
               });

            });
      </script>
      <script>
            const canvas = document.getElementById('bg');
            const ctx = canvas.getContext('2d');
            let W, H, nodes, frame = 0;

            const PALETTE = [
            'rgba(61,47,160,',
            'rgba(101,85,212,',
            'rgba(180,140,40,',
            'rgba(80,60,180,',
            ];

            function resize() {
            W = canvas.width = window.innerWidth;
            H = canvas.height = window.innerHeight;
            init();
            }

            function init() {
            const count = Math.floor((W * H) / 12000);
            nodes = Array.from({ length: count }, () => ({
            x: Math.random() * W,
            y: Math.random() * H,
            vx: (Math.random() - 0.5) * 0.3,
            vy: (Math.random() - 0.5) * 0.3,
            r: Math.random() * 2.5 + 1,
            c: PALETTE[Math.floor(Math.random() * PALETTE.length)],
            pulse: Math.random() * Math.PI * 2,
            }));
            }

            function drawHelix() {
            const segments = 14;
            const segH = H / segments;
            const cx = W * 0.72;
            const amp = 55;
            const t = frame * 0.007;
            ctx.lineWidth = 1.2;
            for (let s = 0; s < segments; s++) {
            const y0 = s * segH, y1 = (s + 1) * segH;
            const ax0 = cx + Math.sin(s / segments * Math.PI * 4 + t) * amp;
            const ax1 = cx + Math.sin((s + 1) / segments * Math.PI * 4 + t) * amp;
            ctx.beginPath(); ctx.moveTo(ax0, y0); ctx.lineTo(ax1, y1);
            ctx.strokeStyle = 'rgba(61,47,160,0.3)'; ctx.stroke();
            const bx0 = cx - Math.sin(s / segments * Math.PI * 4 + t) * amp;
            const bx1 = cx - Math.sin((s + 1) / segments * Math.PI * 4 + t) * amp;
            ctx.beginPath(); ctx.moveTo(bx0, y0); ctx.lineTo(bx1, y1);
            ctx.strokeStyle = 'rgba(180,140,40,0.25)'; ctx.stroke();
            if (s % 2 === 0) {
                  const my = (y0 + y1) / 2, mx = (ax0 + ax1) / 2, mbx = (bx0 + bx1) / 2;
                  ctx.beginPath(); ctx.moveTo(mx, my); ctx.lineTo(mbx, my);
                  ctx.strokeStyle = 'rgba(61,47,160,0.15)'; ctx.lineWidth = 0.8; ctx.stroke();
                  ctx.lineWidth = 1.2;
            }
            }
            }

            function draw() {
            frame++;
            ctx.clearRect(0, 0, W, H);

            const grad = ctx.createRadialGradient(W * 0.35, H * 0.4, 0, W * 0.35, H * 0.4, W * 0.9);
            grad.addColorStop(0, '#ffffff');
            grad.addColorStop(0.5, '#f0edf8');
            grad.addColorStop(1, '#e6e1f5');
            ctx.fillStyle = grad; ctx.fillRect(0, 0, W, H);

            const g2 = ctx.createRadialGradient(W * 0.85, H * 0.1, 0, W * 0.85, H * 0.1, W * 0.45);
            g2.addColorStop(0, 'rgba(101,85,212,0.13)'); g2.addColorStop(1, 'transparent');
            ctx.fillStyle = g2; ctx.fillRect(0, 0, W, H);

            const g3 = ctx.createRadialGradient(W * 0.08, H * 0.88, 0, W * 0.08, H * 0.88, W * 0.35);
            g3.addColorStop(0, 'rgba(196,164,74,0.14)'); g3.addColorStop(1, 'transparent');
            ctx.fillStyle = g3; ctx.fillRect(0, 0, W, H);

            const g4 = ctx.createRadialGradient(W * 0.15, H * 0.45, 0, W * 0.15, H * 0.45, W * 0.3);
            g4.addColorStop(0, 'rgba(61,47,160,0.07)'); g4.addColorStop(1, 'transparent');
            ctx.fillStyle = g4; ctx.fillRect(0, 0, W, H);

            drawHelix();

            const maxDist = 120;
            for (let i = 0; i < nodes.length; i++) {
            const n = nodes[i];
            n.x += n.vx; n.y += n.vy;
            if (n.x < 0 || n.x > W) n.vx *= -1;
            if (n.y < 0 || n.y > H) n.vy *= -1;
            n.pulse += 0.02;
            for (let j = i + 1; j < nodes.length; j++) {
                  const m = nodes[j];
                  const dx = n.x - m.x, dy = n.y - m.y;
                  const dist = Math.sqrt(dx * dx + dy * dy);
                  if (dist < maxDist) {
                  ctx.beginPath(); ctx.moveTo(n.x, n.y); ctx.lineTo(m.x, m.y);
                  ctx.strokeStyle = `rgba(101,85,212,${(1 - dist / maxDist) * 0.12})`;
                  ctx.lineWidth = 0.6; ctx.stroke();
                  }
            }
            const pr = n.r + Math.sin(n.pulse) * 0.5;
            ctx.beginPath(); ctx.arc(n.x, n.y, pr, 0, Math.PI * 2);
            ctx.fillStyle = n.c + '0.5)'; ctx.fill();
            }

            requestAnimationFrame(draw);
            }

            window.addEventListener('resize', resize);
            resize();
            draw();
      </script>
   </body>
</html>
