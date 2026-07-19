<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workspace;
use App\Models\WorkspaceMember;
use Illuminate\Database\Connection;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RetirePasswordInfrastructureTest extends TestCase
{
    private const MIGRATION_CONNECTION = 'migration_test';

    public function test_password_broker_and_confirmation_configuration_is_disabled(): void
    {
        $this->assertNull(config('auth.passwords'));
        $this->assertNull(config('auth.password_timeout'));
    }

    public function test_forward_migration_removes_password_structures_and_preserves_product_data(): void
    {
        $connection = $this->preparePreMigrationDatabase();

        $this->runRetirementMigration();

        $schema = $connection->getSchemaBuilder();

        $this->assertFalse($schema->hasColumn('users', 'password'));
        $this->assertFalse($schema->hasTable('password_reset_tokens'));
        $this->assertTrue($schema->hasColumn('users', 'remember_token'));
        $this->assertTrue($schema->hasColumn('users', 'google_id'));
        $user = User::on(self::MIGRATION_CONNECTION)->firstOrFail();
        $workspace = Workspace::on(self::MIGRATION_CONNECTION)->firstOrFail();
        $membership = WorkspaceMember::on(self::MIGRATION_CONNECTION)->firstOrFail();
        $session = $connection->table('sessions')->where('id', 'existing-session')->firstOrFail();

        $this->assertModelExists($user);
        $this->assertModelExists($workspace);
        $this->assertModelExists($membership);
        $this->assertSame('Existing User', $user->name);
        $this->assertSame('existing@example.com', $user->email);
        $this->assertSame('remember-token', $user->remember_token);
        $this->assertSame('legacy-google-id', $user->google_id);
        $this->assertSame('Existing Workspace', $workspace->name);
        $this->assertSame('owner', $membership->role);
        $this->assertSame($user->getKey(), $membership->user_id);
        $this->assertSame($workspace->getKey(), $membership->workspace_id);
        $this->assertSame($user->getKey(), $session->user_id);
        $this->assertSame([], $connection->select('PRAGMA foreign_key_check'));
    }

    public function test_structural_rollback_recreates_empty_password_structures_without_restoring_credentials(): void
    {
        $connection = $this->preparePreMigrationDatabase();

        $this->runRetirementMigration();

        $this->assertSame(0, Artisan::call('migrate:rollback', [
            '--database' => self::MIGRATION_CONNECTION,
            '--step' => 1,
            '--no-interaction' => true,
        ]));

        $schema = $connection->getSchemaBuilder();
        $passwordColumn = collect($schema->getColumns('users'))
            ->firstWhere('name', 'password');

        $this->assertIsArray($passwordColumn);
        $this->assertTrue($passwordColumn['nullable']);
        $this->assertTrue($schema->hasTable('password_reset_tokens'));
        $user = User::on(self::MIGRATION_CONNECTION)->firstOrFail();

        $this->assertModelExists($user);
        $this->assertNull($user->getAttribute('password'));
        $this->assertSame(0, $connection->table('password_reset_tokens')->count());
        $this->assertSame(1, $connection->table('workspaces')->count());
        $this->assertSame(1, $connection->table('workspace_members')->count());
        $this->assertSame(1, $connection->table('sessions')->count());
    }

    protected function tearDown(): void
    {
        DB::purge(self::MIGRATION_CONNECTION);

        parent::tearDown();
    }

    private function preparePreMigrationDatabase(): Connection
    {
        config([
            'database.connections.'.self::MIGRATION_CONNECTION => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
        ]);

        DB::purge(self::MIGRATION_CONNECTION);

        $connection = DB::connection(self::MIGRATION_CONNECTION);
        $schema = $connection->getSchemaBuilder();

        $schema->create('migrations', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('migration');
            $table->integer('batch');
        });
        $schema->create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->string('google_id')->nullable()->unique();
        });
        $schema->create('password_reset_tokens', function (Blueprint $table): void {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
        $schema->create('sessions', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->text('payload');
            $table->integer('last_activity')->index();
        });
        $schema->create('workspaces', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
        $schema->create('workspace_members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role');
            $table->timestamps();
            $table->unique(['workspace_id', 'user_id']);
        });

        $connection->table('users')->insert([
            'id' => 1,
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'email_verified_at' => now(),
            'password' => 'legacy-password-hash',
            'remember_token' => 'remember-token',
            'created_at' => now(),
            'updated_at' => now(),
            'google_id' => 'legacy-google-id',
        ]);
        $connection->table('password_reset_tokens')->insert([
            'email' => 'existing@example.com',
            'token' => 'legacy-reset-token',
            'created_at' => now(),
        ]);
        $connection->table('workspaces')->insert([
            'id' => 1,
            'name' => 'Existing Workspace',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $connection->table('workspace_members')->insert([
            'workspace_id' => 1,
            'user_id' => 1,
            'role' => 'owner',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $connection->table('sessions')->insert([
            'id' => 'existing-session',
            'user_id' => 1,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'test-agent',
            'payload' => 'payload',
            'last_activity' => now()->timestamp,
        ]);

        return $connection;
    }

    private function runRetirementMigration(): void
    {
        $migrationPath = glob(database_path('migrations/*_retire_password_infrastructure.php'))[0] ?? null;

        $this->assertNotNull($migrationPath);
        $this->assertSame(0, Artisan::call('migrate', [
            '--database' => self::MIGRATION_CONNECTION,
            '--path' => [$migrationPath],
            '--realpath' => true,
            '--no-interaction' => true,
        ]));
    }
}
