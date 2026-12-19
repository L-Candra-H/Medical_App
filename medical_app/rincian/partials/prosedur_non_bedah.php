<!-- =========================================================
     10. PROSEDUR NON BEDAH
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            10. Prosedur Non Bedah
        </h3>
        <div class="card-tools">
            <span
                id="summary_prosedur_non_bedah"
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
                    A. Biaya Persalinan
                </h5>
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    min="0"
                    name="biaya_persalinan"
                    id="biaya_persalinan"
                    class="form-control text-right"
                    value="<?= $rincian['biaya_persalinan'] ?? 0; ?>">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL PROSEDUR NON BEDAH
                </label>
                <input
                    type="number"
                    readonly
                    name="total_prosedur_non_bedah"
                    id="total_prosedur_non_bedah"
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_prosedur_non_bedah'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>