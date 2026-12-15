<?php
/*
 * 【このファイルは？】
 * 管理者ダッシュボードの要対応一覧に置く、資格申請 1 件分の概要（申請者、申請級、申請日、現在状態）と、
 * 会員管理の資格審査へ移動する「確認する」のリンク。設計書 SCR-018 の ADM-008（資格申請確認への導線）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\AdminSections;
use App\View\CredentialStatuses;

/**
 * @var \App\View\AppView $this
 * @var int|string $applicationId 資格申請の id（1 以上の整数。必須）。資格審査の URL に入れる
 * @var string $applicantName 申請者の表示名（ニックネーム。必須）。後ろに「さん」を付けて表示する
 * @var string|null $qualification 申請した資格の名前（例：ドッグインタープリター）
 * @var string|null $grade 申請した級の表示（例：3級）
 * @var \DateTimeInterface|null $appliedAt 申請日時。日本時間の日付（例：2026.10.19）で表示する。ないときは「—」
 * @var string $status 現在の状態（必須）。CredentialStatuses の値（pending など）
 * @var int|null $headingLevel 申請者の見出しの段（2〜6）。省略すると 3
 */

/*
 * 使い方（管理者ダッシュボード。SCR-018。templates/Admin/Dashboard/index.php の予定）：
 * 要対応一覧（ADM-007）の 1 件ごとに、<li> の中に置く。通報の項目（ADM-009）と同じ一覧に並べる。
 *
 *    <ul class="admin-todo-list">
 *        <?php foreach ($pendingApplications as $application) : ?>
 *            <li>
 *                <?= $this->element('admin_credential_todo', [
 *                    'applicationId' => $application->id,
 *                    'applicantName' => $application->user->nickname,
 *                    'qualification' => $application->qualification_name,   // 項目名は仮（B・F チームと決める）
 *                    'grade' => $application->grade_label,                  // 同上
 *                    'appliedAt' => $application->created,
 *                    'status' => $application->status,
 *                ]) ?>
 *            </li>
 *        <?php endforeach; ?>
 *    </ul>
 *
 * 【決まり】
 * ・認定番号とメールアドレスは、受け取らず、表示もしない（ADM-008「個人情報」：対応の判断に要らないため）。
 *   モック 29-admin-home.png には認定番号が出ているが、設計書を優先する。認定番号は会員管理の資格審査で確認する。
 * ・「確認する」は普通のリンクで、会員管理の資格審査（/admin/users?application={申請の id}。案）を開く。
 *   申請の id を URL に入れるので、移動したあとも対象の申請が分かる（ADM-008「完成条件：対象を保持して」）。
 *   URL は、会員管理の URL（AdminSections。チーム横断 提案事項の案）に、申請を指定する application を付けた案。
 *   D チームと決まったら、下の $reviewUrl だけを書きかえる。
 * ・URL の申請の id が正しいか、その管理者が審査してよいか、申請がまだ確認待ちかは、D チームが移動先で必ず確かめる
 *   （ADM-008 の D の担当「対象申請を安全に指定して SCR-019 へ遷移させる」）。
 * ・承認・差し戻しは、この部品ではしない（ADM-008「審査処理」：SCR-019 で扱う）。
 */

$applicationIdText = isset($applicationId) && (is_int($applicationId) || is_string($applicationId))
    ? (string)$applicationId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $applicationIdText)) {
    throw new InvalidArgumentException('資格申請の項目の applicationId には、資格申請の id（1 以上の整数）を指定してください。');
}
$nameText = isset($applicantName) && is_string($applicantName) ? trim($applicantName) : '';
if ($nameText === '') {
    throw new InvalidArgumentException('資格申請の項目の applicantName（申請者の表示名）を指定してください。');
}
$statusValue = $status ?? '';
if (!CredentialStatuses::isValid($statusValue)) {
    throw new InvalidArgumentException(
        '資格申請の項目の status には、CredentialStatuses の値（pending・approved・rejected）を指定してください。',
    );
}

