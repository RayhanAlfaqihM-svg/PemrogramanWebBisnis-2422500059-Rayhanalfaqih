<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Laporan Penjualan</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <form method="post">
                        <div class="row align-items-end">
                            <div class="col-md-3">
                                <label>Tanggal Mulai</label>
                                <input type="date" class="form-control" name="tgl_mulai" value="<?= htmlspecialchars($tgl_mulai ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <label>Tanggal Akhir</label>
                                <input type="date" class="form-control" name="tgl_akhir" value="<?= htmlspecialchars($tgl_akhir ?? '') ?>">
                            </div>
                            <div class="col-md-4 mt-2 mt-md-0">
                                <button type="submit" class="btn btn-primary">Tampil</button>
                                <button onclick="window.print()" type="button" class="btn btn-success">Cetak</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Tanggal</th>
                                <th>Nama</th>
                                <th>Total Pesanan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($list_laporan)) : ?>
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada data. Silakan pilih tanggal mulai dan tanggal akhir.</td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; $total = 0;
                                foreach ($list_laporan as $laporan) :
                                    $total += (int) ($laporan['total_pesanan'] ?? 0); ?>
                                    <tr>
                                        <td><?= $no ?></td>
                                        <td><?= htmlspecialchars($laporan['tanggal_pesanan']) ?></td>
                                        <td><?= htmlspecialchars($laporan['nama_pelanggan'] ?? '-') ?></td>
                                        <td>Rp. <?= number_format($laporan['total_pesanan'] ?? 0) ?></td>
                                    </tr>
                                <?php $no++; endforeach; ?>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                                    <td><strong>Rp. <?= number_format($total) ?></strong></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>