<div class="item @if($notification->read_at == null) unread @endif">
    <div class="left">
        <i class="fi fi-rr-bell"></i>
    </div>
    <div class="right">
        @php
            $proposal = \DB::table('proposal')->where('id',$notification['data']['proposal']['proposal_id'])->first();
        @endphp
        <div class="bold_text">
            
            @if($notification['data']['action_type'] =='Hold')
                Your application status is changed to Hold.
            @endif
            @if($notification['data']['action_type'] =='Pause')
                Your proposal needs further work.
            @endif
            @if($notification['data']['action_type'] =='Interested')
                <a href="{{url('applicant/my-application')}}" onclick="markAsRead('{{$notification->id}}');" style="color:#272727;">
                    Expression of Interest in Supervising.
                </a>
            @endif
            @if($notification['data']['action_type'] =='Terminate')
                Your application has been withdrawn.
            @endif
            @if($notification['data']['action_type'] =='Rejected')
                Your application has been rejected.
            @endif
            <br>
            <a href="{{url('applicant/my-application')}}" onclick="markAsRead('{{$notification->id}}');">
                @if($notification['data']['action_type'] =='Hold')
                    Action required: Additional info/documents needed.
                @endif
                @if($notification['data']['action_type'] =='Pause')
                    Please check 'My Application' for reason.
                @endif
                @if($notification['data']['action_type'] =='Interested')
                    {{$notification['data']['addedBy']['first_name']}} {{$notification['data']['addedBy']['last_name']}}
                @endif
                @if($notification['data']['action_type'] =='Terminate')
                    Please check 'My Application' for reason.
                @endif
                @if($notification['data']['action_type'] =='Rejected')
                    Please check 'My Application' for reason.
                @endif
            </a>
        </div>

        @if($notification['data']['action_type'] =='Pause')
            Apply ref: {{$notification['data']['proposal']['student_apply_ref']}}
        @endif
        @if($notification['data']['action_type'] =='Interested')
            {{ $notification['data']['addedBy']['university']['name'] }}
            <br>
            Apply ref: {{$notification['data']['proposal']['student_apply_ref']}}
        @endif
        @if($notification['data']['action_type'] =='Terminate')
            Apply ref: {{$notification['data']['proposal']['student_apply_ref']}}
        @endif
        @if($notification['data']['action_type'] =='Rejected')
            Apply ref: {{$notification['data']['proposal']['student_apply_ref'] ?? ""}}
        @endif
        
        <span class="light_text" data-tooltip="Created at">
            <span class="mx-1">&bull;</span>
            {{ date('d M Y',strtotime($notification->created_at)) }}, {{ date('H:i A',strtotime($notification->created_at)) }}
        </span>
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
