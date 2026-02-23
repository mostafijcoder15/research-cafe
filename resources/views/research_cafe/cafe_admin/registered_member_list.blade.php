@extends('research_cafe.cafe_admin.layouts.master')
@push('title') Registered Members List @endpush
@push('css')
<style>
    .no_info_box {
        color: #e43f52;
        border: 1px solid #afaad62e;
        padding: .5rem 1rem;
        border-radius: 0.375rem;
        font-size: .85rem;
        background: #fff;
        font-weight: 600;
    }

    .line_tbl .consultant_bdg{
        background: #ddd2db;
        color: #973d86;
    }
    .line_tbl .ambassador_bdg{
        background: #a5c1f56b;
        color: #305599;
    }
</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <h6 class="page_title">
                    <i class="fi fi-rr-membership"></i>
                    Registered Members List
                </h6>
            </div>
            <div class="col-md-12">
                <div class="white_box">
                    <div class="radius_tbl_box">
                        <table class="table line_tbl">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th>Member Name</th>
                                    <th>Member Email</th>
                                    {{-- <th>Membership Number</th> --}}
                                    <th>University Name</th>
                                    <th>User Type</th>
                                    <th class="text-center">Moderator</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($registeredMemberList) > 0)
                                    @foreach($registeredMemberList as $key=>$row)
                                        <tr>
                                            <td class="text-center">{{ $page_sl->sl($key) }}</td>
                                            <td>
                                                <div class="img_content">
                                                    <div class="left">
                                                       @if(cn($row,'natinality'))
                                                            <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($row,'country.iso_3166_2','')).'.svg' }}" class="tooltips" alt="Flag" data-tooltip="{{cn($row,'country.name','')}}" alt="">
                                                        @endif
                                                    </div>
                                                    <div class="right">
                                                        <span class="bold_text">{{$row->first_name }} {{$row->last_name }}</span> 
                                                        {{-- <span class="simpl_bdg consultant_bdg">Consultant</span> --}}
                                                        @if($row->membership_number) 
                                                            <br>
                                                            <span class="bold_text" data-tooltip="Membership Number">{{$row->membership_number}}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span>{{$row->email }}</span>
                                                @if($row->last_logged_at)
                                                <br>
                                                    {{-- <span class="light_text d-block">Last Login :  --}}
                                                    {{utc_to_ltz($row->last_logged_at, 'd M Y g:i A', local_tz($cafeUser))}}
                                                {{-- </span> --}}
                                                @endif
                                                
                                                {{-- @if($row->presentLocation)
                                                    <span class="light_text d-block">From : {{cn($row,'presentLocation.name','')}}</span>
                                                @endif --}}
                                            </td>
                                            {{-- <td>
                                                
                                                 
                                            </td> --}}
                                            <td>
                                                <div class="img_content">
                                                    <div class="left"> 
                                                        @if(cn($row,'instituteCountry'))
                                                            <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($row,'instituteCountry.iso_3166_2','')).'.svg' }}" class="tooltips" alt="Flag" data-tooltip="{{cn($row,'instituteCountry.name','')}}" onerror="this.onerror=null;this.src='web/images/default.png';">
                                                        @endif
                                                    </div>
                                                    <div class="right">
                                                        @if($row->university)
                                                            <span class="bold_text">{{$row->university}}</span>
                                                        @endif
                                                        @if(cn($row,'instituteCountry.name',''))
                                                          <br>
                                                          {{ cn($row,'instituteCountry.name','')}} 
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                  $levelMap = [
                                                        1 => 'Student',
                                                        2 => 'PhD Applicant',
                                                        3 => 'PhD Student',
                                                        4 => 'Postdoctoral Researcher',
                                                        5 => 'Academic Faculty',
                                                        6 => 'Research Professional',
                                                    ];  
                                                @endphp

                                                {{ in_array($row->current_level, array_keys($levelMap)) ? $levelMap[$row->current_level] : '' }}
                                                <br> 
                                                <span data-tooltip="Registered On">
                                                    {{ \Carbon\Carbon::parse($row->created_at)->format('d M Y')}}
                                                </span> 
                                            </td>
                                            <td class="text-center">
                                                <span class="simpl_bdg red_bdg">No</span>
                                            </td>
                                            <td class="text-center">

                                                <div class="dropdown action_btn custom_drop mx-auto">
                                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" onclick="workshop.prworkshopDefault();" data-tooltip="More">
                                                        <i class="fi fi-rr-menu-dots-vertical"></i>
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        <li><a href="{{ route('admin.cafe-member-profile', $row->id) }}" class="dropdown-item">View</a></li>
                                                        <li><a class="dropdown-item delete_member" data-id="{{$row->id}}">Delete</a></li>
                                                    </ul>
                                                </div> 
                                            </td>
                                        </tr> 
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="7" class="text-center text-danger">No data found!</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        <div class="pag_box mt-4">
                            {{ $registeredMemberList->appends(request()->all())->links() }}
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</div>
<form id="deleteForm" method="POST" action="{{ route('admin.delete_reg_member') }}">
    @csrf
    @method('DELETE')
    <input type="hidden" name="delete_id" id="delete_id">
</form>

@endsection 

@push('js')
 <script>
    $(function(){ 

        $(document).on('click', '.delete_member', function () {
            let id = $(this).data('id');
            $('#delete_id').val(id);

            swal({
                title: "Are you sure?",
                text: "This data will be permanently deleted!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "Cancel"
            }, function (isConfirm) {
                if (isConfirm) {
                    $('#deleteForm').submit(); 
                }
            });
        });

        
        // $('.delete_member').on('click', function(e){
        //     e.preventDefault();
        //     var id = $(this).attr("data-id");
        //     var form_data={
        //         _token: "{{ csrf_token() }}",
        //         delete_id: id,
        //     }

        //     var url = "{{ route('ajax-post', ['name'=>'delete_reg_member']) }}"; 
        //     // var url = "{{ url('delete_reg_member_open') }}"; 
        //     swal({
        //         title: "Are you sure?",
        //         text: "You will not be able to recover this data!",
        //         type: "warning",
        //         showCancelButton: true,
        //         confirmButtonClass: "btn-danger",
        //         cancelButtonClass: "btn-info",
        //         confirmButtonText: "Yes, delete!",
        //         cancelButtonText: "No, cancel!", 
        //     }, function(isConfirm){ 
        //         if(isConfirm){
        //             $.post(url ,form_data
        //             ).done(function(res){ 
        //                 pop_up_msg(res.msg);
        //                 window.location.reload(); 
        //             }).fail(function(err){
        //                 pop_up_msg(err_msg(err), 'error');
        //             });
        //         }
        //     }); 
        // });
    });
 </script>
@endpush