<?php

function dDate($date=NULL, $format='d M Y', $default='N/A'){

	if(empty($format)) $format='d M Y';

	if(empty($date)) return $default;
	return date($format, strtotime($date));

}


function cn($object, $string, $if_false="N/A"){

    $properties=explode('.', $string);

    foreach($properties as $property){

        if(empty($object->$property)) return $if_false;
        else{
            $object=$object->$property;
        }

    }

    if(empty($object)) return $if_false;
    return $object;

}

function no_img($url='assets/img/placeholder.png'){
	return asset($url);
}


function model($name){

	return "\\App\\Models\\{$name}";

}

function default_avatar($path="assets/img/avatar-2-64.png"){ 
	return asset($path); 
} 

function nf($value, $decimal=2){
    if(empty($value)) $value=0.00;
    return number_format($value, $decimal);
}


function die_log($value){
	die(\Log::info($value));
}

function fDate($date, $format='d-m-Y'){
	if(empty($date)) return '';
	return \Carbon\Carbon::parse($date)->format($format);
} 
  
 


if(!function_exists('name_initials')){
	function name_initials($firstName,$lastName){
		return strtoupper(mb_substr($firstName, 0, 1) . mb_substr($lastName, 0, 1));
	}
}

if (!function_exists('community_official_author_name')) {
    function community_official_author_name(): string
    {
        return 'Research Café';
    }
}

if (!function_exists('community_official_author_initials')) {
    function community_official_author_initials(): string
    {
        return 'RC';
    }
}

if (!function_exists('community_official_author_badge_label')) {
    function community_official_author_badge_label(): string
    {
        return 'Research Admission';
    }
}

if (!function_exists('community_member_role_badge')) {
    /**
     * @param \App\Models\ResearchCafe $member
     * @param \App\Models\Community|null $community
     * @return array{label: string, class: string}
     */
    function community_member_role_badge($member, $community = null): array
    {
        if (!$community) {
            return ['label' => 'Member', 'class' => ''];
        }

        $advisorIds = ($community->advisors && $community->advisors->isNotEmpty())
            ? $community->advisors->pluck('advisor_id')->filter()->all()
            : array_filter([$community->advisor_id]);

        if (in_array($member->id, $advisorIds, true) || (int) $community->advisor_id === (int) $member->id) {
            return ['label' => 'Advisor', 'class' => 'dark-blue'];
        }
        if ((int) $community->ambassador_id === (int) $member->id) {
            return ['label' => 'Ambassador', 'class' => 'red'];
        }
        if ((int) $community->secretary_id === (int) $member->id) {
            return ['label' => 'Secretary', 'class' => ''];
        }

        return ['label' => 'Member', 'class' => ''];
    }
}

if (!function_exists('normalize_research_cafe_email')) {
    function normalize_research_cafe_email(?string $email): string
    {
        return strtolower(trim((string) $email));
    }
}

if (!function_exists('research_cafe_email_exists')) {
    function research_cafe_email_exists(?string $email): bool
    {
        $normalized = normalize_research_cafe_email($email);
        if ($normalized === '') {
            return false;
        }

        return \App\Models\ResearchCafe::whereRaw('LOWER(TRIM(email)) = ?', [$normalized])->exists();
    }
}

if (!function_exists('normalize_event_session_type')) {
    /**
     * @return string|null One of Event::SESSION_TYPE_* or null (None)
     */
    function normalize_event_session_type($value): ?string
    {
        $value = strtolower(trim((string) ($value ?? '')));
        if ($value === '' || $value === 'none') {
            return null;
        }

        $map = [
            'espresso' => \App\Models\Event::SESSION_TYPE_ESPRESSO,
            'espresso_session' => \App\Models\Event::SESSION_TYPE_ESPRESSO,
            'double_shot' => \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT,
            'double shot' => \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT,
            'cafe_talk' => \App\Models\Event::SESSION_TYPE_CAFE_TALK,
            'café talk' => \App\Models\Event::SESSION_TYPE_CAFE_TALK,
            'cafe talk' => \App\Models\Event::SESSION_TYPE_CAFE_TALK,
        ];

        return $map[$value] ?? null;
    }
}

