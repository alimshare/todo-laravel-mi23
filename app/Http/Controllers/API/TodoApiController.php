<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoApiController extends Controller
{
    function list() {
        $daftarTodo = Todo::select('id', 'description', 'status')->get();
        return response()->json($daftarTodo);
    }

    function add(Request $request) {

        if (empty($request->description)) {
            return response()->json(['status'=>'0', 'message'=>'deskripsi tidak boleh kosong']);
        }

        $todo = Todo::create($request->all());

        if ($todo) {
            return response()->json(['status'=>'1', 'message'=>'tambah berhasil', 'data'=>$todo]);
        } else {
            return response()->json(['status'=>'0', 'message'=>'tambah gagal']);
        }
    }

    function update(Request $request, $id){
 
        if (empty($request->status)) {
            return response()->json(['status'=>'0','message'=>'status tidak boleh kosong']);
        }

        $todo = Todo::find($id);
        if (!$todo) {
            return response()->json(['status'=>'0', 'message'=>'todo tidak ditemukan']);
        }

        $todo->status = $request->status;

        if ($todo->save()) {
            return response()->json(['status'=>'1', 'message'=>'update berhasil', 'data'=>$todo]);
        } else {
            return response()->json(['status'=>'0', 'message'=>'update gagal']);
        }
    }

    function delete($id){
        $todo = Todo::find($id);
        if (!$todo) {
            return response()->json(['status'=>'0', 'message'=>'todo tidak ditemukan']);
        }

        if ($todo->delete()) {
            return response()->json(['status'=>'1', 'message'=>'delete berhasil']);
        } else {
            return response()->json(['status'=>'0', 'message'=>'delete gagal']);
        }
    }
}
