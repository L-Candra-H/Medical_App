<!-- =========================================================
     7. SEWA ALAT
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            7. Sewa Alat
        </h3>
        <div class="card-tools">
            <span
                id="summary_sewa_alat"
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
            <thead>
                <tr>
                    <th>Keterangan</th>
                    <th width="180">
                        Seri / Kali
                    </th>
                    <th width="220">
                        Biaya
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Phototerapi</td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="phototerapi_seri"
                            id="phototerapi_seri"
                            class="form-control"
                            value="<?= $rincian['phototerapi_seri'] ?? 0; ?>">
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="phototerapi_biaya"
                            id="phototerapi_biaya"
                            class="form-control"
                            value="<?= $rincian['phototerapi_biaya'] ?? 0; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Suction</td>
                    <td>-</td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="biaya_suction"
                            id="biaya_suction"
                            class="form-control"
                            value="<?= $rincian['biaya_suction'] ?? 0; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Syringe Pump</td>
                    <td>-</td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="biaya_syringe"
                            id="biaya_syringe"
                            class="form-control"
                            value="<?= $rincian['biaya_syringe'] ?? 0; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Incubator</td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="incubator_kali"
                            id="incubator_kali"
                            class="form-control"
                            value="<?= $rincian['incubator_kali'] ?? 0; ?>">
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="incubator_biaya"
                            id="incubator_biaya"
                            class="form-control"
                            value="<?= $rincian['incubator_biaya'] ?? 0; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Nebulizer</td>
                    <td>-</td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="nebulizer_biaya"
                            id="nebulizer_biaya"
                            class="form-control"
                            value="<?= $rincian['nebulizer_biaya'] ?? 0; ?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        <input
                            type="text"
                            name="nama_alat_1"
                            id="nama_alat_1"
                            class="form-control"
                            value="<?= $rincian['nama_alat_1'] ?? ''; ?>">
                    </td>
                    <td>-</td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="jumlah_alat_1"
                            id="jumlah_alat_1"
                            class="form-control"
                            value="<?= $rincian['jumlah_alat_1'] ?? 0; ?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        <input
                            type="text"
                            name="nama_alat_2"
                            id="nama_alat_2"
                            class="form-control"
                            value="<?= $rincian['nama_alat_2'] ?? ''; ?>">
                    </td>
                    <td>-</td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="jumlah_alat_2"
                            id="jumlah_alat_2"
                            class="form-control"
                            value="<?= $rincian['jumlah_alat_2'] ?? 0; ?>">
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL SEWA ALAT
                </label>
                <input
                    type="number"
                    readonly
                    id="total_sewa_alat"
                    name="total_sewa_alat"
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_sewa_alat'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>