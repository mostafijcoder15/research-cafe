<header id="topnav" class="defaultscroll sticky">
    <div class="container-fluid">
        <!-- Logo container-->
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-2 mt-2">
                    <a class="logo" href="">
                        <img src="{{ asset('/web/images/research_admission.png') }}" height="60" class="logo-light-mode" alt="">
                    </a>
                </div>
                <div class="col-md-6 mt-4">
                    <div id="navigation" >
                        <!-- Navigation Menu-->   
                        <ul class="navigation-menu" style="margin-top: 15px; margin-bottom: -14px; ">
                            <li><a href="{{ url('/applicant/dashboard') }}" class="sub-menu-item {{ active(url('/applicant/dashboard')) }}" style="margin-top: -2rem;">Home</a></li>
                            <li class="has-submenu parent-parent-menu-item">
                                <a href="" class="" style="margin-top: -2rem;">Prepare</a>
                            </li>
                            <li class="has-submenu parent-parent-menu-item">
                                <a href="" class="" style="margin-top: -2rem; width: 113%;">Apply</a> 
                                <span class="menu-arrow" style="border-color: white; margin-top: -30px;"></span>
                                <ul class="submenu megamenu" style="margin-top: 19px; border-radius: 0px 0px 6px 6px; border: 1px solid #463993;">
                                    <li>
                                        <ul>
                                            <li><a href="{{ url('/applicant/profile') }}" class="">Profile</a></li>
                                            <li><a href="{{ url('/applicant/application') }}" class="">Application</a></li>
                                            <li><a href="{{ url('/applicant/find-supervisor') }}" class="">Find a Supervisor </a></li>
                                            <li><a href="" class="">Find PhD Project <span  class="ms-2" style="background-color: #5197ff; color: white; border-radius: 20px; padding: 3px 8px; font-size: 11px;">Upcoming</span></a></li>
                                        </ul>
                                    </li>                              
                                </ul>
                            </li>
                            <!-- <li class="has-submenu parent-parent-menu-item">
                                <a href="{{ url('/applicant/application') }}" class="sub-menu-item" style="margin-top: -2rem;">Application</a>
                            </li> -->
                             <li class="has-submenu parent-parent-menu-item">
                                <a href="" class="" style="margin-top: -2rem;">Skill Develop</a>
                            </li> 

                            <!-- <li class="has-submenu parent-parent-menu-item">
                                <a href="{{ url('/applicant/profile') }}" class="sub-menu-item {{active(url('/applicant/profile'))}}" style="margin-top: -2rem;">Profile & Proposal</a>
                            </li> -->

                            <!-- <li class="has-submenu parent-parent-menu-item">
                                <a href="" class="" style="margin-top: -2rem; width: 113%;">Explore</a> 
                                <span class="menu-arrow" style="border-color: white; margin-top: -30px;"></span>
                                <ul class="submenu megamenu" style="margin-top: 19px; border-radius: 0px 0px 6px 6px; border: 1px solid #463993;">
                                    <li>
                                        <ul>
                                            <li><a href="{{ url('/applicant/find-supervisor') }}" class="">Find a Supervisor </a></li>
                                            <li><a href="" class="">Find PhD Project <span  class="ms-2" style="background-color: #5197ff; color: white; border-radius: 20px; padding: 3px 8px; font-size: 11px;">Upcoming</span></a></li>
                                        </ul>
                                    </li>                              
                                </ul>
                            </li> -->
                            
                            <!-- <li class="has-submenu parent-parent-menu-item">
                                <a href="" class="" style="margin-top: -2rem; width: 113%;">RA-Extra</a>
                                <span class="menu-arrow" style="margin-top: -30px;"></span>
                                <ul class="submenu megamenu" style="margin-top: 17px;">
                                    <li>
                                        <ul>
                                            <li><a href="" class="sub-menu-item">Guaranteed Offer <span class="ms-2" style="background-color: #5197ff; color: white; border-radius: 20px; padding: 3px 8px; font-size: 11px;">Upcoming</span></a></li>
                                        </ul>
                                    </li>                              
                                </ul>
                            </li> -->
                        </ul><!--end navigation menu-->
                    </div><!--end navigation-->
                </div>
                <div class="col-md-4">
                    <div class="mt-4 pt-1" style="display:flex; justify-content: end;">
                            <!-- <i class="fa fa-user me-2" style="color:black !important; font-size: 13px; height: 25px; padding: 3.5px 5.9px; border: 2px solid black; border-radius: 100%;"></i> -->
                                <p style="color: white; font-weight:600 !important; text-transform: capitalize;">Hello, {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                        <ul class="nav navbar-nav align-items-center ml-auto header_right ps-2">
                            <li class="nav-item dropdown dropdown-notification">
                                <div class="dropdown tooltips click_for_notification_list_popup" style="float: right; margin-top: 0px;" title="Notifications" id="notification_part">
                                <a href="javascript:void(0)">
                                    <i class="fa fa-bell btn1" style="padding: 8px 9px; font-size: 13px; margin-top: -2px;"></i>
                                    @if(count($unreadnotifications) > 0)
                                    <span style="position: absolute; background: #dc3545;border-radius: 50%; margin-left: -15px; margin-top: -8px; color: #fff; font-size: 8.5px;font-family: cursive; width: 15px; height: 15px; text-align-last: center;"><span style="top: 1px; position: relative;">{{ count($unreadnotifications) }}</span></span>
                                    @endif
                                </a>
                                </div>
                            </li>
                        </ul> 
                         <!-- <ul class="nav navbar-nav align-items-center ml-auto header_right ps-2">
                            <li class="nav-item dropdown dropdown-notification">
                                <div class="dropdown tooltips"  style="float: right; margin-top: 0px;" title="Setting">
                                    <span class="open_modal_page hand" data-url="{{route('modal-get',['name'=>'profile_setting'])}}" data-title="Profile Setting">
                                        <i class="fa fa-cog btn1" style="padding: 8px 9px; font-size: 13px; margin-top: -2px;"></i>
                                    </span>
                                </div>
                            </li>
                        </ul> -->
                        <ul class="nav navbar-nav align-items-center ml-auto header_right ps-2">
                            <li class="nav-item dropdown dropdown-notification">
                                <div class="dropdown tooltips"  style="float: right; margin-top: 0px;" title="Setting">
                                    <a href="{{ url('applicant/profile-setting') }}">
                                        <i class="fa fa-cog btn1" style="padding: 8px 9px; font-size: 13px; margin-top: -2px;"></i>
                                    </a>    
                                </div>
                            </li>
                        </ul>                           
                        
                        <ul class="nav navbar-nav align-items-center ml-auto header_right ps-2">
                            <li class="nav-item dropdown dropdown-notification">
                                <a href="{{ url('/applicant/std-logout') }}"
                                    onclick="event.preventDefault();
                                                    document.getElementById('logout-form').submit();">
                                    <i class="fa fa-sign-out btn1" style="padding: 8px 9px; font-size: 13px; margin-top: -2px;"></i>
                                </a>
                                <form id="logout-form" action="{{ url('/applicant/std-logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                    <!-- End Logo container-->
                </div>
                <div class="menu-extras">
                    <div class="menu-item">
                        <!-- Mobile menu toggle-->
                        <a class="navbar-toggle" id="isToggle" onclick="toggleMenu()">
                            <div class="lines">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </a>
                        <!-- End mobile menu toggle-->
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    @include('applicant.layouts.notification_list_popup')
</header>