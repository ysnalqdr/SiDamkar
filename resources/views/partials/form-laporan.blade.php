<section id="laporan" class="section-gap" data-animate>
  <div class="section-head"><div class="section-title">Form Laporan Kebakaran</div></div>
  <div class="report-wrap">
    <div class="card report-info">
      <h2>Laporkan<br>Insiden<br><span style="color:var(--fire-bright)">Sekarang</span></h2>
      <p>Isi data lengkap untuk laporan non-darurat. Klik peta di bagian atas untuk menentukan koordinat.</p>
      <p style="font-size:.8rem;color:var(--text3);margin-top:12px">Untuk situasi darurat, gunakan tombol <strong style="color:var(--fire-bright)">PANIC</strong>.</p>
    </div>
    <div class="card form-card">
      @if($errors->any() && !old('_panic'))
        <div class="alert-error">⚠️ {{ $errors->first() }}</div>
      @endif
      <form method="POST" action="{{ route('fire.report') }}">
        @csrf
        <div class="form-row">
          <div>
            <label class="form-label">Nama Pelapor</label>
            <input class="form-input" name="reporter_name" value="{{ auth()->user()->name }}" readonly required>
          </div>
          <div>
            <label class="form-label">Nomor HP</label>
            <input class="form-input" name="phone" value="{{ old('phone') }}" placeholder="08xx-xxxx-xxxx" required>
          </div>
        </div>
        <label class="form-label">Lokasi Kejadian</label>
        <input class="form-input" name="location" value="{{ old('location') }}" placeholder="Gang / RT / blok terdekat" required>
        <div class="form-row" style="margin-top:12px">
          <div>
            <label class="form-label">Level Keparahan</label>
            <select class="form-input" name="severity_level" required>
              <option value="">Pilih level</option>
              @foreach(['Rendah','Sedang','Tinggi','Kritis'] as $l)
                <option value="{{ $l }}" @selected(old('severity_level')===$l)>{{ $l }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="form-label">Sumber Risiko</label>
            <select class="form-input" name="source_risk" required>
              <option value="">Pilih sumber</option>
              @foreach(['Listrik','Gas','Dapur','Pembakaran Sampah','Lainnya'] as $r)
                <option value="{{ $r }}" @selected(old('source_risk')===$r)>{{ $r }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <label class="check-label">
          <input type="checkbox" name="near_lpg" value="1" @checked(old('near_lpg'))>
          Lokasi dekat penyimpanan / tabung LPG
        </label>
        <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
        <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">
        <p class="coord-note">📍 Koordinat: <span id="coordText">{{ old('latitude') && old('longitude') ? old('latitude').', '.old('longitude') : 'Belum dipilih — klik peta di atas' }}</span></p>
        <label class="form-label" style="margin-top:12px">Waktu Kejadian</label>
        <input class="form-input" type="datetime-local" name="occurred_at" value="{{ old('occurred_at', now()->format('Y-m-d\TH:i')) }}" required>
        <label class="form-label" style="margin-top:12px">Deskripsi Singkat</label>
        <textarea class="form-input" name="description" rows="3" placeholder="Ceritakan situasi secara singkat..." required>{{ old('description') }}</textarea>
        <button class="btn-fire" type="submit" style="margin-top:16px;width:100%;justify-content:center">🔥 Kirim Laporan</button>
      </form>
    </div>
  </div>
</section>
