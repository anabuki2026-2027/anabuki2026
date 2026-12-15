<?php
/*
 * 【このファイルは？】
 * 管理者ダッシュボードの要対応一覧に置く、未対応の通報 1 件分の概要（通報された施設と投稿、本文の抜粋、理由、
 * 受付日時、通報件数）と、口コミ・通報管理の通報詳細へ移動する「確認する」のリンク。
 * 設計書 SCR-018 の ADM-009（通報確認への導線）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\AdminSections;
use App\View\ReportReasons;
use App\View\ReviewTabs;

/**
 * @var \App\View\AppView $this
 * @var int|string $reportId 通報の id（1 以上の整数。必須）。通報詳細の URL に入れる。
 *   同じ投稿への通報をまとめた案件の id にするか、通報 1 件の id にするかは B・D チームと決める
 * @var string $facilityName 通報された投稿の施設名（必須）
 * @var string|null $reviewType 投稿の種類。ReviewTabs の値（general：一般口コミ、expert：専門家評価）。
 *   省略すると「評価」と表示する
 * @var string|null $excerpt 投稿の本文。この部品で先頭の 40 文字だけにして表示する。ないときは出さない
 * @var array<int, string> $reasons 通報の理由（ReportReasons の値の一覧。1 つ以上。必須）。
 *   同じ投稿に違う理由の通報があるときは、すべて渡す。渡した順に表示する（同じ値は 1 回だけ）
 * @var \DateTimeInterface|null $receivedAt 受付日時（いちばん古い未対応の通報）。日本時間で表示する。ないときは「—」
 * @var int $count 通報件数（1 以上。必須）
 * @var int|null $headingLevel 見出し（施設名と投稿の種類）の段（2〜6）。省略すると 3
 */

/*
 * 使い方（管理者ダッシュボード。SCR-018。templates/Admin/Dashboard/index.php の予定）：
 * 要対応一覧（ADM-007）の 1 件ごとに、<li> の中に置く。資格申請の項目（admin_credential_todo.php）と同じ一覧に並べる。
 *
 *    <li>
 *        <?= $this->element('admin_report_todo', [
 *            'reportId' => $report->id,
 *            'facilityName' => $report->facility_name,     // 項目名は仮（B・F チームと決める）
 *            'reviewType' => $report->review_type,         // 同上
 *            'excerpt' => $report->review_body,            // 同上
 *            'reasons' => $report->reasons,                // 同上
 *            'receivedAt' => $report->received_at,         // 同上
 *            'count' => $report->report_count,             // 同上
 *        ]) ?>
 *    </li>
 *
 * 【決まり】
 * ・本文は先頭の 40 文字だけ（ADM-009「本文表示」：ダッシュボードでは必要最小限の抜粋。全文は SCR-020 で確認する）。
 *   改行と続く空白は 1 つの空白にまとめる。
 * ・通報者と投稿者の名前は、受け取らず、表示もしない（ADM-009「動作内容」に含まれず、対応の判断は SCR-020 で行うため）。
 * ・「確認する」は普通のリンクで、口コミ・通報管理の通報詳細（/admin/reviews?report={通報の id}。案）を開く。
 *   通報の id を URL に入れるので、移動したあとも対象の通報が分かる（ADM-009「完成条件：対象を保持して」）。
 *   URL は、口コミ・通報管理の URL（AdminSections。チーム横断 提案事項の案）に、通報を指定する report を付けた案。
 *   D チームと決まったら、下の $detailUrl だけを書きかえる。
 * ・URL の通報の id が正しいか、その管理者が対応してよいかは、D チームが移動先で必ず確かめる
 *   （ADM-009 の D の担当「対象通報を安全に指定して SCR-020 へ遷移させる」）。
 * ・表示継続・非表示の判断は、この部品ではしない（ADM-009「対応処理」：SCR-020 で行う）。
 */

$reportIdText = isset($reportId) && (is_int($reportId) || is_string($reportId)) ? (string)$reportId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $reportIdText)) {
    throw new InvalidArgumentException('通報の項目の reportId には、通報の id（1 以上の整数）を指定してください。');
}
$facilityText = isset($facilityName) && is_string($facilityName) ? trim($facilityName) : '';
if ($facilityText === '') {
    throw new InvalidArgumentException('通報の項目の facilityName（施設名）を指定してください。');
}
if (isset($reviewType) && !ReviewTabs::isValid($reviewType)) {
    throw new InvalidArgumentException('通報の項目の reviewType には、ReviewTabs の値（general・expert）を指定してください。');
}
if (!isset($reasons) || !is_array($reasons) || $reasons === []) {
    throw new InvalidArgumentException('通報の項目の reasons には、ReportReasons の値の一覧（1 つ以上）を指定してください。');
}
foreach ($reasons as $reasonValue) {
    if (!ReportReasons::isValid($reasonValue)) {
        $reasonText = is_scalar($reasonValue) ? (string)$reasonValue : gettype($reasonValue);
        throw new InvalidArgumentException("通報の項目の reasons の「{$reasonText}」は、ReportReasons の値にしてください。");
    }
}
if (!isset($count) || !is_int($count) || $count < 1) {
    throw new InvalidArgumentException('通報の項目の count（通報件数）には、1 以上の整数を指定してください。');
}

