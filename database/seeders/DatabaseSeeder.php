<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // ノートのテストデータを作成
        Note::create([
            'title' => 'Laravelの学習メモ',
            'content' => 'LaravelでMVCパターンを学びました。Model-View-Controllerの役割がよく分かりました。'
        ]);

        Note::create([
            'title' => '今日の買い物リスト',
            'content' => "・牛乳\n・パン\n・卵\n・野菜（トマト、きゅうり）\n・鶏肉"
        ]);

        Note::create([
            'title' => 'アプリ開発のアイデア',
            'content' => 'タスク管理アプリ：締切が近づくと色が変わる機能があると便利かも。'
        ]);

        Note::create([
            'title' => 'お気に入りの本',
            'content' => '最近読んだ技術書の中で「リーダブルコード」が特に良かった。コードの書き方の基本が学べる。'
        ]);

        Note::create([
            'title' => '週末の予定',
            'content' => "土曜日：Laravel勉強会に参加\n日曜日：新しいプロジェクトの設計を考える"
        ]);
    }
}
