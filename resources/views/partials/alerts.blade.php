@if(session('success'))
    <div class="mb-5 flex items-center gap-3 rounded-xl border border-[var(--green)]/30 bg-[var(--green)]/10 px-4 py-3 text-sm text-[var(--green)]">
        @include('partials.icon', ['name'=>'arrow-down-circle','class'=>'w-4 h-4'])
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-5 flex items-center gap-3 rounded-xl border border-[var(--red)]/30 bg-[var(--red-dim)] px-4 py-3 text-sm text-[var(--red)]">
        @include('partials.icon', ['name'=>'alert-triangle','class'=>'w-4 h-4'])
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-5 rounded-xl border border-[var(--red)]/30 bg-[var(--red-dim)] px-4 py-3 text-sm text-[var(--red)]">
        <p class="font-semibold mb-1 flex items-center gap-2">
            @include('partials.icon', ['name'=>'alert-triangle','class'=>'w-4 h-4'])
            Terjadi kesalahan pada input kamu:
        </p>
        <ul class="list-disc list-inside space-y-0.5 pl-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
