CREATE DATABASE kelas_bimbel;
USE kelas_bimbel;
-- DROP DATABASE kelas_bimbel;

-- drop TABLE mata_pelajaran;
CREATE TABLE mata_pelajaran (
	mata_pelajaran_id INT NOT NULL auto_increment PRIMARY KEY,
    nama_mata_pelajaran VARCHAR(100) NOT NULL
);
INSERT INTO mata_pelajaran VALUES
(1, 'Matematika'),
(2, 'Bahasa Indonesia'),
(3, 'Bahasa Inggris'),
(4, 'Biologi'),
(5, 'Kimia'),
(6, 'Fisika'),
(7, 'Sosiologi'),
(8, 'Sejarah Indonesia'),
(9, 'Geografi'),
(10, 'Ekonomi');

CREATE TABLE bimbel (
	id int(11) NOT NULL,
	kelas varchar(20) DEFAULT NULL,
	wali_kelas varchar(40) DEFAULT NULL,
	sekolah varchar(50) DEFAULT NULL,
	alamat_sekolah varchar(255) DEFAULT NULL,
	tahun_ajaran varchar(15) DEFAULT NULL
);
INSERT INTO bimbel (id, kelas, wali_kelas, sekolah, alamat_sekolah, tahun_ajaran) VALUES
(1, 'XII TKI A', 'Bu Ngarifah', 'SMK Negeri 1 Wanareja', 'Jl. Srikaya, Wanareja Timur, Wanareja, Kec. Wanareja, Kabupaten Cilacap, Jawa Tengah 53265', '2019/2020');
UPDATE bimbel SET kelas = "GO" WHERE id = 1;

-- drop TABLE jadwal;
-- Ubah tabel jadwal untuk mendukung penghapusan berjenjang
CREATE TABLE jadwal (
    jadwal_id INT NOT NULL auto_increment PRIMARY KEY,
    hari VARCHAR(20) NOT NULL,
    waktu_mulai TIME NOT NULL,
    waktu_selesai TIME NOT NULL,
    ruang_kelas VARCHAR (100),
    mata_pelajaran_id INT NOT NULL,
    pengajar_id INT NOT NULL,
    paket_id INT NOT NULL,
    peserta_id INT NOT NULL,
    FOREIGN KEY (mata_pelajaran_id) REFERENCES mata_pelajaran (mata_pelajaran_id) ON DELETE CASCADE,
    FOREIGN KEY (pengajar_id) REFERENCES pengajar (pengajar_id) ON DELETE CASCADE,
    FOREIGN KEY (paket_id) REFERENCES paket_bimbel (paket_id) ON DELETE CASCADE,
    FOREIGN KEY (peserta_id) REFERENCES peserta (peserta_id) ON DELETE CASCADE
);


CREATE TABLE pengajar (
    pengajar_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama_pengajar VARCHAR(100) NOT NULL,
    alamat VARCHAR(255) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL,
    email VARCHAR(100) NOT NULL,
    telepon VARCHAR(20) NOT NULL,
    mata_pelajaran_id INT NOT NULL,
    FOREIGN KEY (mata_pelajaran_id) REFERENCES mata_pelajaran (mata_pelajaran_id)
);
INSERT INTO pengajar VALUES 
(1, 'Budi Santoso', 'Jl. Merdeka No. 123', '1980-05-15', 'Laki-laki', 'budi@gmail.com', '081234567890', 1),
(2, 'Ani Wijaya', 'Jl. Jendral Sudirman No. 45', '1985-10-20', 'Perempuan', 'ani@gmail.com', '085678901234', 2),
(3, 'Cahya Pratama', 'Jl. Gatot Subroto No. 78', '1978-07-12', 'Laki-laki', 'cahya@gmail.com', '082345678901', 3),
(4, 'Dewi Indah', 'Jl. Diponegoro No. 10', '1982-03-25', 'Perempuan', 'dewi@gmail.com', '087654321098', 4),
(5, 'Eko Susanto', 'Jl. Pahlawan No. 5', '1975-11-18', 'Laki-laki', 'eko@gamil.com', '089876543210', 5),
(6, 'Fita Rahmawati', 'Jl. Raya Bogor No. 30', '1988-09-02', 'Perempuan', 'fita@gmail.com', '081112223344', 6),
(7, 'Galih Putra', 'Jl. Sudirman No. 99', '1983-12-10', 'Laki-laki', 'galih@gmail.com', '081334455667', 7),
(8, 'Hana Maulida', 'Jl. Gajah Mada No. 15', '1979-06-28', 'Perempuan', 'hana@gmail.com', '081556677889', 8),
(9, 'Indra Permana', 'Jl. Thamrin No. 50', '1986-04-17', 'Laki-laki', 'indra@gmail.com', '081998877665', 9),
(10, 'Joko Santoso', 'Jl. Sudirman No. 70', '1980-08-05', 'Laki-laki', 'joko@gmail.com', '081010101010', 10);


