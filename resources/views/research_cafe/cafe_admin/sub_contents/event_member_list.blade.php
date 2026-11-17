<style>
    #event_member_list th:nth-child(2),
    #event_member_list td:nth-child(2) {
        min-width: 230px;
    }
    #event_member_list .member_ref {
        white-space: nowrap;
    }
</style>
<div class="table-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
            <tr>
                <th>#</th>
                <th>Member</th>
                <th>Country</th>
                <th>Role</th>
                <th>Payment</th>
                <th>Attendance</th>
                <th>Register Date</th>
                <th class="text-center">Actions</th>
            </tr>
            </thead>
            <tbody> 
                @if($eventMemberList->count() > 0)
                    @foreach($eventMemberList as $key => $eventMember)
                        @php
                            $member = $eventMember->member;
                        @endphp
                        @if($member)
                            <tr>
                                <td><span class="sl-num">{{ $key + 1 }}</span></td>
                                <td>
                                    <div class="d-flex gap-3">
                                        @if(cn($member,'presentLocation'))
                                            <div class="avatar">
                                                <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($member,'presentLocation.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="">
                                            </div>
                                        @endif
                                        <div class="d-flex flex-column gap-1">
                                            <span class="theme-bold">{{ $member->first_name }} {{ $member->last_name }}</span>
                                            @if(!empty($member->membership_number) || !empty($eventMember->ref_no))
                                                <span class="member_ref text-nowrap">
                                                    @if(!empty($member->membership_number))
                                                        {{ $member->membership_number }}
                                                    @endif
                                                    @if(!empty($member->membership_number) && !empty($eventMember->ref_no))
                                                        <span class="mx-1">&bull;</span>
                                                    @endif
                                                    @if(!empty($eventMember->ref_no))
                                                        Ref: {{ $eventMember->ref_no }}
                                                    @endif
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if(cn($member,'instituteCountry'))
                                        <div class="uni-cell">
                                            <div class="d-flex align-items-center gap-2 uni-country">
                                                <div class="avatar"> 
                                                    <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($member,'instituteCountry.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="">
                                                </div>
                                                <div class="d-flex flex-column gap-1">
                                                    <span class="light-text">{{ cn($member,'instituteCountry.name','')}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                     @php
                                        $levelMap = [
                                            1 => 'Student',
                                            2 => 'PhD Applicant', 
                                            4 => 'Postdoctoral Researcher',
                                            5 => 'Academic Faculty', 
                                        ];
                                        $classMap = [
                                            1 => 'role-student',
                                            2 => 'role-phd-applicant', 
                                            4 => 'role-postdoc',
                                            5 => 'role-faculty', 
                                        ];
                                    @endphp
                                    @if($member->current_level && isset($levelMap[$member->current_level]))
                                        <div class="gen-badge {{ $classMap[$member->current_level] }}">
                                            {{ $levelMap[$member->current_level] }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($eventMember->payment_status =='paid')
                                        <div class="gen-badge green">Paid</div>
                                    @elseif($eventMember->payment_status =='waived')
                                        <div class="gen-badge dark_blue">Waived</div>
                                    @elseif($eventMember->payment_status =='free')
                                        <div class="gen-badge orange">Free</div>
                                    @endif
                                </td>
                                <td>
                                    @if($eventMember->attendance_status == 'attended')
                                        <div class="gen-badge green">Attended</div>
                                    @elseif($eventMember->attendance_status == 'absent')
                                        <div class="gen-badge red">Absent</div>
                                    @elseif($eventMember->attendance_status == 'pending')
                                        <div class="gen-badge orange">Pending</div>
                                    @elseif($eventMember->attendance_status == 'withdrawn')
                                        <div class="gen-badge dark_blue">Withdrawn</div>
                                    @elseif($eventMember->attendance_status == 'refund')
                                        <div class="gen-badge dark_blue">Refund</div>
                                    @endif
                                </td>
                                <td>
                                    {{ !empty($eventMember->created_at) ? date('d M Y, h:i A', strtotime($eventMember->created_at)) : '' }}
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button class="act-btn danger delete_member" data-id="{{$eventMember->id}}" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @endif 
                    @endforeach
                @else
                    <tr>
                        <td colspan="8" class="text-center text-danger">No Member available</td>
                    </tr>          
                @endif 
            </tbody>
        </table>
    </div>
    <!-- PAGINATION -->
    <div class="table-pagination d-flex align-items-center justify-content-between">
        @if($eventMemberList->count())
            <span class="page-info">
            Showing 
            <strong>{{ $eventMemberList->firstItem() }}–{{ $eventMemberList->lastItem() }}</strong> 
            of 
            <strong>{{ $eventMemberList->total() }}</strong> members
            </span>
        @else
            <span class="page-info">
                Showing <strong>0</strong> members
            </span>
        @endif
         
        <div class="d-flex gap-1">
            {{ $eventMemberList->appends(request()->all())->links() }}
        </div>
    </div>
</div>

<script>
    $(function(){

        $('.page-link').on('click',function(ev) {
            ev.preventDefault();
            $('#event_member_list').load($(this).attr('href'));
        });

        $('.delete_member').on('click', function(){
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
                    $.post("{{ route('admin.ajax-post', ['name'=>'delete_event_membership']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        window.location.reload();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });
        });
    });
</script>