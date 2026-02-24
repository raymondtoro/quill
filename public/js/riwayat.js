
/* DROPDOWN */
document.querySelectorAll('.dots').forEach(btn => {
    btn.addEventListener('click', function(e){
        e.stopPropagation();
        document.querySelectorAll('.dropdown-menu')
            .forEach(m => m.classList.remove('show'));
        this.nextElementSibling.classList.toggle('show');
    });
});

window.addEventListener('click', () => {
    document.querySelectorAll('.dropdown-menu')
        .forEach(m => m.classList.remove('show'));
});


/* OPEN QR */
function openQRModal(image, code){
    document.getElementById('qrModal').classList.add('active');
    document.getElementById('qrBookImage').src = image;
    document.getElementById('manualCode').value = code;
    document.getElementById('qrImage').src =
        "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data="
        + encodeURIComponent(code);
}


/* OPEN DETAIL */
function openDetailModal(image, judul, penulis, pinjam, kembali, status){

    document.getElementById('detailModal').classList.add('active');

    document.getElementById('detailBookImage').src = image;
    document.getElementById('detailBookTitle').innerText = judul;
    document.getElementById('detailBookAuthor').innerText = penulis;

    document.getElementById('detailJudul').innerText = judul;
    document.getElementById('detailTanggalPinjam').innerText = formatDate(pinjam);
    document.getElementById('detailTanggalKembali').innerText =
        kembali ? formatDate(kembali) : "-";

    let start = new Date(pinjam);
    let end = kembali ? new Date(kembali) : new Date();
    let diffDays = Math.ceil(Math.abs(end - start) / (1000 * 60 * 60 * 24));
    document.getElementById('detailDurasi').innerText = diffDays + " Hari";

    let badge = document.getElementById('detailStatus');
    badge.className = "badge";

    if (status === 'pending') {
    badge.classList.add('pending');
    badge.innerText = "Pending";
} else if (status === 'disetujui') {
    badge.classList.add('dipinjam');
    badge.innerText = "Dipinjam";
} else if (status === 'ditolak') {
    badge.classList.add('rejected');
    badge.innerText = "Ditolak";
} else if (status === 'dikembalikan') {
    badge.classList.add('returned');
    badge.innerText = "Dikembalikan";
} else {
    badge.classList.add('unknown');
    badge.innerText = "Unknown";
}
const statusMap = {
    pending: { class: 'pending', text: 'Pending' },
    disetujui: { class: 'dipinjam', text: 'Dipinjam' },
    ditolak: { class: 'rejected', text: 'Ditolak' },
    dikembalikan: { class: 'returned', text: 'Dikembalikan' }
};

const info = statusMap[status] || { class: 'unknown', text: 'Unknown' };
badge.classList.add(info.class);
badge.innerText = info.text;

}


/* CLOSE */
function closeModal(id){
    document.getElementById(id).classList.remove('active');
}


/* FORMAT DATE */
function formatDate(dateString){
    let date = new Date(dateString);
    return date.toLocaleDateString('id-ID',{
        day:'2-digit',
        month:'long',
        year:'numeric'
    });
}


/* DOWNLOAD PDF */
function downloadPDF(){

    const content = document.getElementById('pdfContent').innerHTML;

    const win = window.open('', '', 'width=900,height=700');

    win.document.write(`
        <html>
        <head>
            <title>Bukti Peminjaman</title>
            <style>
                body{font-family:Arial;padding:40px;}
                h2{text-align:center;}
                .detail-row{
                    display:flex;
                    justify-content:space-between;
                    margin-bottom:12px;
                }
                .badge{
                    padding:6px 12px;
                    border-radius:20px;
                    font-size:12px;
                }
            </style>
        </head>
        <body>${content}</body>
        </html>
    `);

    win.document.close();
    win.print();
}
function openReturnModal() {
    document.getElementById('returnModal').classList.add('active');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('active');
}