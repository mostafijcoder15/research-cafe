@extends('modal_pages.base')
@section('main')
<form class="edit_meeting_link_form" action="{{ route('admin.ajax-post', ['name' => 'update_meeting_link']) }}" method="POST">
    {{ csrf_field() }}
    <input type="hidden" name="id" value="{{ $event->id }}">
    <div class="body-inner">
        <div class="row">
            <div class="col-12 form-group mb-3">
                <label class="form-label">Meeting Link <span class="req">*</span></label>
                <input
                    type="url"
                    class="form-control"
                    name="venue_session_link"
                    value="{{ $event->venue_session_link }}"
                    placeholder="https://meet.example.com/your-event-link"
                    required
                    autocomplete="off">
            </div>
        </div>
    </div>
    <div class="modal-footer-rc">
        <div class="modal-footer-actions"></div>
        <button type="submit" class="btn-modal-rc"><i class="fi fi-rr-disk"></i> Update</button>
    </div>
</form>

<script>
    $(function () {
        $('.edit_meeting_link_form').off('submit.meetingLink').on('submit.meetingLink', function (event) {
            event.preventDefault();
            var self = $(this);
            ajax_form(self, function () {
                $('#modal_page').modal('hide');
                window.location.reload();
            });
        });
    });
</script>
@endsection
