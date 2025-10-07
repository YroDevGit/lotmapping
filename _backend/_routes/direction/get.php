<?php //route: direction/get

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Direction;
use Tables\Map;

$marked = Request::get("mark");

$findMap = Map::findOne(['marked'=>$marked]);
if(! $findMap){
    Response::code(404)->message("Map not found")->send();
}

$mapID = $findMap['id'];

$data = Direction::findOne(['map'=>$mapID]);

if(! $data){
    Response::code(404)->message("Direction not found.!")->send();
}

$from = $data['from'] ?? null;
$path = $data['path'] ?? null;

if(! $from || ! $path){
    Response::code(404)->message("Direction not set")->send();
}

Response::code(200)->data($data)->send();