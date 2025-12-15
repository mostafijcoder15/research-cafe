@extends('applicant.sub_contents.base')
@section('main')
@if($teacher)
<div class="super_box">
    <div class="left">
        <div class="inner">
            <div class="left_inner">
                <div class="text_box">
                    {{ strtoupper(substr($teacher->first_name, 0, 1)) }}{{ strtoupper(substr($teacher->last_name, 0, 1)) }}
                </div>
            </div>
            <div class="right_inner">
                <span class="bold_text d-block">{{$teacher->first_name}} {{$teacher->last_name}}</span>
                <span class="light_text">
                    {{$teacher->designation}}, 
                    @if($teacher->others_department)
                        {{$teacher->others_department}}
                    @else
                        {{cn($teacher,'department_name.name','')}}
                    @endif
                </span> <br>
                @if($teacher->university_name)
                    {{$teacher->university_name}}
                @else
                    {{cn($teacher,'university.name','')}}
                @endif
                , 
                {{cn($teacher,'university.country.name','')}}
            </div>
        </div>
    </div>
    <div class="right"> 
        @if($active_invite)  
            <span class="text-success">You have an active invite </span>
        @else
            <button class="gen_btn open_modal_page" data-url="{{route('modal-get',['name'=>'apply_student_proposal','t_id'=>$teacher->id])}}"  data-title="Submit your Proposal">Connect</button>
        @endif
    </div>
</div>
@else
<div class="no_info_box">
    This reference number is not valid or available! Please try another reference no.
</div>
@endif

@endsection
<script>
    $('[data-toggle="tooltip"]').tooltip(); 
</script>
