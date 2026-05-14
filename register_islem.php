<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role_type'];

    $hashed_password = hash('sha256', $password);

    try {
        $db->beginTransaction(); // İşlemleri garantiye almak için başlatıyoruz

        // 1. Önce users tablosuna ekliyoruz
        $sorgu = $db->prepare("INSERT INTO users (email, password, role_type) VALUES (:email, :password, :role)");
        $sorgu->execute([
            ':email' => $email,
            ':password' => $hashed_password,
            ':role' => $role
        ]);

        // 2. Yeni oluşan kullanıcının ID'sini alıyoruz
        $new_user_id = $db->lastInsertId();

        // 3. Role göre ilgili alt tabloya kayıt yapıyoruz
        if ($role == 'student') {
            // Şimdilik varsayılan olarak 1 numaralı bölümü (Computer Science) atıyoruz
            $st_sorgu = $db->prepare("INSERT INTO student (user_id, major_id) VALUES (?, ?)");
            $st_sorgu->execute([$new_user_id, 1]);
        } else if ($role == 'tutor') {
            $tt_sorgu = $db->prepare("INSERT INTO tutor (user_id, bio) VALUES (?, ?)");
            $tt_sorgu->execute([$new_user_id, 'Yeni Eğitmen Profili']);
        }

        $db->commit(); // Her şey yolundaysa veritabanına işle
        echo "<script>alert('Kayıt başarılı! Artık otomatik olarak profiliniz oluşturuldu.'); window.location.href='index.php';</script>";

    } catch (PDOException $e) {
        $db->rollBack(); // Bir hata olursa hiçbir şeyi kaydetme (Güvenlik)
        echo "Hata: " . $e->getMessage();
    }
}
?>