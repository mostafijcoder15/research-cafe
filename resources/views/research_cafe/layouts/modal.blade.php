<style>
/* .modal{
    height: calc(100% - 78px);
} */
.modal.show .modal-dialog {
    max-width: 540px;
    display: flex;
    align-items: center;
    min-height: calc(100% - 3.5rem);
}
.modal-content {
    background-color: transparent;
    border-radius: 12px;
}
.modal-header {
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    display: block;
    background: linear-gradient(90deg, #1e1b3a 0%, #2d2a60 50%, #3a3580 100%);
    padding: 20px 24px 18px;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    position: relative;
    overflow: hidden;
}
.modal-header::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(circle, rgba(91,91,214,0.28) 1px, transparent 1px);
    background-size: 22px 22px;
    mask-image: radial-gradient(ellipse 80% 100% at 50% 50%, black 30%, transparent 100%);
    pointer-events: none;
}
.modal-eye_brow {
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1.4px;
    color: rgba(255, 255, 255, .55);
    display: flex;
    align-items: center;
    gap: 8px;
    /* margin-bottom: 6px; */
}
.modal-eye_brow::before {
    /* content: '';
    width: 16px;
    height: 1.5px;
    background: var(--accent);
    display: block; */
}
.modal-title{
    font-size: 15px;
    font-weight: 800;
    color: #fff;
    line-height: 1.35;
    max-width: 380px;
}
.modal-header .btn-close {
    border-radius: 50%;
    color: #50519e;
    z-index: 1;
    flex-shrink: 0;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .1);
    border: 1px solid rgba(255, 255, 255, .18);
    color: rgba(255, 255, 255, .75);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .15s, color .15s;
    margin-top: 2px;
    padding: 0;
    margin: 0;
    color: #fff;
}
.modal-header .btn-close .fi {
    font-size: 10px;
}
.modal-body{
    background: #ffffff;
    border-bottom-left-radius: 12px;
    border-bottom-right-radius: 12px;
    padding: 0;
}

.modal-body .body-inner{
    padding: 16px 24px 20px;
}
.modal-footer-rc {
    padding: 16px 24px 20px;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
.modal-footer-rc .modal-footer-actions {
    display: flex;
    gap: 8px;
}
.modal-footer-rc .btn-modal-rc {
    font-size: 0.825rem;
    font-weight: 500;
    color: #fff;
    background: #372580;
    border: none;
    border-radius: 8px;
    padding: 8px 20px;
    cursor: pointer;
    transition: background .15s;
    font-family: "Inter", sans-serif;
    letter-spacing: .2px;
}
.modal-footer-rc .btn-modal-rc:hover {
    background: #503d9d;
}
.modal-footer-rc .btn-rc-light .fi {
    top: 1.5px;
    position: relative;
    margin-right: 6px;
    font-size: 12px;
}

.body-inner .text-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .8px;
    color: var(--text-muted);
    margin-bottom: 4px;
}
.body-inner .text-value {
    font-size: 13px;
    font-weight: 500;
    color: var(--navy);
    line-height: 1.35;
}


.info-modal .modal-header{
    background: #fff;
}
.info-modal .modal-header .modal-title{
    color: currentColor;
    line-height: inherit;
}
.info-modal .modal-header .btn-close{
    color: rgb(22 23 25);
    border: 1px solid #9e9da5;
    line-height: 28px;
    display: block;
}
.info-modal.show .modal-dialog {
    max-width: 800px;
}
.info-modal.show .modal-dialog .modal-content .btn-close {
    z-index: 1;
    flex-shrink: 0;
    width: 28px;
    height: 28px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .15s, color .15s;
    margin-top: 2px;
    padding: 0;
    margin: 0;
    position: absolute;
    color: rgb(22 23 25);
    right: 0.5rem;
    top: 0.5rem;
}
.info-modal.show .modal-dialog .modal-content .btn-close .fi {
    font-size: 10px;
}
.info-modal.show .modal-dialog .modal-content .btn-close .fi:before {
    display: none;
}
.info-modal.show .modal-dialog .modal-content .modal-body {
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
}

#modal_page.consultancy-terms-modal .modal-dialog {
    max-width: 60rem;
}
html {
    scrollbar-gutter: stable;
}
body.modal-open {
    padding-right: 0 !important;
}
.modal-lg, .modal-xl {
    max-width: 540px;
}
</style>

@if(Request::is([
    'consultant/workshop/create',
    'consultant/course/create'
]))
<div class="modal fade info-modal" id="modal_page" aria-hidden="true" aria-labelledby="exampleModalLabel" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
              <i class="fi fi-rr-cross"></i>
          </button>
          <div class="modal-body">
            <div class="body-inner"></div>
          </div>
      </div>
  </div>
