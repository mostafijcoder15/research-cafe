<div class="col-md-12 mb-4 mt-4">
    <div  style="width: 100%; margin-left: 21px;">
        <div class="panel-body" style="padding:10px; background-color: #ddd2db;  border: 1px solid #e9e5e5; border-radius: 5px;">
            <form method="POST" action="{{route('ajax-post', ['name'=>'update_applicant_proposal'])}}" class="edit_form" enctype="multipart/form-data"> 
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <input type="hidden" name="edit_id" value="{{$proposal->id}}">
                <input type="hidden" name="project_id" value="{{$proposal->project_id}}">
               
                <div class="col-md-12">
                    <div class="mb-1">
                        <label class="form-label">Title</label>
                        <div class="form-icon position-relative">
                            <input type="text" class="form-control" placeholder="Title" name="title" value="{{$proposal->title}}"  @if(!empty($proposal->project_id)) readonly style="background-color:#dee2e6;"  @else  required="" @endif>
                        </div>
                    </div>
                </div>  
               
                <div class="row">      
                    @if(!empty($proposal->project_id))   
                    <div class="col-md-4 back">
                        <div class="mb-1">
                            <label class="form-label">Methology</label>
                            <select class="form-control"  name="methology">
                                <option value="" disabled selected>Choose one</option>
                                <option value="Methology" @if($proposal->methology=="Methology") selected @endif>Methology</option>
                                <option value="Quantitative" @if($proposal->methology=="Quantitative") selected @endif>Quantitative </option>
                                <option value="Qualitative" @if($proposal->methology=="Qualitative") selected @endif>Qualitative </option>
                            </select>
                            {{-- <input type="hidden" name="methology" value="{{ $proposal->project->methology }}"> --}}
                        </div>
                    </div> 
                    <div class="col-md-4">
                        <div class="mb-1">
                            <label class="form-label">Department</label>
                            <div class="form-icon position-relative"> 
                                <input type="text" class="form-control" value="{{ cn($proposal,'project.teacher.department_name.name','') }}" disabled>
                                <input type="hidden" name="department" value="{{ cn($proposal,'project.teacher.department_name.id','') }}">
                            </div>
                        </div>
                    </div>                                                            
                    <div class="col-md-4 back">
                        <div class="mb-1">
                            <label class="form-label">Funding Status</label>
                            <select class="form-control" disabled>
                                <option selected disabled>Choose one</option>
                                @foreach($fundingStatus as $row)
                                    <option value="{{$row->f_name}}" @if($proposal->status == $row->f_name) selected @endif>{{$row->f_name}}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="funding_status" value="{{ $proposal->status }}">
                        </div>
                    </div>    
                    
                    @else
                    <div class="col-md-4 back">
                        <div class="mb-1">
                            <label class="form-label">Methology</label>
                            <select class="form-control"  name="methology">
                                <option value="" disabled selected>Choose one</option>
                                <option value="Methology" @if($proposal->methology=="Methology") selected @endif>Methology</option>
                                <option value="Quantitative" @if($proposal->methology=="Quantitative") selected @endif>Quantitative </option>
                                <option value="Qualitative" @if($proposal->methology=="Qualitative") selected @endif>Qualitative </option>
                            </select>
                        </div>
                    </div> 
                    <div class="col-md-4">
                        <div class="mb-1">
                            <label class="form-label">Department</label>
                            <div class="form-icon position-relative">
                                <select class="form-control" name="department" required="">
                                    <option selected disabled>Choose one</option>
                                    @foreach($departments as $row)
                                        <option value="{{$row->id}}" @if($row->id==$proposal->department) selected @endif>{{$row->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>                                                            
                    <div class="col-md-4 back">
                        <div class="mb-1">
                            <label class="form-label">Funding Status</label>
                            <select class="form-control" name="funding_status">
                                <option selected disabled>Choose one</option>
                                <option value="Self-Funded" @if($proposal->status=='Self-Funded')) selected @endif>Self-Funded</option>
                                <option value="Funded by Government" @if($proposal->status=='Funded by Government')) selected @endif>Funded by Government</option>
                                <option value="Funded by Organization" @if($proposal->status=='Funded by Organization')) selected @endif>Funded by Organization</option>
                                <option value="Looking for Funding" @if($proposal->status=='Looking for Funding')) selected @endif>Looking for Funding</option>
                                <option value="Other Funding" @if($proposal->status=='Other Funding')) selected @endif>Other Funding</option> 
                            </select>
                        </div>
                    </div>
                    @endif
                </div>    
               
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label" for="proposal">Proposal File</label>
                        {{-- <input type="file" accept="application/pdf,application/docx,application/doc" name="documentfile" id="documentfile" class="form-control"> --}}
                        <input type="file" accept="application/pdf,application/msword,.docx" name="documentfile" id="documentfile" class="form-control">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="text-end">
                        <button type="button" class="btn cancel_button mr-1 btn-cancel close_form" style="background-color: #ffbd59 !important; border: 2px solid #ffbd59; color: white;border-radius: 18px; padding: 2px 6px;" >
                            <i aria-hidden="true" class="fa fa-refresh"></i>
                        </button>
                        <button class="btn btn2">Update</button>                      
                    </div>
                </div>
                
            </form>  
        </div>
    </div>
</div>
 

<script>
    $(function(){
        $('.edit_form').on('submit', function(event){
            event.preventDefault();
            var self = $(this); 
            ajax_form(self, function(self){
               window.location.reload();
            });
        });
         

        $('.btn-cancel').on('click', function(){ 
            $('.edit_data').addClass('d-none');
        });
    });
</script>