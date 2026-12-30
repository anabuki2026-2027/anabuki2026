<?php
/*
 * 【このファイルは？】
 * AI 相談画面（SCR-005）。今は、画面の見出し、表示切り替え（リスト・地図・AI）、提供状態・注意事項などの案内を出す。
 * 相談を使えるときだけ、会話履歴（最初のメッセージ）も出す。
 * http://localhost:8765/chat で開く（src/Controller/ChatController.php が表示する）。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var bool|null $chatAvailable AI 相談を使えるか。D チームから受け取る（まだ渡されていない）。
 *   渡されていないときは、使えるように見せないため、準備中として表示する
 * @var array<string, mixed>|null $chatConditions 相談から整理し、確かめた検索条件。D チームから受け取る（まだ渡されていない）。
 *   形は templates/element/search_view_switch.php の conditions を見る。相談文は入れない
 */

$this->assign('title', 'AIと探す | イヌノコト');
$this->assign('navCurrent', 'ai');

$isChatAvailable = isset($chatAvailable) && $chatAvailable === true;

// 表示切り替えは、準備中でもリスト・地図へ移れるように、いつも出す（AI-002）。
// .chat-page と .chat-panel（相談領域の枠）の見た目は E チームが CSS で付ける（モック 05-chat.png）。
?>
<div class="chat-page">
    <?= $this->element('chat_guide', ['available' => $isChatAvailable]) ?>
    <?= $this->element('search_view_switch', ['current' => 'ai', 'conditions' => $chatConditions ?? null]) ?>
    <section class="chat-panel" aria-labelledby="chat-notice-title">
        <?= $this->element('chat_notice', ['available' => $isChatAvailable]) ?>
        <?php if ($isChatAvailable) : ?>
            <?= $this->element('chat_history') ?>
        <?php endif; ?>
    </section>
</div>
