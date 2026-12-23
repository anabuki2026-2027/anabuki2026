<?php
/*
 * 【このファイルは？】
 * 新規会員登録のフォームの中に、登録とメール確認が済んだあとに戻る画面（戻り先）を、見えない項目として入れる。
 * 登録のボタンを押したときに、戻り先も一緒に送られ、登録に失敗して戻ったときも引き継がれる。
 * 設計書 SCR-008 の REG-002（登録後遷移先の判定）の、画面の部分にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var string|null $redirect 戻る画面のパス（例：/review?id=1001）。
 *   D チームが、許可する画面かどうかを確かめた値（REG-002）を渡す。register_guide.php と同じ値。なければ null（省略してよい）
 */

/*
 * 使い方（新規会員登録画面のファイル。SCR-008。登録のフォームの中に置く。置く場所はフォームの中ならどこでもよい）：
 *
 *    <?= $this->element('register_guide', ['redirect' => $redirect]) ?>
 *    <?= $this->Form->create($user) ?>
 *        <?= $this->element('register_redirect_input', ['redirect' => $redirect]) ?>
 *        （ニックネーム・メールアドレス・パスワード・区分などの入力欄と、登録のボタン）
 *    <?= $this->Form->end() ?>
 *
 * ・画面のファイルの場所と、変数名（$user・$redirect）は仮。D チームと決まったら合わせる。
 *
 * 【分担（REG-002）】
 * ・戻り先が許可する画面かどうか（チーム横断 提案事項 X-17 の案：/member、/favorites、/search、/facilities/*、
 *   /review、/expert-review）を確かめ、だめなときにマイページにするのは、D チーム（Controller）の担当。
 *   ログイン画面の LOGIN-002 と同じ処理なので、C チーム決定事項で D に移した（設計書の主担当 C は、D に直す提案をしている）。
 * ・登録のあと、メールの確認が済むまで戻り先を持っておく（REG-002「メール確認」）のも、D チームの担当。
 * ・この部品（C チーム）は、D チームが確かめた戻り先を、フォームの中に入れて送るだけ。
 *
 * 【送る値】
 * ・項目の名前は redirect（仮。ログイン画面からのリンク（login_register_link.php）の URL の名前と同じ。
 *   CakePHP の Authentication の標準の名前。チーム横断 X-17、D チームと合意前）。
 *   設計書 REG-002 のシステム詳細では next になっている。D チームと決まったら、下の $fieldName を書きかえる。
 * ・フォームの送り先の URL に ?redirect=… が付いていなくても（送り先を指定したときなど）、戻り先が送られるよう、
 *   見えない項目（type="hidden"）にしている。D チームは、送られた値（POST の redirect）を使う。
 * ・見えない項目も、送る前に書きかえられる。送られた値は、D チームが登録のあとにもう一度確かめる（REG-002「不正値」）。
 * ・「/」で始まるサイト内のパスだけを入れ、「//」や「/\」で始まるもの（外部サイトになるもの）は入れない
 *   （login_register_link.php と同じ）。これは念のための確かめで、D チームの確かめの代わりにはならない。
 * ・戻り先がないときは、何も出さない（D チームは、送られていないときはマイページにする。REG-002「既定値」）。
 * ・画面には何も見えないので、E チームの見た目のお願いはない。
 */

$fieldName = 'redirect';

// サイト内のパスの戻り先だけを入れる（login_register_link.php と同じ確かめ）
$redirectText = isset($redirect) && is_string($redirect) ? trim($redirect) : '';
$isSitePath = str_starts_with($redirectText, '/')
    && !str_starts_with($redirectText, '//')
    && !str_starts_with($redirectText, '/\\');
if (!$isSitePath) {
    return;
}
?>
<?= $this->Form->hidden($fieldName, ['value' => $redirectText]) ?>
