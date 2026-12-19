<!-- =========================================================
     3. TENAGA AHLI
========================================================= -->

<div class="card card-secondary collapsed-card">
    <div class="card-header">
        <h3 class="card-title">
            3. Tenaga Ahli
        </h3>
        <div class="card-tools">
            <span
                id="summary_tenaga_ahli"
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

        <!-- ==========================================
             A. VISITE DOKTER
        =========================================== -->

        <h5 class="mb-3">
            A. Visite Dokter
        </h5>
        <table class="table table-bordered">
            <thead class="text-center">
                <tr>
                    <th>Dokter</th>
                    <th width="120">Lama</th>
                    <th width="180">Biaya</th>
                    <th width="180">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php for($i=1; $i<=3; $i++): ?>
                <tr>
                    <td>
                        <select
                            name="dokter_visite_<?= $i ?>"
                            id="dokter_visite_<?= $i ?>"
                            class="form-control">
                            <option value="">
                                -- Pilih Dokter --
                            </option>
                            <?php foreach($dokterList as $d): ?>
                                <option
                                    value="<?= $d['kd_dokter']; ?>"
                                    <?= (($rincian["dokter_visite_$i"] ?? '') == $d['kd_dokter']) ? 'selected' : ''; ?>>
                                    <?= $d['nm_dokter']; ?>
                                    (<?= $d['nm_sps']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="lama_visite_<?= $i ?>"
                            id="lama_visite_<?= $i ?>"
                            class="form-control hitung-tenaga-ahli"
                            value="<?= $rincian["lama_visite_$i"] ?? 0; ?>">
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="biaya_visite_<?= $i ?>"
                            id="biaya_visite_<?= $i ?>"
                            class="form-control hitung-tenaga-ahli"
                            value="<?= $rincian["biaya_visite_$i"] ?? 0; ?>">
                    </td>
                    <td>
                        <input
                            type="number"
                            readonly
                            name="total_visite_<?= $i ?>"
                            id="total_visite_<?= $i ?>"
                            class="form-control"
                            value="<?= $rincian["total_visite_$i"] ?? 0; ?>">
                    </td>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>
        <div class="row mb-4">
            <div class="col-md-4 offset-md-8">
                <label>
                    Total Visite Dokter
                </label>
                <input
                    type="number"
                    readonly
                    name="total_visite_dokter"
                    id="total_visite_dokter"
                    class="form-control font-weight-bold"
                    value="<?= $rincian['total_visite_dokter'] ?? 0; ?>">
            </div>
        </div>
        <hr>

        <!-- ==========================================
             B. TINDAKAN MEDIS
        =========================================== -->

        <h5 class="mb-3">
            B. Tindakan Medis
        </h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Petugas</th>
                    <th width="180">
                        Biaya
                    </th>
                </tr>
            </thead>
            <tbody>
                <!-- DOKTER -->
                <?php for($i=1; $i<=3; $i++): ?>
                <tr>
                    <td>
                        <select
                            name="dokter_tindakan_<?= $i ?>"
                            id="dokter_tindakan_<?= $i ?>"
                            class="form-control">
                            <option value="">
                                -- Pilih Dokter --
                            </option>
                            <?php foreach($dokterList as $d): ?>
                                <option
                                    value="<?= $d['kd_dokter']; ?>"
                                    <?= (($rincian["dokter_tindakan_$i"] ?? '') == $d['kd_dokter']) ? 'selected' : ''; ?>>
                                    <?= $d['nm_dokter']; ?>
                                    (<?= $d['nm_sps']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="biaya_tindakan_<?= $i ?>"
                            id="biaya_tindakan_<?= $i ?>"
                            class="form-control hitung-tenaga-ahli"
                            value="<?= $rincian["biaya_tindakan_$i"] ?? 0; ?>">
                    </td>
                </tr>
                <?php endfor; ?>
                <!-- ASISTEN -->
                <?php for($i=1; $i<=3; $i++): ?>
                <tr>
                    <td>
                        <select
                            name="asisten_tindakan_<?= $i ?>"
                            id="asisten_tindakan_<?= $i ?>"
                            class="form-control">
                            <option value="">
                                -- Pilih Asisten --
                            </option>
                            <?php foreach($asistenList as $a): ?>
                                <?php
                                if($a['jenis'] == 'Instrumen/Onlop'){
                                    continue;
                                }
                                ?>
                                <option
                                    value="<?= $a['kode_asisten']; ?>"
                                    <?= (($rincian["asisten_tindakan_$i"] ?? '') == $a['kode_asisten']) ? 'selected' : ''; ?>>
                                    <?= $a['nama']; ?>
                                    (<?= $a['jenis']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="biaya_asisten_<?= $i ?>"
                            id="biaya_asisten_<?= $i ?>"
                            class="form-control hitung-tenaga-ahli"
                            value="<?= $rincian["biaya_asisten_$i"] ?? 0; ?>">
                    </td>
                </tr>
                <?php endfor; ?>
                <!-- INSTRUMEN / ONLOP -->
                <tr>
                    <td>
                        <select
                            name="instrumen_onlop"
                            id="instrumen_onlop"
                            class="form-control">
                            <option value="">
                                -- Pilih Instrumen / Onlop --
                            </option>
                            <?php foreach($asistenList as $a): ?>
                                <?php
                                if($a['jenis'] != 'Instrumen/Onlop'){
                                    continue;
                                }
                                ?>
                                <option
                                    value="<?= $a['kode_asisten']; ?>"
                                    <?= (($rincian["instrumen_onlop"] ?? '') == $a['kode_asisten']) ? 'selected' : ''; ?>>
                                    <?= $a['nama']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <input
                            type="number"
                            min="0"
                            name="biaya_instrumen_onlop"
                            id="biaya_instrumen_onlop"
                            class="form-control hitung-tenaga-ahli"
                            value="<?= $rincian['biaya_instrumen_onlop'] ?? 0; ?>">
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="row mb-4">
            <div class="col-md-4 offset-md-8">
                <label>
                    Total Tindakan Medis
                </label>
                <input
                    type="number"
                    readonly
                    name="total_tindakan_medis"
                    id="total_tindakan_medis"
                    class="form-control font-weight-bold"
                    value="<?= $rincian['total_tindakan_medis'] ?? 0; ?>">
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-4 offset-md-8">
                <label>
                    TOTAL TENAGA AHLI
                </label>
                <input
                    type="number"
                    readonly
                    name="total_tenaga_ahli"
                    id="total_tenaga_ahli"
                    class="form-control font-weight-bold bg-light"
                    value="<?= $rincian['total_tenaga_ahli'] ?? 0; ?>">
            </div>
        </div>
    </div>
</div>