// 申請した資格と級（例：ドッグインタープリター 3級）。片方だけでも出す。どちらもないときは出さない。
$credentialText = implode(' ', array_filter(
    [
        isset($qualification) && is_string($qualification) ? trim($qualification) : '',
        isset($grade) && is_string($grade) ? trim($grade) : '',
    ],
    fn(string $part): bool => $part !== '',
));

// 申請日は日本時間で表示する（アプリの標準のタイムゾーンは UTC のため。review_card.php と同じ）。
$appliedDate = null;
if (isset($appliedAt) && $appliedAt instanceof DateTimeInterface) {
    $local = DateTimeImmutable::createFromInterface($appliedAt)->setTimezone(new DateTimeZone('Asia/Tokyo'));
    // 表示はモック 29-admin-home.png の「申請日 2026.10.19」の形
    $appliedDate = ['text' => $local->format('Y.m.d'), 'datetime' => $local->format('Y-m-d')];
}

$level = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6 ? $headingLevel : 3;
$titleId = 'admin-todo-credential-' . $applicationIdText . '-title';

// 会員管理の資格審査（SCR-019）の URL（案）。
$reviewUrl = AdminSections::url(AdminSections::USERS) . '?' . http_build_query(['application' => $applicationIdText]);

/*
 * E チームにお願いすること（見た目。モック 29-admin-home.png の「対応が必要なもの」の 1 件分）：
 *   ・admin-todo（1 件分の箱）。通報の項目（ADM-009）も同じ admin-todo を使う予定。
 *     admin-todo--credential は資格の確認の項目（data-admin-todo-type も同じ値）
 *   ・admin-todo__type（「資格の確認」の札。モックの左の緑の札）と、admin-todo__type-icon（絵。読み上げない）
 *   ・admin-todo__title（申請者。太字）と、admin-todo__subject（資格と級）
 *   ・admin-todo__meta（申請日・状態の並び。dt の「申請日」「状態」は見えていてよい）、
 *     admin-todo__status と admin-todo__status--pending など（状態の札。状態ごとに色を変えてもよい）
 *   ・admin-todo__action（「確認する」のボタンの形のリンク）。
 *     admin-todo__action-target（「（〇〇 さんの資格申請）」）は、見た目では隠し、読み上げには残す。
 *     「確認する」が一覧にいくつも並ぶので、読み上げソフトでどの申請のリンクかを区別できるようにするため
 *   ・スマートフォンでは、モック mobile/29-admin-home.png のように縦に並べ、「確認する」を横いっぱいにする
 */
?>
<article
    class="admin-todo admin-todo--credential"
    data-admin-todo-type="credential"
    aria-labelledby="<?= h($titleId) ?>"
>
    <p class="admin-todo__type">
        <span class="admin-todo__type-icon" aria-hidden="true"></span>資格の確認
    </p>
    <h<?= $level ?> class="admin-todo__title" id="<?= h($titleId) ?>">
        <?= h($nameText) ?> さん<?php if ($credentialText !== '') : ?><span
            class="admin-todo__subject">（<?= h($credentialText) ?>）</span><?php endif; ?>
    </h<?= $level ?>>
    <dl class="admin-todo__meta">
        <div class="admin-todo__meta-item">
            <dt>申請日</dt>
            <dd>
                <?php if ($appliedDate !== null) : ?>
                    <time datetime="<?= h($appliedDate['datetime']) ?>"><?= h($appliedDate['text']) ?></time>
                <?php else : ?>
                    —
                <?php endif; ?>
            </dd>
        </div>
        <div class="admin-todo__meta-item">
            <dt>状態</dt>
            <dd>
                <span class="admin-todo__status admin-todo__status--<?= h($statusValue) ?>">
                    <?= h(CredentialStatuses::LABELS[$statusValue]) ?>
                </span>
            </dd>
        </div>
    </dl>
    <a class="admin-todo__action" href="<?= $this->Url->build($reviewUrl) ?>">
        確認する<span class="admin-todo__action-target">（<?= h($nameText) ?> さんの資格申請）</span>
    </a>
</article>
