<!-- =========================================================
     17. RAWAT INTENSIF
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            17. Rawat Intensif
        </h3>
        <div class="card-tools">
            <span
                id="summary_rawat_intensif"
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
                <input
                    type="text"
                    name="nama_biaya_rawat_intensif"
                    id="nama_biaya_rawat_intensif"
                    class="form-control"
                    placeholder="Nama Biaya Rawat Intensif"
                    value="<?= $rincian['nama_biaya_rawat_intensif'] ?? ''; ?>">
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    min="0"
                    name="jumlah_biaya_rawat_intensif"
                    id="jumlah_biaya_rawat_intensif"
                    class="form-control text-right"
                    value="<?= $rincian['jumlah_biaya_rawat_intensif'] ?? 0; ?>">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL RAWAT INTENSIF
                </label>
                <input
                    type="number"
                    readonly
                    name="total_rawat_intensif"
                    id="total_rawat_intensif"
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_rawat_intensif'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>