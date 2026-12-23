<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * 共通の部品の確認ページ（templates/Pages/component_preview.php）を表示するための、お試し用の Controller。
 * http://localhost:8765/preview で開く。
 *
 * 【担当】D チーム
 * 【くわしく】docs/FILES.md
 */
namespace App\Controller;

use Cake\Http\Response;

class PreviewController extends AppController
{
    /**
     * @return \Cake\Http\Response
     */
    public function index(): Response
    {
        // 先頭の「/」は、templates/Preview/ ではなく templates/ から画面を探すという意味。
        return $this->render('/Pages/component_preview');
    }
}
