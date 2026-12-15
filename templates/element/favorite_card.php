<?php
/*
 * 【このファイルは？】
 * お気に入り一覧に出す、施設 1 件分のカード。公開中の施設は、施設画像・地域・カテゴリ・施設名・専門家評価・一般評価と、
 * 施設詳細へのリンク、お気に入りの解除のボタンを表示する。休業中の施設は、同じカードに休業中の印を付ける。
 * 非公開・削除の施設は、施設の情報を出さずに「現在表示できない施設」と解除のボタンだけを表示する。
 * 設計書 SCR-012 の FAV-007（公開中のお気に入り施設表示）と FAV-008（休業・非公開施設の表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\FacilityStatuses;

/**
 * @var \App\View\AppView $this
 * @var int|string $facilityId 施設の id（1 以上の整数。必須）。施設詳細の URL とお気に入りのボタンに使う
 * @var string $status 施設の状態（FacilityStatuses の値。必須）。public（公開）・closed（休業）のときだけ施設の情報を出す。
 *   それ以外（private〔非公開〕、削除、下書き、省略、分からない値）は、すべて「現在表示できない施設」にする
 * @var string|null $name 施設名。公開・休業のときは必須。それ以外のときは使わない（表示しない）
 * @var string|null $region 地域の表示（例：「東京都 渋谷区」）。ないときは出さない
 * @var string|null $category カテゴリの表示名（例：「カフェ」）。ないときは出さない
 * @var string|null $imageSrc 代表画像の場所（facility_image.php の src）。ないときは共通の代替画像になる
 * @var bool|null $imageStock true のとき、運営が用意した既定の写真（facility_image.php の stock）
 * @var float|int|string|null $expertRating 専門家評価の平均（1〜5）。評価がないときは null
 * @var float|int|string|null $generalRating 一般口コミの評価の平均（1〜5）。評価がないときは null
 * @var int|null $headingLevel 施設名の見出しの段（2〜6）。省略すると 3
 */

/*
 * 使い方（お気に入り一覧の画面のファイル。templates/Favorites/index.php の予定。SCR-012）：
 * カード 1 枚ずつの HTML を作り、favorite_list.php に渡して並べる。
 *
 *    <?php
 *    $cards = [];
 *    foreach ($favorites as $favorite) {
 *        $cards[] = $this->element('favorite_card', [
 *            'facilityId' => $favorite->facility->id,
 *            'status' => $favorite->facility->status,
 *            'name' => $favorite->facility->name,
 *            'region' => $favorite->facility->region_label,
 *            'category' => $favorite->facility->category_label,
 *            'imageSrc' => $favorite->facility->image_path,
 *            'imageStock' => $favorite->facility->image_is_stock,
 *            'expertRating' => $favorite->facility->expert_rating,
 *            'generalRating' => $favorite->facility->general_rating,
 *        ]);
 *    }
 *    ?>
 *    <?= $this->element('favorite_list', ['cards' => $cards]) ?>
 *
 * ・$favorites と各項目の名前（region_label、expert_rating など）は仮。施設と評価の値は B チームが取り出し、
 *   D チームが渡す（FAV-007「連携」）。決まったら、呼び出す側で合わせる。
 * ・お気に入り一覧の中のカードなので、お気に入りのボタンは「登録済み」で出す（押すと解除）。
 *   解除したら、カードの行が一覧から消える（favorite_button.php の FAV-005 の決まり）。
 *
 * 【施設の状態ごとの表示】（FAV-006「表示対象」・FAV-008、チーム横断 提案事項「施設の状態」の表。合意前）
 * | 状態                       | 表示                                             | 施設詳細へのリンク | 解除 |
 * | 公開（public）             | 通常のカード                                     | あり               | できる |
 * | 休業（closed）             | 通常のカードに「休業中」の印                     | あり（※）         | できる |
 * | 非公開・削除・下書きなど   | 「現在表示できない施設」と理由。施設の情報は出さない | なし             | できる |
 * ※ 休業中の施設詳細は、限定した表示で開ける（提案事項「施設の状態」の表の「詳細：限定した表示」）。
 * ・非公開・削除の施設は、施設名・画像・地域・カテゴリ・評価のどれも出さない（FAV-006・SCR-012 No.10
 *   「施設情報を公開しない」。FAV-008 は施設名を出すように読めるが、出さない形にそろえる。提案事項の決まり）。
 *   施設詳細は 404 になるので、リンクも出さない（FAV-008「詳細遷移」）。
 * ・状態が分からないとき（省略、まちがった値）も、施設の情報を出してしまわないよう、「現在表示できない施設」にする。
 * ・非公開・削除の施設の情報は、そもそも画面に渡さなくてよい（B チームが取り出さない形にできるなら、そのほうが安全）。
 *   この部品は、そのときに必要な facilityId（解除に使う）と status だけで表示できる。
 * ・一覧に残す期間は「本人が解除するまで」、再公開されたら自動で通常のカードに戻る（提案事項。SCR-012 No.9）。
 *   status を見て毎回表示を決めるので、この部品では何もしなくてよい。
 *
 * 【表示の決まり】
 * ・カテゴリの名前は運営が決める（施設のカテゴリのマスタ）ので、D チームから表示名で受け取る。
 * ・評価は、小数 1 けたにそろえて出す（例：4.3）。モック 02-search-list.png の施設カードと同じ。
 * ・評価がないとき（null、または 1〜5 の数でないとき）は「未評価」と出し、0 と出さない（FAV-007「評価なし」。
 *   SRC-018「0 点と誤認させない」、expert_review_card.php の「未評価」と同じ文字）。
 * ・評価の名前は「専門家」と「一般」にする（チーム横断 提案事項「名称」。モックの「有識者」は使わない。
 *   expert_review_target.php と同じ）。読み上げは「専門家評価 4.3（5 点満点）」のように、満点も伝える。
 * ・施設詳細へのリンクは、施設名と「詳細を見る」の 2 つ（FAV-007「操作方法」の「施設カードまたは詳細リンク」）。
 *   カード全体を <a> で囲まないのは、中にお気に入りのボタンがあり、リンクの中にボタンは置けないため。
 *   カードのどこを押しても移動するようにしたいときは、E チームが CSS で施設名のリンクの押せる範囲を広げる。
 * ・施設詳細の URL は /facilities/（施設の id）（チーム横断 提案事項の URL の表。ほかの部品と同じ）。
 *   移動した先で施設を表示できないとき（そのあいだに非公開になったなど）は、施設詳細の画面で案内する（FAV-007「エラー時」）。
 */

