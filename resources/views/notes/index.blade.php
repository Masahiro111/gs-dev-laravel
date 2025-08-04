<x-layout title="ノート一覧 - NoteHub">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold mb-6">ノート一覧</h2>

        <div class="grid gap-4 md:grid-cols-2">
            @foreach($notes as $note)
                <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
                    <h3 class="text-xl font-semibold mb-2">{{ $note['title'] }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($note['content'], 100) }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">{{ $note['created_at'] }}</span>
                        <a href="/notes/{{ $note['id'] }}" class="text-blue-600 hover:text-blue-800">
                            詳細を見る →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>
