{{--
  File ini sengaja me-render view yang sama dengan login.blade.php
  karena panel login & register sudah jadi satu halaman (double slider).
  JS di login.blade.php akan otomatis membuka panel register
  ketika URL mengandung kata 'registrasi'.
--}}
@include('auth.login')