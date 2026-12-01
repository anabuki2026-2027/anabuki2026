<?php
/*
 * 【このファイルは？】
 * 犬の同伴条件（犬の体格、利用できる場所、犬用の設備）の入力欄。項目ごとに「対応・条件付き・非対応・未確認」
 * （設備は「あり・なし・未確認」）を選ぶ。項目ごとと、まとまりごとの入力エラーも表示する。
 * 設計書 SCR-017 の FAC-007（犬の体格・利用可能場所・設備入力）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\DogConditions;

/**
 * @var \App\View\AppView $this
 * @var array<string, mixed>|null $values 入っている値（項目名 => 値）。省略すると、Form->create() に渡した Entity の値
 *   （入力エラーで戻ったときは、送られてきた値）を使う（FAC-009「エラー時：入力内容を保持」）
 * @var array<string, mixed>|null $errors 項目ごとのエラー（項目名 => 文字、または文字の配列）。
 *   省略すると、Form->create() に渡した Entity のエラー（B チームの入力チェックの結果）を使う
 * @var int|null $headingLevel 見出し「犬の同伴条件」の段（2～6）。省略すると 3。
 *   中の「犬の体格」などは、まとまり（fieldset）の名前（legend）なので、見出しにはしない
 */

/*
 * 使い方（運営管理者の施設登録・編集画面。SCR-017。templates/Admin/Facilities/edit.php の予定）：
 *
 *    設計書では、同伴条件は基本情報とは別の「保存する」で保存する（FAC-009）。そのため、別のフォームに置く。
 *    <?= $this->Form->create($facility) ?>
 *        <?= $this->element('facility_dog_conditions_inputs') ?>
 *        （この下に、リード条件・施設ルール・注意事項（FAC-008）の欄と、同伴条件の保存のボタン（FAC-009））
 *    <?= $this->Form->end() ?>
 *
 * values と errors を渡すのは、確認用のページなど、Entity がないときだけでよい。
 *
 * 【送る値】
 * | 項目               | 名前（仮）                       | 送る値                                         |
 * | 犬の体格 3 つ      | dog_size_small など              | yes（対応）・conditional（条件付き）・no（非対応）・unknown（未確認） |
 * | 利用できる場所 3 つ | dog_place_indoor など            | 同上                                           |
 * | 犬用の設備 4 つ    | dog_amenity_dog_run など         | yes（あり）・no（なし）・unknown（未確認）     |
 * ・名前と値は仮。B・F チームと決まったら、DogConditions の定数を書きかえる。
 * ・項目の値（small、terrace など）は、検索の条件（sizes[]・amenities[]）と同じ値にしている（FAC-007「検索連携」）。
 * ・値がないとき（まだ入力していないとき）と、正しくない値のときは、「未確認」を選んだ状態で出す。
 *   「非対応」「なし」は、はっきり選んだときだけにする（FAC-007「状態区分：受入不可、設備なし、未確認を
 *   単なる未選択で混同しないようにする」、チーム横断 提案事項「未入力の扱い」）。
 *   モック 24-shop-cond.png は、選んだものだけを塗るボタンだが、それだと「選ばない」が「非対応」か「未確認」か
 *   分からないので、項目ごとに状態を選ぶ形にしている（バリアフリー（facility_contact_inputs.php）と同じ形）。
 * ・状態の値が正しいか、組み合わせに矛盾がないかは、必ず B チームの入力チェックで確かめる（FAC-007「エラー時」）。
 *   項目 1 つのエラーは、その項目の名前（dog_size_small など）に入れると、その項目の下に出る。
 *   まとまり全体のエラー（矛盾など）は、dog_sizes・dog_places・dog_amenities（仮）に入れると、まとまりの説明の下に出る。
 *
 * 【まだ決まっていないこと】
 * ・どの組み合わせを矛盾とするか（例：体格が 3 つとも「非対応」なのに、場所が「対応」）。B チームと決める（SCR-017 No.7）。
 * ・施設管理画面（SCR-016）でも同伴条件を編集するか。編集するときは、この部品をそのまま使える。
 */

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

// まとまりごとの、項目・入力欄の名前・状態の選択肢・説明（FAC-007 の 3 つ）。
$groups = [
    'size' => [
        'title' => '犬の体格',
        'errorField' => 'dog_sizes',
        'items' => DogConditions::SIZES,
        'statuses' => DogConditions::ACCEPTANCES,
        'lead' => 'それぞれの大きさの犬を、受け入れるかを選んでください。',
    ],
    'place' => [
        'title' => '利用できる場所',
        'errorField' => 'dog_places',
        'items' => DogConditions::PLACES,
        'statuses' => DogConditions::ACCEPTANCES,
        'lead' => '犬と一緒に入れる場所を選んでください。公園など、屋外だけの施設で、その場所がないときは「非対応」にしてください。',
    ],
    'amenity' => [
        'title' => '犬用の設備',
        'errorField' => 'dog_amenities',
        'items' => DogConditions::AMENITIES,
        'statuses' => DogConditions::EQUIPMENTS,
        'lead' => '犬のために用意している設備を選んでください。',
    ],
];

