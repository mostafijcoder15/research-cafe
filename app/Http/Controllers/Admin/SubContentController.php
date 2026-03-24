<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \App\Helpers\PageSL;
use App\Models\ResearchCafe;
use App\Country;
use Carbon\Carbon;
use Auth;
use DB;

class SubContentController extends Controller
{
    public function get(Request $req, $name){


		$carbon=new \Carbon\Carbon;

		$data=[
			'carbon'=>$carbon,
			'name'=>$name
		];

		if($name=="register_member_table"){

            $adminUser = Auth::guard('admin')->user();

            $query = ResearchCafe::where('status',1);

            if($req->search){
                $search = $req->search;
                $query->where(function($q) use ($search){

                    $q->where('first_name','like','%'.$search.'%')
                    ->orWhere('last_name','like','%'.$search.'%')
                    ->orWhereRaw("CONCAT(first_name,' ',last_name) LIKE ?", ['%'.$search.'%'])
                    ->orWhere('email','like','%'.$search.'%')
                    ->orWhere('membership_number','like','%'.$search.'%')
                    ->orWhere('university','like','%'.$search.'%');

                });
            }

            if($req->sort == 'name'){
                $query->orderBy('first_name','ASC');
            }
            elseif($req->sort == 'role'){
                $query->orderBy('current_level','ASC');
            }
            elseif($req->sort == 'university'){
                $query->orderBy('university','ASC');
            }
            else{
                $query->orderBy('created_at','DESC'); // default
            }
            $registeredMemberList = $query->paginate(50);

            $page_sl = new PageSL($registeredMemberList);

            $data = [
                'adminUser' => $adminUser,
                'registeredMemberList' => $registeredMemberList,
                'page_sl' => $page_sl
            ];
        }elseif($name=="edit_member_personal_form"){
            $data['editData']= ResearchCafe::find($req->id);
            $data['countries'] = Country::where('status',1)->orderBy('name','ASC')->get();
        }elseif($name=="edit_member_academic_form"){
            $data['editData']= ResearchCafe::find($req->id);
            $data['countries'] = Country::where('status',1)->orderBy('name','ASC')->get();
        }elseif($name=="member_events_tab"){

        }elseif($name=="member_workshops_tab"){

        }elseif($name=="member_courses_tab"){

        }

		else $name='default';
		//$data['page_sl']=new PageSL($data['chapter_details']);
		return view("research_cafe.cafe_admin.sub_contents.{$name}", $data);

	}
}
