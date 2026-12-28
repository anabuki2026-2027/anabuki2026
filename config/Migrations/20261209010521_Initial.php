<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class Initial extends BaseMigration
{
    /**
     * Up Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/guides/writing-migrations/migration-methods.html#the-up-method
     *
     * @return void
     */
    public function up(): void
    {
        // SQLite では biginteger の autoIncrement が PRIMARY KEY にならないため integer を使う
        $isSqlite = $this->getAdapter()->getConnection()->getDriver() instanceof \Cake\Database\Driver\Sqlite;

        $this->table('ai_conversations', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => 'AI会話ヘッダー', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'biginteger', [
                'comment' => '会員ID (ゲストNULL)',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('session_key', 'string', [
                'comment' => 'セッション識別キー',
                'default' => null,
                'limit' => 64,
                'null' => true,
            ])
            ->addColumn('title', 'string', [
                'comment' => '会話タイトル',
                'default' => null,
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('session_key')
                    ->setName('idx_ai_conversations_ac_session')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_ai_conversations_ac_user')
            )
            ->create();

        $this->table('ai_messages', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => 'AI発言履歴', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('ai_conversation_id', 'biginteger', [
                'comment' => '会話ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('sender_type', 'string', [
                'comment' => 'user, assistant, system',
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('message_text', 'text', [
                'comment' => '発言文',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('extracted_params', 'json', [
                'comment' => '抽出条件パラメータ',
                'default' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'ai_conversation_id',
                        'created',
                    ])
                    ->setName('idx_ai_messages_am_conv_created')
            )
            ->create();

        $this->table('ai_usage_logs', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => 'AI利用・トークン監査ログ', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('ai_conversation_id', 'biginteger', [
                'comment' => '会話ID',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('model_name', 'string', [
                'comment' => '利用モデル名',
                'default' => null,
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('prompt_tokens', 'integer', [
                'comment' => 'プロンプトトークン数',
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('completion_tokens', 'integer', [
                'comment' => '応答トークン数',
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('response_time_ms', 'integer', [
                'comment' => '応答時間 (ミリ秒)',
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('status_code', 'smallinteger', [
                'comment' => 'HTTPステータスコード',
                'default' => '200',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('created')
                    ->setName('idx_ai_usage_logs_aul_created')
            )
            ->addIndex(
                $this->index('ai_conversation_id')
                    ->setName('idx_ai_usage_logs_aul_ac')
            )
            ->create();

        $this->table('announcements', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => 'お知らせ管理', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('title', 'string', [
                'comment' => 'タイトル',
                'default' => null,
                'limit' => 200,
                'null' => false,
            ])
            ->addColumn('content', 'text', [
                'comment' => '本文',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('target_audience', 'string', [
                'comment' => '掲載先区分 (all, general, expert, facility_manager)',
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('publish_start', 'datetime', [
                'comment' => '掲載開始日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('publish_end', 'datetime', [
                'comment' => '掲載終了日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('is_important', 'boolean', [
                'comment' => '重要フラグ',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('status', 'string', [
                'comment' => 'draft, scheduled, published, private, archived',
                'default' => 'draft',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('created_by_user_id', 'biginteger', [
                'comment' => '作成者ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'status',
                        'publish_start',
                        'publish_end',
                    ])
                    ->setName('idx_announcements_anc_status_period')
            )
            ->addIndex(
                $this->index('created_by_user_id')
                    ->setName('idx_announcements_anc_user')
            )
            ->create();

        $this->table('audit_logs', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '運営変更履歴・監査ログ', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'biginteger', [
                'comment' => '操作運営者ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('target_table', 'string', [
                'comment' => '対象テーブル名',
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('target_id', 'biginteger', [
                'comment' => '対象ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('action_type', 'string', [
                'comment' => '操作種別 (create, update, delete, status_change 等)',
                'default' => null,
                'limit' => 30,
                'null' => false,
            ])
            ->addColumn('reason', 'text', [
                'comment' => '変更理由',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('before_values', 'json', [
                'comment' => '変更前の値',
                'default' => null,
                'null' => true,
            ])
            ->addColumn('after_values', 'json', [
                'comment' => '変更後の値',
                'default' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'target_table',
                        'target_id',
                    ])
                    ->setName('idx_audit_logs_al_target')
            )
            ->addIndex(
                $this->index('created')
                    ->setName('idx_audit_logs_al_created')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_audit_logs_al_user')
            )
            ->create();

        $this->table('condition_tags', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '条件タグマスタ', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('code', 'string', [
                'comment' => 'タグコード',
                'default' => null,
                'limit' => 40,
                'null' => false,
            ])
            ->addColumn('name', 'string', [
                'comment' => '表示名',
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('category', 'string', [
                'comment' => '区分 (area, equipment, rule)',
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('display_order', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('is_active', 'boolean', [
                'default' => true,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('code')
                    ->setName('idx_condition_tags_code')
                    ->setType('unique')
            )
            ->create();

        $this->table('dog_breeds', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '犬種マスタ', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('name', 'string', [
                'comment' => '犬種名',
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('display_order', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('is_active', 'boolean', [
                'default' => true,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('name')
                    ->setName('uq_dog_breeds_name')
                    ->setType('unique')
            )
            ->create();

        $this->table('dog_profiles', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '愛犬プロフィール', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'biginteger', [
                'comment' => '会員ID (1会員1件)',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('dog_name', 'string', [
                'comment' => '愛犬名',
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('dog_breed_id', 'integer', [
                'comment' => '犬種ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('dog_size_id', 'integer', [
                'comment' => '犬サイズID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('image_path', 'string', [
                'comment' => '画像パス',
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_dog_profiles_user_id')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('dog_breed_id')
                    ->setName('idx_dog_profiles_dp_breed')
            )
            ->addIndex(
                $this->index('dog_size_id')
                    ->setName('idx_dog_profiles_dp_size')
            )
            ->create();

        $this->table('dog_sizes', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '犬サイズマスタ', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('size_code', 'string', [
                'comment' => 'SMALL, MEDIUM, LARGE',
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('name', 'string', [
                'comment' => '小型犬, 中型犬, 大型犬',
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('display_order', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('size_code')
                    ->setName('idx_dog_sizes_size_code')
                    ->setType('unique')
            )
            ->create();

        $this->table('email_verification_tokens', [
            'engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '仮登録・メール確認トークン',
            'id' => false,
            'primary_key' => ['id'],
        ])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'biginteger', [
                'comment' => '会員ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('token_hash', 'char', [
                'comment' => 'トークンハッシュ (SHA-256)',
                'default' => null,
                'limit' => 64,
                'null' => false,
            ])
            ->addColumn('expires', 'datetime', [
                'comment' => '有効期限',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('verified', 'datetime', [
                'comment' => '確認日時 (NULL=未使用)',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('token_hash')
                    ->setName('uq_email_verification_tokens_token_hash')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_email_verification_tokens_evt_user_id')
            )
            ->create();

        $this->table('expert_application_documents', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '資格証明添付書類', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('expert_application_id', 'biginteger', [
                'comment' => '申請ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('file_path', 'string', [
                'comment' => 'ファイルパス',
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('file_type', 'string', [
                'comment' => 'MIMEタイプ',
                'default' => null,
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('file_name', 'string', [
                'comment' => '元ファイル名',
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('display_order', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('expert_application_id')
                    ->setName('idx_expert_application_documents_ead_app')
            )
            ->create();

        $this->table('expert_applications', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '専門家資格申請', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'biginteger', [
                'comment' => '申請ユーザーID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('qualification_id', 'integer', [
                'comment' => '資格ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('certificate_number', 'string', [
                'comment' => '認定番号',
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('expires_on', 'date', [
                'comment' => '資格有効期限 (無期限はNULL)',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('status', 'string', [
                'comment' => 'pending, approved, remanded, rejected, expired, revoked',
                'default' => 'pending',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('rejection_reason', 'text', [
                'comment' => '却下・差戻し理由',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('reviewer_user_id', 'biginteger', [
                'comment' => '審査運営者ID',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('reviewed', 'datetime', [
                'comment' => '審査日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'qualification_id',
                        'certificate_number',
                    ])
                    ->setName('idx_expert_applications_ea_qual_cert')
            )
            ->addIndex(
                $this->index('status')
                    ->setName('idx_expert_applications_ea_status')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_expert_applications_ea_user')
            )
            ->addIndex(
                $this->index('reviewer_user_id')
                    ->setName('idx_expert_applications_ea_reviewer')
            )
            ->create();

        $this->table('expert_evaluations', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '専門家評価', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('facility_id', 'biginteger', [
                'comment' => '施設ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'biginteger', [
                'comment' => '専門家ユーザーID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('rating_safety', 'decimal', [
                'comment' => '安全性',
                'default' => null,
                'null' => false,
                'precision' => 2,
                'scale' => 1,
            ])
            ->addColumn('rating_comfort', 'decimal', [
                'comment' => '快適性',
                'default' => null,
                'null' => false,
                'precision' => 2,
                'scale' => 1,
            ])
            ->addColumn('rating_cleanliness', 'decimal', [
                'comment' => '清潔さ',
                'default' => null,
                'null' => false,
                'precision' => 2,
                'scale' => 1,
            ])
            ->addColumn('rating_equipment', 'decimal', [
                'comment' => '設備',
                'default' => null,
                'null' => false,
                'precision' => 2,
                'scale' => 1,
            ])
            ->addColumn('rating_service', 'decimal', [
                'comment' => '対応',
                'default' => null,
                'null' => false,
                'precision' => 2,
                'scale' => 1,
            ])
            ->addColumn('comment', 'text', [
                'comment' => '専門家コメント',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('certification_snapshot', 'string', [
                'comment' => '評価時点の資格名スナップショット',
                'default' => null,
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('status', 'string', [
                'comment' => 'published, under_review, private, deleted',
                'default' => 'published',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'facility_id',
                        'status',
                    ])
                    ->setName('idx_expert_evaluations_ee_fac_status')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_expert_evaluations_ee_user')
            )
            ->create();

        $this->table('facilities', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '施設基本情報', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('facility_code', 'string', [
                'comment' => '公開用施設コード',
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('facility_name', 'string', [
                'comment' => '施設名 (40文字以内)',
                'default' => null,
                'limit' => 40,
                'null' => false,
            ])
            ->addColumn('facility_category_id', 'integer', [
                'comment' => 'カテゴリID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('description', 'string', [
                'comment' => '施設紹介文 (300文字以内)',
                'default' => null,
                'limit' => 300,
                'null' => false,
            ])
            ->addColumn('phone_number', 'string', [
                'comment' => '電話番号',
                'default' => null,
                'limit' => 20,
                'null' => true,
            ])
            ->addColumn('budget', 'string', [
                'comment' => '予算目安',
                'default' => null,
                'limit' => 40,
                'null' => true,
            ])
            ->addColumn('is_all_year_open', 'boolean', [
                'comment' => '年中無休フラグ',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('status', 'string', [
                'comment' => 'draft, published, closed, private',
                'default' => 'draft',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('reopen_date', 'date', [
                'comment' => '再開予定日',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('facility_code')
                    ->setName('idx_facilities_facility_code')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index([
                        'status',
                        'facility_category_id',
                    ])
                    ->setName('idx_facilities_fac_status_cat')
            )
            ->addIndex(
                $this->index('facility_category_id')
                    ->setName('idx_facilities_fac_cat')
            )
            ->create();

        $this->table('facility_accessibilities', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '施設バリアフリー情報', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('facility_id', 'biginteger', [
                'comment' => '施設ID (1対1)',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('wheelchair_toilet', 'string', [
                'comment' => 'yes, no, unconfirmed',
                'default' => 'unconfirmed',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('elevator', 'string', [
                'comment' => 'yes, no, unconfirmed',
                'default' => 'unconfirmed',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('assistance_dog_info', 'string', [
                'comment' => 'yes, no, unconfirmed',
                'default' => 'unconfirmed',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('confirmed_date', 'date', [
                'comment' => '確認日',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('confirmed_by_user_id', 'biginteger', [
                'comment' => '確認運営者ID',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('facility_id')
                    ->setName('uq_facility_accessibilities_facility_id')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('confirmed_by_user_id')
                    ->setName('idx_facility_accessibilities_fa_confirmed_by_user_id')
            )
            ->create();

        $this->table('facility_categories', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '施設カテゴリマスタ', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('name', 'string', [
                'comment' => 'カテゴリ名',
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('display_order', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('name')
                    ->setName('uq_facility_categories_name')
                    ->setType('unique')
            )
            ->create();

        $this->table('facility_condition_tags', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '施設条件タグ中間テーブル', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('facility_id', 'biginteger', [
                'comment' => '施設ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('condition_tag_id', 'integer', [
                'comment' => '条件タグID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'facility_id',
                        'condition_tag_id',
                    ])
                    ->setName('idx_facility_condition_tags_uk_fct')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('condition_tag_id')
                    ->setName('idx_facility_condition_tags_fct_tag')
            )
            ->create();

        $this->table('facility_dog_sizes', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '施設対応犬サイズ中間テーブル', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('facility_id', 'biginteger', [
                'comment' => '施設ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('dog_size_id', 'integer', [
                'comment' => '犬サイズID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('is_allowed', 'boolean', [
                'comment' => '受入可否',
                'default' => true,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('notes', 'string', [
                'comment' => '注意事項 (体重制限など)',
                'default' => null,
                'limit' => 200,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'facility_id',
                        'dog_size_id',
                    ])
                    ->setName('idx_facility_dog_sizes_uk_fac_dog_size')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index([
                        'dog_size_id',
                        'is_allowed',
                    ])
                    ->setName('idx_facility_dog_sizes_fds_size_allowed')
            )
            ->create();

        $this->table('facility_locations', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '施設位置情報・アクセス', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('facility_id', 'biginteger', [
                'comment' => '施設ID (1対1)',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('region_id', 'integer', [
                'comment' => '地域ID (市区町村レベル)',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('prefecture', 'string', [
                'comment' => '都道府県 (表示用)',
                'default' => null,
                'limit' => 10,
                'null' => false,
            ])
            ->addColumn('city', 'string', [
                'comment' => '市区町村 (表示用)',
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('address_detail', 'string', [
                'comment' => '番地・建物名',
                'default' => null,
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('station_name', 'string', [
                'comment' => '最寄り駅',
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('walk_minutes', 'smallinteger', [
                'comment' => '徒歩分数',
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => false,
            ])
            ->addColumn('access_text', 'string', [
                'comment' => '交通アクセス詳細',
                'default' => null,
                'limit' => 200,
                'null' => true,
            ])
            ->addColumn('latitude', 'decimal', [
                'comment' => '緯度',
                'default' => null,
                'null' => true,
                'precision' => 10,
                'scale' => 8,
            ])
            ->addColumn('longitude', 'decimal', [
                'comment' => '経度',
                'default' => null,
                'null' => true,
                'precision' => 11,
                'scale' => 8,
            ])
            ->addColumn('is_coordinates_missing', 'boolean', [
                'comment' => '座標欠損フラグ',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('facility_id')
                    ->setName('idx_facility_locations_facility_id')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index([
                        'prefecture',
                        'city',
                    ])
                    ->setName('idx_facility_locations_fl_pref_city')
            )
            ->addIndex(
                $this->index([
                        'latitude',
                        'longitude',
                    ])
                    ->setName('idx_facility_locations_fl_latlng')
            )
            ->addIndex(
                $this->index('region_id')
                    ->setName('idx_facility_locations_fl_region')
            )
            ->create();

        $this->table('facility_managers', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '施設管理者紐付け', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('facility_id', 'biginteger', [
                'comment' => '施設ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'biginteger', [
                'comment' => '施設管理者ユーザーID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('role_scope', 'string', [
                'comment' => 'manager 等',
                'default' => 'manager',
                'limit' => 30,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'facility_id',
                        'user_id',
                    ])
                    ->setName('idx_facility_managers_uk_fac_manager')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_facility_managers_fm_user')
            )
            ->create();

        $this->table('facility_opening_hours', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '施設営業時間 (通常)', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('facility_id', 'biginteger', [
                'comment' => '施設ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('day_of_week', 'tinyinteger', [
                'comment' => '0(日)〜6(土), 7(祝日)',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('open_time', 'time', [
                'comment' => '開店時刻',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('close_time', 'time', [
                'comment' => '閉店時刻 (日跨ぎは open_time より小さい値)',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('is_closed', 'boolean', [
                'comment' => '定休日フラグ',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('is_unconfirmed', 'boolean', [
                'comment' => '未確認フラグ',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'facility_id',
                        'day_of_week',
                    ])
                    ->setName('idx_facility_opening_hours_foh_fac_dow')
            )
            ->create();

        $this->table('facility_pet_conditions', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '施設同伴条件', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('facility_id', 'biginteger', [
                'comment' => '施設ID (1対1)',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('available_area', 'string', [
                'comment' => '店内 / テラス / 個室',
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('lead_rule', 'string', [
                'comment' => 'リード着用ルール',
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('facility_rules', 'string', [
                'comment' => '店舗ルール (300文字以内)',
                'default' => null,
                'limit' => 300,
                'null' => true,
            ])
            ->addColumn('notes', 'string', [
                'comment' => '注意事項 (300文字以内)',
                'default' => null,
                'limit' => 300,
                'null' => true,
            ])
            ->addColumn('status', 'string', [
                'comment' => 'supported, unsupported, conditional, unconfirmed',
                'default' => 'unconfirmed',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('last_confirmed', 'datetime', [
                'comment' => '最終確認日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('facility_id')
                    ->setName('uq_facility_pet_conditions_facility_id')
                    ->setType('unique')
            )
            ->create();

        $this->table('facility_photos', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '施設写真', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('facility_id', 'biginteger', [
                'comment' => '施設ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('image_path', 'string', [
                'comment' => '画像パス',
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('is_main', 'boolean', [
                'comment' => '代表画像フラグ',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('display_order', 'integer', [
                'comment' => '表示順',
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('rights_confirmed', 'boolean', [
                'comment' => '掲載権限確認フラグ',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'facility_id',
                        'display_order',
                    ])
                    ->setName('idx_facility_photos_fp_fac_order')
            )
            ->create();

        $this->table('facility_special_hours', [
            'engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '日付指定臨時営業時間・特別休業日',
            'id' => false,
            'primary_key' => ['id'],
        ])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('facility_id', 'biginteger', [
                'comment' => '施設ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('target_date', 'date', [
                'comment' => '対象日付',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('open_time', 'time', [
                'comment' => '特別開店時刻',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('close_time', 'time', [
                'comment' => '特別閉店時刻',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('is_closed', 'boolean', [
                'comment' => '臨時休業フラグ',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('note', 'string', [
                'comment' => '補足理由 (年末年始等)',
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'facility_id',
                        'target_date',
                    ])
                    ->setName('idx_facility_special_hours_fsh_fac_date')
            )
            ->create();

        $this->table('favorites', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => 'お気に入り', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'biginteger', [
                'comment' => '会員ID',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('visitor_key', 'string', [
                'comment' => 'ゲストCookieキー',
                'default' => null,
                'limit' => 64,
                'null' => true,
            ])
            ->addColumn('facility_id', 'biginteger', [
                'comment' => '施設ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'user_id',
                        'facility_id',
                    ])
                    ->setName('idx_favorites_uk_fav_user_fac')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index([
                        'visitor_key',
                        'facility_id',
                    ])
                    ->setName('idx_favorites_uk_fav_visitor_fac')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('facility_id')
                    ->setName('idx_favorites_fav_fac')
            )
            ->create();

        $this->table('login_audit_logs', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => 'ログイン監査ログ', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'biginteger', [
                'comment' => '会員ID',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('attempted_email', 'string', [
                'comment' => '試行メールアドレス',
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('ip_address', 'string', [
                'comment' => 'IPアドレス (IPv6対応)',
                'default' => null,
                'limit' => 45,
                'null' => false,
            ])
            ->addColumn('status', 'string', [
                'comment' => 'success, failed, suspended',
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'attempted_email',
                        'created',
                    ])
                    ->setName('idx_login_audit_logs_lal_email_created')
            )
            ->addIndex(
                $this->index([
                        'ip_address',
                        'created',
                    ])
                    ->setName('idx_login_audit_logs_lal_ip_created')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_login_audit_logs_lal_user')
            )
            ->create();

        $this->table('password_reset_tokens', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => 'パスワード再設定トークン', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'biginteger', [
                'comment' => '会員ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('token_hash', 'char', [
                'comment' => 'トークンハッシュ (SHA-256)',
                'default' => null,
                'limit' => 64,
                'null' => false,
            ])
            ->addColumn('expires', 'datetime', [
                'comment' => '有効期限',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('used', 'datetime', [
                'comment' => '使用日時 (NULL=未使用)',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('token_hash')
                    ->setName('uq_password_reset_tokens_token_hash')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_password_reset_tokens_prt_user_id')
            )
            ->create();

        $this->table('qualifications', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '資格マスタ', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('name', 'string', [
                'comment' => '資格名',
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('grade', 'string', [
                'comment' => '級・区分',
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('display_order', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('is_active', 'boolean', [
                'default' => true,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('quiz_answers', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => 'クイズ個別回答履歴', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('quiz_attempt_id', 'biginteger', [
                'comment' => '挑戦記録ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('quiz_question_id', 'biginteger', [
                'comment' => '設問ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('selected_option_id', 'biginteger', [
                'comment' => '選択した選択肢ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('is_correct', 'boolean', [
                'comment' => '正誤フラグ',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'quiz_attempt_id',
                        'quiz_question_id',
                    ])
                    ->setName('idx_quiz_answers_uk_qans_attempt_q')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('quiz_question_id')
                    ->setName('idx_quiz_answers_qans_qq')
            )
            ->addIndex(
                $this->index('selected_option_id')
                    ->setName('idx_quiz_answers_qans_qo')
            )
            ->create();

        $this->table('quiz_attempts', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => 'クイズ挑戦記録', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'biginteger', [
                'comment' => '会員ID (ゲストの場合NULL)',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('visitor_key', 'string', [
                'comment' => 'ゲスト識別キー',
                'default' => null,
                'limit' => 64,
                'null' => true,
            ])
            ->addColumn('score', 'integer', [
                'comment' => '獲得スコア',
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('total_questions', 'integer', [
                'comment' => '全問題数',
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('completed_at', 'datetime', [
                'comment' => '受検完了日時',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('visitor_key')
                    ->setName('idx_quiz_attempts_qa_visitor')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_quiz_attempts_qa_user')
            )
            ->create();

        $this->table('quiz_options', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => 'わんこ知識チェック選択肢', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('quiz_question_id', 'biginteger', [
                'comment' => '設問ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('option_text', 'string', [
                'comment' => '選択肢テキスト',
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('is_correct', 'boolean', [
                'comment' => '正解フラグ',
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('display_order', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('quiz_question_id')
                    ->setName('idx_quiz_options_qo_qq')
            )
            ->create();

        $this->table('quiz_questions', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => 'わんこ知識チェック問題', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('question_text', 'text', [
                'comment' => '設問文章',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('explanation', 'text', [
                'comment' => '解説',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('display_order', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('status', 'string', [
                'comment' => 'draft, published, private',
                'default' => 'published',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('regions', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '地域・エリアマスタ', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('parent_id', 'integer', [
                'comment' => '親地域ID (市区町村→都道府県)',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('name', 'string', [
                'comment' => '地域名',
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('region_code', 'string', [
                'comment' => '地域コード (JIS)',
                'default' => null,
                'limit' => 20,
                'null' => true,
            ])
            ->addColumn('level', 'tinyinteger', [
                'comment' => '1:都道府県, 2:市区町村',
                'default' => '1',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('display_order', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('region_code')
                    ->setName('idx_regions_region_code')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('parent_id')
                    ->setName('idx_regions_reg_parent')
            )
            ->create();

        $this->table('report_action_histories', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '口コミ通報対応履歴', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('review_report_id', 'biginteger', [
                'comment' => '通報ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'biginteger', [
                'comment' => '対応運営者ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('action_type', 'string', [
                'comment' => 'no_issue, hide_post等',
                'default' => null,
                'limit' => 30,
                'null' => false,
            ])
            ->addColumn('judgment_reason', 'text', [
                'comment' => '判断理由',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('previous_status', 'string', [
                'comment' => '変更前ステータス',
                'default' => null,
                'limit' => 20,
                'null' => true,
            ])
            ->addColumn('new_status', 'string', [
                'comment' => '変更後ステータス',
                'default' => null,
                'limit' => 20,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('review_report_id')
                    ->setName('idx_report_action_histories_rah_rr')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_report_action_histories_rah_user')
            )
            ->create();

        $this->table('review_reports', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '口コミ通報管理', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('review_id', 'biginteger', [
                'comment' => '一般口コミID',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('expert_evaluation_id', 'biginteger', [
                'comment' => '専門家評価ID',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('reporter_identifier', 'string', [
                'comment' => '通報者識別子',
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('reason_type', 'string', [
                'comment' => '通報理由種別',
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('reason_detail', 'text', [
                'comment' => '詳細理由',
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('status', 'string', [
                'comment' => 'unhandled, checking, no_issue, hidden',
                'default' => 'unhandled',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'review_id',
                        'reporter_identifier',
                    ])
                    ->setName('idx_review_reports_uk_rr_rev_rep')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index([
                        'expert_evaluation_id',
                        'reporter_identifier',
                    ])
                    ->setName('idx_review_reports_uk_rr_ee_rep')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index([
                        'status',
                        'created',
                    ])
                    ->setName('idx_review_reports_rr_status')
            )
            ->create();

        $this->table('reviews', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '一般口コミ', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('facility_id', 'biginteger', [
                'comment' => '施設ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'biginteger', [
                'comment' => '投稿者ID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('rating', 'decimal', [
                'comment' => '評価点 (1.0〜5.0)',
                'default' => null,
                'null' => false,
                'precision' => 2,
                'scale' => 1,
            ])
            ->addColumn('comment', 'text', [
                'comment' => '口コミ本文',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('status', 'string', [
                'comment' => 'published, under_review, private, deleted',
                'default' => 'published',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'facility_id',
                        'status',
                        'created',
                    ])
                    ->setName('idx_reviews_rev_fac_status')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_reviews_rev_user')
            )
            ->create();

        $this->table('search_synonyms', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => 'AI相談表記揺れマスタ', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('keyword', 'string', [
                'comment' => '検索キーワード (例: 小型, ちいさい犬)',
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('normalized_code', 'string', [
                'comment' => '正規化コード (例: SMALL)',
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('category_type', 'string', [
                'comment' => 'カテゴリ種別 (dog_size, area, tag 等)',
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'keyword',
                        'category_type',
                    ])
                    ->setName('idx_search_synonyms_uk_ss_keyword_cat')
                    ->setType('unique')
            )
            ->create();

        $this->table('users', ['engine' => 'InnoDB', 'collation' => 'utf8mb4_unicode_ci', 'comment' => '会員・運営統合テーブル', 'id' => false, 'primary_key' => ['id']])
            ->addColumn('id', $isSqlite ? 'integer' : 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('public_user_id', 'uuid', [
                'comment' => '公開用UUID',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('email', 'string', [
                'comment' => 'メールアドレス',
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('password', 'string', [
                'comment' => 'ハッシュ化パスワード',
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('role', 'string', [
                'comment' => 'general, expert, facility_manager, admin',
                'default' => 'general',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('status', 'string', [
                'comment' => 'pending, active, suspended, withdrawn',
                'default' => 'pending',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('terms_agreed_at', 'datetime', [
                'comment' => '規約同意日時',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('terms_version', 'string', [
                'comment' => '同意規約バージョン',
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('public_user_id')
                    ->setName('idx_users_public_user_id')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('email')
                    ->setName('idx_users_email')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index([
                        'role',
                        'status',
                    ])
                    ->setName('idx_users_role_status')
            )
            ->create();

        $this->table('ai_conversations')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('SET_NULL')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_ac_user')
            )
            ->update();

        $this->table('ai_messages')
            ->addForeignKey(
                $this->foreignKey('ai_conversation_id')
                    ->setReferencedTable('ai_conversations')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_am_ac')
            )
            ->update();

        $this->table('ai_usage_logs')
            ->addForeignKey(
                $this->foreignKey('ai_conversation_id')
                    ->setReferencedTable('ai_conversations')
                    ->setReferencedColumns('id')
                    ->setDelete('SET_NULL')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_aul_ac')
            )
            ->update();

        $this->table('announcements')
            ->addForeignKey(
                $this->foreignKey('created_by_user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_anc_user')
            )
            ->update();

        $this->table('audit_logs')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_al_user')
            )
            ->update();

        $this->table('dog_profiles')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_dp_user')
            )
            ->addForeignKey(
                $this->foreignKey('dog_size_id')
                    ->setReferencedTable('dog_sizes')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_dp_size')
            )
            ->addForeignKey(
                $this->foreignKey('dog_breed_id')
                    ->setReferencedTable('dog_breeds')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_dp_breed')
            )
            ->update();

        $this->table('email_verification_tokens')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_evt_user')
            )
            ->update();

        $this->table('expert_application_documents')
            ->addForeignKey(
                $this->foreignKey('expert_application_id')
                    ->setReferencedTable('expert_applications')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_ead_app')
            )
            ->update();

        $this->table('expert_applications')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_ea_user')
            )
            ->addForeignKey(
                $this->foreignKey('reviewer_user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('SET_NULL')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_ea_reviewer')
            )
            ->addForeignKey(
                $this->foreignKey('qualification_id')
                    ->setReferencedTable('qualifications')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_ea_qual')
            )
            ->update();

        $this->table('expert_evaluations')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_ee_user')
            )
            ->addForeignKey(
                $this->foreignKey('facility_id')
                    ->setReferencedTable('facilities')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_ee_fac')
            )
            ->update();

        $this->table('facilities')
            ->addForeignKey(
                $this->foreignKey('facility_category_id')
                    ->setReferencedTable('facility_categories')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fac_cat')
            )
            ->update();

        $this->table('facility_accessibilities')
            ->addForeignKey(
                $this->foreignKey('confirmed_by_user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('SET_NULL')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fa_user')
            )
            ->addForeignKey(
                $this->foreignKey('facility_id')
                    ->setReferencedTable('facilities')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fa_fac')
            )
            ->update();

        $this->table('facility_condition_tags')
            ->addForeignKey(
                $this->foreignKey('condition_tag_id')
                    ->setReferencedTable('condition_tags')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fct_tag')
            )
            ->addForeignKey(
                $this->foreignKey('facility_id')
                    ->setReferencedTable('facilities')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fct_fac')
            )
            ->update();

        $this->table('facility_dog_sizes')
            ->addForeignKey(
                $this->foreignKey('facility_id')
                    ->setReferencedTable('facilities')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fds_fac')
            )
            ->addForeignKey(
                $this->foreignKey('dog_size_id')
                    ->setReferencedTable('dog_sizes')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fds_ds')
            )
            ->update();

        $this->table('facility_locations')
            ->addForeignKey(
                $this->foreignKey('region_id')
                    ->setReferencedTable('regions')
                    ->setReferencedColumns('id')
                    ->setDelete('SET_NULL')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fl_region')
            )
            ->addForeignKey(
                $this->foreignKey('facility_id')
                    ->setReferencedTable('facilities')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fl_fac')
            )
            ->update();

        $this->table('facility_managers')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fm_user')
            )
            ->addForeignKey(
                $this->foreignKey('facility_id')
                    ->setReferencedTable('facilities')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fm_fac')
            )
            ->update();

        $this->table('facility_opening_hours')
            ->addForeignKey(
                $this->foreignKey('facility_id')
                    ->setReferencedTable('facilities')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_foh_fac')
            )
            ->update();

        $this->table('facility_pet_conditions')
            ->addForeignKey(
                $this->foreignKey('facility_id')
                    ->setReferencedTable('facilities')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fpc_fac')
            )
            ->update();

        $this->table('facility_photos')
            ->addForeignKey(
                $this->foreignKey('facility_id')
                    ->setReferencedTable('facilities')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fp_fac')
            )
            ->update();

        $this->table('facility_special_hours')
            ->addForeignKey(
                $this->foreignKey('facility_id')
                    ->setReferencedTable('facilities')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fsh_fac')
            )
            ->update();

        $this->table('favorites')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fav_user')
            )
            ->addForeignKey(
                $this->foreignKey('facility_id')
                    ->setReferencedTable('facilities')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_fav_fac')
            )
            ->update();

        $this->table('login_audit_logs')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('SET_NULL')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_lal_user')
            )
            ->update();

        $this->table('password_reset_tokens')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_prt_user')
            )
            ->update();

        $this->table('quiz_answers')
            ->addForeignKey(
                $this->foreignKey('quiz_question_id')
                    ->setReferencedTable('quiz_questions')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_qans_qq')
            )
            ->addForeignKey(
                $this->foreignKey('selected_option_id')
                    ->setReferencedTable('quiz_options')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_qans_qo')
            )
            ->addForeignKey(
                $this->foreignKey('quiz_attempt_id')
                    ->setReferencedTable('quiz_attempts')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_qans_qa')
            )
            ->update();

        $this->table('quiz_attempts')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('SET_NULL')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_qa_user')
            )
            ->update();

        $this->table('quiz_options')
            ->addForeignKey(
                $this->foreignKey('quiz_question_id')
                    ->setReferencedTable('quiz_questions')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_qo_qq')
            )
            ->update();

        $this->table('regions')
            ->addForeignKey(
                $this->foreignKey('parent_id')
                    ->setReferencedTable('regions')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_reg_parent')
            )
            ->update();

        $this->table('report_action_histories')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_rah_user')
            )
            ->addForeignKey(
                $this->foreignKey('review_report_id')
                    ->setReferencedTable('review_reports')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_rah_rr')
            )
            ->update();

        $this->table('review_reports')
            ->addForeignKey(
                $this->foreignKey('review_id')
                    ->setReferencedTable('reviews')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_rr_rev')
            )
            ->addForeignKey(
                $this->foreignKey('expert_evaluation_id')
                    ->setReferencedTable('expert_evaluations')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_rr_ee')
            )
            ->update();

        $this->table('reviews')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_rev_user')
            )
            ->addForeignKey(
                $this->foreignKey('facility_id')
                    ->setReferencedTable('facilities')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_rev_fac')
            )
            ->update();

        // CHECK 制約（MySQL 8.0.16 以降で有効。SQLite は ALTER TABLE で制約を追加できないためスキップ）
        if (!$this->getAdapter()->getConnection()->getDriver() instanceof \Cake\Database\Driver\Sqlite) {
            $this->execute('ALTER TABLE regions ADD CONSTRAINT chk_reg_level CHECK (level IN (1, 2))');
            $this->execute('ALTER TABLE facility_opening_hours ADD CONSTRAINT chk_foh_dow CHECK (day_of_week BETWEEN 0 AND 7)');
            $this->execute('ALTER TABLE reviews ADD CONSTRAINT chk_rev_rating CHECK (rating BETWEEN 1.0 AND 5.0)');
            $this->execute(
                'ALTER TABLE expert_evaluations ADD CONSTRAINT chk_ee_ratings CHECK ('
                . 'rating_safety BETWEEN 1.0 AND 5.0 AND rating_comfort BETWEEN 1.0 AND 5.0 '
                . 'AND rating_cleanliness BETWEEN 1.0 AND 5.0 AND rating_equipment BETWEEN 1.0 AND 5.0 '
                . 'AND rating_service BETWEEN 1.0 AND 5.0)'
            );
        }
    }

    /**
     * Down Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/guides/writing-migrations/migration-methods.html#the-down-method
     *
     * @return void
     */
    public function down(): void
    {
        $this->table('ai_conversations')
            ->dropForeignKey(
                'user_id'
            )->save();

        $this->table('ai_messages')
            ->dropForeignKey(
                'ai_conversation_id'
            )->save();

        $this->table('ai_usage_logs')
            ->dropForeignKey(
                'ai_conversation_id'
            )->save();

        $this->table('announcements')
            ->dropForeignKey(
                'created_by_user_id'
            )->save();

        $this->table('audit_logs')
            ->dropForeignKey(
                'user_id'
            )->save();

        $this->table('dog_profiles')
            ->dropForeignKey(
                'user_id'
            )
            ->dropForeignKey(
                'dog_size_id'
            )
            ->dropForeignKey(
                'dog_breed_id'
            )->save();

        $this->table('email_verification_tokens')
            ->dropForeignKey(
                'user_id'
            )->save();

        $this->table('expert_application_documents')
            ->dropForeignKey(
                'expert_application_id'
            )->save();

        $this->table('expert_applications')
            ->dropForeignKey(
                'user_id'
            )
            ->dropForeignKey(
                'reviewer_user_id'
            )
            ->dropForeignKey(
                'qualification_id'
            )->save();

        $this->table('expert_evaluations')
            ->dropForeignKey(
                'user_id'
            )
            ->dropForeignKey(
                'facility_id'
            )->save();

        $this->table('facilities')
            ->dropForeignKey(
                'facility_category_id'
            )->save();

        $this->table('facility_accessibilities')
            ->dropForeignKey(
                'confirmed_by_user_id'
            )
            ->dropForeignKey(
                'facility_id'
            )->save();

        $this->table('facility_condition_tags')
            ->dropForeignKey(
                'condition_tag_id'
            )
            ->dropForeignKey(
                'facility_id'
            )->save();

        $this->table('facility_dog_sizes')
            ->dropForeignKey(
                'facility_id'
            )
            ->dropForeignKey(
                'dog_size_id'
            )->save();

        $this->table('facility_locations')
            ->dropForeignKey(
                'region_id'
            )
            ->dropForeignKey(
                'facility_id'
            )->save();

        $this->table('facility_managers')
            ->dropForeignKey(
                'user_id'
            )
            ->dropForeignKey(
                'facility_id'
            )->save();

        $this->table('facility_opening_hours')
            ->dropForeignKey(
                'facility_id'
            )->save();

        $this->table('facility_pet_conditions')
            ->dropForeignKey(
                'facility_id'
            )->save();

        $this->table('facility_photos')
            ->dropForeignKey(
                'facility_id'
            )->save();

        $this->table('facility_special_hours')
            ->dropForeignKey(
                'facility_id'
            )->save();

        $this->table('favorites')
            ->dropForeignKey(
                'user_id'
            )
            ->dropForeignKey(
                'facility_id'
            )->save();

        $this->table('login_audit_logs')
            ->dropForeignKey(
                'user_id'
            )->save();

        $this->table('password_reset_tokens')
            ->dropForeignKey(
                'user_id'
            )->save();

        $this->table('quiz_answers')
            ->dropForeignKey(
                'quiz_question_id'
            )
            ->dropForeignKey(
                'selected_option_id'
            )
            ->dropForeignKey(
                'quiz_attempt_id'
            )->save();

        $this->table('quiz_attempts')
            ->dropForeignKey(
                'user_id'
            )->save();

        $this->table('quiz_options')
            ->dropForeignKey(
                'quiz_question_id'
            )->save();

        $this->table('regions')
            ->dropForeignKey(
                'parent_id'
            )->save();

        $this->table('report_action_histories')
            ->dropForeignKey(
                'user_id'
            )
            ->dropForeignKey(
                'review_report_id'
            )->save();

        $this->table('review_reports')
            ->dropForeignKey(
                'review_id'
            )
            ->dropForeignKey(
                'expert_evaluation_id'
            )->save();

        $this->table('reviews')
            ->dropForeignKey(
                'user_id'
            )
            ->dropForeignKey(
                'facility_id'
            )->save();

        $this->table('ai_conversations')->drop()->save();
        $this->table('ai_messages')->drop()->save();
        $this->table('ai_usage_logs')->drop()->save();
        $this->table('announcements')->drop()->save();
        $this->table('audit_logs')->drop()->save();
        $this->table('condition_tags')->drop()->save();
        $this->table('dog_breeds')->drop()->save();
        $this->table('dog_profiles')->drop()->save();
        $this->table('dog_sizes')->drop()->save();
        $this->table('email_verification_tokens')->drop()->save();
        $this->table('expert_application_documents')->drop()->save();
        $this->table('expert_applications')->drop()->save();
        $this->table('expert_evaluations')->drop()->save();
        $this->table('facilities')->drop()->save();
        $this->table('facility_accessibilities')->drop()->save();
        $this->table('facility_categories')->drop()->save();
        $this->table('facility_condition_tags')->drop()->save();
        $this->table('facility_dog_sizes')->drop()->save();
        $this->table('facility_locations')->drop()->save();
        $this->table('facility_managers')->drop()->save();
        $this->table('facility_opening_hours')->drop()->save();
        $this->table('facility_pet_conditions')->drop()->save();
        $this->table('facility_photos')->drop()->save();
        $this->table('facility_special_hours')->drop()->save();
        $this->table('favorites')->drop()->save();
        $this->table('login_audit_logs')->drop()->save();
        $this->table('password_reset_tokens')->drop()->save();
        $this->table('qualifications')->drop()->save();
        $this->table('quiz_answers')->drop()->save();
        $this->table('quiz_attempts')->drop()->save();
        $this->table('quiz_options')->drop()->save();
        $this->table('quiz_questions')->drop()->save();
        $this->table('regions')->drop()->save();
        $this->table('report_action_histories')->drop()->save();
        $this->table('review_reports')->drop()->save();
        $this->table('reviews')->drop()->save();
        $this->table('search_synonyms')->drop()->save();
        $this->table('users')->drop()->save();
    }
}
