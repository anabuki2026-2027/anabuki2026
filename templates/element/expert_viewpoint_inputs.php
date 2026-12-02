<?php
/*
 * 【このファイルは？】
 * 専門家評価の 5 観点（安全性・快適性・清潔さ・設備・対応）を、それぞれ 1～5 で選ぶ入力欄。
 * 判断の基準と、観点ごとの入力エラーも表示する。設計書 SCR-015 の EXP-006（5 観点評価入力）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

use App\View\ExpertViewpoints;

/**
 * @var \App\View\AppView $this
 * @var array<string, mixed>|null $values 選ばれている点数（観点の値 => 1～5）。
 *   省略すると、Form->create() に渡した Entity の値を使う（新しい評価なら、すべて未選択。EXP-006「初期値」）
 * @var array<string, mixed>|null $errors 観点ごとのエラー（観点の値 => 文字、または文字の配列）。
 *   省略すると、Form->create() に渡した Entity のエラー（B チームの入力チェックの結果）を使う
 * @var int|null $headingLevel 「5 つの観点で評価」の見出しの段（2～6）。省略すると 2
 */

/*
 * 使い方（専門家評価の画面ファイル。SCR-015。フォームの中の、いちばん上に置く）：
 *
 *    <?= $this->Form->create($expertReview) ?>
 *        <?= $this->element('expert_viewpoint_inputs') ?>
 *        （この下に、専門家コメントの入力欄（EXP-007）と、キャンセル・投稿のボタン）
 *    <?= $this->Form->end() ?>
 *
 * Form->create() に Entity を渡せば、前の入力（入力エラーで戻ったとき。EXP-009「入力内容を保持」）と、
 * B チームの入力チェックのエラーが、自動でこの入力欄に入る。values と errors を渡すのは、確認用のページなど、
 * Entity がないときだけでよい。
 *
 * 【送る値】
 * ・入力欄の名前は、ExpertViewpoints::LABELS の値（safety、comfort など。仮）。1～5 の数を送る。
 *   B・F チームの項目名が決まったら、ExpertViewpoints の値を書きかえる（この部品はそのまま）。
 * ・未選択のときも、同じ名前で空の値を送る（FormHelper が隠し項目を作る）。B チームの入力チェックで、
 *   「選ばれていない」と分かるようにするため（EXP-006「5 観点すべて必須」）。
 * ・1～5 の範囲かどうかは、画面では止めきれない（送る値を書きかえられる）ので、必ず B チームの入力チェックで確かめる。
 *
 * 【入力のしかた（EXP-006「アクセシビリティ」）】
 * ・観点ごとに <fieldset>（まとまり）と <legend>（まとまりの名前）で囲んだ、ふつうのラジオボタンにする。
 *   マウス・タッチ・キーボード（Tab で観点へ移動、矢印キーで点数を選ぶ）のどれでも選べ、JavaScript がなくても使える。
 * ・読み上げソフトは「安全性（必須） グループ、3、ラジオボタン、5 個中 3 番目」のように、観点と点数を読み上げる。
 * ・判断の基準（ExpertViewpoints::CRITERIA）がある観点には、<details>（開け閉めできる欄）で基準を出す。
 *   JDLI の監修で決まるまでは空なので、出さない。
 *
 * 【入力エラー（EXP-006「エラー時」）】
 * ・エラーは、その観点のまとまりの中（点数の下）に出す。エラーの場所は空のときも出して aria-describedby で
 *   結び付けておく（読み上げソフトが観点と一緒に読む。admin_modal.php と同じ）。
 * ・エラーがある観点のラジオボタンには aria-invalid="true" を付ける。
 */

$headingLevelValue = isset($headingLevel) && is_int($headingLevel) && $headingLevel >= 2 && $headingLevel <= 6
    ? $headingLevel
    : 2;
$headingTag = 'h' . $headingLevelValue;

$hasValues = isset($values) && is_array($values);
$errorSource = isset($errors) && is_array($errors) ? $errors : null;

// 選べる点数（値 => 表示する文字）。1～5 の整数（EXP-006「各値は整数 1～5」）。
$scoreOptions = [];
for ($score = ExpertViewpoints::MIN_SCORE; $score <= ExpertViewpoints::MAX_SCORE; $score++) {
    $scoreOptions[$score] = (string)$score;
}

// 渡された点数のうち、1～5 の整数（または整数の文字）だけを使う。それ以外は未選択にする。
$normalizeScore = function (mixed $value): ?int {
    if (is_string($value) && preg_match('/\A[0-9]+\z/', $value)) {
        $value = (int)$value;
    }
    if (is_int($value) && $value >= ExpertViewpoints::MIN_SCORE && $value <= ExpertViewpoints::MAX_SCORE) {
        return $value;
    }

    return null;
};

