<?php
/*
 * 【このファイルは？】
 * 口コミの総合評価を、1～5 から 1 つ選ぶ入力欄。入力エラーも、評価欄の中に表示する。
 * 設計書 SCR-013 の REV-006（総合評価入力）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var mixed $value 選ばれている評価（1～5）。省略すると、Form->create() に渡した Entity の値を使う
 *   （新しい投稿なら未選択、編集なら保存済みの評価。REV-006「初期値」）
 * @var array<string>|string|null $errors 評価のエラー（文字、または文字の配列）。
 *   省略すると、Form->create() に渡した Entity のエラー（B チームの入力チェックの結果）を使う
 */

/*
 * 使い方（口コミ投稿・編集の画面ファイル。SCR-013。フォームの中の、いちばん上に置く。REV-006「口コミフォーム上部」）：
 *
 *    <?= $this->Form->create($review) ?>
 *        <?= $this->element('review_rating_input') ?>
 *        （この下に、コメントの入力欄（REV-010）と、キャンセル・投稿のボタン）
 *    <?= $this->Form->end() ?>
 *
 * Form->create() に Entity を渡せば、編集のときの保存済みの評価や、入力エラーで戻ったときの前の入力と、
 * B チームの入力チェックのエラーが、自動でこの入力欄に入る。value と errors を渡すのは、確認用のページなど、
 * Entity がないときだけでよい。
 *
 * 【送る値】
 * ・入力欄の名前は rating（仮。口コミのカード review_card.php の総合評価と同じ名前）。1～5 の数を送る。
 *   B・F チームの項目名が決まったら、下の $fieldName を書きかえる。
 * ・未選択のときも、同じ名前で空の値を送る（FormHelper が隠し項目を作る）。B チームの入力チェックで、
 *   「選ばれていない」と分かるようにするため（REV-006「必須」）。
 * ・1～5 の範囲かどうかは、画面では止めきれない（送る値を書きかえられる）ので、必ず B チームの入力チェックで確かめる
 *   （REV-006「完成条件：不正値は画面側とサーバー側の両方で拒否」）。画面側は、required と、1～5 の選択肢だけにしている。
 *
 * 【入力のしかた】
 * ・<fieldset>（まとまり）と <legend>（まとまりの名前）で囲んだ、ふつうのラジオボタンにする（専門家評価の
 *   expert_viewpoint_inputs.php と同じ作り）。マウス・タッチ・キーボード（Tab で移動、矢印キーで選ぶ）のどれでも選べ、
 *   JavaScript がなくても使える。別の点数を選ぶと、選び直しになる。
 * ・星の見た目と、選んだ状態の読み上げ・フォーカスの見え方（REV-009）は、#321 で整える。
 * ・モック 17-review-general.png では「総合評価」の見出しの下に「総合」の行があるが、評価は 1 つだけなので、
 *   まとまりの名前を「総合評価（必須）」にして、見出しと行の名前を 1 つにまとめた。
 *
 * 【入力エラー（REV-006「エラー時」）】
 * ・エラーは、評価のまとまりの中（点数の下）に出す。エラーの場所は空のときも出して aria-describedby で
 *   結び付けておく（読み上げソフトが評価と一緒に読む。expert_viewpoint_inputs.php と同じ）。
 * ・エラーがあるときは、ラジオボタンに aria-invalid="true" を付ける。
 */

$fieldName = 'rating';
$minScore = 1;
$maxScore = 5;

// 選べる点数（値 => 表示する文字）。1～5 の整数（REV-006「入力条件」）。
$scoreOptions = [];
for ($score = $minScore; $score <= $maxScore; $score++) {
    $scoreOptions[$score] = (string)$score;
}

// 渡された評価のうち、1～5 の整数（または整数の文字）だけを使う。それ以外は未選択にする。
$normalizeScore = function (mixed $score) use ($minScore, $maxScore): ?int {
    if (is_string($score) && preg_match('/\A[0-9]+\z/', $score)) {
        $score = (int)$score;
    }
    if (is_int($score) && $score >= $minScore && $score <= $maxScore) {
        return $score;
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

$errorMessages = isset($errors)
    ? $normalizeErrors($errors)
    : $normalizeErrors($this->Form->context()->error($fieldName));
// エラー表示の場所の中身（2 つ以上あるときは改行で区切る。admin_modal.php と同じ）
$errorHtml = implode('<br>', array_map('h', $errorMessages));

$radioOptions = [
    'required' => true,
    'label' => ['class' => 'review-rating__option'],
    'aria-invalid' => $errorMessages !== [] ? 'true' : null,
];
// value を渡されたときだけ、その値を使う（渡されないときは、Form->create() の Entity の値を FormHelper が使う）。
if (isset($value)) {
    $radioOptions['value'] = $normalizeScore($value);
}

/*
 * E チームにお願いすること（見た目。モック 17-review-general.png の「総合評価」の欄）：
 *   ・review-rating（欄全体）、__title（まとまりの名前「総合評価（必須）」。モックでは星の印付きの見出し）、
 *     __lead（説明）、__options（点数の並び）、__option（点数 1 つ。<label> の中に <input type="radio">）
 *   ・星の見た目（選んだ点数まで塗る、フォーカスの枠など）は #321（REV-009）で相談する。
 *     ラジオボタンは消さずに見えないようにだけする（display: none にしない。キーボードと読み上げソフトで選べなくなるため）
 *   ・review-rating__error（エラー。空のときは見えないようにする（:empty））。
 *     エラーがあるときは [aria-invalid="true"] で、色だけでなく枠や印でも分かるようにする
 */
?>
<fieldset
    class="review-rating"
    aria-describedby="review-rating-lead review-rating-error"
    data-review-rating
>
    <legend class="review-rating__title">総合評価（必須）</legend>
    <p class="review-rating__lead" id="review-rating-lead">
        1～5 から 1 つ選んでください。1 がいちばん低く、5 がいちばん高い評価です。
    </p>
    <div class="review-rating__options">
        <?= $this->Form->radio($fieldName, $scoreOptions, $radioOptions) ?>
    </div>
    <p class="review-rating__error" id="review-rating-error"><?= $errorHtml ?></p>
</fieldset>
