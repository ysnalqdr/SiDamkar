const badanHalaman = document.body;
const tombolTema = document.getElementById('themeToggle');
const temaTersimpan = localStorage.getItem('tema-kebakaran');
const temaAwal = temaTersimpan || 'light';

badanHalaman.setAttribute('data-theme', temaAwal);

const labelTombolTema = (temaSekarang) => temaSekarang === 'dark' ? 'Mode Terang' : 'Mode Gelap';

if (tombolTema) {
    tombolTema.textContent = labelTombolTema(temaAwal);
    tombolTema.addEventListener('click', () => {
        const temaSekarang = badanHalaman.getAttribute('data-theme');
        const temaBerikutnya = temaSekarang === 'dark' ? 'light' : 'dark';
        badanHalaman.setAttribute('data-theme', temaBerikutnya);
        localStorage.setItem('tema-kebakaran', temaBerikutnya);
        tombolTema.textContent = labelTombolTema(temaBerikutnya);
    });
}

const tombolNavigasi = document.getElementById('navToggle');
const tautanNavigasi = document.getElementById('navLinks');
if (tombolNavigasi && tautanNavigasi) {
    tombolNavigasi.addEventListener('click', () => {
        tautanNavigasi.classList.toggle('is-open');
    });
}

const daftarBagian = document.querySelectorAll('[data-animate]');
if (daftarBagian.length > 0) {
    const pengamat = new IntersectionObserver((daftarEntri) => {
        daftarEntri.forEach((entri) => {
            if (entri.isIntersecting) {
                entri.target.classList.add('is-visible');
                pengamat.unobserve(entri.target);
            }
        });
    }, { threshold: 0.15 });

    daftarBagian.forEach((bagian) => pengamat.observe(bagian));
}

if (typeof Chart !== 'undefined') {
    const kanvasTren = document.getElementById('incidentTrendChart');
    const dataTren = window.incidentTrend;
    if (kanvasTren && dataTren && Array.isArray(dataTren.labels)) {
        new Chart(kanvasTren, {
            type: 'line',
            data: {
                labels: dataTren.labels,
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: dataTren.data || [],
                    borderColor: '#d9480f',
                    backgroundColor: 'rgba(217, 72, 15, 0.18)',
                    borderWidth: 2,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 2.8,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: true },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                    },
                },
            },
        });
    }
}

const wadahPeta = document.getElementById('incidentMap');
if (wadahPeta && typeof L !== 'undefined') {
    const titikAwalPeta = [-6.2088, 106.8456];
    const peta = L.map('incidentMap').setView(titikAwalPeta, 15);
    const teksKoordinat = document.getElementById('coordText');
    const inputLintang = document.getElementById('latitude');
    const inputBujur = document.getElementById('longitude');
    let penandaTerpilih = null;

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(peta);

    const daftarTitik = Array.isArray(window.fireMapPoints) ? window.fireMapPoints : [];
    daftarTitik.forEach((titik) => {
        L.marker([titik.lat, titik.lng])
            .addTo(peta)
            .bindPopup(
                `<strong>${titik.label}</strong><br>Prioritas ${titik.priority} - ${titik.severity}`
            );
    });

    const perbaruiKoordinat = (lintang, bujur) => {
        inputLintang.value = lintang.toFixed(7);
        inputBujur.value = bujur.toFixed(7);
        if (teksKoordinat) {
            teksKoordinat.textContent = `${lintang.toFixed(7)}, ${bujur.toFixed(7)}`;
        }
    };

    const lintangLama = parseFloat(inputLintang?.value || '');
    const bujurLama = parseFloat(inputBujur?.value || '');
    if (!Number.isNaN(lintangLama) && !Number.isNaN(bujurLama)) {
        penandaTerpilih = L.marker([lintangLama, bujurLama]).addTo(peta);
        peta.setView([lintangLama, bujurLama], 16);
        perbaruiKoordinat(lintangLama, bujurLama);
    }

    peta.on('click', (event) => {
        const { lat, lng } = event.latlng;
        if (penandaTerpilih) {
            penandaTerpilih.setLatLng(event.latlng);
        } else {
            penandaTerpilih = L.marker(event.latlng).addTo(peta);
        }
        perbaruiKoordinat(lat, lng);
    });
}

const kotakNotifikasiRealtime = document.getElementById('notifikasiRealtime');
let idInsidenTerakhir = Number(window.latestIncidentId || 0);

const tampilkanNotifikasi = (pesan) => {
    if (!kotakNotifikasiRealtime) return;
    kotakNotifikasiRealtime.textContent = pesan;
    kotakNotifikasiRealtime.hidden = false;
    window.setTimeout(() => {
        kotakNotifikasiRealtime.hidden = true;
    }, 5500);
};

const periksaInsidenTerbaru = async () => {
    try {
        const respons = await fetch('/api/fire/incidents', { headers: { Accept: 'application/json' } });
        if (!respons.ok) return;
        const data = await respons.json();
        if (!Array.isArray(data) || data.length === 0) return;

        const idTerbaru = Number(data[0].id || 0);
        if (idInsidenTerakhir > 0 && idTerbaru > idInsidenTerakhir) {
            tampilkanNotifikasi('Notifikasi real-time: ada laporan kebakaran baru. Halaman akan dimuat ulang.');
            window.setTimeout(() => window.location.reload(), 1400);
        }

        if (idTerbaru > idInsidenTerakhir) {
            idInsidenTerakhir = idTerbaru;
        }
    } catch (error) {
        // Abaikan error polling agar UI tetap stabil.
    }
};

if (idInsidenTerakhir > 0) {
    window.setInterval(periksaInsidenTerbaru, 15000);
}

