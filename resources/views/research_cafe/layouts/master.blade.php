<!DOCTYPE html>
<html lang="en">
    @include('research_cafe.layouts.top')
    <body>
        @include('research_cafe.layouts.header')
        <section class="section blur_profile">
            <div class="container">
                @yield('content')
            </div>
        </section>
        @include('research_cafe.layouts.footer')
        @include('research_cafe.layouts.bottom')
        @include('research_cafe.layouts.sidebar_modal')
        @include('research_cafe.layouts.modal')
        @include('research_cafe.layouts.dark_modal')
    </body>
</html>