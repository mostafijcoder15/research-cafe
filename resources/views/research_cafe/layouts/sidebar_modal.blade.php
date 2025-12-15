<style>
  .offcanvas.offcanvas-end {
      width: 450px;
  }
  .offcanvas.offcanvas-end .sidebar-modal-body {
      overflow-y: auto;
  }
</style>

<div class="offcanvas offcanvas-end bg-white shadow" tabindex="-1" id="offcanvasRightSmall" aria-labelledby="offcanvasRightLabelModal">
  <div class="offcanvas-header border-bottom">
    <div class="head_left">
      <h5 class="sidebar-title" id="offcanvasRightLabelModal"></h5>
      <div class="sidebar-sub_title light_text"></div>
    </div>
    <div class="head_right">
      <button type="button" class="btn-close d-flex align-items-center text-dark" data-bs-dismiss="offcanvas" aria-label="Close"><i class="uil uil-times fs-4"></i></button>
    </div>
  </div>

  <div class="sidebar-modal-body"></div> 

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
 

 
<script>  

// $(".click_450").click(function(){
//   $(".offcanvas-end").addClass("pop_450");
// });




//Start of jquery
function wait_me(selector, config=null){

  if(config){

    selector.waitMe(config);

  }else{

    selector.waitMe({
      effect: 'facebook',
      //color: '#000',
      text: 'Please! Wait ...'
    });

  }

}

$(function(){   
   
  $('#offcanvasRightSmall').on('submit', '.ajax-form', function(event){ 

    event.preventDefault();
    ajax_form(this, function(form){

      var replace_content=$(form).find('input[name=replace_content]').val();

      if(replace_content){

        url=$(form).find("input[name='replace_content']").data('replace');

        $(replace_content).waitMe({
          effect: 'facebook',
          text: 'Please! Wait ...'
        });
                      
        $(replace_content).load(url, null, function(){ 
          $(replace_content).waitMe('hide'); 
        }); 
        
        var offcanvasInstance = bootstrap.Offcanvas.getInstance(document.getElementById('offcanvasRightSmall'));
        if (offcanvasInstance) {
          offcanvasInstance.hide();
        }

      }else window.location.reload();

    }); 
  }); 

  let open_offcanvas = null; // Declare globally to reuse

  $(document).on('click', '.open_modal_page', function () {
      const url = $(this).data('url');  
      const title = $(this).data('title') || 'Modal Form'; 
      const sub_title = $(this).data('sub_title') || ''; 

      $('.sidebar-title').html(title); 
      $('.sidebar-sub_title').html(sub_title);

      const offcanvasEl = document.getElementById('offcanvasRightSmall');

      // Hide any open offcanvas before creating a new one
      if (open_offcanvas) {
          open_offcanvas.hide();
      }

      // Bootstrap doesn't destroy previous instances automatically, so reuse or recreate
      open_offcanvas = new bootstrap.Offcanvas(offcanvasEl);

      // Ensure any backdrop is removed to avoid stacking
      $('.offcanvas-backdrop').remove();

      // Load the content and show the offcanvas
      $('.sidebar-modal-body').load(url, null, function () {
          $('.tooltips').tooltip();
          open_offcanvas.show();
      });
  });

     

  // $(document).on('click', '.open_sidebar_modal_page', function(){ 

  //     let url = $(this).data('url');  
  //     let title = $(this).data('title'); 
  //     let sub_title = $(this).data('sub_title'); 
  //     if(!title) title = 'Modal Form'; 
  //     if(!sub_title) sub_title = ''; 
  //     $('.sidebar-title').html(title); 
  //     $('.sidebar-sub_title').html(sub_title);

  //     let open_offcanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasRightSmall'));
  //     open_offcanvas.show(); 

  //     $('.sidebar-modal-body').load(url, null, function(){ 
  //         $('.tooltips').tooltip();
  //     });
  // });

   
  $('.tooltips').tooltip();

  // $('#offcanvasRightSmall').on('show.bs.offcanvas', function(e){
  //   $('.sidebar-modal-body').html("<h2 class='text-center mt-3'><i class='fa fa-refresh fa-spin fa-1x'></i></h2>");
  // });

  $('#offcanvasRightSmall').on('hidden.bs.offcanvas', function (e){
    $('.sidebar-modal-body').empty();
  });

 

});
//End of jquery
</script>
 