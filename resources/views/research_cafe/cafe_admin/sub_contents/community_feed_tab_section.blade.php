<div class="welcome-banner" id="welcomeBanner">
    <div class="welcome-icon">
        <i class="fi fi-rr-hand-wave"></i>
    </div>
    <div>
        <div class="bold-line-sm">Welcome to the UK Community, Sara!</div>
        <div class="welcome-text-sub">{{ $community->welcome_msg }}</div>
    </div>
    <button class="welcome-close" onclick="document.getElementById('welcomeBanner').remove()">×</button>
</div>

<!-- Compose box -->
<div class="compose-box" id="composeBox">
    <div class="compose-head">
        <div class="compose-av">SR</div>
        <input class="compose-input" id="composeToggle" placeholder="Share an update, resource or announcement…" onfocus="openCompose()" readonly/>
    </div>
    <div class="compose-expanded" id="composeExpanded">
        <div class="compose-type-tabs">
            <button class="ctype-tab act" onclick="setComposeType('post',this)"><i class="fi fi-rr-document"></i> Post</button>
            {{-- <button class="ctype-tab event" onclick="openEventModal()"><i class="fi fi-rr-calendar"></i> Create Event</button> --}}
            <button class="ctype-tab" onclick="setComposeType('resource',this)"><i class="fi fi-rr-link"></i> Resource</button>
            {{-- <button class="ctype-tab" onclick="setComposeType('poll',this)"><i class="fi fi-rr-chart-pie"></i> Poll</button> --}}
        </div>
        {{-- <textarea placeholder="What would you like to share with the UK Community?" id="composeText"></textarea> --}}
        <textarea
            class="form-control description"
            name="description[]"
            hidden
        >What would you like to share with the UK Community?</textarea>
        <div class="editor mb-2" style="height:150px;">
            What would you like to share with the UK Community?
        </div>
        <div class="compose-toolbar">
            <label class="compose-tool">
                <i class="fi fi-rr-picture"></i>
                Photo
                <span id="fileText"></span>
                <input
                    type="file"
                    name="file"
                    accept=".jpg,.png,.jpeg"
                    hidden
                    onchange="showFileName(this)"
                >
            </label>
            <button class="compose-tool add-link"><i class="fi fi-rr-link"></i> Link</button>
            <button class="compose-tool link-field p-0">
                <input type="text" class="form-control" placeholder="Enter link here">
            </button>
            {{-- <button class="compose-tool"><i class="fi fi-rr-tags"></i> Tag</button> --}}
            <button type="button" class="btn gen_btn_cl ms-auto"><i class="fi fi-rr-cross"></i></button>
            <button class="btn gen_btn compose-submit" onclick="submitPost()"><i class="fi fi-rr-paper-plane me-1"></i> Post</button>
        </div>
    </div>
</div>
<!-- Feed filter -->
<div class="feed-filter mb-4">
    <span class="filter-label">Filter:</span>
    <button class="filter-chip" onclick="filterFeed('all',this)">All <span class="filter-count-badge">5</span> </button>
    <button class="filter-chip" onclick="filterFeed('announcements',this)">Announcements <span class="filter-count-badge">2</span> </button>
    <button class="filter-chip" onclick="filterFeed('events',this)">Events <span class="filter-count-badge">1</span></button>
    <button class="filter-chip" onclick="filterFeed('resources',this)">Resources <span class="filter-count-badge">1</span> </button>
    <button class="filter-chip" onclick="filterFeed('discussions',this)">Discussions <span class="filter-count-badge">1</span> </button>
