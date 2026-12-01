<?php
/*
 * 【このファイルは？】
 * 施設の基本情報（施設名・カテゴリ・紹介文）の入力欄。文字数と、項目ごとの入力エラーも表示する。
 * 設計書 SCR-016 の SHOP-008（施設基本情報・営業時間入力）の「基本情報」にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var array<string, string> $categories カテゴリの選択肢（値 => 名前。必須）。運営が決めたカテゴリを D チームが渡す
 *   （SHOP-008「カテゴリ：運営が定義した施設カテゴリから 1 つ選択」）。例：['cafe' => 'カフェ', 'restaurant' => 'レストラン']
 * @var array<string, mixed>|null $values 入っている値（項目名 => 値）。省略すると、Form->create() に渡した Entity の値
 *   （入力エラーで戻ったときは、送られてきた値）を使う（SHOP-008「初期値」「エラー時：入力内容を保持」）
 * @var array<string, mixed>|null $errors 項目ごとのエラー（項目名 => 文字、または文字の配列）。
 *   省略すると、Form->create() に渡した Entity のエラー（B チームの入力チェックの結果）を使う
 * @var int|null $headingLevel 見出し「基本情報」の段（2～6）。省略すると 3
 *   （施設管理画面の h1、項目「施設情報・営業時間」の h2 の下）
 */

/*
 * 使い方（施設管理画面の「施設情報・営業時間」。SCR-016。フォームの中の、いちばん上に置く）：
 *
 *    <?= $this->Form->create($facility) ?>
 *        <?= $this->element('facility_basic_inputs', ['categories' => $categories]) ?>
 *        <?= $this->element('facility_hours_inputs') ?>
 *        <?= $this->element('facility_contact_inputs') ?>
 *        （この下に、保存のボタン（SHOP-010））
 *    <?= $this->Form->end() ?>
 *
 * values と errors を渡すのは、確認用のページなど、Entity がないときだけでよい（expert_comment_input.php と同じ）。
 *
 * 【送る値】
 * | 項目     | 名前（仮）  | 条件（SHOP-008）            |
 * | 施設名   | name        | 必須、40 文字以内           |
 * | カテゴリ | category    | 必須、選択肢から 1 つ       |
 * | 紹介文   | description | 必須、300 文字以内          |
 * ・名前は仮。B・F チームの項目名が決まったら、下の $fields を書きかえる。
 * ・画面にも required と maxlength を付けるが、これは使いやすくするため。送る値は書きかえられるので、
 *   正しさ（必須、文字数、選択肢にあるカテゴリか）は必ず B チームの入力チェックで確かめる（SHOP-008 の B の担当）。
 * ・紹介文の改行は、ブラウザーが「\r\n」（2 文字）で送る。画面は改行を 1 文字で数えるので、B チームの入力チェックでも、
 *   改行を「\n」にそろえてから数えてもらう（expert_comment_input.php と同じ）。
 */

// 項目ごとの名前（仮）・画面の名前・最大の文字数（SHOP-008。B チームの入力チェックと同じ値）。
$fields = [
    'name' => ['name' => 'name', 'label' => '施設名', 'max' => 40],
    'category' => ['name' => 'category', 'label' => 'カテゴリ', 'max' => null],
    'description' => ['name' => 'description', 'label' => '紹介文', 'max' => 300],
];

$categoryOptions = [];
if (isset($categories) && is_array($categories)) {
    foreach ($categories as $categoryValue => $categoryLabel) {
        if (is_string($categoryLabel) && trim($categoryLabel) !== '') {
            $categoryOptions[(string)$categoryValue] = $categoryLabel;
        }
    }
}
if ($categoryOptions === []) {
    throw new InvalidArgumentException('施設の基本情報の categories には、カテゴリの選択肢（値 => 名前）を指定してください。');
}

$headingLevelValue = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6
    ? $headingLevel
    : 3;
$headingTag = 'h' . $headingLevelValue;
$hasValues = isset($values) && is_array($values);
$errorSource = isset($errors) && is_array($errors) ? $errors : null;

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

// 項目ごとに、表示に使う値をまとめる。
$items = [];
foreach ($fields as $key => $field) {
    $messages = $errorSource !== null
        ? $normalizeErrors($errorSource[$field['name']] ?? null)
        : $normalizeErrors($this->Form->context()->error($field['name']));
    $currentValue = $hasValues ? ($values[$field['name']] ?? null) : $this->Form->getSourceValue($field['name']);
    $inputId = 'facility-' . $key;
    $items[$key] = $field + [
        'id' => $inputId,
        'errorId' => $inputId . '-error',
        'errors' => $messages,
        // エラー表示の場所の中身（2 つ以上あるときは改行で区切る。admin_modal.php と同じ）
        'errorHtml' => implode('<br>', array_map('h', $messages)),
        'value' => is_scalar($currentValue) ? (string)$currentValue : '',
    ];
}
$name = $items['name'];
$category = $items['category'];
$description = $items['description'];
$descriptionCountId = $description['id'] . '-count';
$descriptionLength = mb_strlen(str_replace("\r\n", "\n", $description['value']));

