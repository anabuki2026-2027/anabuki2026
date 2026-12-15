<?php
/*
 * 【このファイルは？】
 * マイページの各領域（会員情報、資格の確認の状態、愛犬、お気に入り、口コミ）で、表示するものがないときの表示。
 * 「まだ登録していない・0 件」と「読み込めなかった」を分けて表示し、次の操作（お店を探す・もう一度読み込む）を出す。
 * 設計書 SCR-010 の MEM-016（各領域の取得失敗・空状態表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\NoticeMessages;

/**
 * @var \App\View\AppView $this
 * @var string $region どの領域か。profile（会員情報）、expert（資格の確認の状態）、dog（愛犬）、
 *   favorites（お気に入り）、reviews（投稿した口コミ）のどれか
 * @var string $state 状態。empty（まだ登録していない・0 件）か failed（読み込めなかった）
 * @var bool|null $reload 読み込めなかったときに「もう一度読み込む」を出すか。省略すると出す。
 *   もう一度読み込むと困る場合（送信の結果の画面など）だけ、D チームが false を渡す（MEM-016「再操作」）
 */

/*
 * 使い方（マイページの画面のファイル。SCR-010。各領域の中で、中身の代わりに置く）：
 *
 *    <?php if ($favoritesFailed) : ?>
 *        <?= $this->element('mypage_region_status', ['region' => 'favorites', 'state' => 'failed']) ?>
 *    <?php elseif ($favoriteCount === 0) : ?>
 *        <?= $this->element('mypage_region_status', ['region' => 'favorites', 'state' => 'empty']) ?>
 *    <?php else : ?>
 *        （お気に入りの概要。MEM-012）
 *    <?php endif; ?>
 *    <?= $this->element('mypage_favorites_link', ['count' => $favoritesFailed ? null : $favoriteCount]) ?>
 *
 * ・画面のファイルの場所と、変数の名前は仮（mypage_guide.php と同じ。D チームと合意前）。
 * ・どの領域が読み込めなかったか（失敗の範囲）は、D チームが整理して渡す（MEM-016「連携」）。
 *   読み込めた領域は、そのまま表示する（MEM-016「一部失敗」）。
 * ・会員本人を確認できないとき（ログイン切れ・利用停止など）は、D チームが画面の表示をやめて、ログイン画面などへ移す
 *   （MEM-016「全体失敗」、MEM-002）。そのときは、この部品も含めて、会員のデータを何も出さない。
 *
 * 【領域と状態ごとの表示】
 * | 領域      | まだない（empty）                    | 次の操作   | 読み込めなかった（failed）         |
 * | profile   | ―（ログインしていれば必ずある）     |            | 会員情報を読み込めませんでした     |
 * | expert    | ―（申請していない人には領域ごと出さない。MEM-005） |  | 資格の確認の状態を読み込めませんでした |
 * | dog       | 愛犬はまだ登録されていません         | （下の注）  | 愛犬の情報を読み込めませんでした   |
 * | favorites | お気に入りはまだありません           | お店を探す | お気に入りを読み込めませんでした   |
 * | reviews   | まだ口コミを投稿していません         | お店を探す | 投稿した口コミを読み込めませんでした |
 *
 * ・「―」の組み合わせ（profile と expert の empty）を渡したときは、まちがいなので例外にする。
 * ・読み込めなかったときは「ありません」「登録されていません」と出さない。未登録と見まちがえないため（MEM-016「空状態」）。
 *   資格の確認の状態も「審査中」などと推測して出さない（MEM-005「エラー時」）。
 * ・読み込めなかったときの文は、共通の文言 NoticeMessages::LOAD_FAILED を使う（review_empty.php と同じ）。
 * ・「もう一度読み込む」は、今の URL をもう一度開く普通のリンク。マイページを開くのは閲覧なので、やり直してよい（SYS-008）。
 *   JavaScript がなくても使える。
 * ・dog の empty の次の操作（「愛犬を登録」）は、mypage_dog_link.php（MEM-011）を、この部品の下に置いて出す。
 *   この部品には入れない（同じリンクが 2 つ出ないようにするため）。
 * ・お店を探すのリンク先は、ヘッダーの「お店を探す」と同じ /search（仮。チーム横断 提案事項）。
 *
 * 【文】
 * ・お気に入りの 0 件の文は、モック 16-member-owner.png の「まだお気に入りはありません。お店のカードの（アイコン）から
 *   登録できます。」と「お店を探す →」を元にした。アイコンは C では作らない（E チームの担当）ので、文だけで分かるようにした。
 * ・口コミの 0 件と、お気に入り・口コミの次の操作は、設計書 MEM-012・MEM-014「0件時」（施設検索への導線）に合わせた。
 * ・専門家評価（MEM-006）の 0 件は、MEM-016「対象」に入っていないので、この部品では扱わない。
 */

