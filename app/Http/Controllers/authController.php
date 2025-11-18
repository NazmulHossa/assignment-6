<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class authController extends Controller
{
    private $usersFile='users.json';
    private $sessionsFile='session.json';


    public function register(){

    }

    //helpers
    private function readUsers(){
        return json_decode(file_get_contents(base_path($this->usersFile)),true) ?: [];
    }

    private function writeUsers($data){
        file_put_contents(base_path($this->usersFile),json_encode($data,JSON_PRETTY_PRINT));
    }

    private function readSessions(){
        return json_decode(file_get_contents(base_path($this->sessionsFile)),true) ?: [];
    }
    private function writeSessions($data){
        file_put_contents(base_path($this->sessionsFile),json_encode($data,JSON_PRETTY_PRINT));
    }

}
