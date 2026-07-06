<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = DB::table('users')->simplePaginate(8);

        // $data = DB::table('users')->get();

        // $data = DB::table('users')
        // ->select('name','email')->get();

        // $data = DB::table('users')
        // ->where('age','=',25)->get();

        // $data = DB::table('users')
        // ->where('city','delhi')
        // ->where('status',1)->get();

        // $data = DB::table('users')
        // ->where('age','>',25)->get();

        // $data = DB::table('users')
        // ->where('age','>=',25)
        // ->where('salery','<',50000)->get();

        // $data = DB::table('users')
        // ->where('city','delhi')
        // ->orWhere('city','mumbai')->get();

        // $data = DB::table('users')
        // ->whereIn('city',['delhi','mumbai','Pune'])->get();

        // $data = DB::table('users')
        // ->whereBetween('age',[25,30])->get();

        // return $data;
        return view('/users', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('/insert');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        DB::table('users')->insert($request->validated() + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('user.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = DB::table('users')->where('id',$id)->first();
        return view('/singleuser',compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $data = DB::table('users')->where('id',$id)->first();
        return view('/updateuser',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        DB::table('users')->where('id',$id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'age' => $request->age,
            'city' => $request->city,
            'salery' => $request->salery,
            'status' => $request->status,
            'updated_at' => now()
        ]);
        return redirect()->route('user.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('users')->where('id',$id)->delete();
        return redirect()->route('user.index');

    }
}