/*
 * E チームにお願いすること：
 * 【見た目】モック 23-shop-info.png の「基本情報」
 *   ・facility-basic（欄全体）、__title（見出し「基本情報」）
 *   ・facility-basic__row（施設名とカテゴリ。広い画面では横に 2 つ並べ、狭い画面では縦に並べる）
 *   ・facility-field（項目 1 つ）、__label、__hint（文字数の案内）、__input（入力欄・選択欄・複数行の入力欄）
 *   ・facility-field__count（「〇 / 300 文字」。入力欄の右下）
 *   ・facility-field__error（エラー。空のときは見えないようにする（:empty））。
 *     エラーがあるときは [aria-invalid="true"] の入力欄を、色だけでなく枠や印でも分かるようにする
 * 【JavaScript】紹介文の文字数を入力に合わせて数え直す
 *   ・専門家コメント（expert_comment_input.php）と同じ目印（data-char-count-input、data-char-count-current、
 *     data-char-count-max）にしているので、同じ処理で動くようにしてほしい。改行は 1 文字として数える
 */
?>
<section class="facility-basic" aria-labelledby="facility-basic-title">
    <<?= $headingTag ?> class="facility-basic__title" id="facility-basic-title">基本情報</<?= $headingTag ?>>

    <div class="facility-basic__row">
        <div class="facility-field">
            <label class="facility-field__label" for="<?= h($name['id']) ?>"><?= h($name['label']) ?>（必須）</label>
            <p class="facility-field__hint" id="<?= h($name['id']) ?>-hint"><?= h($name['max']) ?> 文字以内</p>
            <?= $this->Form->text($name['name'], [
                'id' => $name['id'],
                'class' => 'facility-field__input',
                'value' => $name['value'],
                'required' => true,
                'maxlength' => $name['max'],
                'autocomplete' => 'organization',
                'aria-describedby' => $name['id'] . '-hint ' . $name['errorId'],
                'aria-invalid' => $name['errors'] !== [] ? 'true' : null,
            ]) ?>
            <p class="facility-field__error" id="<?= h($name['errorId']) ?>"><?= $name['errorHtml'] ?></p>
        </div>

        <div class="facility-field">
            <label class="facility-field__label" for="<?= h($category['id']) ?>">
                <?= h($category['label']) ?>（必須）
            </label>
            <?= $this->Form->select($category['name'], $categoryOptions, [
                'id' => $category['id'],
                'class' => 'facility-field__input',
                'value' => $category['value'],
                'empty' => '選んでください',
                'required' => true,
                'aria-describedby' => $category['errorId'],
                'aria-invalid' => $category['errors'] !== [] ? 'true' : null,
            ]) ?>
            <p class="facility-field__error" id="<?= h($category['errorId']) ?>"><?= $category['errorHtml'] ?></p>
        </div>
    </div>

    <div class="facility-field">
        <label class="facility-field__label" for="<?= h($description['id']) ?>">
            <?= h($description['label']) ?>（必須）
        </label>
        <p class="facility-field__hint" id="<?= h($description['id']) ?>-hint">
            お店の特徴や、犬と過ごせる場所の様子を、<?= h($description['max']) ?> 文字以内で書いてください。
            施設の詳細画面に、そのまま表示されます。
        </p>
        <?= $this->Form->textarea($description['name'], [
            'id' => $description['id'],
            'class' => 'facility-field__input',
            'value' => $description['value'],
            'rows' => 4,
            'required' => true,
            'maxlength' => $description['max'],
            'aria-describedby' => implode(' ', [
                $description['id'] . '-hint',
                $descriptionCountId,
                $description['errorId'],
            ]),
            'aria-invalid' => $description['errors'] !== [] ? 'true' : null,
            'data-char-count-input' => $descriptionCountId,
        ]) ?>
        <p
            class="facility-field__count"
            id="<?= h($descriptionCountId) ?>"
            data-char-count-max="<?= h($description['max']) ?>"
        >
            <span data-char-count-current><?= h($descriptionLength) ?></span> / <?= h($description['max']) ?> 文字
        </p>
        <p class="facility-field__error" id="<?= h($description['errorId']) ?>"><?= $description['errorHtml'] ?></p>
    </div>
</section>
