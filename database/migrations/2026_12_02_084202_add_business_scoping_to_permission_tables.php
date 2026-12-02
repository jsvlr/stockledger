<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tableNames = config('permission.table_names');
        $teamColumn = config('permission.column_names.team_foreign_key');
        $modelColumn = config('permission.column_names.model_morph_key');
        $rolePivot = config('permission.column_names.role_pivot_key') ?? 'role_id';
        $permissionPivot = config('permission.column_names.permission_pivot_key') ?? 'permission_id';

        $rolesTable = $tableNames['roles'];
        $modelHasRolesTable = $tableNames['model_has_roles'];
        $modelHasPermissionsTable = $tableNames['model_has_permissions'];

        if (! Schema::hasColumn($rolesTable, $teamColumn)) {
            Schema::table($rolesTable, function (Blueprint $table) use ($rolesTable, $teamColumn): void {
                $table->dropUnique($rolesTable.'_name_guard_name_unique');
                $table->uuid($teamColumn)->nullable()->after('id');
                $table->index($teamColumn, $rolesTable.'_team_foreign_key_index');
                $table->unique([$teamColumn, 'name', 'guard_name']);
            });
        } elseif (Schema::getColumnType($rolesTable, $teamColumn) !== 'uuid') {
            if (DB::table($rolesTable)->whereNotNull($teamColumn)->exists()) {
                throw new LogicException('Cannot convert existing permission team IDs to business UUIDs automatically.');
            }

            Schema::table($rolesTable, function (Blueprint $table) use ($rolesTable, $teamColumn): void {
                $table->dropUnique([$teamColumn, 'name', 'guard_name']);
                $table->dropIndex($rolesTable.'_team_foreign_key_index');
                $table->dropColumn($teamColumn);
            });

            Schema::table($rolesTable, function (Blueprint $table) use ($rolesTable, $teamColumn): void {
                $table->uuid($teamColumn)->nullable()->after('id');
                $table->index($teamColumn, $rolesTable.'_team_foreign_key_index');
                $table->unique([$teamColumn, 'name', 'guard_name']);
            });
        }

        $this->upgradeTeamPivot($modelHasPermissionsTable, $permissionPivot, $teamColumn, $modelColumn);
        $this->upgradeTeamPivot($modelHasRolesTable, $rolePivot, $teamColumn, $modelColumn, true);

        app('cache')
            ->store(config('permission.cache.store') !== 'default' ? config('permission.cache.store') : null)
            ->forget(config('permission.cache.key'));
    }

    public function down(): void
    {
        throw new LogicException('This UUID permission migration cannot be safely rolled back after role assignments are created.');
    }

    private function upgradeTeamPivot(
        string $tableName,
        string $pivotColumn,
        string $teamColumn,
        string $modelColumn,
        bool $convertModelColumn = false,
    ): void {
        $hasTeamColumn = Schema::hasColumn($tableName, $teamColumn);
        $teamColumnIsUuid = $hasTeamColumn && Schema::getColumnType($tableName, $teamColumn) === 'uuid';
        $modelColumnIsUuid = ! $convertModelColumn || Schema::getColumnType($tableName, $modelColumn) === 'uuid';

        if ($teamColumnIsUuid && $modelColumnIsUuid) {
            return;
        }

        if (DB::table($tableName)->exists()) {
            throw new LogicException("Cannot convert existing assignments in {$tableName} to business UUIDs automatically.");
        }

        Schema::table($tableName, function (Blueprint $table) use (
            $tableName,
            $hasTeamColumn,
            $teamColumnIsUuid,
            $modelColumnIsUuid,
            $pivotColumn,
            $teamColumn,
            $modelColumn,
        ): void {
            $table->dropPrimary();

            if (! $modelColumnIsUuid) {
                $table->dropIndex($tableName.'_'.$modelColumn.'_model_type_index');
                $table->dropColumn($modelColumn);
            }

            if ($hasTeamColumn && ! $teamColumnIsUuid) {
                $table->dropIndex($tableName.'_team_foreign_key_index');
                $table->dropColumn($teamColumn);
            }

            if (! $hasTeamColumn || ! $teamColumnIsUuid) {
                $table->uuid($teamColumn);
            }

            if (! $modelColumnIsUuid) {
                $table->uuid($modelColumn);
            }

            if (! $teamColumnIsUuid) {
                $table->index($teamColumn, $tableName.'_team_foreign_key_index');
            }

            if (! $modelColumnIsUuid) {
                $table->index([$modelColumn, 'model_type'], $tableName.'_model_id_model_type_index');
            }

            $table->primary([$teamColumn, $pivotColumn, $modelColumn, 'model_type']);
        });
    }
};
