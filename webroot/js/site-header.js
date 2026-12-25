/*
 * 【このファイルは？】
 * スマートフォン用メニューを開閉し、文字サイズの選択を保存する。
 *
 * 【担当】C・E チーム
 * 【くわしく】docs/FILES.md
 */
(() => {
    const opener = document.querySelector('[data-menu-open]');
    const menu = document.getElementById('site-menu');
    if (opener && menu) {
        opener.addEventListener('click', () => {
            menu.showModal();
            opener.setAttribute('aria-expanded', 'true');
        });
        menu.addEventListener('close', () => opener.setAttribute('aria-expanded', 'false'));
        window.matchMedia('(min-width: 1200px)').addEventListener('change', (event) => {
            if (event.matches && menu.open) {
                menu.close();
            }
        });
    }

    const buttons = document.querySelectorAll('[data-font-size-option]');
    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const size = button.dataset.fontSizeOption;
            document.documentElement.dataset.fontSize = size;
            buttons.forEach((option) => {
                option.setAttribute('aria-pressed', String(option.dataset.fontSizeOption === size));
            });
            // src/View/FontSizes.php が次のページ表示時に読み取る。
            document.cookie = `font_size=${encodeURIComponent(size)}; Path=/; Max-Age=31536000; SameSite=Lax`;
        });
    });
})();
