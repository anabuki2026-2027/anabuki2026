<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

class SearchController extends AppController
{
    /**
     * @return \Cake\Http\Response
     */
    public function index(): Response
    {
        return $this->render('/Pages/search'); // 仮なのでまだ表示されない
    }

    /**
     * @return void
     */
    public function search(): void
    {
        // 'getQuery()'でURLのクエリパラメータを取得する
        $view = $this->request->getQuery('view', ''); // 表示方法の指定
        $facility = $this->request->getQuery('facility', '');
        $category = $this->request->getQuery('category', '');
        $dogSize = $this->request->getQuery('dogSize', '');

        $query = $this->fetchTable('Search')->find();

        if ($view !== '' && ($facility === '' || $category === '' || $dogSize === '')) {
            // 表示方法が指定されていて、かつ他の条件が空の場合の処理
            // '/search?view=map' のように表示方法が指定されている場合の処理
            $query->where(['view' => $view]);
        }

        if ($facility !== '') {
            $query->where(['facility' => $facility]);
        }

        if ($category !== '') {
            $query->where(['category' => $category]);
        }

        if ($dogSize !== '') {
            $query->where(['dogSize' => $dogSize]);
        }

        $results = $this->paginate($query);
        $this->set(compact('results'));
    }
}