// 見出し（例：こもれびカフェの一般口コミ）。投稿の種類がないときは、モック 29-admin-home.png と同じ「評価」。
$targetText = $facilityText . 'の' . (isset($reviewType) ? ReviewTabs::LABELS[$reviewType] : '評価');

// 理由の名前（同じ値は 1 回だけ。渡した順）。
$reasonLabels = array_map(
    fn(string $value): string => ReportReasons::LABELS[$value],
    array_values(array_unique($reasons)),
);

// 本文の抜粋（ADM-009「本文表示」）。先頭の 40 文字を超えるときは、後ろに「…」を付ける。
$excerptLength = 40;
$excerptText = isset($excerpt) && is_string($excerpt) ? trim((string)preg_replace('/\s+/u', ' ', $excerpt)) : '';
if (mb_strlen($excerptText) > $excerptLength) {
    $excerptText = mb_substr($excerptText, 0, $excerptLength) . '…';
}

// 受付日時は日本時間で表示する（アプリの標準のタイムゾーンは UTC のため。review_card.php と同じ）。
$receivedDate = null;
if (isset($receivedAt) && $receivedAt instanceof DateTimeInterface) {
    $local = DateTimeImmutable::createFromInterface($receivedAt)->setTimezone(new DateTimeZone('Asia/Tokyo'));
    $receivedDate = ['text' => $local->format('Y.m.d H:i'), 'datetime' => $local->format(DATE_ATOM)];
}

$level = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6 ? $headingLevel : 3;
$titleId = 'admin-todo-report-' . $reportIdText . '-title';

// 口コミ・通報管理の通報詳細（SCR-020）の URL（案）。
$detailUrl = AdminSections::url(AdminSections::REVIEWS) . '?' . http_build_query(['report' => $reportIdText]);

/*
 * E チームにお願いすること（見た目。モック 29-admin-home.png の「対応が必要なもの」の通報の 1 件分）：
 *   ・資格申請の項目（admin_credential_todo.php）と同じ admin-todo の形。
 *     admin-todo--report は通報の項目（data-admin-todo-type も同じ値）。admin-todo__type はモックの赤い「評価への通報」の札
 *   ・admin-todo__excerpt（本文の抜粋。小さな文字。長い語でも枠からはみ出さないように折り返す）
 *   ・admin-todo__meta（理由・受付日時・通報件数の並び）
 *   ・admin-todo__action と admin-todo__action-target（資格申請の項目と同じ。action-target は見た目では隠す）
 */
?>
<article
    class="admin-todo admin-todo--report"
    data-admin-todo-type="report"
    aria-labelledby="<?= h($titleId) ?>"
>
    <p class="admin-todo__type">
        <span class="admin-todo__type-icon" aria-hidden="true"></span>評価への通報
    </p>
    <h<?= $level ?> class="admin-todo__title" id="<?= h($titleId) ?>"><?= h($targetText) ?></h<?= $level ?>>
    <?php if ($excerptText !== '') : ?>
        <p class="admin-todo__excerpt">「<?= h($excerptText) ?>」</p>
    <?php endif; ?>
    <dl class="admin-todo__meta">
        <div class="admin-todo__meta-item">
            <dt>理由</dt>
            <dd><?= h(implode('、', $reasonLabels)) ?></dd>
        </div>
        <div class="admin-todo__meta-item">
            <dt>受付日時</dt>
            <dd>
                <?php if ($receivedDate !== null) : ?>
                    <time datetime="<?= h($receivedDate['datetime']) ?>"><?= h($receivedDate['text']) ?></time>
                <?php else : ?>
                    —
                <?php endif; ?>
            </dd>
        </div>
        <div class="admin-todo__meta-item">
            <dt>通報</dt>
            <dd><?= h((string)$count) ?>件</dd>
        </div>
    </dl>
    <a class="admin-todo__action" href="<?= $this->Url->build($detailUrl) ?>">
        確認する<span class="admin-todo__action-target">（<?= h($targetText) ?>への通報）</span>
    </a>
</article>
