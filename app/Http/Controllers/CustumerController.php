<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\custumers;
class CustumerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $custumers =custumers::all();
        return view('custumers.index', compact('custumers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $custumers = custumers::all();
        return view('custumers.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);
        //proses simpan data
        custumers::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address'=> $request->address,
        ]);
        
        return redirect()->route('customer.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show ($id)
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
        //
        $dataeditcustomer = custumers::find($id);
        return view('custumers.edit', compact('dataeditcustomer'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'address'=>'nullable|string',
        ]);
        $updatedata = custumers::findOrFail($id);
        $updatedata->update([
            'name'=>$request->name,
            'phone'=>$request->phone,
            'address'=>$request->address,
        ]);

        return redirect()->route('customer.index');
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
        custumers::where('custumer_id', $id)->delete();
        return redirect()->route('customer.index');
    }
}