</div>
<!-- POST: Pinned announcement -->
<div class="rc-card post" data-type="announcements">
    <div class="btns">
        <div class="action_btn" data-tooltip="Edit">
            <a href="javascript:void()">
                <i class="fi fi-rr-pencil"></i>
            </a>
        </div>
        <div class="action_btn" data-tooltip="Delete">
            <a href="javascript:void()">
                <i class="fi fi-rr-trash"></i>
            </a>
        </div>
    </div>
    <div class="flex-item">
        <div class="left">
            RM
        </div>
        <div class="right">
            <span class="bold-line-sm">Dr. Rachel Moore</span>
            <span class="gen-badge dark-blue ms-1">Advisor</span>
            <span class="gen-badge orange ms-1">
                <i class="fi fi-rr-thumbtack"></i>
                Pinned
            </span>
            <div class="icon-text mt-0">
                <span class="item">
                    <i class="fi fi-rr-clock"></i>
                    2 days ago
                </span>
            </div>
        </div>
    </div>
    <div class="post-body">
        <div class="bold-line">📣 Welcome to the Relaunched UK Community!</div>
        <div class="post-text">
            I'm delighted to welcome you all to the revamped United Kingdom Community on Research Café. We've been working hard to make this space more vibrant, interactive and useful for everyone — from undergraduates taking their first steps in research to senior fellows leading world-class projects.<br><br>
            Please update your profiles and introduce yourselves in the comments. We have exciting events and workshops coming up this term — keep an eye on the Events tab!
        </div>
    </div>
    <div class="post-actions">
        <div class="inner">
            <button class="post-act-btn" onclick="toggleLike(this)"><i class="fi fi-rr-heart"></i> 42</button>
            <button class="post-act-btn open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'community_post_liked'])}}" data-title="LIKED BY"><i class="fi fi-rr-heart"></i> 42</button>
            <div class="post-act-sep"></div>
            <button class="post-act-btn" onclick="toggleComments('c1')"><i class="fi fi-rr-comment"></i> 2</button>
            {{-- <div class="post-act-sep"></div>
            <button class="post-act-btn"><i class="fi fi-rr-share"></i> Share</button>
            <button class="post-act-btn post-act-ml"><i class="fi fi-rr-bookmark"></i> Save</button> --}}
        </div>
        <div class="comment-thread" id="c1" style="display:none;">
            <div class="comment-row">
                <div class="comment-av">
                    {{-- TN --}}
                    <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                </div>
                <div class="comment-bubble">
                    <div class="comment-author">
                        Tom Nguyen 
                        <span class="role-member">Member</span>
                        <span class="light-text">30 Dec 2024, 1:11 AM</span>
                    </div>
                    <div class="comment-text">So excited about this! Looking forward to connecting with more UK researchers 🎉</div>
                </div>
                <div class="btns">
                    <div class="action_btn" data-tooltip="Edit">
                        <a href="javascript:void()">
                            <i class="fi fi-rr-pencil"></i>
                        </a>
                    </div>
                    <div class="action_btn" data-tooltip="Delete">
                        <a href="javascript:void()">
                            <i class="fi fi-rr-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="comment-row">
                <div class="comment-av">KL</div>
                <div class="comment-bubble">
                    <div class="comment-author">
                        Kezia Lim 
                        <span class="role-member">Member</span>
                        <span class="light-text">30 Dec 2024, 1:11 AM</span>
                    </div>
                    <div class="comment-text">This is wonderful! Will there be interdisciplinary events too?</div>
                </div>
                <div class="btns">
                    <div class="action_btn" data-tooltip="Edit">
                        <a href="javascript:void()">
                            <i class="fi fi-rr-pencil"></i>
                        </a>
                    </div>
                    <div class="action_btn" data-tooltip="Delete">
                        <a href="javascript:void()">
                            <i class="fi fi-rr-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="comment-input-row">
                <div class="comment-input-av">SR</div>
                <input class="form-control" placeholder="Write a comment…"/>
                <button class="btn btn-outline">Post</button>
            </div>
        </div>
    </div>
</div>
<!-- EVENT PREVIEW POST -->
<div class="rc-card post event" data-type="events">
    <div class="btns">
        <div class="action_btn" data-tooltip="Edit">
            <a href="javascript:void()">
                <i class="fi fi-rr-pencil"></i>
            </a>
        </div>
        <div class="action_btn" data-tooltip="Delete">
            <a href="javascript:void()">
                <i class="fi fi-rr-trash"></i>
            </a>
        </div>
    </div>
    <div class="flex-item">
        <div class="left">
            SR
        </div>
        <div class="right">
            <span class="bold-line-sm">Sara Reynolds</span>
            <span class="gen-badge red ms-1">Ambassador</span>
            <div class="icon-text mt-0">
                <span class="item">
                    <i class="fi fi-rr-clock"></i>
                    Posted 5 hours ago
                </span>
            </div>
        </div>
    </div>
    <div class="event-body">
        <div class="event-date-box">
            <div class="event-month">May</div>
            <div class="event-day">17</div>
            <div class="event-weekday">Sat</div>
        </div>
        <div class="event-info">
            <div class="bold-line">Research Methods Workshop: Qualitative vs Quantitative</div>
            <div class="icon-text mt-0 mb-3">
                <span class="gen-badge orange">Online</span>
                <span class="item">
                    <i class="fi fi-rr-clock"></i>
                    14:00–16:00 BST
                </span>
                <span class="item">
                    <i class="fi fi-rr-computer"></i>
                    Zoom (link on RSVP)
                </span>
                <span class="item">
                    <i class="fi fi-rr-user"></i>
                    Dr. Rachel Moore
                </span>
            </div>
            <div class="post-text">Join us for an interactive workshop exploring when and how to choose between qualitative and quantitative research methods. Ideal for postgraduate students designing their dissertations. Q&amp;A session included.</div>
        </div>
    </div>
    <div class="post-actions">
        <div class="inner">
            <div class="event-attendees">
                <div class="attendee-av person-av--navy">JM</div>
                <div class="attendee-av person-av--green">AM</div>
                <div class="attendee-av person-av--amber">DW</div>
                <div class="attendee-av person-av--purple">KL</div>
            </div>
            <span class="event-rsvp-count">+23 going</span>
            <button class="btn gen_btn rsvp" onclick="toggleRsvp(this)"><i class="fi fi-rr-check"></i> RSVP</button>
        </div>
    </div>
