@if ($errors->any())
    <div class="mb-4 text-[#d9534f] ">
        <ul class="mb-0 pl-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@if (session('success'))
    <div class="mb-4 text-[#5cb85c]">
        {{ session('success') }}
    </div>
@endif
@if (session('danger'))
    <div class="mb-4 text-[#d9534f]">
        {{ session('danger') }}
    </div>
@endif
