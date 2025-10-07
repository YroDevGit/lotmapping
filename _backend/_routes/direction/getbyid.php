<?php //route: direction/getbyid

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Direction;

$id = Request::get("id");

$find = Direction::findOne(['id'=>$id]);

if(! $find){
    Response::code(404)->message("direction not found.!")->send();
}

Response::code(200)->data($find)->send();