<?php
/*
 * 【このファイルは？】
 * お気に入り一覧で、表示するお気に入りが 0 件のときの表示。お気に入りがないことと、施設の画面から登録できることを伝え、
 * 施設を探す画面（施設検索）へのリンクを出す。一覧の行を解除してすべてなくなったときにも、この表示に切りかえる。
 * 設計書 SCR-012 の FAV-009（お気に入り 0 件表示・施設検索導線）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 * @var bool|null $hidden true のとき、最初は隠しておく（一覧に行があるとき）。省略すると false（表示する）
 * @var bool|null $paged true のとき、お気に入りがほかのページにもある（2 ページ以上ある）。省略すると false。
 *   このページの行をすべて解除したときに「まだありません」と出さないようにするために使う
 */

/*
 * 使い方：favorite_list.php が、一覧のすぐ下に置く（直接は使わない）。
 * 一覧の行が 0 件のときは表示し、1 件以上あるときは hidden で隠しておく。
 * 行を解除してすべてなくなったら、E チームの JavaScript が hidden を外して、ここにフォーカスを移す
 * （templates/element/favorite_button.php の「お気に入り一覧などで、解除した施設を消すとき」）。
 * フォーカスを移せるように、tabindex="-1" を付けている（Tab キーでは止まらない）。
 *
 * 【表示の分け方】
 * | 状態                                       | 文                                         | 次の操作                   |
 * | お気に入りが 0 件（paged が false）        | お気に入りはまだありません。（＋登録の案内）| お店を探す（/search）      |
 * | ほかのページにはある（paged が true）      | このページのお気に入りは、すべて解除しました。 | お気に入り一覧を読み込み直す（/favorites） |
 *
 * ・ほかのページにお気に入りが残っているのに「まだありません」と出すと、お気に入りが消えたと誤解させるので、文を分ける。
 *   読み込み直すと、残っているお気に入りが 1 ページ目から表示される（ページの番号がずれるので、1 ページ目へ戻す）。
 * ・お気に入りを読み込めなかったとき（FAV-001・FAV-006「エラー時」）は、この部品を使わない。
 *   「ありません」と出すと、お気に入りがないと誤解させるため（review_empty.php・mypage_region_status.php と同じ考え）。
 * ・文は、マイページのお気に入りの 0 件（mypage_region_status.php の favorites）と同じにした。
 *   設計書 FAV-009「表示内容」の「お気に入りがないこと」と「施設画面から登録できること」にあたる。
 * ・お店を探すのリンク先は、ヘッダーの「お店を探す」と同じ /search（仮。チーム横断 提案事項。FAV-009「遷移先」SCR-002）。
 * ・お気に入り一覧の URL は /favorites（設計書 SCR-012。mypage_favorites_link.php と同じ）。
 */

$isHidden = isset($hidden) && $hidden === true;
$isPaged = isset($paged) && $paged === true;

// 施設を探す画面の URL（仮。header.php の「お店を探す」と同じ）と、お気に入り一覧の URL（設計書 SCR-012）
$searchUrl = '/search';
$favoritesUrl = '/favorites';

/*
 * E チームにお願いすること（見た目。FAV-009「連携」：空状態の案内を分かりやすく調整する）：
 *   ・favorite-empty（0 件の表示）。一覧の場所が空白に見えないよう、一覧と同じ場所に、目立つ大きさで出す
 *   ・favorite-empty__message（主な文）、__hint（補足）、__actions（次の操作）、__action（リンク）。
 *     「お店を探す」は、モック 16-member-owner.png の「お店を探す →」のボタンと同じ見た目（mypage-status__action と同じ）
 *   ・favorite-empty--cleared（このページをすべて解除したとき）も、同じ形でよい
 *   ・JavaScript でフォーカスが移ったとき（tabindex="-1"）、枠が目立ちすぎないようにしてよい（中の文は読み上げで伝わる）
 */
?>
<div
    class="favorite-empty<?= $isPaged ? ' favorite-empty--cleared' : '' ?>"
    tabindex="-1"
    data-favorite-empty
    <?= $isHidden ? 'hidden' : '' ?>
>
    <?php if ($isPaged) : ?>
        <p class="favorite-empty__message">このページのお気に入りは、すべて解除しました。</p>
        <p class="favorite-empty__hint">ほかのページのお気に入りは、一覧を読み込み直すと表示されます。</p>
        <div class="favorite-empty__actions">
            <a class="favorite-empty__action" href="<?= $this->Url->build($favoritesUrl) ?>">お気に入り一覧を読み込み直す</a>
        </div>
    <?php else : ?>
        <p class="favorite-empty__message">お気に入りはまだありません。</p>
        <p class="favorite-empty__hint">検索結果や施設の詳細の画面で、気になるお店をお気に入りに追加できます。</p>
        <div class="favorite-empty__actions">
            <a class="favorite-empty__action" href="<?= $this->Url->build($searchUrl) ?>">お店を探す</a>
        </div>
    <?php endif; ?>
</div>
