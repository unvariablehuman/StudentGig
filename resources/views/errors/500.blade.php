{{-- 500: kesalahan server. Tidak membaca session/database ($safe) supaya halaman ini tetap tampil saat ada masalah. --}}
@include('errors.layout', [
    'code' => 500,
    'heading' => 'Terjadi kesalahan di server kami.',
    'message' => 'Maaf, permintaanmu belum bisa diproses. Coba lagi beberapa saat lagi.',
    'safe' => true,
    'back' => false,
])
