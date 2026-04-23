<?php
// Debug script untuk sistem pesan kontak
echo "<h2>🔍 Debug Sistem Pesan Kontak</h2>";

// 1. Cek koneksi database
echo "<h3>1. Koneksi Database</h3>";
try {
    $conn = new mysqli('localhost', 'root', '', 'perpustakaan');
    if ($conn->connect_error) {
        echo "<div style='color: red; padding: 10px; background: #ffe6e6; border-radius: 5px; margin: 10px 0;'>";
        echo "❌ Koneksi gagal: " . $conn->connect_error;
        echo "</div>";
    } else {
        echo "<div style='color: green; padding: 10px; background: #e6ffe6; border-radius: 5px; margin: 10px 0;'>";
        echo "✅ Koneksi database berhasil";
        echo "</div>";
    }
} catch (Exception $e) {
    echo "<div style='color: red; padding: 10px; background: #ffe6e6; border-radius: 5px; margin: 10px 0;'>";
    echo "❌ Error koneksi: " . $e->getMessage();
    echo "</div>";
}

// 2. Cek tabel contact_messages
echo "<h3>2. Cek Tabel contact_messages</h3>";
if (isset($conn)) {
    $result = $conn->query("SHOW TABLES LIKE 'contact_messages'");
    if ($result->num_rows > 0) {
        echo "<div style='color: green; padding: 10px; background: #e6ffe6; border-radius: 5px; margin: 10px 0;'>";
        echo "✅ Tabel contact_messages sudah ada";
        echo "</div>";
        
        // 3. Cek struktur tabel
        echo "<h3>3. Struktur Tabel</h3>";
        $structure = $conn->query("DESCRIBE contact_messages");
        echo "<table border='1' style='background: white; border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f0f0f0;'><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        while ($row = $structure->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['Field'] . "</td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . $row['Key'] . "</td>";
            echo "<td>" . $row['Default'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // 4. Cek data yang ada
        echo "<h3>4. Data yang Ada</h3>";
        $data = $conn->query("SELECT COUNT(*) as total FROM contact_messages");
        $count = $data->fetch_assoc();
        echo "<div style='padding: 10px; background: #f0f8ff; border-radius: 5px; margin: 10px 0;'>";
        echo "📊 Total pesan: <strong>" . $count['total'] . "</strong>";
        echo "</div>";
        
        if ($count['total'] > 0) {
            echo "<table border='1' style='background: white; border-collapse: collapse; width: 100%; margin-top: 10px;'>";
            echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Nama</th><th>Email</th><th>Subjek</th><th>Status</th><th>Tanggal</th></tr>";
            $messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
            while ($row = $messages->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td>" . htmlspecialchars($row['subject']) . "</td>";
                echo "<td><span style='background: " . ($row['status'] == 'unread' ? '#ff6b6b' : ($row['status'] == 'read' ? '#4ecdc4' : '#45b7d1')) . "; color: white; padding: 2px 8px; border-radius: 3px; font-size: 11px;'>" . $row['status'] . "</span></td>";
                echo "<td>" . $row['created_at'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<div style='color: orange; padding: 10px; background: #fff3cd; border-radius: 5px; margin: 10px 0;'>";
            echo "⚠️ Belum ada data di tabel contact_messages";
            echo "</div>";
        }
        
    } else {
        echo "<div style='color: red; padding: 10px; background: #ffe6e6; border-radius: 5px; margin: 10px 0;'>";
        echo "❌ Tabel contact_messages belum ada";
        echo "</div>";
        echo "<div style='padding: 10px; background: #f8f9fa; border-radius: 5px; margin: 10px 0;'>";
        echo "<strong>SQL untuk membuat tabel:</strong><br>";
        echo "<pre style='background: #f1f3f4; padding: 10px; border-radius: 5px; overflow-x: auto;'>";
        echo "CREATE TABLE IF NOT EXISTS contact_messages (
  id int(11) NOT NULL AUTO_INCREMENT,
  name varchar(255) NOT NULL,
  email varchar(255) NOT NULL,
  subject varchar(255) NOT NULL,
  message text NOT NULL,
  status enum('unread','read','replied') NOT NULL DEFAULT 'unread',
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;";
        echo "</pre>";
        echo "</div>";
    }
}

// 5. Test insert manual
echo "<h3>5. Test Insert Manual</h3>";
if (isset($conn)) {
    $test_data = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'subject' => 'Test Pesan',
        'message' => 'Ini adalah pesan test untuk debugging sistem kontak.',
        'status' => 'unread'
    ];
    
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
    $stmt->bind_param("sssss", $test_data['name'], $test_data['email'], $test_data['subject'], $test_data['message'], $test_data['status']);
    
    if ($stmt->execute()) {
        echo "<div style='color: green; padding: 10px; background: #e6ffe6; border-radius: 5px; margin: 10px 0;'>";
        echo "✅ Test insert berhasil! ID: " . $conn->insert_id;
        echo "</div>";
    } else {
        echo "<div style='color: red; padding: 10px; background: #ffe6e6; border-radius: 5px; margin: 10px 0;'>";
        echo "❌ Test insert gagal: " . $stmt->error;
        echo "</div>";
    }
    $stmt->close();
}

echo "<hr>";
echo "<h3>🔧 Langkah-Langkah Perbaikan</h3>";
echo "<ol>";
echo "<li><strong>Buka phpMyAdmin</strong> - http://localhost/phpmyadmin</li>";
echo "<li><strong>Pilih database 'perpustakaan'</strong></li>";
echo "<li><strong>Jalankan SQL di atas</strong> untuk membuat tabel</li>";
echo "<li><strong>Refresh halaman debug ini</strong> untuk verifikasi</li>";
echo "<li><strong>Test form kontak</strong> - <a href='/mumet/contact' target='_blank'>Klik di sini</a></li>";
echo "<li><strong>Check panel admin</strong> - <a href='/mumet/admin/messages' target='_blank'>Klik di sini</a></li>";
echo "</ol>";

if (isset($conn)) {
    $conn->close();
}
?>
