<?php

namespace App\Controllers;

class HomeController
 
{
    public function index()
    {
      return $this->view('home');

    }  
    
    public function view($route){
        if(file_exists("../resourcess/views/{$route}.php")){
            ob_start();
            include "../resourcess/views/{$route}.php";
            $content = ob_get_clean();

            return ; 

        } else{
            return "el archivo no existe";
        }

    }
    
    } 
 