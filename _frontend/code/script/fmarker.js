addEventListener("DOMContentLoaded", async () => {
    LOADING.load(true);
    setTimeout(() => {
        LOADING.load(false)
    }, 5000);
    const c = document.getElementById('c'),
        x = c.getContext('2d'),
        picker = document.getElementById('color');
    const modal = document.getElementById('modal'),
        modalMap = document.getElementById('modalMap');
    const mx = modalMap.getContext('2d');
    const closeBtn = document.getElementById('closeBtn'),
        saveBtn = document.getElementById('saveBtn');
    let currentMark = null,
        isDrawing = false,
        pathPoints = [];
    const img = new Image();
    img.crossOrigin = "anonymous";
    img.src = map;

    function floodFill(cx, cy, color = "#ff0000") {
        const [r, g, b] = [parseInt(color.slice(1, 3), 16), parseInt(color.slice(3, 5), 16), parseInt(color.slice(5, 7), 16)];
        const d = x.getImageData(0, 0, c.width, c.height),
            p = d.data;
        const si = (cy * c.width + cx) * 4;
        const sr = p[si],
            sg = p[si + 1],
            sb = p[si + 2];
        const q = [
            [cx, cy]
        ];
        while (q.length) {
            const [x0, y0] = q.pop();
            if (x0 < 0 || x0 >= c.width || y0 < 0 || y0 >= c.height) continue;
            const i = (y0 * c.width + x0) * 4;
            if (p[i] == r && p[i + 1] == g && p[i + 2] == b) continue;
            if (Math.abs(p[i] - sr) > 25 || Math.abs(p[i + 1] - sg) > 25 || Math.abs(p[i + 2] - sb) > 25) continue;
            p[i] = r;
            p[i + 1] = g;
            p[i + 2] = b;
            p[i + 3] = 255;
            q.push([x0 + 1, y0], [x0 - 1, y0], [x0, y0 + 1], [x0, y0 - 1]);
        }
        x.putImageData(d, 0, 0);
    }

    function redrawMarks(marks) {
        marks.forEach(m => {
                    tyrax.get({
                        url: "mark/check",
                        request: {
                            mark: JSON.stringify(m)
                        },
                        response: (send) => {
                            if (send.code == 200) {
                                floodFill(m.x, m.y, "#24e668ff");
                            } else {
                                floodFill(m.x, m.y, "#c7c7c7ff");
                            }
                        }
                    });

                });
    }


    function allMarks() {
        return new Promise((resolve, reject) => {
            tyrax.get({
                url: "mark/get",
                response: (send) => {
                    if (send.code == 200) {
                        let data = [];
                        let sendData = send.data;
                        sendData.forEach(column => {
                            data.push(column.marked);
                        });
                        resolve(JSON.parse("[" + data + "]"));
                    } else {
                        reject([]);
                    }
                }
            })
        });
    }


    img.onload = async () => {
        c.width = img.width;
        c.height = img.height;
        x.drawImage(img, 0, 0);
        const saved = await allMarks();
        if (saved.length) redrawMarks(saved);
    };

    let markedBoxes = await allMarks();


    c.onclick = e => {
        const rect = c.getBoundingClientRect();
        const scaleX = c.width / rect.width;
        const scaleY = c.height / rect.height;
        const cx = Math.floor((e.clientX - rect.left) * scaleX);
        const cy = Math.floor((e.clientY - rect.top) * scaleY);

        let existingMark = markedBoxes.find(m => Math.abs(m.x - cx) <= 10 && Math.abs(m.y - cy) <= 10);

        if (existingMark) {
            currentMark = existingMark;
            localStorage.setItem("selMark", JSON.stringify(currentMark));
            const color = "#fb0000ff";
            floodFill(cx, cy, color);
            const newMark = {
                x: cx,
                y: cy,
                color
            };
            tyrax.get({
                url: "nav/check",
                wait: () => LOADING.load(true),
                done: () => LOADING.load(false),
                request: {
                    marked: JSON.stringify(currentMark)
                },
                response: (send) => {
                    let data = send.data;
                    phase.value = data?.phase ?? 1;
                    block.value = data?.block ?? null;
                    lot.value = data?.lot ?? null;
                    openModal();
                }
            })

        }
    };

    function openModal() {
        modal.classList.add("show");
        modalMap.width = img.width;
        modalMap.height = img.height;
        mx.drawImage(img, 0, 0);
        if (currentMark) {
            mx.beginPath();
            mx.arc(currentMark.x, currentMark.y, 6, 0, Math.PI * 2);
            mx.fillStyle = "red";
            mx.fill();
        }
        pathPoints = [];
    }

    modalMap.addEventListener("mousedown", e => {
        isDrawing = true;
        pathPoints = [];
        const {
            x,
            y
        } = getMousePos(e);
        mx.beginPath();
        mx.moveTo(x, y);
        pathPoints.push({
            x,
            y
        });
    });

    modalMap.addEventListener("mousemove", e => {
        if (!isDrawing) return;
        const {
            x,
            y
        } = getMousePos(e);
        mx.lineTo(x, y);
        mx.strokeStyle = "#003bfbff";
        mx.lineWidth = 3;
        mx.lineCap = "round";
        mx.lineJoin = "round";
        mx.stroke();
        pathPoints.push({
            x,
            y
        });
    });

    modalMap.addEventListener("mouseup", () => isDrawing = false);
    modalMap.addEventListener("mouseleave", () => isDrawing = false);

    function getMousePos(e) {
        const rect = modalMap.getBoundingClientRect();
        const scaleX = modalMap.width / rect.width;
        const scaleY = modalMap.height / rect.height;
        return {
            x: Math.floor((e.clientX - rect.left) * scaleX),
            y: Math.floor((e.clientY - rect.top) * scaleY)
        };
    }

    closeBtn.onclick = () => location.reload();

    saveBtn.onclick = () => {
        let hasDirection = true;
        if (pathPoints.length < 2) {
            hasDirection = false;
        }
        let loc = {
            from: {
                x: currentMark.x,
                y: currentMark.y,
                color: currentMark.color
            },
            path: pathPoints
        };


        let mapDetail = JSON.parse(localStorage.getItem("selMark"));
        let req = {
            marked: JSON.stringify(mapDetail),
            phase: phase.value,
            block: block.value,
            lot: lot.value
        };
        if (hasDirection) {
            req = {
                ...req,
                from: JSON.stringify(loc.from),
                path: JSON.stringify(loc.path)
            }
        }

        tyrax.post({
            url: "nav/add",
            request: req,
            wait: () => LOADING.load(true),
            done: () => LOADING.load(false),
            response: (send) => {
                if (send.code == 200) {
                    twal.ok(send.message).then(() => CTR.reload());
                } else {
                    twal.err(send.message);
                }
            }
        })

    };
});

CTR.click("#btn", () => {
    window.history.back();
});