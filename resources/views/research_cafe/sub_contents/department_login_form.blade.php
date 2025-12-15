<div class="form_box">
   <form id="department_signin" method="POST" action="http://research-department.test/dept-admin/department-signin-v2" class="wait">
      <input type="hidden" name="validation" value="invalid"/> 
      <input type="hidden" id="department_last_logged_timezone" name="last_logged_timezone"/>
      <div class="title_box mt-0">
         <div class="left">
            <img class="img-responsive" src="{{ asset('web/images/ra-square-logo.png') }}" alt="Logo">
         </div>
         <div class="right">
            <span class="light_text">If you're a department of an institute / University</span>
            <h5 class="mb-0">Login to your Account</h5>
         </div>
      </div>
      <input type="email" id="email" placeholder="Email Address" name="email" value="" autocomplete="off">
      <input type="password" id="password" placeholder="Password" name="password" value="" autocomplete="off">
      <button type="submit" class="login_button my-3">{{ __('Login') }}</button>
   </form>

   <p><a href="{{ url('/login') }}">Back to Main Login</a></p>
   {{-- <p class="mb-0"><a href="https://researchadmission.com/dept-admin/forgot-password" class="link">Forgot your password?</a></p> --}}
   <p class="mb-0"><a href="http://research-department.test/dept-admin/forgot-password" class="link">Forgot your password?</a></p>
   {{-- <p>Don't have an account? <a href="https://researchadmission.com/dept-admin/create-new-account" class="link">Create New Account</a></p> --}}
   {{-- <p>Don't have an account? <a href="http://research-department.test/dept-admin/create-new-account" class="link">Create New Account</a></p> --}}

   <div class="unable_msg">
      <span class="top_line">Unable to log in?</span> Already registered but can’t sign in? Contact our support team at <span class="bold_text">support@researchadmission.com</span>
   </div>
</div>

<script>
    $(function(){
         $('#department_last_logged_timezone').val(moment.tz.guess()); 
      
         $('#department_signin').on('submit', function(event){ 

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
               $.post("{{route('post-ajax',['name'=>'department_sigin_form_validation'])}}", form_data, function(res){
                  $("input[name='validation']").val('valid'); 
                  $('.wait').waitMe("hide"); 
                  self.submit();  
               }).fail(function(err){
                  pop_up_msg(err_msg(err), 'error'); 
                     $('.wait').waitMe("hide");
               });
            }
         });
      });
</script>