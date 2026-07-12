<div class="tab-header">
    <div>
        <div class="bold-line">Community Members</div>
        <div class="light-text">1,247 members across the United Kingdom</div>
    </div>
    <input class="members-search" placeholder="Search members…"/>
</div>
<div class="rc-card mb-4">
    <div class="card-header-rc">
        <div class="card-icon">
            <i class="fi fi-rr-star"></i>
        </div>
        <span class="card-title-rc">Community Leadership</span>
    </div>
    <div class="flex-item-list mt-4">
        @if(!empty($community->advisor_id) && $community->advisor)
            @php
                $hasPhoto = !empty($community->advisor->profile_photo);
            @endphp
            <div class="flex-item">
                <div class="left">
                    <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                        {{ strtoupper(substr(optional($community->advisor)->first_name ?? '', 0, 1) . substr(optional($community->advisor)->last_name ?? '', 0, 1)) }}
                    </span>
                    <img
                        src="{{ tmp_aws_media(optional($community->advisor)->profile_photo)}}"
                        id="profilePreview"
                        class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                        alt="Profile">
                </div>
                <div class="right">
                    <div class="bold-line-sm">{{ optional($community->advisor)->first_name ?? ''}} {{ optional($community->advisor)->last_name ?? ''}}</div>
                    <div class="light-text mt-0">{{ optional($community->advisor)->designation ?? ''}} · {{ optional($community->advisor)->university ?? ''}}</div>
                </div>
                <span class="gen-badge dark-blue">Advisor</span>
            </div>
        @endif

        @if(!empty($community->ambassador_id) && $community->ambassador)
                @php
                    $hasPhoto = !empty($community->ambassador->profile_photo);
                @endphp
            <div class="flex-item">
                <div class="left">
                    <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                        {{ strtoupper(substr(optional($community->ambassador)->first_name ?? '', 0, 1) . substr(optional($community->ambassador)->last_name ?? '', 0, 1)) }}
                    </span>
                    <img
                        src="{{ tmp_aws_media(optional($community->ambassador)->profile_photo)}}"
                        id="profilePreview"
                        class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                        alt="Profile">
                </div>
                <div class="right">
                    <div class="bold-line-sm">{{ optional($community->ambassador)->first_name ?? ''}} {{ optional($community->ambassador)->last_name ?? ''}}</div>
                    <div class="light-text mt-0">{{ optional($community->ambassador)->designation ?? ''}} · {{ optional($community->ambassador)->university ?? ''}}</div>
                </div>
            <span class="gen-badge red">Ambassador</span>
            </div>
        @endif

        @if(!empty($community->secretary_id) && $community->secretary)
                @php
                    $hasPhoto = !empty($community->secretary->profile_photo);
                @endphp
            <div class="flex-item">
                <div class="left">
                    <span class="{{ $hasPhoto ? 'd-none' : '' }}">
                        {{ strtoupper(substr(optional($community->secretary)->first_name ?? '', 0, 1) . substr(optional($community->secretary)->last_name ?? '', 0, 1)) }}
                    </span>
                    <img
                        src="{{ tmp_aws_media(optional($community->secretary)->profile_photo)}}"
                        id="profilePreview"
                        class="img-fluid {{ !$hasPhoto ? 'd-none' : '' }}"
                        alt="Profile">
                </div>
                <div class="right">
                    <div class="bold-line-sm">{{ optional($community->secretary)->first_name ?? ''}} {{ optional($community->secretary)->last_name ?? ''}}</div>
                    <div class="light-text mt-0">{{ optional($community->secretary)->designation ?? ''}} · {{ optional($community->secretary)->university ?? ''}}</div>
                </div>
            <span class="gen-badge">Secretary</span>
            </div>
        @endif
        {{-- <div class="flex-item">
            <div class="left">
                JM
            </div>
            <div class="right">
                <div class="bold-line-sm">Prof. James Miller</div>
                <div class="light-text mt-0">Academic Advisor · University of Oxford</div>
            </div>
            <span class="gen-badge dark-blue">Advisor</span>
        </div>
        <div class="flex-item">
            <div class="left">
                SR
            </div>
            <div class="right">
                <div class="bold-line-sm">Sara Reynolds</div>
                <div class="light-text mt-0">PhD Computational Biology, Year 1</div>
            </div>
            <span class="gen-badge red">Ambassador</span>
        </div>
        <div class="flex-item">
            <div class="left">
                AK
            </div>
            <div class="right">
                <div class="bold-line-sm">Dr. Aisha Khan</div>
                <div class="light-text mt-0">Senior Lecturer · Aston University</div>
            </div>
            <span class="gen-badge">Secretary</span>
        </div> --}}
    </div>
</div>
<div class="rc-card mb-4">
    <div class="card-header-rc">
        <div class="card-icon">
            <i class="fi fi-rr-users"></i>
        </div>
        <span class="card-title-rc">Members</span>
    </div>
    <div class="row mt-3 member-list">
        <div class="col-md-6 mb-3">
            <div class="flex-item">
                <div class="left">
                    TN
                </div>
                <div class="right">
                    <div class="bold-line-sm">Tom Nguyen</div>
                    <div class="light-text mt-0">MSc Data Science</div>
                    <div class="icon-text mt-0">
                        <span class="item">
                            {{-- <i class="fi fi-rr-calendar" title="Joined Date"></i> --}}
                            Joined:
                            13 Dec 2025
                        </span>
                    </div>
                </div>
                <div class="action_btn" data-tooltip="Delete">
                    <a href="javascript:void()">
                        <i class="fi fi-rr-trash"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="flex-item">
                <div class="left">
                    AM
                </div>
                <div class="right">
                    <div class="bold-line-sm">Alex Murphy</div>
                    <div class="light-text mt-0">BSc Psychology</div>
                    <div class="icon-text mt-0">
                        <span class="item">
                            Joined:
                            13 Dec 2025
                        </span>
                    </div>
                </div>
                <div class="action_btn" data-tooltip="Delete">
                    <a href="javascript:void()">
                        <i class="fi fi-rr-trash"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="flex-item">
                <div class="left">
                    DW
                </div>
                <div class="right">
                    <div class="bold-line-sm">Daniel Wright</div>
                    <div class="light-text mt-0">PhD Economics</div>
                    <div class="icon-text mt-0">
                        <span class="item">
                            Joined:
                            13 Dec 2025
                        </span>
                    </div>
                </div>
                <div class="action_btn" data-tooltip="Delete">
                    <a href="javascript:void()">
                        <i class="fi fi-rr-trash"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="flex-item">
                <div class="left">
                    KL
                </div>
                <div class="right">
                    <div class="bold-line-sm">Kezia Lim</div>
                    <div class="light-text mt-0">MSc Neuroscience</div>
                    <div class="icon-text mt-0">
                        <span class="item">
                            Joined:
                            13 Dec 2025
                        </span>
                    </div>
                </div>
                <div class="action_btn" data-tooltip="Delete">
                    <a href="javascript:void()">
                        <i class="fi fi-rr-trash"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>