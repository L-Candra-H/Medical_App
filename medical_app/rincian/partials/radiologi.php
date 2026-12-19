<!-- =========================================================
     6. RADIOLOGI
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            6. Radiologi
        </h3>
        <div class="card-tools">
            <span
                id="summary_radiologi"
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
        <div class="row mb-3 align-items-center">
            <div class="col-md-8">
                <h5 class="mb-0">
                    A. USG
                </h5>
            </div>
            <div class="col-md-2">
                <input
                    type="number"
                    min="0"
                    name="usg_banyak"
                    id="usg_banyak"
                    class="form-control"
                    value="<?= $rincian['usg_banyak'] ?? 0; ?>">
            </div>
            <div class="col-md-2">
                <input
                    type="number"
                    min="0"
                    name="jumlah_usg"
                    id="jumlah_usg"
                    class="form-control"
                    value="<?= $rincian['jumlah_usg'] ?? 0; ?>">
            </div>
        </div>
        <hr>
        <h5 class="mb-3">
            B. Radiologi Tambahan
        </h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>
                        Keterangan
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
                            name="radiologi_tambahan_1"
                            id="radiologi_tambahan_1"
                            class="form-control"
                            value="<?= $rincian['radiologi_tambahan_1'] ?? ''; ?>">
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="jumlah_radiologi_tambahan_1"
                            id="jumlah_radiologi_tambahan_1"
                            class="form-control"
                            value="<?= $rincian['jumlah_radiologi_tambahan_1'] ?? 0; ?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        <input
                            type="text"
                            name="radiologi_tambahan_2"
                            id="radiologi_tambahan_2"
                            class="form-control"
                            value="<?= $rincian['radiologi_tambahan_2'] ?? ''; ?>">
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="jumlah_radiologi_tambahan_2"
                            id="jumlah_radiologi_tambahan_2"
                            class="form-control"
                            value="<?= $rincian['jumlah_radiologi_tambahan_2'] ?? 0; ?>">
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="row mb-4">
            <div class="col-md-4 offset-md-8">
                <label>
                    Jumlah Radiologi Tambahan
                </label>
                <input
                    type="number"
                    readonly
                    name="total_radiologi_tambahan"
                    id="total_radiologi_tambahan"
                    class="form-control font-weight-bold"
                    value="<?= $rincian['total_radiologi_tambahan'] ?? 0; ?>">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL RADIOLOGI
                </label>
                <input
                    type="number"
                    readonly
                    name="total_radiologi"
                    id="total_radiologi"
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_radiologi'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>