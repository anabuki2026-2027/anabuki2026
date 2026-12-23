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
        $facility = $this->request->getQuery('facility', '');
        $category = $this->request->getQuery('category', '');
        $dogSize = $this->request->getQuery('dogSize', '');

        $query = $this->fetchTable('Search')->find();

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
