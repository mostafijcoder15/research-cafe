@extends('applicant.sub_contents.base')  
@section('main') 
@if(count($institution)>0)
<div class="radius_tbl_box mt-2">
    <table class="table line_tbl white_head">
        <thead>
            <tr style="width: 100%;">
                <th style="width: 25%;">Institution</th>
                <th style="width: 20%;">Course Information</th>
                <th style="width: 12%;">Result</th>
                <th style="width: 12%;">Passing Year</th>
                {{-- @if(profile_permission($institution[0]->student_id)) --}}
                <th class="text-center" style="width: 6%;">Action</th>
                {{-- @endif --}}
            </tr>
        </thead>
        <tbody>
            @foreach($institution as $row)  
                <tr>
                    <td><span class="bold_text">{{$row->institution}}</span></td>
                    <td>
                        {{$row->subject}} <br>
                        <span class="light_text">{{$row->academic_level_info->name}}</span>
                    </td>
                    <td>{{$row->result}}</td>
                    <td>{{$row->passing_year}}</td>
                    <!-- <td style="font-size: 11px;">{{date("d M, Y", strtotime($row->start_date)).' - '.date("d M, Y", strtotime($row->end_date))}}</td> -->
                     
                    <td class="text-center"> 
                        <div class="btn_group">
                            <div class="action_btn edit_education_info" data-id="{{$row->id}}" style="cursor: pointer; @if($is_freez_profile) pointer-events:none; @endif">
                                <a href="javascript:void()" data-tooltip="Edit">
                                    <i class="fi fi-rr-pen-field"></i>
                                </a>
                            </div>
                            <div class="action_btn delete_education_info" data-id="{{$row->id}}" style="cursor: pointer; @if($is_freez_profile) pointer-events:none; @endif">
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
                <tr class="edit_edu_data {{$edit_cls_name}} d-none">
                    <td colspan="5">
                        <div class="edit_education_load"></div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="no_info_box">
    No Education History available.
</div> 
@endif

@endsection


<script>
    $(function(){
        $('.edit_education_info').on('click', function(){  

        $('.edit_education_load').empty();
        var self = $(this);
        var id = self.attr("data-id"); 
        var edit_cls = "edit_cls_"+id; 
        $('.edit_edu_data').addClass('d-none'); 
        $("."+edit_cls).removeClass('d-none'); 
        var edit_education_load = self.closest('tbody').find('.edit_education_load');

        fetch_sub_content(
            edit_education_load,
            "{!! route('sub-content', ['name'=>'edit_education_load','action'=>'edit']) !!}&edit_id="+id
        );                   
    });

    $('.delete_education_info').on('click', function(){ 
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
                $.post("{{ route('ajax-post', ['name'=>'delete_education_info']) }}",form_data
                ).done(function(res){ 
                    pop_up_msg(res.msg); 
                    fetch_sub_content(
                        '#education_history_load',
                        "{{ route('sub-content', ['name'=>'education_history_load']) }}"
                    );

                }).fail(function(err){ 
                    pop_up_msg(err_msg(err), 'error'); 
                }); 
            } 
        }); 
            
    });
});
</script>
