<?php
/*
 * 【このファイルは？】
 * 口コミの投稿・更新が完了したときの表示。完了したことと対象の施設名、公開状態を表示し、
 * 施設詳細の一般口コミと、マイページへのリンクを出す。保存できたか分からないときは、再投稿を促さずに、確認の方法を案内する。
 * 設計書 SCR-013 の REV-014（投稿・更新完了表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\ReviewTabs;

/**
 * @var \App\View\AppView $this
 * @var int|string $facilityId 対象の施設の id（1 以上の整数。必須）。施設詳細の URL に使う
 * @var string $facilityName 対象の施設名。必須
 * @var string $status 保存の結果と公開状態（D チームが保存の結果から決めて渡す。必須）
 *   - published：保存でき、すぐ公開された（チーム横断 提案事項の案は「一般口コミは投稿後すぐ公開」）
 *   - pending：保存でき、運営の確認待ち（公開のタイミングが「運営確認後」に決まったときに使う。SCR-013 No.8）
 *   - unknown：保存できたか判断できない（REV-014「エラー時」）
 * @var bool|null $isUpdate すでにある自分の口コミを更新したときは true（1 会員 1 施設 1 件で、2 回目からは編集。
 *   REV-015）。省略すると false（新しい投稿）
 * @var int|null $headingLevel 完了の見出しの段（2～6）。省略すると 2（画面の見出し「評価を投稿」の h1 の下）
 * @var bool|null $autofocus 画面を開いたときに、完了の見出しへフォーカスを移すなら true（省略したとき）。
 *   確認用のページなど、ほかの内容と一緒に並べるときだけ false にする
 */

/*
 * 使い方（口コミ投稿・編集の画面ファイル。SCR-013。投稿・更新が成功したら、フォームの代わりに、フォームがあった場所に置く。
 * REV-014「配置場所：投稿または更新成功後のフォーム領域」）：
 *
 *    // 投稿フロー（REV-001）
 *    <?= $this->element('review_flow', ['mode' => $isUpdate ? 'edit' : 'post', 'current' => 'complete']) ?>
 *    <h1>評価を投稿</h1>
 *    <?php if ($status !== null) : ?>   // D チームが保存の結果を渡したとき
 *        <?= $this->element('review_complete', [
 *            'facilityId' => $facility->id,
 *            'facilityName' => $facility->name,
 *            'status' => $status,
 *            'isUpdate' => $isUpdate,
 *        ]) ?>
 *    <?php else : ?>
 *        （フォーム）
 *    <?php endif; ?>
 *
 * 【決まり】（専門家評価の完了表示 expert_review_complete.php・expert_review_next_links.php と同じ考え方）
 * ・完了の表示を出すときは、フォームを出さない。同じ口コミを誤って送り直さないようにするため。
 * ・status は、D チームが保存の結果から決める（REV-014 の D の担当）。この部品では判定しない。
 * ・unknown のときは「もう一度投稿してください」とは書かない。保存できているのに送り直すと、二重に登録されるため。
 *   代わりに、マイページか施設の詳細画面で確かめるよう案内する（REV-014「エラー時」）。
 *   「再読み込みして確認」（NoticeMessages::UNKNOWN_RESULT）も使わない。フォームを送った結果の画面では、
 *   再読み込みで同じ内容がもう一度送られることがあるため（C チーム決定事項 15 の「登録・更新では再読み込みを出さない」と同じ考え）。
 * ・確認待ち（pending）のときは、施設の詳細画面にはまだ出ないことを書く。公開されたと誤解しないようにするため。
 * ・完了の見出しには autofocus と tabindex="-1" を付ける。画面を開いたときにフォーカスが見出しへ移り、
 *   読み上げソフトが結果を最初に読み上げる（REV-014「フォーカス」）。そのすぐ下に、次の操作のリンクが並ぶ。
 *
 * 【出すリンク（左・上が主な操作。REV-014「口コミ確認」「マイページ」）】
 * | 公開状態  | 主な操作                                   | ほかの操作                                     |
 * | published | 施設の詳細で口コミを見る（一般口コミの領域へ） | マイページで自分の口コミを見る             |
 * | pending   | マイページで受付状態を確認する             | 施設の詳細画面に戻る（口コミの領域へは移らない） |
 * | unknown   | マイページで保存されたかを確認する         | 施設の詳細画面で確認する（一般口コミの領域へ） |
 *
 * ・施設詳細の一般口コミの領域へは、?tab=general#reviews で移る。tab の名前と値は ReviewTabs、
 *   #reviews は facility_reviews.php の見出しの目印（DTL-020）と同じ。
 * ・マイページの「投稿した口コミ」の領域（mypage_region_status.php の reviews）で、自分の口コミを確かめられる。
 * ・URL は案（施設詳細はチーム横断 提案事項の /facilities/{施設ID}。マイページはヘッダー（header.php）と同じ /mypage）。
 *   D チームと決まったら、下の $facilityPath と $mypageUrl を書きかえる。
 * ・ポイントの付与（モックの「10pt（仮）」）は出さない。ポイントの制度が決まっていないため（SCR-013 No.9。3 月末の対象外）。
 */

$facilityIdText = isset($facilityId) && (is_int($facilityId) || is_string($facilityId)) ? (string)$facilityId : '';
if (!preg_match('/\A[1-9][0-9]*\z/', $facilityIdText)) {
    throw new InvalidArgumentException('口コミの投稿完了の facilityId には、施設の id（1 以上の整数）を指定してください。');
}
$facilityNameText = isset($facilityName) && is_string($facilityName) ? trim($facilityName) : '';
if ($facilityNameText === '') {
    throw new InvalidArgumentException('口コミの投稿完了の facilityName には、施設名を指定してください。');
}
$statusValue = $status ?? '';
if (!in_array($statusValue, ['published', 'pending', 'unknown'], true)) {
    throw new InvalidArgumentException(
        '口コミの投稿完了の status には、published・pending・unknown のどれかを指定してください。',
    );
}
$isUpdateValue = isset($isUpdate) && $isUpdate === true;
$headingLevelValue = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6
    ? $headingLevel
    : 2;
