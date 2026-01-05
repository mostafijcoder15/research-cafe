<!-- javascript -->
<script src="{{asset('web/js/bootstrap.bundle.min.js')}}"></script>

<script src="{{ asset('css/jquery.min.js') }}"></script>

<!-- SLIDER -->
<script src="{{asset('web/js/tiny-slider.js')}}"></script>
<!-- Parallax -->
<script src="{{asset('web/js/parallax.js')}}"></script>
<!-- Icons -->
<script src="{{asset('web/js/feather.min.js')}}"></script>
<!-- Main Js -->
<script src="{{asset('web/js/plugins.init.js')}}"></script><!--Note: All init js like tiny slider, counter, countdown, maintenance, lightbox, gallery, swiper slider, aos animation etc.-->
<script src="{{ asset('css/flatpickr/dist/flatpickr.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{asset('web/js/app.js')}}"></script><!--Note: All important javascript like page loader, menu, sticky menu, menu-toggler, one page menu etc. -->
<script>
    document.querySelectorAll('.tagline .dropdown-toggle').forEach(function(drop){
        drop.removeAttribute('data-bs-toggle');
    });
</script> 

<script>
    
    $(document).ready(function () {

        $(".dob").flatpickr({
            dateFormat: 'd-m-Y',
        });

        $(".edit_email_box").hide();
        $(".edit_email").click(function () {
            $(".edit_email_box").slideToggle(300);
        });
        $(".edit_email_box_close").click(function () {
            $(".edit_email_box").slideUp(300);
        });

        $(".edit_institute_box").hide();
        $(".edit_institute").click(function () {
            $(".institute_box").slideToggle(300);
            $(".edit_institute_box").slideToggle(300);
        });
        $(".edit_institute_box_close").click(function () {
            $(".edit_institute_box").slideUp(300);
            $(".institute_box").slideToggle(300);
        });

        $(".edit_personal_box").hide();
        $(".edit_personal").click(function () {
            $(".personal_box").slideToggle(300);
            $(".edit_personal_box").slideToggle(300);
        });
        $(".edit_personal_box_close").click(function () {
            $(".edit_personal_box").slideUp(300);
            $(".personal_box").slideToggle(300);
        });

        $(".my_profile_toggle_part").hide();

        $(".my_profile_toggle").click(function () {
            const $panel = $(".my_profile_toggle_part");
            const $btn = $(this);

            $panel.slideToggle(300, function () {
                // after animation completes
                if ($panel.is(":visible")) {
                    $btn.addClass("current");
                    $(".blur_profile").addClass("blur_active");
                } else {
                    $btn.removeClass("current");
                    $(".blur_profile").removeClass("blur_active");
                }
            });
        });

        $(".my_profile_toggle_close").click(function () {
            $(".my_profile_toggle_part").slideUp(300);
            $(".my_profile_toggle").removeClass("current");
            $(".blur_profile").removeClass("blur_active");
        });
    });

    // $(document).ready(function () {
    //     $(".my_profile_toggle_part").hide();
    //     $(".my_profile_toggle").click(function () {
    //         $(".my_profile_toggle_part").slideToggle(300);
    //         // Toggle blur class on body
    //         $(".blur_profile").toggleClass("blur_active");
    //     });
    //     $(".my_profile_toggle_close").click(function () {
    //         $(".my_profile_toggle_part").slideUp(300);
    //         $(".blur_profile").removeClass("blur_active");
    //     });
    // });
</script>

{{-- For Custom Tooltip --}}
<script>
    let tooltip;

    document.addEventListener('mouseover', function (e) {
        const target = e.target.closest('[data-tooltip]');
        if (!target || tooltip) return;

        const text = target.getAttribute('data-tooltip');
        if (!text) return;

        tooltip = document.createElement('div');
        tooltip.className = 'tooltip-popup';

        const position = target.getAttribute('data-tooltip-position');
        if (position === 'bottom') {
            tooltip.classList.add('bottom');
        }

        tooltip.textContent = text;
        document.body.appendChild(tooltip);

        // Wait for tooltip to be in DOM
        requestAnimationFrame(() => {
            const rect = target.getBoundingClientRect();

            if (position === 'bottom') {
                tooltip.style.top = `${rect.bottom + 8}px`;
            } else {
                tooltip.style.top = `${rect.top - tooltip.offsetHeight - 8}px`;
            }

            tooltip.style.left = `${rect.left + rect.width / 2 - tooltip.offsetWidth / 2}px`;
            tooltip.classList.add('show');
        });
    });

    document.addEventListener('mouseout', function (e) {
        if (tooltip) {
            tooltip.remove();
            tooltip = null;
        }
    });
</script>

@stack('js')