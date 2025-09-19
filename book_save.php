<?php
require __DIR__.'/db.php';

/* ambil data */
$name = trim($_POST['name'] ?? '');
$wa   = preg_replace('/\D+/', '', $_POST['wa'] ?? ''); // hanya angka
$service_id = (int)($_POST['service_id'] ?? 0);
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';
$note = trim($_POST['note'] ?? '');

/* validasi sederhana */
if(!$name || !$wa || !$service_id || !$date || !$time){
  exit('Data tidak lengkap. <a href="index.html">Kembali</a>');
}

/* cegah bentrok slot sederhana (1 booking per waktu) */
$cek = $pdo->prepare("SELECT id FROM bookings WHERE date=? AND time=? AND status IN ('MENUNGGU','DITERIMA')");
$cek->execute([$date,$time]);
if($cek->fetch()){
  exit('Slot tersebut sudah terisi. Silakan pilih jam lain. <a href="index.html">Kembali</a>');
}

/* simpan */
$ins = $pdo->prepare("INSERT INTO bookings (customer_name, whatsapp, service_id, date, time, note) VALUES (?,?,?,?,?,?)");
$ins->execute([$name,$wa,$service_id,$date,$time,$note]);

/* ambil info layanan untuk pesan */
$svc = $pdo->prepare("SELECT name, price FROM services WHERE id=?");
$svc->execute([$service_id]);
$s = $svc->fetch();

$pesan = "Halo Rejagone, saya *$name* mau booking:%0A".
         "- Layanan: *{$s['name']}*%0A".
         "- Tanggal: *$date*%0A- Jam: *$time*%0A".
         ($note ? "- Catatan: ".rawurlencode($note)."%0A" : "").
         "Terima kasih.";

/* ganti ke nomor WA Rejagone (format 62...) */
$NOMOR_WA_REJAGONE = '6281234567890';

header("Location: https://wa.me/{$NOMOR_WA_REJAGONE}?text=$pesan");
exit;
