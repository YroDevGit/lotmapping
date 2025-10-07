<?php //route: mark/registered

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Map;

$all = Map::getAll();

Response::code(200)->data($all)->send();

