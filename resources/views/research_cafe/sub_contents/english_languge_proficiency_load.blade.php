@extends('applicant.sub_contents.base')  
@section('main')

@if(count($score)>0)
<div class="radius_tbl_box mt-2">
    <table class="table line_tbl white_head">
        <thead>
            <tr style="width: 100%;">
                <th style="width: 30%;">Test Name</th>
                <th class="text-center" style="width: 10%;">Overall</th>
                <th class="text-center" style="width: 10%;">Listening</th>
                <th class="text-center" style="width: 10%;">Speaking</th>
                <th class="text-center" style="width: 10%;">Writing</th>
                <th class="text-center" style="width: 10%;">Reading</th>
                <th class="text-center" style="width: 6%;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($score as $row)                                                              
                <tr>
                    <td>
                        <span class="bold_text">{{$row->test_name}}</span> <br>
                        <span class="light_text">Test Date: {{date("d M, Y", strtotime($row->test_date))}}</span>
                    </td>
                    <td class="text-center">{{$row->overall_score}}</td> 
                    <td class="text-center">{{$row->listening}}</td>
                    <td class="text-center">{{$row->speaking}}</td>
                    <td class="text-center">{{$row->writing}}</td>
                    <td class="text-center">{{$row->reading}}</td>
                    <td class="text-center">
                        {{-- @if(profile_permission($row->student_id)) --}}
                        <div class="btn_group">
                            <div class="action_btn edit_score_info" data-id="{{$row->id}}" style="cursor: pointer; @if($is_freez_profile) pointer-events:none; @endif">
                                <a href="javascript:void()" data-tooltip="Edit">
                                    <i class="fi fi-rr-pen-field"></i>
                                </a>
                            </div>
                            <div class="action_btn delete_score_info" data-id="{{$row->id}}" style="cursor: pointer; @if($is_freez_profile) pointer-events:none; @endif">
                                <a href="javascript:void()" data-tooltip="Delete">
                                    <i class="fi fi-rr-trash"></i>
                                </a>
                            </div>
                        </div>
                        {{-- @endif --}}
                    </td>
                </tr>
                <?php 
                    $edit_cls_name = "edit_cls_".$row->id;
                ?>
                <tr class="edit_data {{$edit_cls_name}} d-none">
                    <td colspan="7">
                        <div class="edit_english_languge_proficiency_form"></div>
                    </td>
                </tr>
            @endforeach                                                              
        </tbody>
    </table>
</div>
@else
<div class="no_info_box">
    <span>No Test Score available.</span>
</div> 
@endif

@endsection


<script>
    $(function(){
        $('.edit_score_info').on('click', function(){  

        $('.edit_english_languge_proficiency_form').empty();
        var self = $(this);
        var id = self.attr("data-id"); 
        var edit_cls = "edit_cls_"+id; 
        $('.edit_data').addClass('d-none'); 
        $("."+edit_cls).removeClass('d-none'); 
        var edit_english_languge_proficiency_form = self.closest('tbody').find('.edit_english_languge_proficiency_form');

        fetch_sub_content(
            edit_english_languge_proficiency_form,
            "{!! route('sub-content', ['name'=>'edit_english_languge_proficiency_form','action'=>'edit']) !!}&edit_id="+id
        );                   
    });

    $('.delete_score_info').on('click', function(){ 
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
                $.post("{{ route('ajax-post', ['name'=>'delete_score_info']) }}",form_data
                ).done(function(res){ 
                    pop_up_msg(res.msg); 
                    fetch_sub_content(
                        '#english_languge_proficiency_load',
                        "{{ route('sub-content', ['name'=>'english_languge_proficiency_load']) }}"
                    );

                }).fail(function(err){ 
                    pop_up_msg(err_msg(err), 'error'); 
                }); 
            } 
        }); 
            
    });
});
</script>
