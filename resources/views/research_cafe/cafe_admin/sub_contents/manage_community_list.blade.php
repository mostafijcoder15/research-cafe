<style>
    .manage-community-table-card.table-card {
        overflow: visible;
        max-width: 100%;
    }
    .manage-community-table-card .manage-community-table-wrap.table-responsive {
        display: block;
        width: 100%;
        max-width: 100%;
        overflow-x: auto !important;
        overflow-y: visible !important;
        -webkit-overflow-scrolling: touch;
    }
    .manage-community-table {
        width: 100%;
        table-layout: fixed;
        min-width: 1120px;
    }
    .manage-community-table .col-community {
        width: 24%;
        min-width: 220px;
    }
    .manage-community-table .col-ambassador {
        width: 14%;
        min-width: 150px;
    }
    .manage-community-table .col-actions {
        width: 120px;
        min-width: 120px;
    }
    .manage-community-table .col-view-access {
        width: 92px;
        min-width: 92px;
        max-width: 92px;
        padding-left: 8px !important;
        padding-right: 8px !important;
    }
    .manage-community-table th.col-view-access {
        font-size: 9px;
        letter-spacing: 0.5px;
        line-height: 1.25;
        white-space: normal;
    }
    .manage-community-table .community-view-btn-access-select {
        min-width: 0;
        width: 100%;
        max-width: 84px;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 20px 3px 7px;
        border-radius: 5px;
    }
    .community-list-stack {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    .community-list-line {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        max-width: 100%;
        font-size: 12.5px;
        font-weight: 500;
        color: #75747e;
        line-height: 1.35;
    }
    .community-list-line .fi {
        flex-shrink: 0;
        font-size: 12px;
        line-height: 1;
    }
    .community-list-line > span {
        display: inline-block;
        max-width: min(240px, 100%);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        vertical-align: top;
    }
    .community-list-col {
        min-width: 0;
        flex: 1 1 auto;
        max-width: calc(100% - 52px);
    }
    .community-list-col .community-name-row {
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
    }
    .col-ambassador .community-list-line > span {
        max-width: min(160px, 100%);
    }
</style>
<div class="table-card manage-community-table-card">
    <div class="table-responsive manage-community-table-wrap">

        <table class="table mb-0 manage-community-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th class="col-community">Community</th>
                    <th class="col-ambassador">Ambassador</th>
                    <th class="text-center">Type</th>
                    <th class="text-center">Members</th>
                    <th class="text-center">Activity</th>
                    <th class="text-center">Status</th>
                    <th class="text-center col-view-access">View access</th>
                    <th class="text-center col-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                 @if(count($communities) > 0)
                    @foreach($communities as $key => $community)
                        <tr>
                            <td>
                                <span class="sl-num">{{ $page_sl->sl($key)}}</span>
                            </td>
                            <td class="col-community">
                                <div class="d-flex gap-3 align-items-start">
                                    @if($community->community_type === 'country')
                                        <div class="avatar flex-shrink-0">
                                            <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(cn($community,'country.iso_3166_2','')).'.svg' }}" class="img-fluid tooltips" alt="Flag" data-tooltip="{{ optional($community->country)->name ?? ''}}" onerror="this.style.display='none';">
                                        </div>
                                    @else
                                        <div class="avatar on-campus flex-shrink-0">
                                            <i class="fi fi-rr-bank"></i>
                                        </div>
                                    @endif
                                    @php
                                        $communityCity = trim((string) ($community->city ?? ''));
                                        $communityCountry = trim((string) (optional($community->country)->name ?? ''));
                                    @endphp
                                    <div class="d-flex flex-column community-list-col">
                                        <span class="theme-bold community-name-row" title="{{ $community->community_name }}">{{ $community->community_name }}</span>
                                        @if($communityCity !== '' || $communityCountry !== '')
                                            <div class="community-list-stack mt-1">
                                                @if($communityCity !== '')
                                                    <div class="community-list-line">
                                                        <i class="fi fi-rr-marker"></i>
                                                        <span title="{{ $communityCity }}">{{ $communityCity }}</span>
                                                    </div>
                                                @endif
                                                @if($communityCountry !== '')
                                                    <div class="community-list-line">
                                                        <i class="fi fi-rr-marker"></i>
                                                        <span title="{{ $communityCountry }}">{{ $communityCountry }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="col-ambassador">
                                @php

                                    $advisor = trim(
                                        (optional($community->advisor)->first_name ?? '') . ' ' .
                                        (optional($community->advisor)->last_name ?? '')
                                    );

                                    $secretary = trim(
                                        (optional($community->secretary)->first_name ?? '') . ' ' .
                                        (optional($community->secretary)->last_name ?? '')
                                    );

                                    $ambassador = trim(
                                        (optional($community->ambassador)->first_name ?? '') . ' ' .
                                        (optional($community->ambassador)->last_name ?? '')
                                    );

                                    //$person = $advisor ?: ($secretary ?: $ambassador);

                                @endphp

                                <div class="community-list-stack">
                                    @if(filled($advisor))
                                        <div class="community-list-line">
                                            <i class="fi fi-rr-user"></i>
                                            <span title="{{ $advisor }}">{{ $advisor }}</span>
                                        </div>
                                    @endif
                                    @if(filled($secretary))
                                        <div class="community-list-line">
                                            <i class="fi fi-rr-user"></i>
                                            <span title="{{ $secretary }}">{{ $secretary }}</span>
                                        </div>
                                    @endif
                                    @if(filled($ambassador))
                                        <div class="community-list-line">
                                            <i class="fi fi-rr-user"></i>
                                            <span title="{{ $ambassador }}">{{ $ambassador }}</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                @php
                                    $community_type =[
                                        'country' =>['icon'=>'fi fi-rr-globe', 'cbadge' => 'country', 'label' => 'Country'],
                                        'campus' => ['icon'=>'fi fi-rr-bank', 'cbadge' => 'campus', 'label' => 'Campus'],
                                    ];
                                    $format = $community_type[$community->community_type] ?? null;
                                @endphp
                                <span class="gen-badge {{ $format['cbadge'] }}">
                                    <i class="{{ $format['icon'] }} fi-sm"></i>
                                    {{ $format['label'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                @php $membersCount = (int) ($community->members_count ?? 0); @endphp
                                @if($membersCount > 0)
                                    <span class="gen-badge country">{{ $membersCount }}</span> 
                                @endif
                            </td>
                            <td class="text-center">
                                @php
                                    $activityEvents = (int) ($community->feed_events_count ?? 0);
                                    $activityPosts = (int) ($community->community_posts_count ?? 0);
                                    $activityResources = (int) ($community->resources_shared_count ?? 0);
                                @endphp
                                <div class="d-inline-flex flex-column gap-1 align-items-center community-list-activity">
                                    @if($activityEvents > 0)
                                        <span class="gen-badge orange">{{ $activityEvents }} Events</span> 
                                    @endif
                                    @if($activityPosts > 0)
                                        <span class="gen-badge dark-blue">{{ $activityPosts }} Posts</span> 
                                    @endif
                                    @if($activityResources > 0)
                                        <span class="gen-badge green">{{ $activityResources }} Resources</span> 
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                @php
                                    $status = [
                                        'published' => ['color' => 'green', 'label' => 'Published'],
                                        'draft' => ['color' => 'orange', 'label' => 'Draft'],
                                    ];
                                    $type = $status[$community->status] ?? null;
                                @endphp
                                @if($type)
                                    <span class="gen-badge {{ $type['color'] }}">{{ $type['label'] }}</span>
                                @endif
                            </td>
                            <td class="text-center col-view-access">
                                @php
                                    $isPublished = ($community->status ?? '') === 'published';
                                    $viewAccessActive = (int) ($community->view_btn_access ?? \App\Models\Community::VIEW_BTN_ACCESS_ACTIVE)
                                        === \App\Models\Community::VIEW_BTN_ACCESS_ACTIVE;
                                @endphp
                                @if(!$isPublished)
                                    <span class="text-muted">—</span>
                                @else
                                    <select
                                        class="community-view-btn-access-select {{ $viewAccessActive ? 'is-active' : 'is-suspended' }}"
                                        data-community-id="{{ $community->id }}"
                                        aria-label="View button access">
                                        <option value="1" {{ $viewAccessActive ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ !$viewAccessActive ? 'selected' : '' }}>Suspend</option>
                                    </select>
                                @endif
                            </td>
                            <td class="text-center col-actions">
                                <div class="d-inline-flex gap-1 flex-nowrap">
                                    {{-- <a href="javascript:void()" class="act-btn open_sidebar_modal" data-url="{{route('admin.modal-get',['name'=>'manage_community_view'])}}" title="View">
                                        <i class="fi fi-rr-eye"></i>
                                    </a> --}}
                                    <a href="{{ url('admin/community-group') }}/{{ $community->id }}" class="act-btn" title="View">
                                        <i class="fi fi-rr-eye"></i>
                                    </a>
                                    <a href="{{ url('admin/community/edit') }}/{{ $community->id }}" class="act-btn" title="Edit">
                                        <i class="fi fi-rr-pencil"></i>
                                    </a>
                                    <button class="act-btn danger delete_community" data-id="{{$community->id}}" title="Remove Community">
                                        <i class="fi fi-rr-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        {{-- <tr>
                            <td>
                                <span class="sl-num">2</span>
                            </td>
                            <td>
                                <div class="d-flex gap-3">
                                        <div class="avatar">
                                            <img src="{{ asset('/assets/img/flags/4x3/de.svg') }}" class="img-fluid tooltips" alt="Flag" data-tooltip="Germany" onerror="this.style.display='none';">
                                        </div>
                                    <div class="d-flex flex-column">
                                        <span class="theme-bold">Germany Community</span>
                                        <div class="icon-text">
                                            <span class="item">
                                                <i class="fi fi-rr-marker"></i>
                                                Germany, Europe
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                -
                            </td>
                            <td class="text-center">
                                <span class="gen-badge country">
                                    <i class="fi fi-rr-globe fi-sm"></i>
                                    Country
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="bold_text">312</span>
                            </td>
                            <td class="text-center">
                                <span class="bold_text">18</span>
                                <span class="text-info d-block">1 next week</span>
                            </td>
                            <td class="text-center">
                                <span class="gen-badge green">Active</span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ url('admin/community-group') }}" class="act-btn" title="View">
                                        <i class="fi fi-rr-eye"></i>
                                    </a>
                                    <a href="javascript:void()" class="act-btn" title="Edit">
                                        <i class="fi fi-rr-pause"></i>
                                    </a>
                                    <button class="act-btn danger" title="Remove Community">
                                        <i class="fi fi-rr-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="sl-num">3</span>
                            </td>
                            <td>
                                <div class="d-flex gap-3">
                                    <div class="avatar on-campus">
                                        <i class="fi fi-rr-bank"></i>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="theme-bold">Aston University</span>
                                        <div class="icon-text">
                                            <span class="item">
                                                <i class="fi fi-rr-marker"></i>
                                                Birmingham, UK
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="bold-text">Tom</span>
                                <span class="light-text d-block">MSc Data Science, Yr 2</span>
                            </td>
                            <td class="text-center">
                                <span class="gen-badge campus">
                                    <i class="fi fi-rr-bank fi-sm"></i>
                                    Campus
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="bold_text">34</span>
                            </td>
                            <td class="text-center">
                                <span class="bold_text">6</span>
                                <span class="text-success d-block">2 this week</span>
                            </td>
                            <td class="text-center">
                                <span class="gen-badge green">Active</span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ url('admin/community-group') }}" class="act-btn" title="View">
                                        <i class="fi fi-rr-eye"></i>
                                    </a>
                                    <a href="javascript:void()" class="act-btn" title="Edit">
                                        <i class="fi fi-rr-pause"></i>
                                    </a>
                                    <button class="act-btn danger" title="Remove Community">
                                        <i class="fi fi-rr-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="sl-num">4</span>
                            </td>
                            <td>
                                <div class="d-flex gap-3">
                                    <div class="avatar on-campus">
                                        <i class="fi fi-rr-bank"></i>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="theme-bold">Univ. of Manchester</span>
                                        <div class="icon-text">
                                            <span class="item">
                                                <i class="fi fi-rr-marker"></i>
                                                Manchester, UK
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="bold-text">Alex</span>
                                <span class="light-text d-block">BSc Psychology, Yr 3</span>
                            </td>
                            <td class="text-center">
                                <span class="gen-badge campus">
                                    <i class="fi fi-rr-bank fi-sm"></i>
                                    Campus
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="bold_text">0</span>
                            </td>
                            <td class="text-center">
                                <span class="bold_text">0</span>
                                <span class="text-secondary d-block">none scheduled</span>
                            </td>
                            <td class="text-center">
                                <span class="gen-badge orange">Draft</span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ url('admin/community-group') }}" class="act-btn" title="View">
                                        <i class="fi fi-rr-eye"></i>
                                    </a>
                                    <a href="javascript:void()" class="act-btn" title="Edit">
                                        <i class="fi fi-rr-pause"></i>
                                    </a>
                                    <button class="act-btn danger" title="Remove Community">
                                        <i class="fi fi-rr-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr> --}}
                    @endforeach
                @else
                    <tr>
                        <td colspan="9" class="text-center text-danger">No Community available</td>
                    </tr>
                @endif

            </tbody>
        </table>
        <!-- Pagination -->

        <div class="pagination-bar">
            <span class="pagination-info">
                @if($communities->count())
                    Showing
                    <strong>{{ $communities->firstItem() }}–{{ $communities->lastItem() }}</strong>
                    of
                    <strong>{{ $communities->total() }}</strong> communities
                @else
                    Showing <strong>0</strong> communities
                @endif
            </span>
            {{-- <span class="pagination-info">Showing <strong>3</strong> of <strong>12</strong> communities</span> --}}
            <div class="pagination-controls">
                {{ $communities->appends(request()->all())->links() }}
            </div>
        </div>
    </div>
