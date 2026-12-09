<?php
    declare(strict_types=1);

    namespace App\Controller;

    use Cake\Http\Response;

class ChatController extends AppController
{
    /**
     * @return \Cake\Http\Response
     */
    public function index(): Response
    {
        return $this->render('/Pages/chat');
    }
}
