@if($campusCommunities->isNotEmpty())
    <div class="search-result mb-3">
        {{ $campusCommunities->count() }} {{ $campusCommunities->count() === 1 ? 'Community' : 'Communities' }} found.
    </div>
    @foreach($campusCommunities as $community)
        @php
            $countryName = optional($community->country)->name ?? '';
            $flagCode = strtolower(optional($community->country)->iso_3166_2 ?? '');
            $membersCount = (int) ($community->members_count ?? 0);
            $upcomingEventsCount = (int) ($community->upcoming_events_count ?? 0);
            $membersLabel = \Str::plural('Member', $membersCount);
            $upcomingEventsLabel = 'Upcoming ' . \Str::plural('Event', $upcomingEventsCount);
        @endphp
        <div class="community-bar">
            <div class="part">
                <div class="flex-box">
                    <div class="flex-ava">
                        <i class="fi fi-rr-school"></i>
                    </div>
                    <div>
                        <div class="main-line open_modal_page hov_clr"
                            data-url="{{ route('modal-get', ['name' => 'campus_community_details', 'community_id' => $community->id]) }}"
                            data-eye_brow="Community Details"
                            data-title="{{ $community->community_name }}">{{ $community->community_name }}</div>
                        <div class="icon-text mt-0">
                            <div class="item">{{ $community->institute }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="part">
                <div class="flex-box">
                    <div class="flex-ava">
                        @if($flagCode !== '')
                            <img src="{{ asset('assets/img/flags/4x3/' . $flagCode . '.svg') }}" class="img-fluid" alt="Flag" onerror="this.style.display='none';">
                        @else
                            <i class="fi fi-rr-marker"></i>
                        @endif
                    </div>
                    <div>
                        <div class="bold-line-sm">{{ $community->city ?: '—' }}</div>
                        <div class="icon-text mt-0">
                            <div class="item">{{ $countryName }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="part">
                <div class="flex-box">
                    <div class="flex-ava">
                        <i class="fi fi-rr-users"></i>
                    </div>
                    <div>
                        <div class="bold-line-sm">{{ $membersCount }}</div>
                        <div class="icon-text mt-0">
                            <div class="item">{{ $membersLabel }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="part">
                <div class="flex-box">
                    <div class="flex-ava">
                        <i class="fi fi-rr-calendar"></i>
                    </div>
                    <div>
                        <div class="bold-line-sm">{{ $upcomingEventsCount }}</div>
                        <div class="icon-text mt-0">
                            <div class="item">{{ $upcomingEventsLabel }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="part">
                <button type="button"
                    class="btn gen_btn mt-2 js-request-join"
                    data-community-id="{{ $community->id }}">
                    Request to Join
                </button>
            </div>
        </div>
    @endforeach
@else
    <div class="suggesion-bar">
        <div class="part">
            <div class="flex-box">
                <div class="flex-ava">
                    <i class="fi fi-rr-search"></i>
                </div>
                <div>
                    <div class="main-line">Your campus isn’t part of our community yet.</div>
                    <div class="icon-text mt-0">
                        <div class="item">
                            Suggest your campus, and we’ll work on bringing our community to you.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="part">
            <button type="button" class="btn-rc-light open_modal_page" data-url="{{ route('modal-get',['name'=>'suggest_a_campus'])}}" data-eye_brow="Suggest a Campus" data-title="Bring Research Café to your University">Suggest a Campus</button>
        </div>
    </div>
@endif
