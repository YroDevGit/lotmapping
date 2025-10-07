<?php //route: mark/get

//Add codes here...
use Classes\Request;
use Classes\Response;
use Classes\Tyrux;

$data = Tyrux::post([
    "url" =>"sosemize.alwaysdata.net?be=external/getmap",
    "headers" => ["apikey" => "ctr32d3cn7bbvb8b9c763v4b8b827b73fv52"]
]);

Response::code($data['code'])->data($data['data']??[])->send();
