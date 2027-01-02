<?php
// =============================================
// PROSES INPUT DATA PRODUK
// =============================================

require_once 'config.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');
    $category_id = trim($_POST['category_id'] ?? '');
    $image = $_FILES['image'] ?? null;

    $errors = [];

    // Validasi nama produk
    if (empty($name)) {
        $errors[] = 'Nama produk tidak boleh kosong';
    }

    // Validasi harga
    if (empty($price)) {
        $errors[] = 'Harga tidak boleh kosong';
    } elseif (!is_numeric($price) || $price < 0) {
        $errors[] = 'Harga harus berupa angka positif';
    }

    // Validasi quantity
    if (empty($quantity)) {
        $errors[] = 'Jumlah stok tidak boleh kosong';
    } elseif (!is_numeric($quantity) || $quantity < 0) {
        $errors[] = 'Jumlah stok harus berupa angka positif';
    } else {
        // Pastikan quantity adalah integer
        $quantity = (int)$quantity;
    }

    // Validasi kategori
    if (empty($category_id)) {
        $errors[] = 'Kategori harus dipilih';
    }

    // Validasi gambar (opsional)
    $imageName = '';
    if ($image && $image['error'] === UPLOAD_ERR_OK) {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $fileExtension = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
        
        if (!in_array($fileExtension, $allowedExtensions)) {
            $errors[] = 'Format gambar harus jpg, jpeg, png, gif, atau webp';
        }
        
        if ($image['size'] > 2 * 1024 * 1024) { // Max 2MB
            $errors[] = 'Ukuran gambar maksimal 2MB';
        }
    }

    if (empty($errors)) {
        // Simpan gambar jika ada
        if ($image && $image['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $imageName = uniqid('prod_') . '.' . $fileExtension;
            $uploadPath = $uploadDir . $imageName;
            
            if (!move_uploaded_file($image['tmp_name'], $uploadPath)) {
                $errors[] = 'Gagal mengupload gambar';
            }
        }

        if (empty($errors)) {
            // Simpan ke database
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO products (name, description, image, price, quantity, category_id)
                    VALUES (:name, :description, :image, :price, :quantity, :category_id)
                ");

                $stmt->execute([
                    ':name' => $name,
                    ':description' => $description,
                    ':image' => $imageName,
                    ':price' => $price,
                    ':quantity' => $quantity,
                    ':category_id' => $category_id
                ]);

                $message = 'Produk berhasil ditambahkan!';
                $messageType = 'success';
            } catch (PDOException $e) {
                $errors[] = 'Gagal menyimpan ke database: ' . $e->getMessage();
            }
        }
    }

    if (!empty($errors)) {
        $message = implode('<br>', $errors);
        $messageType = 'error';
    }
}

// Ambil daftar kategori untuk dropdown
$categories = [];
try {
    $stmt = $pdo->query("SELECT id, name FROM category ORDER BY name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Log error, tetap lanjut dengan array kosong
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - KLONTONGPEDIA</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Hasil Proses Input</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($messageType === 'success' && isset($_POST['name'])): ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <tbody>
                                        <tr>
                                            <th style="width: 30%;">Nama Produk</th>
                                            <td><?php echo htmlspecialchars($_POST['name']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Deskripsi</th>
                                            <td><?php echo nl2br(htmlspecialchars($_POST['description'])); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Harga</th>
                                            <td>Rp <?php echo number_format($_POST['price'], 2, ',', '.'); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Stok</th>
                                            <td><?php echo (int)$_POST['quantity']; ?> unit</td>
                                        </tr>
                                        <tr>
                                            <th>Kategori</th>
                                            <td>
                                                <?php 
                                                $categoryName = '';
                                                foreach ($categories as $cat) {
                                                    if ($cat['id'] == $_POST['category_id']) {
                                                        $categoryName = $cat['name'];
                                                        break;
                                                    }
                                                }
                                                echo htmlspecialchars($categoryName);
                                                ?>
                                            </td>
                                        </tr>
                                        <?php if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK): ?>
                                            <tr>
                                                <th>Gambar</th>
                                                <td>
                                                    <img src="uploads/<?php echo basename($_FILES['image']['name']); ?>" 
                                                         alt="Product Image" 
                                                         class="img-thumbnail" 
                                                         style="max-width: 150px;">
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>

                        <div class="d-flex gap-2">
                            <a href="form.php" class="btn btn-primary px-4">Input Lagi</a>
                            <a href="process.php" class="btn btn-secondary px-4">Refresh</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>