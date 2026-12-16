@extends('surat.kertas')
@section('isi')
@php $m = request()->boolean('magang'); @endphp
<p style="text-align:right">..........., ....................</p>
<p>Perihal: {{ $m ? 'Permohonan Magang' : 'Lamaran Pekerjaan' }}</p>
<p>Kepada Yth.<br>HRD EWF<br>di tempat</p>
<p>Dengan hormat,<br>Saya yang bertanda tangan di bawah ini:</p>
<p>Nama: ....................<br>Tempat, tanggal lahir: ....................<br>{{ $m ? 'Sekolah / Kampus' : 'Pendidikan terakhir' }}: ....................<br>No. WhatsApp: ....................</p>
<p>{{ $m ? 'mengajukan permohonan magang pada bagian .................... selama .................... .' : 'mengajukan lamaran pekerjaan untuk posisi .................... .' }} Sebagai bahan pertimbangan, saya lampirkan CV dan dokumen pendukung.</p>
<p>Demikian surat ini saya buat. Atas perhatiannya, saya ucapkan terima kasih.</p>
<p style="margin-top:40px">Hormat saya,<br><br><br>(....................)</p>
@endsection
