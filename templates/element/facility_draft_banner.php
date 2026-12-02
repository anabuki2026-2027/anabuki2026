<?php
/*
 * 【このファイルは？】
 * 公開前の確認画面の上部に出す帯。「下書きの確認（公開されていません）」と、保存した内容だけが出ていることを伝える。
 * 運営管理者が、下書き・非公開の施設を、利用者向けの施設詳細と同じ見た目で確かめるときに使う。
 * 設計書 SCR-017 の FAC-012（公開ページ・登録内容確認）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\FacilityStatuses;

/**
 * @var \App\View\AppView $this
 * @var string $status 確認している施設の、保存済みの公開状態。draft（下書き）か private（非公開）（必須）
 * @var string|null $savedAt 最後に保存した日時（例：2026-12-01 14:30:00。日本時間）。省略すると日時は出さない
 */

/*
 * 使い方（公開前の確認画面。施設詳細の画面ファイルを使い回す。C チームの決定「14. 下書き確認」）：
 *
 *    D チームが作る確認用の入口（/admin/facilities/preview/{施設の id} の案。チーム横断 X-19）から、
 *    施設詳細と同じ画面ファイルを表示し、いちばん上（ヘッダーのすぐ下）にこの帯を出す。
 *    <?php if ($isDraftPreview) : ?>
 *        <?= $this->element('facility_draft_banner', [
 *            'status' => $facility->status,          // 項目名と値は仮
 *            'savedAt' => $facility->modified?->i18nFormat('yyyy-MM-dd HH:mm:ss', 'Asia/Tokyo'),
 *        ]) ?>
 *    <?php endif; ?>
 *
 * ・出すのは、保存されている内容だけ。編集画面で入力中の内容は出さない（C チームの決定「14. 下書き確認」）。
 * ・確認画面は、利用者に見せる画面ではない。検索エンジンに載らないよう、D チームは確認画面に noindex を付け、
 *   運営管理者だけが開けるようにする（FAC-012 の D の担当）。
 * ・確認画面では、口コミの投稿・お気に入りなどの操作は押しても保存されないようにするか、出さない（D チームと相談）。
 * ・公開・休業の施設は、この帯を出さずに、ふつうの施設詳細で確かめる（facility_admin_preview_link.php のリンク先）。
 */

$statusValue = $status ?? '';
if (!in_array($statusValue, [FacilityStatuses::DRAFT, FacilityStatuses::PRIVATE], true)) {
    throw new InvalidArgumentException('確認画面の帯の status には、draft（下書き）か private（非公開）を指定してください。');
}
$title = $statusValue === FacilityStatuses::DRAFT
    ? '下書きの確認（公開されていません）'
    : '非公開の施設の確認（公開されていません）';

// 保存した日時。読めない値のときは出さない。
$savedAtText = '';
if (isset($savedAt) && is_string($savedAt)) {
    $savedAtDate = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $savedAt, new DateTimeZone('Asia/Tokyo'));
    if ($savedAtDate !== false && $savedAtDate->format('Y-m-d H:i:s') === $savedAt) {
        $savedAtText = $savedAtDate->format('Y年n月j日 H:i');
    }
}

/*
 * E チームにお願いすること（見た目）：
 *   ・facility-draft-banner（全体）。画面の幅いっぱいの、目立つ色の帯（警告の色）。スクロールしても見えるよう、
 *     上に固定してもよい（そのときは、下の内容が帯に隠れないようにする）
 *   ・facility-draft-banner__title（太字）、__text（説明）、__saved（保存した日時）
 *   ・--draft と --private で、色を少し変えてもよい
 * JavaScript はいらない。
 */
?>
<aside
    class="facility-draft-banner facility-draft-banner--<?= h($statusValue) ?>"
    aria-labelledby="facility-draft-banner-title"
>
    <p class="facility-draft-banner__title" id="facility-draft-banner-title"><?= h($title) ?></p>
    <p class="facility-draft-banner__text">
        運営管理者だけが見ている確認用の画面です。利用者には表示されていません。
        保存した内容が表示されています（保存していない変更は出ません）。
        <?php if ($savedAtText !== '') : ?>
            <span class="facility-draft-banner__saved">最後に保存した日時：<?= h($savedAtText) ?></span>
        <?php endif; ?>
    </p>
    <p class="facility-draft-banner__text">
        確かめ終わったら、この画面を閉じて、編集の画面に戻ってください。
    </p>
</aside>
