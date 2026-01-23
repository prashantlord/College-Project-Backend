<?php

use App\Models\Post;
use App\Models\User;
use Spatie\Permission\Models\Role;

test('admin can access dashboard', function () {
    $role = Role::create(['name' => 'admin']);
    $user = User::factory()->create();
    $user->assignRole($role);

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertStatus(200);
});

test('admin can search users', function () {
    $role = Role::create(['name' => 'admin']);
    $admin = User::factory()->create();
    $admin->assignRole($role);

    $targetUser = User::factory()->create(['name' => 'John Doe']);
    User::factory()->create(['name' => 'Jane Smith']);

    $response = $this->actingAs($admin)->get('/dashboard?search_users=John');

    $response->assertStatus(200);
    $response->assertSee('John Doe');
    $response->assertDontSee('Jane Smith');
});

test('admin can search posts by author', function () {
    $role = Role::create(['name' => 'admin']);
    $admin = User::factory()->create();
    $admin->assignRole($role);

    $user1 = User::factory()->create(['name' => 'Author One']);
    $post1 = Post::factory()->create(['user_id' => $user1->id, 'message' => 'Post by One']);

    $user2 = User::factory()->create(['name' => 'Author Two']);
    $post2 = Post::factory()->create(['user_id' => $user2->id, 'message' => 'Post by Two']);

    $response = $this->actingAs($admin)->get('/dashboard?search_posts=Author One');

    $response->assertStatus(200);
    $response->assertSee('Post by One');
    $response->assertDontSee('Post by Two');
});

test('admin can delete user', function () {
    $role = Role::create(['name' => 'admin']);
    $admin = User::factory()->create();
    $admin->assignRole($role);

    $targetUser = User::factory()->create();

    $response = $this->actingAs($admin)->delete("/dashboard/users/{$targetUser->id}");

    $response->assertRedirect();
    $this->assertDatabaseMissing('users', ['id' => $targetUser->id]);
});

test('admin can delete post', function () {
    $role = Role::create(['name' => 'admin']);
    $admin = User::factory()->create();
    $admin->assignRole($role);

    $post = Post::factory()->create();

    $response = $this->actingAs($admin)->delete("/dashboard/posts/{$post->id}");

    $response->assertRedirect();
    $this->assertDatabaseMissing('posts', ['id' => $post->id]);
});
