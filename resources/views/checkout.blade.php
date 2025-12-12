<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>

    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/utilities.css') }}">
    <!-- <link rel="stylesheet" href="{{ asset('css/cart.css') }}"> -->

    <style>
        html, body {height: 100%; margin: 0;}
        body {display: flex; flex-direction: column;}

        .checkout-container {
            max-width: 900px;
            margin: 100px auto 40px auto;
            margin-top: 10px;
            padding: 15px;
            flex: 1;
        }

        .shipping-box {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 0 10px rgba(0,0,0,0.06);
            margin-top: 20px;
            overflow: hidden;
        }

        .shipping-header {
            padding: 15px 18px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .shipping-header .arrow-ship {transition: .3s;}
        .shipping-header.active .arrow-ship {transform: rotate(180deg);}

        .shipping-options {
            padding: 0 15px;
            max-height: 0;
            overflow: hidden;
            transition: max-height .45s ease, padding .3s ease;
        }

        .shipping-options.show {
            max-height: 1000px;
            padding: 15px;
        }

        .ship-card {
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

        .ship-card:hover {background: #f1f1f1;}

        .box {
            background: #fff;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.06);
            margin-top: 20px;
        }

        .box h3 {
            margin-top: 5px;
        }

        .checkout-btn {
            width: 100%;
            padding: 15px;
            margin-top: 25px;
            background: #000;
            color: #fff;
            border-radius: 10px;
            font-size: 18px;
            cursor: pointer;
        }

        /* =============================== MODAL =============================== */

        .modal-address {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.45);
            display: none;
            overflow-y: auto;
            padding: 40px 0;
            z-index: 2000;
        }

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

        @keyframes popupSlide {
            from {transform: translateY(40px); opacity: 0;}
            to   {transform: translateY(0); opacity: 1;}
        }

        .modal-content-address label {
            font-weight: 600;
            margin-top: 12px;
            display: block;
        }

        .modal-content-address input,
        .modal-content-address select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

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
            border-radius: 8px;
        }

        .btn-save {
            padding: 10px 14px;
            background: #ff5722;
            color: #fff;
            border-radius: 8px;
        }

    </style>
</head>

<body>

@include('partials.navbar')

<div class="checkout-container">

    <h2>Checkout</h2>

    <!-- ========================= RINGKASAN PRODUK ========================= -->
    <div class="box">
        <h3>Ringkasan Pesanan</h3>

        @foreach ($cart->items as $item)
            <div style="margin-bottom: 10px;">
                <strong>{{ $item->product->nama_produk }}</strong><br>
                Harga: Rp {{ number_format($item->price, 0, ',', '.') }}<br>
                Qty: {{ $item->quantity }}<br>
                <strong>Subtotal: Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong>
            </div>
            <hr>
        @endforeach

        <h3>Total Barang: Rp {{ number_format($cart->items->sum(fn($i)=>$i->price * $i->quantity), 0, ',', '.') }}</h3>
    </div>


    <!-- ========================= DROPDOWN ALAMAT ========================= -->
    <div class="shipping-box">

        <div class="shipping-header" onclick="toggleAddress()">
            <span id="addressHeaderText">
                {{ $addresses->count() ? $addresses[0]->label . ' - ' . $addresses[0]->kecamatan_name : 'Pilih Alamat Pengiriman' }}
            </span>
            <span class="arrow-ship">▼</span>
        </div>

        <div class="shipping-options" id="addressOptions">

            @foreach ($addresses as $address)
                <label class="ship-card" onclick="selectAddress({{ $address->id }})">
                    <div class="ship-info">
                        <div class="ship-title">{{ $address->label }}</div>
                        <div class="ship-desc">{{ $address->kecamatan_name }}, {{ $address->kabupaten_name }}</div>
                    </div>
                </label>
            @endforeach

            <label class="ship-card" onclick="openAddressModal()"
                style="background:#ffecec;border:1px dashed #ff6b6b;">
                <div class="ship-info">
                    <div class="ship-title" style="color:#ff6b6b;">+ Tambah Alamat Baru</div>
                </div>
            </label>

        </div>
    </div>

    <!-- DETAIL ALAMAT TERPILIH -->
    <div id="addressDetail" class="box">
        @if($addresses->count())
            <strong>{{ $addresses[0]->label }}</strong><br>
            {{ $addresses[0]->alamat_lengkap }}<br>
            {{ $addresses[0]->kelurahan_name }}, {{ $addresses[0]->kecamatan_name }}<br>
            {{ $addresses[0]->kabupaten_name }}, {{ $addresses[0]->provinsi_name }}<br>
            Kode Pos: {{ $addresses[0]->kode_pos }}<br><br>
            Penerima: {{ $addresses[0]->nama_penerima }} ({{ $addresses[0]->no_hp }})
        @endif
    </div>

    <input type="hidden" id="selectedAddressId"
        value="{{ $addresses->count() ? $addresses[0]->id : '' }}">


    <button class="checkout-btn" id="btnPay">Bayar Sekarang</button>

    <!-- <script src="https://app.midtrans.com/snap/snap.js" 
    data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script> -->

    <script>
        document.getElementById("btnPay").addEventListener("click", function () {

            const addressId = document.getElementById("selectedAddressId").value;

            if (!addressId) {
                alert("Pilih alamat terlebih dahulu");
                return;
            }

            fetch("{{ route('checkout.pay') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    address_id: addressId
                })
            })
            .then(async res => {
                const text = await res.text();
                try {
                    return JSON.parse(text);
                } catch {
                    console.error("SERVER ERROR:", text);
                    throw new Error("Server error");
                }
            })
            .then(res => {
                if (!res.success) {
                    alert(res.message ?? "Gagal memproses pembayaran");
                    return;
                }

                snap.pay(res.snap_token, {
                    onSuccess: () => window.location.href = "/invoice/" + res.invoice_id,
                    onPending: () => alert("Menunggu pembayaran"),
                    onError: () => alert("Pembayaran gagal")
                });
            })
            .catch(err => {
                console.error(err);
                alert("Terjadi kesalahan server");
            });
        });
    </script>


