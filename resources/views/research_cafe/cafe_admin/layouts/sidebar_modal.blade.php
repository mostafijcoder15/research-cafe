<style>
  .offcanvas.offcanvas-end {
      width: 450px;
  }
  /* .offcanvas.offcanvas-end .sidebar-modal-body {
      overflow-y: auto;
  } */
  .offcanvas-body .gray-box {
        align-items: center;
        justify-content: space-between;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 10px 14px;
        position: relative;
    }
  .offcanvas-body .text-label {
      font-size: 10px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .9px;
      color: var(--text-muted);
      margin-bottom: 4px;
  }
  .offcanvas-body .text-value {
      font-size: 13px;
      font-weight: 600;
      color: var(--navy);
      line-height: 1.35;
  }
</style>

<!-- Offcanvas Start -->
<div class="offcanvas offcanvas-end bg-white shadow" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
  <div class="offcanvas-header border-bottom">
    <div class="head_left">
      <h5 class="sidebar-title" id="offcanvasRightLabelModal"></h5>
      <div class="sidebar-sub_title light_text"></div>
    </div>
    <div class="head_right">
      <button type="button" class="btn-close d-flex align-items-center text-dark" data-bs-dismiss="offcanvas" aria-label="Close"><i class="uil uil-times fs-4"></i></button>
    </div>
  </div>
  <div class="offcanvas-body">
    
  </div>

  <div class="offcanvas-footer p-4 border-top text-center d-none">
    <ul class="list-unstyled social-icon social mb-0">
      <li class="list-inline-item mb-0"><a href="https://1.envato.market/4n73n" target="_blank" class="rounded"><i class="uil uil-shopping-cart align-middle" title="Buy Now"></i></a></li>
      <li class="list-inline-item mb-0"><a href="https://dribbble.com/shreethemes" target="_blank" class="rounded"><i class="uil uil-dribbble align-middle" title="dribbble"></i></a></li>
      <li class="list-inline-item mb-0"><a href="https://www.facebook.com/shreethemes" target="_blank" class="rounded"><i class="uil uil-facebook-f align-middle" title="facebook"></i></a></li>
      <li class="list-inline-item mb-0"><a href="https://www.instagram.com/shreethemes/" target="_blank" class="rounded"><i class="uil uil-instagram align-middle" title="instagram"></i></a></li>
      <li class="list-inline-item mb-0"><a href="https://twitter.com/shreethemes" target="_blank" class="rounded"><i class="uil uil-twitter align-middle" title="twitter"></i></a></li>
      <li class="list-inline-item mb-0"><a href="mailto:support@shreethemes.in" class="rounded"><i class="uil uil-envelope align-middle" title="email"></i></a></li>
      <li class="list-inline-item mb-0"><a href="https://shreethemes.in" target="_blank" class="rounded"><i class="uil uil-globe align-middle" title="website"></i></a></li>
    </ul><!--end icon-->
  </div>
</div>
<!-- Offcanvas End -->

<script>

$(function(){   

  let open_offcanvas = null; // Declare globally to reuse

  $(document).on('click', '.open_sidebar_modal', function () {
    const url = $(this).data('url');  
    const title = $(this).data('title') || 'Modal Form'; 
    const sub_title = $(this).data('sub_title') || ''; 

    $('.sidebar-title').html(title); 
    $('.sidebar-sub_title').html(sub_title);

    const offcanvasEl = document.getElementById('offcanvasRight');

    // Hide any open offcanvas before creating a new one
    if (open_offcanvas) {
      open_offcanvas.hide();
    }

    // Bootstrap doesn't destroy previous instances automatically, so reuse or recreate
    open_offcanvas = new bootstrap.Offcanvas(offcanvasEl);

    // Ensure any backdrop is removed to avoid stacking
    $('.offcanvas-backdrop').remove();

    // Load the content and show the offcanvas
    $('.offcanvas-body').load(url, null, function () {
      $('.tooltips').tooltip();
      open_offcanvas.show();
    });
  });

  $('.tooltips').tooltip();

  $('#offcanvasRight').on('hidden.bs.offcanvas', function (e){
    $('.offcanvas-body').empty();
  });

});

</script>
