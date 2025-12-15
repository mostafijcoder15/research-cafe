<form method="POST" action="{{route('ajax-post', ['name'=>'update_my_project_requirement_info_comments'])}}" class="requirement_info_form">
    <div class="row">
        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
        <input type="hidden" name="edit_id" value="{{$myRequirementsInfo->id}}">
        <div class="col-md-12">
            <span class="bold_text mb-2 d-block text-info">
                <i class="fi fi-rr-plus me-2"></i>
                Please provide your information below
            </span>
            <div class="inner_box"> 
                <div class="left">
                    <textarea name="remarks" class="form-control" rows="2" placeholder="Please write your message here" required>{{$myRequirementsInfo->remarks ?? ''}}</textarea>
                </div>
                <div class="right">
                    <span class="btn btn-cancel gen_btn_cl"><i class="fi fi-rr-cross"></i></span> 
                    <button class="btn gen_btn_sm">Save</button>     
                </div>
            </div>    
        </div>
    </div>
</form>

<script>
    $(function(){
        $('.requirement_info_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this);
            ajax_form(self, function(self){
               window.location.reload();
            });
        });


        $('.btn-cancel').on('click', function(){
            $('.project_information_div').addClass('d-none')
        });
    });
</script>
