<?php //route: booking/get

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Booking;

$mark = Request::get("mark");

$findBooking = Booking::findOne([
    "map" => $mark
]);

if($findBooking){
    Response::code(401)->message("Booked already")->send();
}

Response::code(200)->var(["mark"=>$mark])->send();