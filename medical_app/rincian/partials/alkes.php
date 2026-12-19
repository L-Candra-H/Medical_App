<!-- =========================================================
     15. ALKES
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            15. Alkes
        </h3>
        <div class="card-tools">
            <span
                id="summary_alkes"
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
                    <th width="250">
                        Biaya
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        Peralatan Tindakan
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="peralatan_tindakan"
                            id="peralatan_tindakan"
                            class="form-control"
                            value="<?= $rincian['peralatan_tindakan'] ?? 0; ?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        <input
                            type="text"
                            name="nama_alkes_1"
                            id="nama_alkes_1"
                            class="form-control"
                            value="<?= $rincian['nama_alkes_1'] ?? ''; ?>">
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="biaya_alkes_1"
                            id="biaya_alkes_1"
                            class="form-control"
                            value="<?= $rincian['biaya_alkes_1'] ?? 0; ?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        <input
                            type="text"
                            name="nama_alkes_2"
                            id="nama_alkes_2"
                            class="form-control"
                            value="<?= $rincian['nama_alkes_2'] ?? ''; ?>">
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="biaya_alkes_2"
                            id="biaya_alkes_2"
                            class="form-control"
                            value="<?= $rincian['biaya_alkes_2'] ?? 0; ?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        <input
                            type="text"
                            name="nama_alkes_3"
                            id="nama_alkes_3"
                            class="form-control"
                            value="<?= $rincian['nama_alkes_3'] ?? ''; ?>">
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="biaya_alkes_3"
                            id="biaya_alkes_3"
                            class="form-control"
                            value="<?= $rincian['biaya_alkes_3'] ?? 0; ?>">
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL ALKES
                </label>
                <input
                    type="number"
                    readonly
                    name="total_alkes"
                    id="total_alkes"
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_alkes'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>