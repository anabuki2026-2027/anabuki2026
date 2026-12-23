<?php
/*
 * 【このファイルは？】
 * 利用者画面の共通ヘッダー。ロゴ、メインナビ、文字サイズ、ログイン表示、
 * スマートフォン用メニューを表示する。
 *
 * 【担当】C チーム
 * 【くわしく】docs/FILES.md
 */

/**
 * @var \App\View\AppView $this
 */

use App\View\FontSizes;

// 現在地として選択状態にするナビの項目。各画面のファイルで次のように指定する（C チーム決定事項 1）。
// 例：$this->assign('navCurrent', 'search');
// 使える値：top、search、map、ai、quiz、mypage（何も指定しないときは、どれも選択しない）
$navCurrent = $this->fetch('navCurrent');

$navItems = [
    'search' => ['label' => 'お店を探す', 'url' => '/search'],
    'map' => ['label' => '地図で探す', 'url' => '/map'],
    'ai' => ['label' => 'AIと探す', 'url' => '/chat'],
    'quiz' => ['label' => '知識チェック', 'url' => '/quiz'],
    'mypage' => ['label' => 'マイページ', 'url' => '/mypage'],
];

// 文字サイズの選択肢（C チーム決定事項 2、COM-006・TOP-007）。名前と順番は src/View/FontSizes.php にまとめている。
// 保存した文字サイズ（クッキー）があれば、そのボタンを最初から選択中にして出す（COM-006「状態保持」）。
// 保存と切り替えの JavaScript は E チームが作る。ボタンの目印は data-font-size-option。
$fontSizes = FontSizes::LABELS;
$currentFontSize = FontSizes::current($this->getRequest());

$loginUrl = '/login';
$identity = $this->getRequest()->getAttribute('identity');
$isLoggedIn = $identity !== null;
$nickname = '';

if ($isLoggedIn && isset($identity['nickname'])) {
    $nickname = (string)$identity['nickname'];
}
?>

<a class="skip-link" href="#main-content">本文へ移動</a>

<header class="site-header">
    <button
        type="button"
        class="site-header__menu-button"
        aria-haspopup="dialog"
        aria-controls="site-menu"
        aria-expanded="false"
        data-menu-open
    >
        <span class="site-header__menu-icon" aria-hidden="true"></span>
        <span class="site-header__menu-label">メニュー</span>
    </button>

    <div class="site-header__brand">
        <a
            class="site-header__logo"
            href="<?= $this->Url->build('/') ?>"
            aria-label="イヌノコト トップページへ"
        >イヌノコト</a>
        <p class="site-header__tagline">人にも、犬にも、やさしい場所。</p>
    </div>

    <nav class="site-header__nav" aria-label="メインメニュー">
        <ul class="site-header__nav-list">
            <?php foreach ($navItems as $key => $item) : ?>
                <li class="site-header__nav-item">
                    <a
                        class="site-header__nav-link"
                        href="<?= $this->Url->build($item['url']) ?>"
                        <?= $navCurrent === $key ? 'aria-current="page"' : '' ?>
                    ><?= h($item['label']) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <div class="site-header__tools">
        <div class="font-size-switch" role="group" aria-label="文字サイズ">
            <span class="font-size-switch__label" aria-hidden="true">文字</span>
            <?php foreach ($fontSizes as $value => $label) : ?>
                <button
                    type="button"
                    class="font-size-switch__button"
                    data-font-size-option="<?= h($value) ?>"
                    aria-pressed="<?= $value === $currentFontSize ? 'true' : 'false' ?>"
                ><?= h($label) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="site-header__account">
            <?php if ($isLoggedIn) : ?>
                <a
                    class="site-header__account-link"
                    href="<?= $this->Url->build($navItems['mypage']['url']) ?>"
                >
                    <?php if ($nickname !== '') : ?>
                        <span class="site-header__account-name"><?= h($nickname) ?></span> さんのマイページ
                    <?php else : ?>
                        マイページ
                    <?php endif; ?>
                </a>
            <?php else : ?>
                <a
                    class="site-header__login-link"
                    href="<?= $this->Url->build($loginUrl) ?>"
                >ログイン</a>
            <?php endif; ?>
        </div>
    </div>

    <dialog class="site-menu" id="site-menu" aria-label="メニュー">
        <div class="site-menu__inner">
            <form method="dialog" class="site-menu__close-form">
                <button type="submit" class="site-menu__close" data-menu-close>
                    閉じる
                </button>
            </form>

            <nav class="site-menu__nav" aria-label="メニューの中のメインメニュー">
                <ul class="site-menu__nav-list">
                    <?php foreach ($navItems as $key => $item) : ?>
                        <li class="site-menu__nav-item">
                            <a
                                class="site-menu__nav-link"
                                href="<?= $this->Url->build($item['url']) ?>"
                                <?= $navCurrent === $key ? 'aria-current="page"' : '' ?>
                            ><?= h($item['label']) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="font-size-switch" role="group" aria-label="文字サイズ">
                <span class="font-size-switch__label" aria-hidden="true">文字</span>
                <?php foreach ($fontSizes as $value => $label) : ?>
                    <button
                        type="button"
                        class="font-size-switch__button"
                        data-font-size-option="<?= h($value) ?>"
                        aria-pressed="<?= $value === $currentFontSize ? 'true' : 'false' ?>"
                    ><?= h($label) ?></button>
                <?php endforeach; ?>
            </div>

            <div class="site-menu__account">
                <?php if ($isLoggedIn) : ?>
                    <a
                        class="site-menu__account-link"
                        href="<?= $this->Url->build($navItems['mypage']['url']) ?>"
                    >
                        <?php if ($nickname !== '') : ?>
                            <span class="site-menu__account-name"><?= h($nickname) ?></span> さんのマイページ
                        <?php else : ?>
                            マイページ
                        <?php endif; ?>
                    </a>
                <?php else : ?>
                    <a
                        class="site-menu__login-link"
                        href="<?= $this->Url->build($loginUrl) ?>"
                    >ログイン</a>
                <?php endif; ?>
            </div>
        </div>
    </dialog>
</header>
