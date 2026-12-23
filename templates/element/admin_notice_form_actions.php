<?php
/*
 * 【このファイルは？】
 * お知らせの作成・編集フォームの下部の操作（キャンセルと保存のボタン）。キャンセルで入力があるときの、
 * 「入力内容を破棄しますか」の確認用モーダルも作る。保存のボタンには、処理中の表示と二重送信の防止の目印を付ける。
 * 設計書 SCR-021 の NOT-013（作成・編集フォーム共通操作）の「保存、キャンセル、未保存変更の破棄確認」「二重送信防止」にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\AdminSections;

/**
 * @var \App\View\AppView $this
 * @var string $formId お知らせのフォームの id（必須）。入力があるかを調べるフォームを、E チームの JavaScript に伝える
 * @var array<int, array<string, mixed>> $buttons 保存のボタン（必須。1 つ以上）。並びの順に出す。1 つずつ次の値を指定する
 *   - label（必須）：ボタンの文字（例：下書き保存）
 *   - name（必須）・value（必須）：どのボタンで送ったかをサーバーに伝える値（例：name status、value draft）
 *   - variant：primary（主操作）か secondary（副操作）。省略すると secondary
 * @var string|null $note 保存のボタンの説明（例：「下書き保存」では掲載されません。…）。ボタンの上に出す
 */

/*
 * 使い方：この部品は、お知らせのフォーム（admin_notice_form.php）が、フォームの中のいちばん下で呼ぶ。
 * 編集のフォーム（NOT-010）を作るときも、同じ部品を、編集のボタン（下書き保存・公開・非公開など）を渡して使う。
 *
 *    <?= $this->element('admin_notice_form_actions', [
 *        'formId' => 'admin-notice-form',
 *        'buttons' => [
 *            ['label' => '下書き保存', 'name' => 'status', 'value' => 'draft'],
 *            ['label' => '公開設定して保存', 'name' => 'status', 'value' => 'published', 'variant' => 'primary'],
 *        ],
 *        'note' => '「下書き保存」では掲載されません。…',
 *    ]) ?>
 *
 * 破棄の確認のモーダルの id が決まっている（admin-notice-discard）ので、1 ページに 1 つだけ置く。
 *
 * 【並びとキーボード（NOT-013「キーボード操作」）】
 * ・左から「キャンセル」、保存のボタン（buttons の順）。Tab キーでも、この順に移る。
 * ・すべて普通のリンクとボタンなので、Enter キー（ボタンは Space キーでも）で押せる。
 * ・入力欄で Enter キーを押して送ったときは、buttons の最初のボタンで送られる（HTML の決まり）。
 *   取り消しやすい操作（作成なら下書き保存）を最初に置く。
 *
 * 【キャンセルと入力途中の確認（C チーム決定事項 20。NOT-004・NOT-010 の「離脱時」）】
 * | 状況                                         | 動き                                               |
 * | 何も入力していない                           | 確認なしでお知らせの一覧へ戻る                     |
 * | 入力があり、キャンセルを押した               | 確認用モーダルで「入力内容を破棄しますか」と聞く   |
 * | 入力があり、別の画面へ移動する・タブを閉じる | ブラウザー標準の確認（beforeunload）を出す         |
 * | 保存のボタンを押した                         | 確認を出さない                                     |
 * ・「入力がある」は、ページを開いたときの値から変わっているか（編集のときは、保存済みの内容から変えていなければ「入力なし」）。
 * ・別の画面へ移動するときの確認には、<form> に data-leave-guard を付ける（admin_notice_form.php が付ける）。
 * ・キャンセルは、ふつうのリンク（<a>）にする。保存しない操作なので、フォームを送らない。
 *   JavaScript が動かないときは、確認なしでお知らせの一覧へ戻る（入力の破棄は防げないが、戻ることはできる）。
 * ・確認用モーダルは modal.php（kind confirm）で作り、modals ブロックに足す（</body> の直前にまとめて出る）。
 *   Escape キーと「入力に戻る」で閉じて、入力に戻れる（決定事項 4。フォーカスはキャンセルへ戻す。E チームの JavaScript）。
 * ・目印は口コミ・専門家評価のキャンセル（review_cancel.php・expert_review_cancel.php）と同じなので、E チームの同じ処理で動く。
 *
 * 【処理中の表示と二重送信の防止（NOT-013「二重送信防止」、NOT-009「重複送信」）】
 * ・保存のボタンに data-processing-label="保存中…" を付ける。送ったあとの動き（押したボタンの文字を変える、
 *   フォームに aria-busy="true" を付けて、もう一度の送信を止める、ほかの保存のボタンを押せなくする）は、
 *   templates/element/toast_region.php の決まりで、E チームの JavaScript が行う。
 * ・ボタンに disabled は付けない。送る前に disabled にすると、押したボタンの name・value（公開状態）が送られなくなるため。
 * ・画面で止めるのは、使いやすくするため。JavaScript が動かないときや、ブラウザーの「戻る」で送り直されたときにも
 *   2 件登録されないようにするのは、サーバー（D・B チーム。NOT-009 の D の担当）が行う。
 *
 * 【モーダルで作成・編集するとき（NOT-013「モーダル採用時」）】
 * ・今は別画面で作る案（admin_notice_form.php の【画面の形】）なので、使っていない。
 *   モーダルにすると決まったら、管理画面共通モーダル（admin_modal.php）の決まり（フォーカスを中に保つ、
 *   閉じたら開いたボタンへ戻す、Escape キーで閉じる）に合わせて作り直す。
 */

