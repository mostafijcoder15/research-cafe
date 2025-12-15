<div class="login-form">
   <h5 class="form-title">Login to your PhD Applicant Account</h5>
   <form class="applicant_signup" action="{{ route('ajax-post',['name'=>'applicant_signin']) }}" method="POST"  data-redirect="{{route('home')}}">
      @csrf
      <input type="hidden" id="last_logged_timezone" name="last_logged_timezone"/>
      <label for="login" class="login">
         <i class="fi fi-rr-envelope"></i>
         <input type="email" id="email" placeholder="Email Address" name="email" value="{{ old('email') }}" autocomplete="off">
      </label>
      <label for="passwd" class="passwd">
         <i class="fi fi-rr-key"></i>
         <input type="password"  id="password" placeholder="Password" name="password" value="" required="" autocomplete="off">
      </label>
      <button class="button">{{ __('Login') }}</button>
   </form>
   <div class="lost-passwd">
      <i class="fi fi-rr-arrow-small-left me-1"></i>
      <a href="">Back to Main Login</a>
   </div>
   <div class="lost-passwd">
       <a href="{{ url('applicant/password/reset')}}">Forgot your password?</a>
   </div>
   <div class="lost-passwd mt-1">
      Don't have an account ? 
      <a href="{{ url('applicant/register')}}">Create New Account</a>
  </div>
</div>

<script>
    $(function(){
        $('#last_logged_timezone').val(moment.tz.guess()); 

        $('.applicant_signup').on('submit', function(event){ 
            event.preventDefault();
            ajax_form(this, function(){
               window.location.replace(res.data.redirect_url);
            });
         });
        
    });
</script>