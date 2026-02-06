<x-primary-button
    {{ $attributes->merge(['class' => 'flex items-center gap-2']) }}
    onclick="
        this.disabled=true;
        this.querySelector('.spinner').classList.remove('hidden');
        this.querySelector('.text').classList.add('hidden');
        this.form.submit();
    "
>
    <span class="spinner hidden w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
    <span class="text">
        {{ $slot }}
    </span>
</x-primary-button>
