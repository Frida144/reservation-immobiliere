<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl semibold text-gray-900">Nos biens à louer</h1>
    <!-- Filtre de recherches -->
    <div class="mt-6 grid gap-4 rounded-lg bg-white p-4 shadow sm:grid-cols-2 lg:grid-cols-4 lg:items-start">
        <div class="sm:col-span-2">
            <x-input-label for="search" value="Rechercher un bien" />
            <x-text-input id="search" type="search" class="mt-1 block w-full"
                placeholder="Ville, type de bien..." wire:model.live.debounce.300ms="search" />
        </div>
        <div class="sm:col-span-2">
            <x-input-label for="startDate" value="Date de début" />
            <x-text-input id="startDate" type="date" class="mt-1 block w-full"
            min="{{today()->toDateString()}}" wire:model.live="startDate" />
            <x-input-error :messages="$errors->get('startDate')" class="mt-2" />
        </div>
        <div class="sm:col-span-2">
            <x-input-label for="endDate" value="Date de fin" />
            <x-text-input id="endDate" type="date" class="mt-1 block w-full"
            min="{{today()->addDays()->toDateString()}}" wire:model.live="endDate" />
            <x-input-error :messages="$errors->get('endDate')" class="mt-2" />
        </div>
    </div>
    <!-- Catalogue et affichage du résultat de la recherche -->
    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($properties as $property)
            <article wire:key="property-{{ $property->id }}" class="flex flex-col rounded-lg bg-white p-6 shadow">
                <h2 class="text-lg font-semibold text-gray-900">{{ $property->name}}</h2>
                <p class="mt-2 flex-1 text-sm text-gray-600">{{ $property->description }}</p>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-sm text-gray-500">{{ $property->capacity }} pers. max</span>
                        <span class="font-semibold text-gray-900">
                            {{ number_format((float) $property->price_per_night, 2, ',', ' ') }} € / nuit
                        </span>
                    </div>
            </article>
        @empty
        <div class="rounded-lg bg-white p-8 text-center shadow sm:col-span-2 lg:col-span-3">
            <p class="text-gray-700">Aucun bien ne correspond à votre recherche.</p>
            <button type="button" wire:click="resetFilters" class="mt-4 text-sm font-medium text-indigo-600 hover:underline">
                    Réinitialiser les filtres
            </button>
        </div>
        @endforelse
    </div>
    <!-- Pagination -->
    <div class="mt-6">
        {{ $properties->links() }}
    </div>
</div>
