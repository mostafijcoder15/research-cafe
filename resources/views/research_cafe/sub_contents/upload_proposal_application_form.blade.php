<div class="flex_box upload_proposal_box">
    <div class="left">

    </div>
    <div class="right">
        <form method="POST" action="{{route('ajax-post', ['name'=>'update_applicant_proposal'])}}" class="edit_form" enctype="multipart/form-data">
            <span class="bold_text mb-2 d-block text-info">
                <i class="fi fi-rr-file-upload me-2"></i>
                Upload Proposal
            </span>
            <input type="hidden" name="_token" value="{{ csrf_token() }}" />
            <input type="hidden" name="edit_id" value="{{$proposal->id}}">
            <input type="hidden" name="project_id" value="{{$proposal->project_id}}">
            <input type="hidden" name="title" value="{{$proposal->title}}"> 
            <input type="hidden" name="department" value="{{ cn($proposal,'project.teacher.department_name.id','') }}">
            <input type="hidden" name="funding_status" value="{{ $proposal->status }}">
            <div class="row">
                <div class="col-md-3">
                    <select name="methology" class="form-control">
                        <option value="">Select Methodology ...</option>
                        <option value="Methology" @if($proposal->methology=="Qualitative") selected @endif>Qualitative</option>
                        <option value="Quantitative" @if($proposal->methology=="Quantitative") selected @endif>Quantitative </option>
                        <option value="Mixed Method" @if($proposal->methology=="Mixed Method") selected @endif>Mixed Method </option>
                    </select>
                </div>
                <div class="col-md-7 pe-0">
                    <input type="file" accept="application/pdf,application/msword,.docx" name="documentfile" id="documentfile" class="form-control">
                </div>
                <div class="col-md-2 pt-1 text-center">
                    <button type="button" class="btn gen_btn_cl">
                        <i class="fi fi-rr-cross"></i>
                    </button>
                    <button class="btn gen_btn_sm" data-id="27">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script> 
    $(function(){
        $('#modal_page_footer').hide(); 

        $('.edit_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this); 
            ajax_form(self, function(self){
               window.location.reload();
            });
        });

        $('.gen_btn_cl').on('click', function(){
            $(".upload_proposal_box").html("");
        });
    });

</script>