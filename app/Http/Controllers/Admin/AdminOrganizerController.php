<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Organizer;
use Illuminate\Validation\Rule;

class AdminOrganizerController extends Controller
{
    public function index()
    {
        $organizers =Organizer::get();
        return view('admin.organizer.index',compact('organizers'));
    }


     public function create()
    {
        return view('admin.organizer.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required'],
            'slug' => ['required','alpha_dash','regex:/^[a-zA-Z-]+$/','unique:organizers'],
            'designation' => ['required'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2024'],
       

        ]);
        $final_name = 'organizer_' . time() . '.' . $request->photo->extension();
        $request->photo->move(public_path('uploads'), $final_name);
        //->photo = $final_name;
        $organizer = new Organizer();
        $organizer->name = $request->name;
        $organizer->slug = $request->slug;
        $organizer->designation = $request->designation;
         $organizer->email = $request->email;
        $organizer->phone = $request->phone;
        $organizer->photo = $final_name;
        $organizer->biography = $request->biography;
        $organizer->address=$request->address;
        $organizer->facebook = $request->facebook;
        $organizer->twitter = $request->twitter;
        $organizer->linkedin = $request->linkedin;
        $organizer->instagram = $request->instagram;
        $organizer->save();
        return redirect()->route('admin_organizer_index')->with('success', ' Organizer is added!');
    }

    public function edit($id)
    {
        $organizer = Organizer::where('id', $id)->first();
        return view('admin.organizer.edit' ,compact('organizer'));
    }

    public function update(Request $request, $id)
    {
        $organizer= Organizer::where('id', $id)->first();
        if (!$organizer) {
            return redirect()->route('admin_organizer_index')->with('error', 'Invalid Organizer!');
        }
        $request->validate([
            'name' => ['required'],
            'slug' => ['required','alpha_dash','regex:/^[a-zA-Z-]+$/',Rule::unique('organizers')->ignore($id)],
            'designation' => ['required'],
            

        ]);
          if($request->photo) {
            $request->validate([
                'photo' => ['image','mimes:jpg,jpeg,png,gif','max:2024'],
            ]);
            $final_name = 'organizer_'.time().'.'.$request->photo->extension();
            $request->photo->move(public_path('uploads'), $final_name);
            unlink(public_path('uploads/'.$organizer->photo));
            $organizer->photo = $final_name;
        }

        $organizer->name = $request->name;
        $organizer->slug = $request->slug;
        $organizer->designation = $request->designation;
         $organizer->email = $request->email;
        $organizer->phone = $request->phone;
        $organizer->biography = $request->biography;
        $organizer->address=$request->address;
        $organizer->facebook = $request->facebook;
        $organizer->twitter = $request->twitter;
        $organizer->linkedin = $request->linkedin;
        $organizer->instagram = $request->instagram;
        $organizer->save();
        return redirect()->route('admin_organizer_index')->with('success', ' Organizer is updated SuccEssfuLLY!');
    }
    public function delete($id)
    
    {
     $organizer = Organizer::where('id', $id)->first();
     unlink(public_path('uploads/'.$organizer->photo));
     $organizer->delete();
     return redirect()->route('admin_organizer_index')->with('success', ' Organizer is deleted SuccEssfuLLY!');
    }


}

