<!-- =========================================================
     12. OBAT KEMOTERAPI
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            12. Obat Kemoterapi 
        </h3>
        <div class="card-tools">
            <span
                id="summary_obat_kemoterapi"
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
                    A. Obat Kemoterapi
                </h5>
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    min="0"
                    name="jumlah_obat_kemoterapi"
                    id="jumlah_obat_kemoterapi"
                    class="form-control text-right"
                    value="<?= $rincian['jumlah_obat_kemoterapi'] ?? 0; ?>">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL OBAT KEMOTERAPI
                </label>
                <input
                    type="number"
                    readonly
                    name="total_obat_kemoterapi"
                    id="total_obat_kemoterapi"
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_obat_kemoterapi'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>