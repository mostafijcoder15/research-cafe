@extends('applicant.sub_contents.base')
@section('main') 
@if($keywords)
    <div id="keywords_edit_list">
        <span class="light_text d-block">PhD opportunities tailored to your interests. To add or update your keywords, please click the Edit button.</span>
        <div class="keyword_box mb-3">
            <div class="left">
                <span class="light_text">Your Keywords: </span>
                <span class="bold_text">{{ $keywords ?? '' }}</span>
            </div>
            <div class="right">
                <button class="btn gen_btn_sm" id="edit_keywords">Edit</button>
            </div>
        </div>
    </div>
@endif
@if($research_projects->isNotEmpty())  
    <span class="light_text d-block mb-3">Latest PhD opportunities based on your interest.</span> 
    <div class="project_list scroll_bar">
        <div id="dashboard_active_project">
            @foreach($research_projects as $key => $row) 
            <div class="item">
                <div class="left">
                    {{$key+1}}
                </div>
                <div class="right">
                    <a href="{{route('project-view',['id'=>$row['created']->format('y') . $row['created']->format('m') . $row['projectIds']])}}" class="bold_text hov_clr">{{$row['title']}}</a>
                    <br>
                    <i class="fi fi-rr-calendar-days me-1" data-tooltip="Deadline"></i>
                    @if($row['deadline_type'] == 1)
                        {{$row['deadline_date']}}
                        @if($row['daysRemaining'] > 0)
                            (<span class="text-success">Expiring in {{ $row['daysRemaining'] }} days</span>) 
                        @elseif($row['daysRemaining'] == 0)
                            (<span class="text-warning">Today is the deadline!</span>)  
                        @endif
                    @else
                      @if($row['start_date'] && $row['start_date_type'] == 1)
                        {{$row['start_date']}}
                        <br>
                        Deadline : Year round  
                      @endif
                    @endif
                </div>
            </div>
            @endforeach  
        </div>
    </div>
@else
<div class="no_info_box">
    Please update your keywords above to view PhD opportunities aligned with your interests.
</div>
{{-- <div class="no_info_box">
    No opportunities found based on your keywords. Please update your keywords or check back later.
</div> --}}
@endif
@if($research_projects->isNotEmpty()) 
    <a href="{{ url('applicant/find-a-project')}}" class="all_adverts_btn pull-right">
        <i class="fi fi-rr-master-plan me-1"></i>
        Browse all Adverts
    </a> 
@endif

@endsection

<script>
    $(document).ready(function(){
        $('#edit_keywords').on('click', function(){
            $("#research_projects_keywords").removeClass('d-none');
            $("#keywords_edit_list").addClass('d-none');
        });
    });
</script>