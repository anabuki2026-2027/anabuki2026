<?php
/*
 * 【このファイルは？】
 * AI 相談画面の上部に、見出し「いっしょに、どこへ行こう？」と、何ができる画面かの短い説明を表示する。
 * 設計書 SCR-005 の AI-001（画面見出し・デモ案内）のうち、画面見出しにあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var bool|null $available AI 相談を使えるか。true のときだけ使える。省略したとき・ほかの値のときは準備中として扱う
 */

/*
 * 使い方（AI 相談画面のファイル templates/Pages/chat.php。画面の一番上に 1 つだけ置く）：
 *
 *    <?= $this->element('chat_guide', ['available' => $chatAvailable ?? false]) ?>
 *
 * ・注意事項と提供状態は、相談領域の上部の chat_notice.php で出す。同じ available を渡す。
 * ・準備中は、今すぐ使えるように見えない説明に変える（AI-001「AI未提供時」）。
 */

$isAvailable = isset($available) && $available === true;

/*
 * E チームにお願いすること（見た目。モック 05-chat.png の AI-001 の赤枠）：
 *   ・chat-guide（見出しと説明の全体。PC では、右側に表示切り替え（view-switch）が並ぶ予定。#239）
 *   ・chat-guide__eyebrow（「FIND A PLACE, TOGETHER.」の小さい文字）、chat-guide__title（大きい見出し）
 *   ・chat-guide__lead（画面の説明）
 */
?>
<div class="chat-guide">
    <p class="chat-guide__eyebrow" lang="en">FIND A PLACE, TOGETHER.</p>
    <h1 class="chat-guide__title">いっしょに、どこへ行こう？</h1>
    <p class="chat-guide__lead">
        <?php if ($isAvailable) : ?>
            行き先や条件を文章で伝えると、登録されているお店から合うお店を提案します。
        <?php else : ?>
            行き先や条件を文章で伝えると、登録されているお店から合うお店を提案する機能を準備しています。
        <?php endif; ?>
    </p>
</div>
