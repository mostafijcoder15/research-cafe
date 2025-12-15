<form method="POST" action="{{route('ajax-post', ['name'=>'requirement_info_comments_update'])}}" class="requirement_info_form">
    <div class="row">
        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
        <input type="hidden" name="req_id" value="{{$requirements->id}}"> 
        <div class="col-md-12">
            <span class="bold_text mb-2 d-block text-info">
                <i class="fi fi-rr-pen-field me-2"></i>
                Edit Comment
            </span>
            <div class="inner_box"> 
                <div class="left">
                    <textarea name="remarks" class="form-control" rows="2" placeholder="Please write your message here" required>{{$requirements->remarks}}</textarea>
                </div>
                <div class="right">
                    <span class="btn btn-cancel gen_btn_cl"><i class="fi fi-rr-cross"></i></span> 
                    <button class="btn gen_btn_sm">Update</button>     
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
            $('.open_req_doc_info_div').addClass('d-none')
        });
    });
</script>
