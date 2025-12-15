<div class="item @if($notification->read_at == null) unread @endif">
    <div class="left">
        @if(!empty($notification['data']['project']))
            <i class="fi fi-rr-master-plan"></i>
        @else
            <i class="fi fi-rr-subscription-user"></i>
        @endif
    </div>
    <div class="right">
        <div class="bold_text">
            You have a new invite from
            <br>
            @if(!empty($notification['data']['project']))
                <a href="{{url('applicant/project-invitations')}}" onclick="markAdminAsRead('{{$notification->id}}');">
                    {{$notification['data']['supervisor']['first_name']}} {{$notification['data']['supervisor']['last_name']}}
                </a>
            @else
                <a href="{{url('applicant/supervisor-invitations')}}" onclick="markAdminAsRead('{{$notification->id}}');">
                    {{$notification['data']['supervisor']['first_name']}} {{$notification['data']['supervisor']['last_name']}}
                </a>
            @endif
        </div>
        @php
            $department_id =$notification['data']['supervisor']['department_id'];
            $department = \DB::table('departments')->where(
                'id',$department_id
            )->first();

            $university_id =$notification['data']['supervisor']['university_id'];
            $university = \DB::table('universities')->where(
                'id',$university_id
            )->first();

            if($university){
                $country = \DB::table('countries')->where(
                        'id',$university->country_id
                    )->first();
            }else{
                $country = null;
            }
        @endphp

        @if($university)
            <span>{{ $university->name }}</span>
        @endif
        @if($country)
            <span>, {{ $country->name }}</span>
        @endif
        @if(!empty($notification['data']['project']))
            <div class="my-1">
                <span class="simpl_bdg me-1">Project</span><br>
                @php
                    $createdAt = \Carbon\Carbon::parse($notification['data']['project']['created_at']);
                    $projectId = $notification['data']['project']['id'];
                    $finalId = $createdAt->format('ym') . $projectId;
                @endphp
                <a href="{{ route('project-view', ['id' => $finalId]) }}">{{$notification['data']['project']['project_title']}} </a>
            </div>
        @endif

        <div class="light_text">
            {{-- <span class="mx-1">&bull;</span> --}}
            {{ date('d M Y',strtotime($notification->created_at)) }}, {{ date('H:i A',strtotime($notification->created_at)) }}
        </div>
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
