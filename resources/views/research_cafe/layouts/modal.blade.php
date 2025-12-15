<style>
  .modal-header{
    color: #fff;
    background: #141639;
  }
  .modal-title{
    font-weight: 400;
    font-size: 1.1rem !important;
    letter-spacing: 0.016rem;
  }
  .modal-body{
    background: #afaad678;
  }
  .modal-header .btn-close {
    margin: -.5rem 0rem -.5rem auto;
    background: #afaad652;
    color: #f5650c;
    opacity: 1;
  }
  .modal-body .radius_tbl_box .line_tbl thead tr th{
    padding: 0.5rem 0.5rem 0.25rem !important;
  }

  .modal-content{
    background-color: #e5e4f291;
    border-radius: 1rem;
  }
  .modal-header {
    color: #372580;
    background: #fff;
    border-top-left-radius: 1rem;
    border-top-right-radius: 1rem;
  }
  .modal-body{
    background: transparent;
  }
  .modal-header .btn-close {
    border-radius: 50%;
    color: #50519e;
  }
  .modal_back_box {
    background: #fff;
    padding: 16px;
    border-radius: 1rem;
  }
  .modal{
    height: calc(100% - 78px);
  }
  /* .modal.modal-static .modal-dialog {
    transform: scale(1.02); 
  } */
</style>

<div class="modal fade" id="modal_page" aria-hidden="true" aria-labelledby="exampleModalLabel" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
          <div class="modal-header">
              <h6 class="modal-title" id="exampleModalLabel"></h6>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                <i class="fi fi-rr-cross"></i>
              </button>
          </div>
          <div class="modal-body"></div>
      </div>
  </div>
</div>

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
    $(document).on('click', '.open_modal_page_center', function(){ 
        let url=$(this).data('url');  
        let title=$(this).data('title'); 
        if(!title) title='Modal Form'; 
        $('.modal-title').html(title); 
        //$('#modal_page').modal({show:true});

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
 