$facilityIdText = isset($facilityId) && (is_int($facilityId) || is_string($facilityId)) ? (string)$facilityId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $facilityIdText)) {
    throw new InvalidArgumentException('お気に入りのカードの facilityId には、施設の id（1 以上の整数）を指定してください。');
}
// 施設の状態。公開・休業のときだけ施設の情報を出す。それ以外は、すべて「現在表示できない施設」にする。
$statusValue = $status ?? null;
$cardState = match ($statusValue) {
    FacilityStatuses::PUBLIC => 'public',
    FacilityStatuses::CLOSED => 'closed',
    default => 'unavailable',
};
$isClosed = $cardState === 'closed';

$nameText = isset($name) && is_string($name) ? trim($name) : '';
if ($cardState !== 'unavailable' && $nameText === '') {
    throw new InvalidArgumentException('お気に入りのカードの name（施設名）を指定してください。');
}
$regionText = isset($region) && is_string($region) ? trim($region) : '';
$categoryText = isset($category) && is_string($category) ? trim($category) : '';
$imageSrcText = isset($imageSrc) && is_string($imageSrc) ? $imageSrc : null;
$isStockImage = isset($imageStock) && $imageStock === true;
$level = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6 ? $headingLevel : 3;

// 評価の平均を、表示の文字（小数 1 けた）にする。1〜5 の数でないときは null（「未評価」）にする。
$formatRating = static function (mixed $value): ?string {
    if (!is_int($value) && !is_float($value) && !(is_string($value) && is_numeric($value))) {
        return null;
    }
    $number = (float)$value;
    if ($number < 1 || $number > 5) {
        return null;
    }

    return number_format($number, 1);
};
$ratings = [
    'expert' => ['label' => '専門家', 'value' => $formatRating($expertRating ?? null)],
    'general' => ['label' => '一般', 'value' => $formatRating($generalRating ?? null)],
];

$facilityUrl = $this->Url->build('/facilities/' . $facilityIdText);

