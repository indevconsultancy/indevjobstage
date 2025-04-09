<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use App\Http\Requests\AuthorRequest;
class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $author = Author::orderBy('id', 'DESC')->paginate(10);  
        return view('admin.author.index',compact('author'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.author.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AuthorRequest $request)
    {
        $author = new Author;
        $author->name = $request->name;
        $author->about = $request->about;
        if($request->hasFile('logo')){
            $img_logo = $request->file('logo');
            $fileName_img_logo = "img-" . time() . '-' . uniqid() . '.' . $img_logo->getClientOriginalExtension();
            $request->logo->storeAs('public/author', $fileName_img_logo);
            $data['logo'] = "" . $fileName_img_logo; 
            if ($data['logo']) {
                $author->logo = $data['logo'];
            }
        }
        $author->email = $request->email;
        $record = $author->save();
        if($record) {  
            request()->session()->flash('success','Author Added successfully.');
               return redirect()->route('author.index');
           } else {
            request()->session()->flash('error','Something went wrong.');
               return redirect()->route('author.create');
           }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Author  $author
     * @return \Illuminate\Http\Response
     */
    public function show(Author $author)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Author  $author
     * @return \Illuminate\Http\Response
     */
    public function edit(Author $author)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Author  $author
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Author $author)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Author  $author
     * @return \Illuminate\Http\Response
     */
    public function destroy(Author $author)
    {
        //
    }
    public function statusChange(Request $request){
        Author::where('id', $request->id)->update(['status' => $request->status]);
}
}
