<!DOCTYPE html>
<html lang="en">
    @include('applicant.research_cafe.layouts.top')
    <body>
        @include('applicant.research_cafe.layouts.header')
        <section class="section blur_profile">
            <div class="container">
                @yield('content')
            </div>
        </section>
        @include('applicant.research_cafe.layouts.footer')
        @include('applicant.research_cafe.layouts.bottom')
    </body>
</html>