<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Doctor;
use App\Models\Department;
use App\Models\CaseStudy;
use App\Models\DepartmentImage;
use Illuminate\Support\Facades\Storage;


class IndexController extends Controller
{
    public function homeIndex(){
        $departments = Department::latest()->paginate(6);
        $services = Service::latest()->paginate(3);
        $doctors = Doctor::get();
        $cases = CaseStudy::where('status','published')->latest()->paginate(6);
        return view('index', compact('departments', 'doctors', 'cases', 'services'));
    }


    public function showServices($slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        return view('services.show', compact('service'));
    }


    public function caseIndexShow($slug){
        $case = CaseStudy::where('slug',$slug)->where('status','published')->firstOrFail();
        return view('manage.study.show', compact('case'));
    }

    public function homeContact(){
        return view('manage.contact');
    }

    public function ourFlow(){
        return view('manage.flow');
    }
    public function welcomeNote(){
        return view('manage.wnote');
    }

    public function aboutUs(){
        return view('manage.aboutus');
    }

    public function ourHistory(){
        return view('manage.history');
    }

    public function ourMission(){
        return view('manage.mission');
    }



    #function for services
    public function ourServices(){
        $services = Service::latest()->cursorPaginate(8);
        return view('services.index', compact('services'));
    }


    public function caseIndexPage(){
        $cases = CaseStudy::where('status','published')->latest()->paginate(21);
        return view('manage.study.index', compact('cases'));
    }

    public function blogIndexPage(){
        return view('manage.blog.index');
    }


    #function for departments
    public function ourDepartements(){
        $departments = Department::latest()->paginate(6);
        return view('depart.index', compact('departments'));
    }




    public function dentalClinic(){
        return view('manage.clinic.dental');
    }

    public function rchClinic(){
        return view('manage.clinic.rch');
    }
}
