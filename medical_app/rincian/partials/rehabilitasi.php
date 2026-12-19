<!-- =========================================================
     16. REHABILITASI
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            16. Rehabilitasi
        </h3>
        <div class="card-tools">
            <span
                id="summary_rehabilitasi"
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
        <div class="row align-items-center mb-3">
            <div class="col-md-8">
                <h5 class="mb-0">
                    A. Rehabilitasi
                </h5>
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    min="0"
                    name="biaya_rehabilitasi"
                    id="biaya_rehabilitasi"
                    class="form-control text-right"
                    value="<?= $rincian['biaya_rehabilitasi'] ?? 0; ?>">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL REHABILITASI
                </label>
                <input
                    type="number"
                    readonly
                    name="total_rehabilitasi"
                    id="total_rehabilitasi"
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_rehabilitasi'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>