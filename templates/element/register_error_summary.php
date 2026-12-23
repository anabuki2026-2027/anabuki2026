<?php
/*
 * 【このファイルは？】
 * 新規会員登録で、送ったあとに戻ってきたときに出す、エラーの概要（どの項目に、どんな誤りがあるかの一覧）。
 * 入力エラーとは別に、システムのエラー（登録の処理の失敗）も、再試行の案内と一緒に出す。
 * 画面を開いたとき、フォーカスをこの概要へ移す。設計書 SCR-008 の REG-010（登録フォーム内エラー表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\NoticeMessages;

/**
 * @var \App\View\AppView $this
 * @var array<string, array<string, mixed>> $fields 登録のフォームの項目（必須）。フォームに並ぶ順に書く。
 *   項目名 => ['label' => 画面の項目名, 'id' => 一覧のリンクで移る入力欄の id]。
 *   例：['nickname' => ['label' => 'ニックネーム', 'id' => 'register-nickname'], ...]
 * @var array<string, mixed>|null $errors 項目ごとのエラー（項目名 => 文字、または文字の配列）。
 *   省略すると、Form->create() に渡した Entity のエラー（B チームの入力チェックの結果）を、fields の項目ごとに使う
 * @var string|bool|null $systemError システムのエラー。true か 'unexpected'（登録の処理に失敗した）、
 *   'csrf'（画面を開いてから時間がたち、送信できなかった）。なければ省略する（D チームが渡す）
 * @var bool|null $autofocus 画面を開いたときに、この概要へフォーカスを移すなら true（省略したとき）
 */

/*
 * 使い方（新規会員登録画面のファイル。SCR-008。登録のフォームの中の、いちばん上（最初の入力欄の前）に置く）：
 *
 *    <?= $this->element('register_guide', ['redirect' => $redirect]) ?>
 *    <?= $this->Form->create($user) ?>
 *        <?= $this->element('register_error_summary', [
 *            'fields' => [
 *                'nickname' => ['label' => 'ニックネーム', 'id' => 'register-nickname'],
 *                'email' => ['label' => 'メールアドレス', 'id' => 'register-email'],
 *                'password' => ['label' => 'パスワード', 'id' => 'register-password'],
 *                'password_confirm' => ['label' => 'パスワード（確認）', 'id' => 'register-password-confirm'],
 *                'category' => ['label' => '会員区分', 'id' => 'category-owner'],
 *                （専門家の資格の項目（REG-008・009）、規約の同意（REG-011））
 *            ],
 *            'systemError' => $systemError ?? null,
 *        ]) ?>
 *        （入力欄）
 *    <?= $this->Form->end() ?>
 *
 * ・項目名と入力欄の id は仮（入力欄の部品ができ、B・F チームの項目名が決まったら合わせる）。
 *   会員区分（register_category_select.php）は、ラジオボタンの 1 つ目（category-owner）へ移る。
 * ・Form->create() に Entity を渡せば、B チームの入力チェックのエラーが自動で一覧に入る。
 *   errors を渡すのは、確認用のページなど、Entity がないときだけでよい。
 *
 * 【置く場所】
 * ・モック 43-register-error.png では、登録のボタンのすぐ上にある。この部品は、フォームのいちばん上に置くことをすすめる。
 *   フォーカスが概要へ移ったあと、読み上げソフトや Tab キーで、上から順に項目を直していけるため。
 *   ボタンの上に置くかどうかは、E チームと相談して決めてよい（部品はどちらに置いても動く）。
 *
 * 【エラーの出し方（REG-010「表示方法」「読み上げ」）】
 * ・項目ごとのエラーは、それぞれの入力欄の部品が、入力欄の近くに出す（aria-describedby で入力欄と結び付け、
 *   aria-invalid="true" を付ける。register_category_select.php・login_email_input.php と同じ）。
 * ・この部品は、フォーム全体の概要として、エラーのある項目を「項目名：エラーの文」の一覧で出す。
 *   一覧の項目は、その入力欄へのリンク（href="#入力欄の id"）にする。押すと入力欄へ移り、すぐ直せる。
 * ・エラーがある項目の数を見出しに出す。
 * ・fields にない項目のエラーが errors で渡されたときも、隠さずに、リンクなしで一覧の最後に出す。
 *
 * 【フォーカス（REG-010「フォーカス」）】
 * ・概要に autofocus と tabindex="-1" を付ける。送ったあとに戻ってきた画面を開くと、フォーカスが概要へ移り、
 *   読み上げソフトが見出し（「入力内容を確認してください（2 か所）」など）を最初に読み上げる（expert_review_complete.php と同じ）。
 *   設計書の「最初のエラーまたはエラー概要」のうち、概要のほうにした。何か所に誤りがあるかを、最初に伝えられるため。
 * ・JavaScript は使わない。
 *
 * 【システムのエラー（REG-010「システムエラー」）】
 * ・入力の誤りではなく、登録の処理に失敗したとき（D チームが判断する）。入力エラーの一覧とは別の枠で、
 *   NoticeMessages の文（共通の失敗の文。C チーム決定事項 6）を出し、そのあとに、入力が残っていることと、
 *   パスワードは入力し直すことを書く。
 * ・会員の登録は、途中で失敗したら何も残さない（REG-011「エラー時：一部だけ保存せず」。D チーム）ので、
 *   もう一度送ってもらってよい。
 *
 * 【入力の保持（REG-010「入力保持」）】
 * ・入力エラーとシステムのエラーで戻ったとき、パスワードと、ファイルを除いた入力は、Form->create() の Entity から戻る。
 *   パスワードの欄は、値を戻さない（login_password_input.php と同じ）。パスワードの入力欄の部品を作るときに守る。
 */

