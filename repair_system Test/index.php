<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICT Helpdesk | PTP GSP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --ptt-blue: #0056b3; --ptt-orange: #ff8c00; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Sarabun", sans-serif; background: radial-gradient(circle at top right, #f8f9fa, #eef2f7); min-height: 100vh; }
        .navbar { background: rgba(0, 86, 179, 0.85) !important; backdrop-filter: blur(15px); border-bottom: 3px solid var(--ptt-orange); }
        .hero-section { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); border-radius: 24px; padding: 30px; box-shadow: 0 8px 32px rgba(0,0,0,0.05); border: 1px solid rgba(255, 255, 255, 0.3); position: relative; }
        .ptt-logo { width: 60px; position: absolute; top: 15px; left: 15px; }
        .role-btn { border: 2px solid #ddd; border-radius: 12px; transition: 0.3s; cursor: pointer; text-align: center; background: #fff; }
        .btn-check:checked + .role-btn { border-color: var(--ptt-blue); background: #e7f1ff; color: var(--ptt-blue); font-weight: bold; }
        .chat-container { height: 350px; overflow-y: auto; display: flex; flex-direction: column; background: #fbfbfd; padding: 20px; border-radius: 15px; }
        .msg { max-width: 80%; padding: 12px 18px; border-radius: 18px; margin-bottom: 12px; font-size: 0.95rem; }
        .msg-user { background: #0071e3; color: white; align-self: flex-end; border-bottom-right-radius: 4px; }
        .msg-admin { background: #e8e8ed; color: #1d1d1f; align-self: flex-start; border-bottom-left-radius: 4px; }
        .status-card { position: relative; border-radius: 20px !important; border: none !important; transition: 0.3s; background: rgba(255, 255, 255, 0.8); }
        .status-card:hover { transform: translateY(-5px); box-shadow: 0 12px 24px rgba(0,0,0,0.1) !important; }
        .noti-dot { position: absolute; top: 10px; right: 10px; width: 15px; height: 15px; background: #ff3b30; border-radius: 50%; border: 2px solid #fff; animation: pulse 2s infinite; display: none; z-index: 10; }
        @keyframes pulse { 0% { scale: 1; opacity: 1; } 50% { scale: 1.3; opacity: 0.7; } 100% { scale: 1; opacity: 1; } }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-4 shadow sticky-top">
    <div class="container"><a class="navbar-brand fw-bold" href="#">🏢 PTT ICT HELPDESK (PTP)</a></div>
</nav>

<div class="container pb-5">
    <div class="hero-section mb-5 shadow-sm text-center">
        <img src="PTT-Logo-1978.png" class="ptt-logo" alt="PTT Logo">
        
        <h2 class="text-primary fw-bold mb-4">📢 แจ้งซ่อมอุปกรณ์ ICT</h2>
        <div class="row g-3 mt-1 text-start">
            <div class="col-12">
                <label class="fw-bold mb-2 small text-muted">1. ประเภทผู้แจ้ง</label>
                <div class="row g-2">
                    <div class="col-6 col-md-3"><input type="radio" name="role" id="r1" value="พนักงาน" class="btn-check" checked><label class="btn role-btn w-100 p-2" for="r1">พนักงาน</label></div>
                    <div class="col-6 col-md-3"><input type="radio" name="role" id="r2" value="แม่บ้าน" class="btn-check"><label class="btn role-btn w-100 p-2" for="r2">แม่บ้าน</label></div>
                    <div class="col-6 col-md-3"><input type="radio" name="role" id="r3" value="นักศึกษาฝึกงาน" class="btn-check"><label class="btn role-btn w-100 p-2" for="r3">นศ.ฝึกงาน</label></div>
                    <div class="col-6 col-md-3"><input type="radio" name="role" id="r4" value="ผู้เยี่ยมชม" class="btn-check"><label class="btn role-btn w-100 p-2" for="r4">ผู้เยี่ยมชม</label></div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6 mb-3"><label class="fw-bold small text-muted">2. ชื่อผู้แจ้ง</label><input type="text" id="reporter" class="form-control rounded-pill border-0 bg-light px-3" placeholder="ระบุชื่อของคุณ"></div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold small text-muted">3. สถานที่/อาคาร</label>
                        <select id="building" class="form-select rounded-pill border-0 bg-light px-3">
                            <option>อาคารบัวหลวง</option><option>อาคารชำมะนาด</option><option>อาคารขมิ้น</option><option>อาคารเทพทาโร</option><option>อาคารสุพรรณิกา</option><option>อาคารลีลาวดี</option><option>อาคารจามจุรี</option><option>อาคารดาวเรือง</option><option>อาคาร 30 ปี</option><option>CCR (Control Room)</option><option>Workshop/Store</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3"><label class="fw-bold small text-muted d-block">4. รายละเอียดปัญหา</label><textarea id="detail" class="form-control border-0 bg-light px-3" rows="3" style="border-radius:15px;" placeholder="ระบุปัญหาที่พบ..."></textarea></div>
                <div class="mb-4"><label class="fw-bold small text-muted d-block">5. ถ่ายรูปอาการเสีย</label><input type="file" id="photo" class="form-control rounded-pill border-0 bg-light px-3" accept="image/*" capture="environment"></div>
                <button onclick="submitRepair()" id="btnSubmit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill shadow-sm" style="background:#0071e3;">🚀 ส่งข้อมูลแจ้งซ่อม</button>
            </div>
        </div>
    </div>
    <h4 class="fw-bold mb-4 border-start border-primary border-4 ps-3">🔍 ติดตามสถานะงานของคุณ</h4>
    <div id="statusList" class="row g-3"></div>
</div>

<div class="modal fade" id="chatModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow-lg" style="border-radius:24px; overflow:hidden;"><div class="modal-header bg-white border-0 py-3"><h5 class="modal-title fw-bold text-dark">💬 Support Chat</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body p-0"><div id="chatBox" class="chat-container"></div><div class="p-3 bg-white border-top"><div class="input-group"><input type="text" id="userMsgInput" class="form-control rounded-pill border-0 bg-light px-3" placeholder="พิมพ์ข้อความ..."><button onclick="sendUserMessage()" class="btn btn-primary ms-2 rounded-circle" style="width:45px; height:45px; background:#0071e3;">➡️</button></div></div></div></div></div>
</div>

<audio id="notificationSound" src="https://assets.mixkit.co/active_storage/sfx/2358/2358-preview.mp3"></audio>
<audio id="successSound" src="https://assets.mixkit.co/active_storage/sfx/1435/1435-preview.mp3"></audio>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getFirestore, collection, addDoc, query, orderBy, onSnapshot, doc, serverTimestamp, limit } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

    const firebaseConfig = {
        apiKey: "AIzaSyA7YEeIe9epOf5IMUpl5o_4LM_D_nGJrz8",
        authDomain: "ict-repair-ptp.firebaseapp.com",
        projectId: "ict-repair-ptp",
        storageBucket: "ict-repair-ptp.firebasestorage.app",
        messagingSenderId: "999595029698",
        appId: "1:999595029698:web:e32835e20b60cd9673f75b",
        measurementId: "G-0FN1H97LEC"
    };

    const app = initializeApp(firebaseConfig);
    const db = getFirestore(app);
    let activeTicketId = "";
    let lastStatuses = JSON.parse(localStorage.getItem('ticketStatuses') || '{}');
    const sound = document.getElementById('notificationSound');
    const successSound = document.getElementById('successSound');

    // ฟังก์ชันเก็บ ID งานไว้ในเครื่องผู้แจ้ง
    const saveMyTicket = (id) => {
        let myTickets = JSON.parse(localStorage.getItem('my_repair_ids') || '[]');
        myTickets.push(id);
        localStorage.setItem('my_repair_ids', JSON.stringify(myTickets));
    };

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && document.activeElement.id === 'userMsgInput') {
            e.preventDefault(); sendUserMessage();
        }
    });

    const toBase64 = file => new Promise((resolve, reject) => {
        const reader = new FileReader(); reader.readAsDataURL(file);
        reader.onload = () => resolve(reader.result); reader.onerror = e => reject(e);
    });

    window.submitRepair = async () => {
        const role = document.querySelector('input[name="role"]:checked').value;
        const reporter = document.getElementById('reporter').value;
        const building = document.getElementById('building').value;
        const detail = document.getElementById('detail').value;
        const file = document.getElementById('photo').files[0];
        if(!reporter || !detail) return Swal.fire('ข้อมูลไม่ครบ', 'กรุณากรอกชื่อและรายละเอียดปัญหา', 'warning');
        try {
            document.getElementById('btnSubmit').disabled = true;
            let img = file ? await toBase64(file) : "";
            const docRef = await addDoc(collection(db, "tickets"), {
                role, reporter, building, detail, image: img, status: "รอดำเนินการ", technician: "รอมอบหมาย", timestamp: serverTimestamp()
            });
            
            saveMyTicket(docRef.id); // บันทึก ID ลงเครื่องผู้แจ้งทันที
            
            Swal.fire({ icon: 'success', title: 'สำเร็จ!', text: 'ส่งข้อมูลเรียบร้อยแล้ว', showConfirmButton: false, timer: 1500 }).then(() => location.reload());
        } catch (e) { Swal.fire('Error', e.message, 'error'); }
    };

    onSnapshot(query(collection(db, "tickets"), orderBy("timestamp", "desc")), (snapshot) => {
        const list = document.getElementById('statusList');
        list.innerHTML = "";
        const myTicketIds = JSON.parse(localStorage.getItem('my_repair_ids') || '[]');

        snapshot.forEach((docSnap) => {
            const id = docSnap.id;
            if (!myTicketIds.includes(id)) return; // กรองแสดงเฉพาะงานของเครื่องนี้

            const d = docSnap.data();
            if (lastStatuses[id] && lastStatuses[id] !== 'ซ่อมเสร็จสิ้น' && d.status === 'ซ่อมเสร็จสิ้น') {
                successSound.play().catch(() => {});
            }
            lastStatuses[id] = d.status;
            localStorage.setItem('ticketStatuses', JSON.stringify(lastStatuses));
            
            const color = d.status === 'รอดำเนินการ' ? 'bg-warning text-dark' : (d.status === 'กำลังดำเนินการ' ? 'bg-info' : 'bg-success');
            list.innerHTML += `<div class="col-md-6 col-lg-4"><div class="card status-card shadow-sm h-100 p-2"><div id="dot-user-${id}" class="noti-dot"></div><div class="card-body"><span class="badge bg-light text-primary mb-2 rounded-pill px-3">${d.building}</span><h6 class="fw-bold mb-2">${d.detail}</h6><div class="small mb-1">สถานะ: <span class="badge ${color} rounded-pill px-3">${d.status}</span></div><div class="small text-muted">ช่าง: ${d.technician}</div><button onclick="openChat('${id}')" class="btn btn-sm btn-outline-primary mt-3 w-100 rounded-pill fw-bold">💬 แชท</button></div></div></div>`;

            onSnapshot(query(collection(db, "tickets", id, "messages"), orderBy("time", "desc"), limit(1)), (mSnap) => {
                const userDot = document.getElementById(`dot-user-${id}`);
                if (userDot) {
                    if (!mSnap.empty && mSnap.docs[0].data().sender === 'admin' && activeTicketId !== id) {
                        userDot.style.display = 'block';
                    } else {
                        userDot.style.display = 'none';
                    }
                }
            });
        });
    });

    window.openChat = (id) => {
        activeTicketId = id;
        if(document.getElementById(`dot-user-${id}`)) document.getElementById(`dot-user-${id}`).style.display = 'none';
        new bootstrap.Modal(document.getElementById('chatModal')).show();
        let first = true;
        onSnapshot(query(collection(db, "tickets", id, "messages"), orderBy("time", "asc")), (snap) => {
            const box = document.getElementById('chatBox'); box.innerHTML = "";
            snap.forEach(m => {
                const d = m.data();
                box.innerHTML += `<div class="msg ${d.sender === 'user' ? 'msg-user' : 'msg-admin'}"><b>${d.sender}:</b><br>${d.text}</div>`;
            });
            box.scrollTop = box.scrollHeight;
            if(!first && snap.docChanges().some(c => c.type === "added" && c.doc.data().sender === "admin")) sound.play().catch(() => {});
            first = false;
        });
    };

    window.sendUserMessage = async () => {
        const input = document.getElementById('userMsgInput'); if(!input.value) return;
        await addDoc(collection(db, "tickets", activeTicketId, "messages"), { text: input.value, sender: "user", time: serverTimestamp() });
        input.value = "";
    };
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>