-- drop table paket_bimbel;
CREATE TABLE paket_bimbel (
	paket_id INT NOT NULL auto_increment PRIMARY KEY,
    nama_paket VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    harga DECIMAL(10,2) NOT NULL
);
INSERT INTO paket_bimbel VALUES 
(1,'Paket Belajar Matematika Dasar', 'Paket ini mencakup pembelajaran matematika dasar untuk tingkat SMA.', 500000),
(2,'Paket Persiapan Ujian Nasional', 'Paket ini menyediakan persiapan khusus untuk menghadapi ujian nasional.', 750000),
(3,'Paket Belajar Bahasa Inggris', 'Paket ini fokus pada pembelajaran bahasa Inggris untuk tingkat SMA.', 650000),
(4,'Paket Belajar IPA', 'Paket ini membantu peserta didik tingkat SMA yang berjurusan IPA.', 550000),
(5,'Paket Belajar IPS', 'Paket ini membantu peserta didik tingkat SMA yang berjurusan IPS.', 520000),
(6,'Paket Persiapan UTBK', 'Paket ini dirancang khusus untuk persiapan ujian seleksi masuk PTN.', 800000),
(7,'Paket Belajar Try Out', 'Paket ini menyediakan serangkaian latihan soal dan simulasi ujian yang mirip dengan ujian nasional atau ujian masuk perguruan tinggi.', 675000),
(8,'Paket Intensif Mata Pelajaran', 'Paket ini menyediakan pembelajaran yang terfokus pada mata pelajaran tertentu', 580000),
(9,'Paket Bimbingan Khusus', 'Paket Menyediakan bimbingan khusus untuk siswa yang membutuhkan pendekatan pembelajaran yang lebih personal dan adaptif.', 625000),
(10,'Paket Persiapan Ujian Mandiri Masuk PTN', 'Paket ini membantu peserta didik mempersiapkan diri menghadapi ujian masuk perguruan tinggi yang dilakukan secara mandiri oleh perguruan tinggi', 950000);


-- drop TABLE peserta;
CREATE TABLE peserta(
	peserta_id INT NOT NULL auto_increment PRIMARY KEY,
    nama_peserta VARCHAR(100) NOT NULL,
    alamat VARCHAR(255) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL,
    email VARCHAR(100) NOT NULL,
    telepon VARCHAR(20) NOT NULL
);
INSERT INTO peserta VALUES
(1, 'Ninis', 'Jl. Majapahit No. 8', '2008-09-18', 'Perempuan', 'ninisa@gmail.com', '081998877665'),
(2, 'Pipin', 'Jl. Sudirman No. 10', '2008-02-10', 'Perempuan', 'pipin@gmail.com', '087654321098'),
(3, 'Laytsa', 'Jl. Diponegoro No. 25', '2007-07-20', 'Laki-laki', 'laytsaa@gmail.com', '081234567890'),
(4, 'Pamungkas', 'Jl. Gajah Mada No. 30', '2006-11-15', 'Laki-laki', 'pamungkas@gmail.com', '085678901234'),
(5, 'Nadin', 'Jl. Merdeka No. 5', '2009-05-02', 'Perempuan', 'nadingealgeol@gmail.com', '081112233445');


