<?php
/*
 * 【このファイルは？】
 * AI 相談の会話履歴の先頭に出す、最初のメッセージ。挨拶と、入力できる条件（エリア・お店の種類など）の例を表示する。
 * 設計書 SCR-005 の AI-003（初期メッセージ表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 */

/*
 * 使い方：会話履歴の部品 chat_history.php が、一覧の 1 件目として読み込む。画面のファイルからは直接読み込まない。
 *
 * 【文】
 * ・挨拶と、教えてほしい条件の文は、モック 05-chat.png のとおり。
 * ・条件ごとの例は、AI-003「表示内容」（地域、施設種類、犬の体格、設備などの入力例）に合わせて足した。
 *   全部の条件が必要だと思わせないように、「分かるものだけでかまいません」と書いている。
 */

// 条件の名前と例。例は、検索の選択肢にある名前を使う（設備は src/View/DogConditions.php）。
$conditionExamples = [
    'エリア' => '東京、大阪',
    'お店の種類' => 'カフェ、宿泊施設',
    '犬のサイズ' => '小型犬、中型犬、大型犬',
    'ほしい設備' => 'テラス席、ドッグラン',
];

/*
 * E チームにお願いすること（見た目。モック 05-chat.png の AI-003 の赤枠）：
 *   ・chat-message（メッセージ 1 件）。chat-message--assistant（アシスタント。左側）と、
 *     利用者の chat-message--user（右側。#241・#252 で使う）を、色だけでなく位置でも見分けられるようにする
 *   ・chat-message__sender（送った人の名前。visually-hidden なので画面には出さず、読み上げだけに使う）
 *   ・chat-message__body（吹き出し）、chat-message__examples（条件の名前と例の一覧）
 */
?>
<li class="chat-message chat-message--assistant">
    <p class="chat-message__sender visually-hidden">アシスタント</p>
    <div class="chat-message__body">
        <p>こんにちは。愛犬とのおでかけ先を一緒に探しましょう。</p>
        <p>
            行きたいエリア、お店の種類、犬のサイズ、ほしい設備などを、下の入力欄に文章で入力して送信してください。
            分かるものだけでかまいません。
        </p>
        <ul class="chat-message__examples" aria-label="入力できる条件の例">
            <?php foreach ($conditionExamples as $conditionName => $examples) : ?>
                <li><?= h($conditionName) ?>：<?= h($examples) ?> など</li>
            <?php endforeach; ?>
        </ul>
    </div>
</li>
