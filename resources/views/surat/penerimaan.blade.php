@extends('surat.kertas')
@section('isi')
<h2 style="text-align:center">SURAT PENERIMAAN</h2>
<p style="text-align:center">No. {{ $lamaran->no_registrasi }}</p>
<p>Dengan ini menerangkan bahwa <b>{{ $lamaran->user->name }}</b> dinyatakan <b>DITERIMA</b> {{ $lamaran->lowongan->kategori === 'magang' ? 'sebagai peserta magang' : 'sebagai karyawan' }} pada posisi <b>{{ $lamaran->lowongan->judul }}</b> di EWF.</p>
<p>Informasi mulai masuk akan disampaikan oleh HRD. Harap membawa surat ini beserta dokumen asli.</p>
<p style="margin-top:40px">Tanggal cetak: {{ now()->format('d/m/Y') }}<br>HRD EWF<br><br><br>(....................)</p>
@endsection
