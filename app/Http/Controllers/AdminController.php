<?php

namespace App\Http\Controllers;


use App\Models\Admin;
use App\Http\Requests\AdminRequest;
use App\Http\Requests\UpadeAminRequest;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $Admins=Admin::all();
        return view('dashbord.pages.admins.view' , compact('Admins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('dashbord.pages.admins.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminRequest $request)
    {
        $data=$request->except('_token');
       $data['img'] = $request->file('img')->store("admins" , "public");

       Admin::create($data);
       return to_route('admin.index');

    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        //
        return view('dashbord.pages.admins.edit' , compact('admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpadeAminRequest $request, Admin $admin)
    {
        if($request->hasFile('img')){
            unlink(storage_path("app/public/$admin->img"));
            $data=$request->except('_token' , '_method');
            $data['img']=$request->file('img')->store('admins' ,'public');
            $admin->update($data);

        }else{
            $admin->update($request->except('_token' , '_method'));
        }

        return to_route('admin.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        unlink(storage_path("app/public/$admin->img"));
        $admin->delete();
        return to_route('admin.index');
    }
}