$formIdText = isset($formId) && is_string($formId) ? $formId : '';
if (!preg_match('/\A[A-Za-z][A-Za-z0-9_-]*\z/', $formIdText)) {
    throw new InvalidArgumentException(
        'お知らせのフォームの操作の formId には、フォームの id（英字で始まり、英数字・-・_ だけ）を指定してください。',
    );
}

// 保存のボタンの指定を確かめて、表示に使う形にそろえる。
$buttonList = [];
foreach (isset($buttons) && is_array($buttons) ? array_values($buttons) : [] as $index => $button) {
    $number = $index + 1;
    $button = is_array($button) ? $button : [];
    $label = isset($button['label']) && is_string($button['label']) ? trim($button['label']) : '';
    $name = isset($button['name']) && is_string($button['name']) ? $button['name'] : '';
    $value = isset($button['value']) && is_scalar($button['value']) ? (string)$button['value'] : '';
    if ($label === '' || !preg_match('/\A[A-Za-z][A-Za-z0-9_]*\z/', $name) || $value === '') {
        throw new InvalidArgumentException(
            "お知らせのフォームの操作の buttons の {$number} 番目には、label・name・value を指定してください。",
        );
    }
    $buttonList[] = [
        'label' => $label,
        'name' => $name,
        'value' => $value,
        'variant' => ($button['variant'] ?? 'secondary') === 'primary' ? 'primary' : 'secondary',
    ];
}
if ($buttonList === []) {
    throw new InvalidArgumentException('お知らせのフォームの操作の buttons には、保存のボタンを 1 つ以上指定してください。');
}
$noteText = isset($note) && is_string($note) ? trim($note) : '';
$noteId = $formIdText . '-save-note';

// キャンセルで戻る先（お知らせの一覧。案：/admin/notices）と、破棄の確認のモーダルの id。
// URL は、お知らせ管理の URL（AdminSections。チーム横断 提案事項の案）。admin_notice_create_link.php と同じ。
$listHref = $this->Url->build(AdminSections::url(AdminSections::NOTICES));
$discardModalId = 'admin-notice-discard';

// 破棄の確認のモーダル。口コミのキャンセル（review_cancel.php）と同じ形にする。
// 左に「入力に戻る」（モーダルを閉じるだけ）、右に「破棄して戻る」（お知らせの一覧へのリンク）。
$discardActions = $this->element('modal_actions', ['cancel' => '入力に戻る'])
    . '<a class="modal__button modal__button--danger" href="' . h($listHref) . '" data-leave-confirmed>'
    . '破棄して戻る</a>';
$this->append('modals', $this->element('modal', [
    'id' => $discardModalId,
    'title' => '入力内容を破棄しますか',
    'description' => '入力した内容は保存されません。お知らせの一覧に戻ります。',
    'actions' => $discardActions,
    'kind' => 'confirm',
]));

/*
 * E チームにお願いすること：
 * 【見た目】（NOT-013 の E の担当「入力状態、エラー、操作ボタン、各画面幅の表示を設計する」）
 *   ・admin-notice-form__save-note（保存のボタンの説明）
 *   ・admin-notice-form__actions（下部のボタンの並び）。モック 36-notice-create-popup.png のように右寄せの横並び。
 *     狭い画面では、指で押しやすいように縦並びにしてよい
 *   ・admin-notice-form__cancel（キャンセルのリンク。目立たない副操作の形）
 *   ・admin-notice-form__save（保存のボタン）。--secondary と --primary で強さを変える
 *   ・処理中（フォームの [aria-busy="true"]、ボタンの [aria-disabled="true"]）は、押せないことが分かる見た目にする
 *   ・「破棄して戻る」はリンクだが、modal__button--danger のボタンと同じ見た目にする（review_cancel.php と同じ）
 * 【JavaScript】
 *   ・入力途中の確認（決定事項 20）：[data-leave-guard] のフォーム、[data-discard-form] のキャンセル、
 *     [data-leave-confirmed] の「破棄して戻る」。口コミ・専門家評価と同じ処理で動くようにしてほしい
 *   ・処理中の表示と二重送信の防止：保存のボタンの data-processing-label（toast_region.php の決まり）
 */
?>
<?php if ($noteText !== '') : ?>
    <p class="admin-notice-form__save-note" id="<?= h($noteId) ?>"><?= h($noteText) ?></p>
<?php endif; ?>
<div class="admin-notice-form__actions">
    <a
        class="admin-notice-form__cancel"
        href="<?= h($listHref) ?>"
        data-discard-form="<?= h($formIdText) ?>"
        data-discard-modal="<?= h($discardModalId) ?>"
    >キャンセル</a>
    <?php foreach ($buttonList as $button) : ?>
        <button
            type="submit"
            class="admin-notice-form__save admin-notice-form__save--<?= h($button['variant']) ?>"
            name="<?= h($button['name']) ?>"
            value="<?= h($button['value']) ?>"
            <?= $noteText !== '' ? 'aria-describedby="' . h($noteId) . '"' : '' ?>
            data-processing-label="保存中…"
        ><?= h($button['label']) ?></button>
    <?php endforeach; ?>
</div>
