<!-- =========================================================
     4. KONSULTASI
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            4. Konsultasi
        </h3>
        <div class="card-tools">
            <span
                id="summary_konsultasi"
                class="badge badge-light mr-2">
                Rp 0
            </span>
            <button
                type="button"
                class="btn btn-tool"
                data-card-widget="collapse">
                <i class="fas fa-plus"></i>
            </button>
        </div>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
           <thead class="text-center">
                <tr>
                    <th>Dokter Konsultasi</th>
                    <th width="150">Jumlah</th>
                    <th width="200">Biaya</th>
                </tr>
            </thead>
            <tbody>
                <?php for($i=1; $i<=3; $i++): ?>
                <tr>
                    <td>
                        <select
                            name="dokter_konsultasi_<?= $i ?>"
                            id="dokter_konsultasi_<?= $i ?>"
                            class="form-control">
                            <option value="">
                                -- Pilih Dokter --
                            </option>
                            <?php foreach($dokterList as $d): ?>
                                <option
                                    value="<?= $d['kd_dokter']; ?>"
                                    <?= (($rincian["dokter_konsultasi_$i"] ?? '') == $d['kd_dokter']) ? 'selected' : ''; ?>>
                                    <?= $d['nm_dokter']; ?>
                                    (<?= $d['nm_sps']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="jumlah_konsul_<?= $i ?>"
                            id="jumlah_konsul_<?= $i ?>"
                            class="form-control hitung-konsultasi"
                            value="<?= $rincian["jumlah_konsul_$i"] ?? 0; ?>">
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="biaya_konsul_<?= $i ?>"
                            id="biaya_konsul_<?= $i ?>"
                            class="form-control hitung-konsultasi"
                            value="<?= $rincian["biaya_konsul_$i"] ?? 0; ?>">
                    </td>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL KONSULTASI
                </label>
                <input
                    type="number"
                    readonly
                    name="total_konsultasi"
                    id="total_konsultasi"
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_konsultasi'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>