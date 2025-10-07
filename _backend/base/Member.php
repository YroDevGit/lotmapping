<?php 
namespace Tables;
use Classes\BaseTable;

class Member extends BaseTable {
    
    protected $table = "member";

    protected $fillable = [];

    protected $guarded = [];

    protected $hidden = [];

    protected $timestamps = true;
}
?>