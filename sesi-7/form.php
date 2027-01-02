<?php
// =============================================
// FORM INPUT DATA PRODUK
// =============================================

require_once 'config.php';

// Ambil daftar kategori untuk dropdown
$categories = [];
try {
    $stmt = $pdo->query("SELECT id, name FROM category ORDER BY name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Log error, tetap lanjut dengan array kosong
}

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
                
                // Reset form
                $name = '';
                $description = '';
                $price = '';
                $quantity = '';
                $category_id = '';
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
                        <h4 class="mb-0">Tambah Produk Baru</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" enctype="multipart/form-data" novalidate>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control <?php echo !empty($errors) && isset($errors[0]) ? 'is-invalid' : ''; ?>" 
                                           id="name" name="name" 
                                           placeholder="Masukkan nama produk" 
                                           value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>"
                                           required>
                                    <div class="invalid-feedback">Masukkan nama produk.</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                                <textarea class="form-control <?php echo !empty($errors) && isset($errors[1]) ? 'is-invalid' : ''; ?>" 
                                          id="description" name="description" 
                                          rows="4" 
                                          placeholder="Masukkan deskripsi produk"
                                          required><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
                                <div class="invalid-feedback">Masukkan deskripsi produk.</div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control <?php echo !empty($errors) && isset($errors[2]) ? 'is-invalid' : ''; ?>" 
                                           id="price" name="price" 
                                           step="0.01" min="0" 
                                           placeholder="0" 
                                           value="<?php echo isset($price) ? htmlspecialchars($price) : ''; ?>"
                                           required>
                                    <div class="invalid-feedback">Masukkan harga yang valid.</div>
                                </div>
                                <div class="col-md-4">
                                    <label for="quantity" class="form-label">Stok <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control <?php echo !empty($errors) && isset($errors[3]) ? 'is-invalid' : ''; ?>" 
                                           id="quantity" name="quantity" 
                                           min="0" 
                                           placeholder="0" 
                                           value="<?php echo isset($quantity) ? htmlspecialchars($quantity) : ''; ?>"
                                           required>
                                    <div class="invalid-feedback">Masukkan jumlah stok yang valid.</div>
                                </div>
                                <div class="col-md-4">
                                    <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select <?php echo !empty($errors) && isset($errors[4]) ? 'is-invalid' : ''; ?>" 
                                            id="category_id" name="category_id" 
                                            required>
                                        <option value="">Pilih Kategori</option>
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?php echo $category['id']; ?>" 
                                                <?php echo isset($category_id) && $category_id == $category['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($category['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="invalid-feedback">Pilih kategori.</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Gambar (Opsional)</label>
                                <input type="file" class="form-control" 
                                       id="image" name="image" 
                                       accept=".jpg,.jpeg,.png,.gif,.webp">
                                <div class="form-text">Format: jpg, jpeg, png, gif, webp | Max: 2MB</div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Simpan</button>
                                <a href="form.php" class="btn btn-secondary px-4">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Client-side validation
        const form = document.querySelector('form');
        const nameInput = document.getElementById('name');
        const priceInput = document.getElementById('price');
        const quantityInput = document.getElementById('quantity');
        const categorySelect = document.getElementById('category_id');
        const imageInput = document.getElementById('image');

        function validateForm(event) {
            let isValid = true;

            // Validate name
            if (!nameInput.value.trim()) {
                nameInput.setCustomValidity('Nama produk tidak boleh kosong');
                isValid = false;
            } else {
                nameInput.setCustomValidity('');
            }

            // Validate price
            if (!priceInput.value || parseFloat(priceInput.value) < 0) {
                priceInput.setCustomValidity('Harga harus berupa angka positif');
                isValid = false;
            } else {
                priceInput.setCustomValidity('');
            }

            // Validate quantity
            if (!quantityInput.value || parseInt(quantityInput.value) < 0) {
                quantityInput.setCustomValidity('Stok harus berupa angka positif');
                isValid = false;
            } else {
                quantityInput.setCustomValidity('');
            }

            // Validate category
            if (!categorySelect.value) {
                categorySelect.setCustomValidity('Kategori harus dipilih');
                isValid = false;
            } else {
                categorySelect.setCustomValidity('');
            }

            // Validate image extension
            if (imageInput.value) {
                const allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                const fileExtension = imageInput.value.split('.').pop().toLowerCase();
                if (!allowedExtensions.includes(fileExtension)) {
                    imageInput.setCustomValidity('Format gambar harus jpg, jpeg, png, gif, atau webp');
                    isValid = false;
                } else {
                    imageInput.setCustomValidity('');
                }
            }

            if (!isValid) {
                event.preventDefault();
                form.querySelector(':invalid').focus();
            }
        }

        // Add input event listeners for real-time validation
        nameInput.addEventListener('input', () => {
            nameInput.setCustomValidity(nameInput.value.trim() ? '' : 'Nama produk tidak boleh kosong');
        });
        priceInput.addEventListener('input', () => {
            priceInput.setCustomValidity(priceInput.value && parseFloat(priceInput.value) >= 0 ? '' : 'Harga harus berupa angka positif');
        });
        quantityInput.addEventListener('input', () => {
            quantityInput.setCustomValidity(quantityInput.value && parseInt(quantityInput.value) >= 0 ? '' : 'Stok harus berupa angka positif');
        });
        categorySelect.addEventListener('change', () => {
            categorySelect.setCustomValidity(categorySelect.value ? '' : 'Kategori harus dipilih');
        });
        imageInput.addEventListener('change', () => {
            if (imageInput.value) {
                const allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                const fileExtension = imageInput.value.split('.').pop().toLowerCase();
                imageInput.setCustomValidity(allowedExtensions.includes(fileExtension) ? '' : 'Format gambar harus jpg, jpeg, png, gif, atau webp');
            } else {
                imageInput.setCustomValidity('');
            }
        });

        form.addEventListener('submit', validateForm);
    </script>
</body>
</html>