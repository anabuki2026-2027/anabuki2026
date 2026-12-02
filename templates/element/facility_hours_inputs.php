<?php
/*
 * 【このファイルは？】
 * 施設の営業時間（開店時刻・閉店時刻）と定休日の入力欄。項目ごとの入力エラーも表示する。
 * 運営管理者の画面では、営業時間の「確認済み・未確認」と、定休日の「定休日あり・年中無休」も選べるようにする。
 * 設計書 SCR-016 の SHOP-008（施設基本情報・営業時間入力）の「営業時間」と、
 * SCR-017 の FAC-003（営業時間・定休日入力）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\BusinessHours;
use App\View\Weekdays;

/**
 * @var \App\View\AppView $this
 * @var string|null $variant 使う画面。shop（施設管理画面。SCR-016）か admin（運営管理者の施設登録・編集画面。SCR-017）。
 *   省略すると shop。admin では、営業時間の状態と定休日の種類の選択も出す（FAC-003）。facility_basic_inputs.php と同じ値を渡す
 * @var array<string, mixed>|null $values 入っている値（項目名 => 値）。省略すると、Form->create() に渡した Entity の値
 *   （入力エラーで戻ったときは、送られてきた値）を使う（SHOP-008・FAC-003「初期値」「エラー時：入力内容を保持」）。
 *   時刻は「10:00」の形の文字か、時刻のオブジェクト。定休日は曜日の値の配列（例：['wed']）か、「wed,sun」の形の文字
 * @var array<string, mixed>|null $errors 項目ごとのエラー（項目名 => 文字、または文字の配列）。
 *   省略すると、Form->create() に渡した Entity のエラー（B チームの入力チェックの結果）を使う
 * @var int|null $headingLevel 見出し「営業時間・定休日」の段（2～6）。省略すると 3
 *   （施設管理画面の h1、項目「施設情報・営業時間」の h2 の下）
 */

/*
 * 使い方：facility_basic_inputs.php の「使い方」を見る（同じフォームの中で、基本情報の下に置く）。
 * 運営管理者の画面（SCR-017）では、'variant' => 'admin' を渡す。
 * values と errors を渡すのは、確認用のページなど、Entity がないときだけでよい。
 *
 * 【送る値】
 * | 項目           | 名前（仮）      | 送る値                                                         |
 * | 営業時間の状態 | hours_status    | admin だけ。confirmed（確認済み）・unknown（未確認）（BusinessHours） |
 * | 開店時刻       | open_time       | 「10:00」の形（<input type="time">）                           |
 * | 閉店時刻       | close_time      | 同上                                                           |
 * | 定休日の種類   | closed_day_type | admin だけ。weekly（定休日あり）・none（年中無休）。選ばないときは空の値 |
 * | 定休日         | closed_days     | 選んだ曜日の値の配列（Weekdays。例：wed）。1 つも選ばないときは空の値 |
 * ・名前は仮。B・F チームの項目名と保存の形が決まったら、下の $fields、BusinessHours、Weekdays を書きかえる。
 * ・チェックを全部外したことが伝わるよう、FormHelper が同じ名前の空の値（隠し項目）も送る（ラジオボタンも同じ）。
 * ・時刻の形、選択肢にある値か、は画面では止めきれない（送る値を書きかえられる）ので、
 *   必ず B チームの入力チェックで確かめる（SHOP-008・FAC-003 の B の担当：時刻、曜日、各状態の組合せを検証する）。
 *
 * 【admin の値の組み合わせ（FAC-003。B チームの入力チェックでそろえてもらう案）】
 * | 営業時間の状態 | 開店・閉店   | 定休日の種類 | 定休日の曜日   |
 * | 確認済み       | 両方が必須   | 必須         | 定休日ありなら 1 つ以上。年中無休なら選ばない |
 * | 未確認         | 入っていても使わない（施設詳細に出さない） | 使わない | 使わない |
 * ・「定休日あり」なのに曜日がない、「年中無休」なのに曜日がある、のような矛盾は保存しない（FAC-003「エラー時」）。
 *   エラーは closed_day_type か closed_days に入れてもらうと、定休日の欄の中に出る。
 * ・未確認でも、入っている時刻と曜日は消さずに残してよい（確認できたときに、選び直すだけで済むため）。
 *
 * 【施設管理画面（shop）の扱い】
 * ・定休日を 1 つも選ばないときは「年中無休」として扱う（モック 23-shop-info.png の「なしの場合は選ばないでください」）。
 *   未確認と年中無休を分けて選ぶ形にそろえるかは、SCR-016 No.8 が決まってから、施設管理画面の担当と相談する。
 *
 * 【まだ決まっていないこと（SCR-016 No.8、SCR-017 No.4）】
 * ・曜日別の営業時間、日をまたぐ営業（閉店が開店より前の時刻）、休憩時間、祝日・臨時営業は、まだ扱わない。
 *   決まるまでは、開店・閉店 1 組と定休日だけにしている（FAC-003「初回公開範囲：共通の開店・閉店時刻と定休日を基本」）。
 *   チーム横断 提案事項 X-34（曜日ごとに 1 枠、営業時間の補足）が B・F チームと合意されたら、この部品を作り直す。
 */

