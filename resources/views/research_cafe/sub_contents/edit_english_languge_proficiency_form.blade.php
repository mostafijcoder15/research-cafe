<div class="row open_education_edit_info_div">
    <div class="col-md-12">
        <form method="POST" action="{{route('ajax-post', ['name'=>'update_english_languge_proficiency'])}}" class="edit_form"> 
            <input type="hidden" name="_token" value="{{ csrf_token() }}" />
            <input type="hidden" name="edit_id" value="{{$edit_data->id}}">
            <div class="form_box">
                <div class="items">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Test Date</label>
                            <input name="testdate" value="@if($edit_data->test_date) {{date('d M Y',strtotime($edit_data->test_date))}} @else @endif" type="text" class="form-control date" placeholder="Test Date" autocomplete="off">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Expiration Date</label>
                            <input name="expirationdate" value="@if($edit_data->expiration_date) {{date('d M Y',strtotime($edit_data->expiration_date))}} @else @endif" type="text" class="form-control date1" placeholder="Expiration Date" autocomplete="off">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Test Name</label>
                            <input type="text"  for="test name" name="testname" value="{{$edit_data->test_name}}" class="form-control" id="testname" placeholder="IELTS" required="">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col">
                            <label class="form-label">Overall Score</label>
                            <input type="text"  for="overall score" name="overallscore" value="{{$edit_data->overall_score}}" class="form-control" placeholder="Enter Score" required="">
                        </div>
                        <div class="col">
                            <label class="form-label">Listening</label>
                            <input type="text"  for="listening" name="listening" value="{{$edit_data->listening}}" class="form-control" placeholder="Enter Score" required="">
                        </div>
                        <div class="col">
                            <label class="form-label">Speaking</label>
                            <input type="text"  for="speaking" name="speaking" value="{{$edit_data->speaking}}" class="form-control" placeholder="Enter Score" required="">
                        </div>
                        <div class="col">
                            <label class="form-label">Writing</label>
                            <input type="text"  for="writing" name="writing" value="{{$edit_data->writing}}" class="form-control" placeholder="Enter Score" required="">
                        </div>  
                        <div class="col">
                            <label class="form-label">Reading</label>
                            <input type="text"  for="reading" name="reading" value="{{$edit_data->reading}}" class="form-control" placeholder="Enter Score" required="">
                        </div>                                                                                                                                   
                    </div>
                </div>
                <div class="btns text-center">
                    <a href="javascript:void()" class="btn gen_btn_cl cancel_button"><i class="fa fa-refresh"></i></a>
                    <button class="btn gen_btn">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $(function(){

        $(".date").flatpickr({
            dateFormat: "d M Y",
            onChange: function(selectedDates) {
                if (selectedDates.length) {
                    $(".date1").flatpickr().set('minDate', selectedDates[0]);
                }
            }
        });

        $(".date1").flatpickr({
            dateFormat: "d M Y", 
        });


        
        $('.edit_form').on('submit', function(event){
                event.preventDefault();
                var self = $(this); 
                ajax_form(self, function(self){
                    $('.edit_english_languge_proficiency_form').empty();
                    fetch_sub_content(
                        '#english_languge_proficiency_load',
                        "{{ route('sub-content', ['name'=>'english_languge_proficiency_load']) }}"
                    );  
                });
        });
   

    $('.cancel_button').on('click', function(){ 
        $('.edit_data').addClass('d-none')
    });
});
</script>