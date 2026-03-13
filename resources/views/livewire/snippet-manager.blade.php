<div class="p-6">
    @if (session()->has('message'))
        <div class="mb-4 text-green-600 font-bold">{{ session('message') }}</div>
    @endif

    <form wire:submit.prevent="save" class="mb-8 space-y-4">
        <div>
            <label class="block font-medium text-sm text-gray-700">Titre</label>
            <input type="text" wire:model="title" class="w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <div>
            <label class="block font-medium text-sm text-gray-700">Code</label>
            <textarea wire:model="code" class="w-full border-gray-300 rounded-md shadow-sm font-mono" rows="5"></textarea>
        </div>
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
            Enregistrer le Snippet
        </button>
    </form>

    <hr class="my-6">

    <h3 class="text-lg font-bold mb-4">Mes Snippets récents</h3>
    <div class="space-y-4">
        @foreach($snippets as $snippet)
            <div class="p-4 bg-white border rounded-lg shadow-sm">
                <h4 class="font-bold text-blue-600">{{ $snippet->title }}</h4>
                <pre class="bg-gray-100 p-2 rounded mt-2 text-sm"><code>{{ $snippet->code }}</code></pre>
            </div>
        @endforeach
    </div>
</div>