if (!function_exists('event_session_type_max_minutes')) {
    function event_session_type_max_minutes(?string $sessionType): ?int
    {
        return match ($sessionType) {
            \App\Models\Event::SESSION_TYPE_ESPRESSO => 15,
            \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT => 30,
            \App\Models\Event::SESSION_TYPE_CAFE_TALK => 60,
            default => null,
        };
    }
}

if (!function_exists('event_session_type_label')) {
    function event_session_type_label(?string $sessionType): string
    {
        return match ($sessionType) {
            \App\Models\Event::SESSION_TYPE_ESPRESSO => 'Espresso Session',
            \App\Models\Event::SESSION_TYPE_DOUBLE_SHOT => 'Double Shot',
            \App\Models\Event::SESSION_TYPE_CAFE_TALK => 'Café Talk',
            default => 'None',
        };
    }
}

if (!function_exists('validate_event_session_type_duration')) {
    /**
     * @param \Carbon\CarbonInterface|string|null $start
     * @param \Carbon\CarbonInterface|string|null $end
     */
    function validate_event_session_type_duration(?string $sessionType, $start, $end): ?string
    {
        $maxMinutes = event_session_type_max_minutes($sessionType);
        if ($maxMinutes === null || !$start || !$end) {
            return null;
        }

        $startAt = $start instanceof \Carbon\CarbonInterface ? $start : \Carbon\Carbon::parse($start);
        $endAt = $end instanceof \Carbon\CarbonInterface ? $end : \Carbon\Carbon::parse($end);

        if ($endAt->lte($startAt)) {
            return null;
        }

        $durationMinutes = $startAt->diffInMinutes($endAt);
        if ($durationMinutes > $maxMinutes) {
            $label = event_session_type_label($sessionType);

            return "{$label} sessions cannot be longer than {$maxMinutes} minutes. Please adjust the end date/time.";
        }

        return null;
    }
}

if (!function_exists('community_member_is_ambassador')) {
    /**
     * Account flag plus assignment on this community.
     * research_cafes.has_community_ambassador_access = 1
     * and communities.ambassador_id = this member.
     */
    function community_member_is_ambassador($member, $community): bool
    {
        if (!$member || !$community) {
            return false;
        }

        if ((int) ($member->has_community_ambassador_access ?? 0) !== 1) {
            return false;
        }

        return (int) ($community->ambassador_id ?? 0) === (int) $member->id;
    }
}

if (!function_exists('community_member_is_advisor')) {
    /**
     * Account flag plus assignment on this community.
     * research_cafes.has_community_advisor_access = 1
     * and community_advisors.advisor_id or communities.advisor_id = this member.
     */
    function community_member_is_advisor($member, $community): bool
    {
        if (!$member || !$community) {
            return false;
        }

        if ((int) ($member->has_community_advisor_access ?? 0) !== 1) {
            return false;
        }

        $advisorIds = [];
        if ($community->advisors) {
            foreach ($community->advisors as $row) {
                $advisorIds[] = (int) ($row->advisor_id ?? 0);
            }
        }
        $advisorIds[] = (int) ($community->advisor_id ?? 0);
        $advisorIds = array_values(array_unique(array_filter($advisorIds)));

        return in_array((int) $member->id, $advisorIds, true);
    }
}

if (!function_exists('community_member_can_lead')) {
    /**
     * Ambassador or advisor for this community (flag plus assignment).
     */
    function community_member_can_lead($member, $community): bool
    {
        return community_member_is_ambassador($member, $community)
            || community_member_is_advisor($member, $community);
    }
}

if (!function_exists('community_member_can_pin_post')) {
    /**
     * Only an assigned advisor may pin or unpin a community post.
     * Ambassador-only members and regular members cannot.
     */
    function community_member_can_pin_post($member, $community): bool
    {
        return community_member_is_advisor($member, $community);
    }
}

if (!function_exists('community_member_is_blocked')) {
    function community_member_is_blocked($member, $communityId): bool
    {
        if (!$member || !$communityId) {
            return false;
        }

        return \App\Models\CommunityGroupMember::query()
            ->where('community_id', $communityId)
            ->where('member_id', $member->id)
            ->where('is_blocked', 1)
            ->exists();
    }
}

