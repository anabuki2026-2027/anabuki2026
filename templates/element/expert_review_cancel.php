<?php
/*
 * 【このファイルは？】
 * 専門家評価の「キャンセル」。評価を保存せずに、対象の施設の詳細画面へ戻る。
 * 入力があるときは「入力内容を破棄しますか」の確認を出すための、確認用モーダルも作る。
 * 設計書 SCR-015 の EXP-008（投稿キャンセル）と、C チーム決定事項 20（入力途中で離れるときの確認）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var int|string $facilityId 対象の施設の id（1 以上の整数。必須）。戻り先の施設詳細の URL に使う
 * @var string $formId 専門家評価のフォームの id（必須）。入力があるかを調べるフォームを、E チームの JavaScript に伝える
 */

/*
 * 使い方（専門家評価の画面ファイル。SCR-015。フォームの下部、「投稿する」のボタンの左に置く）：
 *
 *    <?= $this->Form->create($expertReview, [
 *        'id' => 'expert-review-form',
 *        'data-leave-guard' => true,   // 入力があるまま別の画面へ移動する・タブを閉じるときの確認の目印（下を見る）
 *    ]) ?>
 *        <?= $this->element('expert_viewpoint_inputs') ?>
 *        <?= $this->element('expert_comment_input') ?>
 *        <div class="expert-review-form__actions">
 *            <?= $this->element('expert_review_cancel', [
 *                'facilityId' => $facility->id,
 *                'formId' => 'expert-review-form',
 *            ]) ?>
 *            （「投稿する」のボタン。EXP-009）
 *        </div>
 *    <?= $this->Form->end() ?>
 *
 * 【動き（C チーム決定事項 20）】
 * | 状況                                       | 動き                                                    |
 * | 何も入力していない                         | 確認なしで施設詳細へ戻る                                |
 * | 入力があり、キャンセルを押した             | 確認用モーダルで「入力内容を破棄しますか」と聞く        |
 * | 入力があり、別の画面へ移動する・タブを閉じる | ブラウザー標準の確認（beforeunload）を出す            |
 * | 送信ボタンを押した                         | 確認を出さない                                          |
 * ・星評価（5 観点の点数）の選択も「入力」に含める。
 * ・キャンセルは、ふつうのリンク（<a>）にする。保存しない操作なので、フォームを送らない。
 *   JavaScript が動かないときは、確認なしで施設詳細へ戻る（入力の破棄は防げないが、戻ることはできる）。
 * ・戻り先の URL は、チーム横断 提案事項の案（/facilities/{施設ID}。D チームと合意前）。
 *   施設の id は D チームが確認したもの（URL の施設）を渡すので、ほかのサイトへ戻されることはない。
 * ・確認用モーダルは modal.php（kind confirm）で作り、modals ブロックに足す（</body> の直前にまとめて出る）。
 *   1 ページに 1 つだけ置く（id が重なるため）。
 * ・キャンセルのリンクには aria-haspopup="dialog" を付けない。入力がないときはモーダルを開かずに移動するため。
 */

$facilityIdText = isset($facilityId) && (is_int($facilityId) || is_string($facilityId)) ? (string)$facilityId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $facilityIdText)) {
    throw new InvalidArgumentException('専門家評価のキャンセルの facilityId には、施設の id（1 以上の整数）を指定してください。');
}
$formIdText = isset($formId) && is_string($formId) ? $formId : '';
if (!preg_match('/\A[A-Za-z][A-Za-z0-9_-]*\z/', $formIdText)) {
    throw new InvalidArgumentException(
        '専門家評価のキャンセルの formId には、フォームの id（英字で始まり、英数字・-・_ だけ）を指定してください。',
    );
}

// 戻り先（施設詳細。案：/facilities/{施設ID}）と、確認用モーダルの id
$backUrl = $this->Url->build('/facilities/' . $facilityIdText);
$modalId = 'expert-review-discard';

// 確認用モーダルの操作ボタン。左に「入力に戻る」（モーダルを閉じるだけ）、右に「破棄して戻る」（施設詳細へのリンク）。
// 「破棄して戻る」は移動なので、ボタンではなくリンクにする（modal_actions.php はフォームを送るボタン用のため、ここで足す）。
// 並び順と見た目の目印（modal__button--danger）は modal_actions.php と同じにする。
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
 * 【JavaScript】決定事項 20 の動き
 *   ・キャンセル（[data-discard-form]）を押したとき：data-discard-form の id のフォームに入力があるかを調べる。
 *     「入力がある」は、ページを開いたときの値から変わっているか（星評価の選択も含む。modal.php の kind input と同じ考え方）。
 *       入力なし：何もしない（リンクのとおり施設詳細へ戻る）
 *       入力あり：リンクの移動を止めて（preventDefault）、data-discard-modal の id の <dialog> を showModal() で開く
 *   ・入力があるまま別の画面へ移動する・タブを閉じるとき：[data-leave-guard] のフォームに入力があれば、
 *     beforeunload で、ブラウザー標準の確認を出す。
 *     ただし、そのフォームを送るとき（submit）と、「破棄して戻る」（[data-leave-confirmed]）を押したときは出さない
 *     （確認が二重に出ないようにするため）。
 * 【見た目】
 *   ・expert-review-cancel（キャンセルのリンク）。モック 20-review-expert.png の「キャンセル」のように、
 *     「投稿する」より目立たないボタンの形にする（副操作）
 *   ・「破棄して戻る」はリンクだが、modal__button--danger のボタンと同じ見た目にする
 */
?>
<a
    class="expert-review-cancel"
    href="<?= h($backUrl) ?>"
    data-discard-form="<?= h($formIdText) ?>"
    data-discard-modal="<?= h($modalId) ?>"
>キャンセル</a>
