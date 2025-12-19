
const katalogBuku = [
    { id: 1, judul: "di balik senja", penulis: "Nay", harga: 130000, stok: 10 },
    { id: 2, judul: "buku saya", penulis: "nisa", harga: 110000, stok: 8 },
    { id: 3, judul: "buku lubuk hati", penulis: "ney", harga: 125000, stok: 5 },
    { id: 4, judul: "Pemrograman Java", penulis: "Andi", harga: 120000, stok: 10 },
    { id: 5, judul: "Belajar JavaScript", penulis: "Budi", harga: 100000, stok: 7 }
];

function cariBuku(kataKunci) {
    const hasil = katalogBuku.filter(buku =>
        buku.judul.toLowerCase().includes(kataKunci.toLowerCase()) ||
        buku.penulis.toLowerCase().includes(kataKunci.toLowerCase())
    );
    if (hasil.length > 0) {
        console.log("Buku ditemukan:");
        hasil.forEach((buku, index) => {
            console.log(`${index + 1}. "${buku.judul}" oleh ${buku.penulis}, Harga: Rp ${buku.harga.toLocaleString()}, Stok: ${buku.stok}`);
        });
    } else {
        console.log("Buku tidak ditemukan.");
    }
    return hasil;
}

function hitungTotalHarga(bukuIds) {
    let total = 0;
    bukuIds.forEach(id => {
        const buku = katalogBuku.find(b => b.id === id);
        if (buku) {
            total += buku.harga;
        }
    });
    return total;
}

function updateStok(idBuku, jumlah) {
    const buku = katalogBuku.find(b => b.id === idBuku);
    if (buku && buku.stok >= jumlah) {
        buku.stok -= jumlah;
        console.log(`Stok buku "${buku.judul}" dikurangi sebanyak ${jumlah}. Stok sekarang: ${buku.stok}`);
    } else {
        console.log("Stok tidak cukup atau buku tidak ditemukan.");
    }
}

document.querySelectorAll('.buy-button').forEach(button => {
    button.addEventListener('click', function() {
        const idBuku = parseInt(this.getAttribute('data-id'));
        const buku = katalogBuku.find(b => b.id === idBuku);
        if (buku) {
            alert(`Buku yang dibeli:\nJudul: ${buku.judul}\nPenulis: ${buku.penulis}\nHarga: Rp ${buku.harga.toLocaleString()}\nStok tersisa: ${buku.stok - 1}`);
            updateStok(idBuku, 1); // Kurangi stok sebanyak 1
        }
    });
});
document.getElementById('searchForm').addEventListener('submit', function(event) {
    event.preventDefault(); 
    
    const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
    const bookCards = document.querySelectorAll('.book-card');
    
    bookCards.forEach(card => {
        const title = card.querySelector('h3').textContent.toLowerCase();
        const author = card.querySelector('p').textContent.toLowerCase();
        
        if (title.includes(searchTerm) || author.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
    

    const visibleCards = Array.from(bookCards).filter(card => card.style.display !== 'none');
    if (visibleCards.length === 0 && searchTerm !== '') {
    }
});

document.getElementById('searchInput').addEventListener('input', function() {
    if (this.value.trim() === '') {
        const bookCards = document.querySelectorAll('.book-card');
        bookCards.forEach(card => card.style.display = 'block');
    }
});
