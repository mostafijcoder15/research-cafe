<div class="login-form">
   <h5 class="form-title">Login to your Supervisor Account</h5>
   <form id="supervisor_signup" method="POST" action="http://research_supervisor.test/supervisor/supervisor-signin" class="wait"> 
      <input type="hidden" name="validation" value="invalid"/> 
      <input type="hidden" id="supervisor_last_logged_timezone" name="last_logged_timezone"/>  
      <label for="login" class="login">
         <i class="fi fi-rr-envelope"></i>
         <input type="email" id="email" placeholder="Email Address" name="email" value="" autocomplete="off">
      </label>
      <label for="passwd" class="passwd">
         <i class="fi fi-rr-key"></i>
         <input type="password" id="password" placeholder="Password" name="password" value="" autocomplete="off">
      </label>
      <button class="button">{{ __('Login') }}</button>
   </form>
   <div class="lost-passwd">
      <i class="fi fi-rr-arrow-small-left me-1"></i>
      <a href="">Back to Main Login</a>
   </div>
   <div class="lost-passwd">
       <a href="http://research_supervisor.test/supervisor/password/reset">Forgot your password?</a>
   </div>
   <div class="lost-passwd mt-1">
      Don't have an account ? 
      <a href="http://research_supervisor.test/supervisor/create-new-account">Create New Account</a>
  </div>
</div>

<script>
    $(function(){
        $('#supervisor_last_logged_timezone').val(moment.tz.guess()); 
      
        $('#supervisor_signup').on('submit', function(event){ 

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
               $.post("{{route('post-ajax',['name'=>'supervisor_sigin_form_validation'])}}", form_data, function(res){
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