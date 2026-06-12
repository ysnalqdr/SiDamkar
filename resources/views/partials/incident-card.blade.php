@php
  $sc = match($incident->status){
    'Selesai'=>'selesai','Dalam Penanganan'=>'ditangani',
    'Diverifikasi'=>'diverifikasi',default=>'dilaporkan'
  };
  $isPanic = str_contains(strtolower($incident->description ?? ''), '[panic]');
  $showAdminActions = $showAdminActions ?? false;
@endphp
<article class="incident-card {{ $sc }}">
  <div class="incident-badges">
    <span class="badge {{ $sc }}">{{ $incident->status }}</span>
    <span class="badge severity">{{ $incident->severity_level }}</span>
    @if($isPanic)<span class="badge panic">PANIC</span>@endif
  </div>
  <div class="incident-title">📍 {{ $incident->location }}</div>

  @if($incident->latitude && $incident->longitude)
    <div class="coords-text">{{ number_format($incident->latitude,5) }}, {{ number_format($incident->longitude,5) }}</div>
    <div class="card-mini-map" id="minimap-{{ $incident->id }}"
         data-lat="{{ $incident->latitude }}"
         data-lng="{{ $incident->longitude }}"
         data-label="{{ addslashes($incident->location) }}"></div>
  @else
    <div class="no-coords-placeholder">
      <span style="font-size:1.4rem">📍</span>
      <span>Koordinat belum tersedia</span>
    </div>
  @endif

  <div class="incident-meta">
    <strong>Sumber:</strong> {{ $incident->source_risk }} &nbsp;·&nbsp;
    <strong>LPG:</strong> {{ $incident->near_lpg ? '⚠️ Dekat' : 'Aman' }}<br>
    <strong>Pelapor:</strong> {{ $incident->reporter_name }} · {{ $incident->phone }}<br>
    <strong>Waktu:</strong> {{ $incident->occurred_at?->format('d M Y H:i') }}
  </div>
  <p style="font-size:.75rem;color:var(--text3);margin-bottom:8px;line-height:1.5">{{ Str::limit($incident->description, 80) }}</p>

  <div class="timeline">
    <div class="timeline-label">Timeline</div>
    @foreach($incident->timelines as $tl)
      <div class="tl-item">
        <div class="tl-dot"></div>
        <div>
          <div class="tl-content">{{ $tl->status }} — {{ $tl->note }}</div>
          <div class="tl-time">{{ $tl->changed_at?->format('d/m H:i') }}</div>
        </div>
      </div>
    @endforeach
  </div>

  @if($showAdminActions)
    <div class="card-actions">
      <form method="POST" action="{{ route('fire.status.update', $incident) }}">
        @csrf<input type="hidden" name="status" value="Diverifikasi">
        <button class="action-btn" type="submit">Verifikasi</button>
      </form>
      <form method="POST" action="{{ route('fire.status.update', $incident) }}">
        @csrf<input type="hidden" name="status" value="Dalam Penanganan">
        <button class="action-btn" type="submit">Tangani</button>
      </form>
      <form method="POST" action="{{ route('fire.status.update', $incident) }}">
        @csrf<input type="hidden" name="status" value="Selesai">
        <button class="action-btn primary" type="submit">✓ Selesai</button>
      </form>
    </div>
  @elseif(empty($readOnly) && empty($showAdminActions))
    <p style="font-size:.72rem;color:var(--text3);margin-top:9px">Pembaruan status dilakukan oleh admin.</p>
  @endif
</article>
