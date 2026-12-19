-- ==========================================
-- DATABASE MEDICAL APP
-- ==========================================

CREATE DATABASE IF NOT EXISTS medical_app
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE medical_app;

-- ==========================================
-- KAMAR PASIEN
-- ==========================================

CREATE TABLE kelas_kamar (

    kode_kamar VARCHAR(15) PRIMARY KEY,
    kode_bangsal VARCHAR(15) NOT NULL,
    nama_kamar VARCHAR(100) NOT NULL,
    kelas VARCHAR(50) NOT NULL,
    jenis_kamar ENUM(
        'Dewasa',
        'Anak',
        'Bayi'
    ) NOT NULL DEFAULT 'Dewasa',
    tarif_kamar DECIMAL(15,2) NOT NULL DEFAULT 0,
    status ENUM(
        'Kosong',
        'Isi'
    ) NOT NULL DEFAULT 'Kosong',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_bangsal(kode_bangsal),
    KEY idx_status(status),
    KEY idx_jenis_kamar(jenis_kamar)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

-- ==========================================
-- MASTER DOKTER
-- ==========================================

CREATE TABLE dokter_medical_app (

    no INT NOT NULL AUTO_INCREMENT,
    kd_dokter VARCHAR(20) NOT NULL,
    nm_dokter VARCHAR(150) NOT NULL,
    kd_sps VARCHAR(20) NOT NULL,
    nm_sps VARCHAR(150) NOT NULL,
    no_ijn_praktek VARCHAR(100) DEFAULT NULL,
    PRIMARY KEY (no),
    UNIQUE KEY uk_dokter (
        kd_dokter
    ),
    KEY idx_kd_dokter (
        kd_dokter
    )
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

-- ==========================================
-- MASTER ASISTEN DOKTER
-- ==========================================

CREATE TABLE asisten_dokter (

    no INT NOT NULL AUTO_INCREMENT,
    kode_asisten VARCHAR(20) NOT NULL,
    nama VARCHAR(150) NOT NULL,
    jenis ENUM(
        'Asisten Bedah',
        'Asisten Kandungan',
        'Asisten Anestesi',
        'Asisten Anak',
        'Instrumen/Onlop'
    ) NOT NULL,
    PRIMARY KEY (no),
    UNIQUE KEY uk_asisten (
        kode_asisten,
        jenis
    ),
    KEY idx_kode_asisten (
        kode_asisten
    )
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

-- ==========================================
-- UANG MUKA
-- ==========================================

CREATE TABLE uang_muka (

    no INT AUTO_INCREMENT PRIMARY KEY,
    no_rawat VARCHAR(30) NOT NULL,
    tanggal DATE NOT NULL,
    nominal DECIMAL(15,2) NOT NULL,
    metode_pembayaran VARCHAR(30) NOT NULL,
    keterangan VARCHAR(255),
    petugas VARCHAR(50),
    status ENUM(
        'Aktif',
        'Batal'
    ) NOT NULL DEFAULT 'Aktif',
    tgl_batal DATETIME NULL,
    petugas_batal VARCHAR(50) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_no_rawat (
        no_rawat
    ),
    KEY idx_status (
        status
    )
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

-- ==========================================
-- RINCIAN PASIEN
-- ==========================================

CREATE TABLE rincian_pasien (

    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    /* =====================================================
       IDENTITAS
    ===================================================== */
    no_rawat VARCHAR(25) NOT NULL,
    jenis_rincian ENUM(
        'Gabung',
        'Sendiri'
    ) DEFAULT 'Sendiri',
    no_rkm_medis VARCHAR(20),
    nm_pasien VARCHAR(150),
    kelas_rawat VARCHAR(100),
    jenis_bayar VARCHAR(100),
    /* =====================================================
       1. PROSEDUR NON BEDAH
    ===================================================== */
    biaya_persalinan DECIMAL(15,2) DEFAULT 0,
    total_prosedur_non_bedah DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       2. PROSEDUR BEDAH
    ===================================================== */
    kamar_operasi DECIMAL(15,2) DEFAULT 0,
    total_prosedur_bedah DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       3. KONSULTASI
    ===================================================== */
    dokter_konsultasi_1 VARCHAR(20),
    jumlah_konsul_1 INT DEFAULT 0,
    biaya_konsul_1 DECIMAL(15,2) DEFAULT 0,
    dokter_konsultasi_2 VARCHAR(20),
    jumlah_konsul_2 INT DEFAULT 0,
    biaya_konsul_2 DECIMAL(15,2) DEFAULT 0,
    dokter_konsultasi_3 VARCHAR(20),
    jumlah_konsul_3 INT DEFAULT 0,
    biaya_konsul_3 DECIMAL(15,2) DEFAULT 0,
    total_konsultasi DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       4. TENAGA AHLI
    ===================================================== */
    dokter_visite_1 VARCHAR(20),
    lama_visite_1 INT DEFAULT 0,
    biaya_visite_1 DECIMAL(15,2) DEFAULT 0,
    total_visite_1 DECIMAL(15,2) DEFAULT 0,
    dokter_visite_2 VARCHAR(20),
    lama_visite_2 INT DEFAULT 0,
    biaya_visite_2 DECIMAL(15,2) DEFAULT 0,
    total_visite_2 DECIMAL(15,2) DEFAULT 0,
    dokter_visite_3 VARCHAR(20),
    lama_visite_3 INT DEFAULT 0,
    biaya_visite_3 DECIMAL(15,2) DEFAULT 0,
    total_visite_3 DECIMAL(15,2) DEFAULT 0,
    total_visite_dokter DECIMAL(15,2) DEFAULT 0,
    dokter_tindakan_1 VARCHAR(20),
    biaya_tindakan_1 DECIMAL(15,2) DEFAULT 0,
    dokter_tindakan_2 VARCHAR(20),
    biaya_tindakan_2 DECIMAL(15,2) DEFAULT 0,
    dokter_tindakan_3 VARCHAR(20),
    biaya_tindakan_3 DECIMAL(15,2) DEFAULT 0,
    asisten_tindakan_1 VARCHAR(20),
    biaya_asisten_1 DECIMAL(15,2) DEFAULT 0,
    asisten_tindakan_2 VARCHAR(20),
    biaya_asisten_2 DECIMAL(15,2) DEFAULT 0,
    asisten_tindakan_3 VARCHAR(20),
    biaya_asisten_3 DECIMAL(15,2) DEFAULT 0,
    instrumen_onlop VARCHAR(20),
    biaya_instrumen_onlop DECIMAL(15,2) DEFAULT 0,
    total_tindakan_medis DECIMAL(15,2) DEFAULT 0,
    total_tenaga_ahli DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       5. KEPERAWATAN
    ===================================================== */
    jasa_tindakan DECIMAL(15,2) DEFAULT 0,
    total_keperawatan DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       6. PENUNJANG
    ===================================================== */
    nst_kali INT DEFAULT 0,
    nst_biaya DECIMAL(15,2) DEFAULT 0,
    ecg_biaya DECIMAL(15,2) DEFAULT 0,
    nama_penunjang_1 VARCHAR(255),
    jumlah_penunjang_1 DECIMAL(15,2) DEFAULT 0,
    total_penunjang DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       7. RADIOLOGI
    ===================================================== */
    usg_banyak VARCHAR(100),
    jumlah_usg DECIMAL(15,2) DEFAULT 0,
    radiologi_tambahan_1 VARCHAR(255),
    jumlah_radiologi_tambahan_1 DECIMAL(15,2) DEFAULT 0,
    radiologi_tambahan_2 VARCHAR(255),
    jumlah_radiologi_tambahan_2 DECIMAL(15,2) DEFAULT 0,
    total_radiologi_tambahan DECIMAL(15,2) DEFAULT 0,
    total_radiologi DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       8. LABORATORIUM
    ===================================================== */
    asal_laboratorium_1 VARCHAR(255),
    jumlah_laboratorium_1 DECIMAL(15,2) DEFAULT 0,
    asal_laboratorium_2 VARCHAR(255),
    jumlah_laboratorium_2 DECIMAL(15,2) DEFAULT 0,
    total_laboratorium DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       9. PELAYANAN DARAH
    ===================================================== */
    jumlah_transfusi DECIMAL(15,2) DEFAULT 0,
    total_pelayanan_darah DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       10. REHABILITASI
    ===================================================== */
    biaya_rehabilitasi DECIMAL(15,2) DEFAULT 0,
    total_rehabilitasi DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       11. KAMAR / AKOMODASI
    ===================================================== */
    ibu_mulai DATE,
    ibu_selesai DATE,
    ibu_hari INT DEFAULT 0,
    ibu_tarif DECIMAL(15,2) DEFAULT 0,
    ibu_total DECIMAL(15,2) DEFAULT 0,
    bayi_mulai DATE,
    bayi_selesai DATE,
    bayi_hari INT DEFAULT 0,
    bayi_tarif DECIMAL(15,2) DEFAULT 0,
    bayi_total DECIMAL(15,2) DEFAULT 0,
    anak_mulai DATE,
    anak_selesai DATE,
    anak_hari INT DEFAULT 0,
    anak_tarif DECIMAL(15,2) DEFAULT 0,
    anak_total DECIMAL(15,2) DEFAULT 0,
    total_kamar_perawatan DECIMAL(15,2) DEFAULT 0,
    total_kamar_bersalin DECIMAL(15,2) DEFAULT 0,
    asal_ambulance_1 VARCHAR(255),
    jumlah_ambulance_1 DECIMAL(15,2) DEFAULT 0,
    asal_ambulance_2 VARCHAR(255),
    jumlah_ambulance_2 DECIMAL(15,2) DEFAULT 0,
    total_ambulance DECIMAL(15,2) DEFAULT 0,
    total_jasa_rs DECIMAL(15,2) DEFAULT 0,
    total_karcis DECIMAL(15,2) DEFAULT 0,
    total_materai DECIMAL(15,2) DEFAULT 0,
    total_kamar_akomodasi DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       12. RAWAT INTENSIF
    ===================================================== */
    nama_biaya_rawat_intensif VARCHAR(255),
    jumlah_biaya_rawat_intensif DECIMAL(15,2) DEFAULT 0,
    total_rawat_intensif DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       13. OBAT
    ===================================================== */
    jumlah_biaya_obat DECIMAL(15,2) DEFAULT 0,
    total_obat DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       14. OBAT KEMOTERAPI
    ===================================================== */
    jumlah_obat_kemoterapi DECIMAL(15,2) DEFAULT 0,
    total_obat_kemoterapi DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       15. OBAT KRONIS
    ===================================================== */
    jumlah_obat_kronis DECIMAL(15,2) DEFAULT 0,
    total_obat_kronis DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       16. ALKES
    ===================================================== */
    peralatan_tindakan DECIMAL(15,2) DEFAULT 0,
    nama_alkes_1 VARCHAR(255),
    biaya_alkes_1 DECIMAL(15,2) DEFAULT 0,
    nama_alkes_2 VARCHAR(255),
    biaya_alkes_2 DECIMAL(15,2) DEFAULT 0,
    nama_alkes_3 VARCHAR(255),
    biaya_alkes_3 DECIMAL(15,2) DEFAULT 0,
    total_alkes DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       17. BMHP
    ===================================================== */
    biaya_bmhp DECIMAL(15,2) DEFAULT 0,
    total_bmhp DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       18. SEWA ALAT
    ===================================================== */
    phototerapi_seri VARCHAR(50),
    phototerapi_biaya DECIMAL(15,2) DEFAULT 0,
    biaya_suction DECIMAL(15,2) DEFAULT 0,
    biaya_syringe DECIMAL(15,2) DEFAULT 0,
    incubator_kali INT DEFAULT 0,
    incubator_biaya DECIMAL(15,2) DEFAULT 0,
    nebulizer_biaya DECIMAL(15,2) DEFAULT 0,
    nama_alat_1 VARCHAR(255),
    jumlah_alat_1 DECIMAL(15,2) DEFAULT 0,
    nama_alat_2 VARCHAR(255),
    jumlah_alat_2 DECIMAL(15,2) DEFAULT 0,
    total_sewa_alat DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       TOTAL AKHIR
    ===================================================== */
    total_biaya_rawat DECIMAL(15,2) DEFAULT 0,
    total_uang_muka DECIMAL(15,2) DEFAULT 0,
    potongan DECIMAL(15,2) DEFAULT 0,
    total_tagihan_akhir DECIMAL(15,2) DEFAULT 0,
    /* =====================================================
       AUDIT
    ===================================================== */
    tanggal_buat DATETIME DEFAULT CURRENT_TIMESTAMP,
    tanggal_update DATETIME NULL,
    petugas_pembuat VARCHAR(100),
    petugas_update VARCHAR(100),
    UNIQUE KEY uk_no_rawat (no_rawat),
    INDEX idx_no_rawat (no_rawat),
    INDEX idx_tanggal_buat (tanggal_buat)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

