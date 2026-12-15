<?php
/*
 * 【このファイルは？】
 * 新規会員登録画面の上部に、見出し、登録からメール確認・利用開始までの流れ、選んだ区分がどこに表示されるか、
 * 資格の確認が済むまで専門家の機能を使えないことを表示する。
 * 設計書 SCR-008 の REG-001（登録案内・利用フロー表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $redirect 登録とメール確認が済んだあとに戻る画面のパス（例：/review?id=1001）。
 *   D チームが、許可する画面かどうかを確かめた値（REG-002）を渡す。戻り先がないときは null（省略してよい）
 */

/*
 * 使い方（新規会員登録画面のファイル。SCR-008。画面の一番上、登録のフォームの前に置く）：
 *
 *    <?= $this->element('register_guide', ['redirect' => $redirect]) ?>
 *
 * ・画面のファイルの場所と、$redirect の名前は仮（チーム横断 提案事項の templates/Users/register.php、X-17。
 *   D チームと合意前）。設計書 REG-002 のシステム詳細では URL の名前が next になっているが、
 *   ログイン画面（login_register_link.php）から redirect で引き継いでいるので、それに合わせた。
 * ・ナビの選択はなし（ログイン画面と同じ。C チーム決定事項 1）なので、navCurrent は指定しない。
 *
 * 【戻り先と表示の出し分け】（login_guide.php と同じ出し分け。URL は仮で、チーム横断 提案事項 X-17 の「許可する画面」）
 * | 戻り先（$redirect のパス） | 確認が済んだあとの動作               | 利用の流れ                                                |
 * | /review                    | 口コミの投稿画面に戻る               | 施設詳細 → 新規会員登録 → メール確認 → ログイン → 口コミを投稿 |
 * | /expert-review             | 専門家評価の投稿画面に戻る           | 施設詳細 → 新規会員登録 → メール確認 → ログイン → 専門家評価を投稿 |
 * | /facilities/…             | 元の施設詳細に戻る                   | 施設詳細 → 新規会員登録 → メール確認 → ログイン → 施設詳細に戻る |
 * | /search                    | 元の検索結果に戻る                   | 検索結果 → 新規会員登録 → メール確認 → ログイン → 検索結果に戻る |
 * | /favorites                 | お気に入り一覧へ移動                 | 新規会員登録 → メール確認 → ログイン → お気に入り一覧       |
 * | それ以外・なし             | マイページへ移動（REG-002「既定値」） | 新規会員登録 → メール確認 → ログイン → マイページ           |
 *
 * ・戻り先が安全かどうか（外部サイトでないか）は、この部品では判定しない（REG-002。D チームと相談中）。
 *   この部品は、表示の文を選ぶためだけにパスを見る。分からないパスは「なし」と同じ表示にする。
 * ・戻り先の URL そのものは画面に出さない（ログイン画面と同じ）。
 * ・流れの「ログイン」は、設計書 REG-014 のシステム詳細「確認完了後はログイン画面へ案内する」に合わせた。
 *   メール確認のあとに自動でログインする形（REG-014「自動ログイン」）に決まったら、'ログイン' の工程と、
 *   after の文の「ログインすると」を消す。
 * ・確認メールの有効期限と再送の方法は、登録したあとの画面で出す（REG-014。この部品では出さない）。
 *   期限（チーム横断 提案事項では 24 時間）も、まだ合意前なので書かない。
 *
 * 【文】
 * ・見出しは、設計書の画面名と、ログイン画面のリンク（LOGIN-012）に合わせて「新規会員登録」にした（モックは「新規登録」）。
 * ・区分の説明は、モック 08-register.png の「あなたに近いカテゴリを選ぶと、評価にカテゴリが表示され、
 *   読む人が参考にしやすくなります。」を、このサイトの名前（口コミ、区分）に合わせた（REG-001「会員区分」）。
 * ・「専門家」と「有識者」のどちらの名前にするかが決まっていない（teamC_未決定事項）ので、区分の名前としては出さず、
 *   「資格をお持ちの方」と書いた。「専門家評価」は機能の名前として、ほかの画面と同じものを使っている。
 * ・ポイントは、制度が決まっていないので出さない（REG-012「ポイント」）。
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

// 戻り先ごとの文（after：確認が済んだあとの動作）と、利用の流れ。流れの中の 'register' が、今の工程（この画面）。
$afterPrefix = '登録すると、確認のメールが届きます。メールのリンクを開いて確認を済ませ、ログインすると、';
$guides = [
    'review' => [
        'after' => $afterPrefix . '口コミの投稿画面に戻ります。',
        'steps' => ['施設詳細', 'register', 'メール確認', 'ログイン', '口コミを投稿'],
    ],
    'expert-review' => [
        'after' => $afterPrefix . '専門家評価の投稿画面に戻ります。',
        'steps' => ['施設詳細', 'register', 'メール確認', 'ログイン', '専門家評価を投稿'],
    ],
    'facility' => [
        'after' => $afterPrefix . '元の施設詳細の画面に戻ります。',
        'steps' => ['施設詳細', 'register', 'メール確認', 'ログイン', '施設詳細に戻る'],
    ],
    'search' => [
        'after' => $afterPrefix . '元の検索結果の画面に戻ります。',
        'steps' => ['検索結果', 'register', 'メール確認', 'ログイン', '検索結果に戻る'],
    ],
    'favorites' => [
        'after' => $afterPrefix . 'お気に入りの一覧へ移動します。',
        'steps' => ['register', 'メール確認', 'ログイン', 'お気に入り一覧'],
    ],
    'mypage' => [
        'after' => $afterPrefix . 'マイページへ移動します。',
        'steps' => ['register', 'メール確認', 'ログイン', 'マイページ'],
    ],
];
$guide = $guides[$origin];

// 工程の状態（done：済んだ、current：今の工程、upcoming：これから）と、読み上げ用の文字（login_guide.php と同じ）
$stateTexts = [
    'done' => '完了',
    'current' => '現在の工程',
    'upcoming' => 'これから',
];
$currentIndex = array_search('register', $guide['steps'], true);

/*
 * E チームにお願いすること（見た目。モック 08-register.png の REG-001 の赤枠と、その上の「店舗詳細 → ログイン → …」の行）：
 *   ・register-guide（上部の案内全体。フォームと同じ幅に合わせる）、register-guide__eyebrow（「SIGN UP」の小さい文字）、
 *     register-guide__title（「新規会員登録」の大きい見出し）、register-guide__lead（区分の表示の説明）、
 *     register-guide__after（登録したあとの流れの説明）
 *   ・register-guide__expert（資格の確認が済むまで専門家の機能を使えないことの注意。モックにはない。
 *     注意だと分かるようにしてほしいが、エラーと見まちがえない見た目にする）
 *   ・利用の流れは、ログイン画面（login_guide.php）と同じ post-flow の目印を使っている。
 *     post-flow--register は新規会員登録画面の目印。モックでは見出しの上にあるが、HTML では見出しのあとに置いている
 *     （読み上げで「新規会員登録」の見出しを先に聞けるようにするため）。見た目で上に出すかどうかは E チームで決めてよい
 *   ・post-flow__state は読み上げ用（visually-hidden）なので、画面には出さない
 *   ・register-guide--{戻り先}（review、expert-review、facility、search、favorites、mypage）は、戻り先の種類の目印
 */
?>
<div class="register-guide register-guide--<?= h($origin) ?>">
    <p class="register-guide__eyebrow" lang="en">SIGN UP</p>
    <h1 class="register-guide__title">新規会員登録</h1>
    <p class="register-guide__lead">
        あなたに近い区分（飼育者・非飼育者・犬アレルギーなど）を選ぶと、投稿した口コミに区分が表示され、
        読む人が参考にしやすくなります。
    </p>
    <p class="register-guide__after"><?= h($guide['after']) ?></p>

    <div class="post-flow post-flow--register">
        <ol class="post-flow__list" aria-label="新規会員登録から利用開始までの流れ">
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
                    <span class="post-flow__label"><?= h($step === 'register' ? '新規会員登録' : $step) ?></span>
                    <span class="post-flow__state visually-hidden">（<?= h($stateTexts[$state]) ?>）</span>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>

    <p class="register-guide__expert">
        資格をお持ちの方は、登録と同時に資格の確認を申し込めます。運営が資格の確認を終えるまでは、
        専門家評価の投稿など、資格が必要な機能は使えません。
    </p>
</div>
