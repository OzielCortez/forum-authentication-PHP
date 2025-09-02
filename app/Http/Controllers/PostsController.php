<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posts;

class PostsController extends Controller
{
    public function index(){
        $posts = Posts::all();
        if(!$posts){
            return response()->json(['message'=>'No hay posts aun'], 200);
        }
        return response()->json($posts, 200);
    }
    //
}