CREATE TABLE transaksi (
  transaksi_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  peserta_id INT NOT NULL,
  paket_id INT NOT NULL,
  tanggal_transaksi DATE NOT NULL,
  metode_pembayaran ENUM('Tunai', 'Transfer', 'Kartu Kredit', 'Lainnya') NOT NULL,
  nominal DECIMAL(10,2) NOT NULL,
  status_pembayaran ENUM('Belum Lunas', 'Lunas') NOT NULL,
  catatan TEXT,
  FOREIGN KEY (peserta_id) REFERENCES peserta(peserta_id),
  FOREIGN KEY (paket_id) REFERENCES paket_bimbel(paket_id)
);

-- DROP  TABLE transaksi;

-- drop table tbl_users;
CREATE TABLE tbl_users(
	id int(11) NOT NULL,
	nama varchar(100) NOT NULL,
	username varchar(20) NOT NULL,
	password varchar(255) NOT NULL
);


-- STORED PROCEDURE
-- 1 Stored Procedure untuk menambahkan data pengajar baru ke dalam tabel pengajar, 
-- dengan melakukan validasi terlebih dahulu untuk memastikan bahwa email pengajar yang 
-- akan ditambahkan belum terdaftar dalam database.-- 
DELIMITER //
CREATE PROCEDURE sp_tambah_pengajar(
    IN p_nama_pengajar VARCHAR(100),
    IN p_alamat VARCHAR(255),
    IN p_tanggal_lahir DATE,
    IN p_jenis_kelamin ENUM('Laki-laki','Perempuan'),
    IN p_email VARCHAR(100),
    IN p_telepon VARCHAR(20),
    IN p_mata_pelajaran_id INT,
    OUT p_status VARCHAR(50)
)
BEGIN
    DECLARE v_count INT;
    -- Periksa apakah email sudah ada
    SELECT COUNT(*) INTO v_count FROM pengajar WHERE email = p_email;
    IF v_count > 0 THEN
        SET p_status = 'Email sudah terdaftar';
    ELSE
        INSERT INTO pengajar (nama_pengajar, alamat, tanggal_lahir, jenis_kelamin, email, telepon, mata_pelajaran_id) 
        VALUES (p_nama_pengajar, p_alamat, p_tanggal_lahir, p_jenis_kelamin, p_email, p_telepon, p_mata_pelajaran_id);
        SET p_status = 'Pengajar berhasil ditambahkan';
    END IF;
END //

DELIMITER ;
-- drop procedure sp_tambah_pengajar;


-- 2. Stored Procedure untuk Hapus Pengajar
DELIMITER //
CREATE PROCEDURE sp_hapus_pengajar (
    IN p_pengajar_id INT
)
BEGIN
    -- Hapus jadwal terlebih dahulu yang terkait dengan pengajar yang akan dihapus
    DELETE FROM jadwal WHERE pengajar_id = p_pengajar_id;
    -- Setelah menghapus jadwal, baru hapus pengajar
    DELETE FROM pengajar WHERE pengajar_id = p_pengajar_id;
END //
DELIMITER ;


-- 3. Stored Procedure untuk mengedit/mengubah data siswa
DELIMITER //
CREATE PROCEDURE sp_edit_peserta (
    IN p_peserta_id INT,
    IN p_nama_peserta VARCHAR(100),
    IN p_alamat VARCHAR(255),
    IN p_tanggal_lahir DATE,
    IN p_jenis_kelamin ENUM('Laki-laki', 'Perempuan'),
    IN p_email VARCHAR(100),
    IN p_telepon VARCHAR(20)
)
BEGIN
    UPDATE peserta
    SET 
        nama_peserta = p_nama_peserta,
        alamat = p_alamat,
        tanggal_lahir = p_tanggal_lahir,
        jenis_kelamin = p_jenis_kelamin,
        email = p_email,
        telepon = p_telepon
    WHERE peserta_id = p_peserta_id;
