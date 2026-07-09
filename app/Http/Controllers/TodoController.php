<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TodoController extends Controller
{   
    public $lists = [];

    public function display(){
        $lists = session()->get('lists', []);
        return view('todo', compact('lists'));
    }

    public function add(Request $request)
    {
        $lists = session()->get('lists', []);

        $lists[] = [
            "input" => $request->input('input')
        ];

        session()->put('lists', $lists);

        return redirect()->route('display')
            ->with('success', 'Data added successfully.');
    }
}
