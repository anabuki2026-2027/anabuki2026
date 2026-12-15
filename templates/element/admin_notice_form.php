<?php
/*
 * 【このファイルは？】
 * お知らせ管理の新規作成フォーム。タイトル・本文・掲載先・掲載期間・重要指定を入力し、
 * 「下書き保存」か「公開設定して保存」で送る。エラーの概要、キャンセルと破棄の確認、保存のボタンは、共通の部品を使う。
 * 設計書 SCR-021 の NOT-004（お知らせ新規作成フォーム）と NOT-013（作成・編集フォーム共通操作）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\AdminSections;
use App\View\NoticeTargets;
use Cake\Datasource\EntityInterface;
use Cake\Datasource\InvalidPropertyInterface;

/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface|null $notice 新しいお知らせの Entity。D チームが newEmptyEntity() で作って渡す。
 *   入力エラーで戻ったときは、patchEntity() で送られた値とエラーが入ったものを渡す（入力が残り、エラーが出る）
 * @var array<string, mixed>|null $values 入っている値（項目名 => 値）。省略すると、$notice の値を使う
 * @var array<string, mixed>|null $errors 項目ごとのエラー（項目名 => 文字、または文字の配列）。省略すると、$notice のエラーを使う
 * @var string|null $message フォーム全体へのメッセージ。入力の誤りではない理由で保存できなかったときに、D チームが渡す
 *   （例：NoticeMessages::UNEXPECTED。NOT-009「エラー時：修正可能なエラーまたはシステムエラーを表示する」）
 */

