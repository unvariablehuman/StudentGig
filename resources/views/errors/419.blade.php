{{-- 419: token CSRF kedaluwarsa, biasanya karena halaman terlalu lama dibiarkan terbuka. --}}
@include('errors.layout', [
    'code' => 419,
    'heading' => 'Sesi kamu sudah habis.',
    'message' => 'Halaman terlalu lama dibiarkan terbuka, jadi demi keamanan formulir tidak dikirim. Muat ulang halaman, lalu coba lagi.',
    'extraAction' => ['Masuk lagi', route('pilih-peran')],
])
