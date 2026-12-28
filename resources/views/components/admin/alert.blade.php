@if (session('status'))
    <div role="status" class="rounded-md bg-beige-soft border border-outline-variant p-gutter-md font-body text-[13px] text-navy">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="rounded-md bg-terracotta-tint border border-terracotta p-gutter-md flex items-start gap-gutter-sm">
        <span class="material-symbols-outlined text-[20px] text-terracotta shrink-0 mt-0.5" aria-hidden="true">error</span>
        <div class="flex flex-col gap-gutter-xs">
            <p class="font-body text-[13px] font-semibold text-navy">Mohon periksa kembali isian Anda:</p>
            <ul class="list-disc pl-4 flex flex-col gap-gutter-xs font-body text-[12px] text-navy">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
