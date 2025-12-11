<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Pengguna</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css"
        integrity="sha512-NhSC1YmyruXifcj/KFRWoC561YpHpc5Jtzgvbuzx5VozKpWvQ+4nXhPdFgmx8xqexRcpAglTj9sIBWINXa8x5w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- font awesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css"
        integrity="sha512-YWzhKL2whUzgiheMoBFwW8CKV4qpHQAEuvilg9FAn5VJUDwKZZxkJNuGM4XkWuk94WCrrwslk8yWNGmY1EduTA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- custom utilities css -->
    <link rel="stylesheet" href="{{ asset('css/utilities.css') }}">
    <!-- custom main css -->
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
            /* menjaga footer di bawah */
            padding-top: 100px;
        }
    .btn-edit {
        background: transparent;
        color: #ee4d2d;
        border: 1px solid #ee4d2d;
        padding: 8px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: .15s ease;
        display: inline-block;
        margin-top: 10px;
    }

    .btn-edit:hover {
        background: #ee4d2d;
        color: #fff;
    }

    .btn-delete {
        background: transparent;
        color: #ee4d2d;
        border: 1px solid #ee4d2d;
        padding: 8px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: .15s ease;
        display: inline-block;
        margin-top: 10px;
    }

    .btn-delete:hover {
        background: #ee4d2d;
        color: #fff;
    }
    
    .address-summary {
        margin-top: 10px;
    }

    /* ====== HEADER PROFIL ====== */
    .profile-header {
    background-color: #222;
    color: white;
    padding: 30px 40px;
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
    position: relative;
    }

    .profile-info {
    display: flex;
    align-items: center;
    gap: 15px;
    position: relative;
    }

    .avatar {
    width: 70px;
    height: 70px;
    background-color: #3aaaf9;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: 600;
    color: white;
    }

    .profile-details h2 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    }

    .profile-details p {
    margin: 2px 0;
    color: #ccc;
    font-size: 14px;
    }

    .edit-icon {
    position: absolute;
    right: 0;
    color: white;
    font-size: 18px;
    cursor: pointer;
    }

    /* ====== WRAPPER UTAMA ====== */
    .account-wrapper {
    display: flex;
    flex-wrap: wrap;
    padding: 40px 40px;
    background-color: #fff;
    box-shadow: 0 -4px 25px rgba(0, 0, 0, 0.15);
    min-height: 400px;
    gap: 10px;
    }

    /* ====== MENU SAMPING ====== */
    .account-container {
    width: 280px;
    background: #fff;
    border-radius: 20px;
    padding: 20px;
    /* Bayangan lebih lembut dan dalam */
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    display: flex;
    flex-direction: column;
    height: fit-content;
    transition: box-shadow 0.3s ease;
    }

    .account-container:hover {
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.18);
    }

    /* ====== KONTEN KANAN ====== */
    .account-content {
    flex: 1;
    background: #fff;
    border-radius: 20px;
    padding: 25px 30px;
    /* Bayangan lembut tapi menyatu */
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.12);
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    transition: box-shadow 0.3s ease;
    }
    .account-content:hover {
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.16);
    }

    /* ====== MENU ITEM ====== */
    .menu-item {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 12px 18px;
    border-radius: 14px;
    border: 1px solid #000;
    background-color: #fff;
    margin-bottom: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    text-align: center;
    }

    .menu-item:hover {
    background-color: #f8f8f8;
    }

    .menu-item.active {
    background: #3aaaf9;
    color: #fff;
    border-color: #3aaaf9;
    }

    .menu-item.active .menu-icon {
    background: #fff;
    color: #3aaaf9;
    }

    .menu-left {
    display: flex;
    align-items: center;
    gap: 10px;
    }

    .menu-icon {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background-color: #fff4eb;
    color: #3aaaf9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    }

    .menu-text {
    font-size: 15px;
    font-weight: 500;
    color: #333;
    }

    .arrow {
    color: #999;
    }

    /* ====== KONTEN DALAM BAGIAN KANAN ====== */
    .transaction-list {
    list-style: none;
    padding: 0;
    }

    .transaction-list li {
    padding: 8px 0;
    border-bottom: 1px solid #eee;
    }

    .password-form {
    display: flex;
    flex-direction: column;
    gap: 10px;
    }

    .password-form input {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    }

    .btn-save {
    background: #3aaaf9;
    color: #fff;
    padding: 10px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    margin-top: 5px;
    }

    .btn-save:hover {
    background: #0073e6;
    }

    .address-box {
    background: #f5f6fa;
    padding: 15px;
    border-radius: 10px;
    margin-top: 10px;
    }

    /* ====== RESPONSIVE ====== */
    @media (max-width: 768px) {
    .account-wrapper {
        flex-direction: column;
        padding: 20px;
    }

    .account-container,
    .account-content {
        width: 100%;
        margin-top: 20px;
    }
    }

    /* ===== POPUP EDIT ALAMAT ===== */
    .popup {
    display: none;
    position: fixed;
    z-index: 999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    justify-content: center;
    align-items: center;
    }

    .popup-content {
    background: #fff;
    padding: 25px 30px;
    border-radius: 16px;
    width: 90%;
    max-width: 400px;
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.25);
    animation: fadeIn 0.3s ease;
    }

    .popup-content h3 {
    margin-top: 0;
    margin-bottom: 15px;
    font-size: 18px;
    text-align: center;
    }

    .popup-content label {
    font-size: 14px;
    font-weight: 500;
    margin-top: 8px;
    display: block;
    }

    .popup-content input,
    .popup-content textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    margin-bottom: 10px;
    }

    .close-btn {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 22px;
    cursor: pointer;
    color: #999;
    }

    @keyframes fadeIn {
    from {opacity: 0; transform: translateY(-10px);}
    to {opacity: 1; transform: translateY(0);}
    }

        /* Popup edit alamat */
        .popup-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 1000;
        }
        .popup-box {
        background: #fff;
        padding: 25px 30px;
        border-radius: 15px;
        width: 350px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.2);
        position: relative;
        }
        .popup-box h3 {
        margin-top: 0;
        text-align: center;
        margin-bottom: 15px;
        }
        .popup-box label {
        font-weight: 500;
        display: block;
        margin-top: 10px;
        }
        .popup-box input {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-top: 5px;
        }
        .popup-buttons {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
        }
        .btn-cancel, .btn-save {
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        }
        .btn-cancel {
        background: #ccc;
        }
        .btn-save {
        background: #3aaaf9;
        color: #fff;
        }
        .address-box {
        background: #f9f9f9;
        padding: 15px;
        border-radius: 12px;
        margin: 15px 0;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        position: relative;
        }
        .edit-address-btn {
        position: absolute;
        top: 10px;
        right: 15px;
        background: none;
        border: none;
        color: #131615;
        cursor: pointer;
        font-size: 16px;
        transition: color 0.2s;
        }
        .edit-address-btn:hover {
        color: #005c46;
        }

