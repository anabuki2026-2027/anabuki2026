<?php
/*
 * 【このファイルは？】
 * 専門家評価の投稿完了の表示。受付が完了したことと対象の施設名、公開状態（公開中・確認待ち）を表示する。
 * 保存できたか分からないときは、再投稿を促さずに、確認の方法を案内する。
 * 設計書 SCR-015 の EXP-011（投稿完了表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string $facilityName 対象の施設名。必須
 * @var string $status 保存の結果と公開状態（D チームが保存の結果から決めて渡す。必須）
 *   - published：保存でき、すぐ公開された（チーム横断 提案事項 7 節の案は「投稿後すぐ公開」）
 *   - pending：保存でき、運営の確認待ち（公開のタイミングが「運営確認後」に決まったときに使う）
 *   - unknown：保存できたか判断できない（EXP-011「エラー時」）
 * @var bool|null $isUpdate すでにある自分の評価を更新したときは true（1 人 1 施設 1 件で、2 回目からは更新。
 *   チーム横断 提案事項「専門家の再評価」）。省略すると false（新しい投稿）
 * @var string|null $actions 完了表示の中に置く、次の操作のリンクの HTML（EXP-012。施設詳細・マイページへの導線）。
 *   そのまま表示するので、値は呼び出す側で作ったもの（element の結果など）だけを渡す
 * @var int|null $headingLevel 完了の見出しの段（2～6）。省略すると 2（画面の見出し「評価を投稿」の h1 の下）
 * @var bool|null $autofocus 画面を開いたときに、完了の見出しへフォーカスを移すなら true（省略したとき）。
 *   確認用のページなど、ほかの内容と一緒に並べるときだけ false にする
 */

/*
 * 使い方（専門家評価の画面ファイル。SCR-015。投稿が成功したら、フォームの代わりに、フォームがあった場所に置く）：
 *
 *    <?= $this->element('expert_review_flow', ['current' => 'complete']) ?>   // 投稿フロー（EXP-003）
 *    <h1>評価を投稿</h1>
 *    <?php if ($status !== null) : ?>   // D チームが保存の結果を渡したとき
 *        <?= $this->element('expert_review_complete', [
 *            'facilityName' => $facility->name,
 *            'status' => $status,
 *            'isUpdate' => $isUpdate,
 *            'actions' => $this->element('expert_review_next_links', [   // 投稿完了後の遷移（EXP-012）
 *                'facilityId' => $facility->id,
 *                'status' => $status,
 *            ]),
 *        ]) ?>
 *    <?php else : ?>
 *        （フォーム）
 *    <?php endif; ?>
 *
 * 【決まり】
 * ・完了の表示を出すときは、フォームを出さない。同じ評価を誤って送り直さないようにするため（EXP-011「完成条件」）。
 * ・status は、D チームが保存の結果から決める。この部品では判定しない。
 * ・unknown のときは「もう一度投稿してください」とは書かない。保存できているのに送り直すと、二重に登録されるため。
 *   代わりに、マイページか施設の詳細画面で確かめるよう案内する（EXP-011「エラー時」）。
 *   「再読み込みして確認」（NoticeMessages::UNKNOWN_RESULT）も使わない。フォームを送った結果の画面では、
 *   再読み込みで同じ内容がもう一度送られることがあるため（C チーム決定事項 15 の「登録・更新では再読み込みを出さない」と同じ考え）。
 * ・確認待ち（pending）のときは、施設の詳細画面にはまだ出ないことを書く。公開されたと誤解しないようにするため（EXP-012）。
 * ・完了の見出しには autofocus と tabindex="-1" を付ける。画面を開いたときにフォーカスが見出しへ移り、
 *   読み上げソフトが結果を最初に読み上げる（Tab キーでは止まらない）。
 */

