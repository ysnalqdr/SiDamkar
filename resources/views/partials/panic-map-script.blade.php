<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
(function () {
  const modal = document.getElementById('panicModal');
  if (!modal) return;

  const mapEl = document.getElementById('panicMap');
  const latIn = document.getElementById('panicLatitude');
  const lngIn = document.getElementById('panicLongitude');
  const coordTxt = document.getElementById('panicCoordText');
  const submitBtn = document.getElementById('panicSubmitBtn');
  const defaultCenter = [-6.2088, 106.8456];
  let panicMap = null;
  let panicMarker = null;

  const updateCoordUI = (lat, lng) => {
    if (latIn) latIn.value = lat.toFixed(7);
    if (lngIn) lngIn.value = lng.toFixed(7);
    if (coordTxt) coordTxt.textContent = lat.toFixed(5) + ', ' + lng.toFixed(5);
    if (submitBtn) submitBtn.disabled = false;
  };

  const initPanicMap = () => {
    if (!mapEl || panicMap) {
      panicMap?.invalidateSize();
      return;
    }
    panicMap = L.map('panicMap', { zoomControl: true }).setView(defaultCenter, 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '© OpenStreetMap',
    }).addTo(panicMap);

    const setPoint = (lat, lng) => {
      if (panicMarker) panicMarker.setLatLng([lat, lng]);
      else panicMarker = L.marker([lat, lng], { draggable: true }).addTo(panicMap);
      panicMarker.on('dragend', () => {
        const p = panicMarker.getLatLng();
        updateCoordUI(p.lat, p.lng);
      });
      updateCoordUI(lat, lng);
    };

    panicMap.on('click', (e) => setPoint(e.latlng.lat, e.latlng.lng));

    const oldLat = parseFloat(latIn?.value || '');
    const oldLng = parseFloat(lngIn?.value || '');
    if (!isNaN(oldLat) && !isNaN(oldLng)) {
      setPoint(oldLat, oldLng);
      panicMap.setView([oldLat, oldLng], 16);
    } else if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        (pos) => {
          const lat = pos.coords.latitude;
          const lng = pos.coords.longitude;
          panicMap.setView([lat, lng], 16);
          setPoint(lat, lng);
        },
        () => {
          if (coordTxt) coordTxt.textContent = 'Ketuk peta untuk menandai lokasi';
        }
      );
    }
  };

  window.openPanicModal = () => {
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
    setTimeout(() => {
      initPanicMap();
      panicMap?.invalidateSize();
    }, 120);
  };

  const closePanic = () => {
    modal.hidden = true;
    document.body.style.overflow = '';
  };

  document.getElementById('panicModalClose')?.addEventListener('click', closePanic);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closePanic();
  });

  document.querySelectorAll('#openPanicNav, #openPanicMain, #openPanicHero').forEach((btn) => {
    btn?.addEventListener('click', window.openPanicModal);
  });

  @if(old('_panic') && $errors->any())
  window.openPanicModal();
  @endif
})();
</script>
