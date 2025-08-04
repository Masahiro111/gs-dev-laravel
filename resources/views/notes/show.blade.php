<x-layout title="{{$note['title']}} . ' - NoteHub'">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow p-8">
            <h2 class="text-3xl font-bold mb-4">{{ $note['title'] }}</h2>
            <p class="text-gray-500 mb-6">作成日: {{ $note['created_at'] }}</p>
            <div class="prose max-w-none">
                <p class="text-gray-700 whitespace-pre-wrap">{{ $note['content'] }}</p>
            </div>
            <div class="mt-8 flex gap-4">
                <a href="/notes" class="text-blue-600 hover:text-blue-800">
                    ← 一覧に戻る
                </a>
                <a href="/notes/{{ $note['id'] }}/edit" class="text-green-600 hover:text-green-800">
                    編集する
                </a>
            </div>
        </div>
    </div>
</x-layout>