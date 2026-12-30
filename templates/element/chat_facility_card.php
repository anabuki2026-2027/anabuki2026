<?php
/*
 * 【このファイルは？】
 * AI 相談の回答の中に出す、提案するお店 1 件分のカード。施設画像・地域・カテゴリ・施設名・一致した条件・評価と、
 * 施設詳細へのリンクを表示する。情報が欠けていても、カードが崩れないようにする。
 * 設計書 SCR-005 の AI-011（提案施設カード・詳細遷移）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\FacilityLocation;
use App\View\FacilityStatuses;
use App\View\MapPins;

/**
 * @var \App\View\AppView $this
 * @var array<string, mixed> $facility 施設 1 件。項目は下の表
 */

/*
 * 使い方：chat_message.php が、回答の facilities の数だけ読み込む。画面のファイルからは直接読み込まない。
 *
 * 【施設 1 件の項目】（matches のほかは、検索結果のカード facility_card.php と同じ名前。仮。B・D チームと決まったら書きかえる）
 * | 名前          | 中身                                                        | ないとき                 |
 * | code          | 公開用の施設 ID。施設詳細の URL に使う                      | リンクを出さない         |
 * | name          | 施設名                                                      | 「名称未登録」           |
 * | status        | 公開状態（FacilityStatuses の値）。公開でなければ何も出さない | 公開として扱う         |
 * | image         | 代表画像の場所                                              | 共通の代替画像           |
 * | imageStock    | 運営が用意した既定の写真なら true                           | 施設の写真として扱う     |
 * | region        | 地域の名前（例：大阪府 大阪市）                             | 出さない                 |
 * | category      | カテゴリの名前（例：カフェ）                                | 出さない                 |
 * | matches       | 相談の条件のうち、この施設が一致した条件の名前の配列        | 詳細で確かめる案内を出す |
 * | expertRating  | 専門家評価の平均（1～5）                                    | 「未評価」               |
 * | generalRating | 一般口コミの平均（1～5）                                    | 「未評価」               |
 *
 * 【表示の決まり】
 * ・どの項目も、DB の検索結果の値だけを使う。AI が作った文を入れない（SCR-005「回答方針」）。
 *   matches は、検索に使った条件の名前（例：大阪府、カフェ、大型犬）。確かめていない条件は入れない。
 * ・休業中の施設は提案しないので（AI-010）、渡されても出さない。B チームが検索から外すのが基本で、これは念のため。
 * ・表示したあとに非公開になった施設は、リンク先の施設詳細の公開判定に従う（AI-011「対象変更」。D チーム）。
 * ・評価の名前は「専門家」と「一般」（facility_card.php と同じ。モックの「有識者」は使わない）。
 * ・施設詳細の URL に、検索結果のカードのような back[...] は付けない。/chat の q は相談文なので、URL に残さないため（AI-012）。
 */

$facility = isset($facility) && is_array($facility) ? $facility : [];
if (($facility['status'] ?? FacilityStatuses::PUBLIC) !== FacilityStatuses::PUBLIC) {
    return;
}

$name = MapPins::text($facility['name'] ?? null);
$name = $name !== '' ? $name : '名称未登録';

// 地域とカテゴリは「大阪府・カフェ」のように 1 行で出す（モック 40-chat-facility-cards.png）。ないほうは飛ばす。
$places = array_filter(
    [MapPins::text($facility['region'] ?? null), MapPins::text($facility['category'] ?? null)],
    fn(string $text): bool => $text !== '',
);
$matches = is_array($facility['matches'] ?? null)
    ? array_filter(array_map(MapPins::text(...), $facility['matches']), fn(string $text): bool => $text !== '')
    : [];

$ratings = [];
foreach (['expert' => '専門家', 'general' => '一般'] as $ratingType => $ratingLabel) {
    $average = FacilityLocation::toNumber($facility[$ratingType . 'Rating'] ?? null);
    $ratings[$ratingType] = [
        'label' => $ratingLabel,
        'value' => $average !== null && $average >= 1 && $average <= 5 ? sprintf('%.1F', $average) : null,
    ];
}

// 施設詳細の URL（/facilities/{施設ID}）は案。facility_card.php と同じ（D チームと合意前）。
$code = $facility['code'] ?? null;
$code = is_scalar($code) ? trim((string)$code) : '';
$detailUrl = $code !== '' ? '/facilities/' . rawurlencode($code) : null;

/*
 * 【E チームへ：見た目（モック 40-chat-facility-cards.png の AI-011 の赤枠）】
 * - .chat-facility（カード）。画像を左、文字を右に置く。会話の中なので、検索結果のカードより小さくする。
 * - .chat-facility__place（地域・カテゴリ）、.chat-facility__name（施設名）、
 *   .chat-facility__matches（一致した条件の札。入りきらないときは折り返す）、.chat-facility__matches-empty（条件がないときの案内）、
 *   .chat-facility__ratings（評価）、.chat-facility__rating--empty（「未評価」。0 点に見えないようにする）、
 *   .chat-facility__more（「詳細を見る」。矢印付き）
 * 【E チームへ：動き】画像の読み込みに失敗したときの差しかえは facility_image.php に書いてある。
 *   あとから足されたカードの画像でも動くようにする。
 */
?>
<article class="chat-facility">
    <div class="chat-facility__media">
        <?= $this->element('facility_image', [
            'name' => $name,
            'src' => $facility['image'] ?? null,
            'alt' => null,
            'stock' => $facility['imageStock'] ?? null,
            'variant' => 'card',
        ]) ?>
    </div>
    <div class="chat-facility__body">
        <?php if ($places !== []) : ?>
            <p class="chat-facility__place"><?= h(implode('・', $places)) ?></p>
        <?php endif; ?>
        <h3 class="chat-facility__name"><?= h($name) ?></h3>
        <?php if ($matches !== []) : ?>
            <ul class="chat-facility__matches" aria-label="一致した条件">
                <?php foreach ($matches as $match) : ?>
                    <li><?= h($match) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p class="chat-facility__matches-empty">条件に合うかどうかは、お店の詳細で確認してください</p>
        <?php endif; ?>
        <dl class="chat-facility__ratings">
            <?php foreach ($ratings as $ratingType => $rating) : ?>
                <div
                    class="chat-facility__rating chat-facility__rating--<?= h($ratingType) ?><?=
                        $rating['value'] === null ? ' chat-facility__rating--empty' : '' ?>"
                >
                    <dt><?= h($rating['label']) ?><span class="visually-hidden">評価</span></dt>
                    <dd>
                        <?php if ($rating['value'] !== null) : ?>
                            <?= h($rating['value']) ?><span class="visually-hidden">（5 点満点）</span>
                        <?php else : ?>
                            未評価
                        <?php endif; ?>
                    </dd>
                </div>
            <?php endforeach; ?>
        </dl>
        <?php if ($detailUrl !== null) : ?>
            <a class="chat-facility__more" href="<?= $this->Url->build($detailUrl) ?>">
                詳細を見る<span class="visually-hidden">：<?= h($name) ?></span>
            </a>
        <?php endif; ?>
    </div>
</article>
