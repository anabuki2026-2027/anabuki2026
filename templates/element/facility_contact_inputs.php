<?php
/*
 * 【このファイルは？】
 * 施設の連絡先・アクセス（電話番号・予算・アクセス）と、バリアフリー情報（車いす対応トイレ、エレベーター、
 * 補助犬向け案内）の入力欄。項目ごとの入力エラーも表示する。
 * 設計書 SCR-016 の SHOP-009（連絡先・アクセス・バリアフリー入力）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\BarrierFree;

/**
 * @var \App\View\AppView $this
 * @var array<string, mixed>|null $values 入っている値（項目名 => 値）。省略すると、Form->create() に渡した Entity の値
 *   （入力エラーで戻ったときは、送られてきた値）を使う（SHOP-009「エラー時：入力内容を保持」）
 * @var array<string, mixed>|null $errors 項目ごとのエラー（項目名 => 文字、または文字の配列）。
 *   省略すると、Form->create() に渡した Entity のエラー（B チームの入力チェックの結果）を使う
 * @var int|null $headingLevel 見出し「連絡先・アクセス」「バリアフリー」の段（2～6）。省略すると 3
 *   （施設管理画面の h1、項目「施設情報・営業時間」の h2 の下。facility_basic_inputs.php と同じ）
 */

/*
 * 使い方（施設管理画面の「施設情報・営業時間」。SCR-016。同じフォームの中で、営業時間の下に置く）：
 *
 *    <?= $this->Form->create($facility) ?>
 *        <?= $this->element('facility_basic_inputs', ['categories' => $categories]) ?>
 *        <?= $this->element('facility_hours_inputs') ?>
 *        <?= $this->element('facility_contact_inputs') ?>
 *        （この下に、保存のボタン（SHOP-010））
 *    <?= $this->Form->end() ?>
 *
 * values と errors を渡すのは、確認用のページなど、Entity がないときだけでよい。
 *
 * 【送る値】
 * | 項目             | 名前（仮）                     | 条件（SHOP-009）                         |
 * | 電話番号         | phone                          | 任意、20 文字以内                        |
 * | 予算             | budget                         | 任意、40 文字以内                        |
 * | アクセス         | access                         | 任意、60 文字以内                        |
 * | バリアフリー 3 つ | barrier_free_toilet など       | yes（あり）・no（なし）・unknown（未確認） |
 * ・名前は仮。B・F チームの項目名が決まったら、下の $fields と BarrierFree を書きかえる。
 * ・バリアフリーは、値がないとき（まだ入力していないとき）は「未確認」を選んだ状態で出す。
 *   「なし」は、利用者がはっきり選んだときだけにする（チーム横断 提案事項「未入力の扱い」の案）。
 * ・画面にも maxlength を付けるが、これは使いやすくするため。送る値は書きかえられるので、正しさ（文字数、
 *   電話番号の形、状態の値）は必ず B チームの入力チェックで確かめる（SHOP-009 の B の担当）。
 *
 * 【まだ決まっていないこと】
 * ・電話番号の形（SHOP-009「許可する形式は実装前に確認する」）。画面では形を止めず、案内だけを出す。
 *   施設詳細の発信のリンク（facility_phone.php）は、区切りの記号を除いて 0 で始まる 10・11 けた、
 *   または +81 で始まる番号だけを有効としているので、B チームの入力チェックも同じ形にそろえてもらう。
 * ・住所・位置情報を施設管理者が変更できるか（SCR-016 No.9）。決まるまでは、この部品に入力欄を置かない
 *   （チーム横断 提案事項では、住所・座標は運営管理者だけが変更する案）。
 */

// 文字の項目の名前（仮）・画面の名前・最大の文字数（SHOP-009。B チームの入力チェックと同じ値）・案内・入力の種類。
$fields = [
    'phone' => [
        'name' => 'phone',
        'label' => '電話番号',
        'max' => 20,
        'type' => 'tel',
        'hint' => '例：03-0000-1001。半角の数字とハイフンで入力してください。'
            . 'お客様は、施設の詳細画面でタップすると、そのまま電話をかけられます。'
            . '電話番号の形でないときは、施設の詳細画面に「問い合わせ先未登録」と表示されます。',
    ],
    'budget' => [
        'name' => 'budget',
        'label' => '予算',
        'max' => 40,
        'type' => 'text',
        'hint' => '例：1,000～1,500円',
    ],
    'access' => [
        'name' => 'access',
        'label' => 'アクセス',
        'max' => 60,
        'type' => 'text',
        'hint' => '例：渋谷駅から徒歩8分',
    ],
];

$headingLevelValue = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6
    ? $headingLevel
    : 3;
$headingTag = 'h' . $headingLevelValue;
$hasValues = isset($values) && is_array($values);
$errorSource = isset($errors) && is_array($errors) ? $errors : null;

// 入っている値を取り出す（values を渡されなければ、FormHelper が使う値）。
$sourceValue = fn(string $fieldName): mixed => $hasValues
    ? ($values[$fieldName] ?? null)
    : $this->Form->getSourceValue($fieldName);

