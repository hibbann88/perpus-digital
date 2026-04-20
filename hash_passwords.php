<?php
// Konfigurasi database
$servername = "localhost";
$username = "root";
$password = "";
$database = "peminjaman_buku";

// Koneksi ke database
$conn = new mysqli($servername, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// Ambil semua user yang password belum di-hash
$sql = "SELECT id_user, username, password FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Proses Hash Password:</h2>";
    echo "<ul>";
    
    while($row = $result->fetch_assoc()) {
        $id = $row['id_user'];
        $username = $row['username'];
        $current_password = $row['password'];
        
        // Cek apakah password sudah di-hash (bcrypt hash dimulai dengan $2)
        if (strpos($current_password, '$2') !== 0) {
            $hashed = password_hash($current_password, PASSWORD_DEFAULT);
            
            $update_sql = "UPDATE users SET password = ? WHERE id_user = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("si", $hashed, $id);
            
            if ($stmt->execute()) {
                echo "<li>✅ {$username}: Password berhasil di-hash</li>";
            } else {
                echo "<li>❌ {$username}: Gagal hash password - " . $stmt->error . "</li>";
            }
            $stmt->close();
        } else {
            echo "<li>⏭️ {$username}: Password sudah ter-hash</li>";
        }
    }
    echo "</ul>";
    echo "<p style='color: green; font-weight: bold;'>✅ Selesai! Silakan hapus file ini untuk keamanan.</p>";
} else {
    echo "Tidak ada user ditemukan";
}

$conn->close();
?>
