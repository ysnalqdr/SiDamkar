<section id="relawan" class="section-gap" data-animate>
  <div class="section-head">
    <div class="section-title">Kelola Relawan</div>
  </div>

  <div class="card" style="margin-bottom:16px;padding:20px">
    <div style="font-size:.85rem;font-weight:800;margin-bottom:12px;color:var(--text)">➕ Tambah Relawan Baru</div>
    <form method="POST" action="{{ route('volunteers.store') }}" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:10px;align-items:end">
      @csrf
      <div>
        <label class="form-label">Nama</label>
        <input class="form-input" name="name" value="{{ old('name') }}" required placeholder="Nama relawan">
      </div>
      <div>
        <label class="form-label">Telepon</label>
        <input class="form-input" name="phone" value="{{ old('phone') }}" required placeholder="08xx">
      </div>
      <div>
        <label class="form-label">Area Cakupan</label>
        <input class="form-input" name="coverage_area" value="{{ old('coverage_area') }}" required placeholder="RT/RW / gang">
      </div>
      <div>
        <label class="form-label">Catatan</label>
        <input class="form-input" name="notes" value="{{ old('notes') }}" placeholder="Opsional">
      </div>
      <label class="check-label" style="margin:0;align-self:center">
        <input type="checkbox" name="on_duty" value="1"> On duty
      </label>
      <button class="btn-fire" type="submit" style="padding:10px 16px;font-size:.8rem">Simpan</button>
    </form>
  </div>

  <div class="volunteers-grid">
    @forelse($volunteers as $vol)
      <div class="vol-card" style="flex-direction:column;align-items:stretch">
        <form method="POST" action="{{ route('volunteers.update', $vol) }}">
          @csrf
          @method('PUT')
          <div style="display:grid;gap:8px;margin-bottom:10px">
            <input class="form-input" name="name" value="{{ $vol->name }}" required>
            <input class="form-input" name="phone" value="{{ $vol->phone }}" required>
            <input class="form-input" name="coverage_area" value="{{ $vol->coverage_area }}" required>
            <input class="form-input" name="notes" value="{{ $vol->notes }}" placeholder="Catatan">
            <label class="check-label" style="margin:0">
              <input type="checkbox" name="on_duty" value="1" @checked($vol->on_duty)> On duty
            </label>
          </div>
          <div class="card-actions" style="margin:0;padding:0;border:none">
            <button class="action-btn primary" type="submit">Simpan</button>
          </div>
        </form>
        <form method="POST" action="{{ route('volunteers.destroy', $vol) }}" style="margin-top:8px" onsubmit="return confirm('Hapus relawan ini?')">
          @csrf
          @method('DELETE')
          <button class="action-btn" type="submit" style="width:100%;color:#f87171;border-color:rgba(239,68,68,.3)">Hapus</button>
        </form>
      </div>
    @empty
      <div class="card" style="grid-column:1/-1;text-align:center;padding:28px">
        <div style="font-size:1.7rem;margin-bottom:7px">👥</div>
        <div style="color:var(--text3);font-size:.82rem">Belum ada data relawan. Tambahkan dari form di atas.</div>
      </div>
    @endforelse
  </div>
</section>
