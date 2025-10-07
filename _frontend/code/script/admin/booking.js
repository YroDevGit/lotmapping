addEventListener("DOMContentLoaded", async () => {
    LOADING.load(true);
    setTimeout(() => {
        LOADING.load(false);
    }, 3000);
    const c = document.getElementById('c'),
        x = c.getContext('2d'),
        picker = document.getElementById('color');
    const modal = document.getElementById('modal');
    const modalx = document.getElementById('modalx');
    const modalMap = document.getElementById('modalMap');
    const mx = modalMap.getContext('2d');
    const closeBtn = document.getElementById('closeBtn');
    let currentMark = null;

    const img = new Image();
    img.crossOrigin = "anonymous";
    img.src = image;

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
                url: "booking/get",
                request: {
                    mark: JSON.stringify(m)
                },
                response: (send) => {
                    if (send.code == 200) {
                        floodFill(m.x, m.y, "#24e668ff");
                    } else {
                        floodFill(m.x, m.y, "#ff4e4eff");
                    }
                }
            });

        });
    }

    function allMarks() {
        return new Promise((resolve, reject) => {
            tyrax.get({
                url: "mark/registered",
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
                url: "nav/get",
                wait: () => LOADING.load(true),
                done: () => LOADING.load(false),
                request: {
                    marked: JSON.stringify(currentMark)
                },
                response: (send) => {
                    if (send.code == 200) {
                        let phase = send?.data?.phase ?? "N/A";
                        let block = send?.data?.block ?? "N/A";
                        let lot = send?.data?.lot ?? "N/A";
                        CTR.set_html("#dphase", `Phase: ${phase}`);
                        CTR.set_html("#dblock", `Block: ${block}`);
                        CTR.set_html("#dlot", `Lot: ${lot}`);
                        openModal();
                    } else if (send.code == 202) {
                        let member = send.member;
                        let phase = send?.data?.phase ?? "N/A";
                        let block = send?.data?.block ?? "N/A";
                        let lot = send?.data?.lot ?? "N/A";
                        CTR.set_html("#pphase", `Phase: ${phase}`);
                        CTR.set_html("#pblock", `Block: ${block}`);
                        CTR.set_html("#plot", `Lot: ${lot}`);
                        CTR.set_html("#pname", `Fullname: ${member.fullname}`);
                        CTR.set_html("#pcontact", `Contact: ${member.contact}`);
                        CTR.set_html("#paddress", `Address: ${member.address}`);
                        CTR.set_html("#phomeowner", `Homeowner: ${member.homeowner}`);
                        openModalx();
                    } else {
                        twal.err(send.message);
                    }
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

    function openModalx() {
        modalx.classList.add("show");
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
    closeBtnx.onclick = () => location.reload();
});

CTR.submit("#bookingform", (data) => {
    CTR.set_html(".err", '');
    data.append("marked", localStorage.getItem("selMark"));
    tyrax.post({
        url: "booking/add",
        request: data,
        wait: () => LOADING.load(true),
        done: () => LOADING.load(false),
        response: (send) => {
            if (send.code == 200) {
                twal.ok("Booking set").then(() => CTR.reload());
            }
            if (send.code == 301) {
                let errors = send.errors;
                for (let x in errors) {
                    CTR.set_html(`e${x}`, "*" + errors[x]);
                }
            }
        }
    })
});

CTR.click("#showdirection", () => {
    showDirection();
});

CTR.click("#showdirection1", () => {
    showDirection();
});


function showDirection() {
    let marked = localStorage.getItem("selMark");
    tyrax.get({
        url: "direction/get",
        request: {
            mark: marked
        },
        wait: () => LOADING.load(true),
        done: () => LOADING.load(false),
        response: (send) => {
            if (send.code == 404) {
                twal.err(send.message);
            } else if (send.code == 200) {
                let data = send.data;
                let id = data.id;
                window.open("?page=admin/smap?id=" + id, "popup", "width=600,height=400,left=200,top=100");
            }
        }
    });
}

CTR.click("#btn", () => {
    window.history.back();
});