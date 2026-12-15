<?php
/*
 * 【このファイルは？】
 * 口コミの投稿・編集で、投稿する施設（画像、カテゴリ、地域、施設名）と、投稿する人（表示名、会員区分）を表示する。
 * 専門家の場合は、この画面からは一般口コミとして投稿することを案内する。
 * 設計書 SCR-013 の REV-004（投稿対象施設・投稿者表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\MemberCategories;

/**
 * @var \App\View\AppView $this
 * @var string $facilityName 施設名。必須
 * @var string|null $category 施設のカテゴリの表示名（例：「カフェ」）。ないときは出さない
 * @var string|null $area 地域の表示名（例：「渋谷区」）。ないときは出さない
 * @var string|null $imageSrc 施設の代表画像の場所。ないときは共通の代替画像になる（facility_image.php）
 * @var bool|null $imageStock 運営が用意した既定の写真なら true（facility_image.php の stock と同じ）
 * @var string $reviewerName ログインしている投稿者の表示名。必須
 * @var string|null $memberCategory 投稿者の会員区分の値（MemberCategories::LABELS の値。例：owner）。
 *   選択肢にない値や、ないときは区分を出さない
 * @var bool|null $isExpert 資格が承認済みの専門家なら true（D チームが判定して渡す）。
 *   true のときだけ「一般口コミとして投稿します」の案内を出す
 */

/*
 * 使い方（口コミ投稿・編集の画面ファイル。SCR-013。画面の見出しと、口コミのフォームの間に置く）：
 *
 *    <?= $this->element('review_target', [
 *        'facilityName' => $facility->name,
 *        'category' => （施設のカテゴリの表示名。例：「カフェ」）,
 *        'area' => （地域の表示名。例：「渋谷区」）,
 *        'imageSrc' => $facility->image_path,
 *        'imageStock' => $facility->image_is_stock,
 *        'reviewerName' => （ログインしている本人の表示名）,
 *        'memberCategory' => （本人の会員区分の値。例：owner）,
 *        'isExpert' => $isExpert, // D チームが渡す
 *    ]) ?>
 *
 * 施設と会員のデータの項目名（image_path など）は仮。B・F チームと決まったら、呼び出す側で合わせる。
 *
 * 【決まり】
 * ・施設と投稿者は、D チームが確認して渡したもの（ログインしている本人と、URL の施設）だけを表示する。
 *   この部品は表示だけで、フォームに会員の id などは入れない。別の施設・別の会員として投稿できないようにするのは、
 *   保存するときの D チームの確認（REV-004「完成条件」、REV-005「判定方法」）。
 * ・施設の情報を取得できないときは、D チームがこの部品もフォームも出さない（REV-004「エラー時」）。
 *   そのため、施設名か表示名が空で呼ばれたときは、まちがいとしてエラーにする。
 * ・会員区分は、モック 17-review-general.png の「ゆき さん（飼育者）として投稿します」の（飼育者）の部分。
 *   名前は MemberCategories（新規会員登録の区分と同じ）から出す。
 *   区分が「専門家」でも、資格が承認されていない（isExpert が true でない）ときは、（専門家）を出さない。
 *   確認待ちの人が、専門家として投稿するように見えないようにするため。
 * ・専門家の案内（REV-004「投稿者情報」）：専門家もこの画面から一般口コミを投稿できる（REV-005「有識者」、
 *   チーム横断 提案事項「両方の投稿」）。専門家評価と混ざらないように、一般口コミとして扱うことを文で伝える。
 *   専門家評価の画面へのリンク（REV-005 の C の担当）は、この部品では出さない（#319 で別に作る）。
 * ・画面の表記は「専門家」にする（チーム横断 提案事項「名称」。設計書の「有識者」は使わない）。
 */

