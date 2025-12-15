<div class="item @if($notification->read_at == null) unread @endif">
    <div class="left">
        <i class="fi fi-rr-file-pdf"></i>
    </div>
    <div class="right">
        <div class="bold_text">
            Your proposal has been sent to
            <br>
            <a href="{{url('applicant/my-application')}}" onclick="markAdminAsRead('{{$notification->id}}');">
                {{$notification['data']['teacher']['first_name']}} {{$notification['data']['teacher']['last_name']}}
            </a>
        </div>
        @php
            $department_id =$notification['data']['teacher']['department_id'];
            $department = \DB::table('departments')->where(
                'id',$department_id
            )->first();

            $university_id =$notification['data']['teacher']['university_id'];
            $university = \DB::table('universities')->where(
                'id',$university_id
            )->first();

            $country = \DB::table('countries')->where(
                'id',$university->country_id
            )->first();
        @endphp

        @if($university)
        <span>{{ $university->name }}</span>
        @if($country), @endif
        @endif
        @if($country)
        <span>{{ $country->name }}</span>
        @endif
        <span class="light_text" data-tooltip="Created at">
            <span class="mx-1">&bull;</span>
            {{ date('d M Y',strtotime($notification->created_at)) }}, {{ date('H:i A',strtotime($notification->created_at)) }}
        </span>
        <br>
        Apply ref: {{$notification['data']['student_proposal']['student_apply_ref']}}
        @if($notification->read_at == null) <div class="blink"></div> @endif
    </div>
</div>

<script type="text/javascript">
    function markAsRead(id) {
         $.post('{{url('')}}/applicant/notification/mark-as-read', {'_token': '{{ csrf_token() }}','id': id}, function (data) {
            data.success ? (window.location.href = targetHref) : false;
        }, 'json');

        return false;
    }
</script>