/*
 * 使い方（お知らせ管理の新規作成画面。SCR-021。templates/Admin/Notices/add.php の予定）：
 *
 *    <h1>お知らせを作成</h1>
 *    <?= $this->element('admin_notice_form', ['notice' => $notice]) ?>
 *
 *    保存の処理に失敗して戻すとき（NOT-009。D チーム）：
 *    <?= $this->element('admin_notice_form', ['notice' => $notice, 'message' => $message ?? null]) ?>
 *
 * values と errors を渡すのは、確認用のページなど、Entity がないときだけでよい（facility_basic_inputs.php と同じ）。
 * フォームの id（admin-notice-form）と破棄の確認のモーダルの id が決まっているので、1 ページに 1 つだけ置く。
 *
 * 【画面の形】
 * ・別画面（/admin/notices/add）で作る。SCR-021「画面形態」は別画面かモーダルかを実装時に決めるとしていて、
 *   C チームは別画面を提案している（チーム横断 提案事項「お知らせの作成・編集の形」。D・A チームと合意前）。
 *   入力項目が多く、エラーで戻るときも CakePHP の普通の動き（同じ画面にエラーと入力を出す）で済むため。
 *   モック 36-notice-create-popup.png はモーダルだが、見た目と項目の並びの見本として使っている。
 * ・管理者ダッシュボードの「お知らせを作成」（admin_notice_create_link.php）と、お知らせ一覧の上部の
 *   新規作成の操作（NOT-001・NOT-002）から、この画面へ移動する（NOT-004「配置場所」「操作方法」）。
 *
 * 【権限（NOT-004「表示条件」）】
 * ・作成権限を持つ管理者だけが使える。権限の確認は D チームが、この画面を出す前と、送られた先の両方で必ず行う
 *   （NOT-004 の D の担当）。権限がないときは、この部品を出さずに、403 の画面にする。
 *
 * 【送る値】（名前は仮。B・F チームの項目名が決まったら、下の $fields・$otherLabels・$saveActions を書きかえる）
 * | 項目         | 名前（仮）   | 条件（設計書）                                                   | 初期値     |
 * | タイトル     | title        | 必須、80 文字以内（NOT-005）                                     | 空         |
 * | 本文         | body         | 任意、1,000 文字以内。プレーンテキストで、改行を保つ（NOT-005）  | 空         |
 * | 掲載先       | target       | 必須、NoticeTargets の値のどれか 1 つ（NOT-006）                 | 選ばない   |
 * | 掲載開始日時 | starts_at    | 必須（NOT-007）                                                  | 空         |
 * | 掲載終了日時 | ends_at      | 任意。入れるときは開始日時より後（NOT-007）                      | 空         |
 * | 重要指定     | is_important | 1（重要）か 0（通常）（NOT-008）                                 | 0（通常）  |
 * | 公開状態     | status       | 押したボタンで決まる。draft（下書き）か published（公開設定）    | draft      |
 * ・初期値は NOT-004「初期値：公開状態は下書きとし、その他の初期値は業務上必要な最小限にする」に合わせて、
 *   公開状態だけを下書きにし、ほかは空のままにする。掲載先も、まちがった掲載先へ出さないように、選ばない状態で出す。
 * ・公開状態は、選ぶ欄を作らずに、保存のボタンで決める（NOT-009「操作方法：『下書き保存』または『公開設定して保存』」）。
 *   Enter キーで送ったときは、最初のボタン（下書き保存）で送られるので、何もしなければ下書きになる。
 *   公開設定のときに、掲載期間から「公開予約」か「公開中」にするのは、サーバー（B・D チーム）が行う（NOT-009「公開処理」）。
 * ・掲載期間は、日時の入力欄（type="datetime-local"）にする。分まで入れる（例：2026-12-20T10:00 の形で送られる）。
 *   日本時間として入力する（NOT-007「タイムゾーン」）。システム全体の日時の扱い（SCR-021 No.3）は A チームの設定を待つ。
 *   モック 36 は日付だけだが、設計書の「日時」を優先する。
 * ・重要指定は、チェックボックスにする。チェックしないときも 0 が送られる（FormHelper が隠し項目を足す）。
 * ・画面にも required と maxlength を付けるが、これは使いやすくするため。送る値は書きかえられるので、
 *   正しさ（必須、文字数、定義済みの掲載先か、日時の形と前後、重要指定の値、公開状態の値）は、
 *   必ず B チームの入力チェックで確かめる（NOT-005～NOT-009 の B の担当。掲載先は NoticeTargets::isValid() が使える）。
 * ・終了日時が開始日時より後かどうかは、画面では確かめない。B チームの入力チェックのエラーを ends_at に入れてもらうと、
 *   終了日時の欄の下に出る。
 * ・本文の改行は、ブラウザーが「\r\n」（2 文字）で送る。画面は改行を 1 文字で数えるので、B チームの入力チェックでも、
 *   改行を「\n」にそろえてから数えてもらう（facility_basic_inputs.php と同じ）。
 *
 * 【エラーの表示（NOT-005「入力エラー時」、NOT-013「エラー表示」）】
 * ・項目ごとのエラーは、入力欄のすぐ下に出す（aria-describedby で入力欄と結び付け、aria-invalid="true" を付ける）。
 * ・フォームのいちばん上に、エラーの概要（admin_notice_error_summary.php）を出す。エラーのある項目を一覧にし、
 *   入力欄へのリンクにする。画面を開くと、フォーカスが概要へ移る。
 * ・$fields にない項目のエラー（公開状態の status など）も、隠さずに、リンクなしで概要の最後に出す。
 * ・エラーで戻ったときも、入力は残す（上の「送る値」と $readValue）。
 *
 * 【キーボード操作（NOT-013「キーボード操作」）】
 * ・すべて HTML の普通の入力欄・リンク・ボタンなので、JavaScript がなくても、キーボードだけで入力・保存・キャンセルができる。
 * ・Tab キーで移る順は、画面に並ぶ順（エラーの概要、タイトル、本文、掲載先、掲載開始日時、掲載終了日時、重要指定、
 *   キャンセル、下書き保存、公開設定して保存）。tabindex で順番を変えない。
 * ・掲載先は、ラジオボタンなので、矢印キーで選ぶ。
 *
 * 【キャンセル・入力途中の確認・二重送信の防止（NOT-004「離脱時」、NOT-013）】
 * ・下部の操作の部品（admin_notice_form_actions.php）の決まりのとおり（C チーム決定事項 20、toast_region.php の決まり）。
 * ・入力途中の確認のために、<form> に data-leave-guard を付ける。重要指定のチェックと、掲載先の選択も「入力」に含める。
 *
 * 【このフォームでは作らないもの（ほかの Issue で扱う）】
 * ・保存の処理と、保存できたときの完了メッセージ：NOT-009
 *   （保存に失敗したときの文は、どれを出すかを D チームが決めて message で渡す。この部品はエラーの概要に出すだけ）
 * ・編集（保存済みの内容の表示、非公開への変更、競合）：NOT-010
 */