$facilityNameText = isset($facilityName) && is_string($facilityName) ? trim($facilityName) : '';
if ($facilityNameText === '') {
    throw new InvalidArgumentException('専門家評価の投稿完了の facilityName には、施設名を指定してください。');
}
$statusValue = $status ?? '';
if (!in_array($statusValue, ['published', 'pending', 'unknown'], true)) {
    throw new InvalidArgumentException(
        '専門家評価の投稿完了の status には、published・pending・unknown のどれかを指定してください。',
    );
}
$isUpdateValue = isset($isUpdate) && $isUpdate === true;
$actionsHtml = isset($actions) && is_string($actions) ? $actions : '';
$headingLevelValue = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6
    ? $headingLevel
    : 2;
$headingTag = 'h' . $headingLevelValue;
$useAutofocus = !isset($autofocus) || $autofocus !== false;

// 見出しと説明（投稿か更新か、保存の結果で変える）
$verb = $isUpdateValue ? '更新' : '投稿';
if ($statusValue === 'unknown') {
    $title = $verb . 'の結果を確認できませんでした';
    $message = '「' . $facilityNameText . '」への専門家評価が保存されたかを、確認できませんでした。';
} else {
    $title = '専門家評価を' . $verb . 'しました';
    $message = '「' . $facilityNameText . '」への専門家評価の' . $verb . 'を受け付けました。';
}

// 公開状態（EXP-011「公開状態」）。unknown のときは公開状態が分からないので出さない。
$publication = match ($statusValue) {
    'published' => [
        'label' => '公開中',
        'description' => '施設の詳細画面の「専門家評価」に表示されています。',
    ],
    'pending' => [
        'label' => '確認待ち',
        'description' => '運営の確認が済むと、施設の詳細画面に表示されます。それまでは公開されません。'
            . '確認の状況は、マイページで見られます。',
    ],
    default => null,
};

// unknown のときの確認方法の案内（EXP-011「エラー時：再投稿を促さず、確認方法を案内する」）
$guide = '保存できている場合があるので、もう一度' . $verb . 'する前に、マイページか施設の詳細画面で、'
    . '評価が保存されているかを確かめてください。保存されていなかったときだけ、もう一度' . $verb . 'してください。';

/*
 * E チームにお願いすること（見た目。モックはないので、モック 20-review-expert.png のフォームの枠と同じ場所・幅で）：
 *   ・expert-review-complete（完了の枠）。--published・--pending・--unknown で、結果の違いが分かるようにする
 *     （unknown は注意の見た目。色だけでなく、印や見出しの文でも分かる）
 *   ・expert-review-complete__title（見出し。フォーカスが移るので、フォーカスの枠を消さずに目立ちすぎない形にする）、
 *     __message（説明）
 *   ・expert-review-complete__status（公開状態の欄。<dl>）、__status-label（「公開状態」）、
 *     __status-value（「公開中」「確認待ち」。ラベルのような見た目）、__status-description（公開状態の説明）
 *   ・expert-review-complete__guide（unknown のときの確認方法の案内）
 *   ・expert-review-complete__actions（次の操作のリンクの場所。EXP-012）
 */
?>
<section
    class="expert-review-complete expert-review-complete--<?= h($statusValue) ?>"
    aria-labelledby="expert-review-complete-title"
    data-expert-review-complete="<?= h($statusValue) ?>"
>
    <<?= $headingTag ?>
        class="expert-review-complete__title"
        id="expert-review-complete-title"
        tabindex="-1"
        <?= $useAutofocus ? 'autofocus' : '' ?>
    ><?= h($title) ?></<?= $headingTag ?>>
    <p class="expert-review-complete__message"><?= h($message) ?></p>

    <?php if ($publication !== null) : ?>
        <dl class="expert-review-complete__status">
            <dt class="expert-review-complete__status-label">公開状態</dt>
            <dd class="expert-review-complete__status-value"><?= h($publication['label']) ?></dd>
        </dl>
        <p class="expert-review-complete__status-description"><?= h($publication['description']) ?></p>
    <?php else : ?>
        <p class="expert-review-complete__guide"><?= h($guide) ?></p>
    <?php endif; ?>

    <?php if ($actionsHtml !== '') : ?>
        <div class="expert-review-complete__actions">
            <?= $actionsHtml ?>
        </div>
    <?php endif; ?>
</section>
