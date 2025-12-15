<div class="form_box">
   <form class="applicant_signup" action="{{ route('ajax-post',['name'=>'applicant_signin']) }}" method="POST"  data-redirect="{{route('home')}}">
      @csrf
      <input type="hidden" id="last_logged_timezone" name="last_logged_timezone"/>
      <div class="title_box mt-0">
         <div class="left">
            <img class="img-responsive" src="{{ asset('web/images/ra-square-logo.png') }}" alt="Logo">
         </div>
         <div class="right">
            <span class="light_text">If you are a PhD applicant</span>
            <h5 class="mb-0">Login to your Account</h5>
         </div>
      </div>
      <input type="email" id="email" placeholder="Email Address" name="email" value="{{ old('email') }}" autocomplete="off" required="">
      <input type="password"  id="password" placeholder="Password" name="password" value="" required="" autocomplete="off">
      <button type="submit" class="login_button my-3">{{ __('Login') }}</button>
   </form>

   <p><a href="{{ url('/login') }}">Back to Main Login</a></p>
   <p class="mb-0"><a href="{{ route('password.reset-email') }}" class="link">Forgot your password?</a></p>
   <p>Don't have an account? <a href="{{ url('register') }}" class="link">Create New Account</a></p>

   <div class="unable_msg">
      <span class="top_line">Unable to log in?</span> Already registered but can’t sign in? Contact our support team at <span class="bold_text">support@researchadmission.com</span>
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