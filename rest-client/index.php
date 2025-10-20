<?php
// index.php
// REST Client sederhana untuk mengambil data resep dari Spoonacular API

include 'config.php';

// Ambil kata kunci dari form (jika ada)
$query = isset($_GET['search']) ? $_GET['search'] : 'chicken';

// Endpoint yang digunakan
$endpoint = 'recipes/complexSearch';

// Buat URL lengkap dengan parameter
$url = API_BASE_URL . $endpoint . '?query=' . urlencode($query) . '&number=5&apiKey=' . API_KEY;

// Inisialisasi cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Eksekusi request API
$response = curl_exec($ch);

// Jika error
if ($response === false) {
    echo "cURL Error: " . curl_error($ch);
    curl_close($ch);
    exit;
}

curl_close($ch);

// Decode hasil JSON
$data = json_decode($response, true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>REST Client - Spoonacular API</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h1 { color: #444; }
        form { margin-bottom: 20px; }
        img { border-radius: 10px; margin-top: 5px; }
        .card { background: #f9f9f9; padding: 10px; margin: 10px 0; border-radius: 8px; }
    </style>
</head>
<body>
    <h1>REST Client - Cari Resep Makanan 🍽</h1>

    <form method="get">
        <label>Cari resep: </label>
        <input type="text" name="search" value="<?= htmlspecialchars($query) ?>">
        <button type="submit">Cari</button>
    </form>

    <?php
    echo "<h3>Hasil pencarian untuk: <em>" . htmlspecialchars($query) . "</em></h3>";

    if (isset($data['results']) && count($data['results']) > 0) {
        foreach ($data['results'] as $recipe) {
            echo "<div class='card'>";
            echo "<strong>" . htmlspecialchars($recipe['title']) . "</strong><br>";
            if (isset($recipe['image'])) {
                echo "<img src='" . htmlspecialchars($recipe['image']) . "' width='200'><br>";
            }
            echo "</div>";
        }
    } else {
        echo "<p>Tidak ada hasil ditemukan.</p>";
    }
    ?>
</body>
</html>
