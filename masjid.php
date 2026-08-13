<?php
include "koneksi_masjid.php"; 

// Fetch all mosques for map markers
$sql_map = "SELECT * FROM masjid";
$result_map = $conn->query($sql_map);
$map_rows = $result_map->fetch_all(MYSQLI_ASSOC);

// Fetch mosques for recommended section: 1 masjid besar/terkenal per kecamatan
$sql_rec = "SELECT * FROM masjid WHERE IS_FEATURED = 1 ORDER BY KECAMATAN ASC";
$result_rec = $conn->query($sql_rec);

// Fetch statistics for table and chart
$sql_stats = "SELECT KECAMATAN, 
              SUM(CASE WHEN JENIS = 'Masjid' THEN 1 ELSE 0 END) as MASJID_COUNT, 
              SUM(CASE WHEN JENIS = 'Mushola' THEN 1 ELSE 0 END) as MUSHOLA_COUNT,
              COUNT(*) as TOTAL
              FROM masjid 
              GROUP BY KECAMATAN
              ORDER BY KECAMATAN ASC";
$result_stats = $conn->query($sql_stats);

$stats_data = [];
while($row = $result_stats->fetch_assoc()) {
    $stats_data[] = $row;
}

// Totals
$total_masjid = 0;
$total_mushola = 0;
foreach($stats_data as $s) {
    $total_masjid += $s['MASJID_COUNT'];
    $total_mushola += $s['MUSHOLA_COUNT'];
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DKM.INDONESIA | Portal Informasi Masjid Bandung</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <nav>
        <div class="logo">
            <i class="fa-solid fa-mosque"></i> DKM.<span>INDONESIA</span>
        </div>
        <div class="nav-links">
            <a href="#" class="active">Beranda</a>
            <a href="#kajian">Ceramah</a>
            <a href="#rekomendasi">Populer</a>
            <a href="#">Jadwal</a>
            <a href="#peta">Cari</a>
            <a href="#peta">Peta</a>
            <a href="#statistik">Statistik</a>
        </div>
    </nav>

    <header class="hero">
        <div class="hero-content">
            <span class="badge">Portal Informasi Masjid Kota Bandung</span>
            <h1>Temukan Ketenangan di <span>Rumah Allah</span></h1>
            <p>Akses data sebaran masjid, jadwal shalat akurat, dan informasi DKM se-Kota Bandung dalam satu platform digital terpadu.</p>
            <div class="hero-btns">
                <a href="#peta" class="btn btn-primary">Jelajahi Peta</a>
                <a href="#" class="btn btn-outline">Lihat Jadwal</a>
            </div>
        </div>

        <div class="prayer-widget">
            <div class="city-info">
                <h2>Bandung</h2>
                <p id="current-date">28 Jan 2026</p>
                <div class="time-now" id="clock">16.17.24</div>
            </div>
            <div class="prayer-times">
                <div class="prayer-item"><span>Subuh</span><strong>04:30</strong></div>
                <div class="prayer-item"><span>Dzuhur</span><strong>12:06</strong></div>
                <div class="prayer-item"><span>Ashar</span><strong>15:26</strong></div>
                <div class="prayer-item"><span>Maghrib</span><strong>18:23</strong></div>
                <div class="prayer-item"><span>Isya</span><strong>19:32</strong></div>
            </div>
        </div>
    </header>

    <section id="rekomendasi">
        <div class="section-header">
            <h2>Masjid <span>Rekomendasi</span></h2>
            <p>Daftar masjid ikonik dan populer yang menjadi pusat kegiatan di Kota Bandung.</p>
            <div class="underline"></div>
        </div>

        <div class="grid">
            <?php
            // Foto asli terverifikasi (disimpan lokal di img_populer/), hanya untuk masjid yang fotonya
            // sudah dipastikan benar-benar sesuai (bukan masjid lain dengan nama serupa di kota lain).
            $localPhotos = [
                'REGOL' => 'img_populer/regol.jpg',
                'SUKAJADI' => 'img_populer/sukajadi.jpg',
                'SUMUR BANDUNG' => 'img_populer/sumur-bandung.jpg',
                'COBLONG' => 'img_populer/coblong.jpg',
                'GEDEBAGE' => 'img_populer/gedebage.jpg',
            ];
            while($row = $result_rec->fetch_assoc()):
                $kecKey = strtoupper(trim($row['KECAMATAN']));
                $photo = $localPhotos[$kecKey] ?? null;
                if (!$photo) continue; // hanya tampilkan yang fotonya terverifikasi akurat
            ?>
            <div class="card">
                <div class="card-img">
                    <img src="<?php echo $photo; ?>" alt="<?php echo htmlspecialchars($row['NAMA_MASJID']); ?>">
                </div>
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($row['NAMA_MASJID']); ?></h3>
                    <p><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($row['KECAMATAN']); ?>, Bandung</p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <section id="kajian" style="padding-top: 60px;">
        <div class="section-header">
            <h2>Kajian & <span>Ceramah</span></h2>
            <p>Inspirasi islami mengenai keutamaan masjid dan ibadah.</p>
            <div class="underline"></div>
        </div>

        <div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
            <?php
            $kajianList = [
                ["id" => "ZftiKcJvdNI", "title" => "Masjid Tempat Terbaik Menyelesaikan Masalah"],
                ["id" => "HxuqverX3Rc", "title" => "Keutamaan Memakmurkan Masjid"],
                ["id" => "uDOI3twqW5s", "title" => "Beberapa Hadits tentang Keutamaan Masjid"],
                ["id" => "eqKW9oSB2Nc", "title" => "Jalan Kaki ke Masjid: Dosa Diampuni, Derajat Diangkat"],
            ];
            foreach ($kajianList as $k): ?>
            <a class="card" href="https://www.youtube.com/watch?v=<?php echo $k['id']; ?>" target="_blank" rel="noopener noreferrer" style="text-decoration: none; color: inherit;">
                <div class="card-img">
                    <img src="https://img.youtube.com/vi/<?php echo $k['id']; ?>/hqdefault.jpg" alt="<?php echo htmlspecialchars($k['title']); ?>">
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: var(--primary-color); font-size: 3rem;">
                        <i class="fa-solid fa-circle-play"></i>
                    </div>
                </div>
                <div class="card-content">
                    <h3 style="font-size: 1rem;"><?php echo htmlspecialchars($k['title']); ?></h3>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="peta">
        <div class="section-header" style="text-align: left;">
            <h2>Peta <span>Sebaran</span></h2>
            <p>Lokasi masjid di seluruh penjuru Bandung secara real-time.</p>
        </div>

        <div class="map-container">
            <div class="map-header">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="mapSearchInput" placeholder="Cari kecamatan atau nama...">
                    <i class="fa-solid fa-location-crosshairs" id="mapLocateBtn" style="color: var(--primary-color); cursor: pointer;" title="Ke lokasi saya"></i>
                </div>
            </div>
            <div id="map"></div>
        </div>
    </section>

    <section id="statistik">
        <div class="stats-container">
            <div class="chart-card">
                <div class="section-header" style="margin-bottom: 30px;">
                    <h2>Statistik <span>Wilayah</span></h2>
                </div>
                <canvas id="statChart"></canvas>
            </div>

            <div class="table-container">
                <div class="section-header" style="padding: 20px 20px 0; text-align: left; margin-bottom: 20px;">
                    <h2>Detail Kategori <span>per Kecamatan</span></h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Kecamatan</th>
                            <th>Masjid</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($stats_data as $row): ?>
                        <tr>
                            <td><strong><?php echo $row['KECAMATAN']; ?></strong></td>
                            <td><span class="count-badge" style="background: rgba(0, 210, 255, 0.2);"><?php echo $row['MASJID_COUNT']; ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot style="background: #1E293B; font-weight: 700;">
                        <tr>
                            <td style="padding: 15px 20px;">TOTAL</td>
                            <td><?php echo $total_masjid; ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </section>

    <footer>
        <p class="footer-quote">"Maka barang siapa memaafkan dan berbuat baik maka pahalanya atas Allah." (Asy-Syura : 40)</p>
        <p class="copyright">&copy; <?php echo date('Y'); ?> Daftar Masjid Kota Bandung. &copy; 2026 Fazri Ahmad M. All rights reserved.</p>
    </footer>

    <script>
        // Clock
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour12: false });
            document.getElementById('clock').textContent = timeStr.replace(/:/g, '.');
            
            const options = { day: 'numeric', month: 'short', year: 'numeric' };
            document.getElementById('current-date').textContent = now.toLocaleDateString('id-ID', options);
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Map
        const map = L.map('map').setView([-6.9175, 107.6191], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(map);

        <?php
        $mapMarkerData = [];
        foreach ($map_rows as $row) {
            if ($row['LATITUDE'] === null || $row['LONGITUDE'] === null) continue;
            $popupHtml = '<div style="color: #333">'
                . '<b style="font-size: 1.1rem">' . htmlspecialchars($row['NAMA_MASJID']) . '</b><br>'
                . '<span style="font-size: 0.8rem; color: #666">' . htmlspecialchars($row['ALAMAT']) . '</span><br>'
                . '<div style="margin-top: 5px; display: inline-block; background: #00D2FF; color: #000; padding: 2px 8px; border-radius: 5px; font-size: 0.7rem; font-weight: 700;">'
                . htmlspecialchars($row['JENIS']) . '</div>'
                . '</div>';
            $mapMarkerData[] = [
                'lat' => (float) $row['LATITUDE'],
                'lon' => (float) $row['LONGITUDE'],
                'nama' => $row['NAMA_MASJID'],
                'kecamatan' => $row['KECAMATAN'],
                'popup' => $popupHtml,
            ];
        }
        ?>

        const mapMarkerData = <?php echo json_encode($mapMarkerData); ?>;
        const allMarkers = mapMarkerData.map(function (item) {
            const marker = L.marker([item.lat, item.lon]).addTo(map).bindPopup(item.popup);
            return { marker: marker, nama: item.nama.toLowerCase(), kecamatan: item.kecamatan.toLowerCase() };
        });

        const searchInput = document.getElementById('mapSearchInput');
        let searchTimer = null;
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                const q = searchInput.value.trim().toLowerCase();
                let firstMatch = null;
                allMarkers.forEach(function (entry) {
                    const matches = q === '' || entry.nama.includes(q) || entry.kecamatan.includes(q);
                    const el = entry.marker.getElement();
                    if (el) el.style.display = matches ? '' : 'none';
                    if (matches && !firstMatch) firstMatch = entry.marker;
                });
                if (q !== '' && firstMatch) {
                    map.setView(firstMatch.getLatLng(), 15);
                    firstMatch.openPopup();
                }
            }, 250);
        });

        const locateBtn = document.getElementById('mapLocateBtn');
        locateBtn.addEventListener('click', function () {
            if (!navigator.geolocation) {
                alert('Browser tidak mendukung geolokasi.');
                return;
            }
            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    map.setView([pos.coords.latitude, pos.coords.longitude], 15);
                    L.marker([pos.coords.latitude, pos.coords.longitude])
                        .addTo(map)
                        .bindPopup('Lokasi Anda')
                        .openPopup();
                },
                function () {
                    alert('Tidak bisa mendapatkan lokasi Anda. Pastikan izin lokasi diaktifkan.');
                }
            );
        });

        // Chart
        const ctx = document.getElementById('statChart').getContext('2d');
        const labels = <?php echo json_encode(array_column($stats_data, 'KECAMATAN')); ?>;
        const data = <?php echo json_encode(array_column($stats_data, 'TOTAL')); ?>;
        
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: [
                        '#00D2FF', '#3A7BD5', '#6366F1', '#8B5CF6', '#D946EF', 
                        '#F43F5E', '#FB923C', '#FACC15', '#4ADE80', '#2DD4BF'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#64748b', font: { family: 'Outfit' } }
                    }
                }
            }
        });
    </script>
</body>
</html>
