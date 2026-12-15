<style>
.product-img {
    width: 60px;
    height: auto;
}
</style>

<div class="container mb-4 mt-4">
    <h2 class="mb-4">Histori Pesanan</h2>

    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php if (empty($pesanan)): ?>
        <div class="alert alert-info">Anda belum memiliki pesanan.</div>
    <?php else: ?>
        <?php foreach ($pesanan as $order): ?>
            <?php
            $isPaid = isset($order['status_pembayaran']) && $order['status_pembayaran'] === 'Bayar';
            $produkList = $order['produk'] ?? [];
            $idPesanan = htmlspecialchars((string) ($order['id_pesanan'] ?? ''), ENT_QUOTES, 'UTF-8');
            $tanggalPesanan = !empty($order['tanggal_pesanan'])
                ? date('d-m-Y H:i', strtotime($order['tanggal_pesanan']))
                : '-';
            ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Pesanan #<?= $idPesanan ?></h5>
                        <small class="text-muted">Tanggal: <?= htmlspecialchars($tanggalPesanan, ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                    <span class="badge bg-primary"><?= count($produkList) ?> jenis produk</span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Produk</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col">Jumlah</th>
                                    <th scope="col">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($produkList as $item): ?>
                                    <?php
                                    $harga = (float) ($item['harga'] ?? 0);
                                    $jumlah = (int) ($item['jumlah'] ?? 0);
                                    $subtotal = $harga * $jumlah;
                                    $namaProduk = htmlspecialchars((string) ($item['nama_produk'] ?? ''), ENT_QUOTES, 'UTF-8');
                                    $gambarProduk = htmlspecialchars((string) ($item['gambar'] ?? ''), ENT_QUOTES, 'UTF-8');
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?= $gambarProduk ?>"
                                                     alt="<?= $namaProduk ?>"
                                                     class="me-3 product-img">
                                                <div>
                                                    <strong><?= $namaProduk ?></strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Rp <?= number_format($harga, 0, ',', '.') ?></td>
                                        <td><?= $jumlah ?></td>
                                        <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total Pesanan:</strong></td>
                                    <td><strong>Rp <?= number_format((float) ($order['total_pesanan'] ?? 0), 0, ',', '.') ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <?php if ($isPaid): ?>
                            <?php if (!empty($order['pengiriman'])): ?>
                                <?php
                                $ekspedisi = htmlspecialchars((string) ($order['pengiriman']['ekspedisi'] ?? '-'), ENT_QUOTES, 'UTF-8');
                                $noResi = htmlspecialchars((string) ($order['pengiriman']['no_resi'] ?? '-'), ENT_QUOTES, 'UTF-8');
                                $tanggalKirim = htmlspecialchars((string) ($order['pengiriman']['tanggal_kirim'] ?? '-'), ENT_QUOTES, 'UTF-8');
                                ?>
                                <small class="text-muted">Pengiriman:</small><br>
                                <span class="badge bg-info"><?= $ekspedisi ?> - <?= $noResi ?></span>
                                <small class="text-muted">(<?= $tanggalKirim ?>)</small>
                            <?php else: ?>
                                <small class="text-muted">Sudah bayar, menunggu pengiriman.</small>
                            <?php endif; ?>
                        <?php else: ?>
                            <small class="text-muted">Status kirim muncul setelah bayar.</small>
                        <?php endif; ?>
                    </div>

                    <div>
                        <?php if ($isPaid): ?>
                            <button type="button" class="btn btn-secondary btn-sm" disabled>
                                <i class="fas fa-check-circle"></i> Sudah dibayar
                            </button>
                        <?php else: ?>
                            <?php $payUrl = base_url('pembayaran/' . ($order['id_pesanan'] ?? '')); ?>
                            <a href="<?= htmlspecialchars($payUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-success btn-sm">
                                <i class="fas fa-money-bill-wave"></i> Bayar Pesanan
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>