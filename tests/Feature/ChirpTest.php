<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChirpTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_workflow(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/chirps', ['message'=>'hello'])->assertRedirect('/chirps');
        $chirp = $user->chirps()->sole();
        $url = "/chirps/{$chirp->id}";
        $this->get("$url/edit")->assertOk()->assertSee('hello');
        $this->patch($url, ['message'=>'edited text'])->assertRedirect('/chirps');
        $this->get('/chirps')->assertSee('edited text');
        $this->delete($url)->assertRedirect('/chirps');
        $this->assertDatabaseCount('chirps', 0);
    }

    public function test_policy_limits_changes_to_owner(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $post = $owner->chirps()->create(['message'=>'hello']);
        foreach (['update','delete'] as $action) {
            $this->assertTrue($owner->can($action, $post));
            $this->assertFalse($other->can($action, $post));
        }
    }

    public function test_message_boundaries(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        foreach (['', str_repeat('a',256)] as $message) {
            $this->post('/chirps', compact('message'))->assertSessionHasErrors('message');
        }
        $this->post('/chirps', ['message'=>str_repeat('a',255)])->assertSessionHasNoErrors();
        $post = $user->chirps()->sole();
        $this->patch("/chirps/{$post->id}", ['message'=>''])->assertSessionHasErrors('message');
        $this->assertSame($post->message, $post->fresh()->message);
    }

    public function test_feed_order_and_pages(): void
    {
        $this->freezeTime();
        $user = User::factory()->create();
        $this->actingAs($user)->get('/chirps')->assertOk();
        foreach (range(1,21) as $i) {
            $user->chirps()->create(['message'=>"item[$i]"]);
        }
        $first = $this->get('/chirps')->assertOk()->assertSee('item[21]')->assertDontSee('item[1]');
        $page = $first->viewData('chirps');
        $this->assertCount(20, $page);
        $this->assertSame(['id','name'], array_keys($page->first()->user->getAttributes()));
        $this->get($page->nextPageUrl())->assertSee('item[1]')->assertDontSee('item[21]');
    }

    public function test_guest_and_missing_record(): void
    {
        $this->get('/chirps')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/chirps/999/edit')->assertNotFound();
    }
}