// 項目の一覧を確かめる
$fieldList = [];
if (isset($fields) && is_array($fields)) {
    foreach ($fields as $fieldName => $field) {
        $label = is_array($field) && isset($field['label']) && is_string($field['label']) ? trim($field['label']) : '';
        $targetId = is_array($field) && isset($field['id']) && is_string($field['id']) ? $field['id'] : '';
        if (!is_string($fieldName) || $label === '' || !preg_match('/\A[A-Za-z][A-Za-z0-9_-]*\z/', $targetId)) {
            throw new InvalidArgumentException(
                '登録のエラーの概要の fields には、項目名 => [label（項目名）, id（入力欄の id）] を指定してください。'
                . 'id は英字で始まり、英数字・-・_ だけの名前にします。',
            );
        }
        $fieldList[$fieldName] = ['label' => $label, 'id' => $targetId];
    }
}
if ($fieldList === []) {
    throw new InvalidArgumentException('登録のエラーの概要の fields には、登録のフォームの項目を指定してください。');
}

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

// 一覧に出すエラー（フォームに並ぶ順）。
$errorSource = isset($errors) && is_array($errors) ? $errors : null;
$errorItems = [];
foreach ($fieldList as $fieldName => $field) {
    $messages = $errorSource !== null
        ? $normalizeErrors($errorSource[$fieldName] ?? null)
        : $normalizeErrors($this->Form->context()->error($fieldName));
    if ($messages !== []) {
        $errorItems[] = ['label' => $field['label'], 'id' => $field['id'], 'messages' => $messages];
    }
}
// fields にない項目のエラー（errors を渡されたときだけ）。隠さずに、リンクなしで出す。
if ($errorSource !== null) {
    foreach ($errorSource as $fieldName => $messages) {
        if (!isset($fieldList[$fieldName])) {
            $messages = $normalizeErrors($messages);
            if ($messages !== []) {
                $errorItems[] = ['label' => '', 'id' => '', 'messages' => $messages];
            }
        }
    }
}

// システムのエラーの文（NoticeMessages の共通の文）。
$systemMessages = [
    'unexpected' => NoticeMessages::UNEXPECTED,
    'csrf' => NoticeMessages::CSRF,
];
$systemErrorKey = null;
if (isset($systemError) && $systemError === true) {
    $systemErrorKey = 'unexpected';
} elseif (isset($systemError) && is_string($systemError) && $systemError !== '') {
    if (!isset($systemMessages[$systemError])) {
        throw new InvalidArgumentException(
            '登録のエラーの概要の systemError には、true・unexpected・csrf のどれかを指定してください。',
        );
    }
    $systemErrorKey = $systemError;
}

// エラーがなければ、何も出さない。
if ($errorItems === [] && $systemErrorKey === null) {
    return;
}

$useAutofocus = !isset($autofocus) || $autofocus !== false;
$titleId = 'register-errors-title';

/*
 * E チームにお願いすること（見た目。モック 43-register-error.png の REG-010 の赤枠）：
 *   ・register-errors（概要全体。モックでは、うすい色の帯。エラーだと分かる色と、色だけに頼らない印や枠を付ける）
 *   ・register-errors--input（入力の誤り）、register-errors--system（システムのエラー。入力の誤りと見分けられるようにする）
 *   ・register-errors__title（見出し）、__list（エラーの一覧）、__item（1 つ）、__link（入力欄へのリンク）、
 *     __label（項目名）、__message（エラーの文）、__retry（システムのエラーのときの再試行の案内）
 *   ・フォーカスが移ったとき（:focus）に、枠が見えるようにする（tabindex="-1" なので、Tab キーでは止まらない）
 *   ・モックの、エラーのある入力欄を目立たせる枠（オレンジ）は、各入力欄の [aria-invalid="true"] に付ける
 */
?>
<?php if ($systemErrorKey !== null) : ?>
    <div
        class="register-errors register-errors--system"
        aria-labelledby="register-system-error-title"
        tabindex="-1"
        <?= $useAutofocus ? 'autofocus' : '' ?>
    >
        <h2 class="register-errors__title" id="register-system-error-title">登録できませんでした</h2>
        <p class="register-errors__message"><?= h($systemMessages[$systemErrorKey]) ?></p>
        <p class="register-errors__retry">
            入力した内容は残っています。パスワードをもう一度入力してから、登録のボタンを押してください。
        </p>
    </div>
<?php endif; ?>
<?php if ($errorItems !== []) : ?>
    <div
        class="register-errors register-errors--input"
        aria-labelledby="<?= h($titleId) ?>"
        tabindex="-1"
        <?= $useAutofocus && $systemErrorKey === null ? 'autofocus' : '' ?>
    >
        <h2 class="register-errors__title" id="<?= h($titleId) ?>">
            <?= h(rtrim(NoticeMessages::INVALID, '。')) ?>（<?= h((string)count($errorItems)) ?> か所）
        </h2>
        <ul class="register-errors__list">
            <?php foreach ($errorItems as $item) : ?>
                <?php
                // エラーの文（2 つ以上あるときは改行で区切る。admin_modal.php と同じ）
                $messageHtml = implode('<br>', array_map('h', $item['messages']));
                ?>
                <li class="register-errors__item">
                    <?php if ($item['id'] !== '') : ?>
                        <a class="register-errors__link" href="#<?= h($item['id']) ?>">
                            <span class="register-errors__label"><?= h($item['label']) ?>：</span>
                            <span class="register-errors__message"><?= $messageHtml ?></span>
                        </a>
                    <?php else : ?>
                        <span class="register-errors__message"><?= $messageHtml ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
