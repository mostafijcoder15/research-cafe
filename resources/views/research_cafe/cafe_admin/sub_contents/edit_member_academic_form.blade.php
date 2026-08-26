<form class="academic_form" action="{{route('admin.ajax-post',['name'=>'update_member_academic_info'])}}" method="POST">
    {{ csrf_field() }}
    <input type="hidden" name="id" value="{{ $editData->id }}">
    <div class="row member-academic">
        <div class="col-md-6 form-group mb-3">
            <label class="form-label">Location</label>
            <select id="f-country" name="institute_country" class="form-control">
                <option selected disabled>Select one</option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}" {{ $editData->institute_country == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 form-group mb-3">
            <label class="form-label">Institute / University</label>
            <input type="text" name="university" id="university" class="form-control" value="{{ $editData->university ?? '' }}" placeholder="Institute / University">
        </div>
        <div class="col-md-6 form-group mb-3">
            <label class="form-label">Designation</label>
            <input type="text" name="designation" id="designation" class="form-control" value="{{ $editData->designation ?? '' }}" placeholder="Designation">
        </div>
        <div class="col-md-6 form-group mb-3">
            <label class="form-label">Current Status</label>
            <select name="current_level" id="f-gender" class="form-control">
                <option value="1" {{ $editData->current_level == 1 ? 'selected' : '' }}>
                    Student
                </option>

                <option value="2" {{ $editData->current_level == 2 ? 'selected' : '' }}>
                    PhD Applicant
                </option>

                <option value="3" {{ $editData->current_level == 3 ? 'selected' : '' }}>
                    PhD Student
                </option>

                <option value="4" {{ $editData->current_level == 4 ? 'selected' : '' }}>
                    Postdoctoral Researcher
                </option>

                <option value="5" {{ $editData->current_level == 5 ? 'selected' : '' }}>
                    Academic Faculty
                </option>

                <option value="6" {{ $editData->current_level == 6 ? 'selected' : '' }}>
                    Research Professional
                </option>
            </select>
        </div>
        <div class="col-md-6 form-group mb-3">
            <label class="form-label">Highest Qualification</label>
            @php
                $academicLevels = [
                    '00' => 'Below Undergraduate',
                    '01' => 'Undergraduate',
                    '02' => 'PostGraduate',
                    '03' => 'PhD Student',
                    '04' => 'PhD Candidate',
                    '05' => 'Post PhD or Higher',
                    '06' => 'Degree',
                    '07' => 'Bachelor',
                    '08' => 'Masters',
                    '09' => 'MPhil',
                    '10' => 'PhD Candidate',
                ];
            @endphp

            <select name="height_academic_level" id="f-gender" class="form-control">
                <option disabled>Select your highest academic level</option>
                <option value="00" {{ $editData->height_academic_level == '00' ? 'selected' : '' }}>Below Undergraduate</option>
                <option value="07" {{ $editData->height_academic_level == '07' ? 'selected' : '' }}>Bachelor</option>
                <!-- <option value="01" {{ $editData->height_academic_level == '01' ? 'selected' : '' }}>Undergraduate</option> -->
                <!-- <option value="02" {{ $editData->height_academic_level == '02' ? 'selected' : '' }}>PostGraduate</option> -->
                <option value="03" {{ $editData->height_academic_level == '03' ? 'selected' : '' }}>PhD Student</option>
                <option value="04" {{ in_array((string) $editData->height_academic_level, ['04', '10'], true) ? 'selected' : '' }}>PhD Candidate</option>
                <option value="05" {{ $editData->height_academic_level == '05' ? 'selected' : '' }}>Post PhD or Higher</option> 
                <!-- <option value="06" {{ $editData->height_academic_level == '06' ? 'selected' : '' }}>Degree</option>   -->
                <option value="08" {{ $editData->height_academic_level == '08' ? 'selected' : '' }}>Masters</option>
                <option value="09" {{ $editData->height_academic_level == '09' ? 'selected' : '' }}>MPhil</option> 
                {{-- <option value="10" {{ $editData->height_academic_level == '10' ? 'selected' : '' }}>PhD Candidate</option>  --}}
            </select>

            {{-- @if(in_array($editData->current_level, [1,2,3,5]))
                <select name="height_academic_level" id="f-gender" class="form-control">
                    <option disabled>Select your highest academic level</option>
                    @if($editData->current_level == 1)
                        <option value="06" {{ $editData->height_academic_level == '06' ? 'selected' : '' }}>Degree</option>
                    @endif
                    <option value="07" {{ $editData->height_academic_level == '07' ? 'selected' : '' }}>Bachelor</option>
                    <option value="08" {{ $editData->height_academic_level == '08' ? 'selected' : '' }}>Masters</option>
                    <option value="09" {{ $editData->height_academic_level == '09' ? 'selected' : '' }}>MPhil</option>
                    @if($editData->current_level == 5)
                        <option value="10" {{ $editData->height_academic_level == '10' ? 'selected' : '' }}>PhD Candidate</option>
                    @endif
                </select>
            @else
                <select name="height_academic_level" id="f-gender" class="form-control">
                    <option disabled>Select your highest academic level</option>
                    @if($editData->current_level == 6) <!--professional-->
                        <option value="00" {{ $editData->height_academic_level == '00' ? 'selected' : '' }}>Below Undergraduate</option>
                        <option value="01" {{ $editData->height_academic_level == '01' ? 'selected' : '' }}>Undergraduate</option>
                        <option value="02" {{ $editData->height_academic_level == '02' ? 'selected' : '' }}>PostGraduate</option>
                        <option value="03" {{ $editData->height_academic_level == '03' ? 'selected' : '' }}>PhD Student</option>
                        <option value="04" {{ $editData->height_academic_level == '04' ? 'selected' : '' }}>PhD Candidate</option>
                        <option value="05" {{ $editData->height_academic_level == '05' ? 'selected' : '' }}>Post PhD or Higher</option>
                    @elseif($editData->current_level == 4) <!--Postdoctoral-->
                        <option value="05" {{ $editData->height_academic_level == '05' ? 'selected' : '' }}>Post PhD or Higher</option>
                    @endif
                </select>
            @endif --}}
        </div>
        <div class="col-md-6 form-group mb-3">
            <label class="form-label">Field of Study</label>
            <input type="text" name="study_field" id="study_field" class="form-control" value="{{ $editData->study_field ?? '' }}" placeholder="Not specified">
        </div>
        <div class="col-md-6 form-group mb-3">
            <label class="form-label">Target PhD Country</label>
            <select id="f-country" name="target_phd_country" class="form-control">
                <option selected disabled>Select one</option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}" {{ $editData->target_phd_country == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-12 form-group">
            <label class="form-label">Purpose of Joining</label>
            @php
                $purposeTexts = [
                    1 => 'To advance research skill for my dissertation',
                    2 => 'To prepare for a PhD with insights and guidance',
                    3 => 'To learn research skills for freelancing work',
                    4 => 'To support my PhD Journey',
                    5 => 'To support my academic career as a teacher',
                    6 => 'To gain research skills for a non-academic career.',
                    7 => 'To advance my research skills for freelancing work.',
                    8 => 'To gain research skills for my career growth.',
                    9 => 'Others',
                ];
                $purposes = json_decode($editData->joining_purpose, true);
                if (!is_array($purposes)) {
                    $purposes = $purposes ? [$purposes] : [];
                }
            @endphp
            <div class="member radio_box">
                @if(in_array($editData->current_level, [1]))
                    <label>
                        <input type="checkbox" name="joining_purpose[]" value="1" {{ in_array(1, $purposes) ? 'checked' : '' }} id="advance_research_skill"/>
                        <span>To advance research skill for my dissertation</span>
                    </label>
                @endif
                @if(in_array($editData->current_level, [1,5,6]))
                    <label>
                        <input type="checkbox" name="joining_purpose[]" value="2" {{ in_array(2, $purposes) ? 'checked' : '' }} id="insights_and_guidance"/>
                        <span>To prepare for a PhD with insights and guidance</span>
                    </label>
                @endif
                @if(in_array($editData->current_level, [1,2,3,5]))
                    <label>
                        <input type="checkbox" name="joining_purpose[]" value="3" {{ in_array(3, $purposes) ? 'checked' : '' }} id="freelancing_work"/>
                        <span>To learn research skills for freelancing work</span>
                    </label>
                @endif
                @if(in_array($editData->current_level, [2,3]))
                    <label>
                        <input type="checkbox" name="joining_purpose[]" value="4" {{ in_array(4, $purposes) ? 'checked' : '' }} id="PhD_Journey"/>
                        <span>To support my PhD Journey</span>
                    </label>
                @endif
                @if(in_array($editData->current_level, [3,5]))
                    <label>
                        <input type="checkbox" name="joining_purpose[]" value="5" {{ in_array(5, $purposes) ? 'checked' : '' }} id="academic_career"/>
                        <span>To support my academic career as a teacher</span>
                    </label>
                @endif
                @if(in_array($editData->current_level, [2,3,5]))
                    <label>
                        <input type="checkbox" name="joining_purpose[]" value="6" {{ in_array(6, $purposes) ? 'checked' : '' }} id="non_academic_career"/>
                        <span>To gain research skills for a non-academic career.</span>
                    </label>
                @endif
                @if(in_array($editData->current_level, [4,6]))
                    <label>
                        <input type="checkbox" name="joining_purpose[]" value="7" {{ in_array(7, $purposes) ? 'checked' : '' }} id="advance_freelancing_work"/>
                        <span>To advance my research skills for freelancing work.</span>
                    </label>

                    <label>
                        <input type="checkbox" name="joining_purpose[]" value="8" {{ in_array(8, $purposes) ? 'checked' : '' }} id="career_growth"/>
                        <span>To gain research skills for my career growth.</span>
                    </label>
                @endif
                @if(in_array($editData->current_level, [1,2,3,4,5,6]))
                    <label>
                        <input type="checkbox" name="joining_purpose[]" value="9" {{ in_array(9, $purposes) ? 'checked' : '' }} id="others"/>
                        <span>Others
                        </span>
                    </label>
                @endif
            </div>
            <textarea name="others_joining_purpose_reaseons" id="others_reaseons" class="form-control mt-2 {{ in_array(9, $purposes) ? '' : 'd-none' }}" cols="30" rows="2" placeholder="Enter purposes, one per line">{{ $editData->others_joining_purpose_reaseons ?? '' }}</textarea>
        </div>
    </div>
    <div class="btn-box">
        <button class="btn-rc btn-rc-cancel edit-academic-box-close">Cancel</button>
        <button class="btn-rc btn-rc-primary">Save Changes</button>
    </div>
</form>

<script>
    $(document).ready(function() {
        $('.academic_form').on('submit', function(e){
            e.preventDefault();
            var self = $(this);
            ajax_form(self, function(res){
                window.location.reload();
            });
        });

        $(".edit-academic-box-close").click(function () {
            $("#academic_form").html('');
            $(".academic-box").show();
        });

        $(document).on('change', '#others', function () {

            if ($(this).is(':checked') && $(this).val() == 9) {
                $('#others_reaseons').removeClass('d-none').focus();
            } else {
                $('#others_reaseons').addClass('d-none').val('');
            }

        });
    });
</script>