// 項目ごとの名前（仮）・画面の名前・最大の文字数（NOT-005～NOT-008。B チームの入力チェックと同じ値）。
$fields = [
    'title' => ['name' => 'title', 'label' => 'タイトル', 'max' => 80],
    'body' => ['name' => 'body', 'label' => '本文', 'max' => 1000],
    'target' => ['name' => 'target', 'label' => '掲載先', 'max' => null],
    'starts_at' => ['name' => 'starts_at', 'label' => '掲載開始日時', 'max' => null],
    'ends_at' => ['name' => 'ends_at', 'label' => '掲載終了日時', 'max' => null],
    'is_important' => ['name' => 'is_important', 'label' => '重要なお知らせ', 'max' => null],
];

// 保存のボタン（NOT-009「操作方法」）。並びの順に出す。最初のボタンが、Enter キーで送ったときに使われる。
// name・value（status の draft・published）は仮。B・D チームと決まったら書きかえる。
$saveActions = [
    ['label' => '下書き保存', 'name' => 'status', 'value' => 'draft'],
    ['label' => '公開設定して保存', 'name' => 'status', 'value' => 'published', 'variant' => 'primary'],
];

// $fields にない項目のうち、エラーが来たときに名前を付けて出すもの（入力欄がないので、エラーの概要ではリンクにしない）。
$otherLabels = [
    'status' => '公開状態',
];

$formId = 'admin-notice-form';
$noticeEntity = isset($notice) && $notice instanceof EntityInterface ? $notice : null;

// 送る先（新規作成。案：/admin/notices/add）。
// URL は、お知らせ管理の URL（AdminSections。チーム横断 提案事項の案）。admin_notice_create_link.php と同じ。
$addUrl = AdminSections::url(AdminSections::NOTICES) . '/add';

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

// 日時を、日時の入力欄の形（2026-12-20T10:00）の文字にそろえる。形がちがう値は空にする
// （FormHelper に任せると、読めない文字のときに今の日時が入ってしまうため）。
$toDateTimeText = function (mixed $value): string {
    if ($value instanceof DateTimeInterface) {
        return $value->format('Y-m-d\TH:i');
    }
    if (!is_string($value) || !preg_match('/\A(\d{4}-\d{2}-\d{2})[T ](\d{2}:\d{2})(:\d{2})?\z/', $value, $matches)) {
        return '';
    }
    $dateTime = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $matches[1] . ' ' . $matches[2]);
    if ($dateTime === false || $dateTime->format('Y-m-d H:i') !== $matches[1] . ' ' . $matches[2]) {
        return '';
    }

    return $dateTime->format('Y-m-d\TH:i');
};

$valueSource = isset($values) && is_array($values) ? $values : null;
$errorSource = isset($errors) && is_array($errors) ? $errors : null;

// 入っている値とエラーは、Entity から直接読む。フォーム（Form->create()）を作る前に、表示に使う形へそろえるため。
// 入力チェックで通らなかった値は、Entity の項目には入らず、getInvalidField() に残る。
// それも読んで、エラーで戻ったときに入力が消えないようにする（NOT-005「入力内容を保持したまま保存を中止する」）。
$readValue = function (string $name) use ($valueSource, $noticeEntity): mixed {
    if ($valueSource !== null) {
        return $valueSource[$name] ?? null;
    }
    if ($noticeEntity instanceof InvalidPropertyInterface && $noticeEntity->getInvalidField($name) !== null) {
        return $noticeEntity->getInvalidField($name);
    }

    return $noticeEntity?->get($name);
};
$readErrors = function (string $name) use ($errorSource, $noticeEntity): mixed {
    if ($errorSource !== null) {
        return $errorSource[$name] ?? null;
    }

    return $noticeEntity?->getError($name);
};

