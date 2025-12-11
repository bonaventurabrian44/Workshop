<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FurnitureApik | Admin Produk</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
    body {
        font-family: "NotoIKEA", "Verdana", sans-serif;
        background: #fafafa;
        margin: 0;
        padding: 20px;
    }

    .admin-container {
        max-width: 1100px;
        margin: 0 auto;
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f1f1f1;
        padding: 15px 25px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    /* BUTTONS */
    .btn-primary {
        background: #3aaaf9;
        padding: 10px 16px;
        border-radius: 6px;
        border: none;
        color: white;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-secondary {
        background: #fa1a1aff;
        padding: 10px 16px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        color: white;
        font-weight: bold;
    }

    /* TABEL */
    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid #e0e0e0;
        padding: 12px;
        text-align: center;
        vertical-align: middle;
    }

    /* GAMBAR TABEL */
    img.thumb {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 6px;
    }

    img.thumb-small {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 6px;
    }

    /* POPUP */
    .popup {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        justify-content: center;
        align-items: center;
        padding: 15px;
        z-index: 2000; /* tinggi agar muncul di atas */
    }

    .popup-content {
        background: white;
        padding: 25px 30px;
        width: 420px;
        border-radius: 10px;
        max-height: 95vh;
        overflow-y: auto;
        animation: fadeIn .25s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.9); }
        to   { opacity: 1; transform: scale(1); }
    }

    input, textarea {
        margin-bottom: 14px;
        border-radius: 6px;
        border: 1px solid #ddd;
        padding: 10px 12px;
        width: 100%;
    }

    input[type="file"] {
        background: #f7f7f7;
        padding: 8px;
    }

    /* EDIT GAMBAR BOX */
    .img-box {
        position: relative;
        display: inline-block;
    }

    .thumb-edit {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border-radius: 6px;
    }

    .delete-img {
        position: absolute;
        top: -6px;
        right: -6px;
        background: red;
        color: white;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: none;
        cursor: pointer;
        font-size: 18px;
        line-height: 18px;
    }
</style>

</head>
<body>

<div class="admin-container">

    <div class="admin-header">
        <h2>Panel Admin - FurnitureApik</h2>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn-secondary">Logout</button>
        </form>
    </div>

    <h2>Daftar Produk</h2>

    <div style="text-align:right; margin-bottom:20px;">
        <button id="addProductBtn" class="btn-primary">+ Tambah Produk</button>
    </div>

    <table class="product-table">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Kayu</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($produk as $p)
        <tr>
            <td>
                <img src="{{ asset($p->gambar) }}" class="thumb" width="80">

                @if($p->images)
                    <div style="margin-top:5px; display:flex; gap:5px;">
                        @foreach($p->images as $img)
                            <img src="{{ asset($img->image_path) }}" width="50"
                                style="height:50px;border-radius:5px;object-fit:cover;">
                        @endforeach
                    </div>
                @endif
            </td>

            <td>{{ $p->nama_produk }}</td>
            <td>
                @foreach ($p->categories as $cat)
                    <span style="display:inline-block; background:#eee; padding:3px 6px; border-radius:4px; margin:2px;">
                        {{ $cat->nama }}
                    </span>
                @endforeach
            </td>

            <td>Rp{{ number_format($p->harga,0,',','.') }}</td>
            <td>{{ $p->jenis_kayu }}</td>
            <td>{{ $p->deskripsi }}</td>

            <td>
                <button class="btn-primary"
                    onclick='editProduct(@json($p), @json($p->images), @json($p->categories))'>
                    Edit
                </button>

                <form method="POST" action="{{ route('produk.delete', $p->id_produk) }}" style="margin-top:6px;">
                    @csrf
                    @method('DELETE')
                    <button class="btn-secondary">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>

</div>

<!-- POPUP ADD/EDIT -->
<div class="popup" id="productPopup">
    <div class="popup-content">

        <h3 id="popupTitle">Tambah Produk</h3>

        <form id="productForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="methodField"></div>

            <!-- Gambar yang dihapus (edit mode) -->
            <input type="hidden" name="deleted_images" id="deletedImagesInput">

            <!-- GAMBAR LAMA -->
            <div id="existingImages"
                style="margin-bottom:10px; display:flex; gap:10px; flex-wrap:wrap;">
            </div>

            <!-- UPLOAD GAMBAR BARU -->
            <input type="file"
                id="productImage"
                name="images[]"
                accept="image/*"
                multiple
                style="margin-bottom: 15px;">

            <div id="previewContainer"
                style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:15px;">
            </div>

            <!-- INPUT -->
            <input type="text"
                name="nama_produk"
                id="productName"
                placeholder="Nama Produk"
                required>

            <div id="kategori-wrapper">

                <div class="kategori-group" style="display:flex; gap:10px; margin-bottom:8px;">

                    <select name="kategori[]" class="form-control kategori-dropdown">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->nama }}</option>
                        @endforeach
                    </select>

                    <button type="button" class="btn btn-success" id="addKategoriBtn">+</button>
                </div>

            </div>


            <input type="number"
                name="harga"
                id="productPrice"
                placeholder="Harga"
                required>

            <input type="text"
                name="jenis_kayu"
                id="productWood"
                placeholder="Jenis Kayu"
                required>

            <textarea name="deskripsi"
                    id="productDesc"
                    rows="4"
                    placeholder="Deskripsi produk"
                    required></textarea>

            <div style="text-align:right; margin-top:10px;">
                <button type="button" class="btn-secondary" id="cancelBtn">Batal</button>
                <button class="btn-primary">Simpan</button>
            </div>
        </form>

    </div>
