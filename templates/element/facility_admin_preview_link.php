<?php
/*
 * 【このファイルは？】
 * 運営管理者の施設登録・編集画面の「公開ページを確認」「登録内容を確認」のリンク。各入力領域の保存のボタンの横に置く。
 * 公開・休業の施設は利用者向けの施設詳細を、下書き・非公開の施設は公開前の確認画面を、新しい画面で開く。
 * 設計書 SCR-017 の FAC-012（公開ページ・登録内容確認）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\FacilityStatuses;

/**
 * @var \App\View\AppView $this
 * @var int|string|null $facilityId 対象の施設の id（1 以上の整数）。新規登録の画面（まだ保存していないとき）は省略する。
 *   省略すると、リンクの代わりに「保存すると確認できます」の案内だけを出す
 * @var string|null $status 保存済みの公開状態（FacilityStatuses の値）。facilityId を渡すときは必須。
 *   フォームで選びかけている値ではなく、保存されている値を渡す（リンク先は保存済みの状態で決まるため）
 * @var string $area 置く入力領域の名前（英小文字とハイフン。例：basic、dog、photo。必須）。
 *   1 つの画面に何度も置くので、id を重ねないために使う
 */

/*
 * 使い方（運営管理者の施設登録・編集画面。SCR-017。templates/Admin/Facilities/edit.php・add.php の予定）：
 *
 *    各入力領域の保存のボタンの横（FAC-012「配置場所：各入力領域の操作部分」）：
 *    <div class="facility-form__actions">
 *        <?= $this->Form->button('保存する', ['type' => 'submit']) ?>
 *        <?= $this->element('facility_admin_preview_link', [
 *            'facilityId' => $facility->id,           // 新規登録の画面では渡さない（null）
 *            'status' => $facility->getOriginal('status'), // 保存済みの値。項目名と値は仮
 *            'area' => 'basic',
 *        ]) ?>
 *    </div>
 *
 * 【リンク先（C チームの決定「14. 下書き確認」）】
 * ・公開・休業：利用者が見るのと同じ施設詳細（/facilities/{施設の id}）。shop_public_page_link.php と同じ URL の案。
 * ・下書き・非公開：公開前の確認画面（/admin/facilities/preview/{施設の id} の案）。非公開の施設は施設詳細では
 *   「ページが見つかりません」になるので、運営管理者だけが開ける確認用の入口を D チームが作る（チーム横断 X-19。未合意）。
 *   確認画面は、施設詳細の画面ファイルを使い回し、上部に facility_draft_banner.php の帯を出す。
 *   URL が決まったら、下の $previewUrl だけを書きかえる。
 * ・どちらも新しい画面（タブ）で開く。入力中の編集画面を閉じずに確かめられるようにするため。
 *   rel="noopener" を付け、開いた画面から編集画面を操作できないようにする。
 * ・確認画面に出るのは、保存した内容だけ（未保存の入力は出さない。C チームの決定「14. 下書き確認」）。
 *   リンクの下に、いつも「保存した内容が表示されます」と出し、未保存の変更があるときの注意は E チームの JavaScript で出す。
 */

$facilityIdText = isset($facilityId) && (is_int($facilityId) || is_string($facilityId)) ? (string)$facilityId : '';
$hasFacility = $facilityIdText !== '';
if ($hasFacility && !preg_match('/\A[1-9][0-9]*\z/', $facilityIdText)) {
    throw new InvalidArgumentException('登録内容を確認のリンクの facilityId には、施設の id（1 以上の整数）を指定してください。');
}
$statusValue = $status ?? '';
if ($hasFacility && !FacilityStatuses::isValid($statusValue)) {
    throw new InvalidArgumentException(
        '登録内容を確認のリンクの status には、FacilityStatuses の値（draft・public・closed・private）を指定してください。',
    );
}
$areaText = isset($area) && is_string($area) ? $area : '';
if (!preg_match('/\A[a-z][a-z0-9-]*\z/', $areaText)) {
    throw new InvalidArgumentException('登録内容を確認のリンクの area には、英小文字とハイフンの名前（例：basic）を指定してください。');
}