// 項目ごとに、表示に使う値をまとめる。
$items = [];
foreach ($fields as $key => $field) {
    $messages = $normalizeErrors($readErrors($field['name']));
    $rawValue = $readValue($field['name']);
    if ($key === 'starts_at' || $key === 'ends_at') {
        $value = $toDateTimeText($rawValue);
    } elseif (is_bool($rawValue)) {
        $value = $rawValue ? '1' : '0';
    } else {
        $value = is_scalar($rawValue) ? (string)$rawValue : '';
    }
    $inputId = 'admin-notice-' . str_replace('_', '-', $key);
    $items[$key] = $field + [
        'id' => $inputId,
        'hintId' => $inputId . '-hint',
        'errorId' => $inputId . '-error',
        'errors' => $messages,
        // エラー表示の場所の中身（2 つ以上あるときは改行で区切る。admin_modal.php と同じ）
        'errorHtml' => implode('<br>', array_map('h', $messages)),
        'value' => $value,
    ];
}
$title = $items['title'];
$body = $items['body'];
$target = $items['target'];
$startsAt = $items['starts_at'];
$endsAt = $items['ends_at'];
$important = $items['is_important'];

$bodyCountId = $body['id'] . '-count';
$bodyLength = mb_strlen(str_replace("\r\n", "\n", $body['value']));

// 掲載先は、定義済みの値でないときは、選ばない状態で出す（NOT-006「定義済みの値以外は受け付けない」）。
if (!NoticeTargets::isValid($target['value'])) {
    $target['value'] = '';
}
$targetListId = $target['id'] . '-list';

// 重要指定は、1（または true）のときだけチェックを入れる。
$isImportant = $important['value'] === '1';

// エラーの概要に出す一覧（フォームに並ぶ順）。項目のエラーは、その入力欄へのリンクにする。
// 掲載先は、ラジオボタンの 1 つ目（FormHelper が付ける id。例：admin-notice-target-site）へ移る。
$summaryItems = [];
foreach ($items as $key => $item) {
    $linkId = $key === 'target' ? $item['id'] . '-' . array_key_first(NoticeTargets::LABELS) : $item['id'];
    $summaryItems[] = ['label' => $item['label'], 'id' => $linkId, 'messages' => $item['errors']];
}
// $fields にない項目のエラー。隠さずに、リンクなしで最後に出す。
$allErrors = $errorSource ?? ($noticeEntity?->getErrors() ?? []);
foreach ($allErrors as $errorField => $errorMessages) {
    if (!isset($fields[$errorField])) {
        $summaryItems[] = [
            'label' => $otherLabels[$errorField] ?? '',
            'id' => '',
            'messages' => $normalizeErrors($errorMessages),
        ];
    }
}
$formMessage = isset($message) && is_string($message) ? $message : null;

/*
 * E チームにお願いすること（NOT-004 の E の担当「PC・スマートフォンで入力しやすいフォームを設計する」）：
 * 【見た目】モック 36-notice-create-popup.png（モーダルだが、別画面のフォームとして同じ並びにする）
 *   ・admin-notice-form（フォーム全体）
 *   ・admin-notice-form__field（項目 1 つ）、__label（項目名）、__hint（案内）、__input（入力欄）
 *   ・admin-notice-form__count（「〇 / 1000 文字」。本文の右下）
 *   ・admin-notice-form__error（エラー。空のときは見えないようにする（:empty））。
 *     エラーがあるときは [aria-invalid="true"] の入力欄を、色だけでなく枠や印でも分かるようにする
 *   ・admin-notice-form__targets（掲載先の fieldset）。モック 36 の「表示先」のような横並びのボタンの形にしてもよいが、
 *     中身はラジオボタンのまま（キーボードの矢印キーで選べる）。admin-notice-form__target-list は掲載先ごとの説明（dl）
 *   ・admin-notice-form__period（掲載期間の fieldset）。広い画面では開始と終了を横に 2 つ並べ、狭い画面では縦に並べる
 *   ・admin-notice-form__check（重要指定のチェックボックスと文字）
 *   ・エラーの概要は admin_notice_error_summary.php、下部の操作（キャンセル・保存のボタン）は
 *     admin_notice_form_actions.php に書いた class を見る
 * 【JavaScript】
 *   ・入力途中の確認（決定事項 20）と、処理中の表示：admin_notice_form_actions.php を見る。
 *     掲載先のラジオボタン、重要指定のチェックボックス、日時の入力欄も「入力」に含める
 *   ・本文の文字数を入力に合わせて数え直す：施設の紹介文（facility_basic_inputs.php）と同じ目印
 *     （data-char-count-input、data-char-count-current、data-char-count-max）。改行は 1 文字として数える
 */