// エラーの文字を、文字の配列にそろえる（Entity の getErrors() は ['_required' => '文', ...] の形）。
$normalizeErrors = function (mixed $messages): array {
    if (is_string($messages)) {
        $messages = [$messages];
    }
    if (!is_array($messages)) {
        return [];
    }

    return array_values(array_filter(
        $messages,
        fn(mixed $message): bool => is_string($message) && trim($message) !== '',
    ));
};

// 観点ごとに、表示に使う値をまとめる。
$viewpoints = [];
foreach (ExpertViewpoints::LABELS as $key => $label) {
    $messages = $errorSource !== null
        ? $normalizeErrors($errorSource[$key] ?? null)
        : $normalizeErrors($this->Form->context()->error($key));
    $viewpoints[] = [
        'key' => $key,
        'label' => $label,
        'errors' => $messages,
        // エラー表示の場所の中身（2 つ以上あるときは改行で区切る。admin_modal.php と同じ）
        'errorHtml' => implode('<br>', array_map('h', $messages)),
        'criteria' => ExpertViewpoints::CRITERIA[$key] ?? [],
        'errorId' => 'expert-viewpoint-' . $key . '-error',
        'criteriaId' => 'expert-viewpoint-' . $key . '-criteria',
    ];
}

/*
 * E チームにお願いすること（見た目。モック 20-review-expert.png の「5つの観点で評価」の欄）：
 *   ・expert-viewpoints（欄全体）、__title（見出し。モックではバッジの印付き）、__lead（説明）
 *   ・expert-viewpoints__item（観点 1 つのまとまり。PC は観点名と星を横に並べ、観点の間に線。
 *     スマホは 1 観点ずつ縦に並べ、星をタッチしやすい大きさにする。SCR-015「レスポンシブ表示」）
 *   ・expert-viewpoints__label（観点名）、__options（点数の並び）、__option（点数 1 つ。<label> の中に <input type="radio">）。
 *     モックの星の見た目にするときも、ラジオボタンは消さずに見えないようにだけする（display: none にしない。
 *     キーボードと読み上げソフトで選べなくなるため）。選んだ点数まで星を塗る、フォーカスが分かる枠を出す
 *   ・expert-viewpoints__criteria（判断の基準の開け閉め。基準が決まるまでは出ない）
 *   ・expert-viewpoints__error（エラー。空のときは見えないようにする（:empty））。
 *     エラーがある観点は [aria-invalid="true"] で、色だけでなく枠や印でも分かるようにする
 */
?>
<section class="expert-viewpoints" aria-labelledby="expert-viewpoints-title" data-expert-viewpoints>
    <<?= $headingTag ?> class="expert-viewpoints__title" id="expert-viewpoints-title">5 つの観点で評価</<?= $headingTag ?>>
    <p class="expert-viewpoints__lead" id="expert-viewpoints-lead">
        すべての観点を、1～5 から選んでください。1 がいちばん低く、5 がいちばん高い評価です。
    </p>

    <?php foreach ($viewpoints as $viewpoint) : ?>
        <?php
        $describedBy = 'expert-viewpoints-lead '
            . ($viewpoint['criteria'] !== [] ? $viewpoint['criteriaId'] . ' ' : '')
            . $viewpoint['errorId'];
        $radioOptions = [
            'required' => true,
            'label' => ['class' => 'expert-viewpoints__option'],
            'aria-invalid' => $viewpoint['errors'] !== [] ? 'true' : null,
        ];
        // values を渡されたときだけ、その値を使う（渡されないときは、Form->create() の Entity の値を FormHelper が使う）。
        if ($hasValues) {
            $radioOptions['value'] = $normalizeScore($values[$viewpoint['key']] ?? null);
        }
        ?>
        <fieldset
            class="expert-viewpoints__item"
            aria-describedby="<?= h($describedBy) ?>"
            data-expert-viewpoint="<?= h($viewpoint['key']) ?>"
        >
            <legend class="expert-viewpoints__label"><?= h($viewpoint['label']) ?>（必須）</legend>
            <div class="expert-viewpoints__options">
                <?= $this->Form->radio($viewpoint['key'], $scoreOptions, $radioOptions) ?>
            </div>
            <?php if ($viewpoint['criteria'] !== []) : ?>
                <details class="expert-viewpoints__criteria" id="<?= h($viewpoint['criteriaId']) ?>">
                    <summary><?= h($viewpoint['label']) ?>の判断の基準</summary>
                    <dl>
                        <?php foreach ($viewpoint['criteria'] as $criterionScore => $criterionText) : ?>
                            <div>
                                <dt><?= h((string)$criterionScore) ?></dt>
                                <dd><?= h($criterionText) ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                </details>
            <?php endif; ?>
            <p class="expert-viewpoints__error" id="<?= h($viewpoint['errorId']) ?>"><?= $viewpoint['errorHtml'] ?></p>
        </fieldset>
    <?php endforeach; ?>
</section>
