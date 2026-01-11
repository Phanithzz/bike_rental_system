<?php

namespace App\Http\Controllers;

use App\Models\StudentPost;
use Illuminate\Http\Request;

class StudentPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     //
    //     return view("index");
    // }

    public function show(){
        
        $post = StudentPost::where("id") ;
        return view("layout.home",["post"=>$post]);
    }
    public function view(){
        $post = StudentPost::where("id") ;
        return view("index",["post"=>$post]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $insert = "INSERT INTO student_tb (id,name,dob,major,age) VALUES (?,?,?,?,?) ";

        return json_encode($insert);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