// エラーの文字を、文字の配列にそろえる（Entity の getErrors() は ['_required' => '文', ...] の形）。
$errorsFor = function (string $fieldName) use ($errorSource): array {
    $messages = $errorSource !== null ? ($errorSource[$fieldName] ?? null) : $this->Form->context()->error($fieldName);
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

// 文字の項目ごとに、表示に使う値をまとめる。
$textItems = [];
foreach ($fields as $key => $field) {
    $messages = $errorsFor($field['name']);
    $currentValue = $sourceValue($field['name']);
    $inputId = 'facility-' . $key;
    $textItems[] = $field + [
        'id' => $inputId,
        'hintId' => $inputId . '-hint',
        'errorId' => $inputId . '-error',
        'errors' => $messages,
        // エラー表示の場所の中身（2 つ以上あるときは改行で区切る。admin_modal.php と同じ）
        'errorHtml' => implode('<br>', array_map('h', $messages)),
        'value' => is_scalar($currentValue) ? (string)$currentValue : '',
    ];
}

// バリアフリーの項目ごとに、表示に使う値をまとめる。正しくない値・値がないときは「未確認」にする。
$barrierItems = [];
foreach (BarrierFree::ITEMS as $itemKey => $itemLabel) {
    $fieldName = BarrierFree::fieldName($itemKey);
    $messages = $errorsFor($fieldName);
    $currentStatus = $sourceValue($fieldName);
    $inputId = 'facility-barrier-free-' . $itemKey;
    $barrierItems[] = [
        'name' => $fieldName,
        'label' => $itemLabel,
        'id' => $inputId,
        'errorId' => $inputId . '-error',
        'errors' => $messages,
        'errorHtml' => implode('<br>', array_map('h', $messages)),
        'value' => BarrierFree::isValidStatus($currentStatus) ? $currentStatus : BarrierFree::UNKNOWN,
    ];
}

/*
 * E チームにお願いすること（見た目。モック 23-shop-info.png の「電話」「そのほか」）：
 *   ・facility-contact（連絡先・アクセスの欄）と facility-barrier-free（バリアフリーの欄）。
 *     上の営業時間との間、2 つの欄の間に区切りの線。__title は見出し
 *   ・facility-contact__row、facility-barrier-free__row（項目の並び。広い画面では横に 2 つずつ、狭い画面では縦に並べる。
 *     モックでは、電話番号は 1 つで半分の幅、予算とアクセスが横並び、バリアフリーの 3 つは 2 つと 1 つ）
 *   ・facility-barrier-free__lead（バリアフリーの説明の文）
 *   ・項目 1 つの見た目は facility_basic_inputs.php と同じ facility-field（__label、__hint、__input、__error）
 * JavaScript はいらない。
 */
?>
<section class="facility-contact" aria-labelledby="facility-contact-title">
    <<?= $headingTag ?> class="facility-contact__title" id="facility-contact-title">連絡先・アクセス</<?= $headingTag ?>>
    <div class="facility-contact__row">
        <?php foreach ($textItems as $item) : ?>
            <div class="facility-field">
                <label class="facility-field__label" for="<?= h($item['id']) ?>"><?= h($item['label']) ?>（任意）</label>
                <p class="facility-field__hint" id="<?= h($item['hintId']) ?>">
                    <?= h($item['hint']) ?>（<?= h($item['max']) ?> 文字以内）
                </p>
                <?= $this->Form->text($item['name'], [
                    'type' => $item['type'],
                    'id' => $item['id'],
                    'class' => 'facility-field__input',
                    'value' => $item['value'],
                    'maxlength' => $item['max'],
                    // 施設の情報なので、入力する人自身の電話番号などをブラウザーに自動で入れさせない
                    'autocomplete' => 'off',
                    'aria-describedby' => $item['hintId'] . ' ' . $item['errorId'],
                    'aria-invalid' => $item['errors'] !== [] ? 'true' : null,
                ]) ?>
                <p class="facility-field__error" id="<?= h($item['errorId']) ?>"><?= $item['errorHtml'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="facility-barrier-free" aria-labelledby="facility-barrier-free-title">
    <<?= $headingTag ?> class="facility-barrier-free__title" id="facility-barrier-free-title">バリアフリー</<?= $headingTag ?>>
    <p class="facility-barrier-free__lead" id="facility-barrier-free-lead">
        それぞれ「あり」「なし」「未確認」から選んでください。確かめていないときは「未確認」のままにしてください。
        施設の詳細画面と、検索の条件に使われます。
    </p>
    <div class="facility-barrier-free__row">
        <?php foreach ($barrierItems as $item) : ?>
            <div class="facility-field">
                <label class="facility-field__label" for="<?= h($item['id']) ?>"><?= h($item['label']) ?></label>
                <?= $this->Form->select($item['name'], BarrierFree::STATUSES, [
                    'id' => $item['id'],
                    'class' => 'facility-field__input',
                    'value' => $item['value'],
                    'aria-describedby' => 'facility-barrier-free-lead ' . $item['errorId'],
                    'aria-invalid' => $item['errors'] !== [] ? 'true' : null,
                ]) ?>
                <p class="facility-field__error" id="<?= h($item['errorId']) ?>"><?= $item['errorHtml'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
