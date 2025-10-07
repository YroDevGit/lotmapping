<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage map</title>
    <link rel="stylesheet" href="<?=assets('admin/fmarker.css')?>">
</head>

<body>
    <div>
        <div align="center" style="position: fixed;z-index:99999;top:5px;color:black;left:5px;">
            <button id="btn">Back to previous page</button>
        </div>
        <div align='center' style="position: fixed;z-index:9999;top:5px;color:black;width:100%;left:0;">
            <h1>Lot Management</h1>
        </div>
    </div>
    <input type="color" id="color" value="#ff0000">
    <canvas id="c"></canvas>

    <div class="modal" id="modal">
        <div class="modal-content">
            <h3 style="color:#fff;margin:0">Draw Direction (Freehand)</h3>
            <div style="display: flex;">
                <div class="formcontrol">
                    <div>
                        <label for="" style="color:white;">Phase: </label>
                    </div>
                    <div>
                        <input type="text" name="phase" id="phase" readonly value="1">
                    </div>
                </div>
                <div class="formcontrol">
                    <div>
                        <label for="" style="color:white;">Block: </label>
                    </div>
                    <div>
                        <input type="text" name="block" id="block">
                    </div>
                </div>
                <div class="formcontrol">
                    <div>
                        <label for="" style="color:white;">Lot: </label>
                    </div>
                    <div>
                        <input type="text" name="lot" id="lot">
                    </div>
                </div>
            </div>
            <canvas id="modalMap"></canvas>
            <div style="display:flex;gap:10px">
                <button id="closeBtn">Close</button>
                <button id="saveBtn">Submit Details</button>
            </div>
        </div>
    </div>

    <?= import_packages("tyrax", "twal", "ctr", "loading") ?>
    <script>
        let map = '<?= assets("map.png") ?>';
    </script>
    <?=import_script("fmarker.js")?>
</body>

</html>