$isAdmin = isset($variant) && $variant === 'admin';

$fields = [
    'open' => ['name' => 'open_time', 'label' => '開店時刻'],
    'close' => ['name' => 'close_time', 'label' => '閉店時刻'],
];
$closedDaysName = 'closed_days';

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

// 時刻を <input type="time"> の形（「10:00」）にそろえる。時刻のオブジェクト（Cake\I18n\Time など）も受け取る。
// 形が違う値は、そのまま入れるとブラウザーが空にするので、空にしておく（入力エラーのときは B チームのエラーが出る）。
$normalizeTime = function (mixed $value): string {
    if (is_object($value) && method_exists($value, 'format')) {
        $value = $value->format('H:i');
    }
    if (is_string($value) && preg_match('/\A([01][0-9]|2[0-3]):[0-5][0-9]/', $value)) {
        return substr($value, 0, 5);
    }

    return '';
};

$times = [];
foreach ($fields as $key => $field) {
    $messages = $errorsFor($field['name']);
    $inputId = 'facility-' . $key . '-time';
    $times[] = $field + [
        'id' => $inputId,
        'errorId' => $inputId . '-error',
        'errors' => $messages,
        'errorHtml' => implode('<br>', array_map('h', $messages)),
        'value' => $normalizeTime($sourceValue($field['name'])),
    ];
}

// 選ばれている定休日。配列でも「wed,sun」の形の文字でも受け取り、正しい曜日の値だけを使う。
$closedSource = $sourceValue($closedDaysName);
if (is_string($closedSource)) {
    $closedSource = explode(',', $closedSource);
}
$closedDays = is_array($closedSource)
    ? array_values(array_filter($closedSource, fn(mixed $day): bool => Weekdays::isValid($day)))
    : [];
$closedErrorHtml = implode('<br>', array_map('h', $errorsFor($closedDaysName)));
$closedHintId = 'facility-closed-days-hint';
$closedErrorId = 'facility-closed-days-error';

// 定休日の選択肢（曜日ごとのチェックボックス）。
$dayOptions = [];
foreach (Weekdays::LABELS as $dayValue => $dayLabel) {
    $dayOptions[] = [
        'value' => $dayValue,
        'text' => $dayLabel,
        'id' => 'facility-closed-day-' . $dayValue,
        'label' => ['class' => 'facility-hours__day'],
    ];
}

