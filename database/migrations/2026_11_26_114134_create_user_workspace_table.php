<?php

use App\Enums\RoleType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_workspace', function (Blueprint $table) {
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('workspace_id')->constrained()->cascadeOnDelete();
            $table->string('role')->default(RoleType::CUSTOMER->value);
            $table->timestamps();
            $table->primary(['user_id', 'workspace_id']);
        });

        DB::table('workspaces')
            ->whereNotNull('user_id')
            ->orderBy('id')
            ->chunkById(100, function ($workspaces): void {
                foreach ($workspaces as $workspace) {
                    DB::table('user_workspace')->insertOrIgnore([
                        'user_id' => $workspace->user_id,
                        'workspace_id' => $workspace->id,
                        'role' => 'owner',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }, 'id');

        DB::table('users')
            ->whereNotNull('workspace_id')
            ->orderBy('id')
            ->chunkById(100, function ($users): void {
                foreach ($users as $user) {
                    DB::table('user_workspace')->insertOrIgnore([
                        'user_id' => $user->id,
                        'workspace_id' => $user->workspace_id,
                        'role' => 'member',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }, 'id');

        Schema::table('workspaces', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['workspace_id']);
            $table->dropColumn('workspace_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $usersWithMultipleWorkspaces = DB::table('user_workspace')
            ->select('user_id')
            ->groupBy('user_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        $workspacesWithMultipleOwners = DB::table('user_workspace')
            ->where('role', 'owner')
            ->select('workspace_id')
            ->groupBy('workspace_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($usersWithMultipleWorkspaces || $workspacesWithMultipleOwners) {
            throw new RuntimeException('Cannot roll back workspace memberships while multiple memberships or owners exist.');
        }

        Schema::table('users', function (Blueprint $table) {
            $table->foreignUuid('workspace_id')->nullable()->constrained()->cascadeOnDelete();
        });

        Schema::table('workspaces', function (Blueprint $table) {
            $table->foreignUuid('user_id')->nullable()->constrained()->cascadeOnDelete();
        });

        DB::table('user_workspace')
            ->orderBy('user_id')
            ->chunkById(100, function ($memberships): void {
                foreach ($memberships as $membership) {
                    DB::table('users')
                        ->where('id', $membership->user_id)
                        ->update(['workspace_id' => $membership->workspace_id]);

                    if ($membership->role === 'owner') {
                        DB::table('workspaces')
                            ->where('id', $membership->workspace_id)
                            ->update(['user_id' => $membership->user_id]);
                    }
                }
            }, 'user_id');

        Schema::dropIfExists('user_workspace');
    }
};
