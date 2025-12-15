<div class="login-form">
   <h5 class="form-title">Login to your Research Café Account</h5>
   <form class="cafe_signup" action="{{ route('ajax-post',['name'=>'cafe_signin']) }}" method="POST"  data-redirect="{{route('cafe-profile')}}">
      @csrf
      <input type="hidden" id="cafe_last_logged_timezone" name="last_logged_timezone"/>  
      <label for="login" class="login">
         <i class="fi fi-rr-envelope"></i>
         <input type="email" id="email" placeholder="Email Address" name="email" value="{{ old('email') }}"  autocomplete="off">
      </label>
      <label for="passwd" class="passwd">
         <i class="fi fi-rr-key"></i>
         <input type="password" id="password" placeholder="Password" name="password" value=""  autocomplete="off">
      </label>
      <button class="button">{{ __('Login') }}</button>
   </form>
   <div class="lost-passwd">
      <i class="fi fi-rr-arrow-small-left me-1"></i>
      <a href="">Back to Main Login</a>
   </div>
   <div class="lost-passwd">
       <a href="{{ url('/cafe/password/reset')}}">Forgot your password?</a>
   </div>
   <div class="lost-passwd mt-1">
      Don't have an account ? 
      <a href="{{ url('cafe/become-a-member')}}">Create New Account</a>
  </div>
</div>

<script>
    $(function(){
        $('#cafe_last_logged_timezone').val(moment.tz.guess());

        $('.cafe_signup').on('submit', function(event){ 
            event.preventDefault();
            ajax_form(this, function(){
               window.location.replace(res.data.redirect_url);
            });
         });
    });
</script>