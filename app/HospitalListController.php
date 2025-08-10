<?php

namespace App\Http\Controllers;
use App\Models\HospitalList;
use Illuminate\Http\Request;
use Throwable;

class HospitalListController extends Controller
{
    public function hospitalList(Request $request) {
        try {

            $query = HospitalList::query();

            // search condition
            if($request->has('search') && !empty($request->search)) {
                $query->where('name', 'like', '%'.$request->search.'%');
            }


            $hospitalList = $query->orderBy('id', 'desc')->paginate(10);

            if($request->ajax()) {
                return view('frontend.pages.hospital.hospital-list-data',compact('hospitalList'))->render();
            }
            
            return view('frontend.pages.hospital.hospital-list',compact('hospitalList'));

        } catch(\Throwable $e) {
            return abort(500, 'something went wrong. please try again later');

        }
    }

    public function hospitalListDetail($slug) {
        try {
            $formeetedSlug = str_replace('-', ' ', $slug);
            $hospital = HospitalList::where('slug', $formeetedSlug)->first();
            if(!$hospital){
                abort(404, 'Hospital not found');
            }
            return view('frontend.pages.hospital.hospital-detail',compact('hospital'));
        } catch (\Throwable $e) {
            return abort(500, 'something went wrong. please try again later');
        }
    }

    
}
