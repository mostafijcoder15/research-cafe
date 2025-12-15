@extends('applicant.layouts.master')
@push('title') Profile Setting | @endpush
@section('content')
        <section class="bg-half-170 d-table w-100 mt-5" style="background-color: #efefef; padding-top: 6.9rem; height: 90vh;">
            <div class="container">
                <div class="row g-0 position-relative">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="alert p-3" style="background-color: white; margin: 0px !important;">
                                <div class="wait" style=" width: 100%;">
                                        <div class="p-1">
                                            <input type="hidden" name="id" id="u_id" value="{{\Auth::user()->id}}">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label" style="color: black;">Given Name</label>
                                                    <input type="text" class="form-control" id="first_name" name="first_name" value="{{$applicant->first_name}}" required  autofocus placeholder="Given Name">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label" style="color: black;">Family Name</label>
                                                    <input type="text" class="form-control" id="last_name" name="last_name" value="{{$applicant->last_name}}" required  placeholder="Family Name">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label" style="color: black;">Nationality</label>
                                                    <select class="form-control" id="nationality" name="nationality" required>
                                                        <option selected disabled>Select Nationality</option>
                                                        @foreach($countries as $row)
                                                            <option value="{{$row->id}}" @if($applicant->nationality ==$row->id) {{'selected'}} @endif>{{$row->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-6 back">
                                                    <div>
                                                        <label class="form-label" id="dob" style="color: black;">Date of Birth</label>
                                                        <input name="dob" value="@if(!empty($applicant->dob)) {{date('d/m/Y', strtotime($applicant->dob))}} @else @endif" type="text" class="form-control" id="u_dob" placeholder="Select Your Date of Birth" autocomplete="off" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <div>
                                                <label class="form-label" style="color: black;">Select Your Gender</label>
                                                <div class="form-check-inline ps-3">
                                                    <label class="form-check-label" for="radio1">
                                                        <input type="radio" class="form-check-input gender" name="optradio" @if($applicant->gender =='male') {{'checked'}} @endif value="male"> Male
                                                    </label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <label class="form-check-label" for="radio2">
                                                        <input type="radio" class="form-check-input gender" name="optradio" @if($applicant->gender =='female') {{'checked'}} @endif value="female"> Female
                                                    </label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <label class="form-check-label" for="radio3">
                                                        <input type="radio" class="form-check-input gender" name="optradio" @if($applicant->gender =='other') {{'checked'}} @endif value="other"> Other
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-12">
                                                    <button type="button" class="btn btn1 pull-right" id="update_profile_form"  style="padding: 3px 15px;">
                                                        Update
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-6 mt-3" style="padding: 0px !important; width: 49.3%;">
                                            <div class="alert p-3" style="background-color: white; margin: 0px !important;">
                                                <div class="wait" style=" width: 100%;">
                                                    <div class="p-1">
                                                        <h6 class="mt-2 pt-1 mb-2" style="font-weight: bolder; font-size: 13px !important;">Please change the E-mail below :</h6>
                                                        <form method="POST" action="{{route('ajax-post', ['name'=>'update_profile_info'])}}" id="update_profile_email_form">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <input type="email" class="form-control" id="email" name="email" value="{{$applicant->email}}" required placeholder="Change E-mail">
                                                                </div>
                                                                <div class="col-md-12 mt-3">
                                                                    <input type="email" class="form-control" id="re_type_email" name="re_type_email" value="" required placeholder="Re-Type E-mail">
                                                                </div>
                                                                <div class="mt-3 mb-0">
                                                                    <div class="col-md-12">
                                                                        <button type="button" id="update_email_verify_form" class="btn btn1 pull-right" style="padding: 3px 15px;">
                                                                            {{ __('Update') }}
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-3 mb-3 ms-3" style="padding: 0px !important; width: 49.3%;">
                                            <div class="alert p-3" style="background-color: white; margin: 0px !important;">
                                                <div class="wait" style=" width: 100%;">
                                                    <div class="p-1">
                                                        <h6 class="mt-2" style="font-weight: bolder; font-size: 13px !important;">Please change the Password below :</h6>
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <input type="password" class="form-control" id="password" name="password" required autocomplete="password" placeholder="New Password">
                                                            </div>
                                                            <div class="col-md-12 mt-3">
                                                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm New">
                                                            </div>
                                                            <div class="row mb-4 d-none" id="sugg_div">
                                                                <span>
                                                                    <span class="text-success character-success">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                                    </span>
                                                                    <span class="text-warning character-warning">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                    </span>
                                                                    At least 8 character long.
                                                                </span><br>
                                                                <span>
                                                                    <span class="text-success lower-success">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                                    </span>
                                                                    <span class="text-warning lower-warning">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                    </span>
                                                                    One lowercase character
                                                                </span><br>
                                                                <span>
                                                                    <span class="text-success upper-success">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                                    </span>
                                                                    <span class="text-warning upper-warning">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                    </span>
                                                                    One uppercase character
                                                                </span><br>
                                                                <span>
                                                                    <span class="text-success number-success">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                                    </span>
                                                                    <span class="text-warning number-warning">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                    </span>
                                                                    One Number
                                                                </span><br>
                                                                <span>
                                                                    <span class="text-success special-success">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                                    </span>
                                                                    <span class="text-warning special-warning">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                    </span>
                                                                    One special character
                                                                </span><br>
                                                                <span>
                                                                    <span class="text-success confirm-success">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                                    </span>
                                                                    <span class="text-warning confirm-warning">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                                    </span>
                                                                    Confirm password not match.
                                                                </span>
                                                            </div>

                                                            <div class="mt-3 mb-0">
                                                                <div class="col-md-12">
                                                                    <button type="button" class="btn btn1 pull-right" id="update_password_form" style="padding: 3px 15px;">
                                                                        {{ __('Update') }}
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
  @endsection
  @push('js')
  <script>
    $(function(){
        $("#u_dob").flatpickr({
            dateFormat: "d/m/Y",
        });



        $('#update_profile_form').on('click', function(){
            $('.wait').waitMe({effect : 'facebook', text : 'Please wait...'});
            var id =$('#u_id').val();
            var first_name =$('#first_name').val();
            var last_name =$('#last_name').val();
            var nationality =$('#nationality').val();
            var dob =$('#u_dob').val();
            var gender =$('.gender:checked').val();

            var form_data={
                _token: "{{ csrf_token() }}",
                id: id,
                first_name: first_name,
                last_name: last_name,
                nationality: nationality,
                dob: dob,
                gender: gender,
            }

            $.post("{{ route('ajax-post', ['name'=>'update_profile_info']) }}", form_data, function(res){
            $('.wait').waitMe("hide");
            pop_up_msg(res.msg);

            }).fail(function(err){
            $('.wait').waitMe("hide");
            pop_up_msg(err_msg(err), 'error');

            });
        });


        $('#update_password_form').on('click', function(){
            $('.wait').waitMe({effect : 'facebook', text : 'Please wait...'});
            var id =$('#u_id').val();
            var password =$('#password').val();
            var form_data={
                _token: "{{ csrf_token() }}",
                id: id,
                password: password,
            }

            $.post("{{ route('ajax-post', ['name'=>'update_password_reset_info']) }}", form_data, function(res){
            $('.wait').waitMe("hide");
            pop_up_msg(res.msg);

            }).fail(function(err){
            $('.wait').waitMe("hide");
            pop_up_msg(err_msg(err), 'error');

            });
        });


        $('#update_email_verify_form').on('click', function(){
            //$('.wait').waitMe({effect : 'facebook', text : 'Please wait...'});
            var id =$('#u_id').val();
            var email =$('#email').val();
            var re_type_email =$('#re_type_email').val();
            var form_data={
                _token: "{{ csrf_token() }}",
                id: id,
                email: email,
                re_type_email: re_type_email,
            }

            $.post("{{ route('ajax-post', ['name'=>'update_email_reset_info']) }}", form_data, function(res){
            //$('.wait').waitMe("hide");
            pop_up_msg(res.msg);
            window.location.reload();

            }).fail(function(err){
            //$('.wait').waitMe("hide");
            pop_up_msg(err_msg(err), 'error');

            });
        });

        $('.wait-me').on('click', function(){
            $('.wait').waitMe({effect : 'facebook', text : 'Please wait...'});
        });

        $('.character-success').hide();
        $('.lower-success').hide();
        $('.upper-success').hide();
        $('.number-success').hide();
        $('.special-success').hide();
        $('.confirm-success').hide();
        $("#password_confirmation").attr("disabled", true);

        $("#password").on("input", function() {
            $("#sugg_div").removeClass('d-none');
            var pass_val = $('#password').val();
            var pass_confirm_val = $('#password_confirmation').val();

            if(pass_val.length >= 8 ){
                $('.character-success').show();
                $('.character-warning').hide();
            }else{
                $('.character-warning').show();
                $('.character-success').hide();
            }

            var i=0;
            var character='';
            var upper_chk = 0;
            while (i <= pass_val.length){
                character = pass_val.charAt(i);
                if (/^[a-zA-Z0-9- ]*$/.test(character) == false || !isNaN(character * 1)){
                    // alert('character is numeric');
                }else{
                    if (character == character.toUpperCase() && pass_val.length >= 1) {
                        upper_chk = 1;
                    }
                }
                i++;
            }

            if(upper_chk == 1){
                $('.upper-success').show();
                $('.upper-warning').hide();
            }else{
                $('.upper-success').hide();
                $('.upper-warning').show();
            }

            var k=0;
            var lower_val='';
            var lower_chk = 0;
            while (k <= pass_val.length){
                lower_val = pass_val.charAt(k);
                // if (!isNaN(lower_val * 1)){
                if (/^[a-zA-Z0-9- ]*$/.test(lower_val) == false || !isNaN(lower_val * 1)){
                    // alert('character is numeric');

                }else{
                    if (lower_val == lower_val.toLowerCase() && pass_val.length >= 1){
                        lower_chk = 1;
                    }
                }

                k++;
            }

            if(lower_chk == 1){
                $('.lower-success').show();
                $('.lower-warning').hide();
            }else{
                $('.lower-success').hide();
                $('.lower-warning').show();
            }

            var j=0;
            var number_val='';
            var number_chk = 0;
            while (j <= pass_val.length){
                number_val = pass_val.charAt(j);
                // if (!isNaN(number_val * 1)){
                //     number_chk = 1;
                // }

                if (number_val.match(/^\d+$/)){
                    number_chk = 1;
                }

                j++;
            }

            var m=0;
            var special_val='';
            var special_chk = 0;
            while (m <= pass_val.length){
                special_val = pass_val.charAt(m);

                if(/^[a-zA-Z0-9- ]*$/.test(special_val) == false) {
                    // alert("Nickname can have only alphabets and numbers.");
                    special_chk = 1;
                }

                m++;
            }

            if(number_chk == 1){
                $('.number-success').show();
                $('.number-warning').hide();
            }else{
                $('.number-success').hide();
                $('.number-warning').show();
            }

            if(special_chk == 1){
                $('.special-success').show();
                $('.special-warning').hide();
            }else{
                $('.special-success').hide();
                $('.special-warning').show();
            }

            if(pass_val.length == 0){
                $('.number-success').hide();
                $('.number-warning').show();
                $('.special-success').hide();
                $('.special-warning').show();
            }

            if(pass_val.length >= 1 && upper_chk == 1 && lower_chk == 1 && number_chk == 1 && special_chk == 1){
                $("#password_confirmation").attr("disabled", false);
                // $(".btn-submit").attr("disabled", false);
            }else{
                // $(".btn-submit").attr("disabled", true);
            }

        });

        $("#password_confirmation").on("input", function() {
            $('.confirm-success').hide();

            var pass_val = $('#password').val();
            var pass_confirm_val = $('#password_confirmation').val();

            if(pass_val.length >= 1 && (pass_val == pass_confirm_val)){
                $('.confirm-success').show();
                $('.confirm-warning').hide();
                // $(".btn-submit").attr("disabled", false);
            }else{
                $('.confirm-success').hide();
                $('.confirm-warning').show();
                // $(".btn-submit").attr("disabled", true);
            }
        });



    });
  </script>

@endpush
