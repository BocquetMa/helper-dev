<div class="p-6 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto">
        
        @if (session()->has('message'))
            <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 flex items-center shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 20px; height: 20px;" class="mr-2">
                    <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm13.36-1.814a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd" />
                </svg>
                {{ session('message') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">
            <div class="p-6">
                <div class="flex items-center space-x-2 mb-6 border-b pb-4 text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 24px; height: 24px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <h3 class="text-lg font-bold uppercase tracking-wider text-gray-800">Nouveau Projet</h3>
                </div>

                <form wire:submit.prevent="enregistrer" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Nom du projet</label>
                            <input type="text" wire:model="nom" class="w-full border-gray-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                            @error('nom') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Statut</label>
                            <select wire:model="statut" class="w-full border-gray-200 rounded-lg">
                                <option value="En cours">En cours</option>
                                <option value="En pause">En pause</option>
                                <option value="Terminé">Terminé</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Progression ({{ $progression }}%)</label>
                            <input type="range" wire:model.live="progression" min="0" max="100" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-indigo-600 mt-3">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg transition text-sm">
                            CRÉER LE PROJET
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-4">
            <div class="flex items-center text-gray-500 space-x-2 px-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                </svg>
                <h3 class="text-sm font-bold uppercase tracking-widest">Suivi des Projets</h3>
            </div>

            @foreach($projets as $projet)
                <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between group hover:border-indigo-300 transition">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <h4 class="font-bold text-gray-900">{{ $projet->nom }}</h4>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded uppercase border {{ $projet->statut == 'Terminé' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-blue-50 text-blue-700 border-blue-200' }}">
                                {{ $projet->statut }}
                            </span>
                        </div>
                        
                        <div class="flex items-center mt-3">
                            <div class="w-full max-w-xs bg-gray-100 rounded-full h-1.5 mr-3">
                                <div class="bg-indigo-500 h-1.5 rounded-full transition-all duration-500" style="width: {{ $projet->progression }}%"></div>
                            </div>
                            <span class="text-xs font-mono text-gray-400">{{ $projet->progression }}%</span>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <button wire:click="supprimer({{ $projet->id }})" wire:confirm="Supprimer ce projet ?" class="p-2 text-gray-300 hover:text-red-500 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-1.123a2.25 2.25 0 0 0-2.25-2.25h-4.5a2.25 2.25 0 0 0-2.25 2.25v1.123m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>