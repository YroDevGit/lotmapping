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
    <?=import_packages("tyrax", "loading")?>

    <script>
        let id = "<?= get('id') ?>";

        addEventListener("DOMContentLoaded", async() => {


            function getData(){
                return new Promise((resolve, reject)=>{
                    tyrax.get({
                        url: "direction/getbyid",
                        request: {id: id},
                        wait: ()=> LOADING.load(true),
                        done: ()=> LOADING.load(false),
                        response: (send)=>{
                            if(send.code == 200){
                                resolve(send.data);
                            }else{
                                reject(send.message);
                            }
                        }
                    })
                });
            }
            let details = await getData();
            console.log(details);
            let fr = JSON.parse(details['from']);
            fr['color'] = "red";
            const sampleData = {
                "from": fr,
                "path": JSON.parse(details['path'])
            };

            const canvas = document.getElementById('mapCanvas');
            const ctx = canvas.getContext('2d');
            const img = new Image();
            img.crossOrigin = "anonymous";
            img.src = '<?= assets("map.png") ?>'; // replace with your map image path

            img.onload = () => {
                canvas.width = img.width;
                canvas.height = img.height;
                ctx.drawImage(img, 0, 0);

                // Draw the from point
                ctx.beginPath();
                ctx.arc(sampleData.from.x, sampleData.from.y, 6, 0, Math.PI * 2);
                ctx.fillStyle = sampleData.from.color;
                ctx.fill();

                // Draw the freehand path
                if (sampleData.path.length > 0) {
                    ctx.beginPath();
                    ctx.moveTo(sampleData.path[0].x, sampleData.path[0].y);
                    for (let i = 1; i < sampleData.path.length; i++) {
                        ctx.lineTo(sampleData.path[i].x, sampleData.path[i].y);
                    }
                    ctx.strokeStyle = "#3c00ffff";
                    ctx.lineWidth = 3;
                    ctx.lineCap = "round";
                    ctx.lineJoin = "round";
                    ctx.stroke();
                }
            };
        });
    </script>
</body>

</html>