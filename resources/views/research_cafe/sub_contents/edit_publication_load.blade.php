<div class="row edit_publication_info_form">
    <div class="col-md-12">
        <form method="POST" action="{{route('ajax-post', ['name'=>'update_publication'])}}" class="edit_publication_info">  
            <input type="hidden" name="_token" value="{{ csrf_token() }}" />
            <input type="hidden" name="edit_id" value="{{$edit_data->id}}">
            <input type="hidden" name="action" value="edit"> 
            <div class="form_box">
                <div class="items">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Publication  <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="publication" value="{{$edit_data->publication}}" placeholder="" required="">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Name of Journal <span class="text-danger">*</span></label>
                            <input type="text" for="journal_name" name="journal_name" value="{{$edit_data->journal_name}}" id="journal_name" class="form-control" required="">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status<span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control frm" required="">
                                <option disabled="" selected="" value="">Choose one....</option>
                                <option value="1" @if($edit_data->status==1) selected @endif>Published</option>                                                                                    
                                <option value="2" @if($edit_data->status==2) selected @endif>Under Review</option>                                                                                    
                                <option value="3" @if($edit_data->status==3) selected @endif>Draft stage</option>                                                                                    
                            </select>
                        </div>
                    </div>
                </div>
                <div class="btns text-center">
                    <a href="javascript:void()" class="btn gen_btn_cl cancel_button"><i class="fa fa-refresh"></i></a>
                    <button class="btn gen_btn" id="publication_update">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $(function(){
        $('.edit_publication_info').on('submit', function(event){
            event.preventDefault();
            var self = $(this); 
            ajax_form(self, function(self){
                $('.edit_publication_load').empty();
                fetch_sub_content(
                    '#publication_load',
                    "{{ route('sub-content', ['name'=>'publication_list_load']) }}"
                );  
            });
        });
    });

    $('.cancel_button').on('click', function(){ 
        $('.edit_data').addClass('d-none')
    });
</script>
    