</div>
<!-- RESOURCE POST -->
<div class="rc-card post" data-type="resources">
    <div class="btns">
        <div class="action_btn" data-tooltip="Edit">
            <a href="javascript:void()">
                <i class="fi fi-rr-pencil"></i>
            </a>
        </div>
        <div class="action_btn" data-tooltip="Delete">
            <a href="javascript:void()">
                <i class="fi fi-rr-trash"></i>
            </a>
        </div>
    </div>
    <div class="flex-item">
        <div class="left">
            JM
        </div>
        <div class="right">
            <span class="bold-line-sm">Prof. James Miller</span>
            <span class="gen-badge dark-blue ms-1">Advisor</span>
            <div class="icon-text mt-0">
                <span class="item">
                    <i class="fi fi-rr-clock"></i>
                    1 week ago
                </span>
            </div>
        </div>
    </div>
    <div class="post-body">
        <div class="bold-line">📚 Free Access: Nature Methods Collection — Research Design Special Issue</div>
        <div class="post-text">
            Sharing this wonderful resource that Nature Methods has made freely available. Comprehensive collection of articles covering experimental design, statistical reporting, and reproducibility. Highly recommended reading for anyone working on their methodology chapter.<br><br>
            Also includes an excellent piece on open science practices that aligns with our community values.
        </div>
        <div class="resource-link-block">
            <div class="resource-link-icon">📄</div>
            <div>
            <div class="bold-line-sm">Nature Methods: Research Design Collection</div>
            <div class="resource-link-meta">nature.com · Free access until 31 May</div>
            </div>
            <button class="btn-rc-light-sm">Open →</button>
        </div>
    </div>
    <div class="post-actions">
        <div class="inner">
            <button class="post-act-btn" onclick="toggleLike(this)"><i class="fi fi-rr-heart"></i> 67</button>
            <div class="post-act-sep"></div>
            <button class="post-act-btn" onclick="toggleComments('c2')"><i class="fi fi-rr-comment"></i> 1</button>
            {{-- <div class="post-act-sep"></div>
            <button class="post-act-btn"><i class="fi fi-rr-share"></i> Share</button>
            <button class="post-act-btn post-act-ml"><i class="fi fi-rr-bookmark"></i> Save</button> --}}
        </div>
        <div class="comment-thread" id="c2" style="display:none;">
            <div class="comment-row">
                <div class="comment-av">TN</div>
                <div class="comment-bubble">
                    <div class="comment-author">
                        Tom Nguyen 
                        <span class="role-member">Member</span>
                        <span class="light-text">30 Dec 2024, 1:11 AM</span>
                    </div>
                    <div class="comment-text">So excited about this! Looking forward to connecting with more UK researchers 🎉</div>
                </div>
                <div class="btns">
                    <div class="action_btn" data-tooltip="Edit">
                        <a href="javascript:void()">
                            <i class="fi fi-rr-pencil"></i>
                        </a>
                    </div>
                    <div class="action_btn" data-tooltip="Delete">
                        <a href="javascript:void()">
                            <i class="fi fi-rr-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="comment-input-row">
                <div class="comment-input-av">SR</div>
                <input class="form-control" placeholder="Write a comment…"/>
                <button class="btn btn-outline">Post</button>
            </div>
        </div>
    </div>
