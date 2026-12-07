@if ($errors->any())
    <div class="rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-800" role="alert">
        <strong>Periksa kembali isian.</strong>
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
