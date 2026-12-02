<?php
/*
 * 【このファイルは？】
 * 専門家評価の投稿の流れ（施設確認 → ログイン・資格確認 → 専門家評価入力 → 投稿完了）と、今どの工程にいるかを表示する。
 * 設計書 SCR-015 の EXP-003（投稿フロー表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $current 今の工程。input（専門家評価の入力中。省略したとき）か complete（投稿完了の表示）
 */

/*
 * 使い方（専門家評価の画面ファイル。SCR-015。画面の上部、見出しの前に置く）：
 *
 *    入力の画面：      <?= $this->element('expert_review_flow') ?>
 *    投稿完了の表示：  <?= $this->element('expert_review_flow', ['current' => 'complete']) ?>
 *
 * 【工程の名前と並び】
 * ・設計書 EXP-003 の「施設確認、ログイン・資格確認、専門家評価入力、投稿完了」を使う。
 *   モック 20-review-expert.png の「店舗詳細 → ログイン → 評価を投稿 → 投稿完了」とは名前が違うが、設計書を優先する。
 * ・この画面が出るのは、施設の確認（EXP-002）と、ログイン・資格の確認（EXP-001・005）が済んだあとなので、
 *   入力中は 1・2 番目を「完了」、3 番目を「現在」にする。投稿完了の表示では 1〜3 番目を「完了」、4 番目を「現在」にする。
 * ・施設を確認できない、資格がないなどで入力のフォームを出さないときは、この部品も出さない（D チームが出し分ける）。
 *
 * 【色だけに頼らない工夫（EXP-003「アクセシビリティ」）】
 * ・今の工程には aria-current="step" を付ける。読み上げソフトは「現在のステップ」と読み上げる。
 * ・各工程の後ろに、読み上げ用の文字（「完了」「現在の工程」「これから」）を visually-hidden で付ける。
 * ・並びは <ol>（番号付きの並び）にして、全部で何工程あり、今が何番目かが分かるようにする。
 */

$currentValue = $current ?? 'input';
if ($currentValue !== 'input' && $currentValue !== 'complete') {
    throw new InvalidArgumentException('専門家評価の投稿の流れの current には、input か complete を指定してください。');
}

// 工程（キー => 表示する名前）。並びの順に表示する。
$steps = [
    'facility' => '施設確認',
    'qualification' => 'ログイン・資格確認',
    'input' => '専門家評価入力',
    'complete' => '投稿完了',
];

// 工程の状態（done：完了、current：今の工程、upcoming：これから）と、読み上げ用の文字
$stateTexts = [
    'done' => '完了',
    'current' => '現在の工程',
    'upcoming' => 'これから',
];
$stepKeys = array_keys($steps);
$currentIndex = array_search($currentValue, $stepKeys, true);

/*
 * E チームにお願いすること（見た目。モック 20-review-expert.png の「店舗詳細 → ログイン → 評価を投稿 → 投稿完了」の行）：
 *   ・post-flow（流れ全体）、post-flow__list（工程の並び。横に並べ、工程の間に矢印などの区切りを入れる。
 *     狭い画面では折り返すか縦に並べ、横スクロールが出ないようにする）、post-flow__step（工程 1 つ）、post-flow__label（工程の名前）
 *   ・post-flow__step--done（完了）、--current（今の工程。[aria-current="step"] でもよい）、--upcoming（これから）の見分け。
 *     今の工程は、色だけでなく、太字・下線・印などでも見分けられるようにする（EXP-003「アクセシビリティ」）
 *   ・post-flow--expert は専門家評価の目印。口コミ投稿（SCR-013 の REV-001）の流れも同じ post-flow の目印を使う予定
 *   ・post-flow__state は読み上げ用（visually-hidden）なので、画面には出さない
 */
?>
<div class="post-flow post-flow--expert" data-post-flow data-post-flow-current="<?= h($currentValue) ?>">
    <ol class="post-flow__list" aria-label="専門家評価の投稿の流れ">
        <?php foreach ($stepKeys as $index => $key) : ?>
            <?php
            if ($index < $currentIndex) {
                $state = 'done';
            } elseif ($index === $currentIndex) {
                $state = 'current';
            } else {
                $state = 'upcoming';
            }
            ?>
            <li class="post-flow__step post-flow__step--<?= h($state) ?>"<?= $state === 'current' ? ' aria-current="step"' : '' ?>>
                <span class="post-flow__label"><?= h($steps[$key]) ?></span>
                <span class="post-flow__state visually-hidden">（<?= h($stateTexts[$state]) ?>）</span>
            </li>
        <?php endforeach; ?>
    </ol>
</div>
