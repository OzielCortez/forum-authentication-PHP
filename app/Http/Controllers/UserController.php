<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $users = User::all();
        if(!$users){
            return response()->json(['message' => 'No hay usuarios registrados'],404);
        }
        return response()->json($users, 200);
    }

    public function show($id){
        $user = User::with('posts')->find($id);
        if(!$user){
            return response()->json(['message'=>'Usuario no existente'], 404);
        }
        return response()->json($user, 200);
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255'
        ]);
        $user = User::create($request->all());
        return response()->json($user, 200);
    }

    public function update(Request $request, $id){
        $user = User::find($id);
        if(!$user){
            return response()->json(['message'=>'No existe el usuario'], 200);
        }
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,'.$id,
            'post_id' => 'sometimes|required|exists:posts'
        ]);
        $user->update($request->all());
        return response()->json($user, 200);
    }
    
    public function destroy($id){
        $user = User::find($id);
        if(!$user){
            return response()->json(['message'=>'No se encontro el usuario'], 404);
        }
        $user->delete($id);
        return response()->json(['message'=>'Se ha eliminado correctamente'], 200);
    }

    public function userPosts($id){
        $user = User::find($id);
        if(!$user){
            return response()->json(['message'=>'Usuario no existente'], 200);
        }
        $posts = $user->posts;
        if(!$posts){
            return response()->json(['message'=>'No ha realizado posts'],200);
        }
        return response()->json($posts, 200);
    }
    //
}
