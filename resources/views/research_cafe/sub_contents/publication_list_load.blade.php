@extends('applicant.sub_contents.base')  
@section('main') 

@if(count($publications) > 0)
<div class="radius_tbl_box mt-2">
    <table class="table line_tbl white_head">
        <thead>
            <tr style="width: 100%;">
                <th class="text-center" style="width: 3%;">SL</th>
                <th style="width: 40%;">Title</th>
                <th style="width: 20%;">Journal Name</th>
                <th style="width: 12%;">Status</th>
                <th class="text-center" style="width: 6%;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($publications as $key=>$row)                                                              
                <tr>
                    <td class="text-center">{{++$key}}</td>
                    <td><span class="bold_text">{{$row->publication}}</span></td>
                    <td>{{$row->journal_name}}</td>
                    <td>
                        @if($row->status==1)
                            <span>Published</span>
                        @endif
                        @if($row->status==2)
                            <span>Under Review</span>
                        @endif
                        @if($row->status==3)
                            <span>Draft stage</span>
                        @endif    
                    </td>
                    <td class="text-center">
                        <div class="btn_group">
                            <div class="action_btn edit_publication_info" data-id="{{$row->id}}" style="cursor: pointer; @if($is_freez_profile) pointer-events:none; @endif">
                                <a href="javascript:void()" data-tooltip="Edit">
                                    <i class="fi fi-rr-pen-field"></i>
                                </a>
                            </div>
                            <div class="action_btn delete_publication_info" data-id="{{$row->id}}" style="cursor: pointer; @if($is_freez_profile) pointer-events:none; @endif">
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
                        <div class="edit_publication_load"></div>
                    </td>
                </tr>
            @endforeach                                                              
        </tbody>
    </table>
</div>
@else
<div class="no_info_box">
    No publication available.
</div> 
@endif

@endsection


<script>
    $(function(){
        $('.edit_publication_info').on('click', function(){  

            $('.edit_publication_load').empty();
            var self = $(this);
            var id = self.attr("data-id"); 
            var edit_cls = "edit_cls_"+id; 
            $('.edit_data').addClass('d-none'); 
            $("."+edit_cls).removeClass('d-none'); 
            var edit_publication_load = self.closest('tbody').find('.edit_publication_load');

            fetch_sub_content(
                edit_publication_load,
                "{!! route('sub-content', ['name'=>'edit_publication_load','action'=>'edit']) !!}&edit_id="+id
            );
        });

        $('.delete_publication_info').on('click', function(){ 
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
                    $.post("{{ route('ajax-post', ['name'=>'delete_publication_info']) }}",form_data
                    ).done(function(res){

                        pop_up_msg(res.msg);
                        
                        $('#publication_load').empty();
                        fetch_sub_content(
                            '#publication_load',
                            "{{ route('sub-content', ['name'=>'publication_list_load']) }}"
                        ); 

                    }).fail(function(err){ 
                        pop_up_msg(err_msg(err), 'error'); 
                    }); 
                } 
            }); 
                        
        });
    });
</script>
