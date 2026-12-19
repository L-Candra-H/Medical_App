<!-- =========================================================
     IDENTITAS PASIEN
========================================================= -->

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">
            Identitas Pasien
        </h3>
    </div>

    <div class="card-body">
        <!-- Hidden Data -->
        <input
            type="hidden"
            name="no_rawat"
            value="<?= htmlspecialchars($pasien['no_rawat']); ?>">
        <input
            type="hidden"
            name="no_rkm_medis"
            value="<?= htmlspecialchars($pasien['no_rkm_medis']); ?>">
        <input
            type="hidden"
            name="nm_pasien"
            value="<?= htmlspecialchars($pasien['nm_pasien']); ?>">
        <input
            type="hidden"
            name="jenis_bayar"
            value="<?= htmlspecialchars($pasien['png_jawab']); ?>">
        <input
            type="hidden"
            name="kelas_rawat"
            value="<?= htmlspecialchars($kelas_rawat); ?>">
        <input
            type="hidden"
            id="jenis_kamar"
            value="<?= htmlspecialchars($jenis_kamar); ?>">
        <input
            type="hidden"
            id="tarif_kamar"
            value="<?= htmlspecialchars($tarif_kamar); ?>">

        <!-- Baris 1 -->
        <div class="row">
            <div class="col-md-3">
                <label>No Rawat</label>
                <input
                    type="text"
                    class="form-control"
                    readonly
                    value="<?= htmlspecialchars($pasien['no_rawat']); ?>">
            </div>

            <div class="col-md-3">
                <label>No RM</label>
                <input
                    type="text"
                    class="form-control"
                    readonly
                    value="<?= htmlspecialchars($pasien['no_rkm_medis']); ?>">
            </div>

            <div class="col-md-6">
                <label>Nama Pasien</label>
                <input
                    type="text"
                    class="form-control"
                    readonly
                    value="<?= htmlspecialchars($pasien['nm_pasien']); ?>">
            </div>
        </div>

        <!-- Baris 2 -->
        <div class="row mt-3">
            <div class="col-md-3">
                <label>Jenis Bayar</label>
                <input
                    type="text"
                    class="form-control"
                    readonly
                    value="<?= htmlspecialchars($pasien['png_jawab']); ?>">
            </div>

            <div class="col-md-3">
                <label>Kelas Rawat</label>
                <input
                    type="text"
                    class="form-control"
                    readonly
                    value="<?= htmlspecialchars($kelas_rawat); ?>">
            </div>

            <div class="col-md-2">
                <label>Jenis Kamar</label>
                <input
                    type="text"
                    class="form-control"
                    readonly
                    value="<?= htmlspecialchars($jenis_kamar); ?>">
            </div>

            <div class="col-md-4">
                <label>Jenis Rincian</label>
                <select
                    name="jenis_rincian"
                    id="jenis_rincian"
                    class="form-control">
                    <option value="">
                        -- Pilih Jenis Rincian --
                    </option>
                    <option
                        value="Sendiri"
                        <?= (($rincian['jenis_rincian'] ?? '') == 'Sendiri') ? 'selected' : ''; ?>>
                        Sendiri
                    </option>
                    <option
                        value="Gabung"
                        <?= (($rincian['jenis_rincian'] ?? '') == 'Gabung') ? 'selected' : ''; ?>>
                        Gabung (Ibu + Bayi)
                    </option>
                </select>
            </div>
        </div>

        <!-- Informasi -->
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle"></i>
                    Pilih <strong>Jenis Rincian</strong>
                    terlebih dahulu untuk mengaktifkan
                    bagian Kamar / Akomodasi dan
                    section perhitungan lainnya.
                </div>
            </div>
        </div>
    </div>
</div>