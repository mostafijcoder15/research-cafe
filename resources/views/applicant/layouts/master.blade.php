<!DOCTYPE html>
<html lang="en">
    @include('applicant.layouts.top')
    <body>
        @include('applicant.layouts.header')
        @include('applicant.layouts.left_menu')
        <div class="main-content">
            @yield('content')
            @include('applicant.layouts.footer')
        </div>
        @include('applicant.layouts.bottom')
        @include('applicant.layouts.modal')
        @include('applicant.layouts.sidebar_modal')
    </body>
</html>