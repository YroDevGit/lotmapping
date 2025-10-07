<?php //route: nav/get

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Map;
use Tables\Booking;
use Tables\Member;

$marked = Request::get("marked");

$find = Map::findOne(["marked"=>$marked]);

if(! $find){
    Response::code(201)->message("Map error")->var(['marked'=>$marked])->send();
}

$findBooked = Booking::findOne(['map'=>$marked]);
if($findBooked){
    $member = $findBooked['member'];
    $memberDetails = Member::findOne(['id'=>$member]);
    Response::code(202)->message("Selected Lot is not available")->data($find)->var(["owner"=>$findBooked, "member"=>$memberDetails])->send();
}

Response::code(200)->data($find)->send();
