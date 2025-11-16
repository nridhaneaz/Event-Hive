<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\ScheduleDay;
use App\Models\Sponsor;
use App\Models\Speaker;
use App\Models\Package;
use App\Models\Subscriber;
use App\Models\Ticket;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Video;
use App\Models\Organizer;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function dashboard()
    {    
        $total_users = User::count();
        $total_testimonials = Testimonial::count();   
        $total_schedule_days = ScheduleDay::count();
        $total_sponsors = Sponsor::count();
        $total_speakers = Speaker::count();
        $total_packages = Package::count();
        $total_subscribers = Subscriber::count();
        $total_tickets = Ticket::count();
        $total_photos = Photo::count();
        $total_posts = Post::count();
        $total_videos = Video::count();
        $total_organizers = Organizer::count();
        $total_attendees= User::count();
         
        $tickets = Ticket::with(['package','user'])->orderBy('id','desc')->get()->take(3);

        return view('admin.dashboard',compact('total_users','total_testimonials','total_schedule_days','total_sponsors','total_speakers','total_packages','total_subscribers','total_tickets','total_photos','total_posts','total_videos','total_organizers','tickets','total_attendees' ));
    }
}