</div>
<!-- DISCUSSION POST -->
<div class="rc-card post" data-type="discussions">
    <div class="btns">
        <div class="action_btn" data-tooltip="Edit">
            <a href="javascript:void()">
                <i class="fi fi-rr-pencil"></i>
            </a>
        </div>
        <div class="action_btn" data-tooltip="Delete">
            <a href="javascript:void()">
                <i class="fi fi-rr-trash"></i>
            </a>
        </div>
    </div>
    <div class="flex-item">
        <div class="left">
            SR
        </div>
        <div class="right">
            <span class="bold-line-sm">Sara Reynolds</span>
            <span class="gen-badge red ms-1">Ambassador</span>
            <div class="icon-text mt-0">
                <span class="item">
                    <i class="fi fi-rr-clock"></i>
                    3 days ago
                </span>
            </div>
        </div>
    </div>
    <div class="post-body">
        <div class="bold-line">💬 Discussion: How do you manage work-life balance in your PhD?</div>
        <div class="post-text">
            I wanted to open a space for us to talk honestly about mental wellbeing and sustainability in research. PhD life can be incredibly rewarding but also intensely demanding. How do you switch off? What routines help you stay productive without burning out?<br><br>
            No right answers here — just a community conversation. Drop your thoughts below 👇
        </div>
        <div class="resource-link-block">
            <span class="text-info">22 people</span>have responded to this discussion
        </div>
    </div>
    <div class="post-actions">
        <div class="inner">
            <button class="post-act-btn liked" onclick="toggleLike(this)"><i class="fi fi-rr-heart"></i> 31</button>
            <div class="post-act-sep"></div>
            <button class="post-act-btn" onclick="toggleComments('c3')"><i class="fi fi-rr-comment"></i> 2</button>
            {{-- <div class="post-act-sep"></div>
            <button class="post-act-btn"><i class="fi fi-rr-share"></i> Share</button>
            <button class="post-act-btn post-act-ml"><i class="fi fi-rr-bookmark"></i> Save</button> --}}
        </div>
        <div class="comment-thread" id="c3" style="display:none;">
            <div class="comment-row">
                <div class="comment-av">
                    {{-- TN --}}
                    <img src="{{ asset('web/images/01.jpg') }}" class="img-fluid" alt="User">
                </div>
                <div class="comment-bubble">
                    <div class="comment-author">
                        Tom Nguyen <span class="role-member">Member</span>
                        <span class="light-text">30 Dec 2024, 1:11 AM</span>
                    </div>
                    <div class="comment-text">So excited about this! Looking forward to connecting with more UK researchers 🎉</div>
                </div>
                <div class="btns">
                    <div class="action_btn" data-tooltip="Edit">
                        <a href="javascript:void()">
                            <i class="fi fi-rr-pencil"></i>
                        </a>
                    </div>
                    <div class="action_btn" data-tooltip="Delete">
                        <a href="javascript:void()">
                            <i class="fi fi-rr-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="comment-row">
                <div class="comment-av">KL</div>
                <div class="comment-bubble">
                    <div class="comment-author">
                        Kezia Lim 
                        <span class="role-member">Member</span>
                        <span class="light-text">30 Dec 2024, 1:11 AM</span>
                    </div>
                    <div class="comment-text">This is wonderful! Will there be interdisciplinary events too?</div>
                </div>
                <div class="btns">
                    <div class="action_btn" data-tooltip="Edit">
                        <a href="javascript:void()">
                            <i class="fi fi-rr-pencil"></i>
                        </a>
                    </div>
                    <div class="action_btn" data-tooltip="Delete">
                        <a href="javascript:void()">
                            <i class="fi fi-rr-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="comment-input-row">
                <div class="comment-input-av">SR</div>
                <input class="form-control" placeholder="Write a comment…"/>
                <button class="btn btn-outline">Post</button>
            </div>
        </div>
    </div>
</div>
<!-- ANNOUNCEMENT POST -->
<div class="rc-card post" data-type="announcements">
    <div class="btns">
        <div class="action_btn" data-tooltip="Edit">
            <a href="javascript:void()">
                <i class="fi fi-rr-pencil"></i>
            </a>
        </div>
        <div class="action_btn" data-tooltip="Delete">
            <a href="javascript:void()">
                <i class="fi fi-rr-trash"></i>
            </a>
        </div>
    </div>
    <div class="flex-item">
        <div class="left">
            AK
        </div>
        <div class="right">
            <span class="bold-line-sm">Dr. Aisha Khan</span>
            <span class="gen-badge dark-blue ms-1">Advisor</span>
            <div class="icon-text mt-0">
                <span class="item">
                    <i class="fi fi-rr-clock"></i>
                    4 days ago
                </span>
            </div>
        </div>
    </div>
    <div class="post-body">
        <div class="bold-line">🏆 Congratulations to our Community Members — ESRC Funding Round Results</div>
        <div class="post-text">
            Thrilled to share that three members of our UK Community have received ESRC funding in this round! A huge congratulations to each of you — your hard work and dedication is paying off. This community is brimming with talent.<br><br>
            For those who weren't successful this time, don't be discouraged — I'm happy to arrange 1-to-1 feedback sessions. Drop me a message.
        </div>
    </div>
    <div class="post-actions">
        <div class="inner">
            <button class="post-act-btn" onclick="toggleLike(this)"><i class="fi fi-rr-heart"></i> 89</button>
            <div class="post-act-sep"></div>
            <button class="post-act-btn"><i class="fi fi-rr-comment"></i> 0</button>
            {{-- <div class="post-act-sep"></div>
            <button class="post-act-btn"><i class="fi fi-rr-share"></i> Share</button>
            <button class="post-act-btn post-act-ml"><i class="fi fi-rr-bookmark"></i> Save</button> --}}
        </div>
    </div>
</div>