/* From Uiverse.io + disesuaikan dengan logout-btn milikmu */
.logout-btn {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  margin-left: auto;
  width: 45px;
  height: 45px;
  border: none;
  border-radius: 50%;
  cursor: pointer;
  position: relative;
  overflow: hidden;
  transition-duration: .3s;
  box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.199);
  background-color: rgb(255, 65, 65);
}

/* icon */
.logout-btn .sign {
  width: 100%;
  transition-duration: .3s;
  display: flex;
  align-items: center;
  justify-content: center;
}

.logout-btn .sign svg {
  width: 17px;
}

.logout-btn .sign svg path {
  fill: white;
}

/* text */
.logout-btn .text {
  position: absolute;
  right: 0%;
  width: 0%;
  opacity: 0;
  color: white;
  font-size: 1.2em;
  font-weight: 600;
  transition-duration: .3s;
}

/* hover expand */
.logout-btn:hover {
  width: 125px;
  border-radius: 40px;
}

.logout-btn:hover .sign {
  width: 30%;
  padding-left: 20px;
}

.logout-btn:hover .text {
  opacity: 1;
  width: 70%;
  padding-right: 10px;
}

/* click effect */
.logout-btn:active {
  transform: translate(2px, 2px);
}


/* Hapus box putih yang ada di header */
.profile-header .logout-btn {
    background: #ff4d4d !important;
    box-shadow: none !important;
}

        .btn-add-address{
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px;
            background: #fafafa;
            border-radius: 12px;
            margin-bottom: 10px;
            border: 1px solid #e4e4e4;
            cursor: pointer;
        }

        .btn-add-address:hover {background: #f1f1f1;}

/* Background modal */
.modal-address {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.45);
    backdrop-filter: blur(2px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

/* Isi modal */
.modal-content-address {
    width: 90%;
    max-width: 450px;
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    animation: popupShopee 0.25s ease;
}

@keyframes popupShopee {
    from {
        opacity: 0;
        transform: scale(0.8);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 15px;
}

.btn-cancel {
    padding: 8px 15px;
    border: 1px solid #aaa;
    background: #fff;
    border-radius: 6px;
    cursor: pointer;
}

.btn-save {
    padding: 8px 15px;
    background: #ee4d2d;
    border: none;
    color: #fff;
    border-radius: 6px;
    cursor: pointer;
}
/* BACKDROP */
.modal-address {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.45);
    display: none;
    overflow-y: auto;   
    padding: 40px 0;       
    z-index: 2000;
}

/* KOTAK POPUP */
.modal-content-address {
    background: #fff;
    width: 95%;
    max-width: 420px;
    padding: 20px;
    border-radius: 12px;
    margin: auto;          
    animation: popupSlide .3s ease;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    max-height: 90vh;     
    overflow-y: auto;    
}


/* ANIMASI SLIDE */
@keyframes popupSlide {
    from { transform: translateY(40px); opacity: 0; }
    to   { transform: translateY(0); opacity: 1; }
}

/* LABEL */
.modal-content-address label {
    font-weight: 600;
    margin-top: 12px;
    display: block;
}

/* INPUT & SELECT */
.modal-content-address input,
.modal-content-address select {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
}

/* TOMBOL */
.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}

.btn-cancel {
    padding: 10px 14px;
    background: #bbb;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.btn-save {
    padding: 10px 14px;
    background: #ff5722;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.btn-save:hover {
    background: #e64a19;
}

</style>

</head>

<body>
    @include('partials.navbar')
<main> 
    <!-- ==== PROFILE HEADER ==== -->
    <div class="profile-header">
        <div class="profile-info">

            <!-- Avatar -->
            <div class="avatar" id="avatar">
                {{ strtoupper(Auth::user()->fullname[0]) }}
            </div>

            <!-- Data user -->
            <div class="profile-details">
                <h2 id="name">{{ Auth::user()->fullname }}</h2>
                <p id="username">{{ Auth::user()->username }}</p>
                <p id="email">{{ Auth::user()->email }}</p>
            </div>

            <button class="logout-btn Btn" onclick="document.getElementById('logoutForm').submit()">
                <div class="sign">
                    <svg viewBox="0 0 512 512">
                        <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"></path>
                    </svg>
                </div>
                <div class="text">Logout</div>
            </button>

        </div>
    </div>

    <!-- ==== MENU KIRI ==== -->
    <div class="account-wrapper">
        <div class="account-container">

            <div class="menu-item" data-content="info">
                <div class="menu-left">
                    <div class="menu-text">Alamat Pengiriman</div>
                </div>
            </div>

            <!-- Hanya tampil jika user BUKAN pengguna Google -->
            @if (!Auth::user()->google_id)
                <div class="menu-item" data-content="ubahsandi">
                    <div class="menu-left">
                        <div class="menu-text">Ubah Password</div>
                    </div>
                </div>
            @endif

            <div class="menu-item" data-content="transaksi">
                <div class="menu-left">
                    <div class="menu-text">Transaksi</div>
                </div>
            </div>

            <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form> 
        </div>

        <!-- ==== KONTEN KANAN ==== -->
        <div class="account-content" id="account-content">
            <h3>Selamat Datang di Akun Anda</h3>
            <p>Pilih menu untuk melihat detail akun Anda.</p>
        </div>

    </div>
    
    <!-- ==== JAVASCRIPT DINAMIS ==== -->
    <script>

        const menuItems = document.querySelectorAll(".menu-item[data-content]");
        const contentArea = document.getElementById("account-content");

        const user = {
            fullname: @json(Auth::user()->fullname),
            username: @json(Auth::user()->username),
            email: @json(Auth::user()->email),
            isGoogle: @json(Auth::user()->google_id !== null)  // TRUE jika user Google
        };

        menuItems.forEach(item => {
            item.addEventListener("click", () => {
                menuItems.forEach(m => m.classList.remove("active"));
                item.classList.add("active");

                const type = item.dataset.content;

                if (type === "info") {
                    fetch("{{ route('user.address.list') }}")
                        .then(res => res.text())
                        .then(html => {
                        contentArea.innerHTML = `
                            <h3>Alamat Pengiriman</h3>

        <button class="btn-add-address" 
                onclick="openAddressModal()" 
                style="background:#ffecec;border:1px dashed #ff6b6b;">
            + Tambah Alamat Baru
        </button>

                            <div id="addressList">
                                ${html}
                            </div>

                            <!-- Modal -->
                            <div class="modal-address" id="modalAddress">
                                <div class="modal-content-address">

                                    <h3>Tambah Alamat Baru</h3>

                                    <label>Label Alamat</label>
                                    <input type="text" id="label_alamat" placeholder="Rumah/Kos/Kantor">

                                    <label>Provinsi</label>
                                    <select id="provinsi"></select>

                                    <label>Kabupaten / Kota</label>
                                    <select id="kabupaten"></select>

                                    <label>Kecamatan</label>
                                    <select id="kecamatan"></select>

                                    <label>Kelurahan</label>
                                    <select id="kelurahan"></select>

                                    <label>Kode Pos</label>
                                    <input type="text" id="kode_pos">

                                    <label>Alamat Lengkap</label>
                                    <input type="text" id="alamat" placeholder="Nama jalan, RT/RW, patokan">

                                    <label>Nama Penerima</label>
                                    <input type="text" id="nama">

                                    <label>No Handphone</label>
                                    <input type="text" id="nohp">

                                    <div class="modal-actions">
                                        <button class="btn-cancel" onclick="closeAddressModal()">Batal</button>
                                        <button class="btn-save" onclick="submitAddress()">Simpan</button>
                                    </div>

                                </div>
                            </div>
                        `;
                    });
                }
                // ==== UBAH PASSWORD (diblokir jika akun Google) ====
                else if (type === "ubahsandi") {

                    if (user.isGoogle) {
                        contentArea.innerHTML = `
                            <h3>Tidak Dapat Mengubah Password</h3>
                            <p>Akun Anda terhubung dengan Google, sehingga password tidak dikelola oleh sistem ini.</p>
                            <p>Untuk mengganti password, silakan buka <strong>Google Account → Security → Password</strong>.</p>
                        `;
                        return;
                    }

                    contentArea.innerHTML = `
                        <h3>Ubah Password</h3>

                        <form method="POST" action="{{ route('user.changePassword') }}" class="password-form">
                            @csrf

                            <label>Password Lama</label>
                            <input type="password" name="old_password" required>

                            <label>Password Baru</label>
                            <input type="password" name="new_password" required>

                            <label>Konfirmasi Password Baru</label>
                            <input type="password" name="new_password_confirmation" required>

                            <button type="submit" class="btn-save">Simpan Perubahan</button>
                        </form>
                    `;
                }
                  // ==== TRANSAKSI (tambah bagian ini) ====
        else if (type === "transaksi") {

            contentArea.innerHTML = `
                <h3>Daftar Transaksi</h3>

                <div class="invoice-box" style="
                    padding:15px;border:1px solid #ddd;border-radius:12px;margin-top:10px;
                ">
                    <h4>Invoice #INV-001234</h4>
                    <p><strong>Tanggal:</strong> 10 Desember 2025</p>
                    <p><strong>Status:</strong> Sedang dikirim</p>

                    <hr>

                    <p><strong>Produk:</strong> Kursi Kayu Minimalis</p>
                    <p><strong>Total:</strong> Rp 750.000</p>

                    <hr>

                    <h4>Lacak Pesanan</h4>
                    <p><strong>Nomor Resi:</strong> JP123456789ID</p>

                    <button style="
                        padding:8px 15px;border:none;background:#3aaaf9;color:#fff;
                        border-radius:8px;cursor:pointer;margin-top:8px;
                    " onclick="trackOrder()">Lacak Sekarang</button>
                </div>
            `;
        }
            });
        });


        function toggleAddress() {
            const form = document.getElementById("addressForm");
            form.style.display = form.style.display === "none" ? "block" : "none";
        }

        function closeAddressModal() {
            document.getElementById("modalAddress").style.display = "none";
        }

        let savedAddress = {};

        function loadAddressList() {
            fetch("{{ route('user.address.list') }}")
                .then(res => res.text())
                .then(html => {
                    document.getElementById("addressList").innerHTML = html;
                });
        }

        function editAddress(id) {

            editingAddressId = id; // <==== FIX PENTING

            fetch(`/user/address/get/${id}`)
                .then(r => r.json())
                .then(address => {

                    document.getElementById("modalAddress").style.display = "flex";

                    document.getElementById("label_alamat").value = address.label;
                    document.getElementById("kode_pos").value = address.kode_pos;
                    document.getElementById("alamat").value = address.alamat_lengkap;
                    document.getElementById("nama").value = address.nama_penerima;
                    document.getElementById("nohp").value = address.no_hp;

                    loadProvinsi(() => {
                        document.getElementById("provinsi").value = address.provinsi_id;

                        loadKabupaten(address.provinsi_id, () => {
                            document.getElementById("kabupaten").value = address.kabupaten_id;

                            loadKecamatan(address.kabupaten_id, () => {
                                document.getElementById("kecamatan").value = address.kecamatan_id;

                                loadKelurahan(address.kecamatan_id, () => {
                                    document.getElementById("kelurahan").value = address.kelurahan_id;
                                });
                            });
                        });
                    });
                });
        }

        function submitAddress() {
            if (editingAddressId) {
                updateAddress(editingAddressId);
            } else {
                saveAddress();
            }
        }



        function updateAddress(id) {

            let data = {
                label: document.getElementById("label_alamat").value,

                provinsi_id: document.getElementById("provinsi").value,
                provinsi_name: document.querySelector("#provinsi option:checked").textContent,

                kabupaten_id: document.getElementById("kabupaten").value,
                kabupaten_name: document.querySelector("#kabupaten option:checked").textContent,

                kecamatan_id: document.getElementById("kecamatan").value,
                kecamatan_name: document.querySelector("#kecamatan option:checked").textContent,

                kelurahan_id: document.getElementById("kelurahan").value,
                kelurahan_name: document.querySelector("#kelurahan option:checked").textContent,

                kode_pos: document.getElementById("kode_pos").value,
                alamat_lengkap: document.getElementById("alamat").value,
                nama_penerima: document.getElementById("nama").value,
                no_hp: document.getElementById("nohp").value,

                _token: "{{ csrf_token() }}"
            };


            fetch(`/user/address/update/${id}`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(res => {
                if (!res.success) return alert("Gagal mengedit alamat!");

                closeAddressModal();

                // perbarui text pada dropdown / card
                loadAddressList();

            });
        }




        function saveAddress() {
            let data = {
                label: document.getElementById("label_alamat").value,
                provinsi_id: document.getElementById("provinsi").value,
                provinsi_name: document.querySelector("#provinsi option:checked").textContent,

                kabupaten_id: document.getElementById("kabupaten").value,
                kabupaten_name: document.querySelector("#kabupaten option:checked").textContent,

                kecamatan_id: document.getElementById("kecamatan").value,
                kecamatan_name: document.querySelector("#kecamatan option:checked").textContent,

                kelurahan_id: document.getElementById("kelurahan").value,
                kelurahan_name: document.querySelector("#kelurahan option:checked").textContent,

                kode_pos: document.getElementById("kode_pos").value,
                alamat_lengkap: document.getElementById("alamat").value,
                nama_penerima: document.getElementById("nama").value,
                no_hp: document.getElementById("nohp").value,

                _token: "{{ csrf_token() }}"
            };

            fetch("{{ route('user.address.save') }}", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    closeAddressModal();
                    loadAddressList();   // <===== UPDATE UI TANPA REFRESH
                } else {
                    alert("Gagal menyimpan alamat");
                }
            });
        }

        function deleteAddress(id) {
            if (!confirm("Hapus alamat ini?")) return;

            fetch(`/user/address/delete/${id}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    loadAddressList();
                } else {
                    alert("Gagal menghapus alamat");
                }
            });
        }

    </script>

    <script>
        function loadProvinsi(callback) {
            fetch("https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json")
                .then(r => r.json())
                .then(data => {
                    let prov = document.getElementById("provinsi");
                    prov.innerHTML = "<option value=''>Pilih Provinsi</option>";
                    data.forEach(p => prov.innerHTML += `<option value="${p.id}">${p.name}</option>`);
                    if (callback) callback();
                });
        }

        function loadKabupaten(provID, callback) {
            fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provID}.json`)
                .then(r => r.json())
                .then(data => {
                    let kab = document.getElementById("kabupaten");
                    kab.innerHTML = "<option value=''>Pilih Kabupaten</option>";
                    data.forEach(k => kab.innerHTML += `<option value="${k.id}">${k.name}</option>`);
                    if (callback) callback();
                });
        }

        function loadKecamatan(kabID, callback) {
            fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${kabID}.json`)
                .then(r => r.json())
                .then(data => {
                    let kec = document.getElementById("kecamatan");
                    kec.innerHTML = "<option value=''>Pilih Kecamatan</option>";
                    data.forEach(c => kec.innerHTML += `<option value="${c.id}">${c.name}</option>`);
                    if (callback) callback();
                });
        }

        function loadKelurahan(kecID, callback) {
            fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/villages/${kecID}.json`)
                .then(r => r.json())
                .then(data => {
                    let kel = document.getElementById("kelurahan");
                    kel.innerHTML = "<option value=''>Pilih Kelurahan</option>";
                    data.forEach(v => kel.innerHTML += `<option value="${v.id}">${v.name}</option>`);
                    if (callback) callback();
                });
        }

    </script>

    <script>
        function initWilayahSelect() {
            // Fetch Provinsi
            fetch("https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json")
                .then(res => res.json())
                .then(data => {
                    let provinsi = document.getElementById("provinsi");
                    if (!provinsi) return;
                    provinsi.innerHTML = "<option value=''>Pilih Provinsi</option>";
                    data.forEach(p => {
                        provinsi.innerHTML += `<option value="${p.id}">${p.name}</option>`;
                    });
                });

            // Provinsi → Kabupaten
            document.addEventListener("change", function (e) {
                if (e.target.id === "provinsi") {
                    let provID = e.target.value;

                    fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provID}.json`)
                        .then(res => res.json())
                        .then(data => {
                            let kab = document.getElementById("kabupaten");
                            kab.innerHTML = "<option value=''>Pilih Kabupaten/Kota</option>";
                            data.forEach(k => {
                                kab.innerHTML += `<option value="${k.id}">${k.name}</option>`;
                            });
                        });
                }
            });

            // Kabupaten → Kecamatan
            document.addEventListener("change", function (e) {
                if (e.target.id === "kabupaten") {
                    let kabID = e.target.value;

                    fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${kabID}.json`)
                        .then(res => res.json())
                        .then(data => {
                            let kec = document.getElementById("kecamatan");
                            kec.innerHTML = "<option value=''>Pilih Kecamatan</option>";
                            data.forEach(c => {
                                kec.innerHTML += `<option value="${c.id}">${c.name}</option>`;
                            });
                        });
                }
            });

            // Kecamatan → Kelurahan
            document.addEventListener("change", function (e) {
                if (e.target.id === "kecamatan") {
                    let kecID = e.target.value;

                    fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/villages/${kecID}.json`)
                        .then(res => res.json())
                        .then(data => {
                            let kel = document.getElementById("kelurahan");
                            kel.innerHTML = "<option value=''>Pilih Kelurahan</option>";
                            data.forEach(d => {
                                kel.innerHTML += `<option value="${d.id}">${d.name}</option>`;
                            });
                        });
                }
            });
        }

        let editingAddressId = null;   // global di atas semua fungsi

        function resetAddressForm() {
            document.getElementById("label_alamat").value = "";
            document.getElementById("alamat").value = "";
            document.getElementById("nama").value = "";
            document.getElementById("nohp").value = "";
            document.getElementById("kode_pos").value = "";

            // Reset dropdown wilayah
            document.getElementById("provinsi").innerHTML = "<option value=''>Pilih Provinsi</option>";
            document.getElementById("kabupaten").innerHTML = "<option value=''>Pilih Kabupaten</option>";
            document.getElementById("kecamatan").innerHTML = "<option value=''>Pilih Kecamatan</option>";
            document.getElementById("kelurahan").innerHTML = "<option value=''>Pilih Kelurahan</option>";

            // Load ulang provinsi
            loadProvinsi();
        }


        function openAddressModal(addressId = null) {

            if (!addressId) {
                // MODE TAMBAH → RESET STATE
                editingAddressId = null;
                resetAddressForm();
            } else {
                // MODE EDIT → SIMPAN ID ALAMAT
                editingAddressId = addressId;

                fetch(`/user/address/get/${addressId}`)
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById("label_alamat").value = data.label;

                        loadProvinsi(() => {
                            document.getElementById("provinsi").value = data.provinsi_id;

                            loadKabupaten(data.provinsi_id, () => {
                                document.getElementById("kabupaten").value = data.kabupaten_id;

                                loadKecamatan(data.kabupaten_id, () => {
                                    document.getElementById("kecamatan").value = data.kecamatan_id;

                                    loadKelurahan(data.kecamatan_id, () => {
                                        document.getElementById("kelurahan").value = data.kelurahan_id;
                                    });
                                });
                            });
                        });

                        document.getElementById("alamat").value = data.alamat_lengkap;
                        document.getElementById("nama").value = data.nama_penerima;
                        document.getElementById("nohp").value = data.no_hp;
                        document.getElementById("kode_pos").value = data.kode_pos;
                    });
            }

            document.getElementById("modalAddress").style.display = "flex";
        }



    </script>
    </main>  
@include('partials.footer') 
</body>
</html>
