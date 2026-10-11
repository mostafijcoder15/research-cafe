<div class="page-container">
    <div class="form-topbar">
        <div class="form-topbar-left">
            <div class="form-topbar-icon">
            <i class="fi fi-rr-calendar d-flex" style="font-size:20px;"></i>
            </div>
            <div>
            <div class="form-topbar-title">Preview Course</div>
            <div class="form-topbar-sub"> Review &amp; Publish</div>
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
                @if(!empty($editCourse->banner))
                    <div class="review-banner-placeholder">
                        <img src="{{ $editCourse->banner ? tmp_aws_media($editCourse->banner) : asset('/web/images/1200360.png') }}"
                        class="img-fluid rounded"
                        alt="">

                        {{-- <i class="fi fi-rr-picture d-flex"></i>
                        <span class="text-muted-sm">Event Banner</span>  --}}
                    </div>
                @endif
                <div class="fw-bold fs-5 mb-2">{{ $editCourse->title }}</div>
                <div class="text-muted-sm lh-base mb-3">{{ $editCourse->summary }}</div>
                <div class="review-divider"></div>
                <div class="row g-3 mb-3">
                    @if($editCourse->event_category)
                        <div class="col-md-3">
                            <div class="review-meta-key">Category</div>
                            <div class="review-meta-val">{{ $editCourse->event_category }}</div>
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

                    @if($editCourse->level)
                        <div class="col-md-3">
                            <div class="review-meta-key">Level</div>
                            <div class="review-meta-val">
                                {{ $level[$editCourse->level] ?? $editCourse->level }}
                            </div>
                        </div>
                    @endif

                    <div class="col-md-3">
                        <div class="review-meta-key">Admission</div>
                        <div class="gen-badge green">
                            {{ $editCourse->admission_type == 'paid' ? 'Paid' : 'Free' }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="review-meta-key">Featured</div>
                        <div class="gen-badge green">
                            {{ $editCourse->featured_status == 1 ? 'Yes' : 'No' }}
                        </div>
                    </div>
                </div>

                @if($editCourse->tags && $editCourse->tags->count())
                    <div class="review-divider"></div>
                    <div class="review-meta-key mb-2">Search Keywords</div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($editCourse->tags as $tg)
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
                        $isOnline = $editCourse->session_format == 'online';
                        $isInPerson = $editCourse->session_format == 'in_person';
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
                        @if($isOnline && isset($editCourse->venue_session_link) && $editCourse->venue_session_link != '')
                            <div class="review-meta-key">Session Link</div>
                            <div class="review-meta-val-link">{{ $editCourse->venue_session_link }}</div>
                        @endif
                        @if($isInPerson)
                            <div class="row g-3 mb-3">
                                @if($editCourse->venue_name)
                                    <div class="col-6 col-md-2">
                                        <div class="review-meta-key">Venue Name</div>
                                        <div class="review-meta-val">{{ $editCourse->venue_name }}</div>
                                    </div>
                                @endif

                                @if($editCourse->venue_address)
                                    <div class="col-6 col-md-4">
                                        <div class="review-meta-key">Street Address</div>
                                        <div class="review-meta-val">{{ $editCourse->venue_address }}</div>
                                    </div>
                                @endif

                                @if($editCourse->venue_city)
                                    <div class="col-6 col-md-2">
                                        <div class="review-meta-key">City</div>
                                        <div class="review-meta-val">{{ $editCourse->venue_city }}</div>
                                    </div>
                                @endif

                                @if($editCourse->venue_post_code)
                                    <div class="col-6 col-md-2">
                                        <div class="review-meta-key">Postcode</div>
                                        <div class="review-meta-val">{{ $editCourse->venue_post_code }}</div>
                                    </div>
                                @endif

                                @if(optional($editCourse->venueCountry)->name)
                                    <div class="col-6 col-md-2">
                                        <div class="review-meta-key">Country</div>
                                        <div class="review-meta-val">{{ optional($editCourse->venueCountry)->name }}</div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
                <div class="review-divider"></div>
                @php
                    $sessionStart = event_session_start($editCourse);
                    $sessionEnd = event_session_end($editCourse);
                    $pendingStart = !empty($editCourse->pending_start_date)
                        ? \Carbon\Carbon::parse($editCourse->pending_start_date, event_timezone($editCourse->time_zone ?? null))
                        : null;
                    $regDeadlineAt = event_registration_deadline($editCourse);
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
                    @if(isset($editCourse->time_zone) && $editCourse->time_zone != '')
                        <div class="col-md-3">
                            <div class="review-meta-key">Timezone</div>
                            <div class="review-meta-val-lg">{{ $editCourse->time_zone }}</div>
                        </div>
                    @endif
                    @if($editCourse->languages && $editCourse->languages->count() > 0)
                        <div class="col-md-3">
                            <div class="review-meta-key">Language</div>
                            <div class="d-flex gap-2 mt-1">
                                @foreach($editCourse->languages as $lng)
                                    <span class="gen-badge">{{ $lng->language}}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                <div class="review-divider"></div>
                <div class="row g-3">
                    @if($editCourse->audiences && $editCourse->audiences->isNotEmpty())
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
                                        $editCourse->audiences
                                            ->pluck('audience')
                                            ->map(fn ($id) => $audienceList[$id] ?? '')
                                            ->implode(', ')
                                    }}
                            </div>
                        </div>
                    @endif

                    @if($editCourse->audienceCountry)
                        <div class="col-md-3">
                            <div class="review-meta-key">Country</div>
                            <div class="review-meta-val">
                                {{ optional($editCourse->audienceCountry)->name ?? '' }}
                            </div>
                        </div>
                    @endif
                    @if($editCourse->capacity && $editCourse->max_reservation > 0)
                        <div class="col-md-3">
                            <div class="review-meta-key">Capacity</div>
                            <div class="review-meta-val">{{$editCourse->capacity}} participants · {{ $editCourse->max_reservation }} limit</div>
                        </div>
                    @endif
                </div>
            </div>
            <!-- Host & Certificates -->
            @if(!empty($editCourse->host_member_id) || !empty($editCourse->host_company_id) )
                <div class="rc-card pb mb-3">
                    <div class="card-header-rc">
                        <div class="card-icon">
                            <i class="fi fi-rr-user"></i>
                        </div>
                        <span class="card-title-rc">Host &amp; Certificates</span>
                        <div class="card-header-right">
                            <button type="button" class="btn-edit" onclick="goToPage(1)">
                                <i class="fi fi-rr-pencil"></i> Edit
                            </button>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="review-meta-key">Host Type</div>
                            <div class="review-meta-val">{{ $editCourse->host_type == 'member' ? 'Member' : 'Company' }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="review-meta-key">Managed By</div>
                            <div class="review-meta-val">
                                @if(!empty($editCourse->host_member_id))
                                    {{ $editCourse->hostMember->first_name ?? '' }} {{ $editCourse->hostMember->last_name ?? '' }}
                                @elseif(!empty($editCourse->host_company_id))
                                    {{ $editCourse->hostCompany->name ?? '' }}
                                @endif
                            </div>
                        </div>
                        @php
                            $isCompletion = $editCourse->certificate_completion;
                            $isParticipation = $editCourse->certificate_participation;
                        @endphp
                        @if(!is_null($isCompletion))
                            <div class="col-md-3">
                                <div class="review-meta-key">Certificate on Completion</div>
                                <span class="gen-badge {{ $isCompletion == 1 ? 'green' : 'red' }}">{{ $isCompletion == 1 ? 'Yes' : 'No' }}</span>
                            </div>
                        @endif
                        @if(!is_null($isParticipation))
                            <div class="col-md-3">
                                <div class="review-meta-key">Certificate on Participation</div>
                                <span class="gen-badge {{ $isParticipation == 1 ? 'green' : 'red' }}">{{ $isParticipation == 1 ? 'Yes' : 'No' }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
            <!-- What You'll Learn + Skills + Requirements -->
            @if(($editCourse->learnings && count($editCourse->learnings) > 0) || ($editCourse->skills && count($editCourse->skills) > 0) || ($editCourse->requirements && count($editCourse->requirements) > 0))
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
                    @if($editCourse->learnings && count($editCourse->learnings) > 0)
                        <div class="d-flex flex-column gap-3 mb-3">
                            @foreach($editCourse->learnings as $lgn)
                                <div class="review-learn-item"><i class="fi fi-rr-check d-flex"></i>
                                    {{ $lgn->learning }}
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if($editCourse->skills && count($editCourse->skills) > 0)
                        <div class="review-divider"></div>
                        <div class="review-meta-key mb-2">Skills You'll Gain</div>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach($editCourse->skills as $skl)
                                <span class="gen-badge">{{ $skl->skill }}</span>
                            @endforeach
                        </div>
                    @endif
                    @if($editCourse->requirements && count($editCourse->requirements) > 0)
                        <div class="review-divider"></div>
                        <div class="review-meta-key mb-2">Requirements</div>
                        <div class="d-flex flex-column gap-2">
                            @foreach($editCourse->requirements as $rk)
                                <div class="review-req-item"><i class="fi fi-rr-circle d-flex req-bullet"></i>
                                    {{ $rk->requirement }}
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
            <!-- Session Breakdown -->
            @if($editCourse->sessions && count($editCourse->sessions) > 0)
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
                    @foreach($editCourse->sessions as $sns)
                        <div class="review-agenda-item">
                            <div class="gen-bdg-bold">
                                {{ \Carbon\Carbon::parse($sns->start_time )->format('h:i A') }}
                                 -
                                {{ \Carbon\Carbon::parse($sns->end_time )->format('h:i A') }}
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
            @if($editCourse->speakers && count($editCourse->speakers) > 0)
                <div class="rc-card pb mb-3">
                    <div class="card-header-rc">
                        <div class="card-icon">
                            <i class="fi fi-rr-users"></i>
                        </div>
                        <span class="card-title-rc">Session Speakers</span>
                        <div class="card-header-right">
                            <button type="button" class="btn-edit" onclick="goToPage(2)">
                                <i class="fi fi-rr-pencil"></i> Edit
                            </button>
                        </div>
                    </div>
                    @foreach($editCourse->speakers as $spk)
                        <div class="review-speaker-row">
                            <div class="speaker-avatar-initials">
                                @if($spk->photo)
                                    <img src="{{ tmp_aws_media($spk->photo) }}" class="img-fluid" alt="Speaker" data-tooltip="Speaker">
                                @else
                                    <i class="fi fi-rr-user" style="color: #272727;" data-tooltip="Speaker"></i>
                                @endif
                            </div>
                            <div>
                                <div class="review-speaker-name">{{ $spk->name}}</div>
                                <div class="review-speaker-role">{{ $spk->designation }} · {{ $spk->university}}</div>
                                <div class="review-speaker-role">{{ $spk->social_link }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            <div class="review-action-bar">
                <button type="button" class="btn-rc btn-rc-cancel" onclick="goToPage(2)"><i class="fi fi-rr-arrow-left d-flex"></i>Back</button>
                <div class="d-flex gap-3">
                    <button class="btn-rc btn-outline" type="submit" data-action="draft" {{ in_array($editCourse->action_type, ['publish', 'updated'], true) ? 'disabled' : '' }}>Save as Draft</button>
                    <button class="btn-rc btn-rc-primary" type="submit" data-action="publish" onclick="document.getElementById('pub-modal').classList.add('active')">
                    <i class="fi fi-rr-check-circle d-flex"></i>{{ $editCourse->action_type === 'updated' ? 'Approve & Publish Update' : 'Publish Course' }}
                    </button>
                </div>
            </div>
        </div>
        <!-- /col-lg-8 -->
        <!-- SIDEBAR -->
        <div class="col-lg-4">
            <div class="sticky-top" style="top:24px;">
            <!-- Publish panel -->
            <div class="publish-panel">
                @if($editCourse->action_type === 'updated')
                    <div class="publish-panel-title">Updated content awaiting approval</div>
                    <div class="publish-panel-desc">Host submitted changes to a published course. Publish to replace the live version, or save as draft to take it offline.</div>
                @elseif($editCourse->action_type === 'pending')
                    <div class="publish-panel-title">Pending review</div>
                    <div class="publish-panel-desc">Publish to make this course visible to the selected audience.</div>
                @else
                    <div class="publish-panel-title">Ready to go live?</div>
                    <div class="publish-panel-desc">Your event will be visible to your selected audience immediately after publishing.</div>
                @endif
                <button class="btn btn-white w-100 justify-content-center" type="submit" data-action="publish" onclick="document.getElementById('pub-modal').classList.add('active')">
                <i class="fi fi-rr-check-circle d-flex"></i>{{ $editCourse->action_type === 'updated' ? 'Approve & Publish Update' : 'Publish Course' }}
                </button>
                <button class="btn-ghost-white w-100" type="submit" data-action="draft" {{ in_array($editCourse->action_type, ['publish', 'updated'], true) ? 'disabled' : '' }}>Save as Draft</button>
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
                    <div class="completion-item {{ $completion['speakers'] ? '' : 'text-warning' }}">
                        <div class="completion-icon {{ $completion['speakers'] ? 'completion-icon-ok' : 'completion-icon-warn' }}"><i class="fi {{ $completion['speakers'] ? 'fi-rr-check' : 'fi-rr-info' }}  d-flex"></i></div>
                        Speakers Added
                    </div>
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
                <div class="sidebar-panel-title">Course Snapshot</div>
                <div class="snapshot-row"><span class="snapshot-label">Date</span><span class="snapshot-val">{{ $editCourse->start_date ?  date('d M Y', strtotime($editCourse->start_date)) : ''}}</span></div>
                <div class="snapshot-row"><span class="snapshot-label">Duration</span>
                    @php
                        $start = event_session_start($editCourse);
                        $end = event_session_end($editCourse);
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
                                    {{ $hours }} {{ \Str::plural('hour', $hours) }}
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
                        $isOnline = $editCourse->session_format == 'online';
                        $isInPerson = $editCourse->session_format == 'in_person';
                    @endphp
                    <span class="snapshot-val snapshot-val-primary">{{ $isOnline ? 'Online' : 'In Person' }}</span>
                </div>
                <div class="snapshot-row"><span class="snapshot-label">Admission</span>
                    <span class="snapshot-val snapshot-val-success">{{ $editCourse->admission_type == "free" ? "Free" : "Paid"}}</span>
                </div>
                <div class="review-divider"></div>
                @if($editCourse->capacity)
                    <div class="snapshot-row"><span class="snapshot-label">Capacity</span><span class="snapshot-val">{{ $editCourse->capacity }}</span></div>
                @endif
                @if($editCourse->max_reservation)
                    <div class="snapshot-row"><span class="snapshot-label">Reg. Limit</span><span class="snapshot-val">{{$editCourse->max_reservation}}</span></div>
                @endif
                <div class="snapshot-row"><span class="snapshot-label">Speakers</span><span class="snapshot-val">{{ $editCourse->speakers()->count() }}</span></div>
                <div class="snapshot-row"><span class="snapshot-label">Certificates</span>
                    @php
                       $certificate_com = $editCourse->certificate_completion == 1;
                       $certificate_part = $editCourse->certificate_participation == 1;
                    @endphp
                    <span class="snapshot-val snapshot-val-success">
                        @if($certificate_com && $certificate_part)
                            Both
                        @elseif($certificate_com)
                            Completion
                        @elseif($certificate_part)
                            Participation
                        @else

                        @endif
                    </span>
                </div>
                @if(!empty($editCourse->registration_deadline))
                    <div class="review-divider"></div>
                    <div class="snapshot-row"><span class="snapshot-label">Reg. Deadline</span><span class="snapshot-val">{{ !empty($editCourse->registration_deadline) ? date('d M Y', strtotime($editCourse->registration_deadline)) : '' }}</span></div>
                    @if(!empty($editCourse->time_zone))
                        <div class="snapshot-row"><span class="snapshot-label">Timezone</span><span class="snapshot-val">{{ $editCourse->time_zone ?? '-' }}</span></div>
                    @endif
                @endif
            </div>
            </div>
        </div>
    </div>
</div>