// 営業時間の状態と定休日の種類（admin だけ。FAC-003）。
if ($isAdmin) {
    // 営業時間の状態。値がないとき・正しくないときは「未確認」にする（確かめていないのに確認済みに見せないため）。
    $statusSource = $sourceValue(BusinessHours::STATUS_FIELD);
    $statusMessages = $errorsFor(BusinessHours::STATUS_FIELD);
    $hoursStatus = [
        'value' => BusinessHours::isValidStatus($statusSource) ? $statusSource : BusinessHours::UNKNOWN,
        'errors' => $statusMessages,
        'errorHtml' => implode('<br>', array_map('h', $statusMessages)),
        'listId' => 'facility-hours-status-list',
        'errorId' => 'facility-hours-status-error',
    ];
    $statusOptions = [];
    foreach (BusinessHours::STATUSES as $statusValue => $statusLabel) {
        $statusOptions[] = [
            'value' => $statusValue,
            'text' => $statusLabel,
            'id' => 'facility-hours-status-' . $statusValue,
        ];
    }

    // 定休日の種類。値がないときは、曜日が選ばれていれば「定休日あり」、なければどちらも選ばない
    // （何も選ばないだけで「年中無休」にしない。FAC-003「年中無休：明示的に設定できるようにする」）。
    $closedTypeSource = $sourceValue(BusinessHours::CLOSED_TYPE_FIELD);
    $closedTypeMessages = $errorsFor(BusinessHours::CLOSED_TYPE_FIELD);
    $closedType = [
        'value' => BusinessHours::isValidClosedType($closedTypeSource)
            ? $closedTypeSource
            : ($closedDays !== [] ? BusinessHours::WEEKLY : ''),
        'errors' => $closedTypeMessages,
        'errorHtml' => implode('<br>', array_map('h', $closedTypeMessages)),
        'errorId' => 'facility-closed-day-type-error',
    ];
    $closedTypeOptions = [];
    foreach (BusinessHours::CLOSED_TYPES as $typeValue => $typeLabel) {
        $closedTypeOptions[] = [
            'value' => $typeValue,
            'text' => $typeLabel,
            'id' => 'facility-closed-day-type-' . $typeValue,
        ];
    }
}
$timeHintId = 'facility-hours-time-hint';
$closedDescribedBy = $isAdmin
    ? [$closedHintId, $closedType['errorId'], $closedErrorId]
    : [$closedHintId, $closedErrorId];

/*
 * E チームにお願いすること（見た目。モック 23-shop-info.png の「営業時間・定休日」）：
 *   ・facility-hours（欄全体。上の基本情報との間に区切りの線）、__title（見出し）
 *   ・facility-hours__row（開店時刻と閉店時刻。広い画面では横に 2 つ、狭い画面では縦に並べる）
 *   ・項目 1 つの見た目は facility_basic_inputs.php と同じ facility-field（__label、__input、__error）
 *   ・facility-hours__days（定休日のまとまり）、__days-label（「定休日」）、__days-hint（選ばないときの案内）
 *   ・facility-hours__day（曜日 1 つ。<label> の中に <input type="checkbox">）。モックの丸いボタンの見た目にするときも、
 *     チェックボックスは消さずに見えないようにだけする（display: none にしない。キーボードと読み上げソフトで
 *     選べなくなるため）。選んだ曜日は塗りつぶし、フォーカスが分かる枠を出す
 *   ・facility-hours__error（定休日のエラー。空のときは見えないようにする（:empty））
 * 【見た目】運営管理者の画面（admin）だけに出るもの（SCR-017。モックはないので、上の定休日の見た目にそろえる）
 *   ・facility-hours__status（営業時間の状態のまとまり。見出しのすぐ下）、__status-label（「営業時間の確認」）
 *   ・facility-hours__choice（ラジオボタン 1 つ。<label> の中に <input type="radio">。営業時間の状態と定休日の種類の両方）
 *   ・facility-hours__status-list（状態ごとの説明。dl）、__status-name（dt）、__status-description（dd）
 *   ・facility-hours__time-hint（開店・閉店の上の案内）
 * 【JavaScript】いらない（ブラウザーの時刻の入力欄・チェックボックス・ラジオボタンで動く）。
 *   入れるなら、admin で「未確認」や「年中無休」を選んだときに、使わない欄を薄く見せる程度にする。
 *   欄を disabled にすると値が送られず、入力が消えるので、disabled にはしない（矛盾は B チームの入力チェックで止める）。
 */
