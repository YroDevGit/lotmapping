<?php //route: nav/check

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Map;
use Tables\Booking;

$marked = Request::get("marked");

$find = Map::findOne(["marked"=>$marked]);

if(! $find){
    Response::code(201)->send();
}

Response::code(200)->data($find)->send();
