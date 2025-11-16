<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomeBanner;

class AdminHomeBannerController extends Controller
{
    public function index()
    {
        $home_banners = HomeBanner::orderBy('order', 'asc')->get();
        return view('admin.home_banner.index', compact('home_banners'));
    }

    public function create()
    {
        return view('admin.home_banner.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'heading' => 'required',
            'subheading' => 'required',
            'event_date' => 'required',
            'event_time' => 'required',
            'background' => 'required|image|mimes:jpg,jpeg,png,gif|max:2024',
        ]);

        $home_banner = new HomeBanner();

        $final_name = 'home_banner_'.time().'.'.$request->background->extension();
        $request->background->move(public_path('uploads'), $final_name);
        
        $home_banner->background = $final_name;
        $home_banner->heading = $request->heading;
        $home_banner->subheading = $request->subheading;
        $home_banner->text = $request->text;
        $home_banner->event_date = $request->event_date;
        $home_banner->event_time = $request->event_time;
        $home_banner->status = $request->status ?? 'active';
        $home_banner->order = HomeBanner::max('order') + 1;
        $home_banner->save();

        return redirect()->route('admin_home_banner_index')->with('success','Banner added successfully!');
    }

    public function edit($id)
    {
        $home_banner = HomeBanner::findOrFail($id);
        return view('admin.home_banner.edit', compact('home_banner'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'heading' => 'required',
            'subheading' => 'required',
            'event_date' => 'required',
            'event_time' => 'required',
        ]);

        $home_banner = HomeBanner::findOrFail($id);

        if($request->background) {
            $request->validate([
                'background' => 'image|mimes:jpg,jpeg,png,gif|max:2024',
            ]);
            $final_name = 'home_banner_'.time().'.'.$request->background->extension();
            $request->background->move(public_path('uploads'), $final_name);
            
            if(file_exists(public_path('uploads/'.$home_banner->background))) {
                unlink(public_path('uploads/'.$home_banner->background));
            }
            $home_banner->background = $final_name;
        }
        
        $home_banner->heading = $request->heading;
        $home_banner->subheading = $request->subheading;
        $home_banner->text = $request->text;
        $home_banner->event_date = $request->event_date;
        $home_banner->event_time = $request->event_time;
        $home_banner->status = $request->status ?? 'active';
        $home_banner->order = $request->order ?? $home_banner->order;
        $home_banner->save();

        return redirect()->route('admin_home_banner_index')->with('success','Banner updated successfully!');
    }

    public function delete($id)
    {
        $home_banner = HomeBanner::findOrFail($id);
        
        if(file_exists(public_path('uploads/'.$home_banner->background))) {
            unlink(public_path('uploads/'.$home_banner->background));
        }
        
        $home_banner->delete();

        return redirect()->route('admin_home_banner_index')->with('success','Banner deleted successfully!');
    }
}