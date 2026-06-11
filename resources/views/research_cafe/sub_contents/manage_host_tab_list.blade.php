@if($hostEvents->isNotEmpty())
    @foreach($hostEvents as $event)
        @php
            $level = [
                'event'=>'Event',
                'workshop'=>'Workshop',
                'course'=>'Course',
            ];

            $levelType = $level[$event->create_type] ?? '';

            
            $formats = [
                        'online' => ['icon' => 'fi fi-rr-computer', 'label' => 'Online'],
                        'in_person' => ['icon' => 'fi fi-rr-users', 'label' => 'In Person'],
                    ];

            $format = $formats[$event->session_format] ?? null;
            
            $tz = 'UTC';

            $now = \Carbon\Carbon::now($tz);

            $startDateTime = \Carbon\Carbon::parse($event->start_date, $tz);
            $endDateTime = \Carbon\Carbon::parse($event->end_date, $tz);
            $regDateTime = \Carbon\Carbon::parse($event->registration_deadline, $tz);

            $duration = $startDateTime->diff($endDateTime);

            $isEnded = $now->greaterThan($endDateTime); 

            $month = $startDateTime->format('M');      // May
            $day = $startDateTime->format('d');        // 17
            
        @endphp
        <div class="item-col">
            <div class="item-card {{ $event->create_type }}-card">
                <div class="item-card-body">
                    <div class="flex-box">
                        <div class="left">
                            <div class="date-box">
                                <div class="date">{{ $day }}</div>
                                <div class="month">{{ $month }}</div>
                            </div>
                        </div>
                        <div class="right">
                            <div class="item-card-head">
                                <div>
                                    <span class="gen-badge {{ $event->create_type }}">{{$levelType}}</span>
                                    <span class="gen-badge green ms-1">
                                        <i class="fi fi-rr-calendar-xmark"></i>
                                        Registration closes on {{ $regDateTime->format('d M Y') }}
                                    </span>
                                    <div class="bold-line hov_clr">
                                        <a href="#">{{ $event->title }}</a>
                                    </div>
                                </div>
                                <div class="item-status-dot upcoming"></div>
                            </div>
                            <div class="icon-text mt-2">
                                <span class="item">
                                    <i class="fi fi-rr-clock"></i>
                                    {{ $startDateTime->format('g:i A') }}
                                        -
                                    {{ $endDateTime->format('g:i A') }}
                                    
                                    @if($duration->days || $duration->h || $duration->i) 
                                        <span class="mx-1">&bull;</span> 
                                        @if($duration->days)
                                            {{ $duration->days }}d
                                        @endif

                                        @if($duration->h)
                                            {{ $duration->h }}h
                                        @endif

                                        @if($duration->i)
                                            {{ $duration->i }}m
                                        @endif

                                    @endif
                                </span>
                            </div>
                            <div class="icon-text">
                                <span class="item">
                                    <i class="{{ $format['icon'] }}"></i>
                                    {{ $format['label'] }}
                                    <a href="https://maps.google.com/?q=Dhaka+Bangladesh" class="ms-2" target="_blank">Research Hub, Gulshan-1, Dhaka</a>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item-card-footer">
                    <div class="list-right">
                        <div class="item-stats-row">
                            <div class="item-stat"><span class="item-stat-val">8</span><span class="item-stat-lbl">Registered</span></div>
                            <div class="item-stat"><span class="item-stat-val">5</span><span class="item-stat-lbl">Capacity</span></div>
                            <div class="item-stat"><span class="item-stat-val">6</span><span class="item-stat-lbl">Days Left</span></div>
                            <div class="item-stat"><span class="item-stat-val">£175</span><span class="item-stat-lbl">Earnings</span></div>
                        </div>
                        <span class="status-badge upcoming">Upcoming</span>
                        <div class="card-actions">
                            <button class="btn-rc-light-sm">Edit</button>
                            <button class="btn-rc-light-sm">Delete</button>
                            <button class="btn-rc-light-sm">Manage →</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@else 
    <div id="noResults" class="no-results">
        <div class="no-results-icon" id="noResultsIcon">🔍</div>
        <p id="noResultsTitle">No sessions found</p>
        <span id="noResultsMsg">Try adjusting your filters or search term.</span>
    </div>
@endif