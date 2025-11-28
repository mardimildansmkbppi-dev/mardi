<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ListTodo;

class ListController extends Controller
{
    public function index()
    {
        $lists = ListTodo::with('tasks')->get();
        return view('index', compact('lists'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

       ListTodo::create([
            'name' => $request->name
        ]);

        return redirect()->back();
    }
}