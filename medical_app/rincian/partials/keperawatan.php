<!-- =========================================================
     2. KEPERAWATAN
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            2. Keperawatan
        </h3>
        <div class="card-tools">
            <span
                id="summary_keperawatan"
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
    </div>

    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col-md-8">
                <h5 class="mb-0">
                    A. Jasa Tindakan Keperawatan
                </h5>
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    min="0"
                    step="0.01"
                    name="jasa_tindakan"
                    id="jasa_tindakan"
                    class="form-control hitung-keperawatan text-right"
                    value="<?= $rincian['jasa_tindakan'] ?? 0; ?>">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL KEPERAWATAN
                </label>
                <input
                    type="number"
                    min="0"
                    step="0.01"
                    name="total_keperawatan"
                    id="total_keperawatan"
                    readonly
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_keperawatan'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>