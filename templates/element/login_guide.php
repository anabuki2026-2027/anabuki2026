<?php
/*
 * 【このファイルは？】
 * ログイン画面の上部に、見出し、ログインが必要な理由、ログインしたあとにどこへ戻るか（利用の流れ）を表示する。
 * 設計書 SCR-007 の LOGIN-001（ログイン案内・利用フロー表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $redirect ログインしたあとに戻る画面のパス（例：/review?id=1001）。
 *   D チームが、許可する画面かどうかを確かめた値（LOGIN-002）を渡す。戻り先がないときは null（省略してよい）
 */

/*
 * 使い方（ログイン画面のファイル。SCR-007。画面の一番上、ログインのフォームの前に置く）：
 *
 *    <?= $this->element('login_guide', ['redirect' => $redirect]) ?>
 *
 * ・画面のファイルの場所と、$redirect の名前は仮（チーム横断 提案事項の templates/Users/login.php、X-17。D チームと合意前）。
 * ・$redirect は、ログインのフォーム（LOGIN-003〜007）と新規会員登録へのリンク（LOGIN-012）にも同じ値を引き継ぐ。
 * ・ログイン画面はナビの選択なし（C チーム決定事項 1）なので、navCurrent は指定しない。
 *
 * 【戻り先と表示の出し分け】（URL は仮。チーム横断 提案事項 X-17 の「許可する画面」に合わせている）
 * | 戻り先（$redirect のパス） | 理由と、ログイン後の動作                 | 利用の流れ                                  |
 * | /review                    | 口コミの投稿 → 投稿画面に戻る            | 施設詳細 → ログイン → 口コミを投稿 → 投稿完了 |
 * | /expert-review             | 専門家評価の投稿 → 投稿画面に戻る        | 施設詳細 → ログイン → 専門家評価を投稿 → 投稿完了 |
 * | /facilities/…             | 通報などの操作 → 元の施設詳細に戻る      | 施設詳細 → ログイン → 施設詳細に戻る        |
 * | /search                    | 検索結果での操作 → 元の検索結果に戻る    | 検索結果 → ログイン → 検索結果に戻る        |
 * | /favorites                 | お気に入り一覧 → お気に入り一覧へ移動    | ログイン → お気に入り一覧                   |
 * | それ以外・なし（/mypage）  | マイページ → マイページへ移動（遷移元なし） | ログイン → マイページ                     |
 *
 * ・戻り先が安全かどうか（外部サイトでないか）は、この部品では判定しない（D チームの担当。LOGIN-002）。
 *   この部品は、表示の文を選ぶためだけにパスを見る。分からないパスは「なし」と同じ表示にする。
 * ・戻り先の URL そのものは画面に出さない（LOGIN-002「個人情報や機密情報を遷移先パラメーターへ含めない」。見せる必要もない）。
 * ・ポイントは、制度が決まっていないので、ログインの理由として出さない（LOGIN-001「ポイント」）。
 *   モック 07-login.png の「評価の投稿・有識者どうしの評価・ポイントの確認にはログインが必要です。」は使わない。
 * ・モックの流れ「店舗詳細 → ログイン → 評価を投稿 → 投稿完了」は、名前をこのサイトの画面名（施設詳細、口コミ）に合わせた。
 */

// 戻り先のパスだけを取り出す（?id=… などの条件は、表示の出し分けには使わない）
$redirectText = isset($redirect) && is_string($redirect) ? trim($redirect) : '';
$redirectPath = '';
if (str_starts_with($redirectText, '/') && !str_starts_with($redirectText, '//')) {
    $redirectPath = (string)parse_url($redirectText, PHP_URL_PATH);
}

if ($redirectPath === '/review') {
    $origin = 'review';
} elseif ($redirectPath === '/expert-review') {
    $origin = 'expert-review';
} elseif ($redirectPath === '/facilities' || str_starts_with($redirectPath, '/facilities/')) {
    $origin = 'facility';
} elseif ($redirectPath === '/search') {
    $origin = 'search';
} elseif ($redirectPath === '/favorites') {
    $origin = 'favorites';
} else {
    $origin = 'mypage';
}

