<div class="row"> 
    <div class="col-md-12">
        <span class="bold_text mb-2 d-block text-info">
            <i class="fi fi-rr-comment me-2"></i>
            Requirement Comment
        </span>
        <div class="inner_box"> 
            <div class="left">
                {{$requirement->remarks}} <br>
                <span class="light_text"> {{utc_to_ltz($requirement->remarks_date, 'd M Y g:i A', local_tz($user))}}</span>
            </div>
            <div class="right">
                <span class="btn btn-cancel gen_btn_cl"><i class="fi fi-rr-cross"></i></span>
            </div>
        </div>    
    </div>
</div>
 

<script>
    $(function(){ 
        $('.btn-cancel').on('click', function(){
            $('.open_req_doc_info_div').addClass('d-none')
        });
    });
</script>
