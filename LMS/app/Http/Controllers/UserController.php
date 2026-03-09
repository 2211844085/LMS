<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
   public function index(){
    $users=[
        ['id'=>1,'name'=>'ahmed'],
        ['id'=>2,'name'=>'moha']
    ];
  return response()->json($users);
   }
}