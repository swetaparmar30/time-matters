<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;
use App\Mail\MeetingMail;
use App\Models\Setting;
use App\Models\HomePageSetting;
use App\Models\ServiceAreas;
use App\Models\LocationPageSetting;
use App\Models\ProductService;
use App\Models\Testimonial;
use App\Models\Slider;
use App\Models\Married;
use App\Models\Article;
use App\Models\GalleryCategory;
use App\Models\SidebarWidget;
use App\Models\GarageDoor;
use App\Models\Garageservice;
use App\Models\CommentSetting;
use App\Models\Comment;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use App\Models\Page;
use App\Models\Faq;
use App\Models\CollectionsImage;
use App\Models\Collection;
use App\Models\ClientLogo;
use App\Models\Apisetting;
use App\Models\Location;
use App\Models\ProjectGallery;
use App\Models\Loadingdockdoor;
use App\Models\Hollowmetaldoors;
use App\Models\Sitemap;
use Illuminate\Support\Facades\Route;
use Spatie\Sitemap\Tags\Url;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $home = HomePageSetting::first();
        $testimonial = json_decode($home->testimonial);
        $testimonials = Testimonial::where('is_featured', 1)->take(20)->inRandomOrder()->get();
        return view('frontend.home',compact('home','testimonial','testimonials'));
    }
    public function about()
    {

        return view('frontend.about');
    }
    public function service()
    {

        return view('frontend.service');
    }
    public function memberAccess()
    {

        return view('frontend.memberAccess');
    }
    public function resources()
    {

        return view('frontend.resources');
    }
   
    public function contact()
    {

        return view('frontend.contact');
    }

    public function vendorManagement(){
        return view('frontend.service.vendor-management-solutions');
    }
   
   
}
