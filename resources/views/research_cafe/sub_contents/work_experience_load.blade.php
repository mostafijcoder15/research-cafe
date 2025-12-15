@extends('applicant.sub_contents.base')  
@section('main') 
@if(count($work_experience)>0)
<div class="radius_tbl_box mt-2">
    <table class="table line_tbl white_head">
        <thead>
            <tr style="width: 100%;">
                <th style="width: 30%;">Company Name</th>
                <th style="width: 20%;">Designation</th>
                {{-- <th>Currently working</th> --}}
                <th style="width: 12%;">Start Date</th>
                <th style="width: 12%;">End Date</th>
                {{-- @if(profile_permission($work_experience[0]->student_id))  --}}
                <th class="text-center" style="width: 6%;">Action</th> 
                {{-- @endif --}}
            </tr>
        </thead>
        <tbody>
            @foreach($work_experience as $row)                                                               
                <tr>
                    <td><span class="bold_text">{{$row->company_name}}</span></td>
                    <td>{{$row->designation}}</td> 
                    {{-- <td style="font-size: 11px;">{{$row->currently_working == 0 ? 'off' : 'on'}}</td>  --}}
                    <td>@if(!empty($row->start_date)){{date("M, Y", strtotime($row->start_date))}} @else @endif</td>
                    <td>@if(!empty($row->end_date)) {{date("M, Y", strtotime($row->end_date))}} @else {{'Currently working'}} @endif</td>
                        
                    <td class="text-center">
                        <div class="btn_group">
                            <div class="action_btn edit_work_experience_info" data-id="{{$row->id}}" style="cursor: pointer; @if($is_freez_profile) pointer-events:none; @endif">
                                <a href="javascript:void()" data-tooltip="Edit">
                                    <i class="fi fi-rr-pen-field"></i>
                                </a>
                            </div>
                            <div class="action_btn delete_work_experience_info" data-id="{{$row->id}}" style="cursor: pointer; @if($is_freez_profile) pointer-events:none; @endif">
                                <a href="javascript:void()" data-tooltip="Delete">
                                    <i class="fi fi-rr-trash"></i>
                                </a>
                            </div>
                        </div>
                    </td>   
                </tr> 
                <?php 
                $edit_cls_name = "edit_cls_".$row->id;
                ?>
                <tr class="edit_data {{$edit_cls_name}} d-none">
                    <td colspan="5">
                        <div class="edit_work_experience_form"></div>
                    </td>
                </tr>
            @endforeach                                                              
        </tbody>
    </table>
</div>
@else
<div class="no_info_box">
    <span>No Work Experience available.</span>
</div> 
@endif
@endsection


<script>
    $(function(){
        
        $('.edit_work_experience_info').on('click', function(){  

        $('.edit_work_experience_form').empty();
        var self = $(this);
        var id = self.attr("data-id"); 
        var edit_cls = "edit_cls_"+id; 
        $('.edit_edu_data').addClass('d-none'); 
        $("."+edit_cls).removeClass('d-none'); 
        var edit_work_experience_form = self.closest('tbody').find('.edit_work_experience_form');

        fetch_sub_content(
            edit_work_experience_form,
            "{!! route('sub-content', ['name'=>'edit_work_experience_form','action'=>'edit']) !!}&edit_id="+id
        );                   
    });

    $('.delete_work_experience_info').on('click', function(){ 
        var id = $(this).attr("data-id"); 
        var form_data={
            _token: "{{ csrf_token() }}",  
            delete_id: id,
        }  
        swal({
            title: "Are you sure?",
            text: "You will not be able to recover this data!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            cancelButtonClass: "btn-info",
            confirmButtonText: "Yes, delete!",
            cancelButtonText: "No, cancel!",

        }, function(isConfirm){

            if(isConfirm){  
                $.post("{{ route('ajax-post', ['name'=>'delete_work_experience_info']) }}",form_data
                ).done(function(res){ 
                    pop_up_msg(res.msg); 
                    fetch_sub_content(
                        '#work_experience_load',
                        "{{ route('sub-content', ['name'=>'work_experience_load']) }}"
                    );

                }).fail(function(err){ 
                    pop_up_msg(err_msg(err), 'error'); 
                }); 
            } 
        }); 
            
    });
});
</script>
