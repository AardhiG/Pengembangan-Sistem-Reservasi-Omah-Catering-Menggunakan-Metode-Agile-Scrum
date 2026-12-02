<?php
session_start();

// Koneksi ke database
$con = new mysqli("localhost", "root", "", "reservasi_restoran");
if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}

// ==========================================================
// PENANGANAN LOGOUT
// ==========================================================
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit();
}

// ==========================================================
// PENANGANAN JIKA USER SUDAH LOGIN SEBAGAS ADMIN
// ==========================================================
if (isset($_SESSION['username']) && $_SESSION['role'] == "admin") {

    // ======================================================
    // PROSES TAMBAH MENU
    // ======================================================
    if (isset($_GET['add_menu']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama_menu = $_POST['nama_menu'];
        $harga = $_POST['harga'];
        $deskripsi = $_POST['deskripsi']; // Mengambil data deskripsi

        // Upload gambar
        $gambar_name = $_FILES['gambar']['name'];
        $gambar_tmp = $_FILES['gambar']['tmp_name'];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($gambar_name);

        if (move_uploaded_file($gambar_tmp, $target_file)) {
            // Memasukkan 'deskripsi' ke query
            $stmt = $con->prepare("INSERT INTO menu (nama_menu, gambar, harga, deskripsi) VALUES (?, ?, ?, ?)");
            // Menyesuaikan bind parameter
            $stmt->bind_param("ssis", $nama_menu, $gambar_name, $harga, $deskripsi);

            if ($stmt->execute()) {
                $_SESSION['message'] = '<div class="alert alert-success">✅ Menu baru berhasil ditambahkan.</div>';
            } else {
                $_SESSION['message'] = '<div class="alert alert-danger">❌ Gagal menambahkan menu: ' . $stmt->error . '</div>';
            }
            $stmt->close();
        } else {
            $_SESSION['message'] = '<div class="alert alert-danger">❌ Gagal upload gambar.</div>';
        }

        header("Location: admin.php?menu");
        exit();
    }

    // ======================================================
    // PROSES EDIT MENU
    // ======================================================
    if (isset($_GET['edit_menu']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_menu = intval($_POST['id_menu']);
        $nama_menu = $_POST['nama_menu'];
        $harga = $_POST['harga'];
        $deskripsi = $_POST['deskripsi']; // Mengambil data deskripsi
        $gambar_name = $_FILES['gambar']['name'];

        // Jika admin upload gambar baru
        if (!empty($gambar_name)) {
            $gambar_tmp = $_FILES['gambar']['tmp_name'];
            $target_dir = "uploads/";
            $target_file = $target_dir . basename($gambar_name);
            move_uploaded_file($gambar_tmp, $target_file);

            // Memperbarui 'deskripsi' di query
            $stmt = $con->prepare("UPDATE menu SET nama_menu=?, harga=?, deskripsi=?, gambar=? WHERE id_menu=?");
            // Menyesuaikan bind parameter
            $stmt->bind_param("sissi", $nama_menu, $harga, $deskripsi, $gambar_name, $id_menu);
        } else {
            // Memperbarui 'deskripsi' di query (tanpa gambar)
            $stmt = $con->prepare("UPDATE menu SET nama_menu=?, harga=?, deskripsi=? WHERE id_menu=?");
            // Menyesuaikan bind parameter
            $stmt->bind_param("sisi", $nama_menu, $harga, $deskripsi, $id_menu);
        }

        if ($stmt->execute()) {
            $_SESSION['message'] = '<div class="alert alert-success">✅ Data menu berhasil diperbarui.</div>';
        } else {
            $_SESSION['message'] = '<div class="alert alert-danger">❌ Gagal memperbarui data: ' . $stmt->error . '</div>';
        }
        $stmt->close();

        header("Location: admin.php?menu");
        exit();
    }

    // ======================================================
    // PROSES HAPUS MENU
    // ======================================================
    if (isset($_GET['delete_menu']) && isset($_POST['del'])) {
        $id_to_delete = intval($_POST['del']);
        $stmt = $con->prepare("DELETE FROM menu WHERE id_menu = ?");
        $stmt->bind_param("i", $id_to_delete);

        if ($stmt->execute()) {
            $_SESSION['message'] = '<div class="alert alert-success">✅ Data menu berhasil dihapus.</div>';
        } else {
            $_SESSION['message'] = '<div class="alert alert-danger">❌ Gagal menghapus data: ' . $stmt->error . '</div>';
        }
        $stmt->close();
        header("Location: admin.php?menu");
        exit();
    }

// ======================================================
// PROSES TAMBAH RESERVASI (SUDAH TERINTEGRASI KODE STRUK)
// ======================================================
if (isset($_GET['add_reservasi']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_reservasi     = $_POST['nama_reservasi'] ?? '';
    $tanggal            = $_POST['tanggal'] ?? '';
    $id_menu            = intval($_POST['id_menu'] ?? 0);
    $no_hp              = $_POST['no_hp'] ?? '';
    $jumlah_makanan     = intval($_POST['jumlah_makanan'] ?? 0);
    $status             = $_POST['status'] ?? 'Baru';
    $alamat_pengiriman  = $_POST['alamat_pengiriman'] ?? '';
    $tanggal_pengiriman = $_POST['tanggal_pengiriman'] ?? null;
    $catatan            = $_POST['catatan'] ?? null;

    // Membuat kode struk otomatis baru
    $kode_struk         = 'STR-' . date('Ymd') . '-' . rand(1000, 9999);

    // Upload bukti transfer (jika ada)
    $nama_file_bukti = null;
    if (isset($_FILES['bukti_transfer']) && $_FILES['bukti_transfer']['error'] == 0) {
        $target_dir = "view/wonoboga/bukti_transfer/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0755, true); }
        $target_file = $target_dir . uniqid() . '_' . basename($_FILES["bukti_transfer"]["name"]);
        if (move_uploaded_file($_FILES["bukti_transfer"]["tmp_name"], $target_file)) {
            $nama_file_bukti = $target_file;
        }
    }

    // Ditambahkan kolom kode_struk di awal dan 1 tanda tanya (?) di VALUES
    $sql_add = "INSERT INTO reservasi 
      (kode_struk, nama_reservasi, tanggal, id_menu, no_hp, jumlah_makanan, status, alamat_pengiriman, tanggal_pengiriman, catatan, bukti_transfer)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $con->prepare($sql_add);
    if ($stmt === false) {
        $_SESSION['message'] = '<div class="alert alert-danger">❌ Prepare error: ' . $con->error . '</div>';
    } else {
        // Tipe parameter disesuaikan menjadi "sssisisssss" (11 kolom) beserta variabel $kode_struk
        $stmt->bind_param(
            "sssisisssss",
            $kode_struk,
            $nama_reservasi,
            $tanggal,
            $id_menu,
            $no_hp,
            $jumlah_makanan,
            $status,
            $alamat_pengiriman,
            $tanggal_pengiriman,
            $catatan,
            $nama_file_bukti
        );

        if ($stmt->execute()) {
            $_SESSION['message'] = '<div class="alert alert-success">✅ Pesanan baru berhasil ditambahkan.</div>';
        } else {
            $_SESSION['message'] = '<div class="alert alert-danger">❌ Gagal menambahkan pesanan: ' . htmlspecialchars($stmt->error) . '</div>';
        }
        $stmt->close();
    }

    header("Location: admin.php?reservasi");
    exit();
}

    

// ======================================================
// PROSES EDIT RESERVASI
// ======================================================
if (isset($_GET['edit_reservasi']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_reservasi       = intval($_POST['id_reservasi'] ?? 0);
    $nama_reservasi     = $_POST['nama_reservasi'] ?? '';
    $tanggal            = $_POST['tanggal'] ?? '';
    $id_menu            = intval($_POST['id_menu'] ?? 0);
    $no_hp              = $_POST['no_hp'] ?? '';
    $jumlah_makanan     = intval($_POST['jumlah_makanan'] ?? 0);
    $status             = $_POST['status'] ?? '';
    $alamat_pengiriman  = $_POST['alamat_pengiriman'] ?? '';
    $tanggal_pengiriman = $_POST['tanggal_pengiriman'] ?? null;
    $catatan            = $_POST['catatan'] ?? null;

    // Ambil nilai data ongkir dan total_bayar dari form edit
    $ongkir             = intval($_POST['ongkir'] ?? 0);
    $total_bayar        = intval($_POST['total_bayar'] ?? 0);

    // Ambil nilai bukti_transfer lama (jika ada)
    $existing_bukti = null;
    $q = $con->prepare("SELECT bukti_transfer FROM reservasi WHERE id_reservasi = ?");
    if ($q) {
        $q->bind_param("i", $id_reservasi);
        $q->execute();
        $resq = $q->get_result();
        if ($resq && $rowq = $resq->fetch_assoc()) {
            $existing_bukti = $rowq['bukti_transfer'];
        }
        $q->close();
    }

    // Jika upload file baru, simpan dan gunakan path baru, jika tidak pakai yang lama
    $bukti_to_save = $existing_bukti;
    if (isset($_FILES['bukti_transfer']) && $_FILES['bukti_transfer']['error'] == 0) {
        $target_dir = "view/wonoboga/bukti_transfer/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0755, true); }
        $target_file = $target_dir . uniqid() . '_' . basename($_FILES["bukti_transfer"]["name"]);
        if (move_uploaded_file($_FILES["bukti_transfer"]["tmp_name"], $target_file)) {
            $bukti_to_save = $target_file;
        }
    }

    // UPDATE selalu menyertakan semua kolom sehingga tidak perlu buat SQL dinamis yang rumit
    $sql_edit = "UPDATE reservasi SET 
    nama_reservasi = ?, 
    tanggal = ?, 
    id_menu = ?, 
    no_hp = ?, 
    jumlah_makanan = ?, 
    ongkir = ?, 
    total_bayar = ?, 
    status = ?, 
    alamat_pengiriman = ?, 
    datetime_pengiriman = ?, 
    catatan = ?, 
    bukti_transfer = ?
    WHERE id_reservasi = ?";


    $stmt = $con->prepare($sql_edit);
    if ($stmt === false) {
        $_SESSION['message'] = '<div class="alert alert-danger">❌ Prepare error: ' . $con->error . '</div>';
    } else {
        $stmt->bind_param(
            "ssisiiisssssi",
            $nama_reservasi,
            $tanggal,
            $id_menu,
            $no_hp,
            $jumlah_makanan,
            $ongkir,
            $total_bayar,
            $status,
            $alamat_pengiriman,
            $tanggal_pengiriman,
            $catatan,
            $bukti_to_save,
            $id_reservasi
        );


        if ($stmt->execute()) {
            $_SESSION['message'] = '<div class="alert alert-success">✅ Data pesanan berhasil diupdate.</div>';
        } else {
            $_SESSION['message'] = '<div class="alert alert-danger">❌ Gagal mengupdate data: ' . htmlspecialchars($stmt->error) . '</div>';
        }
        $stmt->close();
    }

    header("Location: admin.php?reservasi");
    exit();
}


    // ======================================================
    // PROSES HAPUS RESERVASI
    // ======================================================
    if (isset($_GET['delete_reservasi']) && isset($_POST['del'])) {
        $id_to_delete = intval($_POST['del']);
        $sql_delete = "DELETE FROM reservasi WHERE id_reservasi = ?";
        $stmt = $con->prepare($sql_delete);
        $stmt->bind_param("i", $id_to_delete);

        if ($stmt->execute()) {
            $_SESSION['message'] = '<div class="alert alert-success">✅ Data pesanan berhasil dihapus.</div>';
        } else {
            $_SESSION['message'] = '<div class="alert alert-danger">❌ Gagal menghapus data: ' . $stmt->error . '</div>';
        }
        $stmt->close();
        header("Location: admin.php?reservasi");
        exit();
    }

// ======================================================
// ROUTING HALAMAN ADMIN (VIEW)
// ======================================================
if (isset($_GET['menu'])) {
    require('controller/user/menu.php');
} elseif (isset($_GET['reservasi'])) {
    require('controller/user/reservasi.php');
} elseif (isset($_GET['pelanggan'])) {
    require('view/user/pelanggan.php'); 
} else {
    require('controller/user/dashboard.php');
}

} else {
    // ======================================================
    // ROUTING HALAMAN LOGIN / REGISTER
    // ======================================================
    if (isset($_GET['register'])) {
        require_once('controller/auth/register.php');
    } elseif (isset($_GET['registerp'])) {
        require_once('controller/auth/registerp.php');
    } elseif (isset($_GET['lupa_password'])) {
        require_once('controller/auth/lupa_password.php');
    } elseif (isset($_GET['lupa_passwordp'])) {
        require_once('controller/auth/lupa_passwordp.php');
    } else {
        require_once('controller/auth/login.php');
    }
}
?>