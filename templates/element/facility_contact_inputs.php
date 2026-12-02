<?php
/*
 * 【このファイルは？】
 * 施設の連絡先・アクセス（電話番号・予算・アクセス）と、バリアフリー情報（車いす対応トイレ、エレベーター、
 * 補助犬向け案内）の入力欄。項目ごとの入力エラーも表示する。
 * 運営管理者の画面では、住所（都道府県・市区町村・番地）と位置情報（緯度・経度）、
 * バリアフリーの確認情報（最終確認日・確認者の区分）の入力欄も出す。
 * 設計書 SCR-016 の SHOP-009（連絡先・アクセス・バリアフリー入力）と、
 * SCR-017 の FAC-004（連絡先・住所・アクセス・位置情報入力）・FAC-005（バリアフリー情報入力）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\BarrierFree;
use App\View\FacilityLocation;

/**
 * @var \App\View\AppView $this
 * @var string|null $variant 使う画面。shop（施設管理画面。SCR-016）か admin（運営管理者の施設登録・編集画面。SCR-017）。
 *   省略すると shop。admin では、住所と位置情報（FAC-004）、バリアフリーの確認情報（FAC-005）の欄も出す。
 *   facility_basic_inputs.php と同じ値を渡す
 * @var array<string, mixed>|null $values 入っている値（項目名 => 値）。省略すると、Form->create() に渡した Entity の値
 *   （入力エラーで戻ったときは、送られてきた値）を使う（SHOP-009・FAC-004「エラー時：入力内容を保持」）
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
 * 運営管理者の施設登録・編集画面（SCR-017）では、営業時間の下に 'variant' => 'admin' を付けて置く：
 *
 *        <?= $this->element('facility_contact_inputs', ['variant' => 'admin']) ?>
 *
 * values と errors を渡すのは、確認用のページなど、Entity がないときだけでよい。
 *
 * 【送る値】
 * | 項目             | 名前（仮）                     | 条件（SHOP-009・FAC-004）                |
 * | 都道府県         | prefecture                     | admin だけ。必須、FacilityLocation の値（01～47） |
 * | 市区町村         | city                           | admin だけ。必須、20 文字以内            |
 * | 番地・建物名     | address_line                   | admin だけ。必須、80 文字以内            |
 * | 緯度             | latitude                       | admin だけ。公開に必要。20～46、小数点以下 6 けたまで |
 * | 経度             | longitude                      | admin だけ。公開に必要。122～154、小数点以下 6 けたまで |
 * | 電話番号         | phone                          | 任意、20 文字以内                        |
 * | 予算             | budget                         | 任意、40 文字以内                        |
 * | アクセス         | access                         | 任意、60 文字以内                        |
 * | バリアフリー 3 つ | barrier_free_toilet など       | yes（あり）・no（なし）・unknown（未確認） |
 * | 最終確認日       | barrier_free_checked_on        | admin だけ。任意。「2026-12-01」の形、今日より後は不可 |
 * | 確認者の区分     | barrier_free_checked_by        | admin だけ。任意。facility（施設）・operator（運営） |
 * ・名前は仮。B・F チームの項目名が決まったら、下の $fields・$addressFields・$positionFields と BarrierFree を書きかえる。
 *   施設詳細では、都道府県・市区町村・番地をつなげて住所として出す（facility_map_link.php の address など）。
 * ・住所を 3 つに分けるのは、都道府県で地域の検索をするため（FAC-004「施設検索・詳細表示に必要な単位で入力する」）。
 *   市区町村・番地の文字数は案。B・F チームの項目の長さが決まったら、合わせる。
 * ・緯度・経度は、運営管理者が手で入れる（チーム横断 提案事項「座標の入力」）。画面には required を付けない。
 *   下書きのうちは空でも保存でき、公開・休業にするときに必要になる案（FAC-006「公開条件」）。
 *   そろっていないときに公開させない判断は D・B チーム。片方だけ入っているときは、B チームの入力チェックでエラーにする。
 * ・バリアフリーは、値がないとき（まだ入力していないとき）は「未確認」を選んだ状態で出す。
 *   「なし」は、利用者がはっきり選んだときだけにする（チーム横断 提案事項「未入力の扱い」の案）。
 * ・バリアフリーの確認情報（最終確認日・確認者の区分）は、3 つの項目でまとめて 1 組にする案
 *   （チーム横断 提案事項「確認の記録：最終確認日と確認者の区分（施設、運営）を残す。根拠の文章は持たない」）。
 *   FAC-005「必要に応じて」なので任意。片方だけのときは、B チームの入力チェックでエラーにしてもらう。
 *   施設管理画面（shop）には欄を出さない。施設管理者がバリアフリーを保存したときに、確認日を今日、確認者を「施設」に
 *   するかは、D・B チームで決める（SCR-017 No.6）。
 * ・最終確認日から 12 か月を超えていると、欄の中に「1 年以上たっています」の注意を出す（BarrierFree::isStale()）。
 *   今日の日付は、日本時間で決める。
 * ・画面にも required・maxlength・min・max を付けるが、これは使いやすくするため。送る値は書きかえられるので、
 *   正しさ（必須、文字数、電話番号の形、都道府県の値、座標の範囲、状態の値、確認日・確認者）は必ず
 *   B チームの入力チェックで確かめる（SHOP-009・FAC-004・FAC-005 の B の担当。都道府県と座標は FacilityLocation の
 *   isValidPrefecture()・isValidPosition()、確認者の区分は BarrierFree::isValidChecker() が使える）。
 *
 * 【まだ決まっていないこと】
 * ・電話番号の形（SHOP-009・FAC-004「許可する形式は実装前に確認する」）。画面では形を止めず、案内だけを出す。
 *   施設詳細の発信のリンク（facility_phone.php）は、区切りの記号を除いて 0 で始まる 10・11 けた、
 *   または +81 で始まる番号だけを有効としているので、B チームの入力チェックも同じ形にそろえてもらう。
 * ・住所・位置情報を施設管理者が変更できるか（SCR-016 No.9）。決まるまでは、施設管理画面（shop）には入力欄を置かない
 *   （チーム横断 提案事項では、住所・座標は運営管理者だけが変更する案）。
 * ・住所と座標が合っているかの確かめ方（FAC-004「住所との一致確認方法は担当チームで検討する」）。
 *   今は「地図で確認」のリンクで、運営管理者が目で確かめる（チーム横断 提案事項「座標の入力」の案）。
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

// 住所と位置情報（admin だけ。FAC-004）。
$isAdmin = isset($variant) && $variant === 'admin';
$contactTitle = $isAdmin ? '所在地・連絡先' : '連絡先・アクセス';

// 1 つの項目の、表示に使う値をまとめる（文字の項目と同じ形）。
$buildItem = function (string $key, array $field, string $value) use ($errorsFor): array {
    $messages = $errorsFor($field['name']);
    $inputId = 'facility-' . $key;

    return $field + [
        'id' => $inputId,
        'hintId' => $inputId . '-hint',
        'errorId' => $inputId . '-error',
        'errors' => $messages,
        'errorHtml' => implode('<br>', array_map('h', $messages)),
        'value' => $value,
    ];
};

// 住所の項目の名前（仮）・画面の名前・最大の文字数（案）・案内。
$addressFields = [
    'prefecture' => ['name' => 'prefecture', 'label' => '都道府県', 'max' => null, 'hint' => ''],
    'city' => ['name' => 'city', 'label' => '市区町村', 'max' => 20, 'hint' => '例：渋谷区'],
    'address-line' => [
        'name' => 'address_line',
        'label' => '番地・建物名',
        'max' => 80,
        'hint' => '例：道玄坂1-2-3 こもれびビル1階',
    ],
];
// 位置情報の項目の名前（仮）・画面の名前・有効な範囲（FacilityLocation）。
$positionFields = [
    'latitude' => [
        'name' => 'latitude',
        'label' => '緯度',
        'min' => FacilityLocation::LAT_MIN,
        'max' => FacilityLocation::LAT_MAX,
        'example' => '35.658034',
    ],
    'longitude' => [
        'name' => 'longitude',
        'label' => '経度',
        'min' => FacilityLocation::LNG_MIN,
        'max' => FacilityLocation::LNG_MAX,
        'example' => '139.701636',
    ],
];

$addressItems = [];
$positionItems = [];
$hasPosition = false;
$positionValues = [];
if ($isAdmin) {
    foreach ($addressFields as $key => $field) {
        $currentValue = $sourceValue($field['name']);
        $currentText = is_scalar($currentValue) ? (string)$currentValue : '';
        // 都道府県は、正しい値のときだけ選ぶ（数で届いたときも「01」の形にそろえる）。
        if ($key === 'prefecture') {
            if (is_int($currentValue)) {
                $currentText = sprintf('%02d', $currentValue);
            }
            $currentText = FacilityLocation::isValidPrefecture($currentText) ? $currentText : '';
        }
        $addressItems[$key] = $buildItem($key, $field, $currentText);
    }

    foreach ($positionFields as $key => $field) {
        // 数の形でない値は、<input type="number"> に入れるとブラウザーが空にするので、空にしておく
        // （入力エラーで戻ったときは、B チームのエラーが出る）。
        $number = FacilityLocation::toNumber($sourceValue($field['name']));
        $positionValues[$key] = $number;
        $positionItems[$key] = $buildItem(
            $key,
            $field,
            $number === null ? '' : rtrim(rtrim(sprintf('%.' . FacilityLocation::DECIMALS . 'F', $number), '0'), '.'),
        );
    }
    $hasPosition = FacilityLocation::isValidPosition($positionValues['latitude'], $positionValues['longitude']);
}
$addressHintId = 'facility-address-hint';
$positionHintId = 'facility-position-hint';
$positionStep = '0.' . str_repeat('0', FacilityLocation::DECIMALS - 1) . '1';

// バリアフリーの確認情報（admin だけ。FAC-005）。
$checkDate = null;
$checker = null;
$isCheckStale = false;
// 今日の日付（日本時間）。確認日の入力欄の上限と、古い情報の注意に使う。
$todayText = (new DateTimeImmutable('now', new DateTimeZone('Asia/Tokyo')))->format('Y-m-d');
if ($isAdmin) {
    // 日付を <input type="date"> の形（「2026-12-01」）にそろえる。日付のオブジェクト（Cake\I18n\Date など）も受け取る。
    // 形が違う値・ない日付（2026-02-30 など）は、そのまま入れるとブラウザーが空にするので、空にしておく。
    $checkedOnSource = $sourceValue(BarrierFree::CHECKED_ON_FIELD);
    if (is_object($checkedOnSource) && method_exists($checkedOnSource, 'format')) {
        $checkedOnSource = $checkedOnSource->format('Y-m-d');
    }
    $checkedOnText = '';
    if (is_string($checkedOnSource)) {
        $checkedOnDate = DateTimeImmutable::createFromFormat('!Y-m-d', substr($checkedOnSource, 0, 10));
        if ($checkedOnDate !== false && $checkedOnDate->format('Y-m-d') === substr($checkedOnSource, 0, 10)) {
            $checkedOnText = $checkedOnDate->format('Y-m-d');
        }
    }
    $checkDate = $buildItem(
        'barrier-free-checked-on',
        ['name' => BarrierFree::CHECKED_ON_FIELD, 'label' => '最終確認日'],
        $checkedOnText,
    );
    $isCheckStale = $checkedOnText !== '' && BarrierFree::isStale($checkedOnText, $todayText);

    $checkedBySource = $sourceValue(BarrierFree::CHECKED_BY_FIELD);
    $checker = $buildItem(
        'barrier-free-checked-by',
        ['name' => BarrierFree::CHECKED_BY_FIELD, 'label' => '確認者'],
        BarrierFree::isValidChecker($checkedBySource) ? $checkedBySource : '',
    );
}
$checkHintId = 'facility-barrier-free-check-hint';
$checkStaleId = 'facility-barrier-free-check-stale';

/*
 * E チームにお願いすること（見た目。モック 23-shop-info.png の「電話」「そのほか」）：
 *   ・facility-contact（連絡先・アクセスの欄）と facility-barrier-free（バリアフリーの欄）。
 *     上の営業時間との間、2 つの欄の間に区切りの線。__title は見出し
 *   ・facility-contact__row、facility-barrier-free__row（項目の並び。広い画面では横に 2 つずつ、狭い画面では縦に並べる。
 *     モックでは、電話番号は 1 つで半分の幅、予算とアクセスが横並び、バリアフリーの 3 つは 2 つと 1 つ）
 *   ・facility-barrier-free__lead（バリアフリーの説明の文）
 *   ・項目 1 つの見た目は facility_basic_inputs.php と同じ facility-field（__label、__hint、__input、__error）
 * 【見た目】運営管理者の画面（admin）だけに出るもの（SCR-017。モックはないので、上の連絡先の見た目にそろえる）
 *   ・facility-address（住所のまとまり。fieldset）、__label（legend「住所」）、__hint、__row（都道府県と市区町村を横に 2 つ。
 *     狭い画面では縦に並べる。番地・建物名は 1 行を全部使う）
 *   ・facility-position（位置情報のまとまり。fieldset）、__label（legend「位置情報」）、__hint、__row（緯度と経度を横に 2 つ）
 *   ・facility-position__check（「地図で確認」のリンクの場所。中身は facility_map_link.php）、
 *     facility-position__empty（座標がないとき・範囲の外のときの案内）
 *   ・facility-barrier-check（バリアフリーの確認情報のまとまり。fieldset。3 つの項目の下）、__label（legend「確認情報」）、
 *     __hint、__row（最終確認日と確認者を横に 2 つ）、__stale（1 年以上たっているときの注意。注意の色）
 * 【JavaScript】いらない。「地図で確認」のリンクは、保存済みの座標（入力エラーで戻ったときは、送った座標）で作る。
 *   入れるなら、緯度・経度を書きかえたときに、リンク先も書きかえる程度にする。
 */