?>
<?= $this->Form->create($noticeEntity, [
    'url' => $addUrl,
    'id' => $formId,
    'class' => 'admin-notice-form',
    // 入力があるまま別の画面へ移動する・タブを閉じるときの確認の目印（決定事項 20）
    'data-leave-guard' => true,
    // FormHelper が作る id（掲載先のラジオボタン）の先頭に付けて、ほかの部品の id と重ならないようにする
    'idPrefix' => 'admin-notice',
]) ?>
    <?= $this->element('admin_notice_error_summary', ['items' => $summaryItems, 'message' => $formMessage]) ?>

    <div class="admin-notice-form__field">
        <label class="admin-notice-form__label" for="<?= h($title['id']) ?>"><?= h($title['label']) ?>（必須）</label>
        <p class="admin-notice-form__hint" id="<?= h($title['hintId']) ?>"><?= h($title['max']) ?> 文字以内</p>
        <?= $this->Form->text($title['name'], [
            'id' => $title['id'],
            'class' => 'admin-notice-form__input',
            'value' => $title['value'],
            'required' => true,
            'maxlength' => $title['max'],
            'aria-describedby' => $title['hintId'] . ' ' . $title['errorId'],
            'aria-invalid' => $title['errors'] !== [] ? 'true' : null,
        ]) ?>
        <p class="admin-notice-form__error" id="<?= h($title['errorId']) ?>"><?= $title['errorHtml'] ?></p>
    </div>

    <div class="admin-notice-form__field">
        <label class="admin-notice-form__label" for="<?= h($body['id']) ?>"><?= h($body['label']) ?>（任意）</label>
        <p class="admin-notice-form__hint" id="<?= h($body['hintId']) ?>">
            <?= h($body['max']) ?> 文字以内。入力した文字は、改行を含めてそのまま表示されます（太字やリンクにはなりません）。
        </p>
        <?= $this->Form->textarea($body['name'], [
            'id' => $body['id'],
            'class' => 'admin-notice-form__input',
            'value' => $body['value'],
            'rows' => 6,
            'maxlength' => $body['max'],
            'aria-describedby' => implode(' ', [$body['hintId'], $bodyCountId, $body['errorId']]),
            'aria-invalid' => $body['errors'] !== [] ? 'true' : null,
            'data-char-count-input' => $bodyCountId,
        ]) ?>
        <p class="admin-notice-form__count" id="<?= h($bodyCountId) ?>" data-char-count-max="<?= h($body['max']) ?>">
            <span data-char-count-current><?= h($bodyLength) ?></span> / <?= h($body['max']) ?> 文字
        </p>
        <p class="admin-notice-form__error" id="<?= h($body['errorId']) ?>"><?= $body['errorHtml'] ?></p>
    </div>

    <fieldset
        class="admin-notice-form__field admin-notice-form__targets"
        aria-describedby="<?= h($targetListId . ' ' . $target['errorId']) ?>"
    >
        <legend class="admin-notice-form__label"><?= h($target['label']) ?>（必須）</legend>
        <?= $this->Form->radio($target['name'], NoticeTargets::LABELS, [
            'value' => $target['value'],
            'required' => true,
            'aria-invalid' => $target['errors'] !== [] ? 'true' : null,
        ]) ?>
        <dl class="admin-notice-form__target-list" id="<?= h($targetListId) ?>">
            <?php foreach (NoticeTargets::LABELS as $targetValue => $targetLabel) : ?>
                <dt><?= h($targetLabel) ?></dt>
                <dd><?= h(NoticeTargets::DESCRIPTIONS[$targetValue]) ?></dd>
            <?php endforeach; ?>
        </dl>
        <p class="admin-notice-form__error" id="<?= h($target['errorId']) ?>"><?= $target['errorHtml'] ?></p>
    </fieldset>

    <fieldset class="admin-notice-form__period" aria-describedby="admin-notice-period-hint">
        <legend class="admin-notice-form__label">掲載期間</legend>
        <p class="admin-notice-form__hint" id="admin-notice-period-hint">日本時間で入力してください。</p>

        <div class="admin-notice-form__field">
            <label class="admin-notice-form__label" for="<?= h($startsAt['id']) ?>">
                <?= h($startsAt['label']) ?>（必須）
            </label>
            <p class="admin-notice-form__hint" id="<?= h($startsAt['hintId']) ?>">この日時から掲載します。</p>
            <?= $this->Form->dateTime($startsAt['name'], [
                'id' => $startsAt['id'],
                'class' => 'admin-notice-form__input',
                'value' => $startsAt['value'],
                // 分まで入れる（秒の欄を出さない）
                'format' => 'Y-m-d\TH:i',
                'required' => true,
                'aria-describedby' => $startsAt['hintId'] . ' ' . $startsAt['errorId'],
                'aria-invalid' => $startsAt['errors'] !== [] ? 'true' : null,
            ]) ?>
            <p class="admin-notice-form__error" id="<?= h($startsAt['errorId']) ?>"><?= $startsAt['errorHtml'] ?></p>
        </div>

        <div class="admin-notice-form__field">
            <label class="admin-notice-form__label" for="<?= h($endsAt['id']) ?>">
                <?= h($endsAt['label']) ?>（任意）
            </label>
            <p class="admin-notice-form__hint" id="<?= h($endsAt['hintId']) ?>">
                掲載開始日時より後にしてください。空のときは、非公開にするまで掲載を続けます。
            </p>
            <?= $this->Form->dateTime($endsAt['name'], [
                'id' => $endsAt['id'],
                'class' => 'admin-notice-form__input',
                'value' => $endsAt['value'],
                'format' => 'Y-m-d\TH:i',
                'aria-describedby' => $endsAt['hintId'] . ' ' . $endsAt['errorId'],
                'aria-invalid' => $endsAt['errors'] !== [] ? 'true' : null,
            ]) ?>
            <p class="admin-notice-form__error" id="<?= h($endsAt['errorId']) ?>"><?= $endsAt['errorHtml'] ?></p>
        </div>
    </fieldset>

    <div class="admin-notice-form__field">
        <div class="admin-notice-form__check">
            <?= $this->Form->checkbox($important['name'], [
                'id' => $important['id'],
                'checked' => $isImportant,
                'aria-describedby' => $important['hintId'] . ' ' . $important['errorId'],
                'aria-invalid' => $important['errors'] !== [] ? 'true' : null,
            ]) ?>
            <label for="<?= h($important['id']) ?>">重要なお知らせにする</label>
        </div>
        <p class="admin-notice-form__hint" id="<?= h($important['hintId']) ?>">
            お知らせの一覧と掲載先で、通常のお知らせより先に、重要の印を付けて表示します。
        </p>
        <p class="admin-notice-form__error" id="<?= h($important['errorId']) ?>"><?= $important['errorHtml'] ?></p>
    </div>

    <?= $this->element('admin_notice_form_actions', [
        'formId' => $formId,
        'buttons' => $saveActions,
        'note' => '「下書き保存」では掲載されません。「公開設定して保存」では、掲載開始日時から掲載されます。',
    ]) ?>
<?= $this->Form->end() ?>
