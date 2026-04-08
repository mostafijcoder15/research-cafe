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
            <!-- 1 -->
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
                                    @if(cn($member,'natinality'))
                                        <div class="avatar">
                                            <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($member,'country.iso_3166_2','')).'.svg' }}" class="img-fluid" alt="">
                                        </div>
                                     @endif
                                    <div class="d-flex flex-column gap-1">
                                        <span class="theme-bold">{{ $member->first_name }} {{ $member->last_name }}</span>
                                        <span class="member_ref">{{ $member->membership_number }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="uni-cell">
                                    <div class="d-flex align-items-center gap-2 uni-country">
                                        <div class="avatar"> 
                                            <img src="{{ asset('assets/img/flags/4x3/tr.svg') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <span class="light-text">Turkey</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="gen-badge role-phd-applicant">PhD Applicant</div>
                            </td>
                            <td>
                                @if($eventMember->inline_payment =='paid')
                                   <div class="gen-badge green">Paid</div>
                                @elseif($eventMember->inline_payment =='waived')
                                   <div class="gen-badge dark_blue">Waived</div>
                                @endif
                            </td>
                            <td>
                                <div class="gen-badge green">Confirmed</div>
                            </td>
                            <td>
                                 {{ !empty($eventMember->created_at) ? date('d M Y', strtotime($eventMember->created_at)) : '' }}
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
                    <td colspan="5" class="text-center text-danger">No Member available</td>
                </tr>
                                 
            @endif
            {{-- <!-- 2 -->
            <tr>
                <td><span class="sl-num">02</span></td>
                <td>
                    <div class="d-flex gap-3">
                        <div class="avatar">
                            <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                        </div>
                        <div class="d-flex flex-column gap-1">
                            <span class="theme-bold">Demo Researcher Account</span>
                            <span class="member_ref">26 06 00 06</span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="uni-cell">
                        <div class="d-flex align-items-center gap-2 uni-country">
                            <div class="avatar">
                                <img src="{{ asset('assets/img/flags/4x3/om.svg') }}" class="img-fluid" alt="">
                            </div>
                            <div class="d-flex flex-column gap-1">
                                <span class="light-text">Oman</span>
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="gen-badge role-research"><span class="role-dot"></span>Research Professional</div>
                </td>
                <td>
                    <div class="gen-badge green">Paid</div>
                </td>
                <td>
                    <div class="gen-badge green">Confirmed</div>
                </td>
                <td>
                    22 Feb 2026
                </td>
                <td class="text-center">
                    <div class="d-inline-flex gap-1">
                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                    </div>
                </td>
            </tr>
            <!-- 3 -->
            <tr>
                <td><span class="sl-num">03</span></td>
                <td>
                    <div class="d-flex gap-3">
                        <div class="avatar">
                            <img src="{{ asset('assets/img/flags/4x3/az.svg') }}" class="img-fluid" alt="">
                        </div>
                        <div class="d-flex flex-column gap-1">
                            <span class="theme-bold">Demo Teacher Account</span>
                            <span class="member_ref">26 05 00 05</span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="uni-cell">
                        <div class="d-flex align-items-center gap-2 uni-country">
                            <div class="avatar">
                                <img src="{{ asset('assets/img/flags/4x3/kw.svg') }}" class="img-fluid" alt="">
                            </div>
                            <div class="d-flex flex-column gap-1">
                                <span class="light-text">Kuwait</span>
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="gen-badge role-faculty"><span class="role-dot"></span>Academic Faculty</div>
                </td>
                <td>
                    -
                </td>
                <td>
                    <div class="gen-badge orange">Pending</div>
                </td>
                <td>
                    22 Feb 2026
                </td>
                <td class="text-center">
                    <div class="d-inline-flex gap-1">
                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                    </div>
                </td>
            </tr>
            <!-- 4 -->
            <tr>
                <td><span class="sl-num">04</span></td>
                <td>
                    <div class="d-flex gap-3">
                        <div class="avatar">
                            <img src="{{ asset('assets/img/flags/4x3/pk.svg') }}" class="img-fluid" alt="">
                        </div>
                        <div class="d-flex flex-column gap-1">
                            <span class="theme-bold">Demo Post Doc Account</span>
                            <span class="member_ref">26 04 00 04</span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="uni-cell">
                        <div class="d-flex align-items-center gap-2 uni-country">
                            <div class="avatar">
                                <img src="{{ asset('assets/img/flags/4x3/ng.svg') }}" class="img-fluid" alt="">
                            </div>
                            <div class="d-flex flex-column gap-1">
                                <span class="light-text">Nigeria</span>
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="gen-badge role-postdoc"><span class="role-dot"></span>Postdoctoral Researcher</div>
                </td>
                <td>
                    <div class="gen-badge green">Paid</div>
                </td>
                <td>
                    <div class="gen-badge red">Cancelled</div>
                </td>
                <td>
                    22 Feb 2026
                </td>
                <td class="text-center">
                    <div class="d-inline-flex gap-1">
                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                    </div>
                </td>
            </tr>
            <!-- 5 -->
            <tr>
                <td><span class="sl-num">05</span></td>
                <td>
                    <div class="d-flex gap-3">
                        <div class="avatar">
                            <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                        </div>
                        <div class="d-flex flex-column gap-1">
                            <span class="theme-bold">Demo PhD Student</span>
                            <span class="member_ref">26 03 00 03</span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="uni-cell">
                        <div class="d-flex align-items-center gap-2 uni-country">
                            <div class="avatar">
                                <img src="{{ asset('assets/img/flags/4x3/gb.svg') }}" class="img-fluid" alt="">
                            </div>
                            <div class="d-flex flex-column gap-1">
                                <span class="light-text">United Kingdom</span>
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="gen-badge role-phd-student"><span class="role-dot"></span>PhD Student</div>
                </td>
                <td>
                    <div class="gen-badge dark_blue">Waived</div>
                </td>
                <td>
                    <div class="gen-badge green">Confirmed</div>
                </td>
                <td>
                    22 Feb 2026
                </td>
                <td class="text-center">
                    <div class="d-inline-flex gap-1">
                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                    </div>
                </td>
            </tr>
            <!-- 6 -->
            <tr>
                <td><span class="sl-num">06</span></td>
                <td>
                    <div class="d-flex gap-3">
                        <div class="avatar">
                            <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                        </div>
                        <div class="d-flex flex-column gap-1">
                            <span class="theme-bold">Demo Student Account</span>
                            <span class="member_ref">26 01 00 01</span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="uni-cell">
                        <div class="d-flex align-items-center gap-2 uni-country">
                            <div class="avatar">
                                <img src="{{ asset('assets/img/flags/4x3/bd.svg') }}" class="img-fluid" alt="">
                            </div>
                            <div class="d-flex flex-column gap-1">
                                <span class="light-text">Bangladesh</span>
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="gen-badge role-student"><span class="role-dot"></span>Student</div>
                </td>
                <td>
                    <div class="gen-badge green">Paid</div>
                </td>
                <td>
                    <div class="gen-badge green">Confirmed</div>
                </td>
                <td>
                    22 Feb 2026
                </td>
                <td class="text-center">
                    <div class="d-inline-flex gap-1">
                        <button class="act-btn danger" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                    </div>
                </td>
            </tr> --}}
            </tbody>
        </table>
    </div>
    <!-- PAGINATION -->
    <div class="table-pagination d-flex align-items-center justify-content-between">
        <span class="page-info">Showing 1–6 of 6 members</span>
        <div class="d-flex gap-1">
            <button class="page-btn"><i class="fi fi-rr-angle-left"></i></button>
            <button class="page-btn active">1</button>
            <button class="page-btn"><i class="fi fi-rr-angle-right"></i></button>
        </div>
    </div>
</div>

<script>
    $(function(){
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