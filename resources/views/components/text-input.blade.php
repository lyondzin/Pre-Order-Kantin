@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-200 bg-slate-50/60 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-2.5 px-4 text-sm placeholder:text-slate-300 transition']) }}>