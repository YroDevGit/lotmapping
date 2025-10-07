<?php //route: mark/check

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Map;

$mark = Request::get("mark");

$data = Map::findOne(["marked"=>$mark]);

if(! $data){
    Response::code(202)->send();
}

Response::code(200)->send();
