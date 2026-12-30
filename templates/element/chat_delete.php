<?php
/*
 * 【このファイルは？】
 * AI 相談の「会話を削除」の操作。記録された今の会話を、確認のうえで利用者が消せるようにする。
 * 設計書 SCR-005 の AI-015（会話履歴表示・保持）の「削除」にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var bool|null $hasMessages 消せる会話があるか。true でないときは、操作を隠しておく（最初の相談のあとに E チームの JavaScript が出す）
 */

/*
 * 使い方：会話履歴の部品 chat_history.php が読み込む。画面のファイルからは直接読み込まない。
 *
 * 【動き】
 * ・JavaScript が動くとき：「会話を削除」を押すと、確認用のモーダルが開く。「削除する」で送る。
 * ・JavaScript が動かないとき：「会話を削除」のリンクで /chat?delete=confirm を開き、この場所に確認を出す。
 *   リンクを開いただけでは削除しない（削除は必ず POST で送る）。
 *
 * 【D チームにお願いすること（URL と名前は仮。合意前）】
 * ・POST /chat/delete で、今の会話（ai_conversations）とメッセージ（ai_messages）を削除し、
 *   /chat へ戻して $this->Flash->success('会話を削除しました。') を出す。GET では削除しない（allowMethod(['post'])）。
 * ・どの会話を消すかは、画面から送らない。ログイン中なら会員の id、していなければセッションの値から D チームが決める
 *   （画面から会話の id を送ると、書きかえて他人の会話を消せてしまうおそれがあるため）。
 * ・ai_usage_logs（利用の記録）は会話の id を持っているので、一緒に消すか、会話との結び付きだけを外すかを B・F チームと決める。
 */

$canDelete = isset($hasMessages) && $hasMessages === true;
$isConfirming = $canDelete && $this->getRequest()->getQuery('delete') === 'confirm';

$modalId = 'chat-delete-confirm';
$deleteUrl = '/chat/delete';
$confirmText = '今の会話の記録をすべて削除します。削除すると、元に戻せません。';

$this->append('modals', $this->element('admin_modal', [
    'id' => $modalId,
    'title' => '会話を削除しますか',
    'description' => $confirmText,
    'url' => $deleteUrl,
    'cancel' => 'キャンセル',
    'buttons' => [['label' => '削除する', 'variant' => 'danger']],
]));

/*
 * 【E チームへ：動き】
 * - 最初の相談が会話履歴に足されたら、[data-chat-delete] の hidden を外す。
 * - ボタンとモーダルの動きは modal_open_button.php と modal.php の決まりのとおり。送信は普通のフォーム（画面を開き直す）。
 * 【E チームへ：見た目】.chat-delete（会話履歴の案内の近く。目立ちすぎないようにする）、
 *   .chat-delete__confirm（JavaScript がないときの確認）、.chat-delete__cancel（「削除しない」のリンク）
 */
?>
<div class="chat-delete" id="chat-delete" data-chat-delete <?= $canDelete ? '' : 'hidden' ?>>
    <?php if ($isConfirming) : ?>
        <div class="chat-delete__confirm">
            <p><?= h($confirmText) ?></p>
            <a class="chat-delete__cancel" href="<?= $this->Url->build('/chat') ?>">削除しない</a>
            <?= $this->element('update_button', [
                'label' => '削除する',
                'url' => $deleteUrl,
                'variant' => 'danger',
                'processingLabel' => '削除中…',
                'ariaLabel' => '会話を削除する',
            ]) ?>
        </div>
    <?php else : ?>
        <?= $this->element('modal_open_button', [
            'target' => $modalId,
            'label' => '会話を削除',
            'fallbackUrl' => '/chat?delete=confirm#chat-delete',
        ]) ?>
    <?php endif; ?>
</div>
