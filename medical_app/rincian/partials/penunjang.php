<!-- =========================================================
     8. PENUNJANG
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            8. Penunjang
        </h3>
        <div class="card-tools">
            <span
                id="summary_penunjang"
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
                        Kali
                    </th>
                    <th width="220">
                        Biaya / Jumlah
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        NST
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="nst_kali"
                            id="nst_kali"
                            class="form-control"
                            value="<?= $rincian['nst_kali'] ?? 0; ?>">
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="nst_biaya"
                            id="nst_biaya"
                            class="form-control"
                            value="<?= $rincian['nst_biaya'] ?? 0; ?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        ECG
                    </td>
                    <td>
                        -
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="ecg_biaya"
                            id="ecg_biaya"
                            class="form-control"
                            value="<?= $rincian['ecg_biaya'] ?? 0; ?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        <input
                            type="text"
                            name="nama_penunjang_1"
                            id="nama_penunjang_1"
                            class="form-control"
                            value="<?= $rincian['nama_penunjang_1'] ?? ''; ?>">
                    </td>
                    <td>
                        -
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="jumlah_penunjang_1"
                            id="jumlah_penunjang_1"
                            class="form-control"
                            value="<?= $rincian['jumlah_penunjang_1'] ?? 0; ?>">
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL PENUNJANG
                </label>
                <input
                    type="number"
                    readonly
                    id="total_penunjang"
                    name="total_penunjang"
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_penunjang'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>