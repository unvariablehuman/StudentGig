{{-- 403: akses ditolak (mis. lowongan atau lamaran milik perusahaan lain). --}}
@include('errors.layout', [
    'code' => 403,
    'heading' => 'Kamu tidak punya akses ke halaman ini.',
    'message' => 'Halaman ini hanya bisa dibuka oleh pemiliknya. Kalau menurutmu ini keliru, coba masuk dengan akun yang benar.',
])
