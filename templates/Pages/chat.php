<?php
/*
 * 【このファイルは？】
 * AI 相談画面（SCR-005）。今は、画面の見出しと、提供状態・注意事項などの案内だけを出す。
 * http://localhost:8765/chat で開く（src/Controller/ChatController.php が表示する）。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var bool|null $chatAvailable AI 相談を使えるか。D チームから受け取る（まだ渡されていない）。
 *   渡されていないときは、使えるように見せないため、準備中として表示する
 */

$this->assign('title', 'AIと探す | イヌノコト');
$this->assign('navCurrent', 'ai');

$isChatAvailable = isset($chatAvailable) && $chatAvailable === true;

// .chat-page と .chat-panel（相談領域の枠）の見た目は E チームが CSS で付ける（モック 05-chat.png）。
?>
<div class="chat-page">
    <?= $this->element('chat_guide', ['available' => $isChatAvailable]) ?>
    <section class="chat-panel" aria-labelledby="chat-notice-title">
        <?= $this->element('chat_notice', ['available' => $isChatAvailable]) ?>
    </section>
</div>
