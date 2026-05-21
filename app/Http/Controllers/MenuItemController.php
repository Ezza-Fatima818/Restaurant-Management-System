<?php

namespace App\Http\Controllers;

use App\Models\menu_items;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
public function view(){
    return view('menu.form');
}

    public function store(Request $request){
        //dd($request);
        $stone = new menu_items;
        $stone->name = $request->name;
        $stone->description = $request->description;

        $stone->price=$request->price;
        $stone->save();
        return redirect()->back();
        
    }
    public function list(){
        $list=menu_items::all();
        return view('menu.list',compact('list'));}

public function delete(Request $request){
        $item = menu_items::findOrFail($request->id); // ✅ Find item by ID
        $item->delete();

        return redirect()->route('menuitems.list')->with('success', 'Item deleted.');
    }
    public function home()
{
    return view('first.home'); // Loads resources/views/home.blade.php
}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
   
    /**
     * Display the specified resource.
     */
    public function show(MenuItem $menuItem)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MenuItem $menuItem)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MenuItem $menuItem)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MenuItem $menuItem)
    {
        //
    }
}
