{{-- Pregled poslanog eRačuna (modal iz popisa računa) --}}
<dl class="divide-y divide-gray-100 dark:divide-white/10 text-sm">
    @foreach ($redovi as $naziv => $vrijednost)
        <div class="flex justify-between gap-4 py-2">
            <dt class="text-gray-500 dark:text-gray-400">{{ $naziv }}</dt>
            <dd class="text-right font-medium text-gray-900 dark:text-white">{{ $vrijednost }}</dd>
        </div>
    @endforeach
</dl>
