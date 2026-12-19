$(function () {

    toggleJenisRincian();
    setupTanggal(
        '#ibu_mulai',
        '#ibu_selesai'
    );
    setupTanggal(
        '#bayi_mulai',
        '#bayi_selesai'
    );
    setupTanggal(
        '#anak_mulai',
        '#anak_selesai'
    );
    hitungSemua();
});

/*
|--------------------------------------------------------------------------
| HELPER
|--------------------------------------------------------------------------
*/

function angka(selector)
{
    return parseFloat($(selector).val()) || 0;
}

function hitungHari(mulai, selesai)
{
    if (!mulai || !selesai) {
        return 0;
    }
    let tglMulai = new Date(mulai);
    let tglSelesai = new Date(selesai);

    if (tglSelesai < tglMulai)
    {
        return 0;
    }
    let selisih =
        (tglSelesai - tglMulai) /
        (1000 * 60 * 60 * 24);
    return selisih + 1;
}

function rupiah(angka)
{
    return 'Rp ' +
        Number(angka || 0)
        .toLocaleString('id-ID');
}

function setupTanggal(mulaiId, selesaiId)
{
    let mulai = $(mulaiId).val();
    if(!mulai){
        return;
    }
    $(selesaiId)
        .attr('min', mulai);
    if(
        $(selesaiId).val() === '' ||
        $(selesaiId).val() < mulai
    )
    {
        $(selesaiId).val(mulai);
    }
}

/*
|--------------------------------------------------------------------------
| RESET
|--------------------------------------------------------------------------
*/

function resetIbu()
{
    $('#ibu_hari').val(0);
    $('#ibu_total').val(0);
}

function resetBayi()
{
    $('#bayi_hari').val(0);
    $('#bayi_total').val(0);
}

function resetAnak()
{
    $('#anak_hari').val(0);
    $('#anak_total').val(0);
}

function resetSemuaPerawatan()
{
    resetIbu();
    resetBayi();
    resetAnak();
}

/*
|--------------------------------------------------------------------------
| ENABLE DISABLE
|--------------------------------------------------------------------------
*/

function nonaktifSemua()
{
    $('#ibu_mulai,#ibu_selesai')
        .prop('disabled', true);

    $('#bayi_mulai,#bayi_selesai,#bayi_tarif')
        .prop('disabled', true);

    $('#anak_mulai,#anak_selesai')
        .prop('disabled', true);
}

/*
|--------------------------------------------------------------------------
| JENIS RINCIAN
|--------------------------------------------------------------------------
*/

