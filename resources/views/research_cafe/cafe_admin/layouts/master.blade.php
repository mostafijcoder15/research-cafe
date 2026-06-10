<!DOCTYPE html>
<html lang="en">
    @include('research_cafe.cafe_admin.layouts.top')
    <body>
        @include('research_cafe.cafe_admin.layouts.header')
        <section class="section blur_profile">
            <div class="container">
                @yield('content')
            </div>
        </section>
        @include('research_cafe.cafe_admin.layouts.footer')
        @include('research_cafe.cafe_admin.layouts.bottom')
        @include('research_cafe.cafe_admin.layouts.sidebar_modal')
        @include('research_cafe.cafe_admin.layouts.modal')
    </body>
</html>