if (!function_exists('community_member_can_manage_post')) {
    /**
     * Post author or community leadership (advisor, ambassador, secretary).
     *
     * @param \App\Models\ResearchCafe|null $member
     * @param \App\Models\CommunityPost|null $post
     * @param \App\Models\Community|null $community
     */
    function community_member_can_manage_post($member, $post, $community = null): bool
    {
        if (!$member || !$post || !$community) {
            return false;
        }

        // Advisor can edit or delete any post or resource, including one an ambassador wrote.
        if (community_member_is_advisor($member, $community)) {
            return true;
        }

        // Ambassador does not create, edit, or delete posts or resources,
        // and cannot change a post an advisor wrote.
        if (community_member_is_ambassador($member, $community)) {
            return false;
        }

        $type = strtolower(trim((string) ($post->type ?? 'post')));
        if (in_array($type, ['resource', 'resourse', 'resources'], true)) {
            return false;
        }

        return $post->member_id && (int) $post->member_id === (int) $member->id;
    }
}

if (!function_exists('community_post_author_display')) {
    /**
     * @param \App\Models\ResearchCafe|null $member
     * @return array{name: string, initials: string, is_official: bool}
     */
    function community_post_author_display($member = null): array
    {
        if ($member) {
            return [
                'name' => $member->full_name,
                'initials' => $member->initials,
                'is_official' => false,
            ];
        }

        return [
            'name' => community_official_author_name(),
            'initials' => community_official_author_initials(),
            'is_official' => true,
        ];
    }
}

if (!function_exists('community_event_author_display')) {
    /**
     * @param \App\Models\Event $event
     * @return array{name: string, initials: string, is_official: bool}
     */
    function community_event_author_display($event): array
    {
        if (!empty($event->created_by)) {
            return [
                'name' => community_official_author_name(),
                'initials' => community_official_author_initials(),
                'is_official' => true,
            ];
        }

        $host = $event->hostMember ?? null;
        if ($host) {
            return [
                'name' => $host->full_name,
                'initials' => $host->initials,
                'is_official' => false,
            ];
        }

        return [
            'name' => community_official_author_name(),
            'initials' => community_official_author_initials(),
            'is_official' => true,
        ];
    }
}

 

if(!function_exists('profile_permission')){
	function profile_permission($std_id){

		$apply_checked = \App\StudentProposal::where('student_id',$std_id)->exists();

		if($apply_checked){
			return FALSE;
		}

		return TRUE;

	}
}


