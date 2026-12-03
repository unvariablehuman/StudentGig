{{-- 404: halaman atau data tidak ditemukan. --}}
@include('errors.layout', [
    'code' => 404,
    'heading' => 'Halaman tidak ditemukan.',
    'message' => 'Tautan yang kamu buka mungkin salah ketik, atau halamannya sudah dihapus.',
])
