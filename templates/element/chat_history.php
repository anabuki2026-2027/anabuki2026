<?php
/*
 * 【このファイルは？】
 * AI 相談の会話履歴の枠。メッセージを古い順に並べる場所で、先頭に最初のメッセージを出す。
 * 読み上げソフトに会話履歴だと伝え、追加された回答を操作のじゃまにならない形で知らせる。
 * 設計書 SCR-005 の AI-003（初期メッセージ表示）の読み上げ構造にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var iterable<mixed>|null $messages これまでの会話（古い順）。1 件は ['sender' => 'user' か 'assistant', 'text' => '文']。
 *   回答には、提案するお店の 'facilities' も付けられる（chat_message.php）。
 *   D チームから受け取る。省略すると、最初のメッセージだけを出す
 */

$messageList = isset($messages) && is_iterable($messages) ? $messages : [];

/*
 * 使い方（AI 相談画面のファイル templates/Pages/chat.php。案内（chat_notice.php）の次に 1 つだけ置く）：
 *
 *    <?php if ($isChatAvailable) : ?>
 *        <?= $this->element('chat_history', ['messages' => $chatMessages ?? null]) ?>
 *    <?php endif; ?>
 *
 * ・相談を始められるときだけ出す（AI-003「表示条件」）。準備中は出さない。
 * ・JavaScript がないときは、送信のたびにページ全体を開き直すので、messages の会話を最初のメッセージの下に並べる（AI-004）。
 * ・会話をいつまで残すかの案内と、自動スクロールは AI-015（#252）で足す。
 *
 * 【読み上げ】
 * ・role="log" は「新しい内容が最後に足されていく記録」という意味。aria-live="polite" なので、
 *   今の読み上げや入力をさえぎらず、手が空いたときに、足された分だけを読み上げる。
 * ・最初のメッセージは、ページを開いたときからあるので、自動では読み上げられない。順に読み進めると読まれる。
 *
 * 【E チームへ：動き】
 * - 新しいメッセージは、[data-chat-messages] の最後に <li> を足す。全体を入れかえると、全部が読み直されてしまう。
 * - メッセージを足しても、フォーカスは会話履歴へ移さない（入力を続けられるようにする）。
 * 【E チームへ：見た目】.chat-history（会話履歴の枠）、.chat-history__list（メッセージの一覧。番号は出さない）
 */
?>
<div class="chat-history" id="chat-history" role="log" aria-live="polite" aria-label="相談の会話履歴">
    <ol class="chat-history__list" data-chat-messages>
        <?= $this->element('chat_initial_message') ?>
        <?php foreach ($messageList as $message) : ?>
            <?= $this->element('chat_message', [
                'sender' => $message['sender'] ?? null,
                'text' => $message['text'] ?? null,
                'facilities' => $message['facilities'] ?? null,
            ]) ?>
        <?php endforeach; ?>
    </ol>
</div>
