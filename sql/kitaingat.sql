CREATE TABLE kegiatan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(255),
  deskripsi TEXT,
  deadline DATE,
  waktu TIME,
  zona_waktu ENUM('WIB','WITA','WIT'),
  prioritas ENUM('Rendah','Sedang','Tinggi'),
  status ENUM('Aktif','Selesai') DEFAULT 'Aktif'
);
