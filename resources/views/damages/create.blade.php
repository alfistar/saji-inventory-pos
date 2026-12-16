@extends('layout.app')

@section('page_title', 'Catat Barang Rusak / Kedaluwarsa')

@section('content')
<div class="card">
  <div class="card-body pt-4">
    <h5 class="card-title p-0 mb-3">Form Barang Rusak / Kedaluwarsa</h5>
    <form action="{{ route('damages.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
      @csrf

      @php
        $categories = $items->pluck('category')->filter()->unique()->values();
      @endphp

      <div class="col-md-4">
        <label class="form-label">Kategori</label>
        <select id="damageCategoryFilter" name="category" class="form-select">
          <option value="">Semua kategori</option>
          @foreach ($categories as $category)
            <option value="{{ $category }}" {{ old('category') === $category ? 'selected' : '' }}>
              {{ $category }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-8">
        <label class="form-label">Barang <span class="text-danger">*</span></label>
        <select id="damageItemSelect" name="item_id" class="form-select @error('item_id') is-invalid @enderror" required>
          <option value="" data-category="" data-stock="0" data-unit="">Pilih barang</option>
          @foreach ($items as $item)
            <option
              value="{{ $item->id }}"
              data-category="{{ $item->category ?? '' }}"
              data-stock="{{ $item->stock }}"
              data-unit="{{ $item->unit }}"
              {{ old('item_id') == $item->id ? 'selected' : '' }}
            >
              {{ $item->name }}@if(!empty($item->category)) [{{ $item->category }}]@endif (Sisa: {{ $item->stock }} {{ $item->unit }})
            </option>
          @endforeach
        </select>
        @error('item_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-6">
        <label class="form-label">Jumlah <span class="text-danger">*</span></label>
        <div class="input-group">
          <input
            type="number"
            step="0.01"
            min="0.01"
            id="damageQuantityInput"
            name="quantity"
            value="{{ old('quantity') }}"
            class="form-control @error('quantity') is-invalid @enderror"
            required
          >
          <span id="damageUnitAddon" class="input-group-text">-</span>
        </div>
        <div id="damageStockInfo" class="form-text text-muted">
          Sisa stok tersedia: <strong id="availableStockText">-</strong> <span id="availableUnitText"></span>
          <span id="remainingAfterText" class="ms-1"></span>
        </div>
        @error('quantity')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
      </div>

      <div class="col-md-6">
        <label class="form-label">Tanggal Kejadian</label>
        <input type="datetime-local" name="occurred_at" value="{{ old('occurred_at', now()->format('Y-m-d\TH:i')) }}" class="form-control">
      </div>

      <div class="col-12">
        <label class="form-label">Bukti Foto</label>
        <div class="d-flex gap-2">
          <input type="file" id="evidenceInput" name="evidence" accept="image/jpeg,image/png,image/webp" class="form-control @error('evidence') is-invalid @enderror">
          <button type="button" id="toggleCameraBtn" class="btn btn-outline-primary text-nowrap">
            <i class="bi bi-camera"></i> Buka Kamera
          </button>
        </div>
        @error('evidence')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

        <div id="cameraPanel" class="border rounded p-2 mt-2 bg-light d-none">
          <div class="ratio ratio-4x3 bg-dark rounded overflow-hidden mb-2" style="max-width: 360px;">
            <video id="cameraVideo" autoplay playsinline muted class="w-100 h-100" style="object-fit: cover;"></video>
          </div>
          <div class="d-flex flex-wrap align-items-center gap-2">
            <span id="liveTimestampBadge" class="badge bg-dark font-monospace"></span>
            <button type="button" id="capturePhotoBtn" class="btn btn-sm btn-success">
              <i class="bi bi-camera"></i> Jepret + Timestamp
            </button>
            <button type="button" id="closeCameraBtn" class="btn btn-sm btn-outline-secondary">
              Tutup
            </button>
          </div>
          <div id="cameraErrorText" class="text-danger small mt-2 d-none"></div>
        </div>

        <canvas id="captureCanvas" class="d-none"></canvas>

        <div id="evidencePreviewWrap" class="mt-2 d-none">
          <img id="evidencePreviewImg" src="#" alt="Preview Bukti" style="max-height: 150px;" class="rounded border">
        </div>
      </div>

      <div class="col-12">
        <label class="form-label">Alasan Rusak / Kedaluwarsa <span class="text-danger">*</span></label>
        <textarea name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror" placeholder="Contoh: Susu cair melewati tanggal exp / cup penyok" required>{{ old('notes') }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-brand">Simpan &amp; Potong Stok</button>
        <a href="{{ route('damages.index') }}" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const categoryFilter = document.getElementById('damageCategoryFilter');
    const itemSelect = document.getElementById('damageItemSelect');
    const quantityInput = document.getElementById('damageQuantityInput');
    const unitAddon = document.getElementById('damageUnitAddon');
    const availableStockText = document.getElementById('availableStockText');
    const availableUnitText = document.getElementById('availableUnitText');
    const remainingAfterText = document.getElementById('remainingAfterText');

    function updateStockAndUnitInfo() {
      const selectedOpt = itemSelect && itemSelect.selectedIndex >= 0
        ? itemSelect.options[itemSelect.selectedIndex]
        : null;

      if (!selectedOpt || !selectedOpt.value) {
        if (unitAddon) unitAddon.textContent = '-';
        if (availableStockText) availableStockText.textContent = '-';
        if (availableUnitText) availableUnitText.textContent = '';
        if (remainingAfterText) {
          remainingAfterText.textContent = '';
          remainingAfterText.className = 'ms-1';
        }
        return;
      }

      const stock = parseFloat(selectedOpt.getAttribute('data-stock') || '0');
      const unit = selectedOpt.getAttribute('data-unit') || '';
      const qty = parseFloat(quantityInput?.value || '0');

      if (unitAddon) unitAddon.textContent = unit || '-';
      if (availableStockText) availableStockText.textContent = Number.isFinite(stock) ? stock : 0;
      if (availableUnitText) availableUnitText.textContent = unit;

      if (remainingAfterText) {
        if (Number.isFinite(qty) && qty > 0 && Number.isFinite(stock)) {
          const sisa = +(stock - qty).toFixed(2);
          if (sisa < 0) {
            remainingAfterText.textContent = `(Melebihi sisa stok! Kekurangan ${Math.abs(sisa)} ${unit})`;
            remainingAfterText.className = 'ms-1 text-danger fw-semibold';
          } else {
            remainingAfterText.textContent = `• Sisa setelah potong: ${sisa} ${unit}`;
            remainingAfterText.className = 'ms-1 text-success';
          }
        } else {
          remainingAfterText.textContent = '';
          remainingAfterText.className = 'ms-1';
        }
      }
    }

    function syncItemsByCategory() {
      if (!categoryFilter || !itemSelect) return;
      const selectedCat = categoryFilter.value;
      const options = Array.from(itemSelect.options);

      options.forEach((opt, idx) => {
        if (idx === 0) return;
        const itemCat = opt.getAttribute('data-category') || '';
        const visible = !selectedCat || itemCat === selectedCat;
        opt.hidden = !visible;
        opt.disabled = !visible;
      });

      if (itemSelect.selectedIndex > 0) {
        const currentOpt = itemSelect.options[itemSelect.selectedIndex];
        if (currentOpt.disabled) {
          itemSelect.value = '';
        }
      }

      updateStockAndUnitInfo();
    }

    categoryFilter?.addEventListener('change', syncItemsByCategory);
    itemSelect?.addEventListener('change', updateStockAndUnitInfo);
    quantityInput?.addEventListener('input', updateStockAndUnitInfo);

    syncItemsByCategory();
    updateStockAndUnitInfo();

    const evidenceInput = document.getElementById('evidenceInput');
    const toggleCameraBtn = document.getElementById('toggleCameraBtn');
    const closeCameraBtn = document.getElementById('closeCameraBtn');
    const capturePhotoBtn = document.getElementById('capturePhotoBtn');
    const cameraPanel = document.getElementById('cameraPanel');
    const cameraVideo = document.getElementById('cameraVideo');
    const captureCanvas = document.getElementById('captureCanvas');
    const liveTimestampBadge = document.getElementById('liveTimestampBadge');
    const cameraErrorText = document.getElementById('cameraErrorText');
    const previewWrap = document.getElementById('evidencePreviewWrap');
    const previewImg = document.getElementById('evidencePreviewImg');

    let stream = null;
    let clockTimer = null;

    function formatJakartaTimestamp(dateObj = new Date()) {
      const parts = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false
      }).formatToParts(dateObj);

      const map = {};
      parts.forEach(p => { map[p.type] = p.value; });
      const timeFormatted = `${map.hour}:${map.minute}:${map.second}`.replace(/\./g, ':');
      return `${map.day}/${map.month}/${map.year} ${timeFormatted} WIB`;
    }

    function updateClockBadge() {
      if (liveTimestampBadge) {
        liveTimestampBadge.textContent = formatJakartaTimestamp(new Date());
      }
    }

    function showPreview(file) {
      if (!file) {
        previewWrap.classList.add('d-none');
        previewImg.src = '#';
        return;
      }
      const reader = new FileReader();
      reader.onload = function (e) {
        previewImg.src = e.target.result;
        previewWrap.classList.remove('d-none');
      };
      reader.readAsDataURL(file);
    }

    function stopCamera() {
      if (clockTimer) {
        clearInterval(clockTimer);
        clockTimer = null;
      }
      if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
      }
      if (cameraVideo) {
        cameraVideo.srcObject = null;
      }
      cameraPanel?.classList.add('d-none');
    }

    async function startCamera() {
      cameraErrorText?.classList.add('d-none');
      if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        cameraErrorText.textContent = 'Kamera langsung tidak tersedia di koneksi ini (gunakan HTTPS atau localhost, atau pilih file foto).';
        cameraErrorText?.classList.remove('d-none');
        cameraPanel?.classList.remove('d-none');
        return;
      }

      try {
        stream = await navigator.mediaDevices.getUserMedia({
          video: { facingMode: { ideal: 'environment' } },
          audio: false
        });
        cameraVideo.srcObject = stream;
        cameraPanel.classList.remove('d-none');
        updateClockBadge();
        clockTimer = setInterval(updateClockBadge, 1000);
      } catch (err) {
        cameraPanel.classList.remove('d-none');
        cameraErrorText.textContent = 'Gagal mengakses kamera: izinkan akses kamera atau pilih file foto.';
        cameraErrorText.classList.remove('d-none');
      }
    }

    toggleCameraBtn?.addEventListener('click', function () {
      if (!cameraPanel.classList.contains('d-none') && stream) {
        stopCamera();
      } else {
        startCamera();
      }
    });

    closeCameraBtn?.addEventListener('click', stopCamera);

    capturePhotoBtn?.addEventListener('click', function () {
      if (!stream || !cameraVideo.videoWidth || !cameraVideo.videoHeight) return;

      const width = cameraVideo.videoWidth;
      const height = cameraVideo.videoHeight;
      captureCanvas.width = width;
      captureCanvas.height = height;

      const ctx = captureCanvas.getContext('2d');
      ctx.drawImage(cameraVideo, 0, 0, width, height);

      const stampText = `SAJI • ${formatJakartaTimestamp(new Date())}`;
      const fontSize = Math.max(16, Math.round(width * 0.028));
      ctx.font = `bold ${fontSize}px monospace`;

      const textMetrics = ctx.measureText(stampText);
      const padX = Math.round(fontSize * 0.6);
      const padY = Math.round(fontSize * 0.45);
      const boxW = Math.ceil(textMetrics.width) + padX * 2;
      const boxH = fontSize + padY * 2;
      const boxX = Math.max(10, width - boxW - 14);
      const boxY = Math.max(10, height - boxH - 14);

      ctx.fillStyle = 'rgba(15, 23, 42, 0.78)';
      ctx.fillRect(boxX, boxY, boxW, boxH);

      ctx.fillStyle = '#ffffff';
      ctx.textBaseline = 'middle';
      ctx.fillText(stampText, boxX + padX, boxY + boxH / 2);

      captureCanvas.toBlob(function (blob) {
        if (!blob) return;
        const fileName = `bukti-rusak-${Date.now()}.jpg`;
        const capturedFile = new File([blob], fileName, { type: 'image/jpeg' });

        if (typeof DataTransfer !== 'undefined' && evidenceInput) {
          const dt = new DataTransfer();
          dt.items.add(capturedFile);
          evidenceInput.files = dt.files;
        }

        showPreview(capturedFile);
        stopCamera();
      }, 'image/jpeg', 0.88);
    });

    evidenceInput?.addEventListener('change', function () {
      const file = evidenceInput.files && evidenceInput.files[0] ? evidenceInput.files[0] : null;
      showPreview(file);
    });

    window.addEventListener('beforeunload', stopCamera);
  });
</script>
@endpush