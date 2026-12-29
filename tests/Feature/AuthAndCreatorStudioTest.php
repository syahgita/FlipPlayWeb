<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthAndCreatorStudioTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'User Baru',
            'email' => 'baru@flipplay.test',
            'password' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.email', 'baru@flipplay.test')
            ->assertJsonPath('user.role', 'user');

        $this->assertDatabaseHas('users', [
            'email' => 'baru@flipplay.test',
            'role' => 'user',
        ]);
    }

    public function test_user_can_login_and_receive_token(): void
    {
        User::factory()->create([
            'email' => 'login@flipplay.test',
            'password' => 'password123',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'login@flipplay.test',
            'password' => 'password123',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['message', 'user', 'token', 'token_type', 'expires_in'])
            ->assertJsonPath('token_type', 'bearer')
            ->assertJsonPath('user.email', 'login@flipplay.test');
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'wrong@flipplay.test',
            'password' => 'password123',
        ]);

        $this->postJson('/api/auth/login', [
            'email' => 'wrong@flipplay.test',
            'password' => 'salah',
        ])->assertStatus(401)->assertJsonPath('message', 'Email atau password salah.');
    }

    public function test_me_requires_valid_token(): void
    {
        $this->getJson('/api/auth/me')->assertStatus(401)->assertJsonPath('message', 'Unauthenticated.');

        $this->withHeader('Authorization', 'Bearer token.tidak.valid')
            ->getJson('/api/auth/me')
            ->assertStatus(401)
            ->assertJsonPath('message', 'Unauthenticated.');

        $user = User::factory()->create();
        $token = $this->tokenFor($user);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('user.email', $user->email);
    }

    public function test_logout_invalidates_token(): void
    {
        $user = User::factory()->create();
        $token = $this->tokenFor($user);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/auth/logout')
            ->assertOk();

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/auth/me')
            ->assertStatus(401);
    }

    public function test_user_role_cannot_access_creator_studio(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $token = $this->tokenFor($user);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/creator-studio/contents')
            ->assertStatus(403)
            ->assertJsonPath('message', 'Forbidden: role tidak diizinkan');
    }

    public function test_creator_can_crud_own_content(): void
    {
        Storage::fake('public');
        $creator = User::factory()->creator()->create();
        $token = $this->tokenFor($creator);

        $create = $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/creator-studio/contents', [
                'judul' => 'Konten Creator',
                'jenis' => 'Anime',
                'genre' => 'Action',
                'thumbnail' => UploadedFile::fake()->image('thumb.jpg'),
            ], ['Accept' => 'application/json']);

        $create->assertCreated()
            ->assertJsonPath('data.judul', 'Konten Creator')
            ->assertJsonPath('data.creator_id', $creator->id);

        $mediaId = $create->json('data.id');
        $path = $create->json('data.thumbnail_path');
        $this->assertNotNull($path);
        Storage::disk('public')->assertExists($path);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/creator-studio/contents')
            ->assertOk()
            ->assertJsonPath('data.0.id', $mediaId);

        $update = $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/creator-studio/contents/'.$mediaId, [
                '_method' => 'PUT',
                'judul' => 'Konten Creator Update',
                'thumbnail' => UploadedFile::fake()->image('thumb2.png'),
            ], ['Accept' => 'application/json']);

        $update->assertOk()->assertJsonPath('data.judul', 'Konten Creator Update');
        Storage::disk('public')->assertMissing($path);
        Storage::disk('public')->assertExists($update->json('data.thumbnail_path'));

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->deleteJson('/api/creator-studio/contents/'.$mediaId)
            ->assertNoContent();

        $this->assertDatabaseMissing('media', ['id' => $mediaId]);
    }

    public function test_creator_cannot_access_other_creator_content(): void
    {
        $creatorA = User::factory()->creator()->create();
        $creatorB = User::factory()->creator()->create();
        $media = Media::factory()->create(['creator_id' => $creatorA->id, 'judul' => 'Milik A']);
        $tokenB = $this->tokenFor($creatorB);

        $this->withHeader('Authorization', 'Bearer '.$tokenB)
            ->getJson('/api/creator-studio/contents/'.$media->id)
            ->assertStatus(404);

        $this->withHeader('Authorization', 'Bearer '.$tokenB)
            ->patchJson('/api/creator-studio/contents/'.$media->id, ['judul' => 'Coba ubah'])
            ->assertStatus(404);

        $this->assertDatabaseHas('media', ['id' => $media->id, 'judul' => 'Milik A']);
    }

    public function test_upload_validation_rejects_invalid_file(): void
    {
        Storage::fake('public');
        $creator = User::factory()->creator()->create();
        $token = $this->tokenFor($creator);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/creator-studio/contents', [
                'judul' => 'File Buruk',
                'jenis' => 'Anime',
                'genre' => 'Drama',
                'thumbnail' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
            ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['thumbnail']);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/creator-studio/contents', [
                'judul' => 'File Besar',
                'jenis' => 'Anime',
                'genre' => 'Drama',
                'thumbnail' => UploadedFile::fake()->create('big.jpg', 3000, 'image/jpeg'),
            ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['thumbnail']);
    }

    private function tokenFor(User $user): string
    {
        return auth('api')->login($user);
    }
}
