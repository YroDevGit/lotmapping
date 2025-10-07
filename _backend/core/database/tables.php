<?php
use Classes\Migration;


Migration::table("authorization",[
    "id" => "@primary",
    "key" => "text",
    "user" => ["int"=>11],
    "status" => ["int"=>1, "default"=>1],
]);

Migration::table("logs",[
    "id" => "@primary",
    "message" => "text",
    "type" => ["varchar"=>"20"],
]);

Migration::table("user", [
    "id" => "@primary",
    "username" => "varchar",
    "password" => "varchar",
    "fullname" => "varchar",
    "status" => ["int"=>11, "default"=>1],
]);


Migration::table_ts("mark",[
    "id"=> "@primary",
    "marked" => "text",
    "status" => ["int"=>11, "default"=>1]
]);

Migration::table_ts("map",[
    "id"=> "@primary",
    "marked" => "text",
    "house" => "varchar",
    "phase" => "varchar",
    "block" => "varchar",
    "lot" => "varchar",
    "status" => ["int"=>11, "default"=>1]
]);

Migration::table_ts("direction", [
    "id" => "@primary",
    "map" => "int",
    "from" => "text",
    "path" => "text",
    "status" => ["int"=>11, "default"=>1]
]);


Migration::table_ts("member", [
    "id" => "@primary",
    "fullname" => "varchar",
    "contact" => "varchar",
    "address" => "varchar",
    "homeowner" => "varchar",
    "status" => ["int"=>11, "default"=>1]
]);


Migration::table_ts("booking", [
    "id" => "@primary",
    "member" => "int",
    "date" => "datetime",
    "map" => "text",
    "status" => ["int"=>11, "default"=>1]
]);