$isPublished = in_array($statusValue, [FacilityStatuses::PUBLIC, FacilityStatuses::CLOSED], true);
$noteId = 'facility-admin-preview-' . $areaText . '-note';
$unsavedId = 'facility-admin-preview-' . $areaText . '-unsaved';

$linkUrl = '';
$linkText = '';
$note = '';
if ($hasFacility) {
    // リンク先（案）。公開・休業は施設詳細、下書き・非公開は公開前の確認画面（D チームが作る入口。X-19）。
    $linkUrl = $isPublished
        ? $this->Url->build('/facilities/' . $facilityIdText)
        : $this->Url->build('/admin/facilities/preview/' . $facilityIdText);
    $linkText = $isPublished ? '公開ページを確認' : '登録内容を確認';
    $note = match ($statusValue) {
        FacilityStatuses::CLOSED => '休業中として表示されます（営業時間と同伴条件は表示されません）。保存した内容が表示されます。',
        FacilityStatuses::PUBLIC => '利用者に見えている公開ページです。保存した内容が表示されます。',
        default => FacilityStatuses::LABELS[$statusValue] . 'のため、利用者には表示されていません。'
            . '公開する前の確認用の画面で、保存した内容が表示されます。',
    };
}

/*
 * E チームにお願いすること：
 * 【見た目】
 *   ・facility-admin-preview（全体）。保存のボタンの横に並ぶ、控えめな枠のボタン（shop_public_page_link.php の
 *     --inline と同じ形）。--draft・--private は、公開されていないことが分かる印（「公開前」など）を付けてもよい
 *   ・facility-admin-preview__link、__icon（「↗」。読み上げない）、
 *     __new-window（「（新しい画面で開きます）」。見た目では隠し、読み上げには残す）
 *   ・facility-admin-preview__note（リンク先の説明。小さな文字）
 *   ・facility-admin-preview__unsaved（未保存の変更があるときの注意。注意の色）
 *   ・facility-admin-preview__pending（新規登録で、まだ確認できないときの案内）
 * 【JavaScript】未保存の変更の注意（C チームの決定「14. 下書き確認」）
 *   ・同じフォームの入力欄が変わったら（input・change）、そのフォームの中の [data-unsaved-notice] の hidden を外す。
 *     送ったら（submit）また隠す。読み上げソフトにも伝わるよう、注意は role="status" の中に入れてある
 *   ・JavaScript がないときは注意は出ないが、__note の「保存した内容が表示されます」で同じことを伝えている
 */
?>
<div class="facility-admin-preview facility-admin-preview--<?= h($hasFacility ? $statusValue : 'new') ?>">
    <?php if (!$hasFacility) : ?>
        <p class="facility-admin-preview__pending">
            施設を保存すると、ここから登録内容を確認できます（保存すると、下書きとして登録されます）。
        </p>
    <?php else : ?>
        <a
            class="facility-admin-preview__link"
            href="<?= $linkUrl ?>"
            target="_blank"
            rel="noopener"
            aria-describedby="<?= h($noteId . ' ' . $unsavedId) ?>"
        >
            <?= h($linkText) ?><span class="facility-admin-preview__new-window">（新しい画面で開きます）</span>
            <span class="facility-admin-preview__icon" aria-hidden="true"></span>
        </a>
        <p class="facility-admin-preview__note" id="<?= h($noteId) ?>"><?= h($note) ?></p>
        <div role="status">
            <p class="facility-admin-preview__unsaved" id="<?= h($unsavedId) ?>" data-unsaved-notice hidden>
                未保存の変更は確認画面に反映されません。先に保存してください。
            </p>
        </div>
    <?php endif; ?>
</div>
