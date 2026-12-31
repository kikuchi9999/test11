<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Http\ServerRequest;
/**
 * Kaiins Controller
 *
 * @property \App\Model\Table\KaiinsTable $Kaiins
 */
class KaiinsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {        
        if ($this->request->is(['get'])) {
            $request = $this->request->getQuery();
            $search=array(
                "taikai_flg" => "0",
                //"nyuukaikin" => "0",
                //"nennkaihi" => "0",
                "keywords" => ""
            );
        }else{
            $request = $this->request->getData();
            $search=array(
                "taikai_flg" => $request["taikai_flg"],
                //"nyuukaikin" => $request["nyuukaikin"],
                //"nennkaihi" => $request["nennkaihi"],
                "keywords" => $request["keywords"]
            );
        }
        $condition = array();
        if($search["taikai_flg"]!=2) $condition = array('taikai_flg' => $search["taikai_flg"]);
		if(!empty($request["keywords"])) $condition['concat(kaiin_no,company,company_kana,tantou_miyoji,tantou_namae,tantou_miyoji_kana,tantou_namae_kana,tantou_email,bikou) like '] = "%".$search['keywords']."%";

        $options = array(
            'conditions' => $condition,
            'order' => array(
                'id desc'
            )   
        );
        
        $kenArray = Configure::read("KEN_ARRAY");
        $query = $this->Kaiins->find('all', $options);
        $kaiins = $this->paginate($query);
        // 		$this->paginate = array(
		// 	'conditions' => $condition,
		// 	'order' => array("Kaiin.id"),
		// 	'limit' => 10,
		// );

		//$kaiins = $this->paginate('Kaiins');
        $this->set(compact('kaiins', 'kenArray', 'search'));
    }

    public function index2()
    {
        $query = $this->Kaiins->find();
        $kaiins = $this->paginate($query);

        $this->set(compact('kaiins'));
    }

    /**
     * View method
     *
     * @param string|null $id Kaiin id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $kaiin = $this->Kaiins->get($id, contain: ['MailKekkas']);
        $this->set(compact('kaiin'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $kaiin = $this->Kaiins->newEmptyEntity();
        if ($this->request->is('post')) {
            $kaiin = $this->Kaiins->patchEntity($kaiin, $this->request->getData());
            if ($this->Kaiins->save($kaiin)) {
                $this->Flash->success(__('The kaiin has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The kaiin could not be saved. Please, try again.'));
        }
        $this->set(compact('kaiin'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Kaiin id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $kaiin = $this->Kaiins->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $kaiin = $this->Kaiins->patchEntity($kaiin, $this->request->getData());
            if ($this->Kaiins->save($kaiin)) {
                $this->Flash->success(__('The kaiin has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The kaiin could not be saved. Please, try again.'));
        }
        $array_ken = Configure::read('KEN_ARRAY');
        $array_gyousyu = Configure::read('GYOUSYU_ARRAY');
        $array_chiiki = Configure::read('CHIIKI_ARRAY');

        $this->set(compact('kaiin', 'array_ken', 'array_gyousyu', 'array_chiiki'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Kaiin id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $kaiin = $this->Kaiins->get($id);
        if ($this->Kaiins->delete($kaiin)) {
            $this->Flash->success(__('The kaiin has been deleted.'));
        } else {
            $this->Flash->error(__('The kaiin could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    
    public function login()
    {
        $result = $this->Authentication->getResult();
        if ($result->isValid()) {
            // If the user checked "Remember Me"
            if ($this->request->getData('remember_me')) {
                $this->Authentication->getAuthenticationService()
                    ->getAuthenticator('Authentication.Cookie')
                    ->write($this->request, $this->response, $result->getData());
            }
            return $this->redirect(['action' => 'index']);
        }
    }
/*
  function login()
  {
    $this->layout = 'login';
		
      // ページタイトルの設定
      $this->pageTitle = '会員制画像ダウンロードシステム」';
      // データが送られてきたら
      if (!empty($this->data)) {
          // パスワードを暗号化
          //$this->data['kaiins']['password'] = md5($this->data['kaiins']['password']);
          $this->data['kaiins']['password'] = $this->data['Kaiin']['password'];
          // 入力された[id]と[pwd]がデータベースにある場合のみ[$user_data]に値が入る
					$user_data = $this->Kaiin->findByKaiinNoAndPassword($this->data['Kaiin']['kaiin_no'], $this->data['Kaiin']['password']);
          // [$user_data]が空じゃなければ
          if (!empty($user_data)) {

                if (empty($this->data['Kaiin']['remember_me'])) {
                   //パスポート不要なので削除
                    $this->__passportDelete($user_data);
                } else {
                    //パスポート発行する
                    $this->__passportWrite($user_data);
                }

              // 値をセッションに格納
              $this->Session->write('auth', $user_data['Kaiin']);

              // リダイレクトする
              $referer = $this->Session->check('target_url');
              if($referer){
                  $redirect = $this->Session->read('target_url');
                  $this->Session->delete('target_url');
                  $this->redirect('/'.$redirect);
              }else{
                  $this->redirect('../member/');
              }
              exit;
          } else { // [$user_data]が空ならログイン画面へ
              // エラーメッセージをビューに渡す
              $this->set('login_error', 'ログインできませんでした・・・');
              // ログイン画面の呼出
              $this->render('login');
          }
      }else{
 
              //postでは無い場合。
            $cookiePassport=$this->Cookie->Read('User');
            if($cookiePassport){
            //クッキーに記録したパスポートでログインしてみる
                $deadline = date('Y-m-d H:i:s', strtotime("-".$this->expires));
             //  比較演算子はキー側に（1.2betaからRCで仕様変更）
                $options=array('conditions'=>array('Passport.passport'=>$cookiePassport['passport'],'Passport.updated >'=>" $deadline"));
                $passport = $this->Passport->find("first",$options);
                if($passport && !empty($passport['Kaiin']['id'])){
                    //該当するパスポートが見つかった
                    // 値をセッションに格納
                    $this->Session->write('auth', $passport['Kaiin']);
                        //ログインできたので、クッキーを更新してリダイレクトする
                        $this->__passportWrite($passport);
                  // リダイレクトする
                  $referer = $this->Session->check('target_url');
                  if($referer){
                      $redirect = $this->Session->read('target_url');
                      $this->Session->delete('target_url');
                      $this->redirect('/'.$redirect);
                  }else{
                      $this->redirect('../member/');
                  }
                }else{                           
					$this->render('login');
                }
            }
      
      
      }
  }
*/
  /*
   * ログアウト処理
   */
public function logout()
{
    $result = $this->Authentication->getResult();
    
    // ログイン状態であればログアウト処理を実行
    if ($result && $result->isValid()) {
        $this->Authentication->logout();
        $this->Flash->success('ログアウトしました。');
    }

    return $this->redirect(['controller' => 'Kaiins', 'action' => 'login']);
}

}
