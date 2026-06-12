const body = document.body;
const toggle = document.getElementById('themeToggle');
const savedTheme = localStorage.getItem('tema-kebakaran');
const defaultTheme = savedTheme || 'light';

body.setAttribute('data-theme', defaultTheme);

const labelTombolTema = (temaSekarang) => temaSekarang === 'dark' ? 'Mode Terang' : 'Mode Gelap';

if (toggle) {
    toggle.textContent = labelTombolTema(defaultTheme);
    toggle.addEventListener('click', () => {
        const currentTheme = body.getAttribute('data-theme');
        const nextTheme = currentTheme === 'dark' ? 'light' : 'dark';
        body.setAttribute('data-theme', nextTheme);
        localStorage.setItem('tema-kebakaran', nextTheme);
        toggle.textContent = labelTombolTema(nextTheme);
    });
}

const navToggle = document.getElementById('navToggle');
const navLinks = document.getElementById('navLinks');
if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
        navLinks.classList.toggle('is-open');
    });
}

const sections = document.querySelectorAll('[data-animate]');
if (sections.length > 0) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    sections.forEach((section) => observer.observe(section));
}

if (typeof Chart !== 'undefined') {
    const trendCanvas = document.getElementById('incidentTrendChart');
    const trendPayload = window.incidentTrend;
    if (trendCanvas && trendPayload && Array.isArray(trendPayload.labels)) {
        new Chart(trendCanvas, {
            type: 'line',
            data: {
                labels: trendPayload.labels,
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: trendPayload.data || [],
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

const mapContainer = document.getElementById('incidentMap');
if (mapContainer && typeof L !== 'undefined') {
    const defaultCenter = [-6.2088, 106.8456];
    const map = L.map('incidentMap').setView(defaultCenter, 15);
    const coordsText = document.getElementById('coordText');
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    let selectedMarker = null;

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    const points = Array.isArray(window.fireMapPoints) ? window.fireMapPoints : [];
    points.forEach((point) => {
        L.marker([point.lat, point.lng])
            .addTo(map)
            .bindPopup(
                `<strong>${point.label}</strong><br>Prioritas ${point.priority} - ${point.severity}`
            );
    });

    const updateCoords = (lat, lng) => {
        latInput.value = lat.toFixed(7);
        lngInput.value = lng.toFixed(7);
        if (coordsText) {
            coordsText.textContent = `${lat.toFixed(7)}, ${lng.toFixed(7)}`;
        }
    };

    const existingLat = parseFloat(latInput?.value || '');
    const existingLng = parseFloat(lngInput?.value || '');
    if (!Number.isNaN(existingLat) && !Number.isNaN(existingLng)) {
        selectedMarker = L.marker([existingLat, existingLng]).addTo(map);
        map.setView([existingLat, existingLng], 16);
        updateCoords(existingLat, existingLng);
    }

    map.on('click', (event) => {
        const { lat, lng } = event.latlng;
        if (selectedMarker) {
            selectedMarker.setLatLng(event.latlng);
        } else {
            selectedMarker = L.marker(event.latlng).addTo(map);
        }
        updateCoords(lat, lng);
    });
}

const notifikasiRealtime = document.getElementById('notifikasiRealtime');
let latestIncidentId = Number(window.latestIncidentId || 0);

const tampilkanNotifikasi = (pesan) => {
    if (!notifikasiRealtime) return;
    notifikasiRealtime.textContent = pesan;
    notifikasiRealtime.hidden = false;
    window.setTimeout(() => {
        notifikasiRealtime.hidden = true;
    }, 5500);
};

const cekInsidenTerbaru = async () => {
    try {
        const response = await fetch('/api/fire/incidents', { headers: { Accept: 'application/json' } });
        if (!response.ok) return;
        const data = await response.json();
        if (!Array.isArray(data) || data.length === 0) return;

        const terbaru = Number(data[0].id || 0);
        if (latestIncidentId > 0 && terbaru > latestIncidentId) {
            tampilkanNotifikasi('Notifikasi real-time: ada laporan kebakaran baru. Halaman akan dimuat ulang.');
            window.setTimeout(() => window.location.reload(), 1400);
        }

        if (terbaru > latestIncidentId) {
            latestIncidentId = terbaru;
        }
    } catch (error) {
        // Abaikan error polling agar UI tetap stabil.
    }
};

if (latestIncidentId > 0) {
    window.setInterval(cekInsidenTerbaru, 15000);
}
