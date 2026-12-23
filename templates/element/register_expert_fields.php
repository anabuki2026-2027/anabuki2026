<?php
/*
 * 【このファイルは？】
 * 新規会員登録の、専門家の資格の入力欄を入れる枠。資格の確認（審査）の案内を出し、
 * 会員区分で「専門家」を選んだときだけ表示する切りかえと、入力を消すときの確認のための目印・確認用モーダルを持つ。
 * 設計書 SCR-008 の REG-007（有識者資格入力欄の表示切替）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\MemberCategories;

/**
 * @var \App\View\AppView $this
 * @var string|null $fields 枠の中に入れる、資格の入力欄の HTML（資格の種類・級（REG-008）、認定番号（REG-009））。
 *   そのまま表示するので、値は呼び出す側で h() で囲んでおく（modal.php の body と同じ）。省略すると、案内だけを出す
 */

/*
 * 使い方（新規会員登録画面のファイル。SCR-008。会員区分の選択欄のすぐ下に置く。フォームの中に置く）：
 *
 *    <?= $this->Form->create($user) ?>
 *        （ニックネーム・メールアドレス・パスワードの入力欄）
 *        <?= $this->element('register_category_select') ?>
 *        <?= $this->element('register_expert_fields', [
 *            'fields' => $this->element('（資格の種類・級、認定番号の入力欄。REG-008・009。まだない）'),
 *        ]) ?>
 *        （規約の同意と、登録のボタン（REG-011））
 *    <?= $this->Form->end() ?>
 *
 * ・資格の種類・級（REG-008）と認定番号（REG-009）の入力欄は、主担当が B チームで、C の Issue にないので、
 *   この部品には入れていない。作るときは fields に渡す。
 * ・証明資料のファイルの欄は置かない（チーム横断 提案事項「専門家の資格」：証明は認定番号の入力だけ。A・D と合意前）。
 *
 * 【表示の切りかえ（REG-007「表示条件」「非表示時」）】
 * ・HTML では、枠はいつも見える状態で出す（hidden を付けない）。JavaScript が動かないときも、専門家を選んだ人が
 *   入力できるようにするため。そのときのために、「専門家を選んだ方だけ入力してください」の案内を出しておく。
 * ・E チームの JavaScript が、会員区分の選択に合わせて、枠の hidden と disabled を付け外しする（下の「E チームにお願いすること」）。
 *   <fieldset> に disabled を付けると、中の入力欄の値は送られず、ブラウザーの入力チェック（required など）もされない。
 * ・資格の情報を登録しないこと（REG-007「非表示時：資格情報を登録対象に含めない」）は、画面だけでは守れない
 *   （JavaScript が動かないとき、送る値を書きかえたときに、値が送られてくる）。
 *   会員区分が専門家でないときは、送られてきた資格の情報を使わないよう、D チームにお願いする（REG-007 の D の担当）。
 * ・枠の中の入力欄には、required を付けない（JavaScript が動かないとき、専門家以外の人が登録できなくなるため）。
 *   「専門家を選んだときは必須」（REG-008・009「入力条件」）は、B チームの入力チェックで確かめる。
 *
 * 【入力を消すときの確認（REG-007「切替時：入力済み値を破棄する場合は利用者へ確認する」）】
 * ・確認用モーダルは modal.php（kind confirm）で作り、modals ブロックに足す（</body> の直前にまとめて出る）。
 *   1 ページに 1 つだけ置く（id が重なるため）。
 * ・ボタンは、左に「『専門家』のままにする」（モーダルを閉じるだけ）、右に「消して区分を変える」（危険操作の見た目）。
 * ・入力がないときは、確認を出さずに切りかえる（C チーム決定事項 20 と同じ考え方）。
 */

$expertValue = MemberCategories::EXPERT;
$expertLabel = MemberCategories::LABELS[$expertValue];
$fieldsetId = 'register-expert';
$modalId = 'register-expert-discard';
$fieldsHtml = isset($fields) && is_string($fields) ? trim($fields) : '';

