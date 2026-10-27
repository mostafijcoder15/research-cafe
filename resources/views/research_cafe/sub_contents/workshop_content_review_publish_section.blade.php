@php
    $canSubmitForReview = !empty($agreementSigned);
    $sessionType = normalize_event_session_type($editEvent->session_type ?? null);
    $previewLabel = $sessionType ? event_session_type_label($sessionType) : 'Workshop';
@endphp
<div class="page-container">
    <div class="form-topbar">
        <div class="form-topbar-left">
            <div class="form-topbar-icon">
            <i class="fi fi-rr-calendar d-flex" style="font-size:20px;"></i>
            </div>
            <div>
            <div class="form-topbar-title">Preview {{ $previewLabel }}</div>
            <div class="form-topbar-sub">
                @if(in_array(($editEvent->action_type ?? ''), ['draft', 'updated'], true))
                    This {{ strtolower($previewLabel) }} is not yet published.
                @else
                    This {{ strtolower($previewLabel) }} is live. Any updates require review by the Research Cafe team before they are published.
                @endif
            </div>
            </div>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <!-- LEFT COLUMN -->
        <div class="col-lg-8">
            <!-- Basic Information -->
            <div class="rc-card pb mb-3">
                <div class="card-header-rc">
                    <div class="card-icon">
                        <i class="fi fi-rr-user"></i>
                    </div>
                    <span class="card-title-rc">Basic Information</span>
                    <div class="card-header-right">
                        <button type="button" class="btn-edit" onclick="goToPage(1)">
                            <i class="fi fi-rr-pencil"></i> Edit
                        </button>
                    </div>
                </div>
                @if(!empty($editEvent->banner))
                    <div class="review-banner-placeholder">
                        <img src="{{ $editEvent->banner ? tmp_aws_media($editEvent->banner) : asset('/web/images/1200360.png') }}"
                        class="img-fluid rounded"
                        alt="">

                        {{-- <i class="fi fi-rr-picture d-flex"></i>
                        <span class="text-muted-sm">Event Banner</span>  --}}
                    </div>
                @endif
                <div class="fw-bold fs-5 mb-2">{{ $editEvent->title }}</div>
                <div class="text-muted-sm lh-base mb-3">{{ $editEvent->summary }}</div>
                <div class="review-divider"></div>
                <div class="row g-3 mb-3">
                    @if($editEvent->event_category)
                        <div class="col-md-3">
                            <div class="review-meta-key">Category</div>
                            <div class="review-meta-val">{{ $editEvent->event_category }}</div>
                        </div>
                    @endif

                    @php
                        $level = [
                            'beginner' => 'Beginner',
                            'intermediate' => 'Intermediate',
                            'advanced' => 'Advanced',
                            'all_levels' => 'All Levels'
                        ];
                    @endphp

                    @if($editEvent->level)
                        <div class="col-md-3">
                            <div class="review-meta-key">Level</div>
                            <div class="review-meta-val">
                                {{ $level[$editEvent->level] ?? $editEvent->level }}
                            </div>
                        </div>
                    @endif

                    <div class="col-md-3">
                        <div class="review-meta-key">Admission</div>
                        <div class="gen-badge green">
                            {{ $editEvent->admission_type == 'paid' ? 'Paid' : 'Free' }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="review-meta-key">Featured</div>
                        <div class="gen-badge green">
                            {{ $editEvent->featured_status == 1 ? 'Yes' : 'No' }}
                        </div>
                    </div>
                </div>

                @if($editEvent->tags && $editEvent->tags->count())
                    <div class="review-divider"></div>
                    <div class="review-meta-key mb-2">Tags</div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($editEvent->tags as $tg)
                            <span class="gen-badge">{{ $tg->tag }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
            <!-- Session Details -->
            <div class="rc-card pb mb-3">
                <div class="card-header-rc">
                    <div class="card-icon">
                        <i class="fi fi-rr-calendar"></i>
                    </div>
                    <span class="card-title-rc">Session Details</span>
                    <div class="card-header-right">
                        <button type="button" class="btn-edit" onclick="goToPage(1)">
                            <i class="fi fi-rr-pencil"></i> Edit
                        </button>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    @php
                        $isOnline = $editEvent->session_format == 'online';
                        $isInPerson = $editEvent->session_format == 'in_person';
                    @endphp
                    <div class="col-md-3">
                        <div class="review-meta-key">Format</div>
                        <span class="fmt-badge fmt-online">
                            @if($isOnline)
                                <i class="fi fi-rr-live-alt"></i>
                            @else
                                <i class="fi fi-rr-marker"></i>
                            @endif
                            {{ $isOnline ? 'Online' : 'In Person' }}
                        </span>
                    </div>
                    <div class="col-md-9">
                        @if($isOnline && isset($editEvent->venue_session_link) && $editEvent->venue_session_link != '')
                            <div class="review-meta-key">Session Link</div>
                            <div class="review-meta-val-link">{{ $editEvent->venue_session_link }}</div>
                        @endif
                        @if($isInPerson)
                            <div class="row g-3 mb-3">
                                @if($editEvent->venue_name)
                                    <div class="col-6 col-md-2">
                                        <div class="review-meta-key">Venue Name</div>
                                        <div class="review-meta-val">{{ $editEvent->venue_name }}</div>
                                    </div>
                                @endif

                                @if($editEvent->venue_address)
                                    <div class="col-6 col-md-4">
                                        <div class="review-meta-key">Street Address</div>
                                        <div class="review-meta-val">{{ $editEvent->venue_address }}</div>
                                    </div>
                                @endif

                                @if($editEvent->venue_city)
                                    <div class="col-6 col-md-2">
                                        <div class="review-meta-key">City</div>
                                        <div class="review-meta-val">{{ $editEvent->venue_city }}</div>
                                    </div>
                                @endif

                                @if($editEvent->venue_post_code)
                                    <div class="col-6 col-md-2">
                                        <div class="review-meta-key">Postcode</div>
                                        <div class="review-meta-val">{{ $editEvent->venue_post_code }}</div>
                                    </div>
                                @endif

                                @if(optional($editEvent->venueCountry)->name)
                                    <div class="col-6 col-md-2">
                                        <div class="review-meta-key">Country</div>
                                        <div class="review-meta-val">{{ optional($editEvent->venueCountry)->name }}</div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
                <div class="review-divider"></div>
                @php
                    $sessionStart = event_session_start($editEvent);
                    $sessionEnd = event_session_end($editEvent);
                    $pendingStart = !empty($editEvent->pending_start_date)
                        ? \Carbon\Carbon::parse($editEvent->pending_start_date, event_timezone($editEvent->time_zone ?? null))
                        : null;
                    $regDeadlineAt = event_registration_deadline($editEvent);
                @endphp
                <div class="row g-3 mb-3">
                    <div class="col-6 col-md-3">
                        <div class="review-meta-key">Start Date</div>
                        <div class="review-meta-val-lg">{{ $sessionStart ? $sessionStart->format('d M Y') : '' }}</div>
                        @if($pendingStart)
                            <div class="gen-badge orange mt-1">Updated: {{ $pendingStart->format('d M Y') }}</div>
                        @endif
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="review-meta-key">Start Time</div>
                        <div class="review-meta-val-lg">{{ $sessionStart ? $sessionStart->format('h:i A') : '' }}</div>
                        @if($pendingStart)
                            <div class="gen-badge orange mt-1">Updated: {{ $pendingStart->format('h:i A') }}</div>
                        @endif
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="review-meta-key">End Date</div>
                        <div class="review-meta-val-lg">{{ $sessionEnd ? $sessionEnd->format('d M Y') : '' }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="review-meta-key">End Time</div>
                        <div class="review-meta-val-lg">{{ $sessionEnd ? $sessionEnd->format('h:i A') : '' }}</div>
                    </div>
                </div>
                <div class="review-divider"></div>
                <div class="row g-3 mb-3">
                    @if($regDeadlineAt)
                        <div class="col-md-3">
                            <div class="review-meta-key">Reg. Deadline</div>
                            <div class="review-meta-val-lg">{{ $regDeadlineAt->format('d M Y') }} . {{ $regDeadlineAt->format('h:i A') }}</div>
                        </div>
                    @endif
                    @if(isset($editEvent->time_zone) && $editEvent->time_zone != '')
                        <div class="col-md-3">
                            <div class="review-meta-key">Timezone</div>
                            <div class="review-meta-val-lg">{{ $editEvent->time_zone }}</div>
                        </div>
                    @endif
                    @if($editEvent->languages && $editEvent->languages->count() > 0)
                        <div class="col-md-3">
                            <div class="review-meta-key">Language</div>
                            <div class="d-flex gap-2 mt-1">
                                @foreach($editEvent->languages as $lng)
                                    <span class="gen-badge">{{ $lng->language}}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                <div class="review-divider"></div>
                <div class="row g-3">
                    @if($editEvent->audiences && $editEvent->audiences->isNotEmpty())
                        <div class="col-md-3">
                            <div class="review-meta-key">Audience</div>
                            <div class="review-meta-val">
                                @php
                                        $audienceList = [
                                            1 => 'Student',
                                            2 => 'PhD Applicant',
                                            3 => 'PhD Candidate',
                                            4 => 'Post Doctoral Researcher',
                                            5 => 'Academic Faculty',
                                            6 => 'Research Professional',
                                        ];
                                    @endphp

                                    {{
                                        $editEvent->audiences
                                            ->pluck('audience')
                                            ->map(fn ($id) => $audienceList[$id] ?? '')
                                            ->implode(', ')
                                    }}
                            </div>
                        </div>
                    @endif

                    @if($editEvent->audienceCountry)
                        <div class="col-md-3">
                            <div class="review-meta-key">Audience Country</div>
                            <div class="review-meta-val">
                                {{ optional($editEvent->audienceCountry)->name ?? '' }}
                            </div>
                        </div>
                    @endif
                    @if($editEvent->capacity && $editEvent->max_reservation > 0)
                        <div class="col-md-3">
                            <div class="review-meta-key">Capacity</div>
                            <div class="review-meta-val">{{$editEvent->capacity}} participants · {{ $editEvent->max_reservation }} limit</div>
                        </div>
                    @endif
                </div>
            </div>
            <!-- Host & Certificates -->
            @if(!empty($editEvent->host_member_id) || !empty($editEvent->host_company_id) )
                <div class="rc-card pb mb-3">
                    <div class="card-header-rc">
                        <div class="card-icon">
                            <i class="fi fi-rr-user"></i>
                        </div>
                        <span class="card-title-rc"> Certificates</span>
                        <div class="card-header-right">
                            <button type="button" class="btn-edit" onclick="goToPage(1, 'certificates-section')">
                                <i class="fi fi-rr-pencil"></i> Edit
                            </button>
                        </div>
                    </div>
                    <div class="row g-3">
                        @php
                            $isCompletion = $editEvent->certificate_completion;
                            $isParticipation = $editEvent->certificate_participation;
                        @endphp
                        @if(!is_null($isCompletion))
                            <div class="col-md-6">
                                <div class="review-meta-key">Certificate on Completion</div>
                                <span class="gen-badge {{ $isCompletion == 1 ? 'green' : 'red' }}">{{ $isCompletion == 1 ? 'Yes' : 'No' }}</span>
                            </div>
                        @endif
                        @if(!is_null($isParticipation))
                            <div class="col-md-6">
                                <div class="review-meta-key">Certificate on Participation</div>
                                <span class="gen-badge {{ $isParticipation == 1 ? 'green' : 'red' }}">{{ $isParticipation == 1 ? 'Yes' : 'No' }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
            <!-- What You'll Learn + Skills + Requirements -->
            @if(($editEvent->learnings && count($editEvent->learnings) > 0) || ($editEvent->skills && count($editEvent->skills) > 0) || ($editEvent->requirements && count($editEvent->requirements) > 0))
                <div class="rc-card pb mb-3">
                    <div class="card-header-rc">
                        <div class="card-icon">
                            <i class="fi fi-rr-graduation-cap"></i>
                        </div>
                        <span class="card-title-rc">What You'll Learn</span>
                        <div class="card-header-right">
                            <button type="button" class="btn-edit" onclick="goToPage(2)">
                                <i class="fi fi-rr-pencil"></i> Edit
                            </button>
                        </div>
                    </div>
                    @if($editEvent->learnings && count($editEvent->learnings) > 0)
                        <div class="d-flex flex-column gap-3 mb-3">
                            @foreach($editEvent->learnings as $lgn)
                                <div class="review-learn-item"><i class="fi fi-rr-check d-flex"></i>
                                    {{ $lgn->learning }}
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if($editEvent->skills && count($editEvent->skills) > 0)
                        <div class="review-divider"></div>
                        <div class="review-meta-key mb-2">Skills You'll Gain</div>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach($editEvent->skills as $skl)
                                <span class="gen-badge">{{ $skl->skill }}</span>
                            @endforeach
                        </div>
                    @endif
                    @if($editEvent->requirements && count($editEvent->requirements) > 0)
                        <div class="review-divider"></div>
                        <div class="review-meta-key mb-2">Requirements</div>
                        <div class="d-flex flex-column gap-2">
                            @foreach($editEvent->requirements as $rk)
                                <div class="review-req-item"><i class="fi fi-rr-circle d-flex req-bullet"></i>
                                    {{ $rk->requirement }}
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
            <!-- Session Breakdown -->
            @if($editEvent->sessions && count($editEvent->sessions) > 0)
                <div class="rc-card pb mb-3">
                    <div class="card-header-rc">
                        <div class="card-icon">
                            <i class="fi fi-rr-clock"></i>
                        </div>
                        <span class="card-title-rc">Session Breakdown</span>
                        <div class="card-header-right">
                            <button type="button" class="btn-edit" onclick="goToPage(2)">
                                <i class="fi fi-rr-pencil"></i> Edit
                            </button>
                        </div>
                    </div>
                    @foreach($editEvent->sessions as $sns)
                        <div class="review-agenda-item">
                            <div class="gen-bdg-bold">
                                {{ !empty($sns->start_time) ? \Carbon\Carbon::parse($sns->start_time)->format('h:i A') : '' }}
                                 -
                                {{ !empty($sns->end_time) ? \Carbon\Carbon::parse($sns->end_time)->format('h:i A') : '' }}
                            </div>
                            <div>
                                <div class="review-agenda-title">{{ $sns->session}}</div>
                                <div class="review-agenda-desc">{{ $sns->description }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
             @endif
            <!-- Speakers -->

            <div class="review-action-bar">
                <button type="button" class="btn-rc btn-rc-cancel" onclick="goToPage(2)"><i class="fi fi-rr-arrow-left d-flex"></i>Back</button>
                <div class="d-flex gap-3 align-items-center flex-wrap">
                    @php $workflowStatus = $editEvent->action_type ?: 'draft'; @endphp

                    @if($workflowStatus === 'pending')
                        <span class="gen-badge dark-blue">Status: Pending</span>
                        <button class="btn-rc btn-rc-primary" type="button" disabled>
                            <i class="fi fi-rr-check-circle d-flex"></i>In Review
                        </button>
                        <button class="btn-rc btn-outline" type="submit" data-action="pending">
                            <i class="fi fi-rr-disk d-flex"></i>Save Changes
                        </button>
                    @elseif($workflowStatus === 'publish')
                        <span class="gen-badge green">Status: Published</span>
                        <button class="btn-rc btn-rc-primary" type="submit" data-action="updated">
                            <i class="fi fi-rr-disk d-flex"></i>Save Changes
                        </button>
                    @elseif($workflowStatus === 'updated')
                        <span class="gen-badge orange">Status: Updated</span>
                        <button class="btn-rc btn-rc-primary" type="button" disabled>
                            <i class="fi fi-rr-check-circle d-flex"></i>In Review
                        </button>
                        <button class="btn-rc btn-outline" type="submit" data-action="updated">
                            <i class="fi fi-rr-disk d-flex"></i>Save Changes
                        </button>
                    @else
                        <button class="btn-rc btn-outline" type="submit" data-action="draft">Save as Draft</button>
                        <span @unless($canSubmitForReview) title="Please sign the consultant agreement before submitting for review." class="d-inline-block" @endunless>
                            <button class="btn-rc btn-rc-primary{{ $canSubmitForReview ? '' : ' opacity-50 pointer-events-none' }}"
                                type="{{ $canSubmitForReview ? 'submit' : 'button' }}"
                                data-action="pending"
                                @if($canSubmitForReview) onclick="document.getElementById('pub-modal').classList.add('active')" @else disabled @endif>
                                <i class="fi fi-rr-check-circle d-flex"></i>Submit for Review
                            </button>
                        </span>
                    @endif
                </div>
            </div>
        </div>
        <!-- /col-lg-8 -->
        <!-- SIDEBAR -->
        <div class="col-lg-4">
            <div class="sticky-top" style="top:24px;">
            <!-- Publish panel -->
            <div class="publish-panel">
                @php $workflowStatus = $editEvent->action_type ?: 'draft'; @endphp
                @unless($canSubmitForReview)
                    <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
                        <span aria-hidden="true">⚠️</span>
                        <span>You're yet to sign the agreement.</span>
                    </div>
                @endunless
                @if($workflowStatus === 'pending')
                    <div class="publish-panel-title">Status: Pending</div>
                    <div class="publish-panel-desc">Your workshop is with Admin for review. You can still edit and save changes below.</div>
                    <button class="btn btn-white w-100 justify-content-center" type="button" disabled>
                        <i class="fi fi-rr-check-circle d-flex"></i>In Review
                    </button>
                    <button class="btn-ghost-white w-100" type="submit" data-action="pending">
                        <i class="fi fi-rr-disk d-flex"></i>Save Changes
                    </button>
                @elseif($workflowStatus === 'publish')
                    <div class="publish-panel-title">Status: Published</div>
                    <div class="publish-panel-desc">This workshop is live. Saving changes will send an update for Admin approval.</div>
                    <button class="btn btn-white w-100 justify-content-center" type="submit" data-action="updated">
                        <i class="fi fi-rr-disk d-flex"></i>Save Changes
                    </button>
                @elseif($workflowStatus === 'updated')
                    <div class="publish-panel-title">Status: Updated</div>
                    <div class="publish-panel-desc">This content has been updated and is waiting for Admin approval. The previous published version remains live until the updated version is approved.</div>
                    <button class="btn btn-white w-100 justify-content-center" type="button" disabled>
                        <i class="fi fi-rr-check-circle d-flex"></i>In Review
                    </button>
                    <button class="btn-ghost-white w-100" type="submit" data-action="updated">
                        <i class="fi fi-rr-disk d-flex"></i>Save Changes
                    </button>
                @else
                    <div class="publish-panel-title">Ready to go live?</div>
                    <div class="publish-panel-desc">Submit for Admin review. Your workshop will go live only after Admin publishes it.
                        @unless($canSubmitForReview)
                            Please <a href="{{ url('/consultant-agreement') }}" style="color:inherit;text-decoration:underline;">sign the consultant agreement</a> first.
                        @endunless
                    </div>
                    <span @unless($canSubmitForReview) title="Please sign the consultant agreement before submitting for review." class="d-block w-100" @endunless>
                        <button class="btn btn-white w-100 justify-content-center{{ $canSubmitForReview ? '' : ' opacity-50 pointer-events-none' }}"
                            type="{{ $canSubmitForReview ? 'submit' : 'button' }}"
                            data-action="pending"
                            @if($canSubmitForReview) onclick="document.getElementById('pub-modal').classList.add('active')" @else disabled @endif>
                            <i class="fi fi-rr-check-circle d-flex"></i>Submit for Review
                        </button>
                    </span>
                    <button class="btn-ghost-white w-100" type="submit" data-action="draft">Save as Draft</button>
                @endif
            </div>
            <!-- Completion -->
            <div class="sidebar-panel">
                <div class="sidebar-panel-title">Completion Status</div>
                <div class="d-flex flex-column align-items-center mb-3 gap-2">
                    <div class="completion-ring">
                        <svg width="80" height="80" viewBox="0 0 80 80">
                        <circle cx="40" cy="40" r="35" fill="none" stroke="var(--border)" stroke-width="6"/>
                        <circle id="prog-ring" cx="40" cy="40" r="35" fill="none" stroke="var(--success)" stroke-width="6" stroke-linecap="round" stroke-dasharray="219.9" stroke-dashoffset="219.9"/>
                        </svg>
                        <div class="completion-ring-inner">
                        <span class="completion-pct">{{ $percentage }}%</span>
                        <span class="completion-label">complete</span>
                        </div>
                    </div>
                    <span class="completion-count">{{ $completed }} of {{ $total }} sections filled</span>
                </div>
                <div class="d-flex flex-column gap-2">
                    <div class="completion-item {{ $completion['title_summary'] ? '' : 'text-warning' }}">
                        <div class="completion-icon {{ $completion['title_summary'] ? 'completion-icon-ok' : 'completion-icon-warn' }}"><i class="fi {{ $completion['title_summary'] ? 'fi-rr-check' : 'fi-rr-info' }} d-flex"></i></div>
                        Title &amp; Summary
                    </div>
                    <div class="completion-item {{ $completion['description'] ? '' : 'text-warning' }}">
                        <div class="completion-icon {{ $completion['description'] ? 'completion-icon-ok' : 'completion-icon-warn' }}"><i class="fi {{ $completion['description'] ? 'fi-rr-check' : 'fi-rr-info' }} d-flex"></i></div>
                        Description
                    </div>
                    <div class="completion-item {{ $completion['date_time'] ? '' : 'text-warning' }}">
                        <div class="completion-icon {{ $completion['date_time'] ? 'completion-icon-ok' : 'completion-icon-warn' }}"><i class="fi {{ $completion['date_time'] ? 'fi-rr-check' : 'fi-rr-info' }} d-flex"></i></div>
                        Date &amp; Time
                    </div>
                    <div class="completion-item {{ $completion['session_format'] ? '' : 'text-warning' }}">
                        <div class="completion-icon {{ $completion['session_format'] ? 'completion-icon-ok' : 'completion-icon-warn' }}"><i class="fi {{ $completion['session_format'] ? 'fi-rr-check' : 'fi-rr-info' }} d-flex"></i></div>
                        Session Format
                    </div>
                    <div class="completion-item {{ $completion['host_info'] ? '' : 'text-warning' }}">
                        <div class="completion-icon {{ $completion['host_info'] ? 'completion-icon-ok' : 'completion-icon-warn' }}"><i class="fi {{ $completion['host_info'] ? 'fi-rr-check' : 'fi-rr-info' }} d-flex"></i></div>
                        Host Information
                    </div>
                    <div class="completion-item {{ $completion['audience_access'] ? '' : 'text-warning' }}">
                        <div class="completion-icon {{ $completion['audience_access'] ? 'completion-icon-ok' : 'completion-icon-warn' }}"><i class="fi {{ $completion['audience_access'] ? 'fi-rr-check' : 'fi-rr-info' }} d-flex"></i></div>
                        Audience &amp; Access
                    </div>
                    <div class="completion-item {{ $completion['learning_outcomes'] ? '' : 'text-warning' }}">
                        <div class="completion-icon {{ $completion['learning_outcomes'] ? 'completion-icon-ok' : 'completion-icon-warn' }}"><i class="fi {{ $completion['learning_outcomes'] ? 'fi-rr-check' : 'fi-rr-info' }} d-flex"></i></div>
                        Learning Outcomes
                    </div>
                    {{-- <div class="completion-item {{ $completion['speakers'] ? '' : 'text-warning' }}">
                        <div class="completion-icon {{ $completion['speakers'] ? 'completion-icon-ok' : 'completion-icon-warn' }}"><i class="fi {{ $completion['speakers'] ? 'fi-rr-check' : 'fi-rr-info' }}  d-flex"></i></div>
                        Speakers Added
                    </div> --}}
                    <div class="completion-item {{ $completion['banner'] ? '' : 'text-warning' }}">
                        <div class="completion-icon {{ $completion['banner'] ? 'completion-icon-ok' : 'completion-icon-warn' }}"><i class="fi {{ $completion['banner'] ? 'fi-rr-check' : 'fi-rr-info' }} d-flex"></i></div>
                        Banner Uploaded
                    </div>
                    <div class="completion-item {{ $completion['session_breakdown'] ? '' : 'text-warning' }}">
                        <div class="completion-icon {{ $completion['session_breakdown'] ? 'completion-icon-ok' : 'completion-icon-warn' }}"><i class="fi {{ $completion['session_breakdown'] ? 'fi-rr-check' : 'fi-rr-info' }} d-flex"></i></div>
                        Session Breakdown
                    </div>
                    <div class="completion-item {{ $completion['event_tags'] ? '' : 'text-warning' }}">
                        <div class="completion-icon {{ $completion['event_tags'] ? 'completion-icon-ok' : 'completion-icon-warn' }}"><i class="fi {{ $completion['event_tags'] ? 'fi-rr-check' : 'fi-rr-info' }} d-flex"></i></div>
                        Tags
                    </div>
                </div>
            </div>
            <!-- Snapshot -->
            <div class="sidebar-panel">
                <div class="sidebar-panel-title">Workshop Snapshot</div>
                <div class="snapshot-row"><span class="snapshot-label">Date</span><span class="snapshot-val">{{ $editEvent->start_date ?  date('d M Y', strtotime($editEvent->start_date)) : ''}}</span></div>
                <div class="snapshot-row"><span class="snapshot-label">Duration</span>
                    @php
                        $start = event_session_start($editEvent);
                        $end = event_session_end($editEvent);
                        if ($start && $end && $end->lessThan($start)) {
                            $end->addDay(); // handle overnight event
                        }
                        $isEnded = $start && $end
                            ? \Carbon\Carbon::now('UTC')->greaterThan($end->copy()->utc())
                            : false;
                    @endphp

                    @if($isEnded)
                        <span class="snapshot-val">Expired</span>
                    @elseif($start && $end)
                        @php
                            $duration = $start->diff($end);
                            $hours    = $duration->h;
                            $minutes  = $duration->i;
                        @endphp

                        @if($hours > 0 || $minutes > 0)
                            <span class="snapshot-val">
                                @if($hours > 0)
                                    {{ $hours }} {{ \Str::plural('Hour', $hours) }}
                                @endif
                                @if($minutes > 0)
                                    {{ $minutes }} {{ \Str::plural('min', $minutes) }}
                                @endif
                            </span>
                        @endif
                    @endif
                </div>
                <div class="snapshot-row"><span class="snapshot-label">Format</span>
                    @php
                        $isOnline = $editEvent->session_format == 'online';
                        $isInPerson = $editEvent->session_format == 'in_person';
                    @endphp
                    <span class="snapshot-val snapshot-val-primary">{{ $isOnline ? 'Online' : 'In Person' }}</span>
                </div>
                <div class="snapshot-row"><span class="snapshot-label">Admission</span>
                    <span class="snapshot-val snapshot-val-success">{{ $editEvent->admission_type == "free" ? "Free" : "Paid"}}</span>
                </div>
                <div class="review-divider"></div>
                @if($editEvent->capacity)
                    <div class="snapshot-row">
                        <span class="snapshot-label">Capacity</span><span class="snapshot-val">{{ $editEvent->capacity }}</span>
                    </div>
                @endif
                @if($editEvent->max_reservation)
                    <div class="snapshot-row">
                        <span class="snapshot-label">Reg. Limit</span><span class="snapshot-val">{{$editEvent->max_reservation}}</span>
                    </div>
                @endif
                {{-- <div class="snapshot-row"><span class="snapshot-label">Speakers</span><span class="snapshot-val">{{ $editEvent->speakers()->count() }}</span></div> --}}
                @php
                    $certificate_com = $editEvent->certificate_completion == 1;
                    $certificate_part = $editEvent->certificate_participation == 1;
                @endphp
                @if($certificate_com || $certificate_part)
                    <div class="snapshot-row">
                        <span class="snapshot-label">Certificates</span>
                        <span class="snapshot-val snapshot-val-success">
                            @if($certificate_com && $certificate_part)
                                Both
                            @elseif($certificate_com)
                                Completion
                            @else
                                Participation
                            @endif
                        </span>
                    </div>
                @endif
                @if(!empty($editEvent->registration_deadline))
                    <div class="review-divider"></div>
                    <div class="snapshot-row"><span class="snapshot-label">Reg. Deadline</span><span class="snapshot-val">{{ !empty($editEvent->registration_deadline) ? date('d M Y', strtotime($editEvent->registration_deadline)) : '' }}</span></div>
                    @if(!empty($editEvent->time_zone))
                        <div class="snapshot-row"><span class="snapshot-label">Timezone</span><span class="snapshot-val">{{ $editEvent->time_zone ?? '-' }}</span></div>
                    @endif
                @endif
            </div>
            </div>
        </div>
    </div>
</div>
