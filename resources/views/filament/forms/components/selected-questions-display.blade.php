<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    @if($questions->isNotEmpty())
        @foreach($questions as $question)
            <div class="p-4 border border-gray-300 rounded-lg dark:border-gray-600">
                <div class="flex flex-col">
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                        [{{ optional($question->subject)->name ?? '-' }} - {{ optional($question->topic)->name ?? '-' }}]
                    </span>
                    <p class="mt-1 text-sm text-gray-800 dark:text-gray-200 line-clamp-2">
                        {!! strip_tags($question->text) !!}
                    </p>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-span-1 p-4 text-center text-gray-500 md:col-span-2 dark:text-gray-400">
            <p>Belum ada soal yang dipilih.</p>
        </div>
    @endif
</div>
