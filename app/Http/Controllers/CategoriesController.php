<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Categories; //nama modelnya harus sesuai

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {//untuk menampilkan data
        //
        $categories = Categories::all(); //mengambil semua data dari tabel categories
    return view('categories.index', compact('categories')); //mengambil data dan menampilkannya di view
    }

    /**
     *  Showthe orm for creating a new resource.f
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $categories = Categories::all();
        return view('categories.create');    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
        ]);
        //proses simpan data
        Categories::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);
        
        return redirect()->route('category.index');
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //untuk menampilkan form edit data
        $dataeditcategory = Categories::find($id);
        return view('categories.edit', compact('dataeditcategory'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id . ',categorie_id',
            'description' => 'nullable|string',
        ]);
        $updatedata = Categories::findOrFail($id);
        $updatedata->update([
            'name'=>$request->name,
            'description'=>$request->description
        ]);
        return redirect()->route('category.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        Categories::where('categorie_id', $id)->delete();
        return redirect()->route('category.index');
    }
}