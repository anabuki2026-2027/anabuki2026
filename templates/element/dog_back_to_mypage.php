<?php
/*
 * 【このファイルは？】
 * 愛犬プロフィール管理画面の「マイページへ戻る」リンク。
 * フォームに保存していない入力があるときは「入力内容を破棄しますか」の確認を出すための、確認用モーダルも作る。
 * 設計書 SCR-011 の DOG-012（マイページへ戻る）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $formId 愛犬プロフィールのフォームの id。入力があるかを調べるフォームを、E チームの JavaScript に伝える。
 *   フォームを出していないとき（取得失敗・利用停止。DOG-001・DOG-002）は省略する。そのときは確認なしのリンクにする
 */

/*
 * 使い方（愛犬プロフィール管理の画面のファイル。SCR-011。templates/Member/dog.php の予定）：
 *
 *    <?= $this->Form->create($dog, [
 *        'type' => 'file',
 *        'id' => 'dog-profile-form',
 *        'data-leave-guard' => true,   // 入力があるまま別の画面へ移動する・タブを閉じるときの確認の目印（下を見る）
 *    ]) ?>
 *        （名前・犬種・体格・性格・写真の欄。DOG-003～DOG-008）
 *        <div class="dog-profile-form__actions">
 *            <?= $this->element('dog_back_to_mypage', ['formId' => 'dog-profile-form']) ?>
 *            （「プロフィールを保存」のボタン。DOG-009）
 *        </div>
 *    <?= $this->Form->end() ?>
 *
 * ・画面のファイルの場所と、フォームの id は仮（D チームと合意前）。
 * ・置く場所は、設計書 DOG-012 の「画面上部またはフォーム下部」。上の例はフォーム下部。画面上部にも置くときは、
 *   同じように formId を渡して、もう一度呼んでよい（確認用モーダルは 1 つだけ作る）。
 * ・取得失敗・利用停止でフォームを出さないときは、formId を渡さずに呼ぶ（確認なしで戻る）。
 *
 * 【動き（C チーム決定事項 20 と同じルール。DOG-012「未保存変更」）】
 * | 状況                                         | 動き                                             |
 * | 何も入力していない                           | 確認なしでマイページへ戻る                       |
 * | 入力があり、「マイページへ戻る」を押した     | 確認用モーダルで「入力内容を破棄しますか」と聞く |
 * | 入力があり、別の画面へ移動する・タブを閉じる | ブラウザー標準の確認（beforeunload）を出す       |
 * | 「プロフィールを保存」を押した               | 確認を出さない                                   |
 * ・決定事項 20 の対象は SCR-013・SCR-015・SCR-017 なので、SCR-011 にも同じルールを使うことを、決定事項に足す。
 * ・写真のファイルを選んだことも「入力」に含める。
 * ・「マイページへ戻る」は、ふつうのリンク（<a>）にする。保存しない操作なので、フォームを送らない。
 *   JavaScript が動かないときは、確認なしでマイページへ戻る（入力の破棄は防げないが、戻ることはできる）。
 * ・戻り先は、ヘッダーの「マイページ」と同じ /mypage（header.php、bottom_nav.php と同じ）。
 *   チーム横断 提案事項の表では /member なので、D チーム（config/routes.php は A チーム）と決まったら合わせて書きかえる。
 *   URL を受け取らずに決めておくので、ほかのサイトへ戻されることはない。
 * ・戻った先で最新の愛犬の概要を出すのは、マイページの画面（D チーム。DOG-012「連携」）。
 * ・リンクには aria-haspopup="dialog" を付けない。入力がないときはモーダルを開かずに移動するため。
 */

$formIdText = isset($formId) && is_string($formId) ? $formId : '';
if ($formIdText !== '' && !preg_match('/\A[A-Za-z][A-Za-z0-9_-]*\z/', $formIdText)) {
    throw new InvalidArgumentException(
        'マイページへ戻るの formId には、フォームの id（英字で始まり、英数字・-・_ だけ）を指定してください。',
    );
}
$guarded = $formIdText !== '';

// 戻り先（マイページ。header.php と同じ）と、確認用モーダルの id
$mypageUrl = $this->Url->build('/mypage');
$modalId = 'dog-profile-discard';

// 確認用モーダルは、フォームがあるときだけ作る。画面上部と下部の 2 か所で呼んでも、1 つだけにする（id が重なるため）。
if ($guarded && !str_contains($this->fetch('modals'), 'id="' . $modalId . '"')) {
    // 操作ボタン。左に「入力に戻る」（モーダルを閉じるだけ）、右に「破棄して戻る」（マイページへのリンク）。
    // 並び順と見た目の目印は expert_review_cancel.php と同じにする。
    $modalActions = $this->element('modal_actions', ['cancel' => '入力に戻る'])
        . '<a class="modal__button modal__button--danger" href="' . h($mypageUrl) . '" data-leave-confirmed>'
        . '破棄して戻る</a>';

    $this->append('modals', $this->element('modal', [
        'id' => $modalId,
        'title' => '入力内容を破棄しますか',
        'description' => '入力した愛犬のプロフィールと、選んだ写真は保存されません。マイページに戻ります。',
        'actions' => $modalActions,
        'kind' => 'confirm',
    ]));
}

/*
 * E チームにお願いすること：
 * 【JavaScript】expert_review_cancel.php と同じ処理を使えるように、目印の名前をそろえている。
 *   ・「マイページへ戻る」（[data-discard-form]）を押したとき：data-discard-form の id のフォームに入力があるかを調べる。
 *     「入力がある」は、ページを開いたときの値から変わっているか（選択肢の選択と、写真のファイルを選んだことも含む）。
 *       入力なし：何もしない（リンクのとおりマイページへ戻る）
 *       入力あり：リンクの移動を止めて（preventDefault）、data-discard-modal の id の <dialog> を showModal() で開く
 *   ・入力があるまま別の画面へ移動する・タブを閉じるとき：[data-leave-guard] のフォームに入力があれば、
 *     beforeunload で、ブラウザー標準の確認を出す。そのフォームを送るとき（submit）と、
 *     「破棄して戻る」（[data-leave-confirmed]）を押したときは出さない。
 * 【見た目】
 *   ・dog-back-to-mypage（リンク）。「プロフィールを保存」より目立たない形にする（副操作）。
 *     画面上部に置くときは、検索結果に戻る（back-to-search）と同じような、文字のリンクの形でもよい
 *   ・「破棄して戻る」はリンクだが、modal__button--danger のボタンと同じ見た目にする
 */
?>
<a
    class="dog-back-to-mypage"
    href="<?= h($mypageUrl) ?>"
    <?php if ($guarded) : ?>
        data-discard-form="<?= h($formIdText) ?>"
        data-discard-modal="<?= h($modalId) ?>"
    <?php endif; ?>
>マイページへ戻る</a>
