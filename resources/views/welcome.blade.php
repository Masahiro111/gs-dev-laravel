<x-layout title="ホーム - NoteHub">
    <div class="text-center mb-8">
        <h2 class="text-4xl font-bold text-gray-800">
            NoteHub へようこそ！
        </h2>
        <p class="text-gray-600 mt-2">
            みんなでメモを共有しよう
        </p>
    </div>
    <div class="mx-auto max-w-2xl rounded-lg bg-white p-6 shadow-md mb-8">
        <h2 class="mb-4 text-2xl font-semibold">
            こんにちは、{{ $userName }}さん！
        </h2>
        <p class="text-gray-600">
            現在 {{ $noteCount }} 件のノートがあります。
        </p>
    </div>
    <div class="max-w-2xl mx-auto">
        <h3 class="text-xl font-semibold mb-4">最近のノート</h3>
        
        <div class="space-y-3">
            @foreach($notes as $note)
                <div class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition-shadow">
                    <h4 class="font-semibold">{{ $note['title'] }}</h4>
                    <p class="text-sm text-gray-500">{{ $note['created_at'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>