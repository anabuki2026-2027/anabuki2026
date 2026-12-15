<?php
/*
 * 【このファイルは？】
 * 新規会員登録の、会員区分（飼育者・非飼育者・犬アレルギー・専門家）を 1 つ選ぶ欄。
 * 選んだ区分が口コミに表示されることを選ぶ前に案内し、専門家は運営の確認が済むまで専門家評価を投稿できないことも出す。
 * 設計書 SCR-008 の REG-006（利用者カテゴリ選択）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\MemberCategories;

/**
 * @var \App\View\AppView $this
 * @var mixed $value 選ばれている区分の値（MemberCategories::LABELS の値）。
 *   省略すると、Form->create() に渡した Entity の値（入力エラーで戻ったときは、送られてきた値）を使う
 * @var array<int|string, string>|string|null $errors 区分の入力エラー（文字、または文字の配列）。
 *   省略すると、Form->create() に渡した Entity のエラー（B チームの入力チェックの結果）を使う
 */

/*
 * 使い方（新規会員登録画面のファイル。SCR-008。ニックネーム・メールアドレス・パスワードの入力欄の下に置く）：
 *
 *    <?= $this->Form->create($user) ?>
 *        （ニックネーム（REG-003）、メールアドレス（REG-004）、パスワード（REG-005）の入力欄）
 *        <?= $this->element('register_category_select') ?>
 *        （この下に、専門家の資格の入力欄（REG-007〜009）、規約の同意と登録のボタン（REG-011））
 *    <?= $this->Form->end() ?>
 *
 * value と errors を渡すのは、確認用のページなど、Entity がないときだけでよい（expert_viewpoint_inputs.php と同じ）。
 *
 * 【送る値】
 * ・項目の名前は MemberCategories::FIELD（category。仮）、値は MemberCategories::LABELS の値（owner など。仮）。
 * ・最初は、どれも選ばれていない（REG-006「初期値：未選択とし、利用者自身に選択させる」）。
 *   未選択のときも、同じ名前で空の値を送る（FormHelper が隠し項目を作る）。B チームの入力チェックで、
 *   「選ばれていない」と分かるようにするため。
 * ・画面にも required を付けるので、選ばずに送ろうとするとブラウザーが止める。ただし送る値は書きかえられるので、
 *   未選択と、選択肢にない値は、必ず B チームの入力チェックで止める（REG-006「エラー時」。MemberCategories::isValid() が使える）。
 * ・選択肢にない値が渡されたときは、どれも選ばれていない状態で出す。
 * ・専門家を選んでも、登録しただけでは専門家の権限は付けない（REG-006「専門家希望」、REG-013。B・D チーム）。
 *   この欄では、そのことを案内するだけ。
 *
 * 【専門家の資格の入力欄（REG-007。#273）】
 * ・専門家を選んだときだけ資格の入力欄を出す切りかえは、この部品には入れていない（別の Issue で作る）。
 *
 * 【入力のしかた（アクセシビリティ）】
 * ・<fieldset>（まとまり）と <legend>（まとまりの名前）で囲んだ、ふつうのラジオボタンにする。
 *   マウス・タッチ・キーボード（Tab で移って、矢印キーで選ぶ）のどれでも選べ、JavaScript がなくても使える。
 * ・ラジオボタンの名前（<label>）には、区分の名前と短い説明の両方を入れる。読み上げソフトは
 *   「飼育者 犬を飼っている、ラジオボタン、4 個中 1 番目」のように読む。
 * ・公開範囲の案内とエラーの場所は、まとまりに aria-describedby で結び付ける（expert_viewpoint_inputs.php と同じ）。
 *   専門家の注意は、専門家のラジオボタンに aria-describedby で結び付ける。
 *
 * 【入力エラー】
 * ・エラーは、選択肢の上（案内の下）に出す。エラーの場所は空のときも出しておく。
 * ・エラーがあるときは、ラジオボタンに aria-invalid="true" を付ける。
 * ・送ったあとに最初のエラーへ移る動き（REG-010）は、別の Issue で作る。
 */

$fieldName = MemberCategories::FIELD;
$idPrefix = 'register-category';
$hintId = $idPrefix . '-hint';
$errorId = $idPrefix . '-error';
$expertNoteId = $idPrefix . '-expert-note';

