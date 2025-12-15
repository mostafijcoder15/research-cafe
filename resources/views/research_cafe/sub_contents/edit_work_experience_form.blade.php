<div class="row open_education_edit_info_div">
    <div class="col-md-12">
        <form method="POST" action="{{route('ajax-post', ['name'=>'update_work_experience'])}}" class="edit_form"> 
            <input type="hidden" name="_token" value="{{ csrf_token() }}" />
            <input type="hidden" name="edit_id" value="{{$edit_data->id}}">
            <div class="form_box">
                <div class="items">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Company Name <span class="text-danger">*</span></label>
                            <input type="text" for="company name" name="companyname" value="{{$edit_data->company_name}}" class="form-control" placeholder="Company Name" required="">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="subject">Designation <span class="text-danger">*</span></label>
                            <input type="text" for="designation" name="designation" value="{{$edit_data->designation}}" class="form-control" placeholder="Designation" required="">
                        </div>
                        <div class="col-md-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                                    <select name="startdate" id="start_date_v1" class="form-control frm" required="">
                                        <option disabled="" selected="" value="">Year</option> 
                                        @foreach($years as $year)
                                        <option value="{{$year}}" @if($selectedYear == $year) selected @endif>{{$year}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">&nbsp;</label>
                                    <select name="startmonth" id="start_month_v1" class="form-control frm" required="">
                                        <option disabled="" selected="" value="">Month</option>
                                        <option value="01" @if($start_month=='01') selected @endif>January</option>
                                        <option value="02" @if($start_month=='02') selected @endif>February</option>
                                        <option value="03" @if($start_month=='03') selected @endif>March</option>
                                        <option value="04" @if($start_month=='04') selected @endif>April</option>
                                        <option value="05" @if($start_month=='05') selected @endif>May</option>
                                        <option value="06" @if($start_month=='06') selected @endif>June</option>
                                        <option value="07" @if($start_month=='07') selected @endif>July</option>
                                        <option value="08" @if($start_month=='08') selected @endif>August</option>
                                        <option value="09" @if($start_month=='09') selected @endif>September</option>
                                        <option value="10" @if($start_month=='10') selected @endif>October</option>
                                        <option value="11" @if($start_month=='11') selected @endif>November</option>
                                        <option value="12" @if($start_month=='12') selected @endif>December</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <label class="form-label">Currently working in that company?</label>
                            <div class="pretty p-switch p-fill gen_switch" id="checkCurrentlyWorking">
                                <input type="checkbox" class="currently_working" name="currently_working" value="1" @if($edit_data->currently_working =='0') checked @endif>
                                <div class="state">
                                    <label>&nbsp;</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 end_date_div" id="end_date_div" style="@if($edit_data->currently_working ==0) display:none; @endif">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">End Date <span class="text-danger">*</span></label>
                                    <select name="enddate" id="end_date_v1" class="form-control frm">
                                        <option disabled="" selected="" value="">Year</option> 
                                        @foreach($years as $row)
                                        <option value="{{$row}}" @if($selectedEndYear==$row) selected @endif>{{$row}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">&nbsp;</label>
                                    <select name="endmonth" id="end_month_v1" class="form-control frm">
                                        <option disabled="" selected="" value="">Month</option>
                                        <option value="01" @if($end_month=='01') selected @endif>January</option>
                                        <option value="02" @if($end_month=='02') selected @endif>February</option>
                                        <option value="03" @if($end_month=='03') selected @endif>March</option>
                                        <option value="04" @if($end_month=='04') selected @endif>April</option>
                                        <option value="05" @if($end_month=='05') selected @endif>May</option>
                                        <option value="06" @if($end_month=='06') selected @endif>June</option>
                                        <option value="07" @if($end_month=='07') selected @endif>July</option>
                                        <option value="08" @if($end_month=='08') selected @endif>August</option>
                                        <option value="09" @if($end_month=='09') selected @endif>September</option>
                                        <option value="10" @if($end_month=='10') selected @endif>October</option>
                                        <option value="11" @if($end_month=='11') selected @endif>November</option>
                                        <option value="12" @if($end_month=='12') selected @endif>December</option>
                                    </select>
                                </div>
                            </div>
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
     

    function updateEndDateOptions() {
        const startYear = parseInt(document.getElementById('start_date_v1').value);
        const endDateSelect = document.getElementById('end_date_v1');

        if (!startYear) return;

        for (let option of endDateSelect.options) {
            if (option.value === "") continue;
            // option.disabled = false; // enable all first
             option.disabled = parseInt(option.value) < startYear;
        }

        if (endDateSelect.value && parseInt(endDateSelect.value) < startYear) {
            endDateSelect.value = "";
        }
    }

    function updateEndMonthOptions() {
        const startYear = parseInt(document.getElementById('start_date_v1').value);
        const endYear = parseInt(document.getElementById('end_date_v1').value);
        const startMonth = document.getElementById('start_month_v1').value;
        const endMonthSelect = document.getElementById('end_month_v1');

        if (!startMonth) return;

        // Enable all first
        for (let option of endMonthSelect.options) {
            if (option.value === "") continue;
            option.disabled = false;
        }

        if (startYear && endYear && startYear === endYear) {
            // Disable end months less than start month if years equal
            for (let option of endMonthSelect.options) {
                if (option.value === "") continue;
                option.disabled = option.value < startMonth;
            }

            // Reset invalid selection
            if (endMonthSelect.value && endMonthSelect.value < startMonth) {
                endMonthSelect.value = "";
            }
        }
    }

    $('#start_date_v1, #end_date_v1').on('change', function() { 
        updateEndDateOptions();
        updateEndMonthOptions();
    });

    $('#start_month_v1').on('change', updateEndMonthOptions);

    // On page load
    $(document).ready(function() { 
        updateEndDateOptions();
        updateEndMonthOptions();
    });


    $(function(){  
        $('.currently_working').on('change', function(){
            var checked =$(this).prop('checked'); 
            if(checked == false){ 
                $('.end_date_div').css('display','block');
            }else{
                $('.end_date_div').css('display','none');
            }
        });
         
        $('.edit_form').on('submit', function(event){
                event.preventDefault();
                var self = $(this); 
                ajax_form(self, function(self){
                    $('.edit_work_experience_form').empty();
                    fetch_sub_content(
                        '#work_experience_load',
                        "{{ route('sub-content', ['name'=>'work_experience_load']) }}"
                    );  
                });
        });
   

    $('.cancel_button').on('click', function(){ 
        $('.edit_data').addClass('d-none')
    });
});
</script>