</div>

<script>
    $(function(){

        $('.page-link').on('click',function(ev) {
            ev.preventDefault();
            $('#community_list').load($(this).attr('href'));
        });

        $('.delete_community').on('click', function(){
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
                    $.post("{{ route('admin.ajax-post', ['name'=>'delete_community']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                        window.location.reload();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });
        });

        function viewBtnAccessIsActive(value) {
            return String(value) === '1';
        }

        $('.community-view-btn-access-select').each(function(){
            $(this).data('prev', $(this).val());
        });

        $('.community-view-btn-access-select').on('change', function(){
            var $select = $(this);
            var communityId = $select.data('community-id');
            var prev = String($select.data('prev'));
            var viewBtnAccess = String($select.val());

            if (!communityId || viewBtnAccess === prev) {
                return;
            }

            var isActive = viewBtnAccessIsActive(viewBtnAccess);
            var form_data = {
                _token: "{{ csrf_token() }}",
                community_id: communityId,
                view_btn_access: viewBtnAccess,
            };

            swal({
                title: "Are you sure?",
                text: isActive
                    ? "Members will see the View button again when eligible."
                    : "Members will lose the View button and cannot open the community page.",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: isActive ? "btn-success" : "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: isActive ? "Yes, activate!" : "Yes, suspend!",
                cancelButtonText: "No, cancel!",
            }, function(isConfirm){
                if(!isConfirm){
                    $select.val(prev);
                    return;
                }

                $.post("{{ route('admin.ajax-post', ['name'=>'update_community_view_btn_access']) }}", form_data)
                .done(function(res){
                    pop_up_msg(res.msg);
                    $select.data('prev', viewBtnAccess);
                    $select.toggleClass('is-active', isActive)
                        .toggleClass('is-suspended', !isActive);
                })
                .fail(function(err){
                    pop_up_msg(err_msg(err), 'error');
                    $select.val(prev);
                });
            });
        });
    });
</script>
