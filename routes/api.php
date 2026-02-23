<?php

use App\Http\Controllers\Api\AccessController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/laravel-version', function (Request $request) {
    $validToken = env('APPVERSION'); // Replace with your secure token
    if ($request->query('token') !== $validToken) {
        abort(403, 'Unauthorized access');
    }
    return response()->json([
        'laravel_version' => App::version(),
    ]);
});
// Panggil controller untuk ringkasan akses hari ini
Route::get('/today-access-summary', [AccessController::class, 'todayAccessSummary']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/user/save-player-id', function () {
    Log::info('Save player ID endpoint hit');

    $sessionUser = session('user');
    $sessionUserId = session('userid');

    Log::info('Session data', [
        'has_user' => $sessionUser !== null,
        'has_userid' => $sessionUserId !== null
    ]);

    if (!$sessionUser && !$sessionUserId) {
        Log::warning('No session found');
        return response()->json(['error' => 'Not authenticated'], 401);
    }

    $playerId = request()->input('player_id');
    $userId = request()->input('user_id');

    Log::info('Request data', [
        'player_id' => $playerId,
        'user_id' => $userId
    ]);

    // Validasi user
    $currentUserId = null;
    if (is_object($sessionUser) && isset($sessionUser->id)) {
        $currentUserId = $sessionUser->id;
    } elseif (is_array($sessionUser) && isset($sessionUser['id'])) {
        $currentUserId = $sessionUser['id'];
    } else {
        $currentUserId = $sessionUserId;
    }

    Log::info('Current user ID', ['current_user_id' => $currentUserId]);

    if ($currentUserId != $userId) {
        Log::warning('Unauthorized access attempt', [
            'current_user' => $currentUserId,
            'requested_user' => $userId
        ]);
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    try {
        $updated = DB::table('users')
            ->where('id', $userId)
            ->update(['onesignal_player_id' => $playerId]);

        Log::info('Player ID saved successfully', [
            'user_id' => $userId,
            'player_id' => $playerId,
            'rows_updated' => $updated
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Player ID saved successfully',
            'updated' => $updated
        ]);
    } catch (\Exception $e) {
        Log::error('Failed to save player ID', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
});