function local_tz($user=NULL, $default='UTC'){

    if(empty($user)) $user=\Auth::user();

    if($user && $user->last_logged_timezone){
        try {
            new \DateTimeZone($user->last_logged_timezone);
            return $user->last_logged_timezone;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    return $default;

}

function utc_to_ltz($time_str, $format='d M Y g:i A', $tz=NULL){

    if(empty($tz)) $tz=local_tz();

    if ($time_str instanceof \Carbon\CarbonInterface) {
        $time = $time_str->copy()->utc();
    } else {
        $time = \Carbon\Carbon::parse($time_str, 'UTC');
    }

    return $time->setTimezone($tz)->format($format);

}

function lt_to_utc($time_str, $tz='Asia/Dhaka'){

    return \Carbon\Carbon::parse(
        $time_str, $tz
    )->setTimezone('UTC');

}

if (!function_exists('event_timezone')) {
    function event_timezone(?string $timeZone = null): string
    {
        $tz = trim((string) $timeZone);

        if ($tz === '') {
            return 'UTC';
        }

        try {
            new \DateTimeZone($tz);
            return $tz;
        } catch (\Exception $e) {
            return 'UTC';
        }
    }
}

if (!function_exists('format_event_timezone_label')) {
    function format_event_timezone_label(?string $timeZone = null): string
    {
        $tz = event_timezone($timeZone);
        $offset = \Carbon\Carbon::now($tz)->format('P');

        return 'UTC' . $offset;
    }
}

if (!function_exists('event_registration_deadline')) {
    function event_registration_deadline($event): ?\Carbon\Carbon
    {
        if (empty($event) || empty($event->registration_deadline)) {
            return null;
        }

        $tz = event_timezone($event->time_zone ?? null);

        return \Carbon\Carbon::parse($event->registration_deadline, $tz);
    }
}

if (!function_exists('event_session_start')) {
    function event_session_start($event): ?\Carbon\Carbon
    {
        if (empty($event) || empty($event->start_date)) {
            return null;
        }

        $tz = event_timezone($event->time_zone ?? null);

        return \Carbon\Carbon::parse($event->start_date, $tz);
    }
}

if (!function_exists('event_session_end')) {
    function event_session_end($event): ?\Carbon\Carbon
    {
        if (empty($event) || empty($event->end_date)) {
            return null;
        }

        $tz = event_timezone($event->time_zone ?? null);

        return \Carbon\Carbon::parse($event->end_date, $tz);
    }
}

if (!function_exists('event_session_has_ended')) {
    function event_session_has_ended($event, $nowUtc = null): bool
    {
        $end = event_session_end($event);

        if (!$end) {
            return false;
        }

        $nowUtc = $nowUtc ?: \Carbon\Carbon::now('UTC');

        return $nowUtc->greaterThanOrEqualTo($end->copy()->utc());
    }
}

if (!function_exists('booked_registration_note')) {
    /**
     * Cancellation note window for a booked member, based on session start/end date+time.
     * Uses UTC-normalized instants (same approach as admin live-session checks).
     */
    function booked_registration_note($event, $reserved): ?string
    {
        $start = event_session_start($event);
        $end = event_session_end($event);

        if (!$start || !$end) {
            return null;
        }

        $tz = event_timezone($event->time_zone ?? null);
        $now = \Carbon\Carbon::now('UTC');
        $startUtc = $start->copy()->utc();
        $endUtc = $end->copy()->utc();

        $fortyEightHoursBeforeStart = $startUtc->copy()->subHours(48);
        $sixHoursBeforeStart = $startUtc->copy()->subHours(6);
        $twoHoursBeforeStart = $startUtc->copy()->subHours(2);

        if ($now->greaterThanOrEqualTo($endUtc)) {
            $attendanceStatus = $reserved->attendance_status ?? '';

            return match ($attendanceStatus) {
                'attended' => 'attended',
                'withdrawn' => 'withdrawn',
                'absent' => 'absent',
                default => 'session_ended',
            };
        }

        if ($now->greaterThanOrEqualTo($startUtc)) {
            return 'session_in_progress';
        }

        if ($now->lessThan($fortyEightHoursBeforeStart)) {
            return 'before_48_hours';
        }

        if ($now->lessThan($sixHoursBeforeStart)) {
            return 'from_48h_to_6h';
        }

        if ($now->lessThan($twoHoursBeforeStart)) {
            return 'from_6h_to_2h';
        }

        return 'from_2h_to_session_start';
    }
}

if (!function_exists('is_event_registration_closed')) {
    function is_event_registration_closed($event): bool
    {
        if (empty($event)) {
            return false;
        }

        $tz = event_timezone($event->time_zone ?? null);
        $now = \Carbon\Carbon::now($tz);

        $deadline = event_registration_deadline($event);
        if ($deadline && $now->copy()->startOfDay()->greaterThan($deadline->copy()->startOfDay())) {
            return true;
        }

        if (!empty($event->start_date)) {
            $start = \Carbon\Carbon::parse($event->start_date, $tz);
            if ($now->greaterThanOrEqualTo($start)) {
                return true;
            }
        }

        return false;
    }
}

if (!function_exists('member_absent_count_for_year')) {
    /**
     * Sessions this member registered for and was marked Absent,
     * in one calendar year (the session start year).
     */
    function member_absent_count_for_year($memberId, ?int $year = null): int
    {
        if (empty($memberId)) {
            return 0;
        }

        $year = $year ?? (int) \Carbon\Carbon::now()->year;

        return (int) \App\Models\SeatReservationMembership::query()
            ->where('member_id', $memberId)
            ->where('attendance_status', 'absent')
            ->whereHas('event', function ($query) use ($year) {
                $query->whereYear('start_date', $year);
            })
            ->count();
    }
}

if (!function_exists('member_blocked_from_free_sessions')) {
    /**
     * Two Absents in the same year block registration for free sessions.
     * Paid sessions are not affected.
     */
    function member_blocked_from_free_sessions($memberId, ?int $year = null): bool
    {
        return member_absent_count_for_year($memberId, $year) >= 2;
    }
}

if (!function_exists('free_session_absence_resume_date')) {
    /**
     * First day of the year after the absence year.
     * Two absences in 2026 block free bookings until 1st Jan 2027.
     */
    function free_session_absence_resume_date(?int $year = null): string
    {
        $year = $year ?? (int) \Carbon\Carbon::now()->year;

        return \Carbon\Carbon::create($year + 1, 1, 1)->format('jS M Y');
    }
}

if (!function_exists('free_session_absence_block_message')) {
    function free_session_absence_block_message(int $year, int $absentCount): string
    {
        $sessions = $absentCount === 1 ? 'free session' : 'free sessions';
        $resumeOn = free_session_absence_resume_date($year);

        return "You missed {$absentCount} {$sessions} this year, so you can't register for more free sessions until {$resumeOn}.";
    }
}

if (!function_exists('event_registration_days_left')) {
    function event_registration_days_left($event): ?int
    {
        $deadline = event_registration_deadline($event);

        if (!$deadline) {
            return null;
        }

        if (is_event_registration_closed($event)) {
            return -1;
        }

        $tz = event_timezone($event->time_zone ?? null);

        return (int) \Carbon\Carbon::now($tz)->copy()->startOfDay()->diffInDays(
            $deadline->copy()->startOfDay(),
            false
        );
    }
}


if(!function_exists('age_calculator')){
	function age_calculator($birthday=NULL){
		return \Carbon\Carbon::parse($birthday)->diff(\Carbon\Carbon::now())->format('%y years, %m months');
	}
	// %y years, %m months and %d days
}
 

if(!function_exists('diff_in_days')){

	function diff_in_days($sd, $ed){
		$c=new \Carbon\Carbon;

		if(is_string($sd)) $sd=$c->parse($sd);

		if(is_string($ed)) $ed=$c->parse($ed);

		return $sd->diffInDays($ed, FALSE);

	}

}

if(!function_exists('res_msg')){

	function res_msg(String $msg, Int $code=200, ?array $data=null){

		return response(['msg'=>$msg, 'data'=>$data], $code);
	}
}

function active($url, $active_class="active"){

	$current_url=url()->current();

	if(is_string($url) && $current_url==$url){

		return $active_class;

	}elseif(is_array($url) && in_array($current_url, $url)){

		return $active_class;

	}

}


function upload_aws_media(
	\Illuminate\Http\UploadedFile $file,
	$args=[],
	?string $folder_path=null
){

	if(empty($folder_path)) $folder_path='aws_media';
	else $folder_path=trim($folder_path, '/');

	$attr=[
		'model'=>NULL,
		'model_id'=>NULL,
		'folder_path'=>$folder_path
	];

	if($args) $attr=array_merge($attr, $args);

	$aws_media=\App\Models\AwsMedia::create($attr);
	$aws_media->original_name=$file->getClientOriginalName();
	$aws_media->extension=$file->getClientOriginalExtension();
	$aws_media->type=$file->getMimeType();
	$aws_media->size=$file->getSize(); 

	do{
    	$filename=uniqid($aws_media->id).'.'.$aws_media->extension;
	}while(\Storage::disk('s3')->exists($folder_path.'/'.$filename));

	$aws_media->file=$filename;
	$aws_media->save();

	$file->storeAs($folder_path, $filename, 's3');

	//\Storage::disk('media')->put($media->file, $file->getRealPath());

	return $aws_media;

} 


function delete_aws_media($id_or_file){

	$aws_media=NULL;

	if(is_int($id_or_file)){

		$aws_media=\App\Models\AwsMedia::find($id_or_file);

	}elseif(is_string($id_or_file)){

		$aws_media=\App\Models\AwsMedia::Where('file', $id_or_file)->first();

	}

	if(empty($aws_media)) return FALSE;

	if(empty($aws_media->folder_path)) $folder_path='aws_media';
	else $folder_path=$aws_media->folder_path;

	if(\Storage::disk('s3')->exists($folder_path.'/'.$aws_media->file)){

		\Storage::disk('s3')->delete($folder_path.'/'.$aws_media->file);

	}

	if($aws_media->delete()) return TRUE;
	return FALSE;

}

if(!function_exists('named_aws_media')){

	function named_aws_media(\App\Models\AwsMedia $aws_media, $suffix=NULL){

		$new_filename='download_'.uniqid(); 

		if($suffix){

			$new_filename.='_'.str_slug($suffix, '_').'.'.$aws_media->extension;

		}else $new_filename.='.'.$aws_media->extension;

		return $new_filename;

	}

}

function download_aws_media($aws_media_id, ?string $suffix=null){

	$aws_media=\App\Models\AwsMedia::find($aws_media_id);

	if(empty($aws_media)) return abort(404);

	$file_exists=\Storage::disk('s3')->exists($aws_media->folder_path.'/'.$aws_media->file);

	if(!$file_exists) return abort(404); 

	$new_filename=named_aws_media($aws_media, $suffix);

    $headers=[];

    return \Storage::disk('s3')->download(
        $aws_media->folder_path.'/'.$aws_media->file,
        $new_filename,
        $headers
    );

}

function aws_media_url($id_or_file){

	$aws_media=NULL;

	if(is_int($id_or_file)){

		$aws_media=\App\Models\AwsMedia::find($id_or_file);

	}elseif(is_string($id_or_file)){

		$aws_media=\App\Models\AwsMedia::Where('file', $id_or_file)->first();

	}

	if(empty($aws_media)) return FALSE;

	if(empty($aws_media->folder_path)) $folder_path='aws_media';
	else $folder_path=$aws_media->folder_path;

	return \Storage::disk('s3')->url($folder_path.'/'.$aws_media->file);

}


if(!function_exists('tmp_aws_media')){

	function tmp_aws_media($aws_media, $default_url='no_img'){
 
			if(is_numeric($aws_media)){
				$aws_media=\App\Models\AwsMedia::find((int) $aws_media);
			}
 
			if(!$aws_media instanceof \App\Models\AwsMedia){
				return NULL;
			}
 
		 $file_exists = \Storage::disk('tmp_aws_media')->exists($aws_media->file);
 
		 if(empty($file_exists)){
 
			 $aws_file_exists=\Storage::disk('s3')->exists($aws_media->folder_path.'/'.$aws_media->file);
 
			 if($aws_file_exists){
				 $content = \Storage::disk('s3')->get($aws_media->folder_path.'/'.$aws_media->file);
				 \Storage::disk('tmp_aws_media')->put($aws_media->file, $content);
			 }else{
				 if($default_url=='no_img') return no_img();
				 else return $default_url;
			 }
		 } 
 
		 $url = \Storage::disk('tmp_aws_media')->url(
			 $aws_media->file
		 );
  
		 return $url;
 
	}
 
 }

 function modified_public_path($path=""){
	$modified_path = config('app.modified_public_path');
	return public_path($modified_path.$path); 
 }
 



 function membershipNumberOLD($selectedLevel, $isAcademic =NULL, $isProfessional =NULL){ 
   
    $year = \Carbon\Carbon::now()->format('Y');
    $yearPrefix = substr($year, 2, 2); // Last two digits of the year  

	$subType = null; 
  
    if ($isAcademic && $isProfessional) {
        $subType = '-03';
    } elseif ($isAcademic) {
        $subType = '-01';
    } elseif ($isProfessional) {
        $subType = '-02';
    }  
    
    $totalMemberships = DB::table('research_cafes')
		->whereNotNull('membership_number')
		->count();  
    
    $newSequence = 1000 + $totalMemberships + 1; 

    $formattedSequence = str_pad($newSequence, 4, '0', STR_PAD_LEFT);
    $membershipNumber = "{$yearPrefix}{$selectedLevel}-{$formattedSequence}{$subType}";  

    return $membershipNumber;
}

function membershipNumber($selectedLevel, $isAcademic = NULL, $isProfessional = NULL){ 
   
    $year = \Carbon\Carbon::now()->format('Y');
    $yearPrefix = substr($year, 2, 2); // Last two digits of the year  
	
	$formattedLevel = str_pad($selectedLevel, 2, '0', STR_PAD_LEFT);
    
    $totalMemberships = DB::table('research_cafes')
		->whereNotNull('membership_number')
		->count();  
    
    $newSequence = $totalMemberships + 1; 

	// Always prefix single 0
    $formattedSequence = '0' . $newSequence;

	return "{$yearPrefix} {$formattedLevel} 00 {$formattedSequence}"; // 26 01 00 01

    //$formattedSequence = str_pad($newSequence, 2, '0', STR_PAD_LEFT);
    //$membershipNumber = "{$yearPrefix} {$selectedLevel} {$formattedSequence}";  

    //return $membershipNumber;
} 

function ordinal($number) {
    if (!in_array(($number % 100), [11,12,13])) {
        switch ($number % 10) {
            case 1: return $number.'st';
            case 2: return $number.'nd';
            case 3: return $number.'rd';
        }
    }
    return $number.'th';
}

if (!function_exists('getCurrencyLabel')) {
    function getCurrencyLabel($currency)
    {
        $currency = trim((string) $currency);

        return match ($currency) {
            '£', 'GBP', 'gbp' => 'GBP £',
            'C$', 'CAD', 'cad' => 'CAD $',
            'A$', 'AUD', 'aud', 'AUS' => 'AUS $',
            '$', 'USD', 'usd' => 'US $',
            '৳', 'BDT', 'bdt' => 'BDT ৳',
            '€', 'EUR', 'eur' => 'EUR €',
            default => $currency,
        };
    }
}

if (!function_exists('getCurrencyCode')) {
    function getCurrencyCode($symbol)
    {
        $symbol = trim((string) $symbol);

        return match ($symbol) {
            '£', 'GBP', 'gbp' => 'gbp',
            'C$', 'CAD', 'cad' => 'cad',
            'A$', 'AUD', 'aud', 'AUS' => 'aud',
            '$', 'USD', 'usd' => 'usd',
            '৳', 'BDT', 'bdt' => 'bdt',
            '€', 'EUR', 'eur' => 'eur',
            default => 'usd',
        };
    }
}

if (!function_exists('getCurrencySymbol')) {
    function getCurrencySymbol($currency)
    {
        // Display label for UI (e.g. GBP £). Stripe still uses getCurrencyCode() on raw stored value.
        return getCurrencyLabel($currency) ?: 'GBP £';
    }
}

function bookingRefNumber($eventType, $sessionNumber, $isFree)
{
    // Year => 26
    $yearPrefix = now()->format('y');

    // Current Month => 03
    $monthPrefix = now()->format('m');

    // Level => 05
    // $formattedLevel = str_pad($selectedLevel, 2, '0', STR_PAD_LEFT);

    // Session number => 05
    $formattedSession = str_pad((string) (int) $sessionNumber, 2, '0', STR_PAD_LEFT);

    // Event Prefix
    if ($eventType === 'event') {
        $eventPrefix = 'E';
    } elseif ($eventType === 'workshop') {
        $eventPrefix = 'W';
    } elseif ($eventType === 'course') {
        $eventPrefix = 'C';
    } elseif ($eventType === 'espresso') {
        $eventPrefix = 'ES';
    } elseif ($eventType === 'double_shot') {
        $eventPrefix = 'DS';
    } elseif ($eventType === 'cafe_talk') {
        $eventPrefix = 'CT';
    } 

    // A => free, B => paid
    $feePrefix = $isFree === 'free' ? 'A' : 'B';

    // Total Booking Count
    $totalBooking = DB::table('seat_reservation_memberships')
        ->whereNotNull('ref_no')
        ->count();

    $newSequence = $totalBooking + 1;

    // Sequence => 01
    $formattedSequence = str_pad($newSequence, 2, '0', STR_PAD_LEFT);

    // Final Format => 26 03 - W - 05 - 01A
    return "{$yearPrefix} {$monthPrefix} - {$eventPrefix} - {$formattedSession} - {$formattedSequence}{$feePrefix}";
}


// if (!function_exists('auth_user')) {
//     function auth_user()
//     {
//         if (\Auth::guard('researchcafe')->check()) {
//             return \Auth::guard('researchcafe')->user();
//         }

//         if (\Auth::guard('admin')->check()) {
//             return \Auth::guard('admin')->user();
//         }

//         return null;
//     }
// }

// if (!function_exists('auth_guard')) {
//     function auth_guard()
//     {
//         if (\Auth::guard('researchcafe')->check()) {
//             return 'researchcafe';
//         }

//         if (\Auth::guard('admin')->check()) {
//             return 'admin';
//         }

//         return null;
//     }
// }



 


