<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    function list() {
        # sql --> SELECT * FROM todo ORDER BY status
        $data = Todo::orderBy('status')->get();

        return view('todo/list', compact('data'));
    }

    function store(Request $request) {
        $description = $request->description; // $_POST['description']

        $todo = new Todo;
        $todo->description = $description;
        $todo->status = "";
        if ($todo->save()) {
            return redirect()->back();
        } else {
            die('Error');
        }

    }

    function done($id) {
        # sql --> SELECT * FROM todo WHERE id = $id LIMIT 1;
        $todo = Todo::where('id', $id)->first();
        $todo->status = "DONE";

        if ($todo->save()) {
            return redirect()->back();
        } else {
            die('Error');
        }
    }

    function delete($id) {
        $todo = Todo::where('id', $id)->first();

        if ($todo->delete()) {
            return redirect()->back();
        } else {
            die('Error');
        }
    }
}
