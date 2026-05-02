<?php
include_once "../controllers/PenjualanController.php";
include_once "layout.php";

$controller = new PenjualanController();
$errors     = [];
$kategoris  = ['Dim Sum','Mie & Bihun','Nasi','Sup','Seafood','Daging','Minuman','Dessert'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../index.php");
    exit;
}

$id   = (int) $_GET['id'];
$data = $controller->model->getById($id);
$row  = $data->fetch_assoc();

if (!$row) {
    header("Location: ../index.php");
    exit;
}

if (isset($_POST['update'])) {
    $nama_pembeli = trim($_POST['nama_pembeli']  ?? '');
    $nama_makanan = trim($_POST['nama_makanan']  ?? '');
    $kategori     = trim($_POST['kategori']       ?? '');
    $jumlah       = (int) ($_POST['jumlah']       ?? 0);
    $harga_satuan = (float) str_replace(['.', ','], ['', '.'], $_POST['harga_satuan'] ?? '0');

    if ($nama_pembeli === '')             $errors[] = 'Nama pembeli tidak boleh kosong.';
    if ($nama_makanan === '')             $errors[] = 'Nama makanan tidak boleh kosong.';
    if (!in_array($kategori, $kategoris)) $errors[] = 'Pilih kategori yang valid.';
    if ($jumlah <= 0)                     $errors[] = 'Jumlah harus lebih dari 0.';
    if ($harga_satuan <= 0)               $errors[] = 'Harga satuan harus lebih dari 0.';

    if (empty($errors)) {
        $controller->model->update($id, $nama_pembeli, $nama_makanan, $kategori, $jumlah, $harga_satuan);
        header("Location: ../index.php?updated=1");
        exit;
    }

    $row['nama_pembeli'] = $nama_pembeli;
    $row['nama_makanan'] = $nama_makanan;
    $row['kategori']     = $kategori;
    $row['jumlah']       = $jumlah;
    $row['harga_satuan'] = $harga_satuan;
}

layout_header('Edit Penjualan - AIDA Chinese Food', '../index.php');
?>

<div class="main fade-in">
  <div class="page-heading">
    <h1>Edit <span class="accent-line">Transaksi</span></h1>
    <p>Perbarui data penjualan di bawah ini.</p>
  </div>

  <?php if (!empty($errors)): ?>
  <div class="alert-error">
    <?php foreach ($errors as $e): ?><div>⚠ <?= htmlspecialchars($e) ?></div><?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="card form-card">
    <form method="POST" novalidate>
      <div class="form-body">

        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="nama_pembeli">Nama Pembeli</label>
            <input class="form-control" type="text" id="nama_pembeli" name="nama_pembeli"
              placeholder="Nama pembeli"
              value="<?= htmlspecialchars($row['nama_pembeli']) ?>" autocomplete="off" required />
          </div>
          <div class="form-group">
            <label class="form-label" for="kategori">Kategori Menu</label>
            <select class="form-control" id="kategori" name="kategori" required>
              <option value="">-- Pilih Kategori --</option>
              <?php foreach ($kategoris as $k): ?>
              <option value="<?= $k ?>" <?= ($row['kategori'] === $k) ? 'selected' : '' ?>>
                <?= food_emoji($k) ?> <?= $k ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="nama_makanan">Nama Makanan</label>
          <input class="form-control" type="text" id="nama_makanan" name="nama_makanan"
            placeholder="Nama menu"
            value="<?= htmlspecialchars($row['nama_makanan']) ?>" autocomplete="off" required />
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="jumlah">Jumlah (pcs)</label>
            <input class="form-control" type="number" id="jumlah" name="jumlah"
              placeholder="1" min="1"
              value="<?= (int)$row['jumlah'] ?>" required />
          </div>
          <div class="form-group">
            <label class="form-label" for="harga_satuan">Harga Satuan (Rp)</label>
            <input class="form-control" type="number" id="harga_satuan" name="harga_satuan"
              placeholder="25000" min="0" step="500"
              value="<?= (float)$row['harga_satuan'] ?>" required />
            <div class="form-hint">Masukkan angka tanpa titik/koma</div>
          </div>
        </div>

        <div style="background:var(--surface2);border:1px solid var(--border);border-radius:10px;padding:.9rem 1rem;display:flex;justify-content:space-between;align-items:center;">
          <span style="font-size:.82rem;color:var(--muted);">Estimasi Total</span>
          <span id="previewTotal" style="font-family:'Playfair Display',serif;font-weight:700;color:var(--accent);font-size:1.15rem;">
            Rp <?= number_format((int)$row['jumlah'] * (float)$row['harga_satuan'], 0, ',', '.') ?>
          </span>
        </div>

      </div>
      <div class="form-footer">
        <button type="submit" name="update" class="btn btn-primary">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
          Update Transaksi
        </button>
        <a href="../index.php" class="btn btn-edit">Batal</a>
      </div>
    </form>
  </div>
</div>

<script>
  function updatePreview() {
    const qty   = parseInt(document.getElementById('jumlah').value) || 0;
    const price = parseFloat(document.getElementById('harga_satuan').value) || 0;
    document.getElementById('previewTotal').textContent =
      'Rp ' + (qty * price).toLocaleString('id-ID');
  }
  document.getElementById('jumlah').addEventListener('input', updatePreview);
  document.getElementById('harga_satuan').addEventListener('input', updatePreview);
</script>

<?php layout_footer(); ?>