// 領域ごとの文。empty がない領域は、その状態がない（上の表の「―」）。
$regions = [
    'profile' => [
        'label' => '会員情報',
    ],
    'expert' => [
        'label' => '資格の確認の状態',
    ],
    'dog' => [
        'label' => '愛犬の情報',
        'empty' => '愛犬はまだ登録されていません。',
    ],
    'favorites' => [
        'label' => 'お気に入り',
        'empty' => 'お気に入りはまだありません。',
        'hint' => '検索結果や施設の詳細の画面で、気になるお店をお気に入りに追加できます。',
        'search' => true,
    ],
    'reviews' => [
        'label' => '投稿した口コミ',
        'empty' => 'まだ口コミを投稿していません。',
        'hint' => '行ったことのあるお店を探して、口コミを投稿してみませんか。',
        'search' => true,
    ],
];

$regionKey = isset($region) && is_string($region) ? $region : '';
if (!isset($regions[$regionKey])) {
    throw new InvalidArgumentException(
        'マイページの領域（region）には、profile、expert、dog、favorites、reviews のどれかを指定してください。',
    );
}
$stateKey = isset($state) && is_string($state) ? $state : '';
if ($stateKey !== 'empty' && $stateKey !== 'failed') {
    throw new InvalidArgumentException('マイページの領域の状態（state）には、empty か failed を指定してください。');
}
$texts = $regions[$regionKey];
if ($stateKey === 'empty' && !isset($texts['empty'])) {
    throw new InvalidArgumentException('この領域（' . $regionKey . '）には、まだないとき（empty）の表示はありません。');
}
$showReload = $stateKey === 'failed' && ($reload ?? true) !== false;
$showSearch = $stateKey === 'empty' && !empty($texts['search']);

// もう一度読み込むリンク（今の URL。条件はそのまま）
$request = $this->getRequest();
$queryString = http_build_query($request->getQueryParams());
$reloadUrl = $request->getPath() . ($queryString !== '' ? '?' . $queryString : '');

// お店を探す画面の URL（仮。header.php の「お店を探す」と同じ）
$searchUrl = '/search';

/*
 * E チームにお願いすること（見た目。MEM-016 の E の担当「空状態と障害状態を誤認しない表示」）：
 *   ・mypage-status--empty（まだない）と mypage-status--failed（読み込めなかった）を見分けられる見た目。
 *     読み込めなかったときは、色だけでなくアイコンなどでも分かるようにする（review-empty と同じ考え方）
 *   ・mypage-status--{領域}（profile、expert、dog、favorites、reviews）は、領域の目印
 *   ・mypage-status__message（主な文）、__hint（補足）、__actions（次の操作）、__action（リンク）。
 *     お店を探すのリンクは、モック 16-member-owner.png の「お店を探す →」のボタンの見た目
 */
?>
<div
    class="mypage-status mypage-status--<?= h($stateKey) ?> mypage-status--<?= h($regionKey) ?>"
    data-mypage-status="<?= h($stateKey) ?>"
>
    <?php if ($stateKey === 'failed') : ?>
        <p class="mypage-status__message"><?= h($texts['label']) ?>を<?= h(NoticeMessages::LOAD_FAILED) ?></p>
        <?php if ($showReload) : ?>
            <div class="mypage-status__actions">
                <a class="mypage-status__action" href="<?= $this->Url->build($reloadUrl) ?>">もう一度読み込む</a>
            </div>
        <?php endif; ?>
    <?php else : ?>
        <p class="mypage-status__message"><?= h($texts['empty']) ?></p>
        <?php if (isset($texts['hint'])) : ?>
            <p class="mypage-status__hint"><?= h($texts['hint']) ?></p>
        <?php endif; ?>
        <?php if ($showSearch) : ?>
            <div class="mypage-status__actions">
                <a class="mypage-status__action" href="<?= $this->Url->build($searchUrl) ?>">お店を探す</a>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
