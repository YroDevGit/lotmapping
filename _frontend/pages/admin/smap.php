<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Map with Sample Drawing</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #111;
            margin: 0
        }

        canvas {
            border-radius: 8px;
            max-width: 100%;
            height: auto;
            box-shadow: 0 0 10px #000;
            cursor: default
        }
    </style>
</head>

<body>
    <canvas id="mapCanvas"></canvas>

    <script>
        let image = '<?= assets("map.png") ?>';
    </script>
    <script>
        let id = "<?= get('id') ?>";
    </script>

    <?= import_packages("tyrax", "loading") ?>
    <?=import_script("admin/smap")?>


</body>

</html>