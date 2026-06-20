<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . '/../db.php';

// Handle Add Guest
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $prefix = trim($_POST['prefix']);
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $phone = trim($_POST['phone']);
    $phone = preg_replace('/[^0-9+]/', '', $phone); // Remove spaces or dashes
    if (substr($phone, 0, 1) === '0') {
        $phone = '+62' . substr($phone, 1);
    } elseif (substr($phone, 0, 2) === '62') {
        $phone = '+' . $phone;
    }
    $font_style = $_POST['font_style'] ?? 'Poppins';
    if ($name) {
        $slug = generateSlug($name . '-' . rand(100, 999)); // ensure uniqueness
        
        $stmt = $pdo->prepare("INSERT INTO guests (prefix, name, location, phone, font_style, slug) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$prefix, $name, $location, $phone, $font_style, $slug]);
        header("Location: guests.php?added=1");
        exit;
    }
}

// Handle Delete Guest
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM guests WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: guests.php?deleted=1");
    exit;
}

// Now include header which outputs HTML
require_once __DIR__ . '/header.php';

$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$domain = $_SERVER['HTTP_HOST'];
$dir = dirname(dirname($_SERVER['PHP_SELF']));
if ($dir == '/' || $dir == '\\') $dir = '';
$base_url = $protocol . "://" . $domain . $dir . "/";
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800" style="font-family: 'Kitab';">Kirim & Buat Nama Tamu</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Input Data Calon Tamu</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <input type="hidden" name="action" value="add">
            <div class="form-row align-items-end">
                <div class="col-md-3">
                    <label>Sapaan (Bpk/Ibu)</label>
                    <select name="prefix" class="form-control">
                        <option value="Bpk/Ibu/Saudara/i">Bpk/Ibu/Saudara/i</option>
                        <option value="Bapak">Bapak</option>
                        <option value="Ibu">Ibu</option>
                        <option value="Saudara">Saudara</option>
                        <option value="Saudari">Saudari</option>
                        <option value="">(Tanpa Sapaan)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Nama Tamu</label>
                    <input type="text" name="name" class="form-control" required placeholder="Contoh: Rizky Zulkarnaen">
                </div>
                <div class="col-md-3">
                    <label>Lokasi (di ...)</label>
                    <input type="text" name="location" class="form-control" placeholder="Contoh: Tempat">
                </div>
                <div class="col-md-3">
                    <label>No. WhatsApp</label>
                    <input type="text" name="phone" class="form-control" placeholder="08123456789">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-3">
                    <label>Pilihan Font Nama</label>
                    <select name="font_style" class="form-control">
                        <option value="Poppins">Poppins (Modern, Rapi)</option>
                        <option value="EB GARAMOND">Garamond (Klasik, Elegan)</option>
                        <option value="custom_ny">Script (Tegak Bersambung)</option>
                        <option value="bck-b">Brush (Kuas Mewah)</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-plus"></i> Tambah Tamu</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Tamu & Link Undangan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th>Nama Tamu Lengkap</th>
                        <th>WhatsApp</th>
                        <th>Link Undangan</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM guests ORDER BY id DESC");
                    while ($row = $stmt->fetch()) {
                        // Generate Display Name
                        $displayParts = [];
                        if (!empty($row['prefix'])) $displayParts[] = trim($row['prefix']);
                        if (!empty($row['name'])) $displayParts[] = trim($row['name']);
                        if (!empty($row['location'])) $displayParts[] = "di " . trim($row['location']);
                        
                        $inviteLink = $base_url . "?to=" . urlencode($row['slug']);
                        
                        $fullNameStr = implode(" ", $displayParts);
                        
                        $waMessage = "Kepada Yth. " . $fullNameStr . ",\n\nTanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i untuk hadir dan memberikan doa restu pada acara pernikahan kami.\n\nBerikut link undangan kami:\n" . $inviteLink . "\n\nMerupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir di acara pernikahan kami.\n\nTerima kasih.";
                        $waUrl = "https://wa.me/" . preg_replace('/[^0-9]/', '', $row['phone']) . "?text=" . urlencode($waMessage);
                        
                        echo "<tr>";
                        echo "<td><strong>" . htmlspecialchars($fullNameStr) . "</strong></td>";
                        echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                        echo "<td><a href='{$inviteLink}' target='_blank' class='text-primary'><u>" . $inviteLink . "</u></a></td>";
                        echo "<td>";
                        if ($row['phone']) {
                            echo "<a href='{$waUrl}' target='_blank' class='btn btn-success btn-sm mr-1' title='Kirim WhatsApp'><i class='fab fa-whatsapp'></i> WA</a>";
                        }
                        echo "<button class='btn btn-danger btn-sm' onclick='confirmDelete({$row['id']})'><i class='fa fa-trash'></i> Hapus</button>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Hapus Tamu?',
        text: "Anda tidak dapat mengembalikan data ini!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'guests.php?delete=' + id;
        }
    })
}

<?php if(isset($_GET['added'])): ?>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Tamu berhasil ditambahkan.',
    timer: 2000,
    showConfirmButton: false
});
<?php endif; ?>

<?php if(isset($_GET['deleted'])): ?>
Swal.fire({
    icon: 'success',
    title: 'Dihapus!',
    text: 'Data tamu telah dihapus.',
    timer: 2000,
    showConfirmButton: false
});
<?php endif; ?>
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
