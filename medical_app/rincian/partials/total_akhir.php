<!-- =========================================================
     TOTAL BIAYA AKHIR
========================================================= -->

<div class="card card-danger">
    <div class="card-header">
        <h3 class="card-title">
            TOTAL BIAYA AKHIR
        </h3>
    </div>

    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-8">
                <h5 class="mb-0">
                    TOTAL SEMUA
                </h5>
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    readonly
                    name="total_biaya_rawat"
                    id="total_biaya_rawat"
                    class="form-control font-weight-bold"
                    value="<?= $rincian['total_biaya_rawat'] ?? 0; ?>">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-8">
                <h5 class="mb-0">
                    TOTAL UANG MUKA
                </h5>
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    readonly
                    name="total_uang_muka"
                    id="total_uang_muka"
                    class="form-control font-weight-bold"
                    value="<?= $rincian['total_uang_muka'] ?? 0; ?>">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-8">
                <h5 class="mb-0">
                    POTONGAN
                </h5>
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    min="0"
                    name="potongan"
                    id="potongan"
                    class="form-control"
                    value="<?= $rincian['potongan'] ?? 0; ?>">
            </div>
        </div>
        <hr>
        <div class="row mb-4">
            <div class="col-md-8">
                <h4 class="mb-0 text-danger">
                    TOTAL TAGIHAN AKHIR
                </h4>
            </div>
            <div class="col-md-4">
                <input
                    type="number"
                    readonly
                    name="total_tagihan_akhir"
                    id="total_tagihan_akhir"
                    class="form-control font-weight-bold bg-warning"
                    value="<?= $rincian['total_tagihan_akhir'] ?? 0; ?>">
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-12">
                <label>
                    Terbilang
                </label>
                <textarea
                    readonly
                    id="terbilang_tagihan"
                    class="form-control bg-light"
                    rows="2"><?=
                        strtoupper(
                            terbilang(
                                (int)(
                                    $rincian['total_tagihan_akhir'] ?? 0
                                )
                            )
                        );
                    ?> RUPIAH</textarea>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <label>
                    Tanggal
                </label>
                <input
                    type="text"
                    readonly
                    class="form-control"
                    value="<?=
                        !empty($rincian['tanggal_buat'])
                        ? date(
                            'd-m-Y H:i',
                            strtotime(
                                $rincian['tanggal_buat']
                            )
                          )
                        : date('d-m-Y H:i');
                    ?>">
            </div>
            <div class="col-md-6">
                <label>
                    Petugas
                </label>
                <input
                    type="text"
                    readonly
                    name="petugas_pembuat"
                    id="petugas_pembuat"
                    class="form-control"
                    value="<?= ($_SESSION['nama_pegawai'] ?? '') . ' (' . ($_SESSION['jabatan'] ?? '') . ')'; ?>">
            </div>
        </div>
    </div>
</div>