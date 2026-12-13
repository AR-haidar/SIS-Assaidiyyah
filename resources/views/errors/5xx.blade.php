@include('errors.feedback', [
    'title' => 'Gagal memproses permintaan',
    'message' => 'Permintaan tidak dapat diselesaikan karena gangguan sementara.',
    'retry' => request()->isMethod('GET') ? request()->fullUrl() : null,
])