function toggleJenisRincian()
{
    nonaktifSemua();

    let jenisKamar =
        ($('#jenis_kamar').val() || '').trim();

    let jenisRincian =
        ($('#jenis_rincian').val() || '').trim();

    let tarifKamar =
        parseFloat($('#tarif_kamar').val()) || 0;

    resetSemuaPerawatan();

    /*
    |--------------------------------------------------------------------------
    | RESET TARIF
    |--------------------------------------------------------------------------
    */

    $('#ibu_tarif').val(0);
    $('#anak_tarif').val(0);

    if (jenisRincian === '') {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | GABUNG
    |--------------------------------------------------------------------------
    |
    | IBU AKTIF
    | BAYI AKTIF
    | ANAK NONAKTIF
    |
    */

    if (jenisRincian === 'Gabung')
    {
        $('#ibu_mulai,#ibu_selesai')
            .prop('disabled', false);

        $('#bayi_mulai,#bayi_selesai,#bayi_tarif')
            .prop('disabled', false);

        $('#ibu_tarif').val(
            tarifKamar
        );

        hitungSemua();

        return;
    }

    /*
    |--------------------------------------------------------------------------
    | SENDIRI
    |--------------------------------------------------------------------------
    */

    if (jenisRincian === 'Sendiri')
    {
        /*
        |--------------------------------------------------------------------------
        | DEWASA
        |--------------------------------------------------------------------------
        */

        if (jenisKamar === 'Dewasa')
        {
            $('#ibu_mulai,#ibu_selesai')
                .prop('disabled', false);

            $('#ibu_tarif').val(
                tarifKamar
            );
        }

        /*
        |--------------------------------------------------------------------------
        | ANAK
        |--------------------------------------------------------------------------
        */

        if (jenisKamar === 'Anak')
        {
            $('#anak_mulai,#anak_selesai')
                .prop('disabled', false);

            $('#anak_tarif').val(
                tarifKamar
            );
        }

        /*
        |--------------------------------------------------------------------------
        | BAYI
        |--------------------------------------------------------------------------
        */

        if (jenisKamar === 'Bayi')
        {
            $('#bayi_mulai,#bayi_selesai,#bayi_tarif')
                .prop('disabled', false);
        }
    }

    hitungSemua();
}

/*
|--------------------------------------------------------------------------
| IBU
|--------------------------------------------------------------------------
*/

function hitungIbu()
{
    let hari =
        hitungHari(
            $('#ibu_mulai').val(),
            $('#ibu_selesai').val()
        );

    let tarif =
        angka('#ibu_tarif');

    $('#ibu_hari').val(hari);

    $('#ibu_total').val(
        hari * tarif
    );
}

/*
|--------------------------------------------------------------------------
| BAYI
|--------------------------------------------------------------------------
*/

function hitungBayi()
{
    let hari =
        hitungHari(
            $('#bayi_mulai').val(),
            $('#bayi_selesai').val()
        );

    let tarif =
        angka('#bayi_tarif');

    $('#bayi_hari').val(hari);

    $('#bayi_total').val(
        hari * tarif
    );
}

/*
|--------------------------------------------------------------------------
| ANAK
|--------------------------------------------------------------------------
*/

function hitungAnak()
{
    let hari =
        hitungHari(
            $('#anak_mulai').val(),
            $('#anak_selesai').val()
        );

    let tarif =
        angka('#anak_tarif');

    $('#anak_hari').val(hari);

    $('#anak_total').val(
        hari * tarif
    );
}

/*
|--------------------------------------------------------------------------
| TOTAL KAMAR PERAWATAN
|--------------------------------------------------------------------------
*/

function hitungTotalKamarPerawatan()
{
    let total =
        angka('#ibu_total')
        +
        angka('#bayi_total')
        +
        angka('#anak_total');

    $('#total_kamar_perawatan')
        .val(total);
}

/*
|--------------------------------------------------------------------------
| TOTAL AMBULANCE
|--------------------------------------------------------------------------
*/

function hitungAmbulance()
{
    let total =
        angka('#jumlah_ambulance_1')
        +
        angka('#jumlah_ambulance_2');

    $('#total_ambulance')
        .val(total);
}

/*
|--------------------------------------------------------------------------
| TOTAL KAMAR AKOMODASI
|--------------------------------------------------------------------------
*/

function hitungTotalKamarAkomodasi()
{
    let total =
        angka('#total_kamar_perawatan')
        +
        angka('#total_kamar_bersalin')
        +
        angka('#total_ambulance')
        +
        angka('#total_jasa_rs')
        +
        angka('#total_karcis')
        +
        angka('#total_materai');

    $('#total_kamar_akomodasi')
        .val(total);
    $('#summary_kamar_akomodasi')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| KEPERAWATAN
|--------------------------------------------------------------------------
*/

function hitungKeperawatan()
{
    let total =
        angka('#jasa_tindakan');

    $('#total_keperawatan')
        .val(total);

    $('#summary_keperawatan')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| TENAGA AHLI
|--------------------------------------------------------------------------
*/

function hitungVisiteDokter()
{
    let total1 =
        angka('#lama_visite_1') *
        angka('#biaya_visite_1');

    let total2 =
        angka('#lama_visite_2') *
        angka('#biaya_visite_2');

    let total3 =
        angka('#lama_visite_3') *
        angka('#biaya_visite_3');

    $('#total_visite_1').val(total1);
    $('#total_visite_2').val(total2);
    $('#total_visite_3').val(total3);

    let totalVisite =
        total1 +
        total2 +
        total3;

    $('#total_visite_dokter')
        .val(totalVisite);
}

function hitungTindakanMedis()
{
    let total =

        angka('#biaya_tindakan_1')
        +
        angka('#biaya_tindakan_2')
        +
        angka('#biaya_tindakan_3')
        +
        angka('#biaya_asisten_1')
        +
        angka('#biaya_asisten_2')
        +
        angka('#biaya_asisten_3')
        +
        angka('#biaya_instrumen_onlop');

    $('#total_tindakan_medis')
        .val(total);
}

function hitungTenagaAhli()
{
    hitungVisiteDokter();
    hitungTindakanMedis();

    let total =

        angka('#total_visite_dokter')
        +
        angka('#total_tindakan_medis');

    $('#total_tenaga_ahli')
        .val(total);

    $('#summary_tenaga_ahli')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| KONSULTASI
|--------------------------------------------------------------------------
*/

function hitungKonsultasi()
{
    let total =

        angka('#biaya_konsul_1')
        +
        angka('#biaya_konsul_2')
        +
        angka('#biaya_konsul_3');

    $('#total_konsultasi')
        .val(total);
        
    $('#summary_konsultasi')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| LABORATORIUM
|--------------------------------------------------------------------------
*/

function hitungLaboratorium()
{
    let total =

        angka('#jumlah_laboratorium_1')
        +
        angka('#jumlah_laboratorium_2');

    $('#total_laboratorium')
        .val(total);

    $('#summary_laboratorium')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| RADIOLOGI
|--------------------------------------------------------------------------
*/

function hitungRadiologi()
{
    let tambahan =

        angka('#jumlah_radiologi_tambahan_1')
        +
        angka('#jumlah_radiologi_tambahan_2');

    $('#total_radiologi_tambahan')
        .val(tambahan);

    let total =

        angka('#jumlah_usg')
        +
        tambahan;

    $('#total_radiologi')
        .val(total);

    $('#summary_radiologi')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| SEWA ALAT
|--------------------------------------------------------------------------
*/

function hitungSewaAlat()
{
    let total =

        angka('#phototerapi_biaya')
        +
        angka('#biaya_suction')
        +
        angka('#biaya_syringe')
        +
        angka('#incubator_biaya')
        +
        angka('#nebulizer_biaya')
        +
        angka('#jumlah_alat_1')
        +
        angka('#jumlah_alat_2');

    $('#total_sewa_alat')
        .val(total);

    $('#summary_sewa_alat')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| PENUNJANG
|--------------------------------------------------------------------------
*/

function hitungPenunjang()
{
    let total =

        angka('#nst_biaya')
        +
        angka('#ecg_biaya')
        +
        angka('#jumlah_penunjang_1');

    $('#total_penunjang')
        .val(total);

    $('#summary_penunjang')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| PELAYANAN DARAH
|--------------------------------------------------------------------------
*/

function hitungPelayananDarah()
{
    let total =

        angka('#jumlah_transfusi');

    $('#total_pelayanan_darah')
        .val(total);

    $('#summary_pelayanan_darah')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| PROSEDUR NON BEDAH
|--------------------------------------------------------------------------
*/

function hitungProsedurNonBedah()
{
    let total =

        angka('#biaya_persalinan');

    $('#total_prosedur_non_bedah')
        .val(total);

    $('#summary_prosedur_non_bedah')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| OBAT
|--------------------------------------------------------------------------
*/

function hitungObat()
{
    let total =

        angka('#jumlah_biaya_obat');

    $('#total_obat')
        .val(total);

    $('#summary_obat')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| OBAT KEMOTERAPI
|--------------------------------------------------------------------------
*/

function hitungObatKemoterapi()
{
    let total =

        angka('#jumlah_obat_kemoterapi');

    $('#total_obat_kemoterapi')
        .val(total);

    $('#summary_obat_kemoterapi')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| OBAT KRONIS
|--------------------------------------------------------------------------
*/

function hitungObatKronis()
{
    let total =

        angka('#jumlah_obat_kronis');

    $('#total_obat_kronis')
        .val(total);

    $('#summary_obat_kronis')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| PROSEDUR BEDAH
|--------------------------------------------------------------------------
*/

function hitungProsedurBedah()
{
    let total =

        angka('#kamar_operasi');

    $('#total_prosedur_bedah')
        .val(total);

    $('#summary_prosedur_bedah')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| ALKES
|--------------------------------------------------------------------------
*/

function hitungAlkes()
{
    let total =

        angka('#peralatan_tindakan')
        +
        angka('#biaya_alkes_1')
        +
        angka('#biaya_alkes_2')
        +
        angka('#biaya_alkes_3');

    $('#total_alkes')
        .val(total);

    $('#summary_alkes')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| REHABILITASI
|--------------------------------------------------------------------------
*/

function hitungRehabilitasi()
{
    let total =

        angka('#biaya_rehabilitasi');

    $('#total_rehabilitasi')
        .val(total);

    $('#summary_rehabilitasi')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| RAWAT INTENSIF
|--------------------------------------------------------------------------
*/

function hitungRawatIntensif()
{
    let total =

        angka('#jumlah_biaya_rawat_intensif');

    $('#total_rawat_intensif')
        .val(total);

    $('#summary_rawat_intensif')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| BMHP
|--------------------------------------------------------------------------
*/

function hitungBMHP()
{
    let total =

        angka('#biaya_bmhp');

    $('#total_bmhp')
        .val(total);

    $('#summary_bmhp')
        .text(
            rupiah(total)
        );
}

/*
|--------------------------------------------------------------------------
| TOTAL TAGIHAN AKHIR
|--------------------------------------------------------------------------
*/

function hitungTotalTagihanAkhir()
{
    let total =

        angka('#total_biaya_rawat')
        -
        angka('#total_uang_muka')
        -
        angka('#potongan');
    if(total < 0)
    {
        total = 0;
    }

    $('#total_tagihan_akhir')
        .val(total);
}

/*
|--------------------------------------------------------------------------
| TOTAL BIAYA RAWAT
|--------------------------------------------------------------------------
*/

function hitungTotalBiayaRawat()
{
    let total =

        angka('#total_kamar_akomodasi')
        +
        angka('#total_keperawatan')
        +
        angka('#total_tenaga_ahli')
        +
        angka('#total_konsultasi')
        +
        angka('#total_laboratorium')
        +
        angka('#total_radiologi')
        +
        angka('#total_sewa_alat')
        +
        angka('#total_penunjang')
        +
        angka('#total_pelayanan_darah')
        +
        angka('#total_prosedur_non_bedah')
        +
        angka('#total_obat')
        +
        angka('#total_obat_kemoterapi')
        +
        angka('#total_obat_kronis')
        +
        angka('#total_prosedur_bedah')
        +
        angka('#total_alkes')
        +
        angka('#total_rehabilitasi')
        +
        angka('#total_rawat_intensif')
        +
        angka('#total_bmhp');

    $('#total_biaya_rawat')
        .val(total);
}

/*
|--------------------------------------------------------------------------
| HITUNG SEMUA
|--------------------------------------------------------------------------
*/

function hitungSemua()
{
    hitungIbu();
    hitungBayi();
    hitungAnak();
    hitungTotalKamarPerawatan();
    hitungAmbulance();
    hitungTotalKamarAkomodasi();
    hitungKeperawatan();
    hitungTenagaAhli();
    hitungKonsultasi();
    hitungLaboratorium();
    hitungRadiologi();
    hitungSewaAlat();
    hitungPenunjang();
    hitungPelayananDarah();
    hitungProsedurNonBedah();
    hitungObat();
    hitungObatKemoterapi();
    hitungObatKronis();
    hitungProsedurBedah();
    hitungAlkes();
    hitungRehabilitasi();
    hitungRawatIntensif();
    hitungBMHP();
    hitungTotalBiayaRawat();
    hitungTotalTagihanAkhir();
}

/*
|--------------------------------------------------------------------------
| EVENT
|--------------------------------------------------------------------------
*/

$(document).on(
    'change',
    '#jenis_rincian',
    function () {
        toggleJenisRincian();
    }
);

/*
|--------------------------------------------------------------------------
| TANGGAL RAWAT
|--------------------------------------------------------------------------
*/

$(document).on(
    'change',
    '#ibu_mulai',
    function ()
    {
        setupTanggal(
            '#ibu_mulai',
            '#ibu_selesai'
        );
        hitungSemua();
    }
);

$(document).on(
    'change',
    '#bayi_mulai',
    function ()
    {
        setupTanggal(
            '#bayi_mulai',
            '#bayi_selesai'
        );
        hitungSemua();
    }
);

$(document).on(
    'change',
    '#anak_mulai',
    function ()
    {
        setupTanggal(
            '#anak_mulai',
            '#anak_selesai'
        );
        hitungSemua();
    }
);

$(document).on(
    'keyup change',

    '#ibu_mulai,#ibu_selesai,' +
    '#bayi_mulai,#bayi_selesai,#bayi_tarif,' +
    '#anak_mulai,#anak_selesai,' +

    '#jumlah_ambulance_1,' +
    '#jumlah_ambulance_2,' +

    '#total_kamar_bersalin,' +
    '#total_jasa_rs,' +
    '#total_karcis,' +
    '#total_materai,' +

    '#jasa_tindakan,' +

    '#lama_visite_1,#biaya_visite_1,' +
    '#lama_visite_2,#biaya_visite_2,' +
    '#lama_visite_3,#biaya_visite_3,' +

    '#biaya_tindakan_1,' +
    '#biaya_tindakan_2,' +
    '#biaya_tindakan_3,' +

    '#biaya_asisten_1,' +
    '#biaya_asisten_2,' +
    '#biaya_asisten_3,' +

    '#biaya_instrumen_onlop,' +

    '#jumlah_konsul_1,#biaya_konsul_1,' +
    '#jumlah_konsul_2,#biaya_konsul_2,' +
    '#jumlah_konsul_3,#biaya_konsul_3,' +

    '#jumlah_laboratorium_1,' +
    '#jumlah_laboratorium_2,' +
   
    '#jumlah_usg,' +
    '#jumlah_radiologi_tambahan_1,' +
    '#jumlah_radiologi_tambahan_2,' +

    '#phototerapi_biaya,' +
    '#biaya_suction,' +
    '#biaya_syringe,' +
    '#incubator_biaya,' +
    '#nebulizer_biaya,' +
    '#jumlah_alat_1,' +
    '#jumlah_alat_2,' +

    '#nst_biaya,' +
    '#ecg_biaya,' +
    '#jumlah_penunjang_1,' +

    '#jumlah_transfusi,' +

    '#biaya_persalinan,' +

    '#jumlah_biaya_obat,' +

    '#jumlah_obat_kemoterapi,' +

    '#jumlah_obat_kronis,' +

    '#kamar_operasi,' +

    '#peralatan_tindakan,' +
    '#biaya_alkes_1,' +
    '#biaya_alkes_2,' +
    '#biaya_alkes_3,' +

    '#biaya_rehabilitasi,' +

    '#jumlah_biaya_rawat_intensif,' +

    '#biaya_bmhp,' +

    '#potongan',

    function () {
        hitungSemua();
    }
);