?>
<section class="facility-hours" aria-labelledby="facility-hours-title">
    <<?= $headingTag ?> class="facility-hours__title" id="facility-hours-title">営業時間・定休日</<?= $headingTag ?>>

    <?php if ($isAdmin) : ?>
        <fieldset
            class="facility-hours__status"
            aria-describedby="<?= h($hoursStatus['listId'] . ' ' . $hoursStatus['errorId']) ?>"
        >
            <legend class="facility-hours__status-label">営業時間の確認（必須）</legend>
            <?= $this->Form->radio(BusinessHours::STATUS_FIELD, $statusOptions, [
                'value' => $hoursStatus['value'],
                'required' => true,
                'label' => ['class' => 'facility-hours__choice'],
                'aria-invalid' => $hoursStatus['errors'] !== [] ? 'true' : null,
            ]) ?>
            <?php // 中に空白を入れない（エラーがないときに :empty で見えなくするため） ?>
            <p class="facility-hours__error" id="<?= h($hoursStatus['errorId']) ?>"><?= $hoursStatus['errorHtml'] ?></p>
            <dl class="facility-hours__status-list" id="<?= h($hoursStatus['listId']) ?>">
                <?php foreach (BusinessHours::STATUSES as $statusValue => $statusLabel) : ?>
                    <dt class="facility-hours__status-name"><?= h($statusLabel) ?></dt>
                    <dd class="facility-hours__status-description">
                        <?= h(BusinessHours::STATUS_DESCRIPTIONS[$statusValue]) ?>
                    </dd>
                <?php endforeach; ?>
            </dl>
        </fieldset>

        <p class="facility-hours__time-hint" id="<?= h($timeHintId) ?>">
            「確認済み」のときは、開店時刻と閉店時刻の両方を入れてください。
        </p>
    <?php endif; ?>

    <div class="facility-hours__row">
        <?php foreach ($times as $time) : ?>
            <div class="facility-field">
                <label class="facility-field__label" for="<?= h($time['id']) ?>"><?= h($time['label']) ?></label>
                <?= $this->Form->text($time['name'], [
                    'type' => 'time',
                    'id' => $time['id'],
                    'class' => 'facility-field__input',
                    'value' => $time['value'],
                    'aria-describedby' => $isAdmin ? $timeHintId . ' ' . $time['errorId'] : $time['errorId'],
                    'aria-invalid' => $time['errors'] !== [] ? 'true' : null,
                ]) ?>
                <p class="facility-field__error" id="<?= h($time['errorId']) ?>"><?= $time['errorHtml'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <fieldset class="facility-hours__days" aria-describedby="<?= h(implode(' ', $closedDescribedBy)) ?>">
        <legend class="facility-hours__days-label">定休日</legend>
        <p class="facility-hours__days-hint" id="<?= h($closedHintId) ?>">
            <?php if ($isAdmin) : ?>
                「定休日あり」か「年中無休」を選んでください。「定休日あり」のときは、定休日の曜日をすべて選んでください。
            <?php else : ?>
                定休日の曜日を、すべて選んでください。定休日がないとき（年中無休）は、どれも選ばないでください。
            <?php endif; ?>
        </p>
        <?php if ($isAdmin) : ?>
            <?= $this->Form->radio(BusinessHours::CLOSED_TYPE_FIELD, $closedTypeOptions, [
                'value' => $closedType['value'],
                'label' => ['class' => 'facility-hours__choice'],
                'aria-invalid' => $closedType['errors'] !== [] ? 'true' : null,
            ]) ?>
            <p class="facility-hours__error" id="<?= h($closedType['errorId']) ?>"><?= $closedType['errorHtml'] ?></p>
        <?php endif; ?>
        <?= $this->Form->multiCheckbox($closedDaysName, $dayOptions, [
            'val' => $closedDays,
            'hiddenField' => true,
        ]) ?>
        <?php // 中に空白を入れない（エラーがないときに :empty で見えなくするため） ?>
        <p class="facility-hours__error" id="<?= h($closedErrorId) ?>"><?= $closedErrorHtml ?></p>
    </fieldset>
</section>
