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

// function auth_user(){
// 	return \Auth::user();
// }

function auth_user($guard='teacher'){
	return \Auth::guard($guard)->user();
}


if(!function_exists('teacherRefNoGenerate')){

	function teacherRefNoGenerate(){
	    $currentId = \DB::table('users')->where('user_type',2)->count();

	    do{
	    	++$currentId;
	    	$currentIdExist =\DB::table('users')->where('user_type',2)->where('id',$currentId)->exists();
	    }while($currentIdExist);

	    return date('y').intval(date('m')).str_pad($currentId, 3, "0", STR_PAD_LEFT).'R';
	}

}


// if(!function_exists('studentRefNoGenerate')){

// 	function studentRefNoGenerate(){
// 	    $currentId = \DB::table('student_proposals')->count();  
// 	    do{
// 	    	++$currentId;
// 	    	$currentIdExist =\DB::table('student_proposals')->where('id',$currentId)->exists();
// 	    }while($currentIdExist); 
	 
// 	    return date('y').intval(date('m')).str_pad($currentId, 2, "0", STR_PAD_LEFT);
// 	}

// }

if (!function_exists('studentRefNoGenerate')) {
    function studentRefNoGenerate() {
        $year = date('Y');
        $month = date('n'); // 1 to 12 without leading 0
        $prefix = substr($year, -2) . $month; // e.g. '255'

        // Get all refs starting with prefix
        $refs = \DB::table('student_proposals')
            ->where('student_apply_ref', 'like', $prefix . '%')
            ->pluck('student_apply_ref')
            ->toArray();

        $maxCounter = 0;

        foreach ($refs as $ref) {
            $counter = (int) substr($ref, strlen($prefix)); // numeric part after prefix
            if ($counter > $maxCounter) {
                $maxCounter = $counter;
            }
        }

        $newCounter = $maxCounter + 1;

        return $prefix . str_pad($newCounter, 2, '0', STR_PAD_LEFT);
    }
}



// if(!function_exists('proposalRefNoGenerate')){

// 	function proposalRefNoGenerate($student_id){
// 	    $currentId = \DB::table('proposal')->where('student_id',$student_id)->count();

// 	    do{
// 	    	++$currentId;
// 	    	$currentIdExist =\DB::table('proposal')->where('id',$currentId)->exists();
// 	    }while($currentIdExist);

// 	    return str_pad($currentId, 3, "10", STR_PAD_LEFT);
// 	}

// }

if (!function_exists('proposalRefNoGenerate')) {

    function proposalRefNoGenerate($student_id) {
        
        $refList = \DB::table('proposal')
            ->where('student_id', $student_id)
            ->orderBy('proposal_ref', 'asc')
            ->pluck('proposal_ref')
            ->toArray();

        
        if (empty($refList)) {
            return 101;
        }

        $lastRef = max($refList); // highest number

         
        for ($i = 101; $i <= $lastRef; $i++) {
            if (!in_array($i, $refList)) {
                return $lastRef + 1; // return first missing number
            }
        }

		if (!in_array($lastRef, $refList)) {
            return $lastRef;
        } 
        
        return $lastRef + 1;
    }
}




if(!function_exists('name_initials')){
	function name_initials($firstName,$lastName){
		return strtoupper(mb_substr($firstName, 0, 1) . mb_substr($lastName, 0, 1));
	}
}


if(!function_exists('student_proposal')){
	function student_proposal($std_id,$pro_id){

		$apply_checked = \App\StudentProposal::where('student_id',$std_id)->where('proposal_id',$pro_id)->exists();

		if($apply_checked){
			return FALSE;
		}

		return TRUE;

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
        return $user->last_logged_timezone;
    }

    return $default;

}

function utc_to_ltz($time_str, $format='d M Y g:i A', $tz=NULL){

    if(empty($tz)) $tz=local_tz();

    return \Carbon\Carbon::parse(
        $time_str, 'UTC'
    )->setTimezone($tz)->format($format);

}

function lt_to_utc($time_str, $tz='Asia/Dhaka'){

    return \Carbon\Carbon::parse(
        $time_str, $tz
    )->setTimezone('UTC');

}


if(!function_exists('age_calculator')){
	function age_calculator($birthday=NULL){
		return \Carbon\Carbon::parse($birthday)->diff(\Carbon\Carbon::now())->format('%y years, %m months');
	}
	// %y years, %m months and %d days
}

if(!function_exists('work_experience')){
	function work_experience($start_date =NULL,$end_date =NULL){
		$start_date = new DateTime($start_date);
		$end_date = new DateTime($end_date);
		$interval = $start_date->diff($end_date);
		return $interval->format('%y years');
	}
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

	function res_msg(String $msg, Int $code=200, Array $data=NULL){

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
	string $folder_path=NULL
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

function download_aws_media($aws_media_id, string $suffix=NULL){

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
 
			if(is_int($aws_media)){
				$aws_media=\App\Models\AwsMedia::find($aws_media);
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

function membershipNumber($selectedLevel, $isProfessional =NULL){ 
   
    $year = \Carbon\Carbon::now()->format('Y');
    $yearPrefix = substr($year, 2, 2); // Last two digits of the year   
    
    $totalMemberships = DB::table('research_cafes')
		->whereNotNull('membership_number')
		->count();  
    
    $newSequence = 000 + $totalMemberships + 1; 

    $formattedSequence = str_pad($newSequence, 4, '0', STR_PAD_LEFT);
    $membershipNumber = "{$yearPrefix}0{$selectedLevel}-{$formattedSequence}";  

    return $membershipNumber;
}



 


