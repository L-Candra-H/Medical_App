<!-- =========================================================
     1. KAMAR / AKOMODASI
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            1. Kamar / Akomodasi
        </h3>
        <div class="card-tools">
            <span
                id="summary_kamar_akomodasi"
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

        <!-- =====================================================
             A. KAMAR PERAWATAN
        ====================================================== -->

        <h5 class="mb-3">
            A. Kamar Perawatan
        </h5>
        <table class="table table-bordered">
            <thead class="text-center">
            <tr>
                <th>Jenis</th>
                <th>Mulai</th>
                <th>Selesai</th>
                <th>Hari</th>
                <th>Tarif</th>
                <th>Total</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>Ibu</td>
                <td>
                    <input
                        type="date"
                        name="ibu_mulai"
                        id="ibu_mulai"
                        class="form-control"
                        value="<?= $rincian['ibu_mulai'] ?? ''; ?>">
                </td>
                <td>
                    <input
                        type="date"
                        name="ibu_selesai"
                        id="ibu_selesai"
                        class="form-control"
                        value="<?= $rincian['ibu_selesai'] ?? ''; ?>">
                </td>
                <td>
                    <input
                        type="number"
                        name="ibu_hari"
                        id="ibu_hari"
                        readonly
                        class="form-control"
                        value="<?= $rincian['ibu_hari'] ?? 0; ?>">
                </td>
                <td>
                    <input
                        type="number"
                        name="ibu_tarif"
                        id="ibu_tarif"
                        readonly
                        class="form-control"
                        value="<?= $rincian['ibu_tarif'] ?? 0; ?>">
                </td>
                <td>
                    <input
                        type="number"
                        name="ibu_total"
                        id="ibu_total"
                        readonly
                        class="form-control"
                        value="<?= $rincian['ibu_total'] ?? 0; ?>">
                </td>
            </tr>
            <tr>
                <td>Bayi</td>
                <td>
                    <input
                        type="date"
                        name="bayi_mulai"
                        id="bayi_mulai"
                        class="form-control"
                        value="<?= $rincian['bayi_mulai'] ?? ''; ?>">
                </td>
                <td>
                    <input
                        type="date"
                        name="bayi_selesai"
                        id="bayi_selesai"
                        class="form-control"
                        value="<?= $rincian['bayi_selesai'] ?? ''; ?>">
                </td>
                <td>
                    <input
                        type="number"
                        name="bayi_hari"
                        id="bayi_hari"
                        readonly
                        class="form-control"
                        value="<?= $rincian['bayi_hari'] ?? 0; ?>">
                </td>
                <td>
                    <input
                        type="number"
                        name="bayi_tarif"
                        id="bayi_tarif"
                        class="form-control"
                        value="<?= $rincian['bayi_tarif'] ?? 0; ?>">
                </td>
                <td>
                    <input
                        type="number"
                        name="bayi_total"
                        id="bayi_total"
                        readonly
                        class="form-control"
                        value="<?= $rincian['bayi_total'] ?? 0; ?>">
                </td>
            </tr>
            <tr>
                <td>Anak</td>
                <td>
                    <input
                        type="date"
                        name="anak_mulai"
                        id="anak_mulai"
                        class="form-control"
                        value="<?= $rincian['anak_mulai'] ?? ''; ?>">
                </td>
                <td>
                    <input
                        type="date"
                        name="anak_selesai"
                        id="anak_selesai"
                        class="form-control"
                        value="<?= $rincian['anak_selesai'] ?? ''; ?>">
                </td>
                <td>
                    <input
                        type="number"
                        name="anak_hari"
                        id="anak_hari"
                        readonly
                        class="form-control"
                        value="<?= $rincian['anak_hari'] ?? 0; ?>">
                </td>
                <td>
                    <input
                        type="number"
                        name="anak_tarif"
                        id="anak_tarif"
                        readonly
                        class="form-control"
                        value="<?= $rincian['anak_tarif'] ?? 0; ?>">
                </td>
                <td>
                    <input
                        type="number"
                        name="anak_total"
                        id="anak_total"
                        readonly
                        class="form-control"
                        value="<?= $rincian['anak_total'] ?? 0; ?>">
                </td>
            </tr>
            </tbody>
        </table>

        <div class="row mb-4">
            <div class="col-md-4 offset-md-8">
                <label>Total Kamar Perawatan</label>
                <input
                    type="number"
                    name="total_kamar_perawatan"
                    id="total_kamar_perawatan"
                    readonly
                    class="form-control font-weight-bold"
                    value="<?= $rincian['total_kamar_perawatan'] ?? 0; ?>">
            </div>
        </div>

        <!-- =====================================================
             B. KAMAR BERSALIN
        ====================================================== -->

        <div class="row mb-3 align-items-center">
            <div class="col-md-8">
                <h5 class="mb-0">
                    B. Kamar Bersalin
                </h5>
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    name="total_kamar_bersalin"
                    id="total_kamar_bersalin"
                    class="form-control hitung-kamar text-right"
                    value="<?= $rincian['total_kamar_bersalin'] ?? 0; ?>">
            </div>
        </div>

        <!-- =====================================================
             C. AMBULANCE
        ====================================================== -->

        <h5>C. Ambulance</h5>
        <div class="row">
            <div class="col-md-6">
                <label>Asal Ambulance 1</label>
                <input
                    type="text"
                    name="asal_ambulance_1"
                    class="form-control"
                    value="<?= $rincian['asal_ambulance_1'] ?? ''; ?>">
            </div>
            <div class="col-md-6">
                <label>Jumlah Ambulance 1</label>
                <input
                    type="number"
                    name="jumlah_ambulance_1"
                    id="jumlah_ambulance_1"
                    class="form-control hitung-kamar"
                    value="<?= $rincian['jumlah_ambulance_1'] ?? 0; ?>">
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-6">
                <label>Asal Ambulance 2</label>
                <input
                    type="text"
                    name="asal_ambulance_2"
                    class="form-control"
                    value="<?= $rincian['asal_ambulance_2'] ?? ''; ?>">
            </div>
            <div class="col-md-6">
                <label>Jumlah Ambulance 2</label>
                <input
                    type="number"
                    name="jumlah_ambulance_2"
                    id="jumlah_ambulance_2"
                    class="form-control hitung-kamar"
                    value="<?= $rincian['jumlah_ambulance_2'] ?? 0; ?>">
            </div>
        </div>

        <div class="row mt-3 mb-4">
            <div class="col-md-4 offset-md-8">
                <label>Total Ambulance</label>
                <input
                    type="number"
                    name="total_ambulance"
                    id="total_ambulance"
                    readonly
                    class="form-control"
                    value="<?= $rincian['total_ambulance'] ?? 0; ?>">
            </div>
        </div>

        <!-- =====================================================
             D. JASA RUMAH SAKIT
        ====================================================== -->

        <div class="row mb-3 align-items-center">
            <div class="col-md-8">
                <h5 class="mb-0">
                    D. Jasa Rumah Sakit
                </h5>
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    name="total_jasa_rs"
                    id="total_jasa_rs"
                    class="form-control hitung-kamar text-right"
                    value="<?= $rincian['total_jasa_rs'] ?? 0; ?>">
            </div>
        </div>

        <!-- =====================================================
             E. KARCIS
        ====================================================== -->

        <div class="row mb-3 align-items-center">
            <div class="col-md-8">
                <h5 class="mb-0">
                    E. Karcis
                </h5>
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    name="total_karcis"
                    id="total_karcis"
                    class="form-control hitung-kamar text-right"
                    value="<?= $rincian['total_karcis'] ?? 0; ?>">
            </div>
        </div>

        <!-- =====================================================
             F. MATERAI
        ====================================================== -->

        <div class="row mb-3 align-items-center">
            <div class="col-md-8">
                <h5 class="mb-0">
                    F. Materai
                </h5>
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    name="total_materai"
                    id="total_materai"
                    class="form-control hitung-kamar text-right"
                    value="<?= $rincian['total_materai'] ?? 0; ?>">
            </div>
        </div>

        <hr>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL KAMAR / AKOMODASI
                </label>
                <input
                    type="number"
                    name="total_kamar_akomodasi"
                    id="total_kamar_akomodasi"
                    readonly
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_kamar_akomodasi'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>