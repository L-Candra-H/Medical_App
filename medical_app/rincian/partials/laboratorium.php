<!-- =========================================================
     5. LABORATORIUM
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            5. Laboratorium
        </h3>
        <div class="card-tools">
            <span
                id="summary_laboratorium"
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
                    <th>
                        Asal Laboratorium
                    </th>
                    <th width="250">
                        Jumlah
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <input
                            type="text"
                            name="asal_laboratorium_1"
                            id="asal_laboratorium_1"
                            class="form-control"
                            value="<?= $rincian['asal_laboratorium_1'] ?? ''; ?>">
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="jumlah_laboratorium_1"
                            id="jumlah_laboratorium_1"
                            class="form-control"
                            value="<?= $rincian['jumlah_laboratorium_1'] ?? 0; ?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        <input
                            type="text"
                            name="asal_laboratorium_2"
                            id="asal_laboratorium_2"
                            class="form-control"
                            value="<?= $rincian['asal_laboratorium_2'] ?? ''; ?>">
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="jumlah_laboratorium_2"
                            id="jumlah_laboratorium_2"
                            class="form-control"
                            value="<?= $rincian['jumlah_laboratorium_2'] ?? 0; ?>">
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL LABORATORIUM
                </label>
                <input
                    type="number"
                    readonly
                    name="total_laboratorium"
                    id="total_laboratorium"
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_laboratorium'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>