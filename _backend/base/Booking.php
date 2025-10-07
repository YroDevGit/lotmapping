<?php 
namespace Tables;
use Classes\BaseTable;

class Booking extends BaseTable {
    
    protected $table = "booking";

    protected $fillable = [];

    protected $guarded = [];

    protected $hidden = [];

    protected $timestamps = true;
}
?>