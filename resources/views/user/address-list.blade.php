@php
    $addresses = \App\Models\Address::where('user_id', Auth::id())->get();
    @endphp

    @if ($addresses->count() == 0)
        <p>Belum ada alamat.</p>
    @else
        @foreach($addresses as $address)
        <div class="address-box">
            <strong>{{ $address->label }}</strong><br>
            {{ $address->alamat_lengkap }}<br>
            {{ $address->kelurahan_name }}, {{ $address->kecamatan_name }}<br>
            {{ $address->kabupaten_name }}, {{ $address->provinsi_name }}<br>
            {{ $address->kode_pos }}
            <br><br>

            <strong>Penerima:</strong> {{ $address->nama_penerima }}<br>
            <strong>No HP:</strong> {{ $address->no_hp }}

            <div style="margin-top:10px; display:flex; gap:10px;">
                <button class="btn-edit" onclick="editAddress({{ $address->id }})">Edit</button>


                <button class="btn-delete" onclick="deleteAddress({{ $address->id }})"
                    style=" padding:8px 12px; border-radius:8px;">
                    Hapus
                </button>
            </div>
        </div>
        @endforeach
    @endif