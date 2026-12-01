<div class="p-6 rounded-2xl bg-slate-900 border space-y-4 {{ $errors->has('answers.' . $question->id) ? 'border-rose-500/70' : 'border-slate-800' }}">
    <div class="flex items-start gap-3">
        <span class="w-7 h-7 rounded-lg bg-violet-600/30 text-violet-300 text-xs font-bold flex items-center justify-center shrink-0">
            {{ $index + 1 }}
        </span>
        <h2 class="text-base font-semibold text-white pt-0.5">
            {{ $question->question }}
        </h2>
    </div>

    <div class="space-y-2 pl-10">
        @foreach ($question->shuffled_options as $key => $opt)
            @php
                $selected = old("answers.{$question->id}", $result['answers'][$question->id] ?? null);
                $isChecked = $selected === $key;
                $isCorrect = $result && $question->correct === $key;
                $isUserWrong = $result && $isChecked && !$isCorrect;
            @endphp
            <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition text-sm
                @if($isCorrect)
                    bg-emerald-500/10 border-emerald-500 text-emerald-300
                @elseif($isUserWrong)
                    bg-rose-500/10 border-rose-500 text-rose-300
                @else
                    bg-slate-950/60 border-slate-800 hover:border-slate-700 text-slate-300
                @endif
            ">
                <input
                    type="radio"
                    name="answers[{{ $question->id }}]"
                    value="{{ $key }}"
                    class="text-violet-600 focus:ring-violet-500"
                    {{ $isChecked ? 'checked' : '' }}
                >
                <span>{{ $opt }}</span>
            </label>
        @endforeach

        @error("answers.{$question->id}")
            <p class="text-xs text-rose-400 pt-1">{{ $message }}</p>
        @enderror
    </div>
</div>
