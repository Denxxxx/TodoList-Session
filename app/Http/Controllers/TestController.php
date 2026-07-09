<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;

class TestController extends Controller
{
    public function showData(Request $request){

        $search = Test::when($request->search, function($query)use($request){
            return $query->whereAny([
                'first_name', 'last_name', 'email'
            ], $request->search);
        })->paginate(4);

        return view('test', compact('search'));
    }

    public function addData(Request $request){
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:tests,email',
        ]);

        Test::create([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'email' => $request->input('email'),
        ]);

        return redirect()->route('test.showData')->with('success', 'Data added successfully.');
    }

    public function editData(Request $request, $id){
        $student = Test::findOrFail($id);

        return view('edit', compact('student'));
    }

    public function updateData(Request $request, $id){
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:tests,email,' . $id,
        ]);

        $student = Test::findOrFail($id);
        $student->update([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'email' => $request->input('email'),
        ]);

        return redirect()->route('test.showData')->with('success', 'Data updated successfully.');
    }

    public function deleteData($id){
        $student = Test::findOrFail($id);
        $student->delete();

        return redirect()->route('test.showData')->with('success', 'Data deleted successfully.');
    }
}