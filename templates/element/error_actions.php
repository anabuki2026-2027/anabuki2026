<?php
/*
 * 【このファイルは？】
 * エラー画面の復帰操作（トップページへ、前の画面へ戻る、ログイン、施設を探す、再読み込み）。
 * templates/Error/error400.php・error500.php から読み込む。設計書 SYS-008（エラーからの復帰）にあたる。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * 使い方（templates/Error/ の各ファイル）：
 *   $this->assign('errorActions', $this->element('error_actions', ['code' => 404, 'isUpdate' => false]));
 * 出したものは、共通の外わく（templates/layout/error.php）の <nav class="error-page__actions"> の中に入る。
 *
 * どの番号で何を出すかは src/View/ErrorMessages.php の actionsFor() で決める（C チーム決定事項 15）。
 *
 * 【E チームの JavaScript にお願いすること】
 * 「前の画面へ戻る」と「再読み込み」は、JavaScript がないと動かないので、最初は <li> に hidden を付けて隠している
 * （決定事項 15。JavaScript が動かないときは表示しない）。JavaScript で次のようにする。
 *   ・data-error-action="back" のボタン：前の画面の履歴があるとき（history.length > 1 など）だけ、
 *     親の <li data-error-action-item> の hidden を外す。押したら history.back() で戻る。
 *     履歴がないときは隠したままにする。そのときも「トップページへ」で移動できる（SYS-008「前画面復帰」）。
 *   ・data-error-action="reload" のボタン：親の <li data-error-action-item> の hidden を外す。
 *     押したら location.reload() で読み込み直す。このボタンは閲覧の処理のときだけ HTML に出している。
 * 「トップページへ」「ログイン」「施設を探す」は普通のリンクなので、JavaScript がなくても使える。
 *
 * @var \Cake\View\View $this
 * @var int $code エラーの番号（HTTP ステータスコード）
 * @var bool|null $isUpdate 登録・更新の処理で起きたエラーなら true（閲覧なら false）
 */

use App\View\ErrorMessages;

// 移動先の URL は仮。templates/element/header.php のナビと同じ URL にしている。
// D チーム（config/routes.php は A チーム）と決まったら、header.php と一緒に書きかえる。
$actionUrls = [
    ErrorMessages::ACTION_TOP => '/',
    ErrorMessages::ACTION_LOGIN => '/login',
    ErrorMessages::ACTION_SEARCH => '/search',
];

// JavaScript で動かすボタン（最初は隠す）。
$scriptActions = [ErrorMessages::ACTION_BACK, ErrorMessages::ACTION_RELOAD];

$actions = ErrorMessages::actionsFor((int)$code, (bool)($isUpdate ?? false));
?>
<ul class="error-page__action-list">
    <?php foreach ($actions as $action) : ?>
        <?php
        $label = ErrorMessages::ACTION_LABELS[$action];
        // 操作ごとの目印（error-page__action--top など）。どれを目立たせるかなどの見た目は E チームが決める。
        $class = 'error-page__action error-page__action--' . $action;
        ?>
        <?php if (in_array($action, $scriptActions, true)) : ?>
            <li class="error-page__action-item" data-error-action-item hidden>
                <button type="button" class="<?= h($class) ?>" data-error-action="<?= h($action) ?>">
                    <?= h($label) ?>
                </button>
            </li>
        <?php else : ?>
            <li class="error-page__action-item">
                <a class="<?= h($class) ?>" href="<?= $this->Url->build($actionUrls[$action]) ?>">
                    <?= h($label) ?>
                </a>
            </li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul>