// まとまりごとに、表示に使う値をまとめる。正しくない値・値がないときは「未確認」にする。
$groupViews = [];
foreach ($groups as $groupKey => $group) {
    $items = [];
    foreach ($group['items'] as $itemKey => $itemLabel) {
        $fieldName = match ($groupKey) {
            'size' => DogConditions::sizeField($itemKey),
            'place' => DogConditions::placeField($itemKey),
            default => DogConditions::amenityField($itemKey),
        };
        $messages = $errorsFor($fieldName);
        $currentStatus = $sourceValue($fieldName);
        // 状態の選択肢にある値か（体格・場所は 4 つ、設備は 3 つ。DogConditions の isValid… と同じ確かめ方）
        $isValidStatus = is_string($currentStatus) && array_key_exists($currentStatus, $group['statuses']);
        $inputId = 'facility-dog-' . $groupKey . '-' . str_replace('_', '-', $itemKey);
        $items[] = [
            'name' => $fieldName,
            'label' => $itemLabel,
            'id' => $inputId,
            'errorId' => $inputId . '-error',
            'errors' => $messages,
            'errorHtml' => implode('<br>', array_map('h', $messages)),
            'value' => $isValidStatus ? $currentStatus : DogConditions::UNKNOWN,
        ];
    }
    $groupMessages = $errorsFor($group['errorField']);
    $groupId = 'facility-dog-' . $groupKey;
    $groupViews[] = [
        'title' => $group['title'],
        'statuses' => $group['statuses'],
        'lead' => $group['lead'],
        'leadId' => $groupId . '-lead',
        'errorId' => $groupId . '-error',
        'errorHtml' => implode('<br>', array_map('h', $groupMessages)),
        'items' => $items,
    ];
}

/*
 * E チームにお願いすること：
 * 【見た目】モック 24-shop-cond.png の「犬の同伴条件」（ボタンの並びではなく、選択欄の並びにしている）
 *   ・facility-dog（欄全体）、__title（見出し「犬の同伴条件」）、__lead（全体の説明）
 *   ・facility-dog__group（まとまり 1 つ。fieldset）、__group-label（legend「犬の体格」など）、__group-lead（まとまりの説明）、
 *     __group-error（まとまり全体のエラー。空のときは見えないようにする（:empty））
 *     まとまりとまとまりの間に区切りの線（モックと同じ）
 *   ・facility-dog__row（項目の並び。広い画面では横に 3～4 つ、狭い画面では縦に並べる）
 *   ・項目 1 つの見た目は facility_basic_inputs.php と同じ facility-field（__label、__input、__error）
 * JavaScript はいらない。
 */
?>
<section class="facility-dog" aria-labelledby="facility-dog-title">
    <<?= $headingTag ?> class="facility-dog__title" id="facility-dog-title">犬の同伴条件</<?= $headingTag ?>>
    <p class="facility-dog__lead" id="facility-dog-lead">
        それぞれ選んでください。確かめていないときは「未確認」のままにしてください。
        「条件付き」は、ケージやカートに入れるなど、条件があれば受け入れるときに選びます。条件の中身は、施設ルールに書いてください。
        保存すると、施設の詳細画面と、検索の絞り込みに使われます。
    </p>

    <?php foreach ($groupViews as $group) : ?>
        <fieldset
            class="facility-dog__group"
            aria-describedby="<?= h($group['leadId'] . ' ' . $group['errorId']) ?>"
        >
            <legend class="facility-dog__group-label"><?= h($group['title']) ?></legend>
            <p class="facility-dog__group-lead" id="<?= h($group['leadId']) ?>"><?= h($group['lead']) ?></p>
            <?php // 中に空白を入れない（エラーがないときに :empty で見えなくするため） ?>
            <p class="facility-dog__group-error" id="<?= h($group['errorId']) ?>"><?= $group['errorHtml'] ?></p>
            <div class="facility-dog__row">
                <?php foreach ($group['items'] as $item) : ?>
                    <div class="facility-field">
                        <label class="facility-field__label" for="<?= h($item['id']) ?>"><?= h($item['label']) ?></label>
                        <?= $this->Form->select($item['name'], $group['statuses'], [
                            'id' => $item['id'],
                            'class' => 'facility-field__input',
                            'value' => $item['value'],
                            'aria-describedby' => 'facility-dog-lead ' . $item['errorId'],
                            'aria-invalid' => $item['errors'] !== [] ? 'true' : null,
                        ]) ?>
                        <p class="facility-field__error" id="<?= h($item['errorId']) ?>"><?= $item['errorHtml'] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </fieldset>
    <?php endforeach; ?>
</section>
