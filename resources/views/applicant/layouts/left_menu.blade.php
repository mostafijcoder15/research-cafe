<style>
    .sidebar-wrapper .sidebar-menu .counter_bdg{
        background: #50519e8f;
        border-radius: 0.25rem;
        padding: 0.1rem 0.35rem;
        font-size: .7rem;
        font-weight: 400;
        line-height: 1rem;
        border: 1px solid #afaad62e;
        color: #fff;
        display: inline-block;
        margin-left: 0.5rem;
    }
    .sidebar-wrapper .sidebar-menu ul li:hover>a .counter_bdg {
        color: #fff;
    }
    .sidebar-wrapper .sidebar-menu .com_soon{
        display: block;
        margin-left: 1.4rem;
        color: #9d9d9f;
        margin-top: -.2rem;
        font-size: .8rem;
    }
    .sidebar-wrapper .sidebar-menu .nav-justified .nav-item .collapse .nav-link.has_counter{
        font-size: .75rem;
    }
</style>

<nav class="sidebar-wrapper" id="sidebar" style="background-color: #141639; width: 16.6%; height: 100%; position: fixed; overflow-y: hidden; top: 69px;">
    <div class="sidebar-content scroll_bar" style="height: calc(100vh - 65px); overflow-y: auto;">
        <div class="sidebar-menu" style="padding-bottom: 25px;">
            <ul class="nav nav-pills nav-justified flex-column mb-0" id="pills-tab" role="tablist">
                <li class="nav-item" style="margin-top: 30px;">
                    <a class="nav-link {{active(url('/applicant/dashboard'))}}" href="{{url('/applicant/dashboard')}}">
                        <div class="text-start" style="display:flex;">
                            <i class="fi fi-rr-house-chimney mx-1"></i>                           
                            <h6 class="mb-0">Dashboard</h6>
                        </div>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link rounded {{active(url('/applicant/my-profile'))}}" href="{{url('/applicant/my-profile')}}">
                        <div class="text-start" style="display:flex;">
                        <i class="fi fi-rr-user mx-1"></i>
                            <h6 class="mb-0">My Profile</h6>
                        </div>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link rounded {{active(url('/applicant/my-proposal'))}}" href="{{url('/applicant/my-proposal')}}">
                        <div class="text-start" style="display:flex;">
                        <i class="fi fi-rr-file-pdf mx-1"></i>
                            <h6 class="mb-0">My Proposal</h6>
                        </div>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link rounded {{active(url('/applicant/my-application'))}}" href="{{url('/applicant/my-application')}}">
                        <div class="text-start" style="display:flex;">
                        <i class="fi fi-rr-list mx-1"></i>
                            <h6 class="mb-0">My Application</h6>
                        </div>
                    </a>
                </li>

                {{-- <li class="nav-item">
                    <a class="nav-link rounded {{ request()->is('applicant/profile*') || request()->is('applicant/profile-setting*') ? 'active' : '' }}"
                    data-bs-toggle="collapse" href="#applicationSubmenu" role="button"
                    aria-expanded="{{ request()->is('applicant/profile*') || request()->is('applicant/profile-setting*') ? 'true' : 'false' }}"
                    aria-controls="applicationSubmenu">
                        <div class="text-start py-1 d-flex align-items-center">
                            <i class="fi fi-rr-user mx-1"></i>
                            <h6 class="mb-0">User Profile</h6>
                            <i class="fi fi-rr-angle-small-down ms-auto me-3"></i>
                        </div>
                    </a>
                    <div class="collapse ps-4 {{ request()->is('applicant/profile*') || request()->is('applicant/profile-setting*') ? 'show' : '' }}" id="applicationSubmenu">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ active(url('/applicant/profile')) }}" href="{{ url('/applicant/profile') }}">
                                    <i class="fi fi-rr-user me-1"></i>
                                    <span class="nav_text">Profile & Proposal</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ active(url('applicant/profile-setting')) }}" href="{{ url('applicant/profile-setting') }}">
                                    <i class="fi fi-rr-settings me-1"></i>
                                    <span class="nav_text">Profile Settings</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li> --}}

                <li class="nav-item">
                    <a class="nav-link rounded expanded_head {{ request()->is('applicant*') ? '' : '' }}" data-bs-toggle="collapse" href="#" role="button" aria-expanded="false" aria-controls="researchSupervisor">
                        <div class="text-start d-flex align-items-center">
                            <img class="img-responsive" src="{{ asset('/web/images/ra-square-logo-blue.png') }}" alt="Logo">
                            {{-- <i class="fi fi-rr-user-trust mx-1"></i> --}}
                            <h6 class="mb-0">Research Supervisor</h6>
                            {{-- <i class="fi fi-rr-angle-small-down ms-auto me-3"></i> --}}
                        </div>
                    </a>
                    <div class="collapse ps-3 show" id="researchSupervisor">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ active(url('/applicant/find-supervisor')) }}" href="{{url('/applicant/find-supervisor')}}">
                                    <i class="fi fi-rr-member-search mx-1"></i>
                                    <span class="nav_text">Find a Supervisor</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ active(url('/applicant/supervisor-invitations')) }}" href="{{url('/applicant/supervisor-invitations')}}">
                                    <i class="fi fi-rr-subscription-user mx-1"></i> 
                                    <span class="nav_text">
                                        My Invitations
                                        @if($supervisorInvites > 0)
                                            <div class="counter_bdg">{{ $supervisorInvites }}</div>
                                        @endif
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link rounded expanded_head {{ request()->is('applicant*') ? '' : '' }}" data-bs-toggle="collapse" href="#" role="button" aria-expanded="false" aria-controls="researchProjet">
                        <div class="text-start d-flex align-items-center">
                            <img class="img-responsive" src="{{ asset('/web/images/ra-square-logo-blue.png') }}" alt="Logo">
                            {{-- <i class="fi fi-rr-master-plan mx-1"></i> --}}
                            <h6 class="mb-0">Research Projects</h6>
                            {{-- <i class="fi fi-rr-angle-small-down ms-auto me-3"></i> --}}
                        </div>
                    </a>
                    <div class="collapse ps-3 show" id="researchProjet">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ active(url('/applicant/find-a-project')) }}" href="{{url('/applicant/find-a-project')}}">
                                    <i class="fi fi-rr-master-plan mx-1"></i>
                                    <span class="nav_text">Find a Project</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ active(url('applicant/project-invitations')) }}" href="{{ url('applicant/project-invitations')}}">
                                    <i class="fi fi-rr-subscription-user mx-1"></i>
                                    <span class="nav_text">
                                        My Invitations
                                        @if($projectInvites > 0)
                                            <div class="counter_bdg">{{$projectInvites}}</div>
                                        @endif
                                    </span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ active(url('applicant/save-advert-list')) }}" href="{{ url('applicant/save-advert-list')}}">
                                    <i class="fi fi-rr-heart mx-1"></i>
                                    <span class="nav_text">
                                        Saved Adverts
                                        @if($savedAdverts > 0)
                                            <div class="counter_bdg">{{$savedAdverts}}</div>
                                        @endif
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link rounded expanded_head {{ request()->is('application*') ? '' : '' }}" data-bs-toggle="collapse" href="#" role="button" aria-expanded="false" aria-controls="researchCafe">
                        <div class="text-start d-flex align-items-center">
                            <img class="img-responsive" src="{{ asset('/web/images/ra-square-logo-blue.png') }}" alt="Logo">
                            {{-- <i class="fi fi-rr-mug-hot mx-1"></i> --}}
                            <h6 class="mb-0">Research Café</h6>
                            {{-- <i class="fi fi-rr-angle-small-down ms-auto me-3"></i> --}}
                        </div>
                    </a>
                    <div class="collapse ps-3 show" id="researchCafe">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ active(url('application/create')) }}" href="javascript:void()">
                                    <i class="fi fi-rr-people-network-partner mx-1"></i>
                                    <span class="nav_text">Consult a Mentor<span class="com_soon">Coming soon</span></span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ active(url('application')) }}" href="javascript:void()">
                                    <i class="fi fi-rr-reservation-table mx-1"></i>
                                    <span class="nav_text">Book a Service<span class="com_soon">Coming soon</span></span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ active(url('application')) }}" href="javascript:void()">
                                    <i class="fi fi-rr-calendar-image mx-1"></i>
                                    <span class="nav_text">Events & Workshop<span class="com_soon">Coming soon</span></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

            </ul>
        </div>
    </div>
</nav>

<script type="text/javascript">

    $(function() {
        // Run this after the DOM is fully ready
        $('.nav-item').each(function() {
            // Check only inside this nav-item
            if ($(this).find('.counter_bdg').length > 0) {
                $(this).find('.nav-link').addClass('has_counter');
            } else {
                $(this).find('.nav-link').removeClass('has_counter');
            }
        });
    });

    $(".show-hide-sidebar").click(function(){
        $(".sidebar-wrapper").toggle();
        $(".main-content").toggleClass('main_side_out');
        $(".sidebar-wrapper").toggleClass('nav_side_out');
    });
</script>