$facilityNameText = isset($facilityName) && is_string($facilityName) ? trim($facilityName) : '';
if ($facilityNameText === '') {
    throw new InvalidArgumentException('口コミの投稿先と投稿者の表示の facilityName には、施設名を指定してください。');
}
$reviewerNameText = isset($reviewerName) && is_string($reviewerName) ? trim($reviewerName) : '';
if ($reviewerNameText === '') {
    throw new InvalidArgumentException('口コミの投稿先と投稿者の表示の reviewerName には、投稿者の表示名を指定してください。');
}
$categoryText = isset($category) && is_string($category) ? trim($category) : '';
$areaText = isset($area) && is_string($area) ? trim($area) : '';
$isExpertValue = isset($isExpert) && $isExpert === true;

// 会員区分の名前。選択肢にない値と、承認されていない「専門家」は出さない。
$memberCategoryLabel = '';
$memberCategoryValue = $memberCategory ?? null;
if (MemberCategories::isValid($memberCategoryValue)) {
    if ($memberCategoryValue !== MemberCategories::EXPERT || $isExpertValue) {
        $memberCategoryLabel = MemberCategories::LABELS[$memberCategoryValue];
    }
}

// カテゴリと地域は、モックの「カフェ・渋谷区」の形で、あるものだけを「・」でつなぐ。
$metaItems = [];
if ($categoryText !== '') {
    $metaItems[] = ['class' => 'review-target__category', 'text' => $categoryText];
}
if ($areaText !== '') {
    $metaItems[] = ['class' => 'review-target__area', 'text' => $areaText];
}

// 「〇〇 さん（飼育者）として投稿します」の（飼育者）の部分。文の途中に空白が入らないように、ここで作っておく。
$memberCategoryHtml = '';
if ($memberCategoryLabel !== '') {
    $memberCategoryHtml = '（<span class="review-target__member-category">' . h($memberCategoryLabel) . '</span>）';
}

/*
 * E チームにお願いすること（見た目。モック 17-review-general.png の、見出しの下の施設のカード）：
 *   ・専門家評価の施設のカード（expert-review-target）と、同じ見た目にそろえる。
 *   ・review-target（枠。画像を左、文を右に並べる。狭い画面では、画像を小さくするか縦に並べる）
 *   ・review-target__image（画像の入れ物。中は facility_image.php の facility-image--card）
 *   ・review-target__meta（カテゴリ・地域の小さな文字）、__category、__area、__separator（「・」）
 *   ・review-target__name（施設名。大きく太く）
 *   ・review-target__reviewer（「〇〇 さん（飼育者）として投稿します」の行）、__reviewer-name、__member-category
 *   ・review-target__note（専門家への「一般口コミとして投稿します」の案内。reviewer の行の下。小さめの文字でよい）
 */
?>
<section class="review-target" aria-label="口コミを投稿する施設と投稿者" data-review-target>
    <div class="review-target__image">
        <?= $this->element('facility_image', [
            'name' => $facilityNameText,
            'src' => $imageSrc ?? null,
            'stock' => isset($imageStock) && $imageStock === true,
            'variant' => 'card',
        ]) ?>
    </div>
    <div class="review-target__body">
        <?php if ($metaItems !== []) : ?>
            <p class="review-target__meta">
                <?php foreach ($metaItems as $index => $item) : ?>
                    <?php if ($index > 0) : ?>
                        <span class="review-target__separator">・</span>
                    <?php endif; ?>
                    <span class="<?= h($item['class']) ?>"><?= h($item['text']) ?></span>
                <?php endforeach; ?>
            </p>
        <?php endif; ?>
        <p class="review-target__name"><?= h($facilityNameText) ?></p>
        <p class="review-target__reviewer">
            <span class="review-target__reviewer-name"><?= h($reviewerNameText) ?></span> さん<?= $memberCategoryHtml ?>として投稿します
        </p>
        <?php if ($isExpertValue) : ?>
            <p class="review-target__note">
                この画面からは、専門家評価ではなく、一般口コミとして投稿します。
            </p>
        <?php endif; ?>
    </div>
</section>