</div>

<script>
    // Ambil kategori dari backend
    const categoryList = @json($categories);

    let deletedImages = [];
    const popup = document.getElementById("productPopup");
    const addBtn = document.getElementById("addProductBtn");
    const cancelBtn = document.getElementById("cancelBtn");
    const form = document.getElementById("productForm");

    /* TAMBAH */
    addBtn.onclick = () => {
        form.reset();
        deletedImages = [];
        document.getElementById("methodField").innerHTML = "";
        document.getElementById("existingImages").innerHTML = "";
        document.getElementById("previewContainer").innerHTML = "";
        document.getElementById("popupTitle").innerText = "Tambah Produk";

        form.action = "{{ route('produk.store') }}";

        popup.style.display = "flex";
    };

    cancelBtn.onclick = () => popup.style.display = "none";

    /* PREVIEW GAMBAR */
    document.getElementById("productImage").addEventListener("change", e => {
        let c = document.getElementById("previewContainer");
        c.innerHTML = "";
        [...e.target.files].forEach(f => {
            let img = document.createElement("img");
            img.src = URL.createObjectURL(f);
            img.width = 90;
            img.height = 90;
            img.style.objectFit = "cover";
            c.appendChild(img);
        });
    });

    /* EDIT */
    function editProduct(product, images, selectedCategories) {
        popup.style.display = "flex";
        deletedImages = [];

        document.getElementById("popupTitle").innerText = "Edit Produk";
        form.action = "/admin/produk/update/" + product.id_produk;

        document.getElementById("methodField").innerHTML = `
            <input type="hidden" name="_method" value="PUT">
        `;

        document.getElementById("productName").value = product.nama_produk;
        document.getElementById("productPrice").value = product.harga;
        document.getElementById("productWood").value = product.jenis_kayu;
        document.getElementById("productDesc").value = product.deskripsi;


        // === SET KATEGORI TERPILIH ===

        // 1. Bersihkan semua field kategori
        let wrapper = document.getElementById("kategori-wrapper");
        wrapper.innerHTML = "";

        // 2. Loop kategori yang sudah dipilih → buat dropdown terisi
        selectedCategories.forEach(cat => {
            let field = document.createElement("div");
            field.classList.add("kategori-group");
            field.style.display = "flex";
            field.style.gap = "10px";
            field.style.marginBottom = "8px";

            let options = "";
            categoryList.forEach(c => {
                options += `<option value="${c.id}" ${c.id == cat.id ? "selected" : ""}>${c.nama}</option>`;
            });

            field.innerHTML = `
                <select name="kategori[]" class="form-control kategori-dropdown">
                    ${options}
                </select>

                <button type="button" class="btn btn-danger removeKategoriBtn">−</button>
            `;

            wrapper.appendChild(field);
        });

        // 3. Tambahkan field kosong terakhir agar user bisa tambah kategori
        let emptyField = document.createElement("div");
        emptyField.classList.add("kategori-group");
        emptyField.style.display = "flex";
        emptyField.style.gap = "10px";
        emptyField.style.marginBottom = "8px";

        let emptyOptions = `<option value="">-- Pilih Kategori --</option>`;
        categoryList.forEach(cat => {
            emptyOptions += `<option value="${cat.id}">${cat.nama}</option>`;
        });

        emptyField.innerHTML = `
            <select name="kategori[]" class="form-control kategori-dropdown">
                ${emptyOptions}
            </select>

            <button type="button" class="btn btn-success" id="addKategoriBtn">+</button>
        `;

        wrapper.appendChild(emptyField);

        let exist = document.getElementById("existingImages");
        exist.innerHTML = "";

        /* GAMBAR UTAMA */
        exist.innerHTML += `
            <div class="img-box">
                <img src="${product.gambar}" class="thumb-edit">
            </div>
        `;

        /* GAMBAR TAMBAHAN */
        images.forEach(img => {
            exist.innerHTML += `
                <div class="img-box" id="img-${img.id}">
                    <img src="${img.image_path}" class="thumb-edit">
                    <button type="button" class="delete-img" onclick="removeExistingImage(${img.id})">−</button>
                </div>
            `;
        });
    }

    /* HAPUS GAMBAR (TIDAK LANGSUNG DELETE DB) */
    function removeExistingImage(id) {
        if (!confirm("Hapus gambar ini?")) return;
        deletedImages.push(id);
        document.getElementById(`img-${id}`)?.remove();
    }

    /* KIRIM DATA */
    form.addEventListener("submit", () => {
        document.getElementById("deletedImagesInput").value = JSON.stringify(deletedImages);
    });

    document.getElementById("addKategoriBtn").addEventListener("click", function () {

        let wrapper = document.getElementById("kategori-wrapper");

        let newField = document.createElement("div");
        newField.classList.add("kategori-group");
        newField.style.display = "flex";
        newField.style.gap = "10px";
        newField.style.marginBottom = "8px";

        // Buat dropdown baru kecil dari database
        let options = `<option value="">-- Pilih Kategori --</option>`;
        categoryList.forEach(cat => {
            options += `<option value="${cat.id}">${cat.nama}</option>`;
        });

        newField.innerHTML = `
            <select name="kategori[]" class="form-control kategori-dropdown">
                ${options}
            </select>

            <button type="button" class="btn btn-danger removeKategoriBtn">−</button>
        `;

        wrapper.appendChild(newField);
    });

    // Hapus kategori
    document.addEventListener("click", function(e){
        if (e.target.classList.contains("removeKategoriBtn")) {
            e.target.parentElement.remove();
        }
    });
</script>

</body>
</html>
