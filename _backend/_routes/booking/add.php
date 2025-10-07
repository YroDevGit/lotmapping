<?php //route: booking/add

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Booking;
use Tables\Member;
use Classes\Validator;

$fullname = Validator::post("fullname")->required()->maxChars(100)->run();
$contact = Validator::post("contact")->required()->run();
$address = Validator::post("address")->required()->maxChars(300)->run();
$homeOwner = Validator::post("homeowner")->required()->in(["YES", "NO"])->run();

$marked = Request::post("marked");

if (Validator::failed()) {
    $errors = Validator::errors(false);
    Response::code(301)->message("Validation failed")->errors($errors)->send();
}

if (! $marked) {
    Response::code(303)->message("Location not detected")->send();
}

db_start();
try {

    $member = Member::insert([
        "fullname" => $fullname,
        "contact" => $contact,
        "address" => $address,
        "homeowner" => $homeOwner,
    ]);

    $memberID = $member->_id();

    Booking::insert([
        "member" => $memberID,
        "date" => now(),
        "map" => $marked,
    ]);

    db_commit();
    Response::code(200)->message("OK")->send();

} catch (Throwable $e) {
    db_rollback();
    Response::code(500)->message($e->getMessage())->send();
}
