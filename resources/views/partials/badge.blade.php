@php $labels = ['pending'=>'Menunggu','verified'=>'Terverifikasi','rejected'=>'Ditolak','completed'=>'Selesai','cancelled'=>'Dibatalkan']; @endphp
<span class="badge b-{{ $status }}">{{ $labels[$status] ?? $status }}</span>
