<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Map Free Draw Direction</title>
    <link rel="stylesheet" href="<?=assets('admin/booking.css')?>">
</head>

<body>
    <div>
        <div align="center" style="position: fixed;z-index:99999;top:5px;color:black;left:5px;">
            <button id="btn">Back to previous page</button>
        </div>
        <div align='center' style="position: fixed;z-index:9999;top:5px;color:black;width:100%;left:0;">
            <h1>Lot Reservation</h1>
        </div>
    </div>
    <input type="color" id="color" value="#ff0000">
    <canvas id="c"></canvas>

    <div class="modal" id="modalx">
        <div class="modal-content">
            <h3 style="color:#fff;margin:0">Lot already owned by:</h3>
            <div style="width: 100%;">
                <div class="form-group">
                    <div id="pphase"></div>
                    <div id="pblock"></div>
                    <div id="plot"></div>
                    <div id="pname"></div>
                    <div id="pcontact"></div>
                    <div id="paddress"></div>
                    <div id="phomeowner"></div>
                    <div>
                        <a id="showdirection" style="color: blue;cursor:pointer;">Show Direction</a>
                    </div>
                </div>

                <div style="display:flex;gap:10px">
                    <button id="closeBtnx">Close</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal" id="modal">
        <div class="modal-content">
            <h3 style="color:#fff;margin:0">Enter client details</h3>
            <form id="bookingform">
                <div style="width: 100%;">
                    <div class="form-group">
                        <div id="dphase"></div>
                        <div id="dblock"></div>
                        <div id="dlot"></div>
                        <div>
                            <a id="showdirection1" style="color: blue;cursor:pointer;">Show Direction</a>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="">Fullname: <span class="err" id="efullname"></span></label>
                        <input type="text" name="fullname" id="fullname" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Contact: <span class="err" id="econtact"></span></label>
                        <input type="text" name="contact" id="contact" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Address: <span class="err" id="eaddress"></span></label>
                        <input type="text" name="address" id="address" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Homeowner: <span class="err" id="ehomeowner"></span></label>
                        <select class="form-control" name="homeowner" id="homeowner">
                            <option value="YES">YES</option>
                            <option value="NO">NO</option>
                        </select>
                    </div>
                </div>
                <canvas style="display: none;" id="modalMap"></canvas>
                <div style="display:flex;gap:10px">
                    <button id="closeBtn">Close</button>
                    <button type="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        let image = '<?= assets("map.png") ?>';
    </script>

    <?= import_packages("tyrax", "twal", "ctr", "loading") ?>
    <?=import_script("admin/booking")?>
</body>

</html>