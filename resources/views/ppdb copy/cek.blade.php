@if(!$ppdb)
    <h1>Kode tidak ditemukan.</h1>
@else
    <h1>Status Pendaftaran:</h1>
    <p><strong>{{ $ppdb->nama_lengkap }}</strong></p>
    <p>Status: <strong>{{ strtoupper($ppdb->status) }}</strong></p>
@endif
