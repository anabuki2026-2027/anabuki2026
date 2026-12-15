<?php
/*
 * 【このファイルは？】
 * 口コミの投稿の流れ（施設詳細 → ログイン → 口コミ入力 → 投稿完了）と、今どの工程にいるかを表示する。
 * 編集のときは、流れを「口コミ編集 → 更新完了」に切り替える。設計書 SCR-013 の REV-001（口コミ投稿フロー表示）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $mode 投稿か編集か。post（新しく投稿する。省略したとき）か edit（自分の口コミを編集する）
 * @var string|null $current 今の工程。input（入力中。省略したとき）か complete（投稿完了・更新完了の表示）
 */

/*
 * 使い方（口コミ投稿・編集の画面ファイル。SCR-013。画面の上部、見出しの前に置く）：
 *
 *    投稿の入力中：    <?= $this->element('review_flow') ?>
 *    投稿完了の表示：  <?= $this->element('review_flow', ['current' => 'complete']) ?>
 *    編集の入力中：    <?= $this->element('review_flow', ['mode' => 'edit']) ?>
 *    更新完了の表示：  <?= $this->element('review_flow', ['mode' => 'edit', 'current' => 'complete']) ?>
 *
 *    投稿か編集かは、D チームが「本人の口コミがもうあるか」で決めて渡す（1 会員 1 施設 1 件。2 回目からは編集）。
 *
 * 【工程の名前と並び】
 * ・設計書 REV-001 の「施設詳細、ログイン、口コミ入力、投稿完了」を使う。
 *   モック 17-review-general.png の「店舗詳細 → ログイン → 評価を投稿 → 投稿完了」とは名前が違うが、設計書を優先する。
 * ・編集のときは、REV-001「編集時」のとおり、3・4 番目を「口コミ編集」「更新完了」に切り替える。1・2 番目は投稿と同じ。
 * ・この画面が出るのは、施設詳細から来て、ログインが済んだあと（REV-002）なので、
 *   入力中は 1・2 番目を「完了」、3 番目を「現在」にする。完了の表示では 1〜3 番目を「完了」、4 番目を「現在」にする。
 * ・REV-001「表示条件」のとおり、投稿・編集の画面では常に出す。
 *   ただし、未ログイン（REV-002）や、投稿できない施設（REV-003）でフォームを出さないときは、この部品も出さない（D チームが出し分ける）。
 *
 * 【色だけに頼らない工夫（REV-001「アクセシビリティ」）】
 * ・今の工程には aria-current="step" を付ける。読み上げソフトは「現在のステップ」と読み上げる。
 * ・各工程の後ろに、読み上げ用の文字（「完了」「現在の工程」「これから」）を visually-hidden で付ける。
 * ・並びは <ol>（番号付きの並び）にして、全部で何工程あり、今が何番目かが分かるようにする。
 */

$modeValue = $mode ?? 'post';
if ($modeValue !== 'post' && $modeValue !== 'edit') {
    throw new InvalidArgumentException('口コミの投稿の流れの mode には、post か edit を指定してください。');
}
$currentValue = $current ?? 'input';
if ($currentValue !== 'input' && $currentValue !== 'complete') {
    throw new InvalidArgumentException('口コミの投稿の流れの current には、input か complete を指定してください。');
}

// 工程（キー => 表示する名前）。並びの順に表示する。3・4 番目は、投稿と編集で名前を変える。
$steps = [
    'facility' => '施設詳細',
    'login' => 'ログイン',
    'input' => $modeValue === 'edit' ? '口コミ編集' : '口コミ入力',
    'complete' => $modeValue === 'edit' ? '更新完了' : '投稿完了',
];

// 工程の状態（done：完了、current：今の工程、upcoming：これから）と、読み上げ用の文字（expert_review_flow.php と同じ）
$stateTexts = [
    'done' => '完了',
    'current' => '現在の工程',
    'upcoming' => 'これから',
];
$stepKeys = array_keys($steps);
$currentIndex = array_search($currentValue, $stepKeys, true);
$listLabel = $modeValue === 'edit' ? '口コミの編集の流れ' : '口コミの投稿の流れ';

/*
 * E チームにお願いすること（見た目。モック 17-review-general.png の「店舗詳細 → ログイン → 評価を投稿 → 投稿完了」の行）：
 *   ・専門家評価の投稿の流れ（expert_review_flow.php）と同じ post-flow の目印を使っている。
 *     post-flow__list（工程の並び）、post-flow__step（工程 1 つ）、post-flow__label（工程の名前）、
 *     post-flow__step--done（完了）、--current（今の工程。[aria-current="step"] でもよい）、--upcoming（これから）
 *   ・post-flow--review は口コミ投稿・編集の目印。data-post-flow-mode に post か edit が入る（見た目を変えたいときに使える）
 *   ・今の工程は、色だけでなく、太字・下線・印などでも見分けられるようにする（REV-001「アクセシビリティ」）
 *   ・post-flow__state は読み上げ用（visually-hidden）なので、画面には出さない
 */
?>
<div
    class="post-flow post-flow--review"
    data-post-flow
    data-post-flow-mode="<?= h($modeValue) ?>"
    data-post-flow-current="<?= h($currentValue) ?>"
>
    <ol class="post-flow__list" aria-label="<?= h($listLabel) ?>">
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