// 確認用モーダル。「消して区分を変える」は JavaScript で動かすボタンなので、modal_actions.php の外で足す
// （modal_actions.php は data-* の目印を付けられないため。expert_review_cancel.php の「破棄して戻る」と同じ）。
// 並び順と見た目の目印（modal__button--danger）は modal_actions.php と同じにする。
$modalActions = $this->element('modal_actions', ['cancel' => '「' . $expertLabel . '」のままにする'])
    . '<button type="button" class="modal__button modal__button--danger" data-register-expert-discard-confirm>'
    . '消して区分を変える</button>';

$this->append('modals', $this->element('modal', [
    'id' => $modalId,
    'title' => '入力した資格の情報を消しますか',
    'description' => '「' . $expertLabel . '」以外の区分を選ぶと、入力した資格の情報は登録されず、消えます。',
    'actions' => $modalActions,
    'kind' => 'confirm',
]));

/*
 * E チームにお願いすること：
 * 【JavaScript】REG-007 の動き（この枠は [data-register-expert]）
 *   ・ページを開いたときと、会員区分を選び直したとき：同じフォームの、name が data-register-expert-field の値
 *     （category）のラジオボタンを見る。選ばれている値が data-register-expert-value の値（expert）なら、
 *     枠の hidden と disabled を外す。それ以外（未選択も含む）なら、枠に hidden と disabled を付ける。
 *     入力エラーで戻ったときも、専門家が選ばれていれば開いた状態になる（サーバーが選んだ状態で出すため）。
 *   ・専門家から別の区分に選び直したとき：
 *       枠の中に入力がない：そのまま閉じる（hidden・disabled を付ける）
 *       枠の中に入力がある：選び直しを取り消して専門家の選択に戻し、data-register-expert-modal の id の <dialog> を
 *         showModal() で開く。「入力がある」は、ページを開いたときの値から変わっているか、入力エラーで戻ったときに
 *         値が入っているか（選択も含む）
 *         ・「『専門家』のままにする」（data-modal-cancel）：閉じるだけ。専門家が選ばれたまま、入力も残る
 *         ・「消して区分を変える」（data-register-expert-discard-confirm）：枠の中の入力を空にし、利用者が選んだ区分を
 *           選び直して、枠を閉じる（hidden・disabled）。モーダルを閉じたあと、選んだ区分のラジオボタンへフォーカスを移す
 *   ・開いたときに、フォーカスを枠へ動かさない（利用者は区分を選んでいる途中のため。枠は区分の欄のすぐ後ろにあるので、
 *     Tab で次に移ると枠の中に入る）
 *   ・CSS の :has() だけで見せる・隠すこともできるが、そのときも disabled の付け外しは JavaScript で行う
 *     （disabled がないと、隠れた欄の値が送られるため）
 * 【見た目】モック 10-register-expert.png の REG-007 の赤枠の下の「認定資格の登録」
 *   ・register-expert（枠全体。fieldset の枠線は、モックのような角の丸い枠にしてよい）、__title（legend。「資格の登録」）
 *   ・register-expert__lead（専門家を選んだ方だけ入力する案内。JavaScript が動くときは、専門家を選んだときだけ見えるので、
 *     目立たない小さい文字でよい）、__review（審査の案内）、__fields（入力欄の場所。REG-008・009 の欄が入る）
 *   ・「消して区分を変える」は modal__button--danger のボタンと同じ見た目
 */
?>
<fieldset
    class="register-expert"
    id="<?= h($fieldsetId) ?>"
    data-register-expert
    data-register-expert-field="<?= h(MemberCategories::FIELD) ?>"
    data-register-expert-value="<?= h($expertValue) ?>"
    data-register-expert-modal="<?= h($modalId) ?>"
>
    <legend class="register-expert__title">資格の登録</legend>
    <p class="register-expert__lead">
        会員区分で「<?= h($expertLabel) ?>」を選んだ方だけ入力してください。
        ほかの区分を選んだときは、ここに入力した内容は登録されません。
    </p>
    <p class="register-expert__review">
        入力した資格は、運営が確認します。確認が終わるまでは「確認待ち」となり、専門家評価は投稿できません。
        資格の情報は、ほかの利用者には公開されません。
    </p>
    <?php if ($fieldsHtml !== '') : ?>
        <div class="register-expert__fields">
            <?= $fieldsHtml ?>
        </div>
    <?php endif; ?>
</fieldset>
