<?php //route: mark/add

//Add codes here...

use Classes\Request;
use Classes\Response;
use Tables\Mark;
use Classes\Tyrux;

$mark = Request::post("mark");

if(! $mark){
    Response::code(404)->message("marked not found.!")->send();
}

$data = Tyrux::post([
    "url"=> "sosemize.alwaysdata.net?be=external/mapping",
    "data" => ["mark"=>$mark],
    "headers" => ["apikey" => "ctr32d3cn7bbvb8b9c763v4b8b827b73fv52"]
]);

Response::code($data['code'])->message($data['message'] ?? "")->send();