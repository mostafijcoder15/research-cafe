<form method="POST" action="{{route('ajax-post', ['name'=>'update_my_project_requirement_document'])}}" class="requirement_doc_form" enctype="multipart/form-data"> 
    <div class="row">
        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
        <input type="hidden" name="edit_id" value="{{$myRequirements->id}}">
        <div class="col-md-12">
            <span class="bold_text mb-2 d-block text-info">
                <i class="fi fi-rr-upload me-2"></i>
                Please upload your document below
            </span>
            <div class="inner_box"> 
                <div class="left">
                    <input type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" name="document_file" class="form-control" required>
                </div>
                <div class="right">
                    <span class="btn btn-cancel gen_btn_cl"><i class="fi fi-rr-cross"></i></span> 
                    <button class="btn gen_btn_sm">Upload</button>     
                </div>
            </div>    
        </div>
    </div>
</form>

<script>
    $(function(){
        $('.requirement_doc_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this); 
            ajax_form(self, function(self){
               window.location.reload();
            });
        });
         

        $('.btn-cancel').on('click', function(){ 
            $('.open_my_project_doc_div').addClass('d-none')
        });
    });
</script>