?>
<section class="facility-contact" aria-labelledby="facility-contact-title">
    <<?= $headingTag ?> class="facility-contact__title" id="facility-contact-title"><?= h($contactTitle) ?></<?= $headingTag ?>>

    <?php if ($isAdmin) : ?>
        <?php $prefecture = $addressItems['prefecture']; ?>
        <fieldset class="facility-address" aria-describedby="<?= h($addressHintId) ?>">
            <legend class="facility-address__label">住所（必須）</legend>
            <p class="facility-address__hint" id="<?= h($addressHintId) ?>">
                都道府県は、地域の検索に使われます。施設の詳細画面には、3 つをつなげた住所が表示されます。
            </p>
            <div class="facility-address__row">
                <div class="facility-field">
                    <label class="facility-field__label" for="<?= h($prefecture['id']) ?>">
                        <?= h($prefecture['label']) ?>
                    </label>
                    <?= $this->Form->select($prefecture['name'], FacilityLocation::PREFECTURES, [
                        'id' => $prefecture['id'],
                        'class' => 'facility-field__input',
                        'value' => $prefecture['value'],
                        'empty' => '選んでください',
                        'required' => true,
                        'aria-describedby' => $prefecture['errorId'],
                        'aria-invalid' => $prefecture['errors'] !== [] ? 'true' : null,
                    ]) ?>
                    <p class="facility-field__error" id="<?= h($prefecture['errorId']) ?>"><?= $prefecture['errorHtml'] ?></p>
                </div>
                <?php foreach (['city', 'address-line'] as $addressKey) : ?>
                    <?php $item = $addressItems[$addressKey]; ?>
                    <div class="facility-field">
                        <label class="facility-field__label" for="<?= h($item['id']) ?>"><?= h($item['label']) ?></label>
                        <p class="facility-field__hint" id="<?= h($item['hintId']) ?>">
                            <?= h($item['hint']) ?>（<?= h($item['max']) ?> 文字以内）
                        </p>
                        <?= $this->Form->text($item['name'], [
                            'id' => $item['id'],
                            'class' => 'facility-field__input',
                            'value' => $item['value'],
                            'required' => true,
                            'maxlength' => $item['max'],
                            // 施設の住所なので、入力する人自身の住所をブラウザーに自動で入れさせない
                            'autocomplete' => 'off',
                            'aria-describedby' => $item['hintId'] . ' ' . $item['errorId'],
                            'aria-invalid' => $item['errors'] !== [] ? 'true' : null,
                        ]) ?>
                        <p class="facility-field__error" id="<?= h($item['errorId']) ?>"><?= $item['errorHtml'] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <fieldset class="facility-position" aria-describedby="<?= h($positionHintId) ?>">
            <legend class="facility-position__label">位置情報（公開に必要）</legend>
            <p class="facility-position__hint" id="<?= h($positionHintId) ?>">
                地図の検索で、施設のピンを置く場所です。半角の数字で、小数点以下 <?= h(FacilityLocation::DECIMALS) ?> けたまで入れてください。
                入れたあとは、「地図で確認」で、ピンが施設の場所に立つかを確かめてください。
                下書きのうちは、空のままでも保存できます。
            </p>
            <div class="facility-position__row">
                <?php foreach ($positionItems as $item) : ?>
                    <div class="facility-field">
                        <label class="facility-field__label" for="<?= h($item['id']) ?>"><?= h($item['label']) ?></label>
                        <p class="facility-field__hint" id="<?= h($item['hintId']) ?>">
                            例：<?= h($item['example']) ?>（<?= h($item['min']) ?>～<?= h($item['max']) ?>）
                        </p>
                        <?= $this->Form->text($item['name'], [
                            'type' => 'number',
                            'id' => $item['id'],
                            'class' => 'facility-field__input',
                            'value' => $item['value'],
                            'min' => $item['min'],
                            'max' => $item['max'],
                            'step' => $positionStep,
                            'inputmode' => 'decimal',
                            'aria-describedby' => $item['hintId'] . ' ' . $item['errorId'],
                            'aria-invalid' => $item['errors'] !== [] ? 'true' : null,
                        ]) ?>
                        <p class="facility-field__error" id="<?= h($item['errorId']) ?>"><?= $item['errorHtml'] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="facility-position__check">
                <?php if ($hasPosition) : ?>
                    <?= $this->element('facility_map_link', [
                        'lat' => $positionValues['latitude'],
                        'lng' => $positionValues['longitude'],
                    ]) ?>
                <?php else : ?>
                    <p class="facility-position__empty">
                        緯度・経度を正しく入れて保存すると、ここに「地図で確認」のリンクが出ます。
                    </p>
                <?php endif; ?>
            </div>
        </fieldset>
    <?php endif; ?>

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

    <?php if ($checkDate !== null && $checker !== null) : ?>
        <fieldset
            class="facility-barrier-check"
            aria-describedby="<?= h($isCheckStale ? $checkHintId . ' ' . $checkStaleId : $checkHintId) ?>"
        >
            <legend class="facility-barrier-check__label">確認情報（任意）</legend>
            <p class="facility-barrier-check__hint" id="<?= h($checkHintId) ?>">
                上の 3 つを、いつ、だれが確かめたかを残します。確かめ直したときは、日付を新しくしてください。
                確認から 1 年以上たつと、施設の詳細画面に、古い情報である注意が出ます。
            </p>
            <?php if ($isCheckStale) : ?>
                <p class="facility-barrier-check__stale" id="<?= h($checkStaleId) ?>">
                    最終確認から 1 年以上たっています。もう一度確かめてください。
                </p>
            <?php endif; ?>
            <div class="facility-barrier-check__row">
                <div class="facility-field">
                    <label class="facility-field__label" for="<?= h($checkDate['id']) ?>">
                        <?= h($checkDate['label']) ?>
                    </label>
                    <?= $this->Form->text($checkDate['name'], [
                        'type' => 'date',
                        'id' => $checkDate['id'],
                        'class' => 'facility-field__input',
                        'value' => $checkDate['value'],
                        // 今日より後の日付は選べないようにする（まだ確かめていない日を、確認日にしないため）
                        'max' => $todayText,
                        'aria-describedby' => $checkDate['errorId'],
                        'aria-invalid' => $checkDate['errors'] !== [] ? 'true' : null,
                    ]) ?>
                    <p class="facility-field__error" id="<?= h($checkDate['errorId']) ?>"><?= $checkDate['errorHtml'] ?></p>
                </div>
                <div class="facility-field">
                    <label class="facility-field__label" for="<?= h($checker['id']) ?>">
                        <?= h($checker['label']) ?>
                    </label>
                    <?= $this->Form->select($checker['name'], BarrierFree::CHECKERS, [
                        'id' => $checker['id'],
                        'class' => 'facility-field__input',
                        'value' => $checker['value'],
                        'empty' => '選んでください',
                        'aria-describedby' => $checker['errorId'],
                        'aria-invalid' => $checker['errors'] !== [] ? 'true' : null,
                    ]) ?>
                    <p class="facility-field__error" id="<?= h($checker['errorId']) ?>"><?= $checker['errorHtml'] ?></p>
                </div>
            </div>
        </fieldset>
    <?php endif; ?>
</section>
