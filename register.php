<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol - Tutor Sistemi</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>"> <!-- Merkezi tasarımımız -->
</head>
<body>

<div class="register-container" style="max-width: 400px; margin: 100px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
    <h2>Kayıt Ol</h2>
    <!-- Tek bir form ve validateForm tetikleyicisi -->
    <form action="register_islem.php" method="POST" onsubmit="return validateForm()">
        <input type="email" name="email" id="email" placeholder="E-posta" required style="width: 100%; padding: 10px; margin: 10px 0;">
        <input type="password" name="password" id="password" placeholder="Şifre" required style="width: 100%; padding: 10px; margin: 10px 0;">
        <select name="role_type" style="width: 100%; padding: 10px; margin: 10px 0;">
            <option value="student">Öğrenci</option>
            <option value="tutor">Eğitmen</option>
        </select>
        <button type="submit" style="width: 100%; padding: 10px; background-color: #1877f2; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">Kayıt Ol</button>
    </form>
    <p style="text-align:center; margin-top: 15px;"><a href="index.php" style="color: #1877f2; text-decoration: none;">Zaten hesabın var mı? Giriş yap</a></p>
</div>

<script>
function validateForm() {
    let password = document.getElementById("password").value;
    if (password.length < 6) {
        alert("Güvenliğiniz için şifre en az 6 karakter olmalıdır!");
        return false; // Formun gönderilmesini durdurur
    }
    return true;
}
</script>

</body>
</html>