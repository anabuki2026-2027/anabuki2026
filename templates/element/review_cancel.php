<?php
/*
 * 【このファイルは？】
 * 口コミの投稿・編集の「キャンセル」。口コミを保存せずに、対象の施設の詳細画面へ戻る。
 * 入力があるときは「入力内容を破棄しますか」の確認を出すための、確認用モーダルも作る。
 * 設計書 SCR-013 の REV-011（フォームエラー表示・キャンセル）のキャンセルと、C チーム決定事項 20（入力途中で離れるときの確認）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var int|string $facilityId 対象の施設の id（1 以上の整数。必須）。戻り先の施設詳細の URL に使う
 * @var string $formId 口コミのフォームの id（必須）。入力があるかを調べるフォームを、E チームの JavaScript に伝える
 */

/*
 * 使い方（口コミ投稿・編集の画面ファイル。SCR-013。フォームの下部、「投稿する」のボタンの左に置く）：
 *
 *    <?= $this->Form->create($review, [
 *        'id' => 'review-form',
 *        'data-leave-guard' => true,   // 入力があるまま別の画面へ移動する・タブを閉じるときの確認の目印（下を見る）
 *    ]) ?>
 *        <?= $this->element('review_error_summary') ?>
 *        <?= $this->element('review_rating_input') ?>
 *        <?= $this->element('review_comment_input') ?>
 *        <div class="review-form__actions">
 *            <?= $this->element('review_cancel', [
 *                'facilityId' => $facility->id,
 *                'formId' => 'review-form',
 *            ]) ?>
 *            （「投稿する」のボタン。REV-012）
 *        </div>
 *    <?= $this->Form->end() ?>
 *
 * 【動き（C チーム決定事項 20。REV-011「未保存確認」を、専門家評価・施設の登録と同じルールにそろえたもの）】
 * | 状況                                       | 動き                                                    |
 * | 何も入力していない                         | 確認なしで施設詳細へ戻る                                |
 * | 入力があり、キャンセルを押した             | 確認用モーダルで「入力内容を破棄しますか」と聞く        |
 * | 入力があり、別の画面へ移動する・タブを閉じる | ブラウザー標準の確認（beforeunload）を出す            |
 * | 送信ボタンを押した                         | 確認を出さない                                          |
 * ・星評価（総合評価）の選択も「入力」に含める。
 * ・「入力がある」は、ページを開いたときの値から変わっているか。編集のときは、保存済みの評価とコメントが最初から
 *   入っているので、それを変えていなければ「入力なし」になる。
 * ・キャンセルは、ふつうのリンク（<a>）にする。保存しない操作なので、フォームを送らない（REV-011「保存せず施設詳細画面へ戻る」）。
 *   JavaScript が動かないときは、確認なしで施設詳細へ戻る（入力の破棄は防げないが、戻ることはできる）。
 * ・戻り先の URL は、チーム横断 提案事項の案（/facilities/{施設ID}。D チームと合意前）。expert_review_cancel.php と同じ。
 *   施設の id は D チームが確認したもの（URL の施設）を渡すので、ほかのサイトへ戻されることはない。
 * ・確認用モーダルは modal.php（kind confirm）で作り、modals ブロックに足す（</body> の直前にまとめて出る）。
 *   1 ページに 1 つだけ置く（id が重なるため）。
 * ・キャンセルのリンクには aria-haspopup="dialog" を付けない。入力がないときはモーダルを開かずに移動するため。
 */

$facilityIdText = isset($facilityId) && (is_int($facilityId) || is_string($facilityId)) ? (string)$facilityId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $facilityIdText)) {
    throw new InvalidArgumentException('口コミのキャンセルの facilityId には、施設の id（1 以上の整数）を指定してください。');
}
$formIdText = isset($formId) && is_string($formId) ? $formId : '';
if (!preg_match('/\A[A-Za-z][A-Za-z0-9_-]*\z/', $formIdText)) {
    throw new InvalidArgumentException(
        '口コミのキャンセルの formId には、フォームの id（英字で始まり、英数字・-・_ だけ）を指定してください。',
    );
}

// 戻り先（施設詳細。案：/facilities/{施設ID}）と、確認用モーダルの id
$backUrl = $this->Url->build('/facilities/' . $facilityIdText);
$modalId = 'review-discard';

// 確認用モーダルの操作ボタン。左に「入力に戻る」（モーダルを閉じるだけ）、右に「破棄して戻る」（施設詳細へのリンク）。
// expert_review_cancel.php と同じ形にする（「破棄して戻る」は移動なので、ボタンではなくリンク）。
$modalActions = $this->element('modal_actions', ['cancel' => '入力に戻る'])
    . '<a class="modal__button modal__button--danger" href="' . h($backUrl) . '" data-leave-confirmed>'
    . '破棄して戻る</a>';

$this->append('modals', $this->element('modal', [
    'id' => $modalId,
    'title' => '入力内容を破棄しますか',
    'description' => '入力した評価とコメントは保存されません。施設の詳細画面に戻ります。',
    'actions' => $modalActions,
    'kind' => 'confirm',
]));

/*
 * E チームにお願いすること：
 * 【JavaScript】決定事項 20 の動き。専門家評価のキャンセル（expert_review_cancel.php）と同じ目印なので、同じ処理で動く
 *   ・[data-discard-form] のキャンセル、[data-leave-guard] のフォーム、[data-leave-confirmed] の「破棄して戻る」
 *   ・星評価（name="rating" のラジオボタン）の選択も「入力」に含める
 * 【見た目】
 *   ・review-cancel（キャンセルのリンク）。モック 17-review-general.png の「キャンセル」のように、
 *     「投稿する」より目立たないボタンの形にする（副操作）。expert-review-cancel と同じ見た目でよい
 *   ・「破棄して戻る」はリンクだが、modal__button--danger のボタンと同じ見た目にする
 */
?>
<a
    class="review-cancel"
    href="<?= h($backUrl) ?>"
    data-discard-form="<?= h($formIdText) ?>"
    data-discard-modal="<?= h($modalId) ?>"
>キャンセル</a>
