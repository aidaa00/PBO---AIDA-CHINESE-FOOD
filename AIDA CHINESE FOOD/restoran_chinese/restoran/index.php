<?php
include_once "controllers/PenjualanController.php";
include_once "views/layout.php";

$controller = new PenjualanController();
$flash      = '';

if (isset($_GET['hapus'])) {
    $controller->model->delete($_GET['hapus']);
    header("Location: index.php?deleted=1");
    exit;
}

if (isset($_GET['deleted']))  $flash = 'Data penjualan berhasil dihapus.';
if (isset($_GET['added']))    $flash = 'Transaksi baru berhasil dicatat.';
if (isset($_GET['updated']))  $flash = 'Data penjualan berhasil diperbarui.';

$data  = $controller->model->getAll();
$rows  = [];
while ($row = $data->fetch_assoc()) $rows[] = $row;

$total_pendapatan  = $controller->model->getTotalPendapatan();
$total_transaksi   = $controller->model->getTotalTransaksi();
$rata_transaksi    = $total_transaksi > 0 ? $total_pendapatan / $total_transaksi : 0;

layout_header('Data Penjualan - AIDA Chinese Food');
?>

<div class="main fade-in">
  <div class="page-heading">
    <h1><span class="accent-line">Penjualan Makanan Chinese</h1>
    <p>Sistem informasi manajemen penjualan — AIDA Chinese Food</p>
  </div>

  <!-- Stats -->
  <div class="stats-row">
    <div class="stat-card">
      <span class="stat-label">Total Transaksi</span>
      <span class="stat-value"><?= $total_transaksi ?></span>
      <span class="stat-sub">pesanan tercatat</span>
    </div>
    <div class="stat-card">
      <span class="stat-label">Total Pendapatan</span>
      <span class="stat-value" style="font-size:1.25rem"><?= rupiah($total_pendapatan) ?></span>
      <span class="stat-sub">keseluruhan</span>
    </div>
    <div class="stat-card">
      <span class="stat-label">Rata-rata / Transaksi</span>
      <span class="stat-value" style="font-size:1.25rem"><?= rupiah($rata_transaksi) ?></span>
      <span class="stat-sub">per pesanan</span>
    </div>
  </div>

  <!-- Table card -->
  <div class="card">
    <div class="card-header">
      <span class="card-header-title">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        Riwayat Penjualan
        <span class="badge"><?= count($rows) ?> transaksi</span>
      </span>
      <a href="views/tambah.php" class="btn btn-primary">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Catat Penjualan
      </a>
    </div>

    <div class="table-wrap">
      <?php if (empty($rows)): ?>
      <div class="empty">
        <div class="empty-icon">🥢</div>
        <p>Belum ada data penjualan. Mulai catat transaksi pertama!</p>
        <a href="views/tambah.php" class="btn btn-primary">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Catat Penjualan
        </a>
      </div>
      <?php else: ?>
      <table>
        <thead>
          <tr>
            <th class="td-no">#</th>
            <th>Menu & Pembeli</th>
            <th>Kategori</th>
            <th>Qty</th>
            <th>Harga Satuan</th>
            <th>Total</th>
            <th style="text-align:right">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $i => $row): ?>
          <tr>
            <td class="td-no"><?= $i + 1 ?></td>
            <td>
              <div class="food-chip">
                <span class="food-emoji"><?= food_emoji($row['kategori']) ?></span>
                <div>
                  <div class="food-name"><?= htmlspecialchars($row['nama_makanan']) ?></div>
                  <div class="food-buyer">👤 <?= htmlspecialchars($row['nama_pembeli']) ?></div>
                </div>
              </div>
            </td>
            <td><span class="kategori-pill"><?= htmlspecialchars($row['kategori']) ?></span></td>
            <td><span class="qty-badge"><?= (int)$row['jumlah'] ?> pcs</span></td>
            <td class="price"><?= rupiah($row['harga_satuan']) ?></td>
            <td class="price price-total"><?= rupiah($row['total_harga']) ?></td>
            <td class="td-actions">
              <a href="views/edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit
              </a>
              <button class="btn btn-delete" onclick="openModal(<?= $row['id'] ?>, '<?= addslashes(htmlspecialchars($row['nama_makanan'])) ?>')">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                Hapus
              </button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Delete modal -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal">
    <div class="modal-icon">🗑️</div>
    <h3>Hapus Transaksi?</h3>
    <p id="modalText">Data akan dihapus secara permanen.</p>
    <div class="modal-actions">
      <button class="btn btn-edit" onclick="closeModal()">Batal</button>
      <a id="deleteLink" href="#" class="btn btn-delete">Ya, Hapus</a>
    </div>
  </div>
</div>

<?php if ($flash): ?>
<div class="toast" id="toast">✅ <?= htmlspecialchars($flash) ?></div>
<script>setTimeout(() => { const t = document.getElementById('toast'); if(t){ t.style.transition='opacity .4s'; t.style.opacity='0'; } }, 3200);</script>
<?php endif; ?>

<script>
  function openModal(id, name) {
    document.getElementById('modalText').textContent = 'Yakin menghapus transaksi "' + name + '"? Aksi ini tidak bisa dibatalkan.';
    document.getElementById('deleteLink').href = 'index.php?hapus=' + id;
    document.getElementById('deleteModal').classList.add('active');
  }
  function closeModal() {
    document.getElementById('deleteModal').classList.remove('active');
  }
  document.getElementById('deleteModal').addEventListener('click', e => { if (e.target === e.currentTarget) closeModal(); });
</script>

<?php layout_footer(); ?>