// 戻り先ごとの文（reason：ログインが必要な理由、after：ログインしたあとの動作）と、利用の流れ。
// 流れの中の 'login' が、今の工程（この画面）。
$guides = [
    'review' => [
        'reason' => '口コミの投稿には、ログインが必要です。',
        'after' => 'ログインすると、口コミの投稿画面に戻ります。',
        'steps' => ['施設詳細', 'login', '口コミを投稿', '投稿完了'],
    ],
    'expert-review' => [
        'reason' => '専門家評価の投稿には、ログインが必要です。',
        'after' => 'ログインすると、専門家評価の投稿画面に戻ります。',
        'steps' => ['施設詳細', 'login', '専門家評価を投稿', '投稿完了'],
    ],
    'facility' => [
        'reason' => '口コミの通報などの操作には、ログインが必要です。',
        'after' => 'ログインすると、元の施設詳細の画面に戻ります。続きの操作は、戻った画面で行ってください。',
        'steps' => ['施設詳細', 'login', '施設詳細に戻る'],
    ],
    'search' => [
        'reason' => 'この操作には、ログインが必要です。',
        'after' => 'ログインすると、元の検索結果の画面に戻ります。続きの操作は、戻った画面で行ってください。',
        'steps' => ['検索結果', 'login', '検索結果に戻る'],
    ],
    'favorites' => [
        'reason' => 'お気に入りの一覧を見るには、ログインが必要です。',
        'after' => 'ログインすると、お気に入りの一覧へ移動します。',
        'steps' => ['login', 'お気に入り一覧'],
    ],
    'mypage' => [
        'reason' => 'マイページの利用や、口コミの投稿には、ログインが必要です。',
        'after' => 'ログインすると、マイページへ移動します。',
        'steps' => ['login', 'マイページ'],
    ],
];
$guide = $guides[$origin];

// 工程の状態（done：済んだ、current：今の工程、upcoming：これから）と、読み上げ用の文字（expert_review_flow.php と同じ）
$stateTexts = [
    'done' => '完了',
    'current' => '現在の工程',
    'upcoming' => 'これから',
];
$currentIndex = array_search('login', $guide['steps'], true);

/*
 * E チームにお願いすること（見た目。モック 07-login.png の LOGIN-001 の赤枠と、その上の「店舗詳細 → ログイン → …」の行）：
 *   ・login-guide（上部の案内全体。フォームと同じ幅に合わせる）、login-guide__eyebrow（「LOG IN」の小さい文字）、
 *     login-guide__title（「ログイン」の大きい見出し）、login-guide__reason（必要な理由）、login-guide__after（ログイン後の動作）
 *   ・利用の流れは、専門家評価の投稿の流れ（expert_review_flow.php）と同じ post-flow の目印を使っている。
 *     post-flow--login はログイン画面の目印。モックでは見出しの上にあるが、HTML では見出しのあと（理由の文の下）に置いている
 *     （読み上げで「ログイン」の見出しを先に聞けるようにするため）。見た目で上に出すかどうかは E チームで決めてよい
 *   ・post-flow__state は読み上げ用（visually-hidden）なので、画面には出さない
 *   ・login-guide--{戻り先}（review、expert-review、facility、search、favorites、mypage）は、戻り先の種類の目印
 */
?>
<div class="login-guide login-guide--<?= h($origin) ?>">
    <p class="login-guide__eyebrow" lang="en">LOG IN</p>
    <h1 class="login-guide__title">ログイン</h1>
    <p class="login-guide__reason"><?= h($guide['reason']) ?></p>
    <p class="login-guide__after"><?= h($guide['after']) ?></p>

    <div class="post-flow post-flow--login">
        <ol class="post-flow__list" aria-label="ログインの前後の流れ">
            <?php foreach ($guide['steps'] as $index => $step) : ?>
                <?php
                if ($index < $currentIndex) {
                    $state = 'done';
                } elseif ($index === $currentIndex) {
                    $state = 'current';
                } else {
                    $state = 'upcoming';
                }
                ?>
                <li
                    class="post-flow__step post-flow__step--<?= h($state) ?>"
                    <?= $state === 'current' ? 'aria-current="step"' : '' ?>
                >
                    <span class="post-flow__label"><?= h($step === 'login' ? 'ログイン' : $step) ?></span>
                    <span class="post-flow__state visually-hidden">（<?= h($stateTexts[$state]) ?>）</span>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</div>
