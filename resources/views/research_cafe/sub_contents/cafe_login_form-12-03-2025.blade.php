<h6 class="mt-3 mb-4" style="text-align: center; font-weight: 800; font-size: 18px !important;">Login to your Research Café Account</h6>
 <form class="cafe_signup" action="{{ route('ajax-post',['name'=>'cafe_signin']) }}" method="POST"  data-redirect="{{route('cafe-profile')}}">
    @csrf
    <input type="hidden" id="cafe_last_logged_timezone" name="last_logged_timezone"/>  
    <div>
        <div class="col-md-12 mt-3 pt-2">
           <div class="mb-3"> 
              <div class="form-group">
                 <input type="email" class="form-control" id="email" placeholder="" name="email" value="{{ old('email') }}"  autocomplete="off">
                 <label for="Email">Email </label>
              </div>
           </div>
        </div>
        <div class="col-md-12 mt-1">
           <div class="mb-3"> 
              <div class="form-group">
                 <input type="password" class="form-control" id="" placeholder="" name="password" value=""  autocomplete="off">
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
              <button class="btn btn1" style="font-size: 18px;">
                 {{ __('Login') }}
              </button>
           </div>
        </div>
     </div> 
</form>

<div class="col-md-12" style="">
    <p class="text-center mt-3" style="font-weight: 400; margin-bottom: 0px;"><a href="{{ url('/cafe/password/reset')}}" class="new-line">Forgot Your Password ?</a></p>      
    <p class="text-center" style="font-weight: 400;"><span class="new-line">Don't have an account ?</span><a href="{{ url('cafe/become-a-member')}}"><span class="click ms-1">Create New Account </span></a></p>      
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