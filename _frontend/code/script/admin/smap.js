addEventListener("DOMContentLoaded", async () => {


    function getData() {
        return new Promise((resolve, reject) => {
            tyrax.get({
                url: "direction/getbyid",
                request: { id: id },
                wait: () => LOADING.load(true),
                done: () => LOADING.load(false),
                response: (send) => {
                    if (send.code == 200) {
                        resolve(send.data);
                    } else {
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
    img.src = image;

    img.onload = () => {
        canvas.width = img.width;
        canvas.height = img.height;
        ctx.drawImage(img, 0, 0);

        ctx.beginPath();
        ctx.arc(sampleData.from.x, sampleData.from.y, 6, 0, Math.PI * 2);
        ctx.fillStyle = sampleData.from.color;
        ctx.fill();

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