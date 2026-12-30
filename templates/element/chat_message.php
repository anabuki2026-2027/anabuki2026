<?php
/*
 * 【このファイルは？】
 * AI 相談の会話履歴に並べる、メッセージ 1 件（利用者の相談文、またはアシスタントの回答）。
 * 設計書 SCR-005 の AI-004（相談文入力・送信）の「成功時」にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $sender 送った人。user（利用者）か assistant（アシスタント）。ほかの値のときは何も出さない
 * @var string|null $text メッセージの文。h() で囲んで表示し、改行はそのまま改行にする。空のときは何も出さない
 */

/*
 * 使い方：
 * ・ページを開いたとき：会話履歴の部品 chat_history.php が、messages の 1 件ごとに読み込む。
 * ・画面内通信のとき：D チームが、応答の data.html に、この部品で作った HTML を「相談文、回答」の順に入れる
 *   （応答の形は templates/element/async_region.php の案。D チームと合意前）。
 *
 *    $view = $this->createView();
 *    $html = $view->element('chat_message', ['sender' => 'user', 'text' => $message])
 *        . $view->element('chat_message', ['sender' => 'assistant', 'text' => $answer]);
 *
 * 見た目の目印は chat_initial_message.php と同じ（chat-message--user は右側、chat-message--assistant は左側）。
 */

$senderNames = ['user' => 'あなた', 'assistant' => 'アシスタント'];

$senderKey = isset($sender) && is_string($sender) ? $sender : '';
$messageText = isset($text) && is_string($text) ? trim($text) : '';
if (!isset($senderNames[$senderKey]) || $messageText === '') {
    return;
}
?>
<li class="chat-message chat-message--<?= h($senderKey) ?>">
    <p class="chat-message__sender visually-hidden"><?= h($senderNames[$senderKey]) ?></p>
    <div class="chat-message__body">
        <p><?= nl2br(h($messageText)) ?></p>
    </div>
</li>
