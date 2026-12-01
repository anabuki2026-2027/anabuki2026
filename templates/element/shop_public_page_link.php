<?php
/*
 * 【このファイルは？】
 * 施設管理画面の「公開ページを確認」のリンク。対象施設の利用者向けの施設詳細画面を、新しい画面で開く。
 * 画面上部に置くときは、休業中・非公開のときに、お客様にどう見えるかの案内も出す。
 * 設計書 SCR-016 の SHOP-013（利用者側公開画面確認）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var int|string $facilityId 対象の施設の id（1 以上の整数。必須）。公開ページの URL に使う
 * @var string $status 施設の公開状態（必須）。public（公開）・closed（休業）・draft（下書き）・private（非公開）のどれか。
 *   shop_qr_code.php に渡すものと同じ値（D チームが施設のデータから渡す）
 * @var string|null $variant 置く場所。header（画面上部。状態の案内も出す）か inline（ダッシュボード・各編集画面の
 *   ボタンの並びの中。リンクだけ）。省略すると header。header は 1 ページに 1 つだけ置く（案内の id が重なるため）
 */

/*
 * 使い方（施設管理画面のファイル。SCR-016。templates/Manage/Facilities/view.php の予定）：
 *
 *    画面上部（施設の選択の横。モック 22-shop-dashboard.png の「公開ページを見る」）：
 *    <?= $this->element('shop_public_page_link', [
 *        'facilityId' => $facility->id,
 *        'status' => $facility->status,     // 項目名と値は仮。B・F チームと決まったら、呼び出す側で合わせる
 *    ]) ?>
 *
 *    ダッシュボード・各編集画面（保存のボタンの横など。モック 23-shop-info.png の「公開ページを確認」）：
 *    <?= $this->element('shop_public_page_link', [
 *        'facilityId' => $facility->id,
 *        'status' => $facility->status,
 *        'variant' => 'inline',
 *    ]) ?>
 *
 * 【リンク先】
 * ・利用者が見るのと同じ施設詳細（/facilities/{施設の id}）を開く。管理画面用の別の表示は作らない
 *   （SHOP-013「完成条件：管理対象と同じ施設の利用者向け表示」）。URL は案（shop_qr_code.php と同じ）。
 * ・新しい画面（タブ）で開く（SHOP-013「別画面または別タブ」）。入力中の管理画面を閉じずに確かめられるようにするため。
 *   rel="noopener" を付け、開いた画面から管理画面を操作できないようにする。
 * ・休業中・下書き・非公開でもリンクは出す。お客様に見える表示（休業中の表示や「ページが見つかりません」）を、
 *   そのまま確かめられるようにするため（SHOP-013「休業・非公開時」）。
 *   非公開の施設を施設管理者にだけ見せるかなど、遷移の制御は D チーム（SHOP-013 の D の担当）。
 * ・保存していない入力は、公開ページには出ない。編集画面に置くときは、リンクの近くで「保存してから確認」と分かるように、
 *   画面のファイルで保存のボタンの横に置く（運営確認前の下書きを見せる方法は SCR-016 No.10 で未決定）。
 */

$facilityIdText = isset($facilityId) && (is_int($facilityId) || is_string($facilityId)) ? (string)$facilityId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $facilityIdText)) {
    throw new InvalidArgumentException('公開ページを確認のリンクの facilityId には、施設の id（1 以上の整数）を指定してください。');
}
$statusValue = $status ?? '';
if (!in_array($statusValue, ['public', 'closed', 'draft', 'private'], true)) {
    throw new InvalidArgumentException(
        '公開ページを確認のリンクの status には、public・closed・draft・private のどれかを指定してください。',
    );
}
$variantValue = isset($variant) && $variant === 'inline' ? 'inline' : 'header';

// 公開ページの URL（案）。
$facilityUrl = $this->Url->build('/facilities/' . $facilityIdText);

// 画面上部に出す、公開状態ごとの案内（SHOP-013「休業・非公開時」）。文言は shop_qr_code.php の注意にそろえている。
$statusNote = match ($statusValue) {
    'closed' => '休業中です。公開ページには、お客様向けに休業中と表示されます。',
    'draft', 'private' => '公開されていません。お客様が公開ページを開くと「ページが見つかりません」と表示されます。',
    default => '',
};
$showNote = $variantValue === 'header' && $statusNote !== '';
$noteId = 'shop-public-link-note';

/*
 * E チームにお願いすること（見た目）：
 *   ・shop-public-link（全体）。--header：モック 22-shop-dashboard.png の右上の「公開ページを見る ↗」の枠のボタン。
 *     --inline：モック 23-shop-info.png の「公開ページを確認」（保存のボタンの横の、控えめな枠のボタン）
 *   ・shop-public-link__icon（「↗」の絵。新しい画面で開くことを見た目で伝える。読み上げない）
 *   ・shop-public-link__new-window（「（新しい画面で開きます）」）。見た目では隠し、読み上げには残す
 *     （アイコンで同じことを伝えているため。expert_review_flow.php の post-flow__state と同じ隠し方）
 *   ・shop-public-link__note（休業中・非公開の案内。--closed は注意、--draft・--private は警告の色）
 * JavaScript はいらない（普通のリンクの target="_blank" で開く）。
 */
?>
<div class="shop-public-link shop-public-link--<?= h($variantValue) ?>">
    <a
        class="shop-public-link__link"
        href="<?= $facilityUrl ?>"
        target="_blank"
        rel="noopener"
        <?= $showNote ? 'aria-describedby="' . h($noteId) . '"' : '' ?>
    >
        公開ページを確認<span class="shop-public-link__new-window">（新しい画面で開きます）</span>
        <span class="shop-public-link__icon" aria-hidden="true"></span>
    </a>
    <?php if ($showNote) : ?>
        <p class="shop-public-link__note shop-public-link__note--<?= h($statusValue) ?>" id="<?= h($noteId) ?>">
            <?= h($statusNote) ?>
        </p>
    <?php endif; ?>
</div>