</div>
@else
<div class="modal fade" id="modal_page" aria-hidden="true" aria-labelledby="exampleModalLabel" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
          <div class="modal-header">
            <div class="row">
              <div class="col-md-11">
                <div class="modal-eye_brow light_text"></div>
                <h6 class="modal-title" id="exampleModalLabel"></h6>
              </div>
              <div class="col-md-1 text-end">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                  <i class="fi fi-rr-cross"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="modal-body">
            <div class="body-inner"></div>
          </div>
      </div>
  </div>
</div>
@endif

<script>  

(function () {
    const modalEl = document.getElementById('modal_page');
    if (!modalEl) return;

    // const modalDialog = modalEl.querySelector('.modal-dialog');
    // if (!modalDialog) return;

    const target = modalEl.querySelector('.modal-body');
    if (!target) return;

    const observer = new MutationObserver(function (mutations) {
        for (const m of mutations) {
            if (m.addedNodes.length) {
                const has = modalEl.querySelector('.cust_app_summary_modal_inner') !== null;

                if (has) {
                    modalEl.classList.add('cust_app_summary_modal');

                    // Switch size: remove modal-lg, add modal-md
                    // modalDialog.classList.remove('modal-lg');
                    // modalDialog.classList.add('modal-md');
                } else {
                    modalEl.classList.remove('cust_app_summary_modal');

                    // Reset size back to modal-lg
                    // modalDialog.classList.remove('modal-md');
                    // modalDialog.classList.add('modal-lg');
                }

                break;
            }
        }
    });

    observer.observe(target, { childList: true, subtree: true });

    // Clean up when modal hidden
    $(modalEl).on('hidden.bs.modal', function () {
        modalEl.classList.remove('cust_app_summary_modal');

        // Reset size
        // modalDialog.classList.remove('modal-md');
        // modalDialog.classList.add('modal-lg');
    });
})();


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
   
    $('#modal_page').on('submit', '.ajax-form', function(event){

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

            $('#modal_page').modal('hide');

          }else window.location.reload();

        });

        });
    // $(document).on('click', '.open_modal_page', function(){ 
    //     let url=$(this).data('url');  
    //     let title=$(this).data('title'); 
    //     if(!title) title='Modal Form'; 
    //     $('.modal-title').html(title); 
    //     //$('#modal_page').modal({show:true});
    //     let eye_brow = $(this).data('eye_brow'); 
    //     if(!eye_brow) eye_brow = ''; 
    //     $('.modal-eye_brow').html(eye_brow);

    //     let open_modal = new bootstrap.Modal('#modal_page', {
    //       keyboard: false
    //     });

    //     open_modal.show(); 
    //     $('.site-header').css({
    //       'z-index': '1'
    //     });
    //     $('.modal-body').load(url, null, function(){ 
    //       $('.tooltips').tooltip();
    //     });
    //     $('#modal_page').off('hidden.bs.modal').on('hidden.bs.modal', function () {
    //         $('.site-header').css({
    //             'z-index': ''
    //         });
    //     });

    // }); 

    $(document).on('click', '.open_modal_page', function(){ 

        let url = $(this).data('url');  
        let title = $(this).data('title'); 

        if(!title) title = 'Modal Form'; 

        $('.modal-title').html(title); 

        let eye_brow = $(this).data('eye_brow');  

        if(!eye_brow) eye_brow = ''; 

        $('.modal-eye_brow').html(eye_brow);


        // Get custom modal class
        let modalClass = $(this).data('modal-class');

        // Remove previously added custom classes
        $('#modal_page').removeClass('consultancy-modal');

        // Add custom class if provided
        if(modalClass) {
            $('#modal_page').addClass(modalClass);
        }


        let open_modal = new bootstrap.Modal('#modal_page', {
            keyboard: false
        });

        open_modal.show(); 

        $('.site-header').css({
            'z-index': '1'
        });

        $('.modal-body').load(url, null, function(){ 
            $('.tooltips').tooltip();
        });

        $('#modal_page').off('hidden.bs.modal').on('hidden.bs.modal', function () {

            $('.site-header').css({
                'z-index': ''
            });

            // Remove custom class when modal closes
            $('#modal_page').removeClass(modalClass);
        });

    });
   
  $('.tooltips').tooltip();

  $('#modal_page').on('show.bs.modal', function(e){
      $('.modal-body').html("<h1 class='text-center mt-3'><i class='fa fa-refresh fa-spin fa-2x'></i></h1>");
  });

  $('#modal_page').on('hidden.bs.modal', function (e){
      $('.modal-body').empty();
  });

 

});
//End of jquery
</script>
 