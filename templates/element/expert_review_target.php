<?php
/*
 * 【このファイルは？】
 * 専門家評価で、評価する施設（画像、カテゴリ、地域、施設名）と、評価する人（表示名、専門家であること、認定）を表示する。
 * 設計書 SCR-015 の EXP-004（投稿対象・評価者情報表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string $facilityName 施設名。必須
 * @var string|null $category カテゴリの表示名（例：「カフェ」）。ないときは出さない
 * @var string|null $area 地域の表示名（例：「渋谷区」）。ないときは出さない
 * @var string|null $imageSrc 施設の代表画像の場所。ないときは共通の代替画像になる（facility_image.php）
 * @var bool|null $imageStock 運営が用意した既定の写真なら true（facility_image.php の stock と同じ）
 * @var string $reviewerName ログインしている評価者の表示名。必須
 * @var string|null $certification 公開してよい認定の表示（例：「認定2級」）。ないときは出さない。
 *   認定番号など、公開しない資格の情報は渡さない（EXP-004「公開可能な認定級等」）
 */

/*
 * 使い方（専門家評価の画面ファイル。SCR-015。画面の見出しと、評価のフォームの間に置く）：
 *
 *    <?= $this->element('expert_review_target', [
 *        'facilityName' => $facility->name,
 *        'category' => （カテゴリの表示名。例：「カフェ」）,
 *        'area' => （地域の表示名。例：「渋谷区」）,
 *        'imageSrc' => $facility->image_path,
 *        'imageStock' => $facility->image_is_stock,
 *        'reviewerName' => （ログインしている本人の表示名）,
 *        'certification' => （本人の、公開してよい認定の表示。例：「認定2級」）,
 *    ]) ?>
 *
 * 施設と会員のデータの項目名（image_path など）は仮。B・F チームと決まったら、呼び出す側で合わせる。
 *
 * 【決まり】
 * ・施設と評価者は、D チームが確認して渡したもの（ログインしている本人と、URL の施設）だけを表示する。
 *   この部品は表示だけで、フォームに会員の id などは入れない。別の施設・別の会員として投稿できないようにするのは、
 *   保存するときの D チームの確認（EXP-004「完成条件」、EXP-009「サーバー確認」）。
 * ・施設や有効な資格を確認できないときは、D チームがこの部品もフォームも出さない（EXP-004「エラー時」）。
 *   そのため、施設名か表示名が空で呼ばれたときは、まちがいとしてエラーにする。
 * ・画面の表記は「専門家」にする（チーム横断 提案事項「名称」。モックの「有識者」は使わない）。
 *   「専門家」の印は、専門家評価のカード（expert_review_card.php）と同じ言葉にする。
 * ・認定の級などは、まだ決まっていない（チーム横断 提案事項「専門家の資格」）。渡された文字をそのまま出す。
 */

$facilityNameText = isset($facilityName) && is_string($facilityName) ? trim($facilityName) : '';
if ($facilityNameText === '') {
    throw new InvalidArgumentException('評価する施設と評価者の表示の facilityName には、施設名を指定してください。');
}
$reviewerNameText = isset($reviewerName) && is_string($reviewerName) ? trim($reviewerName) : '';
if ($reviewerNameText === '') {
    throw new InvalidArgumentException('評価する施設と評価者の表示の reviewerName には、評価者の表示名を指定してください。');
}
$categoryText = isset($category) && is_string($category) ? trim($category) : '';
$areaText = isset($area) && is_string($area) ? trim($area) : '';
$certificationText = isset($certification) && is_string($certification) ? trim($certification) : '';

// カテゴリと地域は、モックの「カフェ・渋谷区」の形で、あるものだけを「・」でつなぐ。
$metaItems = [];
if ($categoryText !== '') {
    $metaItems[] = ['class' => 'expert-review-target__category', 'text' => $categoryText];
}
if ($areaText !== '') {
    $metaItems[] = ['class' => 'expert-review-target__area', 'text' => $areaText];
}

// 「〇〇 さん（認定2級）として投稿します」の（認定2級）の部分。文の途中に空白が入らないように、ここで作っておく。
$certificationHtml = '';
if ($certificationText !== '') {
    $certificationHtml = '（<span class="expert-review-target__certification">' . h($certificationText) . '</span>）';
}

/*
 * E チームにお願いすること（見た目。モック 20-review-expert.png の、見出しの下の施設のカード）：
 *   ・expert-review-target（枠。画像を左、文を右に並べる。狭い画面では、画像を小さくするか縦に並べる）
 *   ・expert-review-target__image（画像の入れ物。中は facility_image.php の facility-image--card）
 *   ・expert-review-target__meta（カテゴリ・地域の小さな文字）、__category、__area、__separator（「・」）
 *   ・expert-review-target__name（施設名。大きく太く）
 *   ・expert-review-target__reviewer（「〇〇 さん（認定2級）として投稿します」の行）、
 *     __badge（「専門家」の印。専門家評価のカードの review-card__badge とそろえる）、__reviewer-name、__certification
 */
?>
<section class="expert-review-target" aria-label="評価する施設と評価者" data-expert-review-target>
    <div class="expert-review-target__image">
        <?= $this->element('facility_image', [
            'name' => $facilityNameText,
            'src' => $imageSrc ?? null,
            'stock' => isset($imageStock) && $imageStock === true,
            'variant' => 'card',
        ]) ?>
    </div>
    <div class="expert-review-target__body">
        <?php if ($metaItems !== []) : ?>
            <p class="expert-review-target__meta">
                <?php foreach ($metaItems as $index => $item) : ?>
                    <?php if ($index > 0) : ?>
                        <span class="expert-review-target__separator">・</span>
                    <?php endif; ?>
                    <span class="<?= h($item['class']) ?>"><?= h($item['text']) ?></span>
                <?php endforeach; ?>
            </p>
        <?php endif; ?>
        <p class="expert-review-target__name"><?= h($facilityNameText) ?></p>
        <p class="expert-review-target__reviewer">
            <span class="expert-review-target__badge">専門家</span>
            <span class="expert-review-target__reviewer-name"><?= h($reviewerNameText) ?></span> さん<?= $certificationHtml ?>として投稿します
        </p>
    </div>
</section>
