<?php
/*
 * 【このファイルは？】
 * 口コミの総合評価を、1～5 の星から 1 つ選ぶ入力欄。選んでいる状態の読み上げと、入力エラーも、評価欄の中に表示する。
 * 設計書 SCR-013 の REV-006（総合評価入力）と REV-009（星評価の選択状態・アクセシビリティ）にあたる。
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
 * ・モック 17-review-general.png では「総合評価」の見出しの下に「総合」の行があるが、評価は 1 つだけなので、
 *   まとまりの名前を「総合評価（必須）」にして、見出しと行の名前を 1 つにまとめた。
 *
 * 【星の選択状態と読み上げ（REV-009）】
 * ・点数 1 つずつに、星の印（★）と、読み上げ用の文字（「5 段階中 3」。visually-hidden）を出す。
 *   星の印は aria-hidden で読み上げから外す。読み上げソフトは「5 段階中 3、ラジオボタン、選択済み、5 個中 3 番目」のように、
 *   点数と選んでいるかどうかを読み上げる（口コミのカード review_card.php の「総合評価 5 段階中 3」と同じ言い方）。
 * ・選び直し（REV-009「回答変更」）とキーボード操作（REV-009「キーボード操作」）は、ラジオボタンのはたらきのまま使う。
 *   Tab で評価へ移動し、矢印キーで選び直す。別の星を選ぶと、前の選択は外れる。説明の文でも、矢印キーで選べることを伝える。
 * ・選んだ点数まで星を塗る見た目、フォーカスしている星の枠（REV-009「フォーカス」）は、E チームの CSS で付ける。
 *   星を左から 1～5 の順に並べたまま塗れるように、HTML の並びは 1～5 にしている（逆の順に並べて見た目だけ反転させると、
 *   キーボードと読み上げの順番が見た目と逆になるので、しない）。
 * ・選んでいる評価を、色だけでなく文字でも見せる行（「選んでいる評価：5 段階中 3」）を置く。
 *   この行は、選び直したときに書きかえる必要があるので、E チームの JavaScript が動くときだけ見せる（最初は hidden）。
 *   JavaScript がないときに、古い値のまま残らないようにするため。読み上げは、ラジオボタンがすでに選択状態を伝えるので、
 *   この行は aria-hidden にして、同じことを 2 回読み上げないようにする。
 *
 * 【入力エラー（REV-006「エラー時」）】
 * ・エラーは、評価のまとまりの中（点数の下）に出す。エラーの場所は空のときも出して aria-describedby で
 *   結び付けておく（読み上げソフトが評価と一緒に読む。expert_viewpoint_inputs.php と同じ）。
 * ・エラーがあるときは、ラジオボタンに aria-invalid="true" を付ける。
 */

$fieldName = 'rating';
$minScore = 1;
$maxScore = 5;

// 選べる点数（値 => 表示する HTML）。1～5 の整数（REV-006「入力条件」）。
// 星の印は読み上げから外し、読み上げ用の文字「5 段階中 3」を付ける（REV-009）。
$scoreOptions = [];
for ($score = $minScore; $score <= $maxScore; $score++) {
    $scoreOptions[$score] = '<span class="review-rating__star" aria-hidden="true">★</span>'
        . '<span class="review-rating__score visually-hidden">' . h($maxScore . ' 段階中 ' . $score) . '</span>';
}

// 選んでいる評価を文字で見せる行の、文の形（E チームの JavaScript が {score} を点数に置きかえる）。
$currentTemplate = '選んでいる評価：' . $maxScore . ' 段階中 {score}';
$currentEmptyText = 'まだ選んでいません';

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
    // 点数の文字は、上で h() を通して作った HTML なので、ここではエスケープしない。
    'escape' => false,
];
// value を渡されたときだけ、その値を使う（渡されないときは、Form->create() の Entity の値を FormHelper が使う）。
if (isset($value)) {
    $radioOptions['value'] = $normalizeScore($value);
}

// 選んでいる評価の行に、最初に入れておく文字（E チームの JavaScript が動いたときに、最初に見える文字）。
$selectedScore = isset($value)
    ? $normalizeScore($value)
    : $normalizeScore($this->Form->context()->val($fieldName));
$currentText = $selectedScore !== null
    ? str_replace('{score}', (string)$selectedScore, $currentTemplate)
    : $currentEmptyText;

/*
 * E チームにお願いすること（見た目。モック 17-review-general.png の「総合評価」の欄）：
 *   ・review-rating（欄全体）、__title（まとまりの名前「総合評価（必須）」。モックでは星の印付きの見出し）、
 *     __lead（説明）、__options（点数の並び）、__option（点数 1 つ。<label> の中に <input type="radio">）
 *   ・ラジオボタンは消さずに見えないようにだけする（display: none にしない。キーボードと読み上げソフトで選べなくなるため）
 *   ・review-rating__star（星の印。モックの ☆ の形。未選択は薄い色、選んだ点数までの星を塗る）。
 *     例：選んだラジオボタンの label と、それより前の label の星を塗る（:has(input:checked) と ~ を組み合わせる）。
 *     マウスを乗せたときに、その星まで仮に塗る見た目は、あってもなくてもよい
 *   ・フォーカスしている星（input:focus-visible を含む label）に、はっきりした枠を出す（REV-009「フォーカス」）。
 *     色だけでなく、枠の太さや形で分かるようにする。星はタッチしやすい大きさにする
 *   ・review-rating__score は読み上げ用（visually-hidden）なので、画面には出さない
 *   ・review-rating__current（選んでいる評価の文字の行）。最初は hidden で、E チームの JavaScript だけが使う
 *   ・review-rating__error（エラー。空のときは見えないようにする（:empty））。
 *     エラーがあるときは [aria-invalid="true"] で、色だけでなく枠や印でも分かるようにする
 *
 * E チームにお願いすること（動き。JavaScript）：
 *   ・data-review-rating-current の行の hidden を外して見せ、ラジオボタン（name="rating"）を選び直すたびに、文字を書きかえる。
 *     文の形は data-review-rating-current-template（{score} を点数に置きかえる）、
 *     未選択のときの文字は data-review-rating-current-empty にある。読み上げはラジオボタンが伝えるので、aria-live は付けない
 */
?>
<fieldset
    class="review-rating"
    aria-describedby="review-rating-lead review-rating-error"
    data-review-rating
>
    <legend class="review-rating__title">総合評価（必須）</legend>
    <p class="review-rating__lead" id="review-rating-lead">
        星を 1～5 から 1 つ選んでください。左から 1、2、3、4、5 で、5 がいちばん高い評価です。キーボードでは、矢印キーで選び直せます。
    </p>
    <div class="review-rating__options">
        <?= $this->Form->radio($fieldName, $scoreOptions, $radioOptions) ?>
    </div>
    <p
        class="review-rating__current"
        aria-hidden="true"
        hidden
        data-review-rating-current
        data-review-rating-current-template="<?= h($currentTemplate) ?>"
        data-review-rating-current-empty="<?= h($currentEmptyText) ?>"
    ><?= h($currentText) ?></p>
    <p class="review-rating__error" id="review-rating-error"><?= $errorHtml ?></p>
</fieldset>
