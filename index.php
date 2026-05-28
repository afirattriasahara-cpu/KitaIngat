<?php
include 'db.php';
$filter = $_GET['filter'] ?? 'Semua';

$sql = "SELECT * FROM kegiatan";
if ($filter !== 'Semua') {
  $sql .= " WHERE status='$filter'";
}
$result = $conn->query($sql);

$total   = $conn->query("SELECT COUNT(*) as total FROM kegiatan")->fetch_assoc()['total'];
$aktif   = $conn->query("SELECT COUNT(*) as aktif FROM kegiatan WHERE status='Aktif'")->fetch_assoc()['aktif'];
$selesai = $conn->query("SELECT COUNT(*) as selesai FROM kegiatan WHERE status='Selesai'")->fetch_assoc()['selesai'];

// Siapkan data pengingat
$reminderData = [];
mysqli_data_seek($result, 0);
while($row = $result->fetch_assoc()) {
  if ($row['status'] === 'Aktif') {
    $reminderData[] = [
      'judul' => $row['judul'],
      'datetime' => $row['deadline'] . ' ' . $row['waktu']
    ];
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>KitaIngat - Reminder Kegiatan</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h1><span style="color:#C69C6D;">Kita</span><span style="color:#7C83FD;">Ingat</span></h1>
  <p>Aplikasi Reminder Kegiatan Harian Anda</p>

  <div class="container">
    <!-- Form Tambah -->
    <div class="form-box">
      <h2>Tambah Kegiatan Baru</h2>
      <form action="tambah.php" method="POST">
        <label>Judul Kegiatan</label>
        <input type="text" name="judul" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required></textarea>

        <label>Deadline</label>
        <input type="date" name="deadline" required>

        <label>Waktu</label>
        <input type="time" name="waktu" required>

        <label>Zona Waktu</label>
        <select name="zona_waktu" required>
          <option value="WIB">WIB</option>
          <option value="WITA">WITA</option>
          <option value="WIT">WIT</option>
        </select>

        <label>Prioritas</label>
        <select name="prioritas" required>
          <option value="Rendah">Rendah</option>
          <option value="Sedang" selected>Sedang</option>
          <option value="Tinggi">Tinggi</option>
        </select>

        <button type="submit">Tambah Kegiatan</button>
      </form>
    </div>

    <!-- Daftar Kegiatan -->
    <div class="list-box">
      <h2>Daftar Kegiatan Anda</h2>

      <div class="stats">
        <div class="stat"><strong><?= $total ?></strong><br>Total</div>
        <div class="stat"><strong><?= $aktif ?></strong><br>Aktif</div>
        <div class="stat"><strong><?= $selesai ?></strong><br>Selesai</div>
      </div>

      <form method="GET">
        <label>Filter:</label>
        <select name="filter" onchange="this.form.submit()">
          <option value="Semua" <?= $filter == 'Semua' ? 'selected' : '' ?>>Semua</option>
          <option value="Aktif" <?= $filter == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
          <option value="Selesai" <?= $filter == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
        </select>
      </form>

      <ul class="task-list">
        <?php mysqli_data_seek($result, 0); ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <?php
            $deadline = $row['deadline'] ?? 'Tidak tersedia';
            $waktu    = $row['waktu'] ?? '-';
            $zona     = $row['zona_waktu'] ?? 'WIB';
            $statusClass = strtolower($row['status']) === 'selesai' ? 'task done' : 'task active';
          ?>
          <li class="<?= $statusClass ?>">
            <h3><?= htmlspecialchars($row['judul']) ?></h3>
            <p><?= htmlspecialchars($row['deskripsi']) ?></p>
            <p class="deadline">📅 Deadline: <?= $deadline ?></p>
            <p class="deadline">🕒 Waktu: <?= $waktu ?> <?= $zona ?></p>
            <p class="priority">⚡ Prioritas: <?= $row['prioritas'] ?></p>
            <p class="status">✅ Status: <?= $row['status'] ?></p>
            <?php if($row['status'] === 'Aktif'): ?>
              <a href="selesai.php?id=<?= $row['id'] ?>">Tandai Selesai</a>
            <?php endif; ?>
          </li>
        <?php endwhile; ?>
      </ul>
    </div>
  </div>

  <!-- Audio Pengingat -->
  <audio id="reminderSound" src="sounds/reminder.mp3" preload="auto"></audio>

  <!-- Script Notifikasi & Bunyi -->
  <script>
    const reminderData = <?= json_encode($reminderData); ?>;

    function mintaIzinNotifikasi() {
      if ("Notification" in window && Notification.permission !== "granted") {
        Notification.requestPermission();
      }
    }

    function jadwalkanPengingat() {
      reminderData.forEach(item => {
        const kegiatanTime = new Date(item.datetime.replace(/-/g, '/') + ':00');
        const waktuNotifikasi = new Date(kegiatanTime.getTime() - 10 * 60 * 1000);
        const sekarang = new Date();
        const delay = waktuNotifikasi - sekarang;

        if (delay > 0) {
          setTimeout(() => {
            // Bunyi
            const sound = document.getElementById('reminderSound');
            sound.play().catch(e => {
              console.warn("Audio tidak bisa diputar otomatis.", e);
            });

            // Notifikasi
            if ("Notification" in window && Notification.permission === "granted") {
              new Notification("⏰ Pengingat Kegiatan", {
                body: `Kegiatan "${item.judul}" akan berakhir dalam 10 menit.`,
              });
            }
          }, delay);
        }
      });
    }

    document.addEventListener("DOMContentLoaded", () => {
      mintaIzinNotifikasi();
      jadwalkanPengingat();
    });
  </script>
</body>
</html>