END //
DELIMITER ;


-- 4. Stored Procedure untuk menambahkan data peserta baru ke dalam tabel peserta, 
-- dengan melakukan validasi terlebih dahulu untuk memastikan bahwa email peserta yang 
-- akan ditambahkan belum terdaftar dalam database.-- 
DELIMITER //
CREATE PROCEDURE sp_tambah_peserta (
    IN p_nama_peserta VARCHAR(100),
    IN p_alamat VARCHAR(255),
    IN p_tanggal_lahir DATE,
    IN p_jenis_kelamin ENUM('Laki-laki','Perempuan'),
    IN p_email VARCHAR(100),
    IN p_telepon VARCHAR(20),
    OUT p_status VARCHAR(50)
)
BEGIN
    DECLARE v_count INT;
    -- Periksa apakah email sudah ada
    SELECT COUNT(*) INTO v_count FROM peserta WHERE email = p_email;
    IF v_count > 0 THEN
        SET p_status = 'Email sudah terdaftar';
    ELSE
        INSERT INTO peserta (nama_peserta, alamat, tanggal_lahir, jenis_kelamin, email, telepon) 
        VALUES (p_nama_peserta, p_alamat, p_tanggal_lahir, p_jenis_kelamin, p_email, p_telepon);
        SET p_status = 'Peserta berhasil ditambahkan';
    END IF;
END //
DELIMITER ;
-- drop procedure sp_tambah_peserta;


-- 5. Stored Procedure untuk untuk menghapus transaksi yang sudah lebih dari 1 tahun dan status pembayarannya lunas.
-- call  hapus_transaksi_lama;
-- select*from transaksi;
DELIMITER //
CREATE PROCEDURE hapus_transaksi_lama()
BEGIN
    DECLARE selesai INT DEFAULT 0;
    DECLARE transaksi_id INT;
    DECLARE jumlah_transaksi INT;
    DECLARE index_transaksi INT DEFAULT 0;

    -- Buat tabel sementara untuk menyimpan transaksi yang akan dihapus
    CREATE TEMPORARY TABLE transaksi_lama AS
    SELECT transaksi_id
    FROM transaksi
    WHERE tanggal_transaksi < DATE_SUB(CURDATE(), INTERVAL 1 YEAR)
      AND status_pembayaran = 'Lunas';
    -- Ambil jumlah transaksi yang akan dihapus
    SELECT COUNT(*) INTO jumlah_transaksi FROM transaksi_lama;
    -- Loop untuk menghapus transaksi satu per satu
    WHILE index_transaksi < jumlah_transaksi DO
        -- Ambil transaksi_id dari tabel sementara
        SELECT transaksi_id INTO transaksi_id FROM transaksi_lama LIMIT 1 OFFSET index_transaksi;
        -- Hapus transaksi
        DELETE FROM transaksi WHERE transaksi_id = transaksi_id;
        -- Increment index
        SET index_transaksi := index_transaksi + 1;
    END WHILE;
    -- Hapus tabel sementara
    DROP TEMPORARY TABLE transaksi_lama;
END//
DELIMITER ;


