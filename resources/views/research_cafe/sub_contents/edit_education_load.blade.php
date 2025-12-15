<div class="row open_education_edit_info_div">
    <div class="col-md-12">
        <form method="POST" action="{{route('ajax-post', ['name'=>'update_education_history'])}}" class="edit_form"> 
            <input type="hidden" name="_token" value="{{ csrf_token() }}" />
            <input type="hidden" name="edit_id" value="{{$edit_data->id}}">
            <div class="form_box">
                <div class="items">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Academic level <span class="text-danger">*</span></label>
                            <select name="academiclevel" id="academic level" class="form-control frm" required="">
                                <option disabled="" selected="" value="">Choose one....</option>
                                @foreach($academic_level as $row)
                                    <option value="{{$row->id}}" @if($edit_data->academic_level ==$row->id) selected @endif>{{$row->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="subject">Subject <span class="text-danger">*</span></label>
                            <input type="text" for="subject" name="subject" value="{{$edit_data->subject}}" class="form-control" required="">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="">Institution<span class="text-danger">*</span></label>
                            <input type="text"  for="institution" name="institution" value="{{$edit_data->institution}}" class="form-control" placeholder="" required="">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <label class="form-label">Passing Year <span class="text-danger">*</span></label>
                            <select name="passingyear" id="passing year" class="form-control frm" required="">
                                <option disabled="" selected="" value="">Year</option> 
                                @foreach($passingyear as $row)
                                <option value="{{$row}}" @if($edit_data->passing_year==$row) selected @endif>{{$row}}</option>
                                @endforeach 
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Result <span class="text-danger">*</span></label>
                            <input type="text" class="form-control ps-2" name="result" value="{{$edit_data->result}}" placeholder="" required="">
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
        $(function(){
        $('.edit_form').on('submit', function(event){
                event.preventDefault();
                var self = $(this); 
                ajax_form(self, function(self){
                    $('.edit_education_load').empty();
                    fetch_sub_content(
                        '#education_history_load',
                        "{{ route('sub-content', ['name'=>'education_history_load']) }}"
                    );  
                });
        });
    });

    $('.cancel_button').on('click', function(){ 
        $('.edit_edu_data').addClass('d-none')
    });
    });
</script>