<div
    class="relative w-full"
    x-data="{ open: false }"
    @click.outside="open = false"
    @keydown.window.ctrl.k.prevent="$refs.searchInput.focus(); open = true"
    @keydown.window.meta.k.prevent="$refs.searchInput.focus(); open = true"
    @keydown.escape.window="open = false; $refs.searchInput.blur()"
>
    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-secondary">
        <span class="material-symbols-outlined text-[18px]">search</span>
    </span>
    <input
        x-ref="searchInput"
        wire:model.live.debounce.250ms="query"
        @focus="open = true"
        @input="open = true"
        class="w-full pl-10 pr-16 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md font-body-md text-on-surface placeholder:text-secondary focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm"
        placeholder="Buscar por dirección, ref. catastral, cliente o DNI/NIE... (Ctrl+K)"
        type="text"
        autocomplete="off"
    />
    <span class="absolute inset-y-0 right-0 pr-3 flex items-center gap-1">
        @if(strlen(trim($query)) > 0)
            <button type="button" wire:click="$set('query', '')" class="text-secondary hover:text-primary p-0.5 cursor-pointer" title="Limpiar búsqueda">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        @else
            <kbd class="pointer-events-none px-1.5 py-0.5 text-label-sm font-label-sm text-secondary bg-surface-container border border-outline-variant rounded">Ctrl+K</kbd>
        @endif
    </span>

    @if(mb_strlen($term) >= 2)
        <div
            x-show="open"
            x-cloak
            class="absolute left-0 right-0 top-full mt-1.5 bg-surface-container-lowest border border-outline-variant rounded-lg shadow-xl z-50 max-h-96 overflow-y-auto divide-y divide-outline-variant"
        >
            @if($properties->isEmpty() && $contacts->isEmpty() && $deals->isEmpty())
                <div class="p-4 text-center text-body-sm text-secondary">
                    Sin resultados para "<strong>{{ $term }}</strong>"
                </div>
            @else
                @if($properties->isNotEmpty())
                    <div class="p-2">
                        <div class="px-2 py-1 text-label-sm font-label-sm uppercase tracking-wider text-secondary">Inmuebles</div>
                        @foreach($properties as $prop)
                            <a href="{{ route('admin.properties.show', $prop) }}" class="flex items-center justify-between px-2.5 py-2 rounded hover:bg-surface-container-low transition-colors">
                                <div class="min-w-0">
                                    <div class="text-label-md font-label-md text-on-surface truncate">{{ $prop->title }}</div>
                                    <div class="text-body-sm text-secondary truncate">Ref. {{ $prop->reference }} @if($prop->neighborhood) · {{ $prop->neighborhood }} @endif</div>
                                </div>
                                <span class="text-label-sm font-semibold text-primary shrink-0 ml-2">{{ $prop->formatted_price }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if($contacts->isNotEmpty())
                    <div class="p-2">
                        <div class="px-2 py-1 text-label-sm font-label-sm uppercase tracking-wider text-secondary">Contactos</div>
                        @foreach($contacts as $contact)
                            <a href="{{ route('admin.owners') }}" class="flex items-center justify-between px-2.5 py-2 rounded hover:bg-surface-container-low transition-colors">
                                <div class="min-w-0">
                                    <div class="text-label-md font-label-md text-on-surface truncate">{{ $contact->full_name }}</div>
                                    <div class="text-body-sm text-secondary truncate">
                                        {{ ucfirst($contact->type) }}
                                        @if($contact->dni_nie_cif) · {{ $contact->dni_nie_cif }} @endif
                                        @if($contact->phone) · {{ $contact->phone }} @endif
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[16px] text-secondary shrink-0">arrow_forward</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if($deals->isNotEmpty())
                    <div class="p-2">
                        <div class="px-2 py-1 text-label-sm font-label-sm uppercase tracking-wider text-secondary">Operaciones</div>
                        @foreach($deals as $deal)
                            <a href="{{ route('admin.pipeline') }}" class="flex items-center justify-between px-2.5 py-2 rounded hover:bg-surface-container-low transition-colors">
                                <div class="min-w-0">
                                    <div class="text-label-md font-label-md text-on-surface truncate">{{ $deal->title }}</div>
                                    <div class="text-body-sm text-secondary truncate">{{ $deal->stage_label }}</div>
                                </div>
                                <span class="text-label-sm font-semibold text-primary shrink-0 ml-2">€{{ number_format((float) $deal->estimated_value, 0, ',', '.') }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    @endif
</div>
