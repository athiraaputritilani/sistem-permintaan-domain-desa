
@if(session('pengajuan_terkirim'))

<div id="modalPengajuanTerkirim"
     style="
        position:fixed;
        inset:0;
        z-index:99999;
        display:flex;
        align-items:center;
        justify-content:center;
        padding:20px;
        background:rgba(35,40,52,.72);
     ">

    <div style="
        width:100%;
        max-width:380px;
        padding:28px;
        background:#fff;
        border-radius:16px;
        text-align:center;
        box-shadow:0 15px 45px rgba(0,0,0,.15);
    ">

        <div style="
            width:48px;
            height:48px;
            margin:0 auto 14px;
            border-radius:50%;
            background:#dff5ed;
            color:#087f69;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:24px;
            font-weight:700;
        ">
            ✓
        </div>

        <h3 style="
            font-size:15px;
            color:#20243a;
            margin-bottom:9px;
        ">
            Permohonan Terkirim
        </h3>

        <p style="
            color:#8992a5;
            font-size:11px;
            line-height:1.8;
            margin-bottom:20px;
        ">
            Permohonan domain Anda berhasil dikirim
            dan sedang menunggu verifikasi dari petugas
            Diskominfo.
        </p>

        <div style="
            display:flex;
            justify-content:center;
            gap:9px;
        ">

            <a href="{{ route('operator.status') }}"
               style="
                   padding:10px 17px;
                   background:#5945e8;
                   color:white;
                   text-decoration:none;
                   border-radius:8px;
                   font-size:10px;
                   font-weight:600;
               ">
                Lihat Status
            </a>

            <button type="button"
                    onclick="document.getElementById('modalPengajuanTerkirim').remove()"
                    style="
                        padding:10px 17px;
                        background:white;
                        color:#687187;
                        border:1px solid #e5e7ef;
                        border-radius:8px;
                        font-size:10px;
                        font-weight:600;
                        cursor:pointer;
                    ">
                Tutup
            </button>

        </div>

    </div>
</div>

@endif
