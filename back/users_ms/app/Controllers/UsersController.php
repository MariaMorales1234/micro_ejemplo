<?php
namespace App\Controllers;

use App\Models\User;
use Exception;

class UsersController{
    public function login($username, $password)
    {
        $row = User::where('userName', $username)
        ->where('password', $password)
        ->first(); //el first devuelve el primero
        if(empty($row)){
            throw new Exception("user null", 1);
        }
        return $row->toJson();
    }

    public function getUsers(){
        $rows = User::all();
        if(count($rows)==0){
            return null;
        }
        return $rows->toJson();
    }
}
?>