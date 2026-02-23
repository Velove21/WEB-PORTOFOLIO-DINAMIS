<?php
include 'db.php';

// Handle Save Logic
if (isset($_POST['save'])) {
    $nama = $_POST['nama'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $umur = $_POST['umur'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $pendidikan_1 = $_POST['pendidikan_1'];
    $pendidikan_2 = $_POST['pendidikan_2'];
    $pendidikan_3 = $_POST['pendidikan_3'];
    $hobi = $_POST['hobi'];

    // Update the record with ID 1
    $sql = "UPDATE biodata SET 
            nama='$nama', 
            tempat_lahir='$tempat_lahir', 
            tanggal_lahir='$tanggal_lahir', 
            umur='$umur', 
            jenis_kelamin='$jenis_kelamin', 
            pendidikan_1='$pendidikan_1', 
            pendidikan_2='$pendidikan_2', 
            pendidikan_3='$pendidikan_3', 
            hobi='$hobi' 
            WHERE id=1";
    
    $conn->query($sql);
    header("Location: index.php");
    exit();
}

// Fetch Data
$result = $conn->query("SELECT * FROM biodata WHERE id=1");
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velo's Modern Portfolio</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container animate-fade-in">
        <div class="glass-card">
            <h1><i class="fas fa-id-card"></i> Velo's Portfolio</h1>

            <form action="index.php" method="POST" id="biodataForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nama Lengkap</label>
                        <input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" disabled required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="<?php echo htmlspecialchars($data['tempat_lahir']); ?>" disabled required>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-calendar-alt"></i> Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="<?php echo $data['tanggal_lahir']; ?>" disabled required>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-birthday-cake"></i> Umur</label>
                        <input type="number" name="umur" value="<?php echo $data['umur']; ?>" disabled required>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-venus-mars"></i> Jenis Kelamin</label>
                        <select name="jenis_kelamin" disabled required>
                            <option value="Laki-laki" <?php if($data['jenis_kelamin'] == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                            <option value="Perempuan" <?php if($data['jenis_kelamin'] == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
                        </select>
                    </div>
                </div>

                <h2><i class="fas fa-graduation-cap"></i> Riwayat Pendidikan</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Pendidikan 1 (SD/SMP)</label>
                        <input type="text" name="pendidikan_1" placeholder="Nama Sekolah" value="<?php echo htmlspecialchars($data['pendidikan_1']); ?>" disabled required>
                    </div>
                    <div class="form-group">
                        <label>Pendidikan 2 (SMA/SMK)</label>
                        <input type="text" name="pendidikan_2" placeholder="Nama Sekolah" value="<?php echo htmlspecialchars($data['pendidikan_2']); ?>" disabled required>
                    </div>
                    <div class="form-group">
                        <label>Pendidikan 3 (Universitas)</label>
                        <input type="text" name="pendidikan_3" placeholder="Nama Kampus" value="<?php echo htmlspecialchars($data['pendidikan_3']); ?>" disabled required>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label><i class="fas fa-heart"></i> Hobi & Minat</label>
                    <textarea name="hobi" rows="3" disabled required><?php echo htmlspecialchars($data['hobi']); ?></textarea>
                </div>

                <div class="buttons">
                    <button type="button" class="btn btn-edit" id="editBtn">
                        <i class="fas fa-edit"></i> Edit Profile
                    </button>
                    <button type="submit" name="save" class="btn btn-save" id="saveBtn" style="display:none;">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>

            <?php if(!empty($data['nama'])): ?>
            <h2><i class="fas fa-info-circle"></i> Data Overview</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td><i class="fas fa-user-tag"></i> Nama</td><td><?php echo htmlspecialchars($data['nama']); ?></td></tr>
                        <tr><td><i class="fas fa-map-pin"></i> TTL</td><td><?php echo htmlspecialchars($data['tempat_lahir']); ?>, <?php echo $data['tanggal_lahir']; ?></td></tr>
                        <tr><td><i class="fas fa-clock"></i> Umur</td><td><?php echo $data['umur']; ?> Tahun</td></tr>
                        <tr><td><i class="fas fa-venus-mars"></i> Gender</td><td><?php echo $data['jenis_kelamin']; ?></td></tr>
                        <tr><td><i class="fas fa-school"></i> Pendidikan</td>
                            <td>
                                1. <?php echo htmlspecialchars($data['pendidikan_1']); ?><br>
                                2. <?php echo htmlspecialchars($data['pendidikan_2']); ?><br>
                                3. <?php echo htmlspecialchars($data['pendidikan_3']); ?>
                            </td>
                        </tr>
                        <tr><td><i class="fas fa-star"></i> Hobi</td><td><?php echo htmlspecialchars($data['hobi']); ?></td></tr>
                    </tbody>
                </table>
            </div>
            
            <div class="footer-info" style="margin-top: 30px; text-align: center; font-size: 0.8rem; color: var(--text-secondary);">
                <i class="fas fa-history"></i> Last updated: <?php echo date('d M Y, H:i', strtotime($data['updated_at'])); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const editBtn = document.getElementById('editBtn');
        const saveBtn = document.getElementById('saveBtn');
        const formInputs = document.querySelectorAll('#biodataForm input, #biodataForm select, #biodataForm textarea');

        editBtn.addEventListener('click', () => {
            formInputs.forEach(input => {
                input.disabled = false;
                input.style.background = 'rgba(255, 255, 255, 0.08)';
            });
            editBtn.style.display = 'none';
            saveBtn.style.display = 'flex';
        });
    </script>
</body>
</html>
