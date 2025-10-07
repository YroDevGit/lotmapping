<?php //route: nav/add

//Add codes here...
use Classes\Request;
use Classes\Response;
use Tables\Map;
use Tables\Direction;
use Classes\Hash;

$house = Request::post("house");
$marked = Request::post("marked");
$from = Request::post("from");
$path = Request::post("path");
$phase = Request::post("phase");
$block = Request::post("block");
$lot = Request::post("lot");

if (!$phase) {
    Response::code(405)->message("Phase is required")->send();
}
if (!$block) {
    Response::code(405)->message("Block is required")->send();
}
if (!$lot) {
    Response::code(405)->message("Lot is required")->send();
}

$findHouse = Map::findOne(["marked" => $marked]);

db_start();
try {
    if ($findHouse) {
        $mapid = $findHouse['id'];

        $updated = Map::update(["id" => $mapid], [
            "phase" => $phase,
            "block" => $block,
            "lot" => $lot,
        ]);

        if ($path && $from) {
            Direction::update(["map" => $mapid], [
                "from" => $from,
                "path" => $path,
            ]);
        }
        db_commit();
        Response::code(200)->message("Direction updated")->var(["id" => $mapid, "updated" => $updated])->send();
    }

    $map = Map::create([
        "marked" => $marked,
        "phase" => $phase,
        "block" => $block,
        "lot" => $lot,
        "house" => $house ?? Hash::encrypt($marked)
    ]);

    $mapID = $map->_id();

    Direction::insert([
        "map" => $mapID,
        "from" => $from,
        "path" => $path
    ]);

    db_commit();
    Response::code(200)->message("Success")->send();
} catch (Throwable $e) {
    db_rollback();
    Response::code(500)->message("DB Error" . $e->getMessage())->send();
}
