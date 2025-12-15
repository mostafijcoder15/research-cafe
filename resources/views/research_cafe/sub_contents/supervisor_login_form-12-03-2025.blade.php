<h6 class="mt-3 mb-4" style="text-align: center; font-weight: 800; font-size: 18px !important;">Login to your Supervisor Account</h6>
<form id="supervisor_signup" method="POST" action="http://research_supervisor.test/supervisor/supervisor-signin"> 
   <input type="hidden" name="validation" value="invalid"/> 
    <input type="hidden" id="supervisor_last_logged_timezone" name="last_logged_timezone"/>  
    <div class="wait">
        <div class="col-md-12 mt-3 pt-2">
           <div class="mb-3"> 
              <div class="form-group">
                 <input type="email" class="form-control" id="email" placeholder="" name="email" value="" autocomplete="off">
                 <label for="Email">Email </label>
              </div>
           </div>
        </div>
        <div class="col-md-12 mt-1">
           <div class="mb-3"> 
              <div class="form-group">
                 <input type="password" class="form-control" id="password" placeholder="" name="password" value="" autocomplete="off">
                 <label for="Password">Password </label>
              </div>
           </div>
        </div>
     </div>
    <div class="col-md-12 mb-4">
        <div class="row">
           <div class="col-md-6">
            <a href="" class="ps-2" style="color: #463993; font-weight: 400;"><i class="fa-solid fa-arrow-left"></i> <span>Go Back </span></a>
           </div>
           <div class="col-md-6 text-end">
              <button type="submit" class="btn btn1" style="font-size: 18px;">
                 {{ __('Login') }}
              </button>
           </div>
        </div>
     </div> 
</form>

<div class="col-md-12" style="">
    <p class="text-center mt-3" style="font-weight: 400; margin-bottom: 0px;"><a href="http://research_supervisor.test/supervisor/password/reset" class="new-line">Forgot Your Password ?</a></p>      
    <p class="text-center" style="font-weight: 400;"><span class="new-line">Don't have an account ?</span><a href="http://research_supervisor.test/supervisor/create-new-account" class="ms-1"><span class="click">Create New Account </span></a></p>      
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