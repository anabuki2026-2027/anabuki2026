<?php
/*
 * 【このファイルは？】
 * 専門家評価の投稿完了の表示の中に置く、次の操作のリンク（施設詳細の専門家評価・マイページ）。
 * 公開中・確認待ち・結果が分からない、で、どちらを先に出すかと、リンクの文字を変える。
 * 設計書 SCR-015 の EXP-012（投稿完了後の遷移）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\ReviewTabs;

/**
 * @var \App\View\AppView $this
 * @var int|string $facilityId 対象の施設の id（1 以上の整数。必須）。施設詳細の URL に使う
 * @var string $status 保存の結果と公開状態。published・pending・unknown のどれか（必須）。
 *   expert_review_complete.php に渡すものと同じ値（D チームが保存の結果から決める。EXP-012 の D の担当）
 */

/*
 * 使い方（専門家評価の画面ファイル。SCR-015。投稿完了の表示の actions に渡す）：
 *
 *    <?= $this->element('expert_review_complete', [
 *        'facilityName' => $facility->name,
 *        'status' => $status,
 *        'actions' => $this->element('expert_review_next_links', [
 *            'facilityId' => $facility->id,
 *            'status' => $status,
 *        ]),
 *    ]) ?>
 *
 * 【出すリンク（左・上が主な操作）】
 * | 公開状態  | 主な操作                                   | ほかの操作                                 |
 * | published | 施設の詳細で専門家評価を見る（評価の領域へ） | マイページで自分の投稿を見る             |
 * | pending   | マイページで受付状態を確認する             | 施設の詳細画面に戻る（評価の領域へは移らない） |
 * | unknown   | マイページで保存されたかを確認する         | 施設の詳細画面で確認する（評価の領域へ）   |
 *
 * ・確認待ち（pending）の評価は施設の詳細画面に出ないので、マイページを先に出し、施設詳細のリンクには
 *   「評価を見る」と書かない。公開されたと誤解しないようにするため（EXP-012「確認待ちの場合」「完成条件」）。
 * ・施設詳細の専門家評価の領域へは、?tab=expert#reviews で移る。tab の名前と値は ReviewTabs、
 *   #reviews は facility_reviews.php の見出しの目印（DTL-020）と同じ。
 * ・URL は案（施設詳細はチーム横断 提案事項の /facilities/{施設ID}。マイページはヘッダー（header.php）と同じ /mypage）。
 *   D チームと決まったら、下の $facilityPath と $mypageUrl を書きかえる。
 */

$facilityIdText = isset($facilityId) && (is_int($facilityId) || is_string($facilityId)) ? (string)$facilityId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $facilityIdText)) {
    throw new InvalidArgumentException(
        '専門家評価の投稿完了後のリンクの facilityId には、施設の id（1 以上の整数）を指定してください。',
    );
}
$statusValue = $status ?? '';
if (!in_array($statusValue, ['published', 'pending', 'unknown'], true)) {
    throw new InvalidArgumentException(
        '専門家評価の投稿完了後のリンクの status には、published・pending・unknown のどれかを指定してください。',
    );
}

// リンク先（案）
$facilityPath = '/facilities/' . $facilityIdText;
$facilityExpertUrl = $facilityPath . '?' . http_build_query([ReviewTabs::QUERY_KEY => ReviewTabs::EXPERT]) . '#reviews';
$mypageUrl = '/mypage';

// 出すリンク（label：リンクの文字、url：リンク先、kind：見た目の目印。primary が主な操作）。並びの順に出す。
$links = match ($statusValue) {
    'published' => [
        ['label' => '施設の詳細で専門家評価を見る', 'url' => $facilityExpertUrl, 'kind' => 'primary'],
        ['label' => 'マイページで自分の投稿を見る', 'url' => $mypageUrl, 'kind' => 'secondary'],
    ],
    'pending' => [
        ['label' => 'マイページで受付状態を確認する', 'url' => $mypageUrl, 'kind' => 'primary'],
        ['label' => '施設の詳細画面に戻る', 'url' => $facilityPath, 'kind' => 'secondary'],
    ],
    default => [
        ['label' => 'マイページで保存されたかを確認する', 'url' => $mypageUrl, 'kind' => 'primary'],
        ['label' => '施設の詳細画面で確認する', 'url' => $facilityExpertUrl, 'kind' => 'secondary'],
    ],
};

/*
 * E チームにお願いすること（見た目。モックはないので、モック 20-review-expert.png の「キャンセル」「投稿する」の
 * ボタンの形に合わせる）：
 *   ・expert-review-next（リンクの並び。広い画面では横並び、狭い画面では縦並びで、指で押しやすい大きさ）
 *   ・expert-review-next__link--primary（主な操作。「投稿する」と同じ目立つ形）、
 *     --secondary（ほかの操作。「キャンセル」と同じ控えめな形）
 */
?>
<ul class="expert-review-next" data-expert-review-next="<?= h($statusValue) ?>">
    <?php foreach ($links as $link) : ?>
        <li class="expert-review-next__item">
            <a
                class="expert-review-next__link expert-review-next__link--<?= h($link['kind']) ?>"
                href="<?= $this->Url->build($link['url']) ?>"
            ><?= h($link['label']) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
