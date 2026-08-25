<style>
    /* Allow attendance menu to escape table clipping */
    #workshop_member_list .table-card,
    #workshop_member_list .table-responsive {
        overflow: visible !important;
    }
    #workshop_member_list .table-card tbody tr,
    #workshop_member_list .table-card td {
        overflow: visible;
    }
    #workshop_member_list .gen-badge.att-attended {
        background-color: var(--primary-soft);
        color: var(--primary);
    }
    #workshop_member_list .gen-badge.att-absent {
        background: rgba(212, 71, 42, 0.09);
        color: #d4472a;
    }
    #workshop_member_list .gen-badge.att-pending {
        background: rgba(217, 119, 6, .1);
        color: #d97706;
    }
    #workshop_member_list .gen-badge.att-withdrawn {
        background: rgba(91, 91, 214, 0.10);
        color: #5b5bd6;
    }
    #workshop_member_list .save-row-btn {
        top: -3px;
        position: relative;
        margin-left: 6px;
    }
    #workshop_member_list .save-row-btn.saved {
        background: var(--success-soft);
        color: var(--success);
    }
    #workshop_member_list .att-drop {
        position: relative;
        display: inline-block;
        text-align: left;
    }
    #workshop_member_list .att-drop .att-sel {
        cursor: pointer;
        user-select: none;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border: 0;
        appearance: none;
    }
    #workshop_member_list .att-drop .att-drop-menu {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        left: 50%;
        transform: translateX(-50%);
        z-index: 1080;
        min-width: 9.5rem;
        padding: 6px;
        margin: 0;
        list-style: none;
        border: 1px solid var(--border, #e5e5ef);
        border-radius: var(--radius-sm, 8px);
        box-shadow: 0 10px 28px rgba(30, 27, 58, 0.14);
        background: #fff;
    }
    #workshop_member_list .att-drop.open .att-drop-menu {
        display: block;
    }
    #workshop_member_list .att-drop .att-drop-menu li a {
        display: block;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--navy, #1e1b3a);
        white-space: nowrap;
        text-decoration: none;
        cursor: pointer;
    }
    #workshop_member_list .att-drop .att-drop-menu li a:hover {
        background: #eaeaf9;
        color: var(--navy, #1e1b3a);
    }
    #workshop_member_list th:nth-child(2),
    #workshop_member_list td:nth-child(2) {
        min-width: 230px;
    }
    #workshop_member_list .member_ref {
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
                <th class="text-center">Attendance</th>
                <th>Register Date</th>
                <th class="text-center">Actions</th>
            </tr>
            </thead>
            <tbody>
                @if($workshopMemberList->count() > 0)
                    @foreach($workshopMemberList as $key => $workshop)
                        @php
                            $member = $workshop->member;
                        @endphp
                        @if($member)
                            @php
                                $attStatus = in_array($workshop->attendance_status, ['attended', 'absent', 'pending', 'withdrawn'], true)
                                    ? $workshop->attendance_status
                                    : 'pending';
                                $attLabels = [
                                    'attended' => 'Attended',
                                    'absent' => 'Absent',
                                    'pending' => 'Pending',
                                    'withdrawn' => 'Withdrawn',
                                ];
                            @endphp
                            <tr data-id="{{ $workshop->id }}">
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
                                            @if(!empty($member->membership_number) || !empty($workshop->ref_no))
                                                <span class="member_ref text-nowrap">
                                                    @if(!empty($member->membership_number))
                                                        {{ $member->membership_number }}
                                                    @endif
                                                    @if(!empty($member->membership_number) && !empty($workshop->ref_no))
                                                        <span class="mx-1">&bull;</span>
                                                    @endif
                                                    @if(!empty($workshop->ref_no))
                                                        Ref: {{ $workshop->ref_no }}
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
                                    @if($workshop->payment_status =='paid')
                                        <div class="gen-badge green">Paid</div>
                                    @elseif($workshop->payment_status =='waived')
                                        <div class="gen-badge dark_blue">Waived</div>
                                    @elseif($workshop->payment_status =='free')
                                        <div class="gen-badge orange">Free</div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="att-drop">
                                        <button type="button"
                                            class="gen-badge att-sel att-{{ $attStatus }}"
                                            data-val="{{ $attStatus }}"
                                            onclick="toggleWorkshopAttMenu(this)">
                                            {{ $attLabels[$attStatus] }} <i class="fi fi-rr-angle-small-down"></i>
                                        </button>
                                        <ul class="att-drop-menu">
                                            <li><a href="javascript:void(0)" onclick="setWorkshopAttStatus(this, 'attended')">Attended</a></li>
                                            <li><a href="javascript:void(0)" onclick="setWorkshopAttStatus(this, 'absent')">Absent</a></li>
                                            <li><a href="javascript:void(0)" onclick="setWorkshopAttStatus(this, 'pending')">Pending</a></li>
                                            <li><a href="javascript:void(0)" onclick="setWorkshopAttStatus(this, 'withdrawn')">Withdrawn</a></li>
                                        </ul>
                                    </div>
                                </td>
                                <td>
                                    {{ !empty($workshop->created_at) ? date('d M Y,  h:i A', strtotime($workshop->created_at)) : '' }}
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <button class="act-btn danger delete_member" data-id="{{$workshop->id}}" title="Remove Member"><i class="fi fi-rr-trash"></i></button>
                                        <button type="button" class="btn-rc-light-sm save-row-btn" onclick="saveWorkshopAttendance(this)" data-id="{{ $workshop->id }}">Save</button>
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
        @if($workshopMemberList->count())
            <span class="page-info">
            Showing
            <strong>{{ $workshopMemberList->firstItem() }}–{{ $workshopMemberList->lastItem() }}</strong>
            of
            <strong>{{ $workshopMemberList->total() }}</strong> members
            </span>
        @else
            <span class="page-info">
                Showing <strong>0</strong> members
            </span>
        @endif

        <div class="d-flex gap-1">
            {{ $workshopMemberList->appends(request()->all())->links() }}
        </div>
    </div>