-- 5. Stored procedure ini akan mengupdate harga semua paket bimbel dengan menambahkan persentase kenaikan harga.
-- DROP PROCEDURE sp_update_harga_paket;
DELIMITER //
CREATE PROCEDURE sp_update_harga_paket (IN persentase_kenaikan DECIMAL(10,2))
BEGIN
    DECLARE paket_index INT DEFAULT 0;
    DECLARE total_paket INT;
    DECLARE current_paket_id INT;
    DECLARE current_harga DECIMAL(10,2);

    -- Buat tabel sementara untuk menyimpan paket
    CREATE TEMPORARY TABLE paket_sementara AS
    SELECT paket_id, harga FROM paket_bimbel;

    -- Ambil total paket
    SELECT COUNT(*) INTO total_paket FROM paket_sementara;

    -- Loop untuk mengupdate harga setiap paket
    WHILE paket_index < total_paket DO
        -- Ambil paket_id dan harga dari tabel sementara
        SELECT paket_id, harga INTO current_paket_id, current_harga 
        FROM paket_sementara LIMIT paket_index, 1;

        -- Hitung harga baru
        SET current_harga = current_harga - (current_harga * persentase_kenaikan / 100);

        -- Update harga paket
        UPDATE paket_bimbel SET harga = current_harga WHERE paket_id = current_paket_id;

        -- Increment index
        SET paket_index = paket_index + 1;
    END WHILE;

    -- Hapus tabel sementara
    DROP TEMPORARY TABLE IF EXISTS paket_sementara;
END //
DELIMITER ;




-- TRIGGER
-- 1. membuat trigger INSERT, untuk menghitung jumlah transaksi yang telah dilakukan oleh seorang peserta dan 
-- menyimpannya ke dalam tabel terpisah
-- DELIMITER //
-- CREATE TRIGGER count_transaksi_peserta
-- AFTER INSERT ON transaksi
-- FOR EACH ROW
-- BEGIN
--     -- Menggunakan UPDATE untuk menambahkan jumlah transaksi peserta
--     UPDATE jumlah_transaksi_peserta
--     SET jumlah = jumlah + 1
--     WHERE peserta_id = NEW.peserta_id;
-- END //
-- DELIMITER ;
-- drop TRIGGER count_transaksi_peserta;

DELIMITER //
CREATE TRIGGER count_transaksi_peserta
AFTER INSERT ON transaksi
FOR EACH ROW
BEGIN
    -- Periksa apakah peserta_id sudah ada dalam tabel jumlah_transaksi_peserta
    IF (SELECT COUNT(*) FROM jumlah_transaksi_peserta WHERE peserta_id = NEW.peserta_id) = 0 THEN
        -- Jika tidak ada, tambahkan entri baru
        INSERT INTO jumlah_transaksi_peserta (peserta_id, jumlah) VALUES (NEW.peserta_id, 1);
    ELSE
        -- Jika ada, perbarui jumlah transaksi
        UPDATE jumlah_transaksi_peserta
        SET jumlah = jumlah + 1
        WHERE peserta_id = NEW.peserta_id;
    END IF;
END //
DELIMITER ;


CREATE TABLE jumlah_transaksi_peserta (
    peserta_id INT NOT NULL PRIMARY KEY,
    jumlah INT NOT NULL DEFAULT 0
);
-- drop table jumlah_transaksi_peserta;
-- select*from jumlah_transaksi_peserta;
-- drop TRIGGER after_delete_transaksi;
-- 2. mencatat log setiap kali ada transaksi yang dihapus dari tabel transaksi 
DELIMITER //
CREATE TRIGGER after_delete_transaksi
AFTER DELETE ON transaksi
FOR EACH ROW
BEGIN
    INSERT INTO transaksi_log (
        transaksi_id,
        peserta_id,
        paket_id,
        tanggal_transaksi,
        metode_pembayaran,
        nominal,
        status_pembayaran,
        catatan,
        waktu
    ) VALUES (
        OLD.transaksi_id,
        OLD.peserta_id,
        OLD.paket_id,
        OLD.tanggal_transaksi,
        OLD.metode_pembayaran,
        OLD.nominal,
        OLD.status_pembayaran,
        OLD.catatan,
        CURRENT_TIMESTAMP
    );
