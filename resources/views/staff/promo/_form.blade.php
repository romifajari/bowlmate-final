@php
  $promotion = $promotion ?? null;
  $selectedMenus = collect(old('menu_ids', $promotion ? $promotion->menus->pluck('id')->all() : []))->map(fn ($id) => (int) $id)->all();
@endphp

<div class="row g-3">
  <div class="col-md-6">
    <label for="name" class="form-label fw-semibold">Nama promo</label>
    <input id="name" type="text" name="name" value="{{ old('name', $promotion->name ?? '') }}" class="form-control" maxlength="100" required>
  </div>
  <div class="col-md-3">
    <label for="type" class="form-label fw-semibold">Jenis potongan</label>
    <select id="type" name="type" class="form-select" required>
      <option value="percent" {{ old('type', $promotion->type ?? 'percent') === 'percent' ? 'selected' : '' }}>Persen (%)</option>
      <option value="fixed" {{ old('type', $promotion->type ?? '') === 'fixed' ? 'selected' : '' }}>Rupiah</option>
    </select>
  </div>
  <div class="col-md-3">
    <label for="value" class="form-label fw-semibold">Nilai potongan</label>
    <input id="value" type="number" name="value" value="{{ old('value', $promotion->value ?? '') }}" class="form-control" min="1" required>
    <div class="form-text">Persen: 1&ndash;100. Rupiah: nominal per porsi.</div>
  </div>

  <div class="col-md-4">
    <label for="starts_at" class="form-label fw-semibold">Mulai (opsional)</label>
    <input id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', $promotion && $promotion->starts_at ? $promotion->starts_at->format('Y-m-d\TH:i') : '') }}" class="form-control">
  </div>
  <div class="col-md-4">
    <label for="ends_at" class="form-label fw-semibold">Selesai (opsional)</label>
    <input id="ends_at" type="datetime-local" name="ends_at" value="{{ old('ends_at', $promotion && $promotion->ends_at ? $promotion->ends_at->format('Y-m-d\TH:i') : '') }}" class="form-control">
  </div>
  <div class="col-md-4 d-flex align-items-end">
    <div class="form-check">
      <input type="hidden" name="is_active" value="0">
      <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $promotion->is_active ?? true) ? 'checked' : '' }}>
      <label class="form-check-label" for="is_active">Promo aktif</label>
    </div>
  </div>
</div>

<div class="mt-4">
  <div class="fw-semibold mb-2">Menu yang ikut promo</div>
  @error('menu_ids')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
  @if($menus->isEmpty())
    <p class="text-muted mb-0">Belum ada menu di outlet ini.</p>
  @else
    <div class="row g-2">
      @foreach($menus as $menu)
        <div class="col-md-6">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="menu_ids[]" id="menu-{{ $menu->id }}" value="{{ $menu->id }}" {{ in_array($menu->id, $selectedMenus, true) ? 'checked' : '' }}>
            <label class="form-check-label" for="menu-{{ $menu->id }}">
              {{ $menu->name }} <span class="text-muted small">&middot; Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
            </label>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