</div>

<script>
    window.workshopAttMap = {
        attended  : { cls: 'att-attended',  label: 'Attended'  },
        absent    : { cls: 'att-absent',    label: 'Absent'    },
        pending   : { cls: 'att-pending',   label: 'Pending'   },
        withdrawn : { cls: 'att-withdrawn', label: 'Withdrawn' },
    };

    window.toggleWorkshopAttMenu = function (btn) {
        const drop = btn.closest('.att-drop');
        if (!drop) return;

        document.querySelectorAll('#workshop_member_list .att-drop.open').forEach(function (el) {
            if (el !== drop) el.classList.remove('open');
        });
        drop.classList.toggle('open');
    };

    window.setWorkshopAttStatus = function (item, val) {
        const drop = item.closest('.att-drop');
        const toggle = drop ? drop.querySelector('.att-sel') : null;
        if (!toggle || !window.workshopAttMap[val]) return;

        toggle.classList.remove('att-attended', 'att-absent', 'att-pending', 'att-withdrawn');
        toggle.classList.add(window.workshopAttMap[val].cls);

        const icon = toggle.querySelector('.fi');
        toggle.textContent = window.workshopAttMap[val].label + ' ';
        if (icon) {
            toggle.appendChild(icon);
        } else {
            const newIcon = document.createElement('i');
            newIcon.className = 'fi fi-rr-angle-small-down';
            toggle.appendChild(newIcon);
        }

        toggle.dataset.val = val;
        if (drop) drop.classList.remove('open');
    };

    window.saveWorkshopAttendance = function (btn) {
        const tr = btn.closest('tr');
        const toggle = tr ? tr.querySelector('.att-sel') : null;
        const id = btn.dataset.id || (tr ? tr.dataset.id : null);
        const attendanceStatus = toggle ? (toggle.dataset.val || 'pending') : null;

        if (!id || !attendanceStatus) {
            if (typeof pop_up_msg === 'function') pop_up_msg('Unable to save this row.', 'error');
            return;
        }

        btn.textContent = '…';
        btn.disabled = true;

        $.post("{{ route('admin.ajax-post', ['name' => 'save_session_attendance']) }}", {
            _token: "{{ csrf_token() }}",
            id: id,
            attendance_status: attendanceStatus,
        }).done(function (res) {
            btn.textContent = 'Saved ✓';
            btn.classList.add('saved');
            setTimeout(function () {
                btn.textContent = 'Save';
                btn.classList.remove('saved');
            }, 3000);
            if (typeof pop_up_msg === 'function') {
                pop_up_msg(res.msg || 'Attendance saved successfully.');
            }
        }).fail(function (err) {
            const msg = (typeof err_msg === 'function') ? err_msg(err) : 'Failed to save attendance.';
            if (typeof pop_up_msg === 'function') {
                pop_up_msg(msg, 'error');
            } else {
                alert(msg);
            }
            btn.textContent = 'Save';
        }).always(function () {
            btn.disabled = false;
        });
    };

    $(function(){
        $(document).off('click.workshopAttClose').on('click.workshopAttClose', function (e) {
            if (!$(e.target).closest('#workshop_member_list .att-drop').length) {
                $('#workshop_member_list .att-drop.open').removeClass('open');
            }
        });

        $('.page-link').on('click',function(ev) {
            ev.preventDefault();
            $('#workshop_member_list').load($(this).attr('href'));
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
