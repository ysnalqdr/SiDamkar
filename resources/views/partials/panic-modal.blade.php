<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<div class="panic-modal-overlay" id="panicModal" hidden>
  <div class="panic-modal-full" role="dialog" aria-labelledby="panicModalTitle">
    <div class="panic-modal-header">
      <div>
        <h3 id="panicModalTitle">PANIC</h3>
        <p class="panic-modal-desc">Ketuk peta untuk menandai lokasi, lalu isi patokan dan kirim.</p>
      </div>
      <button type="button" class="panic-modal-close" id="panicModalClose" aria-label="Tutup">&times;</button>
    </div>
    @if($errors->any() && old('_panic'))
      <div class="alert-error panic-alert">⚠️ {{ $errors->first() }}</div>
    @endif
    <div class="panic-map-wrap" id="panicMap"></div>
    <form method="POST" action="{{ route('fire.panic') }}" id="panicForm" class="panic-form-bar">
      @csrf
      <input type="hidden" name="_panic" value="1">
      @if(!empty($showGuestFields))
        <input class="form-input panic-field-sm" type="text" name="reporter_name" value="{{ old('reporter_name') }}" placeholder="Nama (opsional)">
        <input class="form-input panic-field-sm" type="tel" name="phone" value="{{ old('phone') }}" placeholder="HP (opsional)">
      @endif
      <input class="form-input panic-field" type="text" name="location" value="{{ old('location') }}" placeholder="Patokan lokasi (gang / RT / blok) *" required>
      <input type="hidden" name="latitude" id="panicLatitude" value="{{ old('latitude') }}">
      <input type="hidden" name="longitude" id="panicLongitude" value="{{ old('longitude') }}">
      <span class="panic-coord-display" id="panicCoordText">Belum ada titik — ketuk peta</span>
      <button class="btn-fire panic-submit" type="submit" id="panicSubmitBtn" disabled>PANIC</button>
    </form>
  </div>
</div>
