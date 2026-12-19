<!-- =========================================================
     14. PROSEDUR BEDAH
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            14. Prosedur Bedah
        </h3>
        <div class="card-tools">
            <span
                id="summary_prosedur_bedah"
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
                    A. Kamar Operasi
                </h5>
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    min="0"
                    name="kamar_operasi"
                    id="kamar_operasi"
                    class="form-control text-right"
                    value="<?= $rincian['kamar_operasi'] ?? 0; ?>">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL PROSEDUR BEDAH
                </label>
                <input
                    type="number"
                    readonly
                    name="total_prosedur_bedah"
                    id="total_prosedur_bedah"
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_prosedur_bedah'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>