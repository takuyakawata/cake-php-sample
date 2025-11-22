# =================================================================
# 環境設定
# =================================================================
# 環境変数の設定 (デフォルトは -dev)
LARAVEL_ENV := -dev # 暫定的にLaravelの変数名を使用。CakePHPプロジェクトでは CAKE_ENV などに変更推奨。
DOCKER_COMPOSE_FILE := docker-compose$(LARAVEL_ENV).yml
DOCKER_COMPOSE := docker-compose -f $(DOCKER_COMPOSE_FILE)

# CakePHPのCLI実行用 (コンテナ名に合わせて調整してください)
CAKE := $(DOCKER_COMPOSE) exec web bin/cake

# =================================================================
# 環境管理
# =================================================================

# 開発環境のコンテナを起動
up:
	@echo "--- Docker環境を起動: $(DOCKER_COMPOSE_FILE) ---"
	$(DOCKER_COMPOSE) up -d

# コンテナを停止・削除
down:
	@echo "--- Docker環境を停止・削除 ---"
	$(DOCKER_COMPOSE) down

# コンテナを再構築（コード変更がない場合でも依存関係が変わった時などに）
build:
	@echo "--- Dockerコンテナを再構築 ---"
	$(DOCKER_COMPOSE) build --no-cache
	$(DOCKER_COMPOSE) up -d

# =================================================================
# CakePHP/データベース関連
# =================================================================

# データベースの初期化とマイグレーション実行
migrate:
	@echo "--- データベースのマイグレーションを実行 ---"
	$(CAKE) migrations migrate

# 開発データのシーディング（初期データの投入）
seed:
	@echo "--- 開発用データのシーディングを実行 ---"
	$(CAKE) migrations seed

# キャッシュのクリア（規約変更やbake実行後によく必要になる）
cache-clear:
	@echo "--- CakePHPキャッシュをクリア ---"
	$(CAKE) cache clear_all

# =================================================================
# DDD/コード生成関連 (提案したmakeコマンドを呼び出す)
# =================================================================

# Serviceクラスの生成
# 例: make service NAME=OrderManager
service:
	@echo "--- Serviceクラスを生成 ---"
	$(CAKE) make:service $(NAME)

# DTOクラスの生成
# 例: make dto NAME=UserProfile
dto:
	@echo "--- DTOクラスを生成 ---"
	$(CAKE) make:dto $(NAME)

# エンティティ/テーブル/コントローラー一式をbake
# 例: make bake NAME=Users
bake:
	@echo "--- CakePHP Bakeを実行 ---"
	$(CAKE) bake all $(NAME)

# =================================================================
# テスト関連
# =================================================================

# 全てのテストを実行
test:
	@echo "--- 全てのユニットテストを実行 ---"
	$(CAKE) test all

# 特定のディレクトリ/ファイルのみテストを実行
# 例: make test-unit TARGET=Service/UserServiceTest
test-unit:
	@echo "--- 特定のテストターゲットを実行 ---"
	$(CAKE) test tests/TestCase/$(TARGET)