END //
DELIMITER ;
-- drop TABLE transaksi_log;
CREATE TABLE transaksi_log (
    log_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    peserta_id INT NOT NULL,
    paket_id INT NOT NULL,
    tanggal_transaksi DATE NOT NULL,
    metode_pembayaran ENUM('Tunai', 'Transfer', 'Kartu Kredit', 'Lainnya') NOT NULL,
    nominal DECIMAL(10,2) NOT NULL,
    status_pembayaran ENUM('Belum Lunas', 'Lunas') NOT NULL,
    catatan TEXT,
	waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



-- 3. mengupdate tanggal_transaksi menjadi tanggal saat ini jika status_pembayaran berubah menjadi 'Lunas'
DELIMITER //
CREATE TRIGGER update_tanggal_transaksi
BEFORE UPDATE ON transaksi
FOR EACH ROW
BEGIN
    IF NEW.status_pembayaran = 'Lunas' AND OLD.status_pembayaran = 'Belum Lunas' THEN
        SET NEW.tanggal_transaksi = CURDATE();
    END IF;
END //
DELIMITER ;
-- drop TRIGGER update_tanggal_transaksi;


-- VIEW
-- 1 VIEW (matapelajaran_tambah.php) letaknya di informasi 5
CREATE VIEW view_paket_bimbel AS
SELECT 
    pb.paket_id,
    pb.nama_paket,
    pb.deskripsi,
    pb.harga,
    COUNT(t.paket_id) AS jumlah_transaksi
FROM 
    paket_bimbel pb
LEFT JOIN 
    transaksi t ON pb.paket_id = t.paket_id
GROUP BY 
    pb.paket_id;
    
    SELECT*FROM view_paket_bimbel;
    
-- 2 VIEW di manajemen akun
CREATE VIEW view_users AS
SELECT
    id,
    nama,
    username
FROM
    tbl_users;
select * from view_users ; 
    
-- 3 VIEW di data pengajar
CREATE VIEW view_pencarian_pengajar AS
SELECT 
    p.pengajar_id, 
    p.nama_pengajar, 
    p.alamat, 
    p.tanggal_lahir, 
    p.jenis_kelamin, 
    p.email, 
    p.telepon, 
    m.nama_mata_pelajaran 
FROM 
    pengajar p
JOIN 
    mata_pelajaran m ON p.mata_pelajaran_id = m.mata_pelajaran_id;
select*from view_pencarian_pengajar;

-- 4 VIEW 
CREATE VIEW view_pencarian_siswa AS
SELECT peserta_id, nama_peserta, alamat, tanggal_lahir, jenis_kelamin, email, telepon
FROM peserta;
select*from view_pencarian_siswa;

-- 5. view Menampilkan daftar peserta beserta paket bimbel yang mereka ambil.
CREATE VIEW view_peserta_paket AS
SELECT 
    ps.peserta_id, 
    ps.nama_peserta, 
    pb.nama_paket
FROM 
    transaksi t
JOIN 
    peserta ps ON t.peserta_id = ps.peserta_id
JOIN 
    paket_bimbel pb ON t.paket_id = pb.paket_id;

-- Test the view
SELECT * FROM view_peserta_paket;

-- 6. Menampilkan daftar paket bimbel dan jumlah peserta yang mengambil setiap paket.
CREATE VIEW view_paket_jumlah_peserta AS
SELECT 
    pb.paket_id,
    pb.nama_paket,
    COUNT(t.peserta_id) AS jumlah_peserta
FROM 
    paket_bimbel pb
LEFT JOIN 
    transaksi t ON pb.paket_id = t.paket_id
GROUP BY 
    pb.paket_id, pb.nama_paket;

-- Test the view
SELECT * FROM view_paket_jumlah_peserta;


-- 7. Menampilkan jadwal mengajar setiap pengajar.
CREATE VIEW view_jadwal_pengajar AS
SELECT 
    p.pengajar_id,
    p.nama_pengajar,
    j.hari,
    j.waktu_mulai,
    j.waktu_selesai,
    mp.nama_mata_pelajaran,
    j.ruang_kelas
FROM 
    jadwal j
JOIN 
    pengajar p ON j.pengajar_id = p.pengajar_id
JOIN 
    mata_pelajaran mp ON j.mata_pelajaran_id = mp.mata_pelajaran_id;

-- Test the view
SELECT * FROM view_jadwal_pengajar;
