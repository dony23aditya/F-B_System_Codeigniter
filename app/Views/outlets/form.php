<?php
$selectedDays = json_decode($outlet['operating_days'] ?? '[]', true);
if (! is_array($selectedDays)) $selectedDays = [];
$selectedDays = old('operating_days', $selectedDays);
if (! is_array($selectedDays)) $selectedDays = [];
$typeValue = old('business_type', $outlet['business_type'] ?? 'restaurant');
$brandValue = (string) old('brand_id', $outlet['brand_id'] ?? '');
$openingValue = old('opening_time', isset($outlet['opening_time']) ? substr((string) $outlet['opening_time'], 0, 5) : '');
$closingValue = old('closing_time', isset($outlet['closing_time']) ? substr((string) $outlet['closing_time'], 0, 5) : '');
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#082e37"><link rel="stylesheet" href="/assets/app.css"><link rel="stylesheet" href="/assets/setup.css"><link rel="stylesheet" href="/assets/outlet.css"><title><?= empty($outlet['id']) ? 'Tambah Outlet' : 'Edit Outlet' ?> · SAHABIZ</title></head>
<body class="outlet-page"><header class="outlet-top"><a class="setup-brand" href="/"><img src="/assets/sahabiz-brand.jpg" alt="SAHABIZ"><span><b>SAHABIZ</b><small>F&amp;B Modern System</small></span></a><a class="setup-shortcut" href="/outlets">Kembali ke daftar outlet</a></header>
<main class="outlet-shell outlet-form-shell"><div class="outlet-heading"><div><div class="setup-kicker">BUSINESS CONFIGURATION</div><h1><?= empty($outlet['id']) ? 'Tambah Outlet' : 'Edit Outlet' ?></h1><p>Isi informasi lokasi dan operasional outlet.</p></div></div>
<?php if ($errors !== []): ?><div class="outlet-alert error" role="alert"><b>Periksa kembali formulir:</b><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul></div><?php endif ?>
<form method="post" action="/outlets/save" class="outlet-form">
<?= csrf_field() ?><?php if (! empty($outlet['id'])): ?><input type="hidden" name="id" value="<?= (int) $outlet['id'] ?>"><?php endif ?>
<section class="outlet-card"><div class="outlet-section-head"><span>01</span><div><h2>Identitas Outlet</h2><p>Kode, nama, brand, dan jenis usaha.</p></div></div><div class="outlet-grid">
<label class="outlet-field">Kode Outlet <em>*</em><input name="code" required maxlength="32" value="<?= esc(old('code', $outlet['code'] ?? '')) ?>" placeholder="Mis. JKT-001"></label>
<label class="outlet-field">Nama Outlet <em>*</em><input name="name" required maxlength="160" value="<?= esc(old('name', $outlet['name'] ?? '')) ?>"></label>
<label class="outlet-field">Brand<select name="brand_id"><option value="">Tanpa brand</option><?php foreach ($brands as $brand): ?><option value="<?= (int) $brand['id'] ?>" <?= $brandValue === (string) $brand['id'] ? 'selected' : '' ?>><?= esc($brand['name']) ?></option><?php endforeach ?></select></label>
<label class="outlet-field">Jenis Outlet <em>*</em><select name="business_type" required><?php foreach ($types as $value => $label): ?><option value="<?= esc($value) ?>" <?= $typeValue === $value ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach ?></select></label>
</div></section>
<section class="outlet-card"><div class="outlet-section-head"><span>02</span><div><h2>Alamat &amp; Kontak</h2><p>Informasi lokasi dan penanggung jawab outlet.</p></div></div><div class="outlet-grid">
<label class="outlet-field wide">Alamat Outlet<textarea name="address" rows="3" maxlength="4000"><?= esc(old('address', $outlet['address'] ?? '')) ?></textarea></label>
<label class="outlet-field">Nomor Telepon<input name="phone" type="tel" maxlength="40" value="<?= esc(old('phone', $outlet['phone'] ?? '')) ?>"></label>
<label class="outlet-field">Email Outlet<input name="email" type="email" maxlength="190" value="<?= esc(old('email', $outlet['email'] ?? '')) ?>"></label>
<label class="outlet-field">Nama Manager<input name="manager_name" maxlength="160" value="<?= esc(old('manager_name', $outlet['manager_name'] ?? '')) ?>"></label>
</div></section>
<section class="outlet-card"><div class="outlet-section-head"><span>03</span><div><h2>Jam &amp; Hari Operasional</h2><p>Atur jam buka dan hari operasional outlet.</p></div></div><div class="outlet-grid">
<label class="outlet-field">Jam Buka<input name="opening_time" type="time" value="<?= esc($openingValue) ?>"></label>
<label class="outlet-field">Jam Tutup<input name="closing_time" type="time" value="<?= esc($closingValue) ?>"></label>
<fieldset class="outlet-field wide days-field"><legend>Hari Operasional</legend><div class="days-grid"><?php foreach ($days as $day => $label): ?><label class="day-choice"><input type="checkbox" name="operating_days[]" value="<?= esc($day) ?>" <?= in_array($day, $selectedDays, true) ? 'checked' : '' ?>><span><?= esc($label) ?></span></label><?php endforeach ?></div></fieldset>
</div></section>
<section class="outlet-card"><div class="outlet-section-head"><span>04</span><div><h2>Kapasitas &amp; Fasilitas</h2><p>Kapasitas pengunjung, meja, area, dapur, dan gudang.</p></div></div><div class="outlet-grid">
<label class="outlet-field">Kapasitas Pengunjung<input name="capacity" type="number" min="0" max="999999" step="1" value="<?= esc(old('capacity', (string) ($outlet['capacity'] ?? ''))) ?>"></label>
<label class="outlet-field">Jumlah Meja<input name="table_count" type="number" min="0" max="999999" step="1" value="<?= esc(old('table_count', (string) ($outlet['table_count'] ?? ''))) ?>"></label>
<label class="outlet-field">Jumlah Area<input name="area_count" type="number" min="0" max="999999" step="1" value="<?= esc(old('area_count', (string) ($outlet['area_count'] ?? ''))) ?>"></label>
<label class="outlet-field">Dapur Utama<input name="primary_kitchen" maxlength="160" value="<?= esc(old('primary_kitchen', $outlet['primary_kitchen'] ?? '')) ?>" placeholder="Nama/identifikasi dapur utama"></label>
<label class="outlet-field">Gudang<input name="warehouse_name" maxlength="160" value="<?= esc(old('warehouse_name', $outlet['warehouse_name'] ?? '')) ?>" placeholder="Nama/identifikasi gudang"></label>
<label class="outlet-field">Status Outlet<select name="status" required><option value="active" <?= old('status', $outlet['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif</option><option value="inactive" <?= old('status', $outlet['status'] ?? 'active') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option></select></label>
</div></section><div class="outlet-actions"><a class="outlet-cancel" href="/outlets">Batal</a><button class="outlet-primary" type="submit">Simpan Outlet</button></div>
</form><footer class="outlet-footer">SAHABIZ · Outlet Management <span>Perubahan dicatat pada audit log.</span></footer></main></body></html>