/*
 * E チームにお願いすること（見た目。FAV-007「連携」。モック 02-search-list.png の施設カードに合わせる）：
 *   ・favorite-card（カード）。画像を上、文字を下に置く
 *   ・favorite-card__favorite（お気に入りのボタンの場所）。画像の右上に重ねる（モックのしおりのアイコン）
 *   ・favorite-card__meta（地域とカテゴリ）、favorite-card__name（施設名）、favorite-card__name-link（施設名のリンク）
 *   ・favorite-card__ratings（評価）。favorite-card__rating--expert と --general。
 *     評価がないもの（favorite-card__rating--empty）は「未評価」が 0 点に見えないよう、点数とちがう見た目にする
 *   ・favorite-card__more（「詳細を見る」のリンク。モックの矢印付き）
 *   ・施設名のリンクの押せる範囲をカード全体に広げるときは、お気に入りのボタンがその上に来て押せるようにする
 *
 * E チームにお願いすること（見た目。FAV-008「連携」：利用不可状態を判別できる視覚表現）：
 *   ・favorite-card--closed（休業中のカード）と favorite-card__status（「休業中」の印）。
 *     公開中のカードと見分けられるようにする。色だけで区別せず、「休業中」の文字を必ず見せる
 *   ・favorite-card--unavailable（現在表示できない施設のカード）。画像はないので、文字と解除のボタンだけの形。
 *     ほかのカードと並んだときに、高さや幅が崩れないようにする。公開中の施設に見えない見た目にする
 *   ・favorite-card__note（表示できない理由の文）
 *   ・現在表示できない施設のカードのお気に入りのボタンは、文字が見える形（favorite-button--detail）で置いている
 */
?>
<?php if ($cardState === 'unavailable') : ?>
    <?php
    // 現在表示できない施設（非公開・削除など）。施設の情報は、渡されていても出さない（FAV-008「表示内容」）。
    // 施設名の代わりの見出しと、理由と、解除のボタンだけにする。
    $unavailableName = '現在表示できない施設';
    ?>
    <article class="favorite-card favorite-card--unavailable" data-favorite-card="unavailable">
        <div class="favorite-card__body">
            <h<?= $level ?> class="favorite-card__name"><?= h($unavailableName) ?></h<?= $level ?>>
            <p class="favorite-card__note">
                この施設は現在公開されていないため、くわしい情報を表示できません。お気に入りから解除できます。
            </p>
            <div class="favorite-card__favorite">
                <?= $this->element('favorite_button', [
                    'facilityId' => $facilityIdText,
                    'facilityName' => $unavailableName,
                    'favorited' => true,
                    'variant' => 'detail',
                ]) ?>
            </div>
        </div>
    </article>
<?php else : ?>
<article
    class="favorite-card favorite-card--<?= h($cardState) ?>"
    data-favorite-card="<?= h($cardState) ?>"
>
    <div class="favorite-card__media">
        <?= $this->element('facility_image', [
            'name' => $nameText,
            'src' => $imageSrcText,
            'stock' => $isStockImage,
            'variant' => 'card',
        ]) ?>
        <div class="favorite-card__favorite">
            <?= $this->element('favorite_button', [
                'facilityId' => $facilityIdText,
                'facilityName' => $nameText,
                'favorited' => true,
                'variant' => 'card',
            ]) ?>
        </div>
    </div>

    <div class="favorite-card__body">
        <?php if ($regionText !== '' || $categoryText !== '') : ?>
            <p class="favorite-card__meta">
                <?php if ($regionText !== '') : ?>
                    <span class="favorite-card__region"><?= h($regionText) ?></span>
                <?php endif; ?>
                <?php if ($categoryText !== '') : ?>
                    <span class="favorite-card__category"><?= h($categoryText) ?></span>
                <?php endif; ?>
            </p>
        <?php endif; ?>

        <h<?= $level ?> class="favorite-card__name">
            <a class="favorite-card__name-link" href="<?= $facilityUrl ?>"><?=
                h($nameText) ?><?= $isClosed ? '<span class="visually-hidden">（休業中）</span>' : '' ?></a>
        </h<?= $level ?>>

        <?php if ($isClosed) : ?>
            <?php // 休業中の印（FAV-008「表示内容」：現在利用できない理由を、公開中の施設と区別して表示する） ?>
            <p class="favorite-card__status">休業中</p>
        <?php endif; ?>

        <dl class="favorite-card__ratings">
            <?php foreach ($ratings as $ratingType => $rating) : ?>
                <div
                    class="favorite-card__rating favorite-card__rating--<?= h($ratingType) ?><?=
                        $rating['value'] === null ? ' favorite-card__rating--empty' : '' ?>"
                >
                    <dt class="favorite-card__rating-label">
                        <?= h($rating['label']) ?><span class="visually-hidden">評価</span>
                    </dt>
                    <dd class="favorite-card__rating-value">
                        <?php if ($rating['value'] !== null) : ?>
                            <?= h($rating['value']) ?><span class="visually-hidden">（5 点満点）</span>
                        <?php else : ?>
                            未評価
                        <?php endif; ?>
                    </dd>
                </div>
            <?php endforeach; ?>
        </dl>

        <a class="favorite-card__more" href="<?= $facilityUrl ?>">
            詳細を見る<span class="visually-hidden">：<?= h($nameText) ?><?= $isClosed ? '（休業中）' : '' ?></span>
        </a>
    </div>
</article>
<?php endif; ?>
