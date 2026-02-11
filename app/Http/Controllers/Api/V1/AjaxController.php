<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Score;
use App\User;
use Illuminate\Support\Facades\Hash;


class AjaxController extends Controller
{


    public function post(Request $req, $name){

        if($name=="cafe_sigin_form_validation"){

            if (empty($req->email) || empty($req->password)) {
                return response(['msg' => 'Email and password are required.'], 403);
            }

            $adminUser = Admin::where('email', $req->email)->where('type', 2)->first();

            if (!$adminUser) {
                return response(['msg' => 'Unknown Email address!'], 403);
            }

            if ($adminUser && $adminUser->status == 0) {
                return response(['msg' => 'This account is not yet activated'], 403);
            }

            if (!Hash::check($req->password, $adminUser->password)) {
                return response(['msg' => 'Invalid password'], 403);
            }

            if ($adminUser) {
                return response([
                    'msg' => 'Admin validation success',
                    'type' => 'admin'
                ]);
            }

        }
    }
}