</div>

@include('partials.footer')


<!-- MIDTRANS -->
<script
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('services.midtrans.client_key') }}">
</script>



<!-- ========================= SCRIPT ========================= -->

<script>
function toggleShipping() {
    const box = document.getElementById("shippingOptions");
    const header = document.querySelector(".shipping-header");
    box.classList.toggle("show");
    header.classList.toggle("active");
}

function toggleAddress() {
    const box = document.getElementById("addressOptions");
    const header = document.querySelectorAll(".shipping-header")[0];
    box.classList.toggle("show");
    header.classList.toggle("active");
}

function selectAddress(id) {
    fetch(`/user/address/get/${id}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById("selectedAddressId").value = id;

            document.getElementById("addressHeaderText").innerText =
                data.label + " - " + data.kecamatan_name;

            document.getElementById("addressDetail").innerHTML = `
                <strong>${data.label}</strong><br>
                ${data.alamat_lengkap}<br>
                ${data.kelurahan_name}, ${data.kecamatan_name}<br>
                ${data.kabupaten_name}, ${data.provinsi_name}<br>
                Kode Pos: ${data.kode_pos}<br><br>
                Penerima: ${data.nama_penerima} (${data.no_hp})
            `;

            toggleAddress();
        });
}
</script>


<!-- ===================== MODAL ALAMAT BARU ===================== -->

<script>
function openAddressModal() {
    resetAddressForm();
    document.getElementById("modalAddress").style.display = "flex";
}


function closeAddressModal() {
    document.getElementById("modalAddress").style.display = "none";
}

/* SIMPAN ALAMAT BARU */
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
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(res => {

        if (!res.success) return alert("Gagal menambah alamat");

        closeAddressModal();

        // Tambahkan kartu alamat baru
        let newCard = document.createElement("label");
        newCard.classList.add("ship-card");
        newCard.setAttribute("onclick", `selectAddress(${res.id})`);

        newCard.innerHTML = `
            <div class="ship-info">
                <div class="ship-title">${data.label}</div>
                <div class="ship-desc">${data.kecamatan_name}, ${data.kabupaten_name}</div>
            </div>
        `;

        document.getElementById("addressOptions")
            .insertBefore(newCard, document.getElementById("addressOptions").lastElementChild);

        selectAddress(res.id);
    });
}
</script>


<!-- ===================== MODAL HTML ===================== -->
<div class="modal-address" id="modalAddress">
    <div class="modal-content-address">

        <h3>Tambah Alamat Baru</h3>

        <label>Label Alamat</label>
        <input type="text" id="label_alamat" placeholder="Rumah/Kos/Kantor">

        <label>Provinsi</label>
        <select id="provinsi"></select>

        <label>Kabupaten</label>
        <select id="kabupaten"></select>

        <label>Kecamatan</label>
        <select id="kecamatan"></select>

        <label>Kelurahan</label>
        <select id="kelurahan"></select>

        <label>Kode Pos</label>
        <input type="text" id="kode_pos">

        <label>Alamat Lengkap</label>
        <input type="text" id="alamat" placeholder="Nama Jalan, RT/RW, patokan">

        <label>Nama Penerima</label>
        <input type="text" id="nama">

        <label>No HP</label>
        <input type="text" id="nohp">

        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeAddressModal()">Batal</button>
            <button class="btn-save" onclick="saveAddress()">Simpan</button>
        </div>

    </div>
</div>


    <script>
        // ================= LOAD PROVINSI =================
        document.addEventListener("DOMContentLoaded", function () {
            loadProvinsi();
        });

        function loadProvinsi() {
            fetch("https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json")
                .then(res => res.json())
                .then(data => {
                    let prov = document.getElementById("provinsi");
                    prov.innerHTML = "<option value=''>-- Pilih Provinsi --</option>";

                    data.forEach(p => {
                        prov.innerHTML += `<option value="${p.id}">${p.name}</option>`;
                    });
                });
        }

        // ================= LOAD KABUPATEN =================
        document.getElementById("provinsi").addEventListener("change", function () {
            let provId = this.value;

            fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provId}.json`)
                .then(res => res.json())
                .then(data => {
                    let kab = document.getElementById("kabupaten");
                    kab.innerHTML = "<option value=''>-- Pilih Kabupaten --</option>";
                    document.getElementById("kecamatan").innerHTML = "";
                    document.getElementById("kelurahan").innerHTML = "";

                    data.forEach(k => {
                        kab.innerHTML += `<option value="${k.id}">${k.name}</option>`;
                    });
                });
        });

        // ================= LOAD KECAMATAN =================
        document.getElementById("kabupaten").addEventListener("change", function () {
            let kabId = this.value;

            fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${kabId}.json`)
                .then(res => res.json())
                .then(data => {
                    let kec = document.getElementById("kecamatan");
                    kec.innerHTML = "<option value=''>-- Pilih Kecamatan --</option>";
                    document.getElementById("kelurahan").innerHTML = "";

                    data.forEach(k => {
                        kec.innerHTML += `<option value="${k.id}">${k.name}</option>`;
                    });
                });
        });

        // ================= LOAD KELURAHAN =================
        document.getElementById("kecamatan").addEventListener("change", function () {
            let kecId = this.value;

            fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/villages/${kecId}.json`)
                .then(res => res.json())
                .then(data => {
                    let kel = document.getElementById("kelurahan");
                    kel.innerHTML = "<option value=''>-- Pilih Kelurahan --</option>";

                    data.forEach(k => {
                        kel.innerHTML += `<option value="${k.id}">${k.name}</option>`;
                    });
                });
        });

        function resetAddressForm() {
            document.getElementById("label_alamat").value = "";
            document.getElementById("provinsi").innerHTML = "<option value=''>-- Pilih Provinsi --</option>";
            document.getElementById("kabupaten").innerHTML = "<option value=''>-- Pilih Kabupaten --</option>";
            document.getElementById("kecamatan").innerHTML = "<option value=''>-- Pilih Kecamatan --</option>";
            document.getElementById("kelurahan").innerHTML = "<option value=''>-- Pilih Kelurahan --</option>";

            document.getElementById("kode_pos").value = "";
            document.getElementById("alamat").value = "";
            document.getElementById("nama").value = "";
            document.getElementById("nohp").value = "";

            // load ulang provinsi
            loadProvinsi();
}
    </script>

</body>
</html>