// エラーの文字を、文字の配列にそろえる（Entity の getErrors() は ['_required' => '文', ...] の形）。
$normalizeErrors = function (mixed $messages): array {
    if (is_string($messages)) {
        $messages = [$messages];
    }
    if (!is_array($messages)) {
        return [];
    }

    return array_values(array_filter(
        $messages,
        fn(mixed $message): bool => is_string($message) && trim($message) !== '',
    ));
};
$messages = isset($errors)
    ? $normalizeErrors($errors)
    : $normalizeErrors($this->Form->context()->error($fieldName));
// エラー表示の場所の中身（2 つ以上あるときは改行で区切る。admin_modal.php と同じ）
$errorHtml = implode('<br>', array_map('h', $messages));

// 選択肢。名前と説明を、別の目印の <span> に分けて入れる（文字は h() で囲んでから渡すので、escape は切る）。
$radioChoices = [];
foreach (MemberCategories::LABELS as $categoryValue => $categoryLabel) {
    $choice = [
        'value' => $categoryValue,
        'text' => '<span class="register-category__name">' . h($categoryLabel) . '</span>'
            . '<span class="register-category__description">'
            . h(MemberCategories::DESCRIPTIONS[$categoryValue]) . '</span>',
        'data-member-category' => $categoryValue,
    ];
    if ($categoryValue === MemberCategories::EXPERT) {
        $choice['aria-describedby'] = $expertNoteId;
    }
    $radioChoices[] = $choice;
}

$radioOptions = [
    'escape' => false,
    'required' => true,
    'label' => ['class' => 'register-category__option'],
    'aria-invalid' => $messages !== [] ? 'true' : null,
];
// value を渡されたときだけ、その値を使う（渡されないときは、Form->create() の Entity の値を FormHelper が使う）。
// 選択肢にない値は、未選択にする（null を渡すと Entity の値に戻るので、どれとも合わない空の文字にする）。
if (isset($value)) {
    $radioOptions['value'] = MemberCategories::isValid($value) ? $value : '';
}

/*
 * E チームにお願いすること（見た目。モック 08-register.png の REG-006 の赤枠）：
 *   ・register-category（欄全体。fieldset の枠線は消してよい）、__title（legend。「あなたに近いものを選んでください」。
 *     モックでは人の形のアイコン付き）、__hint（公開範囲の案内）
 *   ・register-category__options（選択肢の並び。PC は 2 列、スマートフォンは 1 列。SCR-008「レスポンシブ表示」）
 *   ・register-category__option（選択肢 1 つのカード。<label> の中に <input type="radio">）。
 *     ラジオボタンは消さずに見えないようにだけする（display: none にしない。キーボードと読み上げソフトで選べなくなるため）。
 *     選んだカード（:has(:checked) など）は、モックのように濃い色にし、色だけでなく印や太い枠でも分かるようにする。
 *     キーボードで移ったとき（:focus-visible）の枠も出す（REG-006 の E の担当「選択カードとフォーカス状態」）
 *   ・register-category__name（区分の名前）、__description（短い説明）
 *   ・data-member-category="owner" など（区分ごとのアイコンを付けるときの目印。モックでは犬・人・風・メダルの形）
 *   ・register-category__expert-note（専門家の注意。モックにはない。エラーと見まちがえない見た目にする）
 *   ・register-category__error（エラー。空のときは見えないようにする（:empty））。
 *     エラーがあるときは [aria-invalid="true"] で、色だけでなく枠や印でも分かるようにする
 */
?>
<fieldset class="register-category" aria-describedby="<?= h($hintId . ' ' . $errorId) ?>">
    <legend class="register-category__title">あなたに近いものを選んでください（必須）</legend>
    <p class="register-category__hint" id="<?= h($hintId) ?>">
        選んだ区分は、あなたが投稿した口コミに表示され、ほかの利用者も見ることができます。
    </p>
    <p class="register-category__error" id="<?= h($errorId) ?>"><?= $errorHtml ?></p>
    <div class="register-category__options">
        <?= $this->Form->radio($fieldName, $radioChoices, $radioOptions) ?>
    </div>
    <p class="register-category__expert-note" id="<?= h($expertNoteId) ?>">
        「<?= h(MemberCategories::LABELS[MemberCategories::EXPERT]) ?>」を選んだときは、資格の情報も入力してください。
        登録しただけでは専門家にはなりません。運営が資格の確認を終えるまでは、専門家評価は投稿できません。
    </p>
</fieldset>