$headingTag = 'h' . $headingLevelValue;
$useAutofocus = !isset($autofocus) || $autofocus !== false;

// 見出しと説明（投稿か更新か、保存の結果で変える。REV-014「動作内容：完了したことと対象施設名」）
$verb = $isUpdateValue ? '更新' : '投稿';
if ($statusValue === 'unknown') {
    $title = $verb . 'の結果を確認できませんでした';
    $message = '「' . $facilityNameText . '」への口コミが保存されたかを、確認できませんでした。';
} else {
    $title = '口コミを' . $verb . 'しました';
    $message = '「' . $facilityNameText . '」への口コミの' . $verb . 'を受け付けました。';
}

// 公開状態。unknown のときは公開状態が分からないので出さない。
$publication = match ($statusValue) {
    'published' => [
        'label' => '公開中',
        'description' => '施設の詳細画面の「一般口コミ」に表示されています。',
    ],
    'pending' => [
        'label' => '確認待ち',
        'description' => '運営の確認が済むと、施設の詳細画面に表示されます。それまでは公開されません。'
            . '確認の状況は、マイページで見られます。',
    ],
    default => null,
};

// unknown のときの確認方法の案内（REV-014「エラー時：再投稿を促さず、確認方法を案内する」）
$guide = '保存できている場合があるので、もう一度' . $verb . 'する前に、マイページか施設の詳細画面で、'
    . '口コミが保存されているかを確かめてください。保存されていなかったときだけ、もう一度' . $verb . 'してください。';

// リンク先（案）
$facilityPath = '/facilities/' . $facilityIdText;
$facilityGeneralUrl = $facilityPath . '?'
    . http_build_query([ReviewTabs::QUERY_KEY => ReviewTabs::GENERAL]) . '#reviews';
$mypageUrl = '/mypage';

// 出すリンク（label：リンクの文字、url：リンク先、kind：見た目の目印。primary が主な操作）。並びの順に出す。
$links = match ($statusValue) {
    'published' => [
        ['label' => '施設の詳細で口コミを見る', 'url' => $facilityGeneralUrl, 'kind' => 'primary'],
        ['label' => 'マイページで自分の口コミを見る', 'url' => $mypageUrl, 'kind' => 'secondary'],
    ],
    'pending' => [
        ['label' => 'マイページで受付状態を確認する', 'url' => $mypageUrl, 'kind' => 'primary'],
        ['label' => '施設の詳細画面に戻る', 'url' => $facilityPath, 'kind' => 'secondary'],
    ],
    default => [
        ['label' => 'マイページで保存されたかを確認する', 'url' => $mypageUrl, 'kind' => 'primary'],
        ['label' => '施設の詳細画面で確認する', 'url' => $facilityGeneralUrl, 'kind' => 'secondary'],
    ],
};

/*
 * E チームにお願いすること（見た目。モックはないので、モック 17-review-general.png のフォームの枠と同じ場所・幅で。
 * 専門家評価の完了表示（expert-review-complete・expert-review-next）と同じ見た目にそろえる。REV-014 の E の担当）：
 *   ・review-complete（完了の枠）。--published・--pending・--unknown で、結果の違いが分かるようにする
 *     （unknown は注意の見た目。色だけでなく、印や見出しの文でも分かる）
 *   ・review-complete__title（見出し。フォーカスが移るので、フォーカスの枠を消さずに目立ちすぎない形にする）、
 *     __message（説明）
 *   ・review-complete__status（公開状態の欄。<dl>）、__status-label（「公開状態」）、
 *     __status-value（「公開中」「確認待ち」。ラベルのような見た目）、__status-description（公開状態の説明）
 *   ・review-complete__guide（unknown のときの確認方法の案内）
 *   ・review-complete__next（リンクの並び。広い画面では横並び、狭い画面では縦並びで、指で押しやすい大きさ）
 *   ・review-complete__link--primary（主な操作。「投稿する」と同じ目立つ形）、
 *     --secondary（ほかの操作。「キャンセル」と同じ控えめな形）
 */
?>
<section
    class="review-complete review-complete--<?= h($statusValue) ?>"
    aria-labelledby="review-complete-title"
    data-review-complete="<?= h($statusValue) ?>"
>
    <<?= $headingTag ?>
        class="review-complete__title"
        id="review-complete-title"
        tabindex="-1"
        <?= $useAutofocus ? 'autofocus' : '' ?>
    ><?= h($title) ?></<?= $headingTag ?>>
    <p class="review-complete__message"><?= h($message) ?></p>

    <?php if ($publication !== null) : ?>
        <dl class="review-complete__status">
            <dt class="review-complete__status-label">公開状態</dt>
            <dd class="review-complete__status-value"><?= h($publication['label']) ?></dd>
        </dl>
        <p class="review-complete__status-description"><?= h($publication['description']) ?></p>
    <?php else : ?>
        <p class="review-complete__guide"><?= h($guide) ?></p>
    <?php endif; ?>

    <ul class="review-complete__next">
        <?php foreach ($links as $link) : ?>
            <li class="review-complete__item">
                <a
                    class="review-complete__link review-complete__link--<?= h($link['kind']) ?>"
                    href="<?= $this->Url->build($link['url']) ?>"
